<?php
/** @var string|null $category */
$cats = blog_categories();
$all = $category ? blog_by_category($category) : blog_posts();
$total = count($all);
$pages = max(1, (int) ceil($total / BLOG_PER_PAGE));
$pageNo = min($pages, max(1, (int) ($_GET['page'] ?? 1)));
$list = array_slice($all, ($pageNo - 1) * BLOG_PER_PAGE, BLOG_PER_PAGE, true);
$base = $category ? '/blog/category/' . $category : '/blog';

if ($category) {
    $catName = $cats[$category];
    $page = [
        'title'       => $catName . ' Articles & Guides | Calvary Publishers Blog',
        'description' => 'Expert ' . strtolower($catName) . ' advice for authors from the Calvary Publishers team — practical guides to help you write, publish and share your book.',
        'keywords'    => strtolower($catName) . ', ' . strtolower($catName) . ' tips, author guides, book publishing blog',
        'breadcrumbs' => ['Blog' => '/blog', $catName => $base],
    ];
} else {
    $page = [
        'title'       => 'Book Publishing Blog | Writing, Publishing & Marketing Tips',
        'description' => 'Guides and tips for authors: how to write, publish and market your book, Christian publishing advice, self-publishing costs, cover design and more from Calvary Publishers.',
        'keywords'    => 'book publishing blog, self publishing tips, christian writing tips, how to publish a book, book marketing tips, author resources',
        'breadcrumbs' => ['Blog' => '/blog'],
    ];
}
if ($pageNo > 1) {
    $page['title'] = 'Page ' . $pageNo . ' — ' . $page['title'];
    $page['canonical'] = url(ltrim($base, '/')) . '?page=' . $pageNo;
}
$items = [];
foreach (array_values($list) as $i => $p) {
    $items[] = ['@type' => 'ListItem', 'position' => $i + 1, 'url' => url('blog/' . $p['slug']), 'name' => $p['title']];
}
$page['schema'] = [['@type' => 'Blog', '@id' => url('blog') . '#blog', 'name' => config('name') . ' Blog', 'url' => url('blog'), 'publisher' => ['@id' => url('') . '#organization']],
                   ['@type' => 'ItemList', 'itemListElement' => $items]];
$page['head_extra'] = '<link rel="alternate" type="application/rss+xml" title="' . e(config('name')) . ' Blog" href="/blog/feed.xml">';

require BASE_PATH . '/includes/header.php';
component('page-hero', [
    'title'   => $category ? e($catName) . ' <span>Articles</span>' : 'The Author\'s <span>Blog</span>',
    'eyebrow' => 'Resources for authors',
    'text'    => $category ? 'Practical advice on ' . strtolower($catName) . ' from our writers, editors and publishing experts.' : 'Practical, faith-friendly guides to writing, publishing and marketing your book — from our team of publishing professionals.',
    'crumbs'  => $category ? ['Blog' => '/blog', $catName => $base] : ['Blog' => '/blog'],
]);
$featured = (!$category && $pageNo === 1) ? array_shift($list) : null;
?>
<section class="section blog">
    <div class="container">
        <nav class="filters filters--links" aria-label="Blog categories">
            <a href="/blog" class="filters__btn<?= !$category ? ' is-active' : '' ?>">All articles</a>
            <?php foreach ($cats as $k => $label): if (!blog_by_category($k)) continue; ?>
                <a href="/blog/category/<?= e($k) ?>" class="filters__btn<?= $category === $k ? ' is-active' : '' ?>"><?= e($label) ?></a>
            <?php endforeach; ?>
        </nav>

        <?php if ($featured): ?>
            <article class="post-featured">
                <a href="<?= e($featured['url']) ?>" class="post-featured__img" tabindex="-1" aria-hidden="true">
                    <img src="<?= e($featured['image']) ?>" alt="" width="1200" height="630">
                </a>
                <div class="post-featured__body">
                    <p class="eyebrow">Latest article</p>
                    <p class="post-meta"><a href="/blog/category/<?= e($featured['category']) ?>" class="post-cat"><?= e($featured['category_name']) ?></a><span><?= e(blog_date($featured['date'])) ?></span><span><?= (int) $featured['minutes'] ?> min read</span></p>
                    <h2 class="post-featured__title"><a href="<?= e($featured['url']) ?>"><?= e($featured['title']) ?></a></h2>
                    <p><?= e($featured['excerpt']) ?></p>
                    <a href="<?= e($featured['url']) ?>" class="btn btn--red">Read the article <?= icon('arrow', 'icon icon--xs') ?></a>
                </div>
            </article>
        <?php endif; ?>

        <?php if (!$list && !$featured): ?>
            <p class="center section-lead">New articles are coming soon.</p>
        <?php endif; ?>

        <div class="posts">
            <?php foreach ($list as $p) blog_card($p); ?>
        </div>

        <?php if ($pages > 1): ?>
            <nav class="pagination" aria-label="Blog pages">
                <?php for ($i = 1; $i <= $pages; $i++): ?>
                    <a href="<?= e($base . ($i > 1 ? '?page=' . $i : '')) ?>" class="<?= $i === $pageNo ? 'is-active' : '' ?>"<?= $i === $pageNo ? ' aria-current="page"' : '' ?>><?= $i ?></a>
                <?php endfor; ?>
            </nav>
        <?php endif; ?>
    </div>
</section>
<?php
component('cta-banner', ['heading' => 'Ready to stop reading about it and <span>publish your book?</span>']);
require BASE_PATH . '/includes/footer.php';
