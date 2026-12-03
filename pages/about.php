<?php
$page = [
    'title'       => 'About Calvary Publishers | Christian Book Publishing Company',
    'description' => 'Calvary Publishers is a faith-driven, full-service publishing company helping authors write, publish and market books that inspire faith, hope and purpose.',
    'keywords'    => 'about calvary publishers, christian publishing company, faith based publisher, book publishing company',
    'breadcrumbs' => ['About Us' => '/about-us'],
];
require BASE_PATH . '/includes/header.php';
$books = data('books');
$stats = data('stats');
?>
<section class="page-hero page-hero--about">
    <div class="container narrow">
        <p class="kicker kicker--caps"><?= e(config('name')) ?></p>
        <h1>Publishing Made For You</h1>
        <p class="page-hero__text">Bringing your book to life shouldn't mean fighting confusing contracts or giving up your rights. At <?= e(config('name')) ?>, we provide transparent, author-first publishing services that turn your manuscript into a professionally edited, beautifully designed and widely distributed book — while you keep 100% of your ownership and royalties.</p>
    </div>
    <div class="container">
        <div class="cover-wall" aria-hidden="true">
            <?php foreach (array_merge($books, array_slice($books, 0, 4)) as $i => $b): ?><img src="<?= e(book_image($b)) ?>" alt="" width="400" height="600" style="--r:<?= ($i % 5) * 2 - 4 ?>deg"><?php endforeach; ?>
            <div class="cover-wall__label"><span class="cover-wall__icon"><?= icon('dove') ?></span><p><strong>Faith. Hope. Inspiration.</strong>One story at a time.</p></div>
        </div>
        <p class="note-box">Our name points to the heart of our mission. Just as Calvary represents hope offered to all, we believe every person has a story worth sharing — and we are honored to help tell it with excellence.</p>
    </div>
</section>

<section class="sec how-work">
    <div class="container">
        <div class="sec-head"><h2 class="h-md">How Publishing Should Work</h2></div>
        <div class="tcards">
            <?php foreach ([
                ['shield', 'Complete Ownership & Freedom', 'Keep 100% of your copyright, royalties and creative control. We provide the expertise and the execution while you stay in full command of your work.'],
                ['edit', 'End-to-End Professional Editing', 'From developmental editing to final proofreading, cover design and interior layout, our team makes sure your book meets professional industry standards.'],
                ['globe', 'Worldwide Book Distribution', 'Reach readers everywhere. We publish your book in print, ebook and audio and list it with major retailers and library channels.'],
            ] as [$ic, $t, $d]): ?>
                <div class="tcard"><span class="ocard__icon"><?= icon($ic) ?></span><h3><?= e($t) ?></h3><p><?= e($d) ?></p></div>
            <?php endforeach; ?>
        </div>
    </div>
</section>

<section class="numbers">
    <div class="container">
        <p class="numbers__title"><?= e(config('name')) ?> by the Numbers</p>
        <div class="numbers__grid">
            <?php foreach ($stats as $st): ?>
                <div class="numbers__item"><strong><span data-count="<?= (int) $st['n'] ?>"><?= (int) $st['n'] ?></span><em><?= e($st['s']) ?></em></strong><span><?= e($st['l']) ?></span></div>
            <?php endforeach; ?>
        </div>
    </div>
</section>

<section class="mission">
    <div class="container narrow">
        <h2>Made By Readers, For Writers</h2>
        <p><?= e(config('name')) ?> was founded on a simple mission: to make professional publishing accessible, transparent and hassle-free for authors with stories of faith, hope and purpose. We remove the confusing gatekeeping and technical hurdles so you can focus on what matters most — writing and inspiring your readers.</p>
    </div>
</section>

<?php
component('bookstore');
component('client-books');
component('reviews');
component('resources');
component('faq');
require BASE_PATH . '/includes/footer.php';
