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
$entries[] = ['blog', '0.8', 'weekly'];
foreach (blog_categories() as $cat => $label) {
    if (blog_by_category($cat)) $entries[] = ['blog/category/' . $cat, '0.5', 'weekly'];
}
foreach (['portfolio' => '0.8', 'about-us' => '0.7', 'contact-us' => '0.7', 'faq' => '0.6', 'get-a-quote' => '0.8', 'bookstore' => '0.7', 'privacy-policy' => '0.3', 'terms-and-conditions' => '0.3', 'refund-policy' => '0.3', 'sms-terms' => '0.3'] as $slug => $prio) {
    $entries[] = [$slug, $prio, 'yearly'];
}
foreach (array_merge(data('featured-books'), showcase_books()) as $b) {
    $entries[] = ['bookstore/' . $b['slug'], '0.5', 'monthly'];
}
echo '<?xml version="1.0" encoding="UTF-8"?>' . "\n";
echo '<urlset xmlns="http://www.sitemaps.org/schemas/sitemap/0.9">' . "\n";
foreach ($entries as [$slug, $prio, $freq]) {
    echo "  <url><loc>" . e(url($slug)) . "</loc><lastmod>$lastmod</lastmod><changefreq>$freq</changefreq><priority>$prio</priority></url>\n";
}
foreach (blog_posts() as $post) {
    echo "  <url><loc>" . e(url('blog/' . $post['slug'])) . "</loc><lastmod>" . e($post['updated']) . "</lastmod><changefreq>monthly</changefreq><priority>0.7</priority><image:image xmlns:image=\"http://www.google.com/schemas/sitemap-image/1.1\"><image:loc>" . e(url(ltrim($post['image'], '/'))) . "</image:loc></image:image></url>\n";
}
echo '</urlset>';
