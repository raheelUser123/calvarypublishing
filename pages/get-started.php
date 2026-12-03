<?php
$page = [
    'title'       => 'Get Started | Request a Free Publishing Quote | Calvary Publishers',
    'description' => 'Start your book today. Request a free, no-obligation quote for ghostwriting, editing, design, publishing or marketing from Calvary Publishers.',
    'keywords'    => 'publish my book, book publishing quote, get started publishing, free publishing consultation',
    'breadcrumbs' => ['Get Started' => '/get-started'],
];
require BASE_PATH . '/includes/header.php';
component('page-hero', ['title' => 'Start Your <span>Book</span> Today', 'eyebrow' => 'Free consultation', 'text' => 'Answer a few quick questions and we will prepare a custom plan and quote for your book.', 'crumbs' => ['Get Started' => '/get-started']]);
?>
<section class="section">
    <div class="container narrow" id="form">
        <div class="card-form">
            <?php component('lead-form', ['form_type' => 'quote', 'id_prefix' => 'gs', 'title' => 'Tell Us About <span>Your Book</span>', 'button' => 'Get My Custom Quote']); ?>
        </div>
    </div>
</section>
<?php
component('process');
require BASE_PATH . '/includes/footer.php';
