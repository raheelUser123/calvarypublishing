<?php
$page = [
    'title'       => 'Contact Calvary Publishers | Free Publishing Consultation',
    'description' => 'Contact Calvary Publishers for a free consultation about ghostwriting, editing, cover design, publishing or marketing your book. Call, email or send us a message today.',
    'keywords'    => 'contact book publisher, publishing consultation, christian publisher contact, get a publishing quote',
    'breadcrumbs' => ['Contact Us' => '/contact-us'],
];
require BASE_PATH . '/includes/header.php';
?>
<section class="contact2">
    <div class="container">
        <div class="sec-head">
            <p class="kicker kicker--caps">Get in touch</p>
            <h1>Let's Bring Your Book to Life</h1>
            <p>Have a question or ready to start your publishing journey? Fill out the form below and our team will get back to you within one business day.</p>
        </div>
        <div class="contact2__grid">
            <aside class="contact2__info">
                <h2>Contact Information</h2>
                <p>Reach out to us directly or fill in the form — our publishing experts are ready to help.</p>
                <ul>
                    <li><span><?= icon('phone') ?></span><div><small>Call us</small><a href="<?= e(tel_link()) ?>"><?= e(config('phone')) ?></a></div></li>
                    <?php if (config('whatsapp')): ?><li><span><?= icon('whatsapp') ?></span><div><small>WhatsApp</small><a href="https://wa.me/<?= e(preg_replace('/\D/', '', config('whatsapp'))) ?>" target="_blank" rel="noopener"><?= e(config('whatsapp')) ?></a></div></li><?php endif; ?>
                    <li><span><?= icon('mail') ?></span><div><small>Email us</small><a href="mailto:<?= e(config('email')) ?>"><?= e(config('email')) ?></a></div></li>
                    <li><span><?= icon('pin') ?></span><div><small>Office</small><p><?= e(config('address')) ?></p></div></li>
                    <li><span><?= icon('clock') ?></span><div><small>Hours</small><p><?= e(config('hours')) ?></p></div></li>
                </ul>
            </aside>
            <div class="contact2__form"><?php component('contact-form'); ?></div>
        </div>
    </div>
</section>
<?php
require BASE_PATH . '/includes/footer.php';
