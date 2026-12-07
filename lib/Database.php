<?php
/**
 * Local SQLite database (no external service).
 * The file lives in storage/database/calvary.sqlite, which is blocked from web access.
 * Tables are created automatically on first use.
 */
class Database
{
    private static ?PDO $pdo = null;

    public static function path(): string
    {
        return BASE_PATH . '/storage/database/calvary.sqlite';
    }

    public static function available(): bool
    {
        return extension_loaded('pdo_sqlite');
    }

    public static function pdo(): PDO
    {
        if (self::$pdo) {
            return self::$pdo;
        }
        if (!self::available()) {
            throw new RuntimeException('The pdo_sqlite PHP extension is not enabled.');
        }
        $dir = dirname(self::path());
        if (!is_dir($dir)) {
            mkdir($dir, 0775, true);
        }
        $pdo = new PDO('sqlite:' . self::path(), null, null, [
            PDO::ATTR_ERRMODE            => PDO::ERRMODE_EXCEPTION,
            PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
        ]);
        $pdo->exec('PRAGMA journal_mode = WAL; PRAGMA foreign_keys = ON; PRAGMA busy_timeout = 5000;');
        self::migrate($pdo);
        return self::$pdo = $pdo;
    }

    private static function migrate(PDO $pdo): void
    {
        $pdo->exec(<<<SQL
CREATE TABLE IF NOT EXISTS quotes (
    id                INTEGER PRIMARY KEY AUTOINCREMENT,
    created_at        TEXT NOT NULL DEFAULT (datetime('now')),
    updated_at        TEXT NOT NULL DEFAULT (datetime('now')),
    form_type         TEXT NOT NULL DEFAULT 'quote',
    name              TEXT NOT NULL,
    email             TEXT NOT NULL,
    phone             TEXT,
    service           TEXT,
    package           TEXT,
    budget            TEXT,
    manuscript_status TEXT,
    message           TEXT,
    source_page       TEXT,
    landing_page      TEXT,
    referrer          TEXT,
    utm               TEXT,
    ip_address        TEXT,
    user_agent        TEXT,
    status            TEXT NOT NULL DEFAULT 'new',
    notes             TEXT
);
CREATE INDEX IF NOT EXISTS quotes_created_idx ON quotes (created_at DESC);
CREATE INDEX IF NOT EXISTS quotes_status_idx  ON quotes (status);
CREATE TABLE IF NOT EXISTS newsletter_subscribers (
    id          INTEGER PRIMARY KEY AUTOINCREMENT,
    created_at  TEXT NOT NULL DEFAULT (datetime('now')),
    email       TEXT NOT NULL UNIQUE,
    source_page TEXT,
    ip_address  TEXT
);
SQL);
        // Existing databases also need the catalog fields. Serialize schema changes across workers.
        $pdo->exec('BEGIN IMMEDIATE');
        try {
            $columns = $pdo->query('PRAGMA table_info(quotes)')->fetchAll(PDO::FETCH_COLUMN, 1);
            foreach (['book_slug', 'book_title'] as $column) {
                if (!in_array($column, $columns, true)) {
                    $pdo->exec("ALTER TABLE quotes ADD COLUMN {$column} TEXT");
                }
            }
            $pdo->exec('COMMIT');
        } catch (Throwable $e) {
            $pdo->exec('ROLLBACK');
            throw $e;
        }
    }

    public static function insert(string $table, array $row): int
    {
        $table = self::table($table);
        $cols = array_keys($row);
        $sql = sprintf(
            'INSERT INTO %s (%s) VALUES (%s)',
            $table,
            implode(', ', $cols),
            implode(', ', array_map(fn($c) => ':' . $c, $cols))
        );
        $stmt = self::pdo()->prepare($sql);
        foreach ($row as $col => $val) {
            $stmt->bindValue(':' . $col, is_array($val) || is_object($val) ? json_encode($val) : $val);
        }
        $stmt->execute();
        return (int) self::pdo()->lastInsertId();
    }

    /** Quote requests with optional filters: status, service, q (search). */
    public static function quotes(array $f = [], int $limit = 25, int $offset = 0, ?int &$total = null): array
    {
        [$where, $params] = self::quoteFilters($f);
        $count = self::pdo()->prepare("SELECT COUNT(*) FROM quotes $where");
        $count->execute($params);
        $total = (int) $count->fetchColumn();

        $stmt = self::pdo()->prepare("SELECT * FROM quotes $where ORDER BY created_at DESC, id DESC LIMIT :limit OFFSET :offset");
        foreach ($params as $k => $v) {
            $stmt->bindValue($k, $v);
        }
        $stmt->bindValue(':limit', $limit, PDO::PARAM_INT);
        $stmt->bindValue(':offset', $offset, PDO::PARAM_INT);
        $stmt->execute();
        return $stmt->fetchAll();
    }

    public static function quote(int $id): ?array
    {
        $stmt = self::pdo()->prepare('SELECT * FROM quotes WHERE id = :id');
        $stmt->execute([':id' => $id]);
        return $stmt->fetch() ?: null;
    }

    public static function updateQuote(int $id, string $status, string $notes): void
    {
        $stmt = self::pdo()->prepare("UPDATE quotes SET status = :s, notes = :n, updated_at = datetime('now') WHERE id = :id");
        $stmt->execute([':s' => $status, ':n' => $notes, ':id' => $id]);
    }

    public static function statusCounts(): array
    {
        return self::pdo()->query('SELECT status, COUNT(*) c FROM quotes GROUP BY status')->fetchAll(PDO::FETCH_KEY_PAIR);
    }

    public static function subscribers(?int &$total = null): array
    {
        $rows = self::pdo()->query('SELECT * FROM newsletter_subscribers ORDER BY created_at DESC')->fetchAll();
        $total = count($rows);
        return $rows;
    }

    private static function quoteFilters(array $f): array
    {
        $where = []; $params = [];
        if (!empty($f['status']))  { $where[] = 'status = :status';   $params[':status'] = $f['status']; }
        if (!empty($f['service'])) { $where[] = 'service = :service'; $params[':service'] = $f['service']; }
        if (!empty($f['q'])) {
            $where[] = '(name LIKE :q OR email LIKE :q OR phone LIKE :q OR book_title LIKE :q)';
            $params[':q'] = '%' . $f['q'] . '%';
        }
        return [$where ? 'WHERE ' . implode(' AND ', $where) : '', $params];
    }

    private static function table(string $t): string
    {
        if (!in_array($t, ['quotes', 'newsletter_subscribers'], true)) {
            throw new InvalidArgumentException('Unknown table');
        }
        return $t;
    }
}
