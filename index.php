<?php
/**
 * Content Management System - Homepage
 * Author: Molla Samser (Founder - RSK World)
 * Website: https://rskworld.in
 * Contact: help@rskworld.in | support@rskworld.in
 * Phone: +91 93305 39277
 * Address: Nutanhat, Mongolkote, Purba Burdwan, West Bengal, India - 713147
 * Year: 2026
 * © 2026 RSK World. All rights reserved.
 */
$pageTitle = 'Home - ' . (defined('SITE_NAME') ? SITE_NAME : 'Content Management System');
require_once __DIR__ . '/config/config.php';
require_once __DIR__ . '/includes/header.php';
require_once __DIR__ . '/includes/functions.php';

$showOnFront = get_option('show_on_front', 'posts');
$pageOnFront = (int) get_option('page_on_front', 0);
$siteName = get_option('blogname', SITE_NAME);
$tagline = get_option('blogdescription', '');

if ($showOnFront === 'page' && $pageOnFront > 0) {
    $frontPage = getContentById($pageOnFront);
    if ($frontPage && ($frontPage['status'] ?? '') === 'published') {
        $pageTitle = ($frontPage['meta_title'] ?: $frontPage['title']) . ' - ' . $siteName;
        $featuredUrl = '';
        if (!empty($frontPage['featured_image_id'])) {
            $med = getMediaById($frontPage['featured_image_id']);
            if ($med) $featuredUrl = getMediaUrl($med);
        }
        ?>
        <article class="single-content">
            <h1><?php echo escape($frontPage['title']); ?></h1>
            <?php if ($featuredUrl): ?><img src="<?php echo escape($featuredUrl); ?>" alt="" class="img-fluid rounded mb-3"><?php endif; ?>
            <div class="content-body"><?php echo $frontPage['body']; ?></div>
        </article>
        <?php
        $recentTitle = get_option('page_for_posts', 0) ? 'Latest Posts' : 'Recent Posts';
        $postsPerPage = max(1, (int) get_option('posts_per_page', 10));
        $posts = getPublishedContentWithSticky('post', min(5, $postsPerPage), 0);
        if (!empty($posts)) {
            echo '<h2 class="h4 mt-5 mb-3"><i class="fas fa-newspaper me-2 text-primary"></i>' . escape($recentTitle) . '</h2>';
            echo '<div class="row g-3">';
            foreach ($posts as $p) {
                $url = 'single.php?type=post&slug=' . urlencode($p['slug']);
                $imgUrl = '';
                if (!empty($p['featured_image_id'])) { $med = getMediaById($p['featured_image_id']); if ($med) $imgUrl = getMediaUrl($med); }
                echo '<div class="col-md-4"><div class="card h-100">';
                if ($imgUrl) echo '<img src="' . escape($imgUrl) . '" class="card-img-top" alt="" style="height:160px;object-fit:cover;">';
                echo '<div class="card-body"><h5 class="card-title"><a href="' . escape($url) . '">' . escape($p['title']) . '</a></h5>';
                echo '<p class="card-text small text-muted">' . escape($p['excerpt'] ?: substr(strip_tags($p['body'] ?? ''), 0, 120) . '...') . '</p>';
                echo '<p class="small mb-0">' . escape($p['author_name']) . ' — ' . date('M j, Y', strtotime($p['published_at'])) . '</p></div></div></div>';
            }
            echo '</div><p class="mt-3"><a href="posts.php">View all posts</a></p>';
        }
        require_once __DIR__ . '/includes/footer.php';
        exit;
    }
}

$posts = getPublishedContentWithSticky('post', 5, 0);
?>
<div class="hero-cms">
    <div class="container-fluid position-relative">
        <h1 class="display-6 mb-2">Welcome to <?php echo escape($siteName); ?></h1>
        <p class="lead mb-3"><?php echo $tagline ? escape($tagline) : 'Flexible CMS with dynamic content, user roles, media library, and workflow automation.'; ?></p>
        <p class="mb-0 small opacity-90">By <a href="https://rskworld.in">RSK World</a> · Molla Samser · &copy; 2026</p>
    </div>
</div>
<h2 class="h4 mb-3"><i class="fas fa-newspaper me-2 text-primary"></i>Recent Posts</h2>
<?php if (!empty($posts)): ?>
<div class="row g-3">
    <?php foreach ($posts as $p): 
        $url = 'single.php?type=post&slug=' . urlencode($p['slug']);
        $imgUrl = '';
        if (!empty($p['featured_image_id'])) {
            $med = getMediaById($p['featured_image_id']);
            if ($med) $imgUrl = getMediaUrl($med);
        }
    ?>
    <div class="col-md-4">
        <div class="card h-100">
            <?php if ($imgUrl): ?><img src="<?php echo escape($imgUrl); ?>" class="card-img-top" alt="" style="height:160px;object-fit:cover;"><?php endif; ?>
            <div class="card-body">
                <h5 class="card-title"><a href="<?php echo escape($url); ?>"><?php echo escape($p['title']); ?></a></h5>
                <p class="card-text small text-muted"><?php echo escape($p['excerpt'] ?: substr(strip_tags($p['body'] ?? ''), 0, 120) . '...'); ?></p>
                <p class="small mb-0"><?php echo escape($p['author_name']); ?> — <?php echo date('M j, Y', strtotime($p['published_at'])); ?></p>
            </div>
        </div>
    </div>
    <?php endforeach; ?>
</div>
<p class="mt-3"><a href="posts.php">View all posts</a></p>
<?php else: ?>
<p class="text-muted">No posts yet. <a href="admin/content-edit.php">Add content</a> from the admin (login required).</p>
<?php endif; ?>
<?php require_once __DIR__ . '/includes/footer.php'; ?>
