<?php
/**
 * SEO: meta tags, Open Graph, Twitter cards and JSON-LD structured data.
 *
 * Every page sets $page = ['title' => ..., 'description' => ..., 'keywords' => ..., ...]
 * before including the header. render_seo() prints the full <head> SEO block.
 */

function seo_defaults(): array
{
    return [
        'title'       => 'Calvary Publishers | Christian & Self-Publishing Services for Authors',
        'description' => 'Calvary Publishers helps authors write, edit, design, publish and market books worldwide. Ghostwriting, editing, cover design, formatting, audiobooks and Amazon publishing — you keep 100% of your rights.',
        'keywords'    => 'book publishing services, christian book publishing, self publishing company, ghostwriting services, book editing services, book cover design, book marketing services, amazon kdp publishing, audiobook production',
        'image'       => url('assets/img/og-image.jpg'),
        'type'        => 'website',
        'robots'      => 'index, follow, max-image-preview:large, max-snippet:-1, max-video-preview:-1',
        'schema'      => [],
        'breadcrumbs' => [],
    ];
}

function render_seo(array $page): void
{
    $p = array_merge(seo_defaults(), $page);
    $canonical = $p['canonical'] ?? url(ltrim(current_path(), '/'));
    if (current_path() === '/') {
        $canonical = url('');
    }
    $title = $p['title'];
    ?>
    <title><?= e($title) ?></title>
    <meta name="description" content="<?= e($p['description']) ?>">
    <meta name="keywords" content="<?= e($p['keywords']) ?>">
    <meta name="robots" content="<?= e($p['robots']) ?>">
    <meta name="author" content="<?= e(config('name')) ?>">
    <link rel="canonical" href="<?= e($canonical) ?>">
    <link rel="alternate" hreflang="en-us" href="<?= e($canonical) ?>">
    <link rel="alternate" hreflang="x-default" href="<?= e($canonical) ?>">
<?php if (config('analytics.gsv')): ?>
    <meta name="google-site-verification" content="<?= e(config('analytics.gsv')) ?>">
<?php endif; ?>
<?php if (!empty($p['head_extra'])) echo '    ' . $p['head_extra'] . "\n"; ?>
    <!-- Open Graph -->
    <meta property="og:locale" content="en_US">
    <meta property="og:type" content="<?= e($p['type']) ?>">
    <meta property="og:site_name" content="<?= e(config('name')) ?>">
    <meta property="og:title" content="<?= e($p['og_title'] ?? $title) ?>">
    <meta property="og:description" content="<?= e($p['description']) ?>">
    <meta property="og:url" content="<?= e($canonical) ?>">
    <meta property="og:image" content="<?= e($p['image']) ?>">
    <meta property="og:image:width" content="1200">
    <meta property="og:image:height" content="630">
    <meta property="og:image:alt" content="<?= e(config('name')) ?>">
    <!-- Twitter -->
    <meta name="twitter:card" content="summary_large_image">
    <meta name="twitter:title" content="<?= e($p['og_title'] ?? $title) ?>">
    <meta name="twitter:description" content="<?= e($p['description']) ?>">
    <meta name="twitter:image" content="<?= e($p['image']) ?>">
    <?php
    $graph = [organization_schema(), website_schema()];
    $graph[] = [
        '@type'       => 'WebPage',
        '@id'         => $canonical . '#webpage',
        'url'         => $canonical,
        'name'        => $title,
        'description' => $p['description'],
        'isPartOf'    => ['@id' => url('') . '#website'],
        'about'       => ['@id' => url('') . '#organization'],
        'inLanguage'  => 'en-US',
    ];
    if (!empty($p['breadcrumbs'])) {
        $items = [['name' => 'Home', 'url' => url('')]];
        foreach ($p['breadcrumbs'] as $name => $path) {
            $items[] = ['name' => $name, 'url' => url(ltrim($path, '/'))];
        }
        $list = [];
        foreach ($items as $i => $item) {
            $list[] = ['@type' => 'ListItem', 'position' => $i + 1, 'name' => $item['name'], 'item' => $item['url']];
        }
        $graph[] = ['@type' => 'BreadcrumbList', '@id' => $canonical . '#breadcrumb', 'itemListElement' => $list];
    }
    foreach ($p['schema'] as $node) {
        $graph[] = $node;
    }
    echo '<script type="application/ld+json">' . json_encode(['@context' => 'https://schema.org', '@graph' => $graph], JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE) . "</script>\n";
}

function organization_schema(): array
{
    $org = [
        '@type'       => 'Organization',
        '@id'         => url('') . '#organization',
        'name'        => config('name'),
        'url'         => url(''),
        'logo'        => ['@type' => 'ImageObject', 'url' => url('assets/img/logo.png'), 'width' => 560, 'height' => 214],
        'slogan'      => config('tagline'),
        'email'       => config('email'),
        'telephone'   => config('phone'),
        'address'     => ['@type' => 'PostalAddress', 'streetAddress' => config('address')],
        'contactPoint'=> [[
            '@type'             => 'ContactPoint',
            'telephone'         => config('phone'),
            'email'             => config('email'),
            'contactType'       => 'customer service',
            'areaServed'        => ['US', 'CA', 'GB', 'AU'],
            'availableLanguage' => ['English'],
        ]],
    ];
    if (config('social')) {
        $org['sameAs'] = array_values(config('social'));
    }
    return $org;
}

function website_schema(): array
{
    return [
        '@type'     => 'WebSite',
        '@id'       => url('') . '#website',
        'url'       => url(''),
        'name'      => config('name'),
        'publisher' => ['@id' => url('') . '#organization'],
        'inLanguage'=> 'en-US',
    ];
}

function service_schema(array $service, string $slug): array
{
    return [
        '@type'       => 'Service',
        '@id'         => url($slug) . '#service',
        'name'        => $service['name'],
        'serviceType' => $service['name'],
        'description' => $service['meta_description'],
        'provider'    => ['@id' => url('') . '#organization'],
        'areaServed'  => ['@type' => 'Country', 'name' => 'United States'],
        'url'         => url($slug),
    ];
}

function faq_schema(array $faqs): array
{
    $items = [];
    foreach ($faqs as $f) {
        $items[] = [
            '@type' => 'Question',
            'name'  => $f['q'],
            'acceptedAnswer' => ['@type' => 'Answer', 'text' => strip_tags($f['a'])],
        ];
    }
    return ['@type' => 'FAQPage', 'mainEntity' => $items];
}
