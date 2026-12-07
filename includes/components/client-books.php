<?php
$books = showcase_books();
?>
<section class="sec client-books">
    <div class="container">
        <div class="sec-head">
            <p class="kicker kicker--caps">Our Client Books</p>
            <h2><?= $title ?? 'Your next great read starts here.' ?></h2>
            <p>Real books, written by real people and brought to life with our team. Yours could be next on this shelf.</p>
        </div>
    </div>
    <div class="scroller client-books__scroller" data-scroller>
        <div class="scroller__track">
            <?php foreach ($books as $book): ?>
                <a href="/bookstore/<?= e($book['slug']) ?>">
                    <img class="marquee__book" src="<?= e(book_image($book)) ?>" alt="<?= e($book['title'] . ' book cover') ?>" width="400" height="600" loading="lazy">
                </a>
            <?php endforeach; ?>
        </div>
        <button type="button" class="scroller__btn scroller__btn--prev" data-dir="-1" aria-label="Previous"><?= icon('arrow') ?></button>
        <button type="button" class="scroller__btn scroller__btn--next" data-dir="1" aria-label="Next"><?= icon('arrow') ?></button>
    </div>
</section>
