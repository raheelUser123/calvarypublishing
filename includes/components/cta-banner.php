<?php $heading = $heading ?? 'Have a story on your heart? <span>Let\'s publish it.</span>'; $text = $text ?? 'Book a free, no-pressure consultation with a publishing expert today and get a custom plan for your book.'; ?>
<section class="cta-banner">
    <div class="container cta-banner__inner">
        <div class="cta-banner__text">
            <h2><?= $heading ?></h2>
            <p><?= e($text) ?></p>
        </div>
        <div class="cta-banner__actions">
            <button type="button" class="btn btn--white btn--lg" data-open-modal>Get a Free Quote</button>
            <a href="<?= e(tel_link()) ?>" class="cta-banner__phone"><span><?= icon('phone') ?></span><span><small>Talk to an expert</small><strong><?= e(config('phone')) ?></strong></span></a>
        </div>
    </div>
</section>
