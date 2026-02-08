<?php
/**
 * Content Management System - Search (public)
 * Author: Molla Samser (Founder - RSK World)
 * Website: https://rskworld.in
 * Contact: help@rskworld.in | support@rskworld.in
 * Phone: +91 93305 39277
 * Address: Nutanhat, Mongolkote, Purba Burdwan, West Bengal, India - 713147
 * Year: 2026
 * © 2026 RSK World. All rights reserved.
 */
$pageTitle = 'Search - ' . (defined('SITE_NAME') ? SITE_NAME : 'CMS');
require_once __DIR__ . '/config/config.php';
require_once __DIR__ . '/includes/header.php';
require_once __DIR__ . '/includes/functions.php';

$q = trim($_GET['q'] ?? '');
$results = [];
if ($q !== '') {
    $pdo = getDbConnection();
    $term = '%' . $q . '%';
    $stmt = $pdo->prepare("SELECT c.id, c.title, c.slug, c.excerpt, c.updated_at, ct.slug AS type_slug, u.full_name AS author_name
                           FROM content c
                           JOIN content_types ct ON c.content_type_id = ct.id
                           JOIN users u ON c.author_id = u.id
                           WHERE c.status = 'published' AND (c.published_at IS NULL OR c.published_at <= NOW())
                           AND (c.title LIKE ? OR c.excerpt LIKE ? OR c.body LIKE ?)
                           ORDER BY c.updated_at DESC
                           LIMIT 30");
    $stmt->execute([$term, $term, $term]);
    $results = $stmt->fetchAll();
}
?>
<div class="hero-cms mb-4">
    <div class="container-fluid">
        <h1 class="h3 mb-2"><i class="fas fa-search me-2"></i>Search</h1>
        <form action="search.php" method="get" class="search-form d-flex gap-2" style="max-width:400px">
            <input type="search" name="q" class="form-control" placeholder="Search content..." value="<?php echo escape($q); ?>" required>
            <button type="submit" class="btn btn-light">Search</button>
        </form>
    </div>
</div>
<?php if ($q === ''): ?>
    <p class="text-muted">Enter a search term above.</p>
<?php elseif (empty($results)): ?>
    <p class="text-muted">No results for &ldquo;<?php echo escape($q); ?>&rdquo;.</p>
<?php else: ?>
    <p class="text-muted mb-3"><?php echo count($results); ?> result(s) for &ldquo;<?php echo escape($q); ?>&rdquo;</p>
    <div class="list-group">
        <?php foreach ($results as $r):
            $url = 'single.php?type=' . urlencode($r['type_slug']) . '&slug=' . urlencode($r['slug']);
        ?>
            <a href="<?php echo escape($url); ?>" class="list-group-item list-group-item-action">
                <div class="d-flex w-100 justify-content-between">
                    <h6 class="mb-1"><?php echo escape($r['title']); ?></h6>
                    <small class="text-muted"><?php echo escape($r['type_slug']); ?></small>
                </div>
                <?php if ($r['excerpt']): ?><p class="mb-1 small text-muted"><?php echo escape(substr($r['excerpt'], 0, 160)); ?>...</p><?php endif; ?>
                <small><?php echo escape($r['author_name']); ?> · <?php echo date('M j, Y', strtotime($r['updated_at'])); ?></small>
            </a>
        <?php endforeach; ?>
    </div>
<?php endif; ?>
<?php require_once __DIR__ . '/includes/footer.php'; ?>
