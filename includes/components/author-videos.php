<?php $t = data('trust'); $books = array_column(data('books'), null, 'slug'); ?>
<section class="sec author-videos">
    <div class="container">
        <div class="sec-head">
            <p class="kicker">Hear From Our Authors</p>
            <h2>Don't Just Take Our Word for It</h2>
            <p>Hear it straight from the writers who published with us. Real authors, real books, in their own words.</p>
        </div>
    </div>
    <div class="scroller" data-scroller>
        <div class="scroller__track">
            <?php foreach ($t['videos'] as $v): $b = $books[$v['book']] ?? reset($books); ?>
                <article class="vcard" style="--c1:<?= e($b['palette'][0] ?? '#244c76') ?>;--c2:<?= e($b['palette'][1] ?? '#09172a') ?>">
                    <img class="vcard__book" src="<?= e(book_image($b)) ?>" alt="" width="400" height="600" loading="lazy">
                    <?php if (!empty($v['video'])): ?>
                        <button type="button" class="vcard__play" data-video="<?= e($v['video']) ?>" aria-label="Play video from <?= e($v['name']) ?>"><?= icon('arrow') ?></button>
                    <?php else: ?>
                        <span class="vcard__play" aria-hidden="true"><?= icon('arrow') ?></span>
                    <?php endif; ?>
                    <div class="vcard__meta">
                        <span class="vcard__avatar"><?= e(strtoupper(substr($v['name'], 0, 1))) ?></span>
                        <span><strong><?= e($v['name']) ?></strong><small><?= e($v['role']) ?> Author</small></span>
                    </div>
                </article>
            <?php endforeach; ?>
        </div>
        <button type="button" class="scroller__btn scroller__btn--prev" data-dir="-1" aria-label="Previous"><?= icon('arrow') ?></button>
        <button type="button" class="scroller__btn scroller__btn--next" data-dir="1" aria-label="Next"><?= icon('arrow') ?></button>
    </div>
</section>
