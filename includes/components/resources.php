<?php
$posts = $posts ?? array_slice(blog_posts(), 0, 3);
if (!$posts) return;
?>
<section class="sec resources">
    <div class="container">
        <div class="sec-head">
            <p class="kicker kicker--caps">Blog</p>
            <h2>Explore Our Resources</h2>
        </div>
        <div class="bcards">
            <?php foreach ($posts as $p): ?>
                <article class="bcard">
                    <a href="<?= e($p['url']) ?>" class="bcard__img" tabindex="-1" aria-hidden="true"><img src="<?= e($p['image']) ?>" alt="" width="1200" height="630" loading="lazy"></a>
                    <h3><a href="<?= e($p['url']) ?>"><?= e($p['title']) ?></a></h3>
                    <p><?= e($p['excerpt']) ?></p>
                    <a href="<?= e($p['url']) ?>" class="bcard__more">Read More <span aria-hidden="true">&#10230;</span></a>
                </article>
            <?php endforeach; ?>
        </div>
    </div>
</section>
