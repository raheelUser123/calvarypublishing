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
    return '/' . ltrim($path, '/');
}

function asset(string $path): string
{
    $file = BASE_PATH . '/assets/' . ltrim($path, '/');
    $v = file_exists($file) ? substr(md5((string) filemtime($file)), 0, 8) : '1';
    return '/assets/' . ltrim($path, '/') . '?v=' . $v;
}

function current_path(): string
{
    $path = parse_url($_SERVER['REQUEST_URI'] ?? '/', PHP_URL_PATH) ?: '/';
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
