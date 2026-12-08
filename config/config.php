<?php
/**
 * Loads .env and exposes configuration through env() / config().
 */

function load_env(string $path): void
{
    if (!is_readable($path)) {
        return;
    }
    foreach (file($path, FILE_IGNORE_NEW_LINES | FILE_SKIP_EMPTY_LINES) as $line) {
        $line = trim($line);
        if ($line === '' || $line[0] === '#' || strpos($line, '=') === false) {
            continue;
        }
        [$key, $value] = array_map('trim', explode('=', $line, 2));
        // strip inline comments for unquoted values
        if ($value !== '' && $value[0] !== '"' && $value[0] !== "'") {
            $value = trim(preg_replace('/\s+#.*$/', '', $value));
        }
        if (strlen($value) >= 2 && ($value[0] === '"' || $value[0] === "'") && substr($value, -1) === $value[0]) {
            $value = substr($value, 1, -1);
        }
        if (getenv($key) === false) {
            putenv("$key=$value");
            $_ENV[$key] = $value;
        }
    }
}

function env(string $key, $default = null)
{
    $value = $_ENV[$key] ?? getenv($key);
    if ($value === false || $value === null || $value === '') {
        return $default;
    }
    $lower = strtolower((string) $value);
    if ($lower === 'true') return true;
    if ($lower === 'false') return false;
    return $value;
}

load_env(dirname(__DIR__) . '/.env');

$GLOBALS['CONFIG'] = [
    'env'      => env('APP_ENV', 'production'),
    'debug'    => (bool) env('APP_DEBUG', false),
    'url'      => rtrim((string) env('SITE_URL', 'https://calvarypublishers.com'), '/'),
    'name'     => env('SITE_NAME', 'Calvary Publishers'),
    'tagline'  => 'Faith. Hope. Inspiration. — one story at a time.',
    'phone'    => env('SITE_PHONE', '+1 (800) 555-0199'),
    'phone_raw'=> env('SITE_PHONE_RAW', '+18005550199'),
    'email'    => env('SITE_EMAIL', 'info@calvarypublishers.com'),
    'address'  => env('SITE_ADDRESS', '123 Main Street, Suite 100, Dallas, TX 75201, USA'),
    'hours'    => env('SITE_HOURS', 'Mon – Fri: 9:00 AM – 6:00 PM (CST)'),
    'whatsapp' => env('WHATSAPP_NUMBER', ''),
    'social'   => array_filter([
        'facebook'  => env('SOCIAL_FACEBOOK', ''),
        'instagram' => env('SOCIAL_INSTAGRAM', ''),
        'linkedin'  => env('SOCIAL_LINKEDIN', ''),
        'x'         => env('SOCIAL_X', ''),
        'youtube'   => env('SOCIAL_YOUTUBE', ''),
    ]),
    'smtp' => [
        'host'      => env('SMTP_HOST', ''),
        'port'      => (int) env('SMTP_PORT', 465),
        'secure'    => env('SMTP_SECURE', 'ssl'),
        'username'  => env('SMTP_USERNAME', ''),
        'password'  => env('SMTP_PASSWORD', ''),
        'from'      => env('SMTP_FROM_EMAIL', env('SITE_EMAIL', 'info@calvarypublishers.com')),
        'from_name' => env('SMTP_FROM_NAME', 'Calvary Publishers'),
        'notify'    => env('LEADS_NOTIFY_EMAIL', env('SITE_EMAIL', '')),
        'autoreply' => (bool) env('SEND_AUTOREPLY', true),
    ],
    'recaptcha' => [
        'site_key'   => (string) env('RECAPTCHA_SITE_KEY', ''),
        'secret_key' => (string) env('RECAPTCHA_SECRET_KEY', ''),
        'min_score'  => filter_var(env('RECAPTCHA_MIN_SCORE', 0.5), FILTER_VALIDATE_FLOAT, [
            'options' => ['min_range' => 0, 'max_range' => 1, 'default' => 0.5],
        ]),
    ],
    'admin' => [
        'username' => env('ADMIN_USERNAME', 'admin'),
        'hash'     => env('ADMIN_PASSWORD_HASH', ''),
    ],
    'analytics' => [
        'ga'   => env('GOOGLE_ANALYTICS_ID', ''),
        'gtm'  => env('GOOGLE_TAG_MANAGER_ID', ''),
        'gsv'  => env('GOOGLE_SITE_VERIFICATION', ''),
        'chat' => env('LIVE_CHAT_SCRIPT_URL', ''),
    ],
];

function config(string $path, $default = null)
{
    $value = $GLOBALS['CONFIG'];
    foreach (explode('.', $path) as $segment) {
        if (!is_array($value) || !array_key_exists($segment, $value)) {
            return $default;
        }
        $value = $value[$segment];
    }
    return $value;
}
