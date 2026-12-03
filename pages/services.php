<?php
$page = [
    'title'       => 'Book Publishing Services | Writing, Editing, Design & Marketing',
    'description' => 'Explore Calvary Publishers\' complete book services: ghostwriting, editing, cover design, formatting, children\'s illustration, audiobooks, author websites, publishing and marketing.',
    'keywords'    => 'book publishing services, self publishing services, author services, book writing services, publishing company services',
    'breadcrumbs' => ['Services' => '/services'],
];
require BASE_PATH . '/includes/header.php';
$groups = service_groups();
?>
<section class="hero-split">
    <div class="container">
        <div class="hero-split__grid">
            <div>
                <h1>Explore Calvary Services: From Creation to Publication and Beyond</h1>
                <p>At <?= e(config('name')) ?>, we offer everything you need to bring your book to life — from writing and editing to design, distribution and marketing. Every service is built to support each step of your publishing journey with clarity, care and excellence.</p>
                <button type="button" class="btn btn--red" data-open-modal>Start Now <?= icon('arrow', 'icon icon--xs') ?></button>
            </div>
            <div class="hero-split__visual"><?php component('device-mockup'); ?></div>
        </div>
        <?php component('trust-badge'); ?>
    </div>
</section>

<?php foreach ([['publish', 'Bring Your Book to Life'], ['grow', 'Launch and Grow Your Book']] as [$key, $heading]): ?>
<section class="sec svc-group">
    <div class="container">
        <div class="sec-head"><h2 class="h-md"><?= e($heading) ?></h2></div>
        <div class="scards">
            <?php foreach ($groups[$key]['items'] as $slug => $s): ?>
                <article class="scard">
                    <span class="ocard__icon"><?= icon($s['icon']) ?></span>
                    <h3><a href="/<?= e($slug) ?>"><?= e($s['name']) ?></a></h3>
                    <p><?= e($s['short']) ?></p>
                    <ul class="ticks"><?php foreach (array_slice($s['bullets'], 0, 3) as $b): ?><li><?= e($b) ?></li><?php endforeach; ?></ul>
                    <a href="/<?= e($slug) ?>" class="scard__more">Learn More <?= icon('arrow', 'icon icon--xs') ?></a>
                </article>
            <?php endforeach; ?>
        </div>
    </div>
</section>
<?php endforeach; ?>

<?php
component('client-books');
component('reviews');
component('resources');
component('faq');
require BASE_PATH . '/includes/footer.php';
