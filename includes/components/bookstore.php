<?php $books = showcase_books(); ?>
<section class="sec bookstore-sec">
    <div class="container">
        <div class="sec-head">
            <p class="kicker">Our Bookstore</p>
            <h2>Step Into the Calvary <em class="accent">Bookstore</em></h2>
            <p class="muted">The Calvary Bookstore is where our authors' books live side by side, from quiet debuts to titles that have found a wide audience. Browse it for your next read, and picture your own cover on that shelf.</p>
        </div>
        <ul class="pillbar">
            <li><?= icon('dollar') ?> <b>100%</b> Author Royalties</li>
            <li><?= icon('globe') ?> Listed on <b>Major Retailers</b></li>
            <li><?= icon('book') ?> <b>Print, Ebook</b> &amp; Audio</li>
        </ul>
        <div class="btn-row btn-row--center">
            <a href="/bookstore" class="btn btn--red btn--lg">Explore the Bookstore <?= icon('arrow', 'icon icon--xs') ?></a>
            <button type="button" class="link-accent" data-open-modal>List Your Book With Us</button>
        </div>
    </div>
    <div class="scroller" data-scroller>
        <div class="scroller__track" tabindex="0" role="region" aria-label="Bookstore titles">
            <?php foreach ($books as $b): ?>
                <article class="store-card">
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
    <div class="container">
        <form class="notify js-form" action="/submit" method="post" novalidate>
            <?= csrf_field() ?>
            <input type="hidden" name="form_type" value="newsletter">
            <input type="hidden" name="source_page" value="<?= e(current_path()) ?>">
            <input type="hidden" name="ts" value="<?= time() ?>">
            <input type="text" name="website" class="hp" tabindex="-1" autocomplete="off" aria-hidden="true">
            <span class="notify__icon"><?= icon('mail') ?></span>
            <div class="notify__text"><p class="notify__title">Never Miss a New Release</p><p>Get notified the moment a new title arrives in the Calvary Bookstore.</p></div>
            <div class="notify__row field">
                <label class="sr-only" for="notify-email-<?= e(current_path() === '/' ? 'home' : 'page') ?>">Email</label>
                <input id="notify-email-<?= e(current_path() === '/' ? 'home' : 'page') ?>" type="email" name="email" placeholder="Enter your email" required>
                <button type="submit" class="btn btn--red">Notify Me <?= icon('send', 'icon icon--xs') ?></button>
            </div>
            <p class="form-msg" role="status"></p>
        </form>
    </div>
</section>
