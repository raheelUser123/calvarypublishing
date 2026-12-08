<?php
$featured = $featured ?? false;
$books = $featured ? data('featured-books') : showcase_books();
?>
<section class="sec bookstore-sec<?= $featured ? ' bookstore-sec--featured' : '' ?>">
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
    <?php if ($featured): ?>
        <?php foreach (array_chunk($books, 5) as $index => $row): ?>
            <?php component('book-carousel', ['books' => $row, 'carouselLabel' => 'Featured books, row ' . ($index + 1)]); ?>
        <?php endforeach; ?>
    <?php else: ?>
        <?php component('book-carousel', ['books' => $books, 'carouselLabel' => 'Bookstore titles']); ?>
    <?php endif; ?>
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
