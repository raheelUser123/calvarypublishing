<?php
/**
 * Application bootstrap: config, sessions, autoloading, helpers.
 */
define('BASE_PATH', dirname(__DIR__));

require BASE_PATH . '/config/config.php';

if (file_exists(BASE_PATH . '/vendor/autoload.php')) {
    require BASE_PATH . '/vendor/autoload.php';
}

error_reporting(E_ALL);
ini_set('display_errors', config('debug') ? '1' : '0');
ini_set('log_errors', '1');
ini_set('error_log', BASE_PATH . '/storage/logs/php-error.log');
date_default_timezone_set('America/Chicago');

if (session_status() === PHP_SESSION_NONE) {
    session_set_cookie_params([
        'lifetime' => 0,
        'path'     => '/',
        'secure'   => !empty($_SERVER['HTTPS']) && $_SERVER['HTTPS'] !== 'off',
        'httponly' => true,
        'samesite' => 'Lax',
    ]);
    session_name('calvary_sid');
    session_start();
}

require BASE_PATH . '/includes/helpers.php';
require BASE_PATH . '/includes/seo.php';
require BASE_PATH . '/includes/covers.php';
require BASE_PATH . '/includes/icons.php';
require BASE_PATH . '/includes/blog.php';
require BASE_PATH . '/lib/Database.php';
require BASE_PATH . '/lib/Mailer.php';
require BASE_PATH . '/lib/LeadService.php';

capture_utm();
