<?php
header('Content-Type: application/xml; charset=utf-8');
$lastmod = date('Y-m-d', filemtime(BASE_PATH . '/data/services.php'));
$entries = [
    ['', '1.0', 'weekly'],
    ['services', '0.9', 'monthly'],
];
foreach (array_keys(data('services')) as $slug) {
    $entries[] = [$slug, '0.9', 'monthly'];
}
foreach (['packages' => '0.8', 'portfolio' => '0.8', 'about-us' => '0.7', 'contact-us' => '0.7', 'faq' => '0.6', 'get-started' => '0.6', 'privacy-policy' => '0.3', 'terms-and-conditions' => '0.3', 'refund-policy' => '0.3'] as $slug => $prio) {
    $entries[] = [$slug, $prio, 'yearly'];
}
echo '<?xml version="1.0" encoding="UTF-8"?>' . "\n";
echo '<urlset xmlns="http://www.sitemaps.org/schemas/sitemap/0.9">' . "\n";
foreach ($entries as [$slug, $prio, $freq]) {
    echo "  <url><loc>" . e(url($slug)) . "</loc><lastmod>$lastmod</lastmod><changefreq>$freq</changefreq><priority>$prio</priority></url>\n";
}
echo '</urlset>';
