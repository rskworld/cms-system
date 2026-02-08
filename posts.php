<?php
/**
 * Content Management System - Posts Listing (with tag filter & tag cloud)
 * Author: Molla Samser (Founder - RSK World)
 * Website: https://rskworld.in
 * Contact: help@rskworld.in | support@rskworld.in
 * Phone: +91 93305 39277
 * Address: Nutanhat, Mongolkote, Purba Burdwan, West Bengal, India - 713147
 * Year: 2026
 * © 2026 RSK World. All rights reserved.
 */
$pageTitle = 'Posts - ' . (defined('SITE_NAME') ? SITE_NAME : 'CMS');
require_once __DIR__ . '/config/config.php';
require_once __DIR__ . '/includes/header.php';
require_once __DIR__ . '/includes/functions.php';

$tagSlug = trim($_GET['tag'] ?? '');
$catSlug = trim($_GET['category'] ?? '');
$page = max(1, (int)($_GET['p'] ?? 1));
$perPage = max(1, (int) get_option('posts_per_page', 10));
$offset = ($page - 1) * $perPage;

if ($tagSlug !== '') {
    $posts = getPublishedContentByTag($tagSlug, 'post', $perPage, $offset);
    $total = getPublishedCountByTag($tagSlug, 'post');
} elseif ($catSlug !== '') {
    $posts = getPublishedContentByCategory($catSlug, 'post', $perPage, $offset);
    $total = getPublishedCountByCategory($catSlug, 'post');
} else {
    $posts = getPublishedContentWithSticky('post', $perPage, $offset);
    $pdo = getDbConnection();
    $total = (int)$pdo->query("SELECT COUNT(*) FROM content c JOIN content_types ct ON c.content_type_id = ct.id WHERE ct.slug = 'post' AND c.status = 'published' AND (c.published_at IS NULL OR c.published_at <= NOW())")->fetchColumn();
}
$totalPages = (int)ceil($total / $perPage);
$tagCloud = getTagCloud('post', 25);
$breadcrumbs = $tagSlug ? [['label' => 'Posts', 'url' => 'posts.php'], ['label' => 'Tag: ' . $tagSlug, 'url' => '']] : ($catSlug ? [['label' => 'Posts', 'url' => 'posts.php'], ['label' => 'Category: ' . $catSlug, 'url' => '']] : [['label' => 'Posts', 'url' => '']]);
?>
<?php require_once __DIR__ . '/includes/breadcrumbs.php'; ?>
<h1 class="mb-4">Posts<?php if ($tagSlug): ?> <span class="text-muted">· Tag: <?php echo escape($tagSlug); ?></span><?php endif; ?><?php if ($catSlug): ?> <span class="text-muted">· Category: <?php echo escape($catSlug); ?></span><?php endif; ?></h1>
<?php if (!empty($tagCloud)): ?>
<div class="mb-4">
    <span class="me-2">Tags:</span>
    <a href="posts.php" class="badge bg-primary text-decoration-none me-1">All</a>
    <?php foreach ($tagCloud as $t): ?><a href="posts.php?tag=<?php echo urlencode($t['slug']); ?>" class="badge bg-secondary text-decoration-none me-1"><?php echo escape($t['name']); ?> (<?php echo (int)$t['cnt']; ?>)</a><?php endforeach; ?>
</div>
<?php endif; ?>
<div class="row">
<div class="col-lg-8">
<?php foreach ($posts as $p):
    $url = 'single.php?type=post&slug=' . urlencode($p['slug']);
    $readingMin = readingTimeMinutes($p['body'] ?? '');
?>
<article class="card mb-3<?php echo !empty($p['is_sticky']) ? ' border-primary' : ''; ?>">
    <div class="card-body">
        <?php if (!empty($p['is_sticky'])): ?><span class="badge bg-primary me-2">Pinned</span><?php endif; ?>
        <h2 class="h5"><a href="<?php echo escape($url); ?>"><?php echo escape($p['title']); ?></a></h2>
        <p class="text-muted small"><?php echo escape($p['author_name']); ?> — <?php echo date('M j, Y', strtotime($p['published_at'])); ?> · <?php echo $readingMin; ?> min read</p>
        <p class="mb-0"><?php echo escape($p['excerpt'] ?: substr(strip_tags($p['body'] ?? ''), 0, 200) . '...'); ?></p>
    </div>
</article>
<?php endforeach; ?>
<?php if ($totalPages > 1): ?>
<nav><ul class="pagination"><?php for ($i = 1; $i <= $totalPages; $i++): ?><li class="page-item <?php echo $i === $page ? 'active' : ''; ?>"><a class="page-link" href="posts.php?<?php echo $tagSlug ? 'tag=' . urlencode($tagSlug) . '&' : ''; ?><?php echo $catSlug ? 'category=' . urlencode($catSlug) . '&' : ''; ?>p=<?php echo $i; ?>"><?php echo $i; ?></a></li><?php endfor; ?></ul></nav>
<?php endif; ?>
<?php if (empty($posts)): ?><p class="text-muted">No posts<?php if ($tagSlug): ?> in this tag<?php endif; ?><?php if ($catSlug): ?> in this category<?php endif; ?>.</p><?php endif; ?>
</div>
<?php $show_sidebar = true; require_once __DIR__ . '/includes/sidebar.php'; ?>
</div>
<?php require_once __DIR__ . '/includes/footer.php'; ?>
