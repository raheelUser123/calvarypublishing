<?php
$books = data('books');
$rows = [array_slice($books, 0, 8), array_slice($books, 8)];
?>
<section class="sec client-books">
    <div class="container">
        <div class="sec-head">
            <p class="kicker kicker--caps">Our Client Books</p>
            <h2><?= $title ?? 'Your next great read starts here.' ?></h2>
            <p>Real books, written by real people and brought to life with our team. Yours could be next on this shelf.</p>
        </div>
    </div>
    <?php foreach ($rows as $r => $row): ?>
        <div class="marquee<?= $r ? ' marquee--reverse' : '' ?>">
            <div class="marquee__track">
                <?php for ($i = 0; $i < 2; $i++): foreach ($row as $b): ?>
                    <img class="marquee__book" src="<?= e(book_image($b)) ?>" alt="<?= $i ? '' : e($b['title'] . ' by ' . $b['author']) ?>" width="400" height="600" loading="lazy"<?= $i ? ' aria-hidden="true"' : '' ?>>
                <?php endforeach; endfor; ?>
            </div>
        </div>
    <?php endforeach; ?>
</section>
