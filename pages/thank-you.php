<?php
$page = [
    'title'       => 'Thank You | Calvary Publishers',
    'description' => 'Thank you for contacting Calvary Publishers. A publishing consultant will be in touch shortly.',
    'robots'      => 'noindex, nofollow',
];
require BASE_PATH . '/includes/header.php';
?>
<section class="section thanks">
    <div class="container narrow center">
        <span class="thanks__icon"><?= icon('check-circle') ?></span>
        <p class="eyebrow">Request received</p>
        <h1 class="section-title">Thank You — <span>We've Got It!</span></h1>
        <p class="section-lead">A publishing consultant will contact you within one business day. We have also sent a confirmation to your email.</p>
        <p>Want to talk sooner? Call us now at <a href="<?= e(tel_link()) ?>"><strong><?= e(config('phone')) ?></strong></a>.</p>
        <div class="btn-row btn-row--center">
            <a href="/" class="btn btn--navy">Back to Home</a>
            <a href="/portfolio" class="btn btn--outline-red">Browse Our Portfolio</a>
        </div>
    </div>
</section>
<?php if (!empty($_SESSION['lead_submitted'])): unset($_SESSION['lead_submitted']); ?>
<script>window.dataLayer=window.dataLayer||[];dataLayer.push({event:'generate_lead'});if(typeof gtag==='function'){gtag('event','generate_lead');}</script>
<?php endif; ?>
<?php require BASE_PATH . '/includes/footer.php'; ?>
