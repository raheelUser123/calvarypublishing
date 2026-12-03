<?php
$page = [
    'title'       => 'About Calvary Publishers | Christian Book Publishing Company',
    'description' => 'Calvary Publishers is a faith-driven, full-service publishing company helping authors write, publish and market books that inspire faith, hope and purpose.',
    'keywords'    => 'about calvary publishers, christian publishing company, faith based publisher, book publishing company',
    'breadcrumbs' => ['About Us' => '/about-us'],
];
require BASE_PATH . '/includes/header.php';
component('page-hero', ['title' => 'About <span>Calvary Publishers</span>', 'eyebrow' => 'Faith. Hope. Inspiration.', 'text' => 'One story at a time, we help authors share messages that change lives.', 'crumbs' => ['About Us' => '/about-us']]);
$books = data('books');
?>
<section class="section intro">
    <div class="container intro__inner">
        <div class="intro__content">
            <p class="eyebrow">Our story</p>
            <h2 class="section-title section-title--left">Publishing With <span>Purpose</span></h2>
            <p>Calvary Publishers was founded on a simple conviction: stories of faith, hope and redemption deserve to be told with excellence. Too many authors with powerful messages were left with two poor choices — wait years for a traditional publisher, or struggle alone through self-publishing.</p>
            <p>We built a third way. Our team of writers, editors, designers and marketers gives every author the quality of a major publishing house, while you keep full creative control, full ownership and 100% of your royalties.</p>
            <p>Our name points to the heart of our mission. Just as Calvary represents hope offered to all, we believe every person has a story worth sharing — and we are honored to help tell it.</p>
        </div>
        <div class="intro__visual" aria-hidden="true">
            <div class="mockup">
                <img class="mockup__book mockup__book--back" src="<?= e(book_image($books[1])) ?>" alt="" width="400" height="600" loading="lazy">
                <img class="mockup__book mockup__book--front" src="<?= e(book_image($books[9])) ?>" alt="" width="400" height="600" loading="lazy">
                <div class="mockup__card mockup__card--1"><?= icon('heart') ?><span><strong>Faith-Centered</strong>Grace &amp; truth in every page</span></div>
                <div class="mockup__card mockup__card--2"><?= icon('award') ?><span><strong>Excellence</strong>Industry-standard quality</span></div>
            </div>
        </div>
    </div>
</section>

<section class="section values">
    <div class="container">
        <div class="section-head">
            <p class="eyebrow">What guides us</p>
            <h2 class="section-title">Our Mission &amp; <span>Values</span></h2>
        </div>
        <div class="features__grid">
            <?php foreach ([
                ['target', 'Our Mission', 'To help authors publish books that inspire faith, hope and purpose — with excellence, integrity and care.'],
                ['globe', 'Our Vision', 'A world where every life-changing story finds the readers who need it.'],
                ['shield', 'Integrity', 'Honest advice, transparent pricing and no surprises — ever.'],
                ['heart', 'Servant Leadership', 'We serve authors first, treating every manuscript like our own.'],
                ['award', 'Excellence', 'Work that honors your message and stands beside any major publisher.'],
                ['users', 'Partnership', 'You are never alone — your dedicated team walks with you start to finish.'],
            ] as [$ic, $t, $d]): ?>
                <div class="feature"><span class="feature__icon"><?= icon($ic) ?></span><h3><?= e($t) ?></h3><p><?= e($d) ?></p></div>
            <?php endforeach; ?>
        </div>
    </div>
</section>
<?php
component('stats');
component('why-us');
component('process');
component('testimonials');
component('cta-banner');
require BASE_PATH . '/includes/footer.php';
