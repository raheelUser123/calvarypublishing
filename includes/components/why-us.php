<section class="section why">
    <div class="container why__inner">
        <div class="why__visual" aria-hidden="true">
            <div class="book-stack">
                <?php foreach (array_slice(showcase_books(), 0, 3) as $i => $b): ?>
                    <img class="book-stack__item book-stack__item--<?= $i + 1 ?>" src="<?= e(book_image($b)) ?>" alt="" width="400" height="600" loading="lazy">
                <?php endforeach; ?>
            </div>
            <div class="why__badge"><strong>100%</strong><span>Rights &amp; Royalties<br>Stay With You</span></div>
        </div>
        <div class="why__content">
            <p class="eyebrow">Why Calvary Publishers</p>
            <h2 class="section-title section-title--left">A Publishing Partner Who <span>Believes in Your Story</span></h2>
            <p>We are more than a service provider. We are a team of believers, storytellers and publishing professionals who treat every manuscript like a calling. You get big-publisher quality with the freedom and ownership of self-publishing.</p>
            <div class="why__grid">
                <?php foreach ([
                    ['shield', 'You Own Everything', 'Full copyright and 100% royalties, always.'],
                    ['users', 'Dedicated Team', 'One project manager, a team of specialists.'],
                    ['award', 'Industry Standards', 'Editing and design that rival major publishers.'],
                    ['clock', 'On-Time Delivery', 'Clear milestones and timelines you can count on.'],
                ] as [$ic, $t, $d]): ?>
                    <div class="why__item"><span><?= icon($ic) ?></span><div><h3><?= e($t) ?></h3><p><?= e($d) ?></p></div></div>
                <?php endforeach; ?>
            </div>
            <button type="button" class="btn btn--red btn--lg" data-open-modal>Talk to a Publishing Expert</button>
        </div>
    </div>
</section>
