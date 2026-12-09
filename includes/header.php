<?php
/** @var array $page */
$page = $page ?? [];
$services = data('services');
$bodyClass = $page['body_class'] ?? '';
?><!DOCTYPE html>
<html lang="en-US">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="theme-color" content="#ffffff">
    <meta name="format-detection" content="telephone=no">
<?php render_seo($page); ?>
    <link rel="icon" href="/favicon.ico" sizes="any">
    <link rel="icon" type="image/webp" sizes="32x32" href="/assets/img/favicon-32.webp">
    <link rel="apple-touch-icon" href="/assets/img/apple-touch-icon.webp">
    <link rel="manifest" href="/site.webmanifest">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link rel="stylesheet" href="https://fonts.googleapis.com/css2?family=Poppins:ital,wght@0,300;0,400;0,500;0,600;0,700;1,300;1,400&display=swap">
    <link rel="preload" as="image" href="/assets/img/logo.webp">
    <link rel="stylesheet" href="<?= asset('css/style.css') ?>">
    <link rel="stylesheet" href="<?= asset('css/theme.css') ?>">
<?php if (config('analytics.gtm')): ?>
    <script>(function(w,d,s,l,i){w[l]=w[l]||[];w[l].push({'gtm.start':new Date().getTime(),event:'gtm.js'});var f=d.getElementsByTagName(s)[0],j=d.createElement(s),dl=l!='dataLayer'?'&l='+l:'';j.async=true;j.src='https://www.googletagmanager.com/gtm.js?id='+i+dl;f.parentNode.insertBefore(j,f);})(window,document,'script','dataLayer','<?= e(config('analytics.gtm')) ?>');</script>
<?php endif; ?>
<?php if (config('analytics.ga')): ?>
    <script async src="https://www.googletagmanager.com/gtag/js?id=<?= e(config('analytics.ga')) ?>"></script>
    <script>window.dataLayer=window.dataLayer||[];function gtag(){dataLayer.push(arguments);}gtag('js',new Date());gtag('config','<?= e(config('analytics.ga')) ?>');</script>
<?php endif; ?>
</head>
<body class="<?= e($bodyClass) ?>">
<a class="skip-link" href="#main">Skip to content</a>

<header class="header" id="header">
    <div class="header__bar">
        <a href="/" class="header__logo" aria-label="<?= e(config('name')) ?> home">
            <img src="/assets/img/logo.webp" alt="<?= e(config('name')) ?> logo" width="560" height="214">
        </a>

        <nav class="nav" id="nav" aria-label="Main navigation">
            <ul class="nav__list">
                <li><a href="/about-us" class="nav__link<?= is_active('about-us') ?>">About</a></li>
                <li><a href="/blog" class="nav__link<?= is_active('blog') ?>">Blogs</a></li>
                <li class="nav__item--dropdown">
                    <a href="/services" class="nav__link<?= is_active('services') ?>" aria-haspopup="true">Services <span class="caret" aria-hidden="true"></span></a>
                    <div class="mega">
                        <?php $groups = service_groups(); foreach ($groups as $g): ?>
                        <div class="mega__col">
                            <p class="mega__kicker"><?= e($g['kicker']) ?></p>
                            <p class="mega__heading"><?= e($g['title']) ?></p>
                            <ul class="mega__list">
                                <?php foreach ($g['items'] as $navSlug => $s): ?>
                                    <li><a href="/<?= e($navSlug) ?>" class="mega__item<?= is_active($navSlug) ?>">
                                        <span class="mega__icon"><?= icon($s['icon']) ?></span>
                                        <span><strong><?= e($s['name']) ?></strong><small><?= e(service_tagline($s)) ?></small></span>
                                    </a></li>
                                <?php endforeach; ?>
                            </ul>
                            <?php if ($g === end($groups)): ?>
                            <div class="mega__stats">
                                <?php foreach (array_slice(data('stats'), 0, 2) as $st): ?>
                                <div><strong><?= e($st['n'] . $st['s']) ?></strong><small><?= e($st['l']) ?></small></div>
                                <?php endforeach; ?>
                            </div>
                            <?php endif; ?>
                        </div>
                        <?php endforeach; ?>
                        <div class="mega__promo">
                            <span class="mega__promo-icon"><?= icon('headphones') ?></span>
                            <p class="mega__promo-title">Not sure where to start?</p>
                            <p>Talk to a publishing expert and get a free, personalized plan for your book.</p>
                            <a href="<?= e(tel_link()) ?>" class="btn btn--white btn--block">Book a Free Call <?= icon('arrow', 'icon icon--xs') ?></a>
                            <a href="/bookstore" class="mega__promo-link"><?= icon('book') ?> Visit the Bookstore</a>
                            <a href="/services" class="mega__promo-link"><?= icon('layout') ?> View all services</a>
                        </div>
                    </div>
                </li>
                <li><a href="/bookstore" class="nav__link<?= is_active('bookstore') ?>">Bookstore <span class="badge-new">New</span></a></li>
                <li><a href="/portfolio" class="nav__link<?= is_active('portfolio') ?>">Portfolio</a></li>
                <li><a href="/contact-us" class="nav__link<?= is_active('contact-us') ?>">Contact Us</a></li>
            </ul>
            <div class="nav__mobile-cta">
                <a href="<?= e(tel_link()) ?>" class="btn btn--red"><?= icon('phone', 'icon icon--xs') ?> <?= e(config('phone')) ?></a>
                <button type="button" class="btn btn--outline-red" data-open-modal>Get Started</button>
            </div>
        </nav>

        <div class="header__actions">
            <a href="<?= e(tel_link()) ?>" class="btn btn--red btn--pill header__phone"><?= e(config('phone')) ?></a>
            <a href="/get-a-quote" class="btn btn--outline-red btn--pill header__start" data-open-modal>Get Started</a>
            <button type="button" class="nav-toggle" id="navToggle" aria-label="Open menu" aria-controls="nav" aria-expanded="false">
                <span></span><span></span><span></span>
            </button>
        </div>
    </div>
</header>

<main id="main">
