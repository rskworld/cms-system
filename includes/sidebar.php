<?php
/**
 * Sidebar widgets (WordPress-like: Recent Posts, Categories, Tag Cloud)
 * Include after defining $show_sidebar = true and loading functions.
 */
if (empty($show_sidebar)) return;
$recentPosts = getPublishedContentWithSticky('post', 5, 0);
$categories = getCategories();
$tagCloud = getTagCloud('post', 20);
?>
<aside class="col-lg-4">
    <div class="card mb-4">
        <div class="card-header"><i class="fas fa-newspaper me-1"></i> Recent Posts</div>
        <div class="list-group list-group-flush">
            <?php foreach ($recentPosts as $p): ?>
            <a href="single.php?type=post&slug=<?php echo urlencode($p['slug']); ?>" class="list-group-item list-group-item-action"><?php echo escape($p['title']); ?></a>
            <?php endforeach; ?>
        </div>
        <?php if (empty($recentPosts)): ?><div class="card-body text-muted small">No posts yet.</div><?php endif; ?>
    </div>
    <?php if (!empty($categories)): ?>
    <div class="card mb-4">
        <div class="card-header"><i class="fas fa-folder me-1"></i> Categories</div>
        <div class="list-group list-group-flush">
            <?php foreach ($categories as $c): ?>
            <a href="posts.php?category=<?php echo urlencode($c['slug']); ?>" class="list-group-item list-group-item-action"><?php echo escape($c['name']); ?></a>
            <?php endforeach; ?>
        </div>
    </div>
    <?php endif; ?>
    <?php if (!empty($tagCloud)): ?>
    <div class="card mb-4">
        <div class="card-header"><i class="fas fa-tags me-1"></i> Tags</div>
        <div class="card-body">
            <?php foreach ($tagCloud as $t): ?>
            <a href="posts.php?tag=<?php echo urlencode($t['slug']); ?>" class="badge bg-secondary text-decoration-none me-1 mb-1"><?php echo escape($t['name']); ?></a>
            <?php endforeach; ?>
        </div>
    </div>
    <?php endif; ?>
    <div class="card mb-4">
        <div class="card-header"><i class="fas fa-rss me-1"></i> Subscribe</div>
        <div class="card-body">
            <a href="feed.php" class="btn btn-outline-primary btn-sm"><i class="fas fa-rss me-1"></i> RSS Feed</a>
        </div>
    </div>
</aside>
