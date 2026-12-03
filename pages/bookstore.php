<?php
$page = [
    'title'       => 'Calvary Bookstore | Books by Our Authors',
    'description' => 'Browse the Calvary Bookstore: Christian living, devotionals, fiction, memoir, children\'s books and more from authors published with Calvary Publishers.',
    'keywords'    => 'christian books, books by independent authors, calvary bookstore, devotionals, christian fiction, children\'s christian books',
    'breadcrumbs' => ['Bookstore' => '/bookstore'],
];
require BASE_PATH . '/includes/header.php';
$books = data('books');
$genres = ['all' => 'All Books', 'christian' => 'Christian Living', 'fiction' => 'Fiction', 'memoir' => 'Memoir', 'children' => "Children's", 'self-help' => 'Self-Help', 'poetry' => 'Poetry', 'business' => 'Business'];
?>
<section class="page-hero">
    <div class="container narrow">
        <p class="kicker">Our Bookstore</p>
        <h1>Step Into the Calvary <span>Bookstore</span></h1>
        <p class="page-hero__text">Where our authors' books live side by side. Browse for your next read — and picture your own cover on this shelf.</p>
        <ul class="pillbar" style="margin-top:30px">
            <li><?= icon('dollar') ?> <b>100%</b> Author Royalties</li>
            <li><?= icon('globe') ?> Listed on <b>Major Retailers</b></li>
            <li><?= icon('book') ?> <b>Print, Ebook</b> &amp; Audio</li>
        </ul>
    </div>
</section>

<section class="sec store-page">
    <div class="container">
        <div class="filters" role="tablist" aria-label="Filter books by genre">
            <?php foreach ($genres as $k => $label): if ($k !== 'all' && !in_array($k, array_column($books, 'genre'), true)) continue; ?>
                <button type="button" class="filters__btn<?= $k === 'all' ? ' is-active' : '' ?>" data-filter="<?= e($k) ?>"><?= e($label) ?></button>
            <?php endforeach; ?>
        </div>
        <div class="store-grid">
            <?php foreach ($books as $b): ?>
                <article class="store-card book" id="<?= e($b['slug']) ?>" data-genre="<?= e($b['genre']) ?>">
                    <span class="store-card__cover"><img src="<?= e(book_image($b)) ?>" alt="<?= e($b['title']) ?> by <?= e($b['author']) ?>" width="400" height="600" loading="lazy"></span>
                    <h3><?= e($b['title']) ?></h3>
                    <p><?= e($b['author']) ?> · <?= e($genres[$b['genre']] ?? ucfirst($b['genre'])) ?></p>
                    <button type="button" class="btn btn--outline-red btn--block" data-open-modal><?= icon('book', 'icon icon--xs') ?> Request a Copy</button>
                </article>
            <?php endforeach; ?>
        </div>
    </div>
</section>

<section class="sec store-sell">
    <div class="container">
        <div class="store-sell__card">
            <div>
                <p class="kicker">For authors</p>
                <h2>Want your book on this shelf?</h2>
                <p>We edit, design, publish and list your book — and you keep 100% of your rights and royalties. Tell us about your project for a free, no-obligation quote.</p>
            </div>
            <div class="btn-row">
                <button type="button" class="btn btn--red btn--lg" data-open-modal>Get Started <?= icon('arrow', 'icon icon--xs') ?></button>
                <a href="<?= e(tel_link()) ?>" class="btn btn--outline-red btn--lg"><?= e(config('phone')) ?></a>
            </div>
        </div>
    </div>
</section>

<?php component('reviews'); ?>
<?php require BASE_PATH . '/includes/footer.php'; ?>
