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
?>

<section class="hero">
    <div class="hero__bg" aria-hidden="true"></div>
    <div class="container hero__inner">
        <div class="hero__content">
            <p class="eyebrow eyebrow--light"><?= icon('dove', 'icon icon--xs') ?> Faith. Hope. Inspiration.</p>
            <h1 class="hero__title">Publish the Book <em>God Placed</em> on Your Heart</h1>
            <p class="hero__text">Calvary Publishers is a full-service Christian and independent publishing house. Our writers, editors, designers and marketers turn your manuscript — or just your idea — into a beautifully published book available worldwide.</p>
            <ul class="hero__list">
                <li><?= icon('check-circle') ?> Ghostwriting, editing &amp; design</li>
                <li><?= icon('check-circle') ?> Print, ebook &amp; audiobook</li>
                <li><?= icon('check-circle') ?> Amazon &amp; 40,000+ retailers</li>
                <li><?= icon('check-circle') ?> Keep 100% of your royalties</li>
            </ul>
            <div class="hero__actions">
                <button type="button" class="btn btn--red btn--lg" data-open-modal>Start Publishing Today</button>
                <a href="<?= e(tel_link()) ?>" class="hero__call">
                    <span class="hero__call-icon"><?= icon('phone') ?></span>
                    <span><small>Free consultation</small><strong><?= e(config('phone')) ?></strong></span>
                </a>
            </div>
            <div class="hero__trust">
                <div class="hero__avatars" aria-hidden="true"><span>J</span><span>M</span><span>R</span><span>+</span></div>
                <p><strong>Authors across the U.S. &amp; beyond</strong><br>trust us with their stories</p>
            </div>
        </div>
        <div class="hero__form" id="form">
            <?php component('lead-form', [
                'form_type' => 'lead', 'id_prefix' => 'hero', 'compact' => true,
                'title' => 'Get a <span>Free</span> Publishing Consultation',
                'subtitle' => 'Share a few details and our team will contact you within one business day.',
                'button' => 'Get My Free Consultation',
            ]); ?>
        </div>
    </div>
</section>

<?php component('platforms'); ?>

<section class="section intro">
    <div class="container intro__inner">
        <div class="intro__content">
            <p class="eyebrow">Welcome to Calvary Publishers</p>
            <h2 class="section-title section-title--left">Where Your Story Becomes a <span>Legacy</span></h2>
            <p>Every book begins with a calling — a testimony to share, a lesson to teach, a story that will not let you go. At Calvary Publishers, we exist to help authors answer that call with excellence.</p>
            <p>Whether you are a pastor turning sermons into a book, a parent writing a children's story, a leader sharing hard-won wisdom or a first-time novelist, our team handles every detail of writing, editing, design, publishing and marketing — while you keep full ownership of your work.</p>
            <ul class="checklist checklist--2col">
                <li><?= icon('check') ?> Faith-centered team</li>
                <li><?= icon('check') ?> Dedicated project manager</li>
                <li><?= icon('check') ?> Transparent flat-rate pricing</li>
                <li><?= icon('check') ?> Worldwide distribution</li>
            </ul>
            <div class="btn-row">
                <button type="button" class="btn btn--red" data-open-modal>Get a Free Quote</button>
                <a href="/about-us" class="btn btn--outline">About Our Team</a>
            </div>
        </div>
        <div class="intro__visual" aria-hidden="true">
            <div class="mockup">
                <img class="mockup__book mockup__book--back" src="<?= e(book_image($books[2])) ?>" alt="" width="400" height="600" loading="lazy">
                <img class="mockup__book mockup__book--front" src="<?= e(book_image($books[0])) ?>" alt="" width="400" height="600" loading="lazy">
                <div class="mockup__card mockup__card--1"><?= icon('book-open') ?><span><strong>Print + Ebook</strong>Paperback, hardcover &amp; Kindle</span></div>
                <div class="mockup__card mockup__card--2"><?= icon('headphones') ?><span><strong>Audiobook</strong>Audible &amp; Apple Books</span></div>
            </div>
        </div>
    </div>
</section>

<?php component('services-grid'); ?>

<?php component('stats'); ?>

<?php component('process'); ?>

<?php component('cta-banner'); ?>

<?php component('portfolio', ['limit' => 10]); ?>

<?php component('why-us'); ?>

<?php component('packages'); ?>

<?php component('testimonials'); ?>

<?php component('faq'); ?>

<section class="section contact-strip" id="contact">
    <div class="container contact-strip__inner">
        <div class="contact-strip__info">
            <p class="eyebrow">Let's talk</p>
            <h2 class="section-title section-title--left">Start Your Publishing <span>Journey Today</span></h2>
            <p>Tell us about your book and we'll build a custom publishing plan around your goals, timeline and budget.</p>
            <ul class="contact-list">
                <li><span><?= icon('phone') ?></span><div><small>Call us</small><a href="<?= e(tel_link()) ?>"><?= e(config('phone')) ?></a></div></li>
                <li><span><?= icon('mail') ?></span><div><small>Email us</small><a href="mailto:<?= e(config('email')) ?>"><?= e(config('email')) ?></a></div></li>
                <li><span><?= icon('clock') ?></span><div><small>Office hours</small><p><?= e(config('hours')) ?></p></div></li>
            </ul>
        </div>
        <div class="contact-strip__form">
            <?php component('lead-form', ['form_type' => 'quote', 'id_prefix' => 'home', 'title' => 'Request a <span>Custom Quote</span>', 'button' => 'Send My Request']); ?>
        </div>
    </div>
</section>

<?php require BASE_PATH . '/includes/footer.php'; ?>
