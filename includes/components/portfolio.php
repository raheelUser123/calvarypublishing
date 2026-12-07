<?php
$books = showcase_books();
$limit = $limit ?? null;
$filters = $filters ?? true;
if ($limit) $books = array_slice($books, 0, $limit);
$genres = ['all' => 'All', 'christian' => 'Christian', 'fiction' => 'Fiction', 'memoir' => 'Memoir', 'children' => "Children's", 'self-help' => 'Self-Help', 'poetry' => 'Poetry', 'business' => 'Business'];
?>
<section class="section portfolio" id="portfolio">
    <div class="container">
        <div class="section-head">
            <p class="eyebrow">Our portfolio</p>
            <h2 class="section-title">Books We've Helped <span>Bring to Life</span></h2>
            <p class="section-lead">A look at the covers, genres and stories our authors have trusted us with.</p>
        </div>
        <?php if ($filters): ?>
        <div class="filters" role="tablist" aria-label="Filter books by genre">
            <?php foreach ($genres as $k => $label): if ($k !== 'all' && !in_array($k, array_column($books, 'genre'), true)) continue; ?>
                <button type="button" class="filters__btn<?= $k === 'all' ? ' is-active' : '' ?>" data-filter="<?= e($k) ?>" role="tab" aria-selected="<?= $k === 'all' ? 'true' : 'false' ?>"><?= e($label) ?></button>
            <?php endforeach; ?>
        </div>
        <?php endif; ?>
        <div class="books">
            <?php foreach ($books as $b): ?>
                <figure class="book" data-genre="<?= e($b['genre']) ?>">
                    <a class="book__cover" href="/bookstore/<?= e($b['slug']) ?>">
                        <img src="<?= e(book_image($b)) ?>" alt="<?= e($b['title'] . ' book cover') ?>" width="400" height="600" loading="lazy">
                    </a>
                    <figcaption>
                        <strong><a href="/bookstore/<?= e($b['slug']) ?>"><?= e($b['display_title'] ?? $b['title']) ?></a></strong>
                        <span><?= e($b['label']) ?> &middot; <?= e($b['edition']) ?></span>
                    </figcaption>
                </figure>
            <?php endforeach; ?>
        </div>
        <?php if ($limit): ?>
            <div class="center mt-40"><a href="/portfolio" class="btn btn--navy">View Full Portfolio <?= icon('arrow', 'icon icon--xs') ?></a></div>
        <?php endif; ?>
    </div>
</section>
