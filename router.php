<?php
/**
 * Router for PHP's built-in dev server:
 *   php -S localhost:8000 router.php
 */
$path = parse_url($_SERVER['REQUEST_URI'], PHP_URL_PATH);
$file = __DIR__ . $path;
if ($path !== '/' && is_file($file) && strpos($path, '/assets/') === 0) {
    return false; // serve static asset
}
if (in_array($path, ['/robots.txt', '/favicon.ico', '/site.webmanifest'], true) && is_file($file)) {
    return false;
}
require __DIR__ . '/index.php';
