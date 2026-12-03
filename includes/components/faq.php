<?php
$faqs = $faqs ?? array_slice(data('faqs'), 0, 7);
$heading = $heading ?? 'Frequently Asked Questions';
?>
<section class="sec faq2">
    <div class="container">
        <div class="sec-head">
            <h2><?= $heading ?></h2>
            <p class="muted"><?= e($sub ?? 'Everything you need to know about publishing with ' . config('name') . '.') ?></p>
        </div>
        <div class="faq2__list">
            <?php foreach ($faqs as $i => $f): ?>
                <details class="faq2__item"<?= $i === 0 ? ' open' : '' ?>>
                    <summary><?= e($f['q']) ?><span class="faq2__icon" aria-hidden="true"></span></summary>
                    <div class="faq2__body"><p><?= $f['a'] ?></p></div>
                </details>
            <?php endforeach; ?>
        </div>
    </div>
</section>
