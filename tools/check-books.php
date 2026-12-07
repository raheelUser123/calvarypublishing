<?php
/**
 * Pre-launch check: lists books that still use sample data.
 * Run from the project folder:  php tools/check-books.php
 */
define('BASE_PATH', dirname(__DIR__));
function e($v): string { return htmlspecialchars((string) $v, ENT_QUOTES, 'UTF-8'); }
function icon(string $n, string $c = 'icon'): string { return ''; }
require BASE_PATH . '/includes/covers.php';

$books = require BASE_PATH . '/data/books.php';
$genres = ['christian', 'fiction', 'memoir', 'children', 'self-help', 'poetry', 'business'];
$slugs = [];
$todo = 0;

foreach ($books as $i => $b) {
    $issues = [];
    $slug = $b['slug'] ?? '';
    if (!preg_match('/^[a-z0-9]+(-[a-z0-9]+)*$/', $slug)) $issues[] = 'slug must be lowercase letters, numbers and hyphens';
    if (isset($slugs[$slug])) $issues[] = 'duplicate slug';
    $slugs[$slug] = true;
    foreach (isset($b['edition']) ? ['title', 'genre', 'label', 'edition', 'description'] : ['title', 'author', 'genre'] as $k) if (empty($b[$k])) $issues[] = "missing $k";
    if (!empty($b['genre']) && !in_array($b['genre'], $genres, true)) $issues[] = "unknown genre '{$b['genre']}'";
    if (empty($b['blurb'])) $issues[] = 'missing blurb (description)';
    if (!empty($b['image']) && !is_file(BASE_PATH . $b['image'])) $issues[] = "image not found: {$b['image']}";
    if (book_has_sample_cover($b)) $issues[] = "sample cover - add assets/img/books/$slug.jpg";
    if ($issues) {
        $todo++;
        printf("%2d. %s (%s)\n    - %s\n", $i + 1, $b['title'] ?? '?', $slug, implode("\n    - ", $issues));
    }
}
echo $todo ? "\n$todo of " . count($books) . " books still need attention.\n" : "\nAll " . count($books) . " books are ready.\n";
exit($todo ? 1 : 0);
