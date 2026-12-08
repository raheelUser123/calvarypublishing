<?php
$page = [
    'title'       => 'Calvary Publishers | Christian & Self-Publishing Services for Authors',
    'description' => 'Calvary Publishers is a full-service book publishing company. Ghostwriting, editing, cover design, formatting, audiobooks, Amazon publishing and book marketing. Keep 100% of your rights and royalties.',
    'keywords'    => 'book publishing services, christian book publishing, self publishing company, publish my book, ghostwriting services, book editing services, book cover design, book marketing services, amazon kdp publishing, christian publishers',
    'body_class'  => 'home',
    'schema'      => [faq_schema(data('faqs'))],
];
require BASE_PATH . '/includes/header.php';
$books = showcase_books();
$left = array_slice($books, 0, 5);
$right = array_slice($books, -5);
?>

<section class="hero2">
    <div class="container hero2__inner">
        <p class="kicker kicker--caps">Full-Service Book Publishing</p>
        <h1>Publish your book <span class="accent">beautifully</span> without the stress.</h1>
        <p class="hero2__text">Everything your book needs, under one roof. <a href="/book-editing-services">Editing</a>, <a href="/book-cover-design">design</a>, <a href="/book-publishing-services">publishing</a>, and <a href="/book-marketing-services">marketing</a>, handled by one caring team. We help turn your manuscript into a finished book readers can find, hold and share.</p>
        <div class="hero2__actions btn-row btn-row--center">
            <button type="button" class="btn btn--red btn--lg" data-open-modal>Start Your Book <?= icon('arrow', 'icon icon--xs') ?></button>
            <a href="/bookstore" class="btn btn--outline-red btn--lg">Browse Our Books</a>
        </div>
    </div>
    <div class="showcase" aria-hidden="true">
        <div class="showcase__halo"></div>
        <div class="showcase__fan showcase__fan--left"><?php foreach ($left as $b): ?><img src="<?= e(book_image($b)) ?>" alt="" width="400" height="600"><?php endforeach; ?></div>
        <div class="ereader">
            <div class="ereader__screen">
                <p class="ereader__chapter">Chapter 1</p>
                <p class="ereader__sub">The Road That Led Me Home</p>
                <hr>
                <p class="ereader__body">Every story begins somewhere quiet. Mine began at a kitchen table, long after everyone else had gone to bed, with a notebook my grandmother gave me and a promise I had made to God years before. I did not know then that the pages I filled would one day reach readers I would never meet or that the hardest seasons of my life would become the most hopeful chapters of all. This is the story of how a simple calling became a book.</p>
            </div>
            <span class="ereader__brand">Calvary</span>
        </div>
        <div class="showcase__fan showcase__fan--right"><?php foreach ($right as $b): ?><img src="<?= e(book_image($b)) ?>" alt="" width="400" height="600"><?php endforeach; ?></div>
    </div>
    <div class="container">
        <ul class="hero2__steps" aria-label="Publishing services">
            <li><a href="/book-editing-services"><strong>Refine Your Manuscript</strong><span>Work with an editor to strengthen your draft and preserve your voice.</span></a></li>
            <li><a href="/book-cover-design"><strong>Design Your Book</strong><span>Get a custom cover and a professionally formatted interior.</span></a></li>
            <li><a href="/book-publishing-services"><strong>Publish and Reach Readers</strong><span>Prepare your book for print, ebook, and distribution.</span></a></li>
        </ul>
        <?php component('trust-row'); ?>
    </div>
</section>

<?php component('platforms'); ?>

<?php component('why'); ?>

<?php component('author-stories'); ?>

<?php component('bookstore'); ?>

<?php component('services-split'); ?>

<?php component('client-books'); ?>

<?php component('reviews'); ?>

<?php
$featuredResources = array_filter([
    blog_post('the-complete-guide-to-publishing-a-book-in-the-usa'),
    blog_post('how-to-choose-the-right-publishing-company-for-your-book'),
    blog_post('from-draft-to-shelf-the-full-set-of-services-behind-a-finished-book'),
]);
component('resources', ['posts' => $featuredResources]);
?>

<?php component('faq'); ?>

<?php require BASE_PATH . '/includes/footer.php'; ?>
