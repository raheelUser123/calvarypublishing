<?php
/**
 * Lightweight admin panel: /admin
 *   /admin/login, /admin/logout, /admin (quote requests), /admin/quote?id=, /admin/export, /admin/subscribers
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
            <img src="/assets/img/logo.webp" alt="Calvary Publishers" width="220">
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

$dbError = '';
try {
    Database::pdo();
} catch (Throwable $e) {
    $dbError = $e->getMessage();
}

$filters = [
    'status'  => in_array($_GET['status'] ?? '', LeadService::STATUSES, true) ? $_GET['status'] : '',
    'service' => array_key_exists($_GET['service'] ?? '', service_options()) ? $_GET['service'] : '',
    'q'       => mb_substr(trim((string) ($_GET['q'] ?? '')), 0, 80),
];

/* ---------- Actions ---------- */
if ($_SERVER['REQUEST_METHOD'] === 'POST' && $sub === 'quote') {
    $id = (int) ($_POST['id'] ?? 0);
    if (!verify_csrf($_POST['csrf_token'] ?? null)) { flash('admin_msg', 'Session expired.'); redirect('/admin'); }
    $status = in_array($_POST['status'] ?? '', LeadService::STATUSES, true) ? $_POST['status'] : 'new';
    try {
        Database::updateQuote($id, $status, mb_substr((string) ($_POST['notes'] ?? ''), 0, 5000));
        flash('admin_msg', 'Quote request updated.');
    } catch (Throwable $e) {
        flash('admin_msg', 'Update failed: ' . $e->getMessage());
    }
    redirect('/admin/quote?id=' . $id);
}

if ($sub === 'export') {
    $total = 0;
    $rows = $dbError ? [] : Database::quotes($filters, 100000, 0, $total);
    header('Content-Type: text/csv; charset=utf-8');
    header('Content-Disposition: attachment; filename="quote-requests-' . date('Y-m-d') . '.csv"');
    $out = fopen('php://output', 'w');
    $cols = ['id', 'created_at', 'name', 'email', 'phone', 'service', 'package', 'budget', 'manuscript_status', 'status', 'form_type', 'source_page', 'landing_page', 'referrer', 'utm', 'book_slug', 'book_title', 'message', 'notes'];
    fputcsv($out, $cols);
    foreach ($rows as $r) {
        // prevent CSV formula injection
        fputcsv($out, array_map(fn($c) => preg_match('/^[=+\-@]/', (string) ($r[$c] ?? '')) ? "'" . $r[$c] : ($r[$c] ?? ''), $cols));
    }
    fclose($out);
    exit;
}

/* ---------- Views ---------- */
if ($sub === 'quote') {
    $q = $dbError ? null : Database::quote((int) ($_GET['id'] ?? 0));
    admin_layout('Quote request', function () use ($q) {
        if (!$q) { echo '<p class="alert">Quote request not found.</p><a href="/admin" class="abtn">Back</a>'; return; }
        $services = service_options();
        $utm = $q['utm'] ? json_decode($q['utm'], true) : []; ?>
        <a href="/admin" class="back">&larr; All quote requests</a>
        <div class="lead-detail">
            <div class="panel">
                <h2><?= e($q['name']) ?> <small class="badge badge--<?= e($q['status']) ?>"><?= e(ucfirst($q['status'])) ?></small></h2>
                <dl>
                    <?php foreach ([
                        'Received' => date('M j, Y g:i A', strtotime($q['created_at'] . ' UTC')),
                        'Email' => $q['email'], 'Phone' => $q['phone'],
                        'Service' => $services[$q['service'] ?? ''] ?? $q['service'],
                        'Package' => $q['package'], 'Budget' => $q['budget'], 'Manuscript' => $q['manuscript_status'],
                        'Book inquiry' => $q['book_title'] ?? null,
                        'Form' => $q['form_type'], 'Submitted on' => $q['source_page'],
                        'Landing page' => $q['landing_page'], 'Referrer' => $q['referrer'],
                        'UTM' => $utm ? http_build_query($utm, '', ', ') : '',
                        'IP' => $q['ip_address'],
                    ] as $k => $v): if ($v === '' || $v === null) continue; ?>
                        <dt><?= e($k) ?></dt><dd><?php if ($k === 'Email'): ?><a href="mailto:<?= e($v) ?>"><?= e($v) ?></a><?php elseif ($k === 'Phone'): ?><a href="tel:<?= e(preg_replace('/[^0-9+]/', '', $v)) ?>"><?= e($v) ?></a><?php else: ?><?= e($v) ?><?php endif; ?></dd>
                    <?php endforeach; ?>
                </dl>
                <?php if (!empty($q['message'])): ?><h3>Message</h3><p class="message"><?= nl2br(e($q['message'])) ?></p><?php endif; ?>
                <p class="quick"><a class="abtn" href="mailto:<?= e($q['email']) ?>?subject=<?= rawurlencode('Your quote from ' . config('name')) ?>">Reply by email</a><?php if ($q['phone']): ?> <a class="abtn abtn--red" href="tel:<?= e(preg_replace('/[^0-9+]/', '', $q['phone'])) ?>">Call</a><?php endif; ?></p>
            </div>
            <form class="panel" method="post" action="/admin/quote">
                <?= csrf_field() ?>
                <input type="hidden" name="id" value="<?= (int) $q['id'] ?>">
                <h3>Status &amp; notes</h3>
                <label>Status
                    <select name="status"><?php foreach (LeadService::STATUSES as $s): ?><option value="<?= $s ?>"<?= $q['status'] === $s ? ' selected' : '' ?>><?= ucfirst($s) ?></option><?php endforeach; ?></select>
                </label>
                <label>Internal notes<textarea name="notes" rows="8"><?= e($q['notes'] ?? '') ?></textarea></label>
                <button class="abtn abtn--red">Save</button>
            </form>
        </div>
    <?php });
    exit;
}

if ($sub === 'subscribers') {
    $total = 0;
    $rows = $dbError ? [] : Database::subscribers($total);
    admin_layout('Subscribers', function () use ($rows, $total, $dbError) { ?>
        <h1>Newsletter subscribers <small>(<?= (int) $total ?>)</small></h1>
        <?php if ($dbError): ?><p class="alert"><?= e($dbError) ?></p><?php endif; ?>
        <table class="table"><thead><tr><th>Email</th><th>Source</th><th>Date</th></tr></thead><tbody>
        <?php if (!$rows): ?><tr><td colspan="3" class="empty">No subscribers yet.</td></tr><?php endif; ?>
        <?php foreach ($rows as $r): ?><tr><td><?= e($r['email']) ?></td><td><?= e($r['source_page'] ?? '') ?></td><td><?= e(date('M j, Y', strtotime($r['created_at'] . ' UTC'))) ?></td></tr><?php endforeach; ?>
        </tbody></table>
    <?php });
    exit;
}

// Quote requests list (dashboard)
$perPage = 25;
$pageNo = max(1, (int) ($_GET['page'] ?? 1));
$total = 0;
$quotes = $dbError ? [] : Database::quotes($filters, $perPage, ($pageNo - 1) * $perPage, $total);
$counts = $dbError ? [] : Database::statusCounts();
admin_layout('Quote requests', function () use ($quotes, $total, $filters, $pageNo, $perPage, $dbError, $counts) {
    $services = service_options();
    $pages = max(1, (int) ceil($total / $perPage)); ?>
    <div class="toolbar">
        <h1>Quote requests <small>(<?= (int) $total ?>)</small></h1>
        <a class="abtn" href="/admin/export?<?= e(http_build_query($filters)) ?>">Export CSV</a>
    </div>
    <?php if ($dbError): ?><p class="alert">Database unavailable: <?= e($dbError) ?>. New requests are still emailed and saved as files in <code>storage/leads</code>.</p><?php endif; ?>
    <div class="stat-cards">
        <?php foreach (['new' => 'New', 'contacted' => 'Contacted', 'proposal' => 'Proposal sent', 'won' => 'Won'] as $k => $label): ?>
            <a class="stat-card stat-card--<?= $k ?>" href="/admin?status=<?= $k ?>"><strong><?= (int) ($counts[$k] ?? 0) ?></strong><span><?= $label ?></span></a>
        <?php endforeach; ?>
    </div>
    <form class="filters-bar" method="get" action="/admin">
        <input type="search" name="q" placeholder="Search name, email, phone, book" value="<?= e($filters['q']) ?>">
        <select name="status"><option value="">All statuses</option><?php foreach (LeadService::STATUSES as $s): ?><option value="<?= $s ?>"<?= $filters['status'] === $s ? ' selected' : '' ?>><?= ucfirst($s) ?></option><?php endforeach; ?></select>
        <select name="service"><option value="">All services</option><?php foreach ($services as $k => $v): ?><option value="<?= e($k) ?>"<?= $filters['service'] === $k ? ' selected' : '' ?>><?= e($v) ?></option><?php endforeach; ?></select>
        <button class="abtn">Filter</button>
    </form>
    <div class="table-scroll">
    <table class="table">
        <thead><tr><th>Date</th><th>Name</th><th>Contact</th><th>Service / Book</th><th>Budget</th><th>Status</th></tr></thead>
        <tbody>
        <?php if (!$quotes): ?><tr><td colspan="6" class="empty">No quote requests yet.</td></tr><?php endif; ?>
        <?php foreach ($quotes as $q): ?>
            <tr onclick="location.href='/admin/quote?id=<?= (int) $q['id'] ?>'">
                <td><?= e(date('M j, g:i A', strtotime($q['created_at'] . ' UTC'))) ?></td>
                <td><a href="/admin/quote?id=<?= (int) $q['id'] ?>"><strong><?= e($q['name']) ?></strong></a></td>
                <td><?= e($q['email']) ?><br><small><?= e($q['phone'] ?? '') ?></small></td>
                <td>
                    <?php if (!empty($q['book_title'])): ?>
                        <?= e($q['book_title']) ?><br><small>Book inquiry</small>
                    <?php else: ?>
                        <?= e($services[$q['service'] ?? ''] ?? ($q['service'] ?? '')) ?>
                        <?php if ($q['package']): ?><br><small><?= e($q['package']) ?> package</small><?php endif; ?>
                    <?php endif; ?>
                </td>
                <td><?= e($q['budget'] ?? '') ?></td>
                <td><span class="badge badge--<?= e($q['status']) ?>"><?= e(ucfirst($q['status'])) ?></span></td>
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
<header class="abar"><a href="/admin" class="abar__logo"><img src="/assets/img/logo-white.webp" alt="Calvary Publishers" height="36"></a>
<nav><a href="/admin">Quote requests</a><a href="/admin/subscribers">Subscribers</a><a href="/" target="_blank">View site</a><a href="/admin/logout">Log out</a></nav></header>
<main class="amain"><?php if ($m = flash('admin_msg')): ?><p class="alert alert--info"><?= e($m) ?></p><?php endif; ?>
<?php $content(); ?></main>
<?php else: $content(); endif; ?>
</body></html>
<?php }
