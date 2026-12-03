<?php
/** Shared legal-page layout. Vars: $page, $heading, $sections (title => html) */
require BASE_PATH . '/includes/header.php';
component('page-hero', ['title' => $heading, 'crumbs' => [strip_tags($heading) => current_path()]]);
?>
<section class="section legal">
    <div class="container legal__inner">
        <aside class="legal__toc">
            <p class="footer__title">On this page</p>
            <ol><?php foreach (array_keys($sections) as $i => $t): ?><li><a href="#s<?= $i ?>"><?= e($t) ?></a></li><?php endforeach; ?></ol>
        </aside>
        <article class="legal__body">
            <p class="legal__updated">Last updated: <?= e($updated ?? 'January 1, 2026') ?></p>
            <?php $i = 0; foreach ($sections as $t => $html): ?>
                <h2 id="s<?= $i++ ?>"><?= e($t) ?></h2>
                <?= $html ?>
            <?php endforeach; ?>
            <h2>Contact Us</h2>
            <p>Questions about this policy? Contact us at <a href="mailto:<?= e(config('email')) ?>"><?= e(config('email')) ?></a> or <a href="<?= e(tel_link()) ?>"><?= e(config('phone')) ?></a>, or write to <?= e(config('name')) ?>, <?= e(config('address')) ?>.</p>
        </article>
    </div>
</section>
<?php require BASE_PATH . '/includes/footer.php';
