<section class="section packages" id="packages">
    <div class="container">
        <div class="section-head">
            <p class="eyebrow">Packages &amp; pricing</p>
            <h2 class="section-title">Affordable Publishing Packages <span>for Every Author</span></h2>
            <p class="section-lead">Starting prices for our most popular packages. Request a free quote and we'll tailor a plan and exact price to your book — no payment needed to get started, and you keep 100% of your royalties.</p>
        </div>
        <div class="packages__grid">
            <?php foreach (data('packages') as $pk): ?>
                <article class="package<?= !empty($pk['featured']) ? ' package--featured' : '' ?>">
                    <span class="package__tag"><?= e($pk['tag']) ?></span>
                    <h3 class="package__name"><?= e($pk['name']) ?></h3>
                    <p class="package__desc"><?= e($pk['desc']) ?></p>
                    <div class="package__price">
                        <?php if ($pk['price']): ?>
                            <?php if ($pk['old']): ?><del>$<?= number_format($pk['old']) ?></del><?php endif; ?>
                            <small class="package__from">Starting at</small><strong><sup>$</sup><?= number_format($pk['price']) ?></strong>
                        <?php else: ?>
                            <strong class="package__custom">Custom</strong>
                        <?php endif; ?>
                    </div>
                    <ul class="checklist">
                        <?php foreach ($pk['features'] as $f): ?><li><?= icon('check') ?> <?= e($f) ?></li><?php endforeach; ?>
                    </ul>
                    <button type="button" class="btn <?= !empty($pk['featured']) ? 'btn--red' : 'btn--navy' ?> btn--block" data-open-modal data-package="<?= e($pk['name']) ?>"><?= $pk['price'] ? 'Get a Quote' : 'Request a Custom Quote' ?></button>
                    <a href="<?= e(tel_link()) ?>" class="package__call">or call <?= e(config('phone')) ?></a>
                </article>
            <?php endforeach; ?>
        </div>
    </div>
</section>
