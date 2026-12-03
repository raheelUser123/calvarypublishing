<?php
/** @var string $slug  @var array $service */
$page = [
    'title'       => $service['meta_title'],
    'description' => $service['meta_description'],
    'keywords'    => $service['keywords'],
    'body_class'  => 'service-page',
    'breadcrumbs' => ['Services' => '/services', $service['name'] => '/' . $slug],
    'schema'      => [service_schema($service, $slug), faq_schema($service['faqs'])],
];
require BASE_PATH . '/includes/header.php';
$books = data('books');
$groups = service_groups();
$others = array_diff_key(data('services'), [$slug => true]);
$related = array_slice($others, (crc32($slug) % max(1, count($others) - 3)), 3, true);
$bi = crc32($slug) % count($books);
$process = data('process');
$intro = $service['intro'];
$name = $service['name'];
$catMap = ['ghostwriting-services' => 'writing', 'book-editing-services' => 'writing', 'book-cover-design' => 'design', 'book-formatting' => 'design', 'book-marketing-services' => 'marketing', 'author-website-design' => 'marketing', 'christian-book-publishing' => 'christian-publishing', 'book-publishing-services' => 'self-publishing'];
$posts = isset($catMap[$slug]) ? blog_by_category($catMap[$slug]) : [];
$posts = array_slice(array_merge($posts, array_filter(blog_posts(), fn($p) => !in_array($p, $posts, true))), 0, 3);
?>

<section class="hero-split hero-split--service">
    <div class="container">
        <div class="hero-split__grid">
            <div>
                <p class="kicker">Professional <?= e($name) ?></p>
                <h1><?= e($service['h1']) ?></h1>
                <p><?= e($service['hero']) ?></p>
                <ul class="hero-split__points">
                    <?php foreach (array_slice($service['bullets'], 0, 3) as $i => $b): ?><li><?= icon(['check', 'shield', 'award'][$i]) ?> <?= e($b) ?></li><?php endforeach; ?>
                </ul>
                <button type="button" class="btn btn--red" data-open-modal data-service="<?= e($slug) ?>">Start My Book Today <?= icon('arrow', 'icon icon--xs') ?></button>
            </div>
            <div class="hero-split__visual"><?php component('device-mockup', ['book' => $books[$bi], 'book2' => $books[($bi + 5) % count($books)]]); ?></div>
        </div>
        <?php component('trust-badge'); ?>
    </div>
</section>

<section class="sec svc-features">
    <div class="container svc-features__grid">
        <div class="svc-features__intro">
            <h2><?= e($service['intro_title']) ?></h2>
            <div class="svc-features__text"><?= $intro ?></div>
        </div>
        <div class="fgrid">
            <?php foreach ($service['features'] as $f): ?>
                <div class="fitem"><span class="ocard__icon"><?= icon($f['icon']) ?></span><div><h3><?= e($f['t']) ?></h3><p><?= e($f['d']) ?></p></div></div>
            <?php endforeach; ?>
        </div>
    </div>
</section>

<section class="sec svc-process">
    <div class="container svc-process__grid">
        <div class="svc-process__aside">
            <h2>How We Deliver Your <?= e($name) ?></h2>
            <div class="svc-process__img" aria-hidden="true"><img src="<?= e(book_image($books[($bi + 2) % count($books)])) ?>" alt=""><img src="<?= e(book_image($books[($bi + 7) % count($books)])) ?>" alt=""></div>
            <p class="svc-process__cap">Your step-by-step publishing journey</p>
            <button type="button" class="btn btn--red btn--sm" data-open-modal data-service="<?= e($slug) ?>">Start My Book Today <?= icon('arrow', 'icon icon--xs') ?></button>
        </div>
        <div>
            <p class="svc-process__lead">Working with <?= e(config('name')) ?> is a collaborative journey that turns your ideas into a professionally published book. Here's how the process works:</p>
            <ol class="steps">
                <?php foreach ($process as $st): ?><li><h3><?= e($st['t']) ?></h3><p><?= e($st['d']) ?></p></li><?php endforeach; ?>
            </ol>
            <p class="svc-process__lead">Authors who follow a structured process like this end up with a book that actually gets finished — and one they're proud to share.</p>
        </div>
    </div>
</section>

<section class="sec svc-why">
    <div class="container">
        <div class="sec-head"><h2 class="h-md">Why Authors Choose Calvary<br>For <span class="accent"><?= e($name) ?></span></h2></div>
        <div class="tabs" data-tabs>
            <div class="tabs__nav" role="tablist">
                <?php foreach ([['award', 'Track record'], ['shield', 'Full transparency'], ['users', 'Guidance included']] as $i => [$ic, $label]): ?>
                    <button type="button" role="tab" class="tabs__btn<?= $i ? '' : ' is-active' ?>" aria-selected="<?= $i ? 'false' : 'true' ?>" data-tab="<?= $i ?>"><span><?= icon($ic) ?></span><?= e($label) ?></button>
                <?php endforeach; ?>
            </div>
            <?php foreach ([
                ['Experience You Can See on the Shelf', 'Our team has edited, designed and published books across Christian living, devotionals, memoir, fiction, business and children\'s categories. Every project is handled by specialists who understand your genre and your readers.'],
                ['Clear Pricing, Clear Ownership', 'You receive an itemized quote before any work begins, and every agreement states plainly that you keep 100% of your rights, files and royalties. No hidden fees, no surprises.'],
                ['A Guide Beside You at Every Step', 'A dedicated project manager keeps your book on schedule, explains each decision in plain language and is available whenever you have a question — from first call to launch day and beyond.'],
            ] as $i => [$t, $d]): ?>
                <div class="tabs__panel" role="tabpanel"<?= $i ? ' hidden' : '' ?>><h3><?= e($t) ?></h3><p><?= e($d) ?></p></div>
            <?php endforeach; ?>
        </div>
    </div>
</section>

<section class="sec svc-more">
    <div class="container">
        <div class="sec-head"><h2 class="h-md">Take Your Ideas Further with<br><?= e(config('name')) ?></h2></div>
        <div class="tcards">
            <?php foreach ($related as $oslug => $o): ?>
                <article class="tcard"><span class="ocard__icon"><?= icon($o['icon']) ?></span><h3><?= e($o['name']) ?></h3><p><?= e($o['short']) ?></p><a href="/<?= e($oslug) ?>" class="scard__more">Learn More <?= icon('arrow', 'icon icon--xs') ?></a></article>
            <?php endforeach; ?>
        </div>
    </div>
</section>

<section class="sec global">
    <div class="container">
        <div class="global__fan" aria-hidden="true"><?php foreach (array_slice($books, 0, 5) as $cover): ?><img src="<?= e(book_image($cover)) ?>" alt=""><?php endforeach; ?></div>
        <div class="sec-head">
            <h2 class="h-md">Your Book Deserves a Global Audience</h2>
            <p class="muted">We connect your book with a worldwide network of retail, library and audio platforms, in every major format — so readers can discover it wherever they shop.</p>
        </div>
        <ul class="global__logos"><?php foreach (data('platforms') as $k => $pl): ?><li class="retailers__item retailers__item--<?= $k % 4 ?>"><?= e($pl) ?></li><?php endforeach; ?></ul>
    </div>
</section>

<?php
component('client-books');
component('reviews');
component('resources', ['posts' => $posts]);
component('faq', ['faqs' => $service['faqs'], 'heading' => 'Frequently Asked Questions', 'sub' => 'Answers to common questions about our ' . strtolower($name) . ' service.']);
require BASE_PATH . '/includes/footer.php';
