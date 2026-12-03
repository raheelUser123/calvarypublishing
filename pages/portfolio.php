<?php
$page = [
    'title'       => 'Book Portfolio | Covers & Books We Published | Calvary Publishers',
    'description' => 'Browse the Calvary Publishers portfolio — Christian books, fiction, memoirs, children\'s books, poetry, self-help and business titles designed and published for our authors.',
    'keywords'    => 'book portfolio, book cover portfolio, published books, christian books published, self published books examples',
    'breadcrumbs' => ['Portfolio' => '/portfolio'],
];
require BASE_PATH . '/includes/header.php';
component('page-hero', ['title' => 'Our <span>Portfolio</span>', 'eyebrow' => 'Stories we are proud of', 'text' => 'Every cover represents an author who trusted us with their message. Filter by genre to explore our work.', 'crumbs' => ['Portfolio' => '/portfolio']]);
component('portfolio');
component('stats');
component('testimonials');
component('cta-banner');
require BASE_PATH . '/includes/footer.php';
