<?php
$page = [
    'title'       => 'Calvary Publishers | Christian & Self-Publishing Services for Authors',
    'description' => 'Calvary Publishers is a full-service book publishing company. Ghostwriting, editing, cover design, formatting, audiobooks, Amazon publishing and book marketing — keep 100% of your rights and royalties.',
    'keywords'    => 'book publishing services, christian book publishing, self publishing company, publish my book, ghostwriting services, book editing services, book cover design, book marketing services, amazon kdp publishing, christian publishers',
    'body_class'  => 'home',
    'schema'      => [faq_schema(array_slice(data('faqs'), 0, 6))],
];
require BASE_PATH . '/includes/header.php';
$books = data('books');
$left = [$books[12], $books[4], $books[10], $books[6], $books[14]];
$right = [$books[1], $books[3], $books[11], $books[15], $books[8]];
?>

<section class="hero2">
    <div class="container hero2__inner">
        <h1>Publish your book <span class="accent">beautifully</span> — without the stress.</h1>
        <p class="hero2__text">Everything your book needs, under one roof. <a href="/book-editing-services">Editing</a>, <a href="/book-cover-design">design</a>, <a href="/book-publishing-services">publishing</a>, and <a href="/book-marketing-services">marketing</a>, handled by one caring team instead of a dozen different vendors. You bring the message. We turn it into a finished book readers can find, hold and share.</p>
    </div>
    <div class="showcase" aria-hidden="true">
        <svg class="showcase__swoosh" viewBox="0 0 1440 300" preserveAspectRatio="none"><defs><linearGradient id="sw" x1="0" x2="1"><stop offset="0" stop-color="#e30b1f" stop-opacity="0"/><stop offset=".25" stop-color="#e30b1f" stop-opacity=".85"/><stop offset=".75" stop-color="#e30b1f" stop-opacity=".9"/><stop offset="1" stop-color="#f6a0a8" stop-opacity=".2"/></linearGradient></defs><path d="M20 290 C 260 150, 520 120, 640 150 C 700 165, 760 120, 860 70 C 980 10, 1000 120, 980 140 C 1040 120, 1250 70, 1420 50" fill="none" stroke="url(#sw)" stroke-width="26" stroke-linecap="round"/></svg>
        <div class="showcase__fan showcase__fan--left"><?php foreach ($left as $b): ?><img src="<?= e(book_image($b)) ?>" alt="" width="400" height="600"><?php endforeach; ?></div>
        <div class="ereader">
            <div class="ereader__screen">
                <p class="ereader__chapter">Chapter 1</p>
                <p class="ereader__sub">The Road That Led Me Home</p>
                <hr>
                <p class="ereader__body">Every story begins somewhere quiet. Mine began at a kitchen table, long after everyone else had gone to bed, with a notebook my grandmother gave me and a promise I had made to God years before. I did not know then that the pages I filled would one day reach readers I would never meet — or that the hardest seasons of my life would become the most hopeful chapters of all. This is the story of how a simple calling became a book.</p>
            </div>
            <span class="ereader__brand">Calvary</span>
        </div>
        <div class="showcase__fan showcase__fan--right"><?php foreach ($right as $b): ?><img src="<?= e(book_image($b)) ?>" alt="" width="400" height="600"><?php endforeach; ?></div>
    </div>
    <div class="container">
        <?php component('trust-row'); ?>
    </div>
</section>

<?php component('platforms'); ?>

<?php component('why'); ?>

<?php component('author-videos'); ?>

<?php component('bookstore'); ?>

<?php component('services-split'); ?>

<?php component('client-books'); ?>

<?php component('reviews'); ?>

<?php component('resources'); ?>

<?php component('faq'); ?>

<?php require BASE_PATH . '/includes/footer.php'; ?>
