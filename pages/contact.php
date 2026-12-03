<?php
$page = [
    'title'       => 'Contact Calvary Publishers | Free Publishing Consultation',
    'description' => 'Contact Calvary Publishers for a free consultation about ghostwriting, editing, cover design, publishing or marketing your book. Call, email or send us a message today.',
    'keywords'    => 'contact book publisher, publishing consultation, christian publisher contact, get a publishing quote',
    'breadcrumbs' => ['Contact Us' => '/contact-us'],
];
require BASE_PATH . '/includes/header.php';
component('page-hero', ['title' => 'Contact <span>Us</span>', 'eyebrow' => 'We would love to hear from you', 'text' => 'Schedule your free consultation and get a custom publishing plan for your book.', 'crumbs' => ['Contact Us' => '/contact-us']]);
?>
<section class="section contact-strip" id="form">
    <div class="container contact-strip__inner">
        <div class="contact-strip__info">
            <p class="eyebrow">Get in touch</p>
            <h2 class="section-title section-title--left">Let's Talk About <span>Your Book</span></h2>
            <p>Whether you have a finished manuscript or just an idea, our publishing consultants will help you understand your options — with no pressure and no obligation.</p>
            <ul class="contact-list">
                <li><span><?= icon('phone') ?></span><div><small>Call us</small><a href="<?= e(tel_link()) ?>"><?= e(config('phone')) ?></a></div></li>
                <li><span><?= icon('mail') ?></span><div><small>Email us</small><a href="mailto:<?= e(config('email')) ?>"><?= e(config('email')) ?></a></div></li>
                <li><span><?= icon('pin') ?></span><div><small>Visit us</small><p><?= e(config('address')) ?></p></div></li>
                <li><span><?= icon('clock') ?></span><div><small>Office hours</small><p><?= e(config('hours')) ?></p></div></li>
            </ul>
        </div>
        <div class="contact-strip__form">
            <?php component('lead-form', ['form_type' => 'contact', 'id_prefix' => 'contact', 'title' => 'Send Us a <span>Message</span>', 'button' => 'Send Message']); ?>
        </div>
    </div>
</section>
<?php
component('faq');
require BASE_PATH . '/includes/footer.php';
