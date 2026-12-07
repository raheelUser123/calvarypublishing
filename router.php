<?php
/**
 * Router for PHP's built-in dev server:
 *   php -S localhost:8000 router.php
 */
$path = parse_url($_SERVER['REQUEST_URI'], PHP_URL_PATH);
$file = realpath(__DIR__ . rawurldecode($path));
$assets = __DIR__ . DIRECTORY_SEPARATOR . 'assets' . DIRECTORY_SEPARATOR;
if ($file && is_file($file) && strpos($file, $assets) === 0) {
    return false; // serve static asset
}
if (in_array($path, ['/robots.txt', '/favicon.ico', '/site.webmanifest'], true) && $file && is_file($file)) {
    return false;
}
require __DIR__ . '/index.php';
