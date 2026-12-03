<?php
$books = data('books');
$split = (int) ceil(count($books) / 2);
$rows = array_filter([array_slice($books, 0, $split), array_slice($books, $split)]);
?>
<section class="sec client-books">
    <div class="container">
        <div class="sec-head">
            <p class="kicker kicker--caps">Our Client Books</p>
            <h2><?= $title ?? 'Your next great read starts here.' ?></h2>
            <p>Real books, written by real people and brought to life with our team. Yours could be next on this shelf.</p>
        </div>
    </div>
    <?php foreach ($rows as $r => $row):
        // Keep at least one wide viewport of covers ahead of the loop point.
        $copies = 2 * (int) ceil(22 / count($row));
    ?>
        <div class="marquee<?= $r ? ' marquee--reverse' : '' ?>">
            <div class="marquee__track">
                <?php for ($i = 0; $i < $copies; $i++): foreach ($row as $b): ?>
                    <img class="marquee__book" src="<?= e(book_image($b)) ?>" alt="<?= $i ? '' : e($b['title'] . ' by ' . $b['author']) ?>" width="400" height="600"<?= $i ? ' aria-hidden="true"' : '' ?>>
                <?php endforeach; endfor; ?>
            </div>
        </div>
    <?php endforeach; ?>
</section>
