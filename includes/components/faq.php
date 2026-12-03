<?php $faqs = $faqs ?? array_slice(data('faqs'), 0, 6); $heading = $heading ?? 'Frequently Asked <span>Questions</span>'; ?>
<section class="section faq">
    <div class="container faq__inner">
        <div class="faq__intro">
            <p class="eyebrow">FAQs</p>
            <h2 class="section-title section-title--left"><?= $heading ?></h2>
            <p>Have a question that is not answered here? Our publishing consultants are happy to help.</p>
            <a href="<?= e(tel_link()) ?>" class="btn btn--navy"><?= icon('phone', 'icon icon--xs') ?> <?= e(config('phone')) ?></a>
            <button type="button" class="btn btn--outline-red" data-open-modal>Ask a Question</button>
        </div>
        <div class="accordion">
            <?php foreach ($faqs as $i => $f): ?>
                <details class="accordion__item"<?= $i === 0 ? ' open' : '' ?>>
                    <summary><?= e($f['q']) ?><span class="accordion__icon"><?= icon('plus') ?></span></summary>
                    <div class="accordion__body"><p><?= $f['a'] ?></p></div>
                </details>
            <?php endforeach; ?>
        </div>
    </div>
</section>
