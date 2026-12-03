<?php
$page = [
    'title'       => 'Book Publishing Services | Writing, Editing, Design & Marketing',
    'description' => 'Explore Calvary Publishers\' complete book services: ghostwriting, editing, cover design, formatting, children\'s illustration, audiobooks, author websites, publishing and marketing.',
    'keywords'    => 'book publishing services, self publishing services, author services, book writing services, publishing company services',
    'breadcrumbs' => ['Services' => '/services'],
];
require BASE_PATH . '/includes/header.php';
component('page-hero', ['title' => 'Book Publishing <span>Services</span>', 'eyebrow' => 'Everything your book needs', 'text' => 'Choose a single service or let us handle your entire journey — from blank page to bestseller shelf.', 'crumbs' => ['Services' => '/services']]);
component('services-grid');
component('process');
component('cta-banner');
component('packages');
component('faq');
require BASE_PATH . '/includes/footer.php';
