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
            <?php foreach ($posts as $p):
                $imageAlt = $p['resource_image_alt'] ?? '';
            ?>
                <article class="bcard">
                    <a href="<?= e($p['url']) ?>" class="bcard__img" tabindex="-1"<?= $imageAlt === '' ? ' aria-hidden="true"' : '' ?>>
                        <img src="<?= e($p['resource_image'] ?? $p['image']) ?>" alt="<?= e($imageAlt) ?>" width="1200" height="675" loading="lazy">
                    </a>
                    <h3><a href="<?= e($p['url']) ?>"><?= e($p['title']) ?></a></h3>
                    <p><?= e($p['excerpt']) ?></p>
                    <a href="<?= e($p['url']) ?>" class="bcard__more">Read More <span aria-hidden="true">&#10230;</span></a>
                </article>
            <?php endforeach; ?>
        </div>
        <?php if (current_path() === '/'): ?>
            <div class="btn-row btn-row--center resources__actions"><a href="/blog" class="btn btn--outline-red">View All Resources</a></div>
        <?php endif; ?>
    </div>
</section>
