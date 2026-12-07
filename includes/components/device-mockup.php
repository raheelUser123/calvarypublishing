<?php
/** Laptop + book + tablet mockup. Vars: $book (array), $book2 (array) */
$books = showcase_books();
$book  = $book ?? $books[0];
$book2 = $book2 ?? $books[3];
?>
<div class="dmock" aria-hidden="true">
    <img class="dmock__book" src="<?= e(book_image($book2)) ?>" alt="" width="400" height="600">
    <div class="dmock__laptop">
        <div class="dmock__screen">
            <div class="dmock__nav"><span></span><i></i><i></i><i></i><b></b></div>
            <p class="dmock__title">New Releases</p>
            <div class="dmock__covers"><?php foreach (array_slice($books, 0, 4) as $cover): ?><img src="<?= e(book_image($cover)) ?>" alt=""><?php endforeach; ?></div>
        </div>
        <div class="dmock__base"></div>
    </div>
    <div class="dmock__tablet"><div><img src="<?= e(book_image($book)) ?>" alt=""></div></div>
</div>
