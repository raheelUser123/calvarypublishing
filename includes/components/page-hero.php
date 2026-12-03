<?php
/** Inner page hero. Vars: $title, $text, $crumbs (array name=>path), $eyebrow */
?>
<section class="page-hero">
    <div class="container">
        <nav class="breadcrumbs" aria-label="Breadcrumb">
            <a href="/">Home</a>
            <?php foreach (($crumbs ?? []) as $name => $path): ?>
                <span aria-hidden="true">/</span>
                <?php if ($path === current_path() || $path === ltrim(current_path(), '/')): ?><span aria-current="page"><?= e($name) ?></span>
                <?php else: ?><a href="<?= e($path) ?>"><?= e($name) ?></a><?php endif; ?>
            <?php endforeach; ?>
        </nav>
        <?php if (!empty($eyebrow)): ?><p class="eyebrow eyebrow--light"><?= e($eyebrow) ?></p><?php endif; ?>
        <h1><?= $title ?></h1>
        <?php if (!empty($text)): ?><p class="page-hero__text"><?= e($text) ?></p><?php endif; ?>
    </div>
</section>
