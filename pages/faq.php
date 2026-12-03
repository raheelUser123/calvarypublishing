<?php
$faqs = data('faqs');
$page = [
    'title'       => 'Book Publishing FAQs | Calvary Publishers',
    'description' => 'Answers to common questions about publishing with Calvary Publishers: costs, timelines, rights and royalties, distribution, ghostwriting and marketing.',
    'keywords'    => 'book publishing faq, self publishing questions, how to publish a book, publishing costs, book royalties',
    'breadcrumbs' => ['FAQ' => '/faq'],
    'schema'      => [faq_schema($faqs)],
];
require BASE_PATH . '/includes/header.php';
component('page-hero', ['title' => 'Frequently Asked <span>Questions</span>', 'eyebrow' => 'Help center', 'text' => 'Everything you need to know about publishing your book with us.', 'crumbs' => ['FAQ' => '/faq']]);
component('faq', ['faqs' => $faqs]);
component('cta-banner');
require BASE_PATH . '/includes/footer.php';
