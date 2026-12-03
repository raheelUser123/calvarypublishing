<?php
/**
 * Front controller — clean SEO URLs for every page.
 */
require __DIR__ . '/includes/bootstrap.php';

$path = trim(current_path(), '/');

// Static routes => page file
$routes = [
    ''                     => 'home',
    'services'             => 'services',
    'packages'             => 'packages',
    'portfolio'            => 'portfolio',
    'about-us'             => 'about',
    'contact-us'           => 'contact',
    'faq'                  => 'faq',
    'get-a-quote'          => 'get-a-quote',
    'privacy-policy'       => 'privacy-policy',
    'terms-and-conditions' => 'terms',
    'refund-policy'        => 'refund-policy',
    'thank-you'            => 'thank-you',
];

// Legacy / alias redirects (301) — keep old URLs ranking.
$redirects = [
    'get-started' => 'get-a-quote', 'quote' => 'get-a-quote', 'request-a-quote' => 'get-a-quote', 'cart' => 'get-a-quote', 'checkout' => 'get-a-quote',
    'home' => '', 'index' => '', 'index.php' => '', 'about' => 'about-us', 'contact' => 'contact-us',
    'pricing' => 'packages', 'our-work' => 'portfolio', 'faqs' => 'faq',
    'ghostwriting' => 'ghostwriting-services', 'editing' => 'book-editing-services',
    'book-editing' => 'book-editing-services', 'cover-design' => 'book-cover-design',
    'formatting' => 'book-formatting', 'publishing' => 'book-publishing-services',
    'book-publishing' => 'book-publishing-services', 'marketing' => 'book-marketing-services',
    'book-marketing' => 'book-marketing-services', 'audiobook' => 'audiobook-production',
    'author-website' => 'author-website-design', 'childrens-book' => 'childrens-book-illustration',
];

if (isset($redirects[$path])) {
    redirect('/' . $redirects[$path], 301);
}

switch (true) {
    case $path === 'submit':
        require BASE_PATH . '/pages/submit.php';
        break;
    case $path === 'sitemap.xml':
        require BASE_PATH . '/pages/sitemap.php';
        break;
    case $path === 'admin' || strpos($path, 'admin/') === 0:
        require BASE_PATH . '/includes/admin.php';
        break;
    case isset($routes[$path]):
        require BASE_PATH . '/pages/' . $routes[$path] . '.php';
        break;
    case isset(data('services')[$path]):
        $slug = $path;
        $service = data('services')[$path];
        require BASE_PATH . '/pages/service.php';
        break;
    default:
        http_response_code(404);
        require BASE_PATH . '/pages/404.php';
}
