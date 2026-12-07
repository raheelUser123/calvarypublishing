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
    'portfolio'            => 'portfolio',
    'bookstore'            => 'bookstore',
    'about-us'             => 'about',
    'contact-us'           => 'contact',
    'faq'                  => 'faq',
    'get-a-quote'          => 'get-a-quote',
    'privacy-policy'       => 'privacy-policy',
    'terms-and-conditions' => 'terms',
    'refund-policy'        => 'refund-policy',
    'thank-you'            => 'thank-you',
    'sms-terms'            => 'sms-terms',
];

// Legacy / alias redirects (301) — keep old URLs ranking.
$redirects = [
    'get-started' => 'get-a-quote', 'quote' => 'get-a-quote', 'request-a-quote' => 'get-a-quote', 'cart' => 'get-a-quote', 'checkout' => 'get-a-quote',
    'home' => '', 'index' => '', 'index.php' => '', 'about' => 'about-us', 'contact' => 'contact-us',
    'packages' => 'get-a-quote', 'pricing' => 'get-a-quote', 'articles' => 'blog', 'news' => 'blog', 'our-work' => 'portfolio', 'faqs' => 'faq',
    'ghostwriting' => 'ghostwriting-services', 'editing' => 'book-editing-services',
    'book-editing' => 'book-editing-services', 'cover-design' => 'book-cover-design',
    'formatting' => 'book-formatting', 'publishing' => 'book-publishing-services',
    'book-publishing' => 'book-publishing-services', 'marketing' => 'book-marketing-services',
    'book-marketing' => 'book-marketing-services', 'audiobook' => 'audiobook-production',
    'author-website' => 'author-website-design', 'childrens-book' => 'childrens-book-illustration',
    'childrens-books' => 'childrens-book-illustration', 'writing-coach' => 'book-writing-coach', 'proofreading' => 'proofreading-services',
    'ebook' => 'ebook-creation', 'printing' => 'book-printing', 'distribution' => 'global-book-distribution',
    'translation' => 'book-translation', 'royalties' => 'book-royalties', 'blogs' => 'blog', 'store' => 'bookstore',
];

if (isset($redirects[$path])) {
    redirect('/' . $redirects[$path], in_array($path, ['packages', 'pricing'], true) ? 302 : 301);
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
    case $path === 'blog':
        $category = null;
        require BASE_PATH . '/pages/blog.php';
        break;
    case $path === 'blog/feed.xml' || $path === 'feed':
        require BASE_PATH . '/pages/blog-feed.php';
        break;
    case preg_match('#^blog/category/([a-z0-9-]+)$#', $path, $m) && isset(blog_categories()[$m[1]]):
        $category = $m[1];
        require BASE_PATH . '/pages/blog.php';
        break;
    case preg_match('#^blog/([a-z0-9-]+)$#', $path, $m) && blog_post($m[1]):
        $post = blog_post($m[1]);
        require BASE_PATH . '/pages/blog-post.php';
        break;
    case preg_match('#^bookstore/([a-z0-9-]+)$#', $path, $m) && book_by_slug($m[1]):
        $book = book_by_slug($m[1]);
        require BASE_PATH . '/pages/book.php';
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
