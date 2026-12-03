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
$others = array_diff_key(data('services'), [$slug => true]);
?>

<section class="hero hero--service">
    <div class="hero__bg" aria-hidden="true"></div>
    <div class="container hero__inner">
        <div class="hero__content">
            <nav class="breadcrumbs" aria-label="Breadcrumb">
                <a href="/">Home</a><span aria-hidden="true">/</span><a href="/services">Services</a><span aria-hidden="true">/</span><span aria-current="page"><?= e($service['name']) ?></span>
            </nav>
            <h1 class="hero__title"><?= e($service['h1']) ?></h1>
            <p class="hero__text"><?= e($service['hero']) ?></p>
            <ul class="hero__list">
                <?php foreach ($service['bullets'] as $b): ?><li><?= icon('check-circle') ?> <?= e($b) ?></li><?php endforeach; ?>
            </ul>
            <div class="hero__actions">
                <button type="button" class="btn btn--red btn--lg" data-open-modal data-service="<?= e($slug) ?>">Get a Free Quote</button>
                <a href="<?= e(tel_link()) ?>" class="hero__call">
                    <span class="hero__call-icon"><?= icon('phone') ?></span>
                    <span><small>Speak with an expert</small><strong><?= e(config('phone')) ?></strong></span>
                </a>
            </div>
        </div>
        <div class="hero__form" id="form">
            <?php component('lead-form', [
                'form_type' => 'lead', 'id_prefix' => 'svc', 'compact' => true, 'selected' => $slug,
                'title' => 'Get a <span>Free Quote</span> for ' . e($service['name']),
                'subtitle' => 'No obligation. We respond within one business day.',
                'button' => 'Request My Free Quote',
            ]); ?>
        </div>
    </div>
</section>

<?php component('platforms'); ?>

<section class="section intro">
    <div class="container intro__inner">
        <div class="intro__content">
            <p class="eyebrow"><?= e($service['name']) ?></p>
            <h2 class="section-title section-title--left"><?= e($service['intro_title']) ?></h2>
            <?= $service['intro'] ?>
            <div class="btn-row">
                <button type="button" class="btn btn--red" data-open-modal data-service="<?= e($slug) ?>">Start My Project</button>
                <a href="/packages" class="btn btn--outline">View Packages</a>
            </div>
        </div>
        <div class="intro__visual" aria-hidden="true">
            <div class="mockup">
                <img class="mockup__book mockup__book--back" src="<?= e(book_image($books[(crc32($slug) + 3) % count($books)])) ?>" alt="" width="400" height="600" loading="lazy">
                <img class="mockup__book mockup__book--front" src="<?= e(book_image($books[crc32($slug) % count($books)])) ?>" alt="" width="400" height="600" loading="lazy">
                <div class="mockup__card mockup__card--1"><?= icon($service['icon']) ?><span><strong><?= e($service['name']) ?></strong>Done with excellence</span></div>
                <div class="mockup__card mockup__card--2"><?= icon('shield') ?><span><strong>100% Ownership</strong>Your rights, your royalties</span></div>
            </div>
        </div>
    </div>
</section>

<section class="section features">
    <div class="container">
        <div class="section-head">
            <p class="eyebrow">What's included</p>
            <h2 class="section-title">Everything You Need for <span><?= e($service['name']) ?></span></h2>
        </div>
        <div class="features__grid">
            <?php foreach ($service['features'] as $f): ?>
                <div class="feature">
                    <span class="feature__icon"><?= icon($f['icon']) ?></span>
                    <h3><?= e($f['t']) ?></h3>
                    <p><?= e($f['d']) ?></p>
                </div>
            <?php endforeach; ?>
        </div>
    </div>
</section>

<?php component('cta-banner', ['heading' => 'Ready to get started with <span>' . e(strtolower($service['name'])) . '</span>?']); ?>

<?php component('process'); ?>

<?php component('portfolio', ['limit' => 5, 'filters' => false]); ?>

<?php component('testimonials'); ?>

<?php component('faq', ['faqs' => $service['faqs'], 'heading' => e($service['name']) . ' <span>FAQs</span>']); ?>

<section class="section related">
    <div class="container">
        <div class="section-head">
            <p class="eyebrow">Explore more</p>
            <h2 class="section-title">Related <span>Services</span></h2>
        </div>
        <div class="services__grid services__grid--4">
            <?php foreach (array_slice($others, 0, 4, true) as $oslug => $o): ?>
                <a class="service-card" href="/<?= e($oslug) ?>">
                    <span class="service-card__icon"><?= icon($o['icon']) ?></span>
                    <h3 class="service-card__title"><?= e($o['name']) ?></h3>
                    <p><?= e($o['short']) ?></p>
                    <span class="service-card__more">Learn more <?= icon('arrow', 'icon icon--xs') ?></span>
                </a>
            <?php endforeach; ?>
        </div>
    </div>
</section>

<?php require BASE_PATH . '/includes/footer.php'; ?>
