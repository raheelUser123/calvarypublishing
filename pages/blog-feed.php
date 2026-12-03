<?php
header('Content-Type: application/rss+xml; charset=utf-8');
$posts = array_slice(blog_posts(), 0, 20);
$last = $posts ? reset($posts)['updated'] : date('Y-m-d');
echo '<?xml version="1.0" encoding="UTF-8"?>' . "\n";
?>
<rss version="2.0" xmlns:atom="http://www.w3.org/2005/Atom">
<channel>
    <title><?= e(config('name')) ?> Blog</title>
    <link><?= e(url('blog')) ?></link>
    <atom:link href="<?= e(url('blog/feed.xml')) ?>" rel="self" type="application/rss+xml"/>
    <description>Writing, publishing and book marketing guides for Christian and independent authors.</description>
    <language>en-us</language>
    <lastBuildDate><?= date(DATE_RSS, strtotime($last)) ?></lastBuildDate>
<?php foreach ($posts as $p): ?>
    <item>
        <title><?= e($p['title']) ?></title>
        <link><?= e(url('blog/' . $p['slug'])) ?></link>
        <guid isPermaLink="true"><?= e(url('blog/' . $p['slug'])) ?></guid>
        <pubDate><?= date(DATE_RSS, strtotime($p['date'] . ' 09:00:00')) ?></pubDate>
        <category><?= e($p['category_name']) ?></category>
        <description><?= e($p['excerpt']) ?></description>
    </item>
<?php endforeach; ?>
</channel>
</rss>
