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
    <meta name="theme-color" content="#071c36">
    <meta name="format-detection" content="telephone=no">
<?php render_seo($page); ?>
    <link rel="icon" href="/favicon.ico" sizes="any">
    <link rel="icon" type="image/png" sizes="32x32" href="/assets/img/favicon-32.png">
    <link rel="apple-touch-icon" href="/assets/img/apple-touch-icon.png">
    <link rel="manifest" href="/site.webmanifest">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link rel="stylesheet" href="https://fonts.googleapis.com/css2?family=DM+Serif+Display:ital@0;1&family=Montserrat:wght@400;500;600;700;800&family=Lora:ital@0;1&display=swap">
    <link rel="preload" as="image" href="/assets/img/logo.png">
    <link rel="stylesheet" href="<?= asset('css/style.css') ?>">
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

<div class="topbar">
    <div class="container topbar__inner">
        <p class="topbar__promo"><?= icon('star', 'icon icon--xs') ?> Limited time: <strong>Free manuscript review</strong> &amp; consultation for new authors</p>
        <ul class="topbar__contact">
            <li><a href="mailto:<?= e(config('email')) ?>"><?= icon('mail', 'icon icon--xs') ?> <?= e(config('email')) ?></a></li>
            <li><a href="<?= e(tel_link()) ?>"><?= icon('phone', 'icon icon--xs') ?> <?= e(config('phone')) ?></a></li>
        </ul>
    </div>
</div>

<header class="header" id="header">
    <div class="container header__inner">
        <a href="/" class="header__logo" aria-label="<?= e(config('name')) ?> home">
            <img src="/assets/img/logo.png" alt="<?= e(config('name')) ?> logo" width="560" height="214">
        </a>

        <nav class="nav" id="nav" aria-label="Main navigation">
            <ul class="nav__list">
                <li><a href="/" class="nav__link<?= current_path() === '/' ? ' is-active' : '' ?>">Home</a></li>
                <li class="nav__item--dropdown">
                    <a href="/services" class="nav__link<?= is_active('services') ?>" aria-haspopup="true">Services <?= icon('chevron', 'icon icon--xs') ?></a>
                    <div class="mega">
                        <div class="mega__grid">
                            <?php foreach ($services as $navSlug => $s): ?>
                                <a href="/<?= e($navSlug) ?>" class="mega__item<?= is_active($navSlug) ?>">
                                    <span class="mega__icon"><?= icon($s['icon']) ?></span>
                                    <span><strong><?= e($s['name']) ?></strong><small><?= e(mb_strimwidth($s['short'], 0, 62, '…')) ?></small></span>
                                </a>
                            <?php endforeach; ?>
                        </div>
                        <div class="mega__cta">
                            <p class="mega__title">Not sure where to start?</p>
                            <p>Speak with a publishing consultant — free, no obligation.</p>
                            <a href="<?= e(tel_link()) ?>" class="btn btn--red btn--sm"><?= icon('phone', 'icon icon--xs') ?> <?= e(config('phone')) ?></a>
                        </div>
                    </div>
                </li>
                <li><a href="/packages" class="nav__link<?= is_active('packages') ?>">Packages</a></li>
                <li><a href="/portfolio" class="nav__link<?= is_active('portfolio') ?>">Portfolio</a></li>
                <li><a href="/about-us" class="nav__link<?= is_active('about-us') ?>">About Us</a></li>
                <li><a href="/blog" class="nav__link<?= is_active('blog') ?>">Blog</a></li>
                <li><a href="/contact-us" class="nav__link<?= is_active('contact-us') ?>">Contact</a></li>
            </ul>
            <div class="nav__mobile-cta">
                <a href="<?= e(tel_link()) ?>" class="btn btn--outline"><?= icon('phone', 'icon icon--xs') ?> <?= e(config('phone')) ?></a>
                <button type="button" class="btn btn--red" data-open-modal>Get a Free Quote</button>
            </div>
        </nav>

        <div class="header__actions">
            <a href="<?= e(tel_link()) ?>" class="header__phone">
                <span class="header__phone-icon"><?= icon('phone') ?></span>
                <span><small>Call Us Toll-Free</small><strong><?= e(config('phone')) ?></strong></span>
            </a>
            <a href="/get-a-quote" class="btn btn--red" data-open-modal>Get a Quote</a>
            <button type="button" class="nav-toggle" id="navToggle" aria-label="Open menu" aria-controls="nav" aria-expanded="false">
                <span></span><span></span><span></span>
            </button>
        </div>
    </div>
</header>

<main id="main">
