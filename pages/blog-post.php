<?php
/** @var array $post */
[$content, $toc] = blog_toc($post['content']);
$service = !empty($post['service']) ? (data('services')[$post['service']] ?? null) : null;
$shareUrl = rawurlencode(url('blog/' . $post['slug']));
$shareTitle = rawurlencode($post['title']);

$schema = [article_schema($post)];
if (!empty($post['faqs'])) {
    $schema[] = faq_schema($post['faqs']);
}
$page = [
    'title'       => $post['meta_title'] ?? $post['title'] . ' | Calvary Publishers',
    'og_title'    => $post['title'],
    'description' => $post['description'],
    'keywords'    => $post['keywords'],
    'image'       => url(ltrim($post['image'], '/')),
    'type'        => 'article',
    'breadcrumbs' => ['Blog' => '/blog', $post['category_name'] => '/blog/category/' . $post['category'], $post['title'] => '/blog/' . $post['slug']],
    'schema'      => $schema,
    'head_extra'  => '<meta property="article:published_time" content="' . e(date('c', strtotime($post['date']))) . '">'
                   . '<meta property="article:modified_time" content="' . e(date('c', strtotime($post['updated']))) . '">'
                   . '<meta property="article:section" content="' . e($post['category_name']) . '">'
                   . '<link rel="alternate" type="application/rss+xml" title="' . e(config('name')) . ' Blog" href="/blog/feed.xml">',
    'body_class'  => 'article-page',
];
require BASE_PATH . '/includes/header.php';
?>
<div class="read-progress" aria-hidden="true"><span id="readProgress"></span></div>

<header class="article-hero">
    <div class="container narrow">
        <nav class="breadcrumbs" aria-label="Breadcrumb">
            <a href="/">Home</a><span aria-hidden="true">/</span><a href="/blog">Blog</a><span aria-hidden="true">/</span><a href="/blog/category/<?= e($post['category']) ?>"><?= e($post['category_name']) ?></a>
        </nav>
        <a href="/blog/category/<?= e($post['category']) ?>" class="post-cat post-cat--light"><?= e($post['category_name']) ?></a>
        <h1><?= e($post['title']) ?></h1>
        <p class="article-hero__excerpt"><?= e($post['excerpt']) ?></p>
        <p class="article-hero__meta">
            <span class="article-hero__avatar"><img src="/assets/img/favicon-32.webp" alt="" width="32" height="32"></span>
            <span>By <strong><?= e(config('name')) ?> Editorial Team</strong></span>
            <span><?= icon('clock', 'icon icon--xs') ?> <?= (int) $post['minutes'] ?> min read</span>
            <span><?= $post['updated'] !== $post['date'] ? 'Updated ' . e(blog_date($post['updated'])) : e(blog_date($post['date'])) ?></span>
        </p>
    </div>
</header>

<div class="container article-layout">
    <article class="article">
        <figure class="article__image">
            <img src="<?= e($post['image']) ?>" alt="<?= e($post['resource_image_alt'] ?? $post['title']) ?>" width="1200" height="<?= isset($post['resource_image']) ? 675 : 630 ?>">
        </figure>

        <?php if (count($toc) > 2): ?>
        <details class="toc" open>
            <summary>In this article</summary>
            <ol><?php foreach ($toc as $t): ?><li><a href="#<?= e($t['id']) ?>"><?= e($t['text']) ?></a></li><?php endforeach; ?></ol>
        </details>
        <?php endif; ?>

        <div class="prose">
            <?= $content ?>
        </div>

        <?php if (!empty($post['faqs'])): ?>
        <section class="article-faq">
            <h2 id="faq">Frequently Asked Questions</h2>
            <div class="accordion">
                <?php foreach ($post['faqs'] as $f): ?>
                    <details class="accordion__item">
                        <summary><?= e($f['q']) ?><span class="accordion__icon"><?= icon('plus') ?></span></summary>
                        <div class="accordion__body"><p><?= $f['a'] ?></p></div>
                    </details>
                <?php endforeach; ?>
            </div>
        </section>
        <?php endif; ?>

        <aside class="article-cta">
            <div>
                <p class="eyebrow eyebrow--light">Free consultation</p>
                <h2><?= $service ? 'Need help with ' . e(strtolower($service['name'])) . '?' : 'Ready to publish your book?' ?></h2>
                <p>Talk to a publishing consultant and get a custom plan and quote for your book, with no obligation.</p>
            </div>
            <div class="article-cta__actions">
                <button type="button" class="btn btn--red btn--lg" data-open-modal<?= !empty($post['service']) ? ' data-service="' . e($post['service']) . '"' : '' ?>>Get a Free Quote</button>
                <a href="<?= e(tel_link()) ?>" class="btn btn--ghost"><?= icon('phone', 'icon icon--xs') ?> <?= e(config('phone')) ?></a>
            </div>
        </aside>

        <div class="article-footer">
            <div class="share">
                <span>Share this article:</span>
                <a href="https://www.facebook.com/sharer/sharer.php?u=<?= $shareUrl ?>" target="_blank" rel="noopener" aria-label="Share on Facebook"><?= icon('facebook') ?></a>
                <a href="https://twitter.com/intent/tweet?url=<?= $shareUrl ?>&amp;text=<?= $shareTitle ?>" target="_blank" rel="noopener" aria-label="Share on X"><?= icon('x') ?></a>
                <a href="https://www.linkedin.com/sharing/share-offsite/?url=<?= $shareUrl ?>" target="_blank" rel="noopener" aria-label="Share on LinkedIn"><?= icon('linkedin') ?></a>
                <a href="mailto:?subject=<?= $shareTitle ?>&amp;body=<?= $shareUrl ?>" aria-label="Share by email"><?= icon('mail') ?></a>
            </div>
            <div class="author-box">
                <img src="/assets/img/apple-touch-icon.webp" alt="" width="64" height="64" loading="lazy">
                <div>
                    <strong><?= e(config('name')) ?> Editorial Team</strong>
                    <p>Our writers, editors, designers and marketers help Christian and independent authors write, publish and share books that inspire faith, hope and purpose.</p>
                </div>
            </div>
        </div>
    </article>

    <aside class="article-sidebar">
        <div class="sidebar-card sidebar-card--quote">
            <h3>Get a Free Quote</h3>
            <?php component('lead-form', ['form_type' => 'quote', 'id_prefix' => 'side', 'compact' => true, 'selected' => $post['service'] ?? '', 'button' => 'Get My Quote']); ?>
        </div>
        <div class="sidebar-card">
            <h3>Categories</h3>
            <ul class="sidebar-links">
                <?php foreach (blog_categories() as $k => $label): $n = count(blog_by_category($k)); if (!$n) continue; ?>
                    <li><a href="/blog/category/<?= e($k) ?>"><?= e($label) ?> <span><?= $n ?></span></a></li>
                <?php endforeach; ?>
            </ul>
        </div>
        <div class="sidebar-card">
            <h3>Recent Articles</h3>
            <ul class="sidebar-posts">
                <?php foreach (array_slice(array_filter(blog_posts(), fn($p) => $p['slug'] !== $post['slug']), 0, 4) as $p): ?>
                    <li><a href="<?= e($p['url']) ?>"><img src="<?= e($p['image']) ?>" alt="" width="96" height="50" loading="lazy"><span><?= e($p['title']) ?><small><?= e(blog_date($p['date'])) ?></small></span></a></li>
                <?php endforeach; ?>
            </ul>
        </div>
    </aside>
</div>

<?php $related = blog_related($post); if ($related): ?>
<section class="section related-posts">
    <div class="container">
        <div class="section-head">
            <p class="eyebrow">Keep reading</p>
            <h2 class="section-title">Related <span>Articles</span></h2>
        </div>
        <div class="posts"><?php foreach ($related as $p) blog_card($p); ?></div>
    </div>
</section>
<?php endif; ?>

<?php require BASE_PATH . '/includes/footer.php'; ?>
