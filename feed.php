<?php
/**
 * Content Management System - RSS Feed (WordPress-like)
 * Author: Molla Samser (Founder - RSK World)
 * Year: 2026
 */
require_once __DIR__ . '/config/config.php';
require_once __DIR__ . '/config/database.php';
require_once __DIR__ . '/includes/functions.php';

header('Content-Type: application/rss+xml; charset=utf-8');

$siteName = get_option('blogname', SITE_NAME);
$tagline = get_option('blogdescription', '');
$posts = getPublishedContentWithSticky('post', 20, 0);
$baseUrl = rtrim(SITE_URL ?? ('http://' . ($_SERVER['HTTP_HOST'] ?? '') . dirname($_SERVER['SCRIPT_NAME'])), '/');
?>
<?php echo '<?xml version="1.0" encoding="UTF-8"?>'; ?>
<rss version="2.0" xmlns:atom="http://www.w3.org/2005/Atom">
<channel>
    <title><?php echo escape($siteName); ?></title>
    <link><?php echo escape($baseUrl); ?></link>
    <description><?php echo escape($tagline); ?></description>
    <language>en</language>
    <lastBuildDate><?php echo date(DATE_RSS); ?></lastBuildDate>
    <atom:link href="<?php echo escape($baseUrl); ?>/feed.php" rel="self" type="application/rss+xml"/>
    <?php foreach ($posts as $p):
        $url = $baseUrl . '/single.php?type=post&amp;slug=' . urlencode($p['slug']);
        $pubDate = $p['published_at'] ? date(DATE_RSS, strtotime($p['published_at'])) : date(DATE_RSS);
        $desc = $p['excerpt'] ?: strip_tags(substr($p['body'] ?? '', 0, 300)) . '...';
    ?>
    <item>
        <title><?php echo escape($p['title']); ?></title>
        <link><?php echo $url; ?></link>
        <guid isPermaLink="true"><?php echo $url; ?></guid>
        <pubDate><?php echo $pubDate; ?></pubDate>
        <description><?php echo escape($desc); ?></description>
        <author><?php echo escape($p['author_name'] ?? ''); ?></author>
    </item>
    <?php endforeach; ?>
</channel>
</rss>
