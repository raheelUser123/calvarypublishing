<?php
/** Single book page: /bookstore/{slug}. Expects $book. */
$genres = book_genres();
$showcase = isset($book['edition']);
$author = $book['author'] ?? null;
$byline = $author ? ' by ' . $author : '';
$displayTitle = $book['display_title'] ?? $book['title'];
$genreLabel = $genres[$book['genre']] ?? ucfirst($book['genre']);
$publisher = $book['publisher'] ?? config('name');
$blurb = $book['blurb'] ?? ($book['title'] . $byline . ', published with ' . config('name') . '.');
$page = [
    'title'       => $book['title'] . $byline . ' | Calvary Bookstore',
    'description' => mb_strimwidth($blurb, 0, 155, '…'),
    'keywords'    => strtolower(implode(', ', array_filter([$book['title'], $author, $genreLabel . ' books', 'calvary bookstore']))),
    'breadcrumbs' => ['Bookstore' => '/bookstore', $book['title'] => '/bookstore/' . $book['slug']],
    'schema'      => [[
        '@type' => 'Book', 'name' => $book['title'],
        'genre' => $genreLabel, 'description' => $blurb, 'image' => url(ltrim(book_image($book), '/')),
        'publisher' => ['@type' => 'Organization', 'name' => $publisher],
    ] + ($author ? ['author' => ['@type' => 'Person', 'name' => $author]] : [])
      + (!$showcase && !empty($book['buy_url']) ? ['url' => $book['buy_url']] : [])],
];
require BASE_PATH . '/includes/header.php';
?>
<section class="book-hero">
    <div class="container">
        <nav class="crumbs" aria-label="Breadcrumb"><a href="/">Home</a> <span>/</span> <a href="/bookstore">Bookstore</a> <span>/</span> <b><?= e($book['title']) ?></b></nav>
        <div class="book-hero__grid">
            <div class="book-hero__cover">
                <img src="<?= e(book_image($book)) ?>" alt="<?= e(book_image_alt($book)) ?>" width="400" height="600">
            </div>
            <div class="book-hero__info">
                <p class="kicker kicker--caps"><?= e($genreLabel) ?></p>
                <h1><?= e($displayTitle) ?></h1>
                <?php if ($displayTitle !== $book['title']): ?>
                    <p class="book-hero__author"><?= e(substr($book['title'], strlen($displayTitle) + 2)) ?></p>
                <?php endif; ?>
                <?php if ($author): ?>
                    <p class="book-hero__author">by <b><?= e($author) ?></b></p>
                <?php endif; ?>
                <p class="book-hero__blurb"><?= e($blurb) ?></p>
                <?php if ($showcase): ?>
                    <ul class="pillbar">
                        <li><?= e($book['label']) ?></li>
                        <li><b><?= e($book['edition']) ?></b></li>
                    </ul>
                <?php else: ?>
                    <ul class="pillbar">
                        <li><?= icon('book') ?> Paperback</li>
                        <li><?= icon('monitor') ?> Ebook</li>
                        <li><?= icon('globe') ?> Major retailers</li>
                    </ul>
                <?php endif; ?>
                <div class="btn-row">
                    <?php if (!$showcase): ?><?= book_buy_button($book, 'btn btn--red btn--lg') ?><?php endif; ?>
                    <a href="/contact-us?book=<?= e(rawurlencode($book['slug'])) ?>" class="btn btn--outline-red btn--lg">Ask About This Book</a>
                </div>
                <dl class="book-hero__meta">
                    <?php if ($author): ?><div><dt>Author</dt><dd><?= e($author) ?></dd></div><?php endif; ?>
                    <div><dt>Genre</dt><dd><?= e($genreLabel) ?></dd></div>
                    <div><dt>Publisher</dt><dd><?= e($publisher) ?></dd></div>
                </dl>
            </div>
        </div>
    </div>
</section>

<?php if (!empty($book['description'])): ?>
<section class="sec">
    <div class="container narrow prose">
        <h2><?= e($book['description_heading']) ?></h2>
        <?php foreach ($book['description'] as $paragraph): ?>
            <p><?= e($paragraph) ?></p>
        <?php endforeach; ?>
    </div>
</section>
<?php endif; ?>

<section class="sec bookstore-sec">
    <div class="container">
        <div class="sec-head">
            <p class="kicker">Keep browsing</p>
            <h2>Browse the <em class="accent">Bookstore</em></h2>
        </div>
    </div>
    <div class="scroller" data-scroller>
        <div class="scroller__track">
            <?php foreach (showcase_books() as $b): ?>
                <article class="store-card">
                    <a href="/bookstore/<?= e($b['slug']) ?>" class="store-card__cover"><img src="<?= e(book_image($b)) ?>" alt="<?= e(book_image_alt($b)) ?>" width="400" height="600" loading="lazy"></a>
                    <h3><a href="/bookstore/<?= e($b['slug']) ?>"><?= e($b['display_title'] ?? $b['title']) ?></a></h3>
                    <p><?= e($b['label']) ?><br><strong><?= e($b['edition']) ?></strong></p>
                    <p><?= e($b['blurb']) ?></p>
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
