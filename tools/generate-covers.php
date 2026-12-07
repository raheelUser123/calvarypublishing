<?php
/**
 * Regenerates the placeholder SVG book covers in assets/img/books/.
 * Usage: php tools/generate-covers.php
 */
if (PHP_SAPI !== 'cli') { http_response_code(404); exit; }
define('BASE_PATH', dirname(__DIR__));
require BASE_PATH . '/includes/covers.php';
$books = require BASE_PATH . '/data/books.php';
foreach ($books as $b) {
    if (isset($b['edition'])) continue;
    file_put_contents(BASE_PATH . '/assets/img/books/' . $b['slug'] . '.svg', book_cover_svg($b));
    echo "✓ {$b['slug']}.svg\n";
}
