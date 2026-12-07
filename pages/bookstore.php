<?php
$page = [
    'title'       => 'Calvary Bookstore | Books by Our Authors',
    'description' => 'Browse the Calvary Bookstore: Christian living, devotionals, fiction, memoir, children\'s books and more from authors published with Calvary Publishers.',
    'keywords'    => 'christian books, books by independent authors, calvary bookstore, devotionals, christian fiction, children\'s christian books',
    'breadcrumbs' => ['Bookstore' => '/bookstore'],
];
require BASE_PATH . '/includes/header.php';
$books = showcase_books();
$categories = [
    'christian' => ['for-faith', 'For Faith'],
    'children' => ['childrens-books', 'Children’s Books'],
];
?>
<section class="page-hero store-hero">
    <div class="container narrow">
        <p class="kicker">Our Bookstore</p>
        <h1>Calvary <span>Bookstore</span></h1>
        <p class="page-hero__text">Where our authors' books live side by side. Browse for your next read and picture your own cover on this shelf.</p>
        <nav class="btn-row btn-row--center" aria-label="Book categories">
            <?php foreach ($categories as [$id, $heading]): ?>
                <a class="btn btn--outline-red" href="#<?= e($id) ?>"><?= e($heading) ?></a>
            <?php endforeach; ?>
        </nav>
    </div>
</section>

<?php foreach ($categories as $genre => [$id, $heading]):
    $titles = array_values(array_filter($books, fn($book) => $book['genre'] === $genre));
    if (!$titles) continue;
?>
<section class="sec bookstore-sec store-category" id="<?= e($id) ?>" aria-labelledby="<?= e($id) ?>-heading">
    <h2 class="store-category__title" id="<?= e($id) ?>-heading"><?= e($heading) ?></h2>
    <?php component('book-carousel', ['books' => $titles, 'carouselLabel' => $heading]); ?>
</section>
<?php endforeach; ?>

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

<?php component('reviews'); ?>
<?php require BASE_PATH . '/includes/footer.php'; ?>
