<div class="scroller" data-scroller data-book-carousel>
    <div class="scroller__track" tabindex="0" role="region" aria-label="<?= e($carouselLabel) ?>">
        <?php foreach ($books as $b): ?>
            <article class="store-card" id="<?= e($b['slug']) ?>">
                <a href="/bookstore/<?= e($b['slug']) ?>" class="store-card__cover"><img src="<?= e(book_image($b)) ?>" alt="<?= e(book_image_alt($b)) ?>" width="400" height="600" loading="lazy"></a>
                <h3><a href="/bookstore/<?= e($b['slug']) ?>"><?= e($b['display_title'] ?? $b['title']) ?></a></h3>
                <p><?= e($b['edition']) ?> &middot; <?= e($b['label']) ?></p>
                <?= book_buy_button($b, 'btn btn--outline-red btn--block') ?>
            </article>
        <?php endforeach; ?>
    </div>
    <button type="button" class="scroller__btn scroller__btn--prev" data-dir="-1" aria-label="Previous book"><?= icon('arrow') ?></button>
    <button type="button" class="scroller__btn scroller__btn--next" data-dir="1" aria-label="Next book"><?= icon('arrow') ?></button>
</div>
