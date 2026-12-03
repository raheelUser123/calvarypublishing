<?php $t = data('trust'); ?>
<div class="trust-badge">
    <p><small>Loved by</small><strong><?= e($t['authors']) ?> authors</strong></p>
    <div class="trust-badge__sites">
        <?php foreach (array_slice($t['review_sites'], 0, 2) as $site): ?>
            <span><b class="wordmark wordmark--<?= e(strtolower($site)) ?>"><?= e($site) ?></b><span class="stars-inline">★★★★★</span><small><?= e($t['rating']) ?></small></span>
        <?php endforeach; ?>
    </div>
</div>
