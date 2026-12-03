<?php
/** Single book page: /bookstore/{slug}. Expects $book. */
$genres = book_genres();
$genreLabel = $genres[$book['genre']] ?? ucfirst($book['genre']);
$blurb = $book['blurb'] ?? ($book['title'] . ' by ' . $book['author'] . ', published with ' . config('name') . '.');
$page = [
    'title'       => $book['title'] . ' by ' . $book['author'] . ' | Calvary Bookstore',
    'description' => mb_strimwidth($blurb, 0, 155, '…'),
    'keywords'    => strtolower($book['title'] . ', ' . $book['author'] . ', ' . $genreLabel . ' books, calvary bookstore'),
    'breadcrumbs' => ['Bookstore' => '/bookstore', $book['title'] => '/bookstore/' . $book['slug']],
    'schema'      => [[
        '@type' => 'Book', 'name' => $book['title'], 'author' => ['@type' => 'Person', 'name' => $book['author']],
        'genre' => $genreLabel, 'description' => $blurb, 'image' => url(ltrim(book_image($book), '/')),
        'publisher' => ['@type' => 'Organization', 'name' => config('name')],
    ]],
];
require BASE_PATH . '/includes/header.php';
$all = data('books');
$related = array_values(array_filter($all, fn($b) => $b['slug'] !== $book['slug']));
usort($related, fn($a, $b) => ($b['genre'] === $book['genre']) <=> ($a['genre'] === $book['genre']));
?>
<section class="book-hero">
    <div class="container">
        <nav class="crumbs" aria-label="Breadcrumb"><a href="/">Home</a> <span>/</span> <a href="/bookstore">Bookstore</a> <span>/</span> <b><?= e($book['title']) ?></b></nav>
        <div class="book-hero__grid">
            <div class="book-hero__cover">
                <img src="<?= e(book_image($book)) ?>" alt="<?= e($book['title']) ?> by <?= e($book['author']) ?>" width="400" height="600">
            </div>
            <div class="book-hero__info">
                <p class="kicker kicker--caps"><?= e($genreLabel) ?></p>
                <h1><?= e($book['title']) ?></h1>
                <p class="book-hero__author">by <b><?= e($book['author']) ?></b></p>
                <p class="book-hero__blurb"><?= e($blurb) ?></p>
                <ul class="pillbar">
                    <li><?= icon('book') ?> Paperback</li>
                    <li><?= icon('monitor') ?> Ebook</li>
                    <li><?= icon('globe') ?> Major retailers</li>
                </ul>
                <div class="btn-row">
                    <button type="button" class="btn btn--red btn--lg" data-open-modal><?= icon('book', 'icon icon--xs') ?> Request a Copy</button>
                    <a href="/contact-us" class="btn btn--outline-red btn--lg">Ask About This Book</a>
                </div>
                <dl class="book-hero__meta">
                    <div><dt>Author</dt><dd><?= e($book['author']) ?></dd></div>
                    <div><dt>Genre</dt><dd><?= e($genreLabel) ?></dd></div>
                    <div><dt>Publisher</dt><dd><?= e(config('name')) ?></dd></div>
                </dl>
            </div>
        </div>
    </div>
</section>

<section class="sec bookstore-sec">
    <div class="container">
        <div class="sec-head">
            <p class="kicker">Keep browsing</p>
            <h2>More From the <em class="accent">Bookstore</em></h2>
        </div>
    </div>
    <div class="scroller" data-scroller>
        <div class="scroller__track">
            <?php foreach (array_slice($related, 0, 10) as $b): ?>
                <article class="store-card">
                    <a href="/bookstore/<?= e($b['slug']) ?>" class="store-card__cover"><img src="<?= e(book_image($b)) ?>" alt="<?= e($b['title']) ?> by <?= e($b['author']) ?>" width="400" height="600" loading="lazy"></a>
                    <h3><a href="/bookstore/<?= e($b['slug']) ?>"><?= e($b['title']) ?></a></h3>
                    <p><?= e($b['author']) ?></p>
                    <a href="/bookstore/<?= e($b['slug']) ?>" class="btn btn--outline-red btn--block">View Book</a>
                </article>
            <?php endforeach; ?>
        </div>
        <button type="button" class="scroller__btn scroller__btn--prev" data-dir="-1" aria-label="Previous"><?= icon('arrow') ?></button>
        <button type="button" class="scroller__btn scroller__btn--next" data-dir="1" aria-label="Next"><?= icon('arrow') ?></button>
    </div>
</section>

<section class="sec store-sell">
    <div class="container">
        <div class="store-sell__card">
            <div>
                <p class="kicker">For authors</p>
                <h2>Want your book on this shelf?</h2>
                <p>We edit, design, publish and list your book, and you keep 100% of your rights and royalties. Tell us about your project for a free, no-obligation quote.</p>
            </div>
            <div class="btn-row">
                <button type="button" class="btn btn--red btn--lg" data-open-modal>Get Started <?= icon('arrow', 'icon icon--xs') ?></button>
                <a href="<?= e(tel_link()) ?>" class="btn btn--outline-red btn--lg"><?= e(config('phone')) ?></a>
            </div>
        </div>
    </div>
</section>
<?php
component('reviews');
require BASE_PATH . '/includes/footer.php';
