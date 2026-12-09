<?php
/**
 * Blog engine. Each article is one PHP file in data/blog/{slug}.php that returns an array:
 *
 *   'title', 'meta_title', 'description', 'keywords', 'category', 'date' (Y-m-d),
 *   'updated' (optional), 'excerpt', 'content' (HTML), 'faqs' (optional),
 *   'service' (slug of the related service page, optional), 'image' (optional)
 *
 * To publish a new article, add a file — it appears on /blog, in its category,
 * in the sitemap and in the RSS feed automatically. Future dates stay hidden until that day.
 */

const BLOG_PER_PAGE = 9;

function blog_categories(): array
{
    return [
        'christian-publishing' => 'Christian Publishing',
        'self-publishing'      => 'Self-Publishing',
        'writing'              => 'Writing Tips',
        'design'               => 'Book Design',
        'marketing'            => 'Book Marketing',
    ];
}

function blog_posts(): array
{
    static $posts = null;
    if ($posts !== null) {
        return $posts;
    }
    $posts = [];
    $today = date('Y-m-d');
    foreach (glob(BASE_PATH . '/data/blog/*.php') ?: [] as $file) {
        $slug = basename($file, '.php');
        $post = require $file;
        if (!is_array($post) || ($post['date'] ?? '9999') > $today || !empty($post['draft'])) {
            continue;
        }
        $post['slug']     = $slug;
        $post['url']      = '/blog/' . $slug;
        $post['updated']  = $post['updated'] ?? $post['date'];
        $post['image']    = $post['image'] ?? $post['resource_image'] ?? '/assets/img/blog/' . $slug . '.webp';
        $post['minutes']  = max(1, (int) round(str_word_count(strip_tags($post['content'])) / 225));
        $post['category_name'] = blog_categories()[$post['category']] ?? ucfirst($post['category']);
        $posts[$slug] = $post;
    }
    uasort($posts, fn($a, $b) => strcmp($b['date'], $a['date']) ?: strcmp($a['title'], $b['title']));
    return $posts;
}

function blog_post(string $slug): ?array
{
    return blog_posts()[$slug] ?? null;
}

function blog_by_category(string $cat): array
{
    return array_filter(blog_posts(), fn($p) => $p['category'] === $cat);
}

function blog_related(array $post, int $limit = 3): array
{
    $others = array_filter(blog_posts(), fn($p) => $p['slug'] !== $post['slug']);
    uasort($others, fn($a, $b) => (($b['category'] === $post['category']) <=> ($a['category'] === $post['category'])) ?: strcmp($b['date'], $a['date']));
    return array_slice($others, 0, $limit, true);
}

/** Adds id attributes to <h2> headings and returns [html, toc]. */
function blog_toc(string $html): array
{
    $toc = [];
    $used = [];
    $html = preg_replace_callback('#<h2>(.*?)</h2>#s', function ($m) use (&$toc, &$used) {
        $text = trim(strip_tags($m[1]));
        $id = trim(preg_replace('/[^a-z0-9]+/', '-', strtolower($text)), '-') ?: 'section';
        while (isset($used[$id])) { $id .= '-2'; }
        $used[$id] = true;
        $toc[] = ['id' => $id, 'text' => $text];
        return '<h2 id="' . e($id) . '">' . $m[1] . '</h2>';
    }, $html);
    return [$html, $toc];
}

function blog_date(string $date): string
{
    return date('F j, Y', strtotime($date));
}

function blog_card(array $p): void
{ ?>
    <article class="post-card">
        <a href="<?= e($p['url']) ?>" class="post-card__img" tabindex="-1" aria-hidden="true">
            <img src="<?= e($p['image']) ?>" alt="" width="1200" height="630" loading="lazy">
        </a>
        <div class="post-card__body">
            <p class="post-meta"><a href="/blog/category/<?= e($p['category']) ?>" class="post-cat"><?= e($p['category_name']) ?></a><span><?= e(blog_date($p['date'])) ?></span><span><?= (int) $p['minutes'] ?> min read</span></p>
            <h3 class="post-card__title"><a href="<?= e($p['url']) ?>"><?= e($p['title']) ?></a></h3>
            <p><?= e($p['excerpt']) ?></p>
            <a href="<?= e($p['url']) ?>" class="post-card__more">Read article <?= icon('arrow', 'icon icon--xs') ?></a>
        </div>
    </article>
<?php }

function article_schema(array $p): array
{
    return [
        '@type'            => 'BlogPosting',
        '@id'              => url('blog/' . $p['slug']) . '#article',
        'headline'         => $p['title'],
        'description'      => $p['description'],
        'image'            => [url(ltrim($p['image'], '/'))],
        'datePublished'    => date('c', strtotime($p['date'] . ' 09:00:00')),
        'dateModified'     => date('c', strtotime($p['updated'] . ' 09:00:00')),
        'author'           => ['@type' => 'Organization', 'name' => config('name') . ' Editorial Team', 'url' => url('about-us')],
        'publisher'        => ['@id' => url('') . '#organization'],
        'mainEntityOfPage' => ['@id' => url('blog/' . $p['slug']) . '#webpage'],
        'articleSection'   => $p['category_name'],
        'keywords'         => $p['keywords'],
        'wordCount'        => str_word_count(strip_tags($p['content'])),
        'inLanguage'       => 'en-US',
    ];
}
