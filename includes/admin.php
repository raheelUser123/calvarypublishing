<?php
/**
 * Lightweight admin panel: /admin
 *   /admin/login, /admin/logout, /admin (leads list), /admin/lead?id=, /admin/export, /admin/subscribers
 */
header('X-Robots-Tag: noindex, nofollow');
header('Cache-Control: no-store');

$sub = trim(substr(trim(current_path(), '/'), strlen('admin')), '/');
$isAuthed = !empty($_SESSION['admin_user']) && ($_SESSION['admin_expires'] ?? 0) > time();

/* ---------- Auth ---------- */
if ($sub === 'logout') {
    unset($_SESSION['admin_user'], $_SESSION['admin_expires']);
    session_regenerate_id(true);
    redirect('/admin/login');
}

if ($sub === 'login') {
    $error = '';
    if ($_SERVER['REQUEST_METHOD'] === 'POST') {
        $_SESSION['login_attempts'] = array_filter($_SESSION['login_attempts'] ?? [], fn($t) => $t > time() - 900);
        if (count($_SESSION['login_attempts']) >= 5) {
            $error = 'Too many attempts. Please wait 15 minutes.';
        } elseif (!verify_csrf($_POST['csrf_token'] ?? null)) {
            $error = 'Session expired. Please try again.';
        } elseif (!config('admin.hash')) {
            $error = 'ADMIN_PASSWORD_HASH is not set in .env.';
        } elseif (hash_equals((string) config('admin.username'), (string) ($_POST['username'] ?? ''))
            && password_verify((string) ($_POST['password'] ?? ''), (string) config('admin.hash'))) {
            session_regenerate_id(true);
            $_SESSION['admin_user'] = config('admin.username');
            $_SESSION['admin_expires'] = time() + 8 * 3600;
            redirect('/admin');
        } else {
            $_SESSION['login_attempts'][] = time();
            $error = 'Invalid username or password.';
        }
    }
    admin_layout('Login', function () use ($error) { ?>
        <div class="login">
            <img src="/assets/img/logo.png" alt="Calvary Publishers" width="220">
            <h1>Admin Login</h1>
            <?php if ($error): ?><p class="alert"><?= e($error) ?></p><?php endif; ?>
            <form method="post" action="/admin/login">
                <?= csrf_field() ?>
                <label>Username<input name="username" autocomplete="username" required></label>
                <label>Password<input type="password" name="password" autocomplete="current-password" required></label>
                <button class="abtn abtn--red">Sign in</button>
            </form>
        </div>
    <?php }, false);
    exit;
}

if (!$isAuthed) {
    redirect('/admin/login');
}
$_SESSION['admin_expires'] = time() + 8 * 3600;

$sb = new Supabase();

/* ---------- Data access (Supabase, or local JSON fallback) ---------- */
function admin_local_leads(): array
{
    $rows = [];
    foreach (glob(BASE_PATH . '/storage/leads/*.json') ?: [] as $f) {
        $r = json_decode((string) file_get_contents($f), true);
        if ($r) { $r['id'] = $r['id'] ?? basename($f, '.json'); $rows[] = $r; }
    }
    usort($rows, fn($a, $b) => strcmp($b['created_at'] ?? '', $a['created_at'] ?? ''));
    return $rows;
}

function admin_fetch_leads(Supabase $sb, array $f, int $limit, int $offset, ?int &$total): array
{
    if (!$sb->isConfigured()) {
        $rows = array_values(array_filter(admin_local_leads(), function ($r) use ($f) {
            if ($f['status'] && ($r['status'] ?? 'new') !== $f['status']) return false;
            if ($f['q'] && stripos(($r['name'] ?? '') . ' ' . ($r['email'] ?? '') . ' ' . ($r['phone'] ?? ''), $f['q']) === false) return false;
            return true;
        }));
        $total = count($rows);
        return array_slice($rows, $offset, $limit);
    }
    $q = ['select' => '*', 'order' => 'created_at.desc', 'limit' => $limit, 'offset' => $offset];
    if ($f['status']) $q['status'] = 'eq.' . $f['status'];
    if ($f['service']) $q['service'] = 'eq.' . $f['service'];
    if ($f['q']) {
        $term = str_replace(['*', ',', '(', ')'], '', $f['q']);
        $q['or'] = "(name.ilike.*{$term}*,email.ilike.*{$term}*,phone.ilike.*{$term}*)";
    }
    return $sb->select('leads', $q, $total);
}

$filters = [
    'status'  => in_array($_GET['status'] ?? '', LeadService::STATUSES, true) ? $_GET['status'] : '',
    'service' => array_key_exists($_GET['service'] ?? '', service_options()) ? $_GET['service'] : '',
    'q'       => mb_substr(trim((string) ($_GET['q'] ?? '')), 0, 80),
];

/* ---------- Actions ---------- */
if ($_SERVER['REQUEST_METHOD'] === 'POST' && $sub === 'lead') {
    if (!verify_csrf($_POST['csrf_token'] ?? null)) { flash('admin_msg', 'Session expired.'); redirect('/admin'); }
    $id = (string) ($_POST['id'] ?? '');
    $status = in_array($_POST['status'] ?? '', LeadService::STATUSES, true) ? $_POST['status'] : 'new';
    $notes = mb_substr((string) ($_POST['notes'] ?? ''), 0, 5000);
    try {
        if ($sb->isConfigured() && preg_match('/^[0-9a-f-]{36}$/', $id)) {
            $sb->update('leads', ['id' => 'eq.' . $id], ['status' => $status, 'notes' => $notes]);
        } else {
            $file = BASE_PATH . '/storage/leads/' . basename($id) . '.json';
            if (is_file($file)) {
                $r = json_decode((string) file_get_contents($file), true);
                $r['status'] = $status; $r['notes'] = $notes;
                file_put_contents($file, json_encode($r, JSON_PRETTY_PRINT));
            }
        }
        flash('admin_msg', 'Lead updated.');
    } catch (Throwable $e) {
        flash('admin_msg', 'Update failed: ' . $e->getMessage());
    }
    redirect('/admin/lead?id=' . urlencode($id));
}

if ($sub === 'export') {
    $total = 0;
    $rows = admin_fetch_leads($sb, $filters, 5000, 0, $total);
    header('Content-Type: text/csv; charset=utf-8');
    header('Content-Disposition: attachment; filename="leads-' . date('Y-m-d') . '.csv"');
    $out = fopen('php://output', 'w');
    $cols = ['created_at', 'name', 'email', 'phone', 'service', 'budget', 'manuscript_status', 'status', 'form_type', 'source_page', 'landing_page', 'referrer', 'message', 'notes'];
    fputcsv($out, $cols);
    foreach ($rows as $r) {
        // prevent CSV formula injection
        fputcsv($out, array_map(fn($c) => preg_match('/^[=+\-@]/', (string) ($r[$c] ?? '')) ? "'" . $r[$c] : (is_scalar($r[$c] ?? '') ? ($r[$c] ?? '') : json_encode($r[$c])), $cols));
    }
    fclose($out);
    exit;
}

/* ---------- Views ---------- */
if ($sub === 'lead') {
    $id = (string) ($_GET['id'] ?? '');
    $lead = null;
    try {
        if ($sb->isConfigured() && preg_match('/^[0-9a-f-]{36}$/', $id)) {
            $lead = $sb->select('leads', ['select' => '*', 'id' => 'eq.' . $id])[0] ?? null;
        } else {
            $file = BASE_PATH . '/storage/leads/' . basename($id) . '.json';
            if (is_file($file)) { $lead = json_decode((string) file_get_contents($file), true); $lead['id'] = $id; }
        }
    } catch (Throwable $e) { $err = $e->getMessage(); }
    admin_layout('Lead', function () use ($lead) {
        if (!$lead) { echo '<p class="alert">Lead not found.</p><a href="/admin" class="abtn">Back</a>'; return; }
        $services = service_options(); ?>
        <a href="/admin" class="back">&larr; All leads</a>
        <div class="lead-detail">
            <div class="panel">
                <h2><?= e($lead['name'] ?? '') ?></h2>
                <dl>
                    <?php foreach ([
                        'Received' => isset($lead['created_at']) ? date('M j, Y g:i A', strtotime($lead['created_at'])) : '',
                        'Email' => $lead['email'] ?? '', 'Phone' => $lead['phone'] ?? '',
                        'Service' => $services[$lead['service'] ?? ''] ?? ($lead['service'] ?? ''),
                        'Budget' => $lead['budget'] ?? '', 'Manuscript' => $lead['manuscript_status'] ?? '',
                        'Form' => $lead['form_type'] ?? '', 'Submitted on' => $lead['source_page'] ?? '',
                        'Landing page' => $lead['landing_page'] ?? '', 'Referrer' => $lead['referrer'] ?? '',
                        'UTM' => !empty($lead['utm']) ? http_build_query((array) $lead['utm'], '', ', ') : '',
                        'IP' => $lead['ip_address'] ?? '',
                    ] as $k => $v): if ($v === '' || $v === null) continue; ?>
                        <dt><?= e($k) ?></dt><dd><?php if ($k === 'Email'): ?><a href="mailto:<?= e($v) ?>"><?= e($v) ?></a><?php elseif ($k === 'Phone'): ?><a href="tel:<?= e(preg_replace('/[^0-9+]/', '', $v)) ?>"><?= e($v) ?></a><?php else: ?><?= e($v) ?><?php endif; ?></dd>
                    <?php endforeach; ?>
                </dl>
                <?php if (!empty($lead['message'])): ?><h3>Message</h3><p class="message"><?= nl2br(e($lead['message'])) ?></p><?php endif; ?>
            </div>
            <form class="panel" method="post" action="/admin/lead">
                <?= csrf_field() ?>
                <input type="hidden" name="id" value="<?= e($lead['id']) ?>">
                <h3>Status &amp; notes</h3>
                <label>Status
                    <select name="status"><?php foreach (LeadService::STATUSES as $s): ?><option value="<?= $s ?>"<?= ($lead['status'] ?? 'new') === $s ? ' selected' : '' ?>><?= ucfirst($s) ?></option><?php endforeach; ?></select>
                </label>
                <label>Internal notes<textarea name="notes" rows="8"><?= e($lead['notes'] ?? '') ?></textarea></label>
                <button class="abtn abtn--red">Save</button>
            </form>
        </div>
    <?php });
    exit;
}

if ($sub === 'subscribers') {
    $rows = []; $total = 0; $err = '';
    try { if ($sb->isConfigured()) $rows = $sb->select('newsletter_subscribers', ['select' => '*', 'order' => 'created_at.desc', 'limit' => 500], $total); }
    catch (Throwable $e) { $err = $e->getMessage(); }
    admin_layout('Subscribers', function () use ($rows, $total, $err, $sb) { ?>
        <h1>Newsletter subscribers <small>(<?= (int) $total ?>)</small></h1>
        <?php if (!$sb->isConfigured()): ?><p class="alert">Connect Supabase to store subscribers.</p><?php endif; ?>
        <?php if ($err): ?><p class="alert"><?= e($err) ?></p><?php endif; ?>
        <table class="table"><thead><tr><th>Email</th><th>Source</th><th>Date</th></tr></thead><tbody>
        <?php foreach ($rows as $r): ?><tr><td><?= e($r['email']) ?></td><td><?= e($r['source_page'] ?? '') ?></td><td><?= e(date('M j, Y', strtotime($r['created_at']))) ?></td></tr><?php endforeach; ?>
        </tbody></table>
    <?php });
    exit;
}

// Leads list (dashboard)
$perPage = 25;
$pageNo = max(1, (int) ($_GET['page'] ?? 1));
$total = 0; $err = '';
try {
    $leads = admin_fetch_leads($sb, $filters, $perPage, ($pageNo - 1) * $perPage, $total);
} catch (Throwable $e) {
    $leads = []; $err = $e->getMessage();
}
admin_layout('Leads', function () use ($leads, $total, $filters, $pageNo, $perPage, $err, $sb) {
    $services = service_options();
    $pages = max(1, (int) ceil($total / $perPage)); ?>
    <div class="toolbar">
        <h1>Leads <small>(<?= (int) $total ?>)</small></h1>
        <a class="abtn" href="/admin/export?<?= e(http_build_query($filters)) ?>">Export CSV</a>
    </div>
    <?php if (!$sb->isConfigured()): ?><p class="alert alert--info">Supabase is not configured — showing leads saved locally in <code>storage/leads</code>.</p><?php endif; ?>
    <?php if ($err): ?><p class="alert"><?= e($err) ?></p><?php endif; ?>
    <form class="filters-bar" method="get" action="/admin">
        <input type="search" name="q" placeholder="Search name, email, phone" value="<?= e($filters['q']) ?>">
        <select name="status"><option value="">All statuses</option><?php foreach (LeadService::STATUSES as $s): ?><option value="<?= $s ?>"<?= $filters['status'] === $s ? ' selected' : '' ?>><?= ucfirst($s) ?></option><?php endforeach; ?></select>
        <select name="service"><option value="">All services</option><?php foreach ($services as $k => $v): ?><option value="<?= e($k) ?>"<?= $filters['service'] === $k ? ' selected' : '' ?>><?= e($v) ?></option><?php endforeach; ?></select>
        <button class="abtn">Filter</button>
    </form>
    <div class="table-scroll">
    <table class="table">
        <thead><tr><th>Date</th><th>Name</th><th>Contact</th><th>Service</th><th>Budget</th><th>Form</th><th>Status</th></tr></thead>
        <tbody>
        <?php if (!$leads): ?><tr><td colspan="7" class="empty">No leads yet.</td></tr><?php endif; ?>
        <?php foreach ($leads as $l): ?>
            <tr onclick="location.href='/admin/lead?id=<?= e(urlencode($l['id'])) ?>'">
                <td><?= isset($l['created_at']) ? e(date('M j, g:i A', strtotime($l['created_at']))) : '' ?></td>
                <td><a href="/admin/lead?id=<?= e(urlencode($l['id'])) ?>"><strong><?= e($l['name'] ?? '') ?></strong></a></td>
                <td><?= e($l['email'] ?? '') ?><br><small><?= e($l['phone'] ?? '') ?></small></td>
                <td><?= e($services[$l['service'] ?? ''] ?? ($l['service'] ?? '')) ?></td>
                <td><?= e($l['budget'] ?? '') ?></td>
                <td><?= e($l['form_type'] ?? '') ?></td>
                <td><span class="badge badge--<?= e($l['status'] ?? 'new') ?>"><?= e(ucfirst($l['status'] ?? 'new')) ?></span></td>
            </tr>
        <?php endforeach; ?>
        </tbody>
    </table>
    </div>
    <?php if ($pages > 1): ?>
        <nav class="pager"><?php for ($i = 1; $i <= $pages; $i++): ?><a class="<?= $i === $pageNo ? 'is-active' : '' ?>" href="/admin?<?= e(http_build_query($filters + ['page' => $i])) ?>"><?= $i ?></a><?php endfor; ?></nav>
    <?php endif; ?>
<?php });

/* ---------- Layout ---------- */
function admin_layout(string $title, callable $content, bool $chrome = true): void
{ ?><!DOCTYPE html>
<html lang="en"><head><meta charset="utf-8"><meta name="viewport" content="width=device-width,initial-scale=1"><meta name="robots" content="noindex,nofollow">
<title><?= e($title) ?> · Calvary Admin</title><link rel="icon" href="/favicon.ico"><link rel="stylesheet" href="<?= asset('css/admin.css') ?>"></head>
<body class="<?= $chrome ? '' : 'is-login' ?>">
<?php if ($chrome): ?>
<header class="abar"><a href="/admin" class="abar__logo"><img src="/assets/img/logo-white.png" alt="Calvary Publishers" height="36"></a>
<nav><a href="/admin">Leads</a><a href="/admin/subscribers">Subscribers</a><a href="/" target="_blank">View site</a><a href="/admin/logout">Log out</a></nav></header>
<main class="amain"><?php if ($m = flash('admin_msg')): ?><p class="alert alert--info"><?= e($m) ?></p><?php endif; ?>
<?php $content(); ?></main>
<?php else: $content(); endif; ?>
</body></html>
<?php }
