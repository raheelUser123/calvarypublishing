<?php $t = data('trust'); ?>
<div class="trust-row">
    <div class="trust-row__rating">
        <span class="trust-row__avatars" aria-hidden="true"><span>A</span><span>M</span><span>J</span></span>
        <span><strong><?= e($t['rating']) ?> <span class="stars-inline" aria-label="5 out of 5 stars">★★★★★</span></strong><small>Based on <?= e($t['reviews']) ?> reviews</small></span>
    </div>
    <ul class="trust-row__sites" aria-label="Review platforms">
        <?php foreach ($t['review_sites'] as $site): ?><li class="wordmark wordmark--<?= e(strtolower($site)) ?>"><?= e($site) ?></li><?php endforeach; ?>
    </ul>
</div>
