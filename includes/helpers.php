<?php
/**
 * General helpers.
 */

function e($value): string
{
    return htmlspecialchars((string) $value, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8');
}

function url(string $path = ''): string
{
    $path = ltrim($path, '/');
    return config('url') . '/' . $path;
}

/** Relative link (keeps links working on localhost and staging). */
function link_to(string $path = ''): string
{
    return BASE_URI . '/' . ltrim($path, '/');
}

/** Output-buffer callback: add BASE_URI to root-relative URLs in HTML (sub-folder installs). */
function prefix_base_uri(string $html): string
{
    $isHtml = true;
    foreach (headers_list() as $h) {
        if (stripos($h, 'content-type:') === 0 && stripos($h, 'text/html') === false) {
            $isHtml = false;
        }
    }
    if (!$isHtml || BASE_URI === '') {
        return $html;
    }
    $b = preg_quote(BASE_URI, '#');
    // Attributes: href="/x", src='/x', action="/x", data-*="/x" — skip "//cdn" and already-prefixed URLs.
    $html = preg_replace('#(\s(?:href|src|action|poster|data-[a-z-]+)=(["\']))/(?!/)(?!' . ltrim($b, '/') . '(?:/|\2))#i', '$1' . BASE_URI . '/', $html);
    // Inline CSS: url(/x) / url('/x')
    $html = preg_replace('#url\((["\']?)/(?!/)(?!' . ltrim($b, '/') . '/)#i', 'url($1' . BASE_URI . '/', $html);
    return $html;
}

function asset(string $path): string
{
    $file = BASE_PATH . '/assets/' . ltrim($path, '/');
    $v = file_exists($file) ? substr(md5((string) filemtime($file)), 0, 8) : '1';
    return '/assets/' . ltrim($path, '/') . '?v=' . $v; // prefixed by prefix_base_uri() in sub-folders
}

function current_path(): string
{
    $path = rawurldecode(parse_url($_SERVER['REQUEST_URI'] ?? '/', PHP_URL_PATH) ?: '/');
    if (BASE_URI !== '' && stripos($path, BASE_URI) === 0) {
        $path = substr($path, strlen(BASE_URI)) ?: '/';
    }
    return '/' . trim($path, '/');
}

function is_active(string $path): string
{
    $current = current_path();
    $path = '/' . trim($path, '/');
    return ($current === $path || ($path !== '/' && strpos($current, $path . '/') === 0)) ? ' is-active' : '';
}

function csrf_token(): string
{
    if (empty($_SESSION['csrf_token'])) {
        $_SESSION['csrf_token'] = bin2hex(random_bytes(32));
    }
    return $_SESSION['csrf_token'];
}

function csrf_field(): string
{
    return '<input type="hidden" name="csrf_token" value="' . e(csrf_token()) . '">';
}

function verify_csrf(?string $token): bool
{
    return is_string($token) && !empty($_SESSION['csrf_token']) && hash_equals($_SESSION['csrf_token'], $token);
}

function redirect(string $to, int $code = 302): void
{
    if (BASE_URI !== '' && isset($to[0]) && $to[0] === '/' && ($to[1] ?? '') !== '/') {
        $to = BASE_URI . $to;
    }
    header('Location: ' . $to, true, $code);
    exit;
}

function json_response(array $data, int $code = 200): void
{
    http_response_code($code);
    header('Content-Type: application/json; charset=utf-8');
    echo json_encode($data);
    exit;
}

function is_ajax(): bool
{
    return strtolower($_SERVER['HTTP_X_REQUESTED_WITH'] ?? '') === 'xmlhttprequest'
        || strpos($_SERVER['HTTP_ACCEPT'] ?? '', 'application/json') !== false;
}

function client_ip(): string
{
    foreach (['HTTP_CF_CONNECTING_IP', 'HTTP_X_FORWARDED_FOR', 'REMOTE_ADDR'] as $key) {
        if (!empty($_SERVER[$key])) {
            return trim(explode(',', $_SERVER[$key])[0]);
        }
    }
    return '';
}

function capture_utm(): void
{
    foreach (['utm_source', 'utm_medium', 'utm_campaign', 'utm_term', 'utm_content', 'gclid'] as $k) {
        if (!empty($_GET[$k])) {
            $_SESSION['utm'][$k] = substr((string) $_GET[$k], 0, 200);
        }
    }
    if (empty($_SESSION['landing_page'])) {
        $_SESSION['landing_page'] = substr($_SERVER['REQUEST_URI'] ?? '/', 0, 300);
        $_SESSION['referrer'] = substr($_SERVER['HTTP_REFERER'] ?? '', 0, 300);
    }
}

function tel_link(): string
{
    return 'tel:' . preg_replace('/[^0-9+]/', '', (string) config('phone_raw'));
}

function flash(string $key, $value = null)
{
    if ($value !== null) {
        $_SESSION['flash'][$key] = $value;
        return null;
    }
    $v = $_SESSION['flash'][$key] ?? null;
    unset($_SESSION['flash'][$key]);
    return $v;
}

/** Render a component partial with variables. */
function component(string $name, array $vars = []): void
{
    extract($vars, EXTR_SKIP);
    include BASE_PATH . '/includes/components/' . $name . '.php';
}

function data(string $name)
{
    static $cache = [];
    if (!isset($cache[$name])) {
        $cache[$name] = require BASE_PATH . '/data/' . $name . '.php';
    }
    return $cache[$name];
}

function service_options(): array
{
    $out = [];
    foreach (data('services') as $slug => $s) {
        $out[$slug] = $s['name'];
    }
    return $out;
}

/** Services split into the two mega-menu / footer groups. */
/** Bookstore genre labels. */
function book_genres(): array
{
    return ['christian' => 'Christian Living', 'fiction' => 'Fiction', 'memoir' => 'Memoir', 'children' => "Children's", 'self-help' => 'Self-Help', 'poetry' => 'Poetry', 'business' => 'Business', 'relationships' => 'Relationships', 'history' => 'History'];
}

/** Public showcase listings. The complete catalog remains available to detail routes. */
function showcase_books(): array
{
    return array_values(array_filter(data('books'), fn($book) => isset($book['edition'])));
}

function book_by_slug(string $slug): ?array
{
    foreach (array_merge(data('featured-books'), data('books')) as $b) {
        if ($b['slug'] === $slug) return $b;
    }
    return null;
}

function service_groups(): array
{
    $all = data('services');
    $groups = [
        'publish' => ['kicker' => 'Start here', 'title' => 'Publish Your Book', 'slugs' => ['book-publishing-services', 'book-writing-coach', 'ghostwriting-services', 'book-editing-services', 'book-cover-design', 'proofreading-services', 'book-formatting', 'ebook-creation', 'audiobook-production', 'childrens-book-illustration']],
        'grow'    => ['kicker' => 'Next steps', 'title' => 'Launch & Grow', 'slugs' => ['book-marketing-services', 'book-printing', 'global-book-distribution', 'book-translation', 'book-royalties', 'literary-agents', 'christian-book-publishing', 'author-website-design']],
    ];
    $used = [];
    foreach ($groups as &$g) {
        $g['items'] = [];
        foreach ($g['slugs'] as $s) {
            if (isset($all[$s])) { $g['items'][$s] = $all[$s]; $used[] = $s; }
        }
    }
    unset($g);
    foreach ($all as $s => $svc) { // any service not listed above goes in the first group
        if (!in_array($s, $used, true)) $groups['publish']['items'][$s] = $svc;
    }
    return $groups;
}

/** Short tagline for a service in the menu. */
function service_tagline(array $s): string
{
    static $map = [
        'Ghostwriting' => 'Your voice, professionally written',
        'Book Editing' => 'Developmental, line & copyediting',
        'Book Cover Design' => 'Custom, genre-perfect covers',
        'Book Formatting & Layout' => 'Print & ebook interior layout',
        'Christian Book Publishing' => 'Faith-centered publishing',
        "Children's Book Illustration" => 'Illustrations for young readers',
        'Book Publishing' => 'All-in-one, full rights ownership',
        'Book Marketing' => 'Launch plans, ads & branding',
        'Audiobook Production' => 'Studio narration & distribution',
        'Author Website Design' => 'A professional home for your books',
    ];
    return $s['tagline'] ?? $map[$s['name']] ?? mb_strimwidth($s['short'], 0, 48, '…');
}
