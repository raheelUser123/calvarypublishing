<?php $limit = $limit ?? null; $list = data('services'); if ($limit) $list = array_slice($list, 0, $limit, true); ?>
<section class="section services" id="services">
    <div class="container">
        <div class="section-head">
            <p class="eyebrow">What we do</p>
            <h2 class="section-title">Complete Book Publishing Services <span>Under One Roof</span></h2>
            <p class="section-lead">From the first word to the first sale, our team of writers, editors, designers and marketers guides you through every step of becoming a published author.</p>
        </div>
        <div class="services__grid">
            <?php foreach ($list as $slug => $s): ?>
                <a class="service-card" href="/<?= e($slug) ?>">
                    <span class="service-card__icon"><?= icon($s['icon']) ?></span>
                    <h3 class="service-card__title"><?= e($s['name']) ?></h3>
                    <p><?= e($s['short']) ?></p>
                    <span class="service-card__more">Learn more <?= icon('arrow', 'icon icon--xs') ?></span>
                </a>
            <?php endforeach; ?>
        </div>
    </div>
</section>
