<?php
$page = [
    'title'       => 'Book Portfolio | Covers & Books We Published | Calvary Publishers',
    'description' => 'Browse the Calvary Publishers portfolio — Christian books, fiction, memoirs, children\'s books, poetry, self-help and business titles designed and published for our authors.',
    'keywords'    => 'book portfolio, book cover portfolio, published books, christian books published, self published books examples',
    'breadcrumbs' => ['Portfolio' => '/portfolio'],
];
require BASE_PATH . '/includes/header.php';
$books = data('books');
$genres = ['all' => 'All Books', 'christian' => 'Christian Living', 'fiction' => 'Fiction', 'memoir' => 'Memoir', 'children' => "Children's", 'self-help' => 'Self-Help', 'poetry' => 'Poetry', 'business' => 'Business'];
?>
<section class="page-hero">
    <div class="container narrow">
        <p class="kicker kicker--caps">Our Portfolio</p>
        <h1>Stories We've Helped <span>Bring to Life</span></h1>
        <p class="page-hero__text">From first-time authors to seasoned ministry leaders, explore a selection of books we've edited, designed and published — each one a testament to craft, care and collaboration.</p>
        <div class="mini-stats">
            <?php foreach (data('stats') as $st): ?><div><strong><?= (int) $st['n'] ?><?= e($st['s']) ?></strong><span><?= e($st['l']) ?></span></div><?php endforeach; ?>
        </div>
    </div>
</section>

<section class="sec portfolio2">
    <div class="container">
        <div class="sec-head">
            <p class="kicker kicker--caps">Browse by category</p>
            <h2 class="h-md">Explore Our Published Work</h2>
        </div>
        <div class="filters" role="tablist" aria-label="Filter books by genre">
            <?php foreach ($genres as $k => $label): if ($k !== 'all' && !in_array($k, array_column($books, 'genre'), true)) continue; ?>
                <button type="button" class="filters__btn<?= $k === 'all' ? ' is-active' : '' ?>" data-filter="<?= e($k) ?>"><?= e($label) ?></button>
            <?php endforeach; ?>
        </div>
        <div class="pgrid">
            <?php foreach ($books as $b): ?>
                <figure class="book" data-genre="<?= e($b['genre']) ?>">
                    <img src="<?= e(book_image($b)) ?>" alt="<?= e($b['title']) ?> by <?= e($b['author']) ?> — <?= e($genres[$b['genre']] ?? '') ?> book cover" width="400" height="600" loading="lazy">
                    <figcaption><strong><?= e($b['title']) ?></strong><span><?= e($b['author']) ?></span></figcaption>
                </figure>
            <?php endforeach; ?>
        </div>
    </div>
</section>
<?php
component('reviews');
component('resources');
component('faq');
require BASE_PATH . '/includes/footer.php';
