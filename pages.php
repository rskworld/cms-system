<?php
/**
 * Content Management System - Pages Listing
 * Author: Molla Samser (Founder - RSK World)
 * Website: https://rskworld.in
 * Contact: help@rskworld.in | support@rskworld.in
 * Phone: +91 93305 39277
 * Address: Nutanhat, Mongolkote, Purba Burdwan, West Bengal, India - 713147
 * Year: 2026
 * © 2026 RSK World. All rights reserved.
 */
$pageTitle = 'Pages - ' . (defined('SITE_NAME') ? SITE_NAME : 'CMS');
require_once __DIR__ . '/config/config.php';
require_once __DIR__ . '/includes/header.php';
require_once __DIR__ . '/includes/functions.php';

$pages = getPublishedContent('page', 50, 0);
$breadcrumbs = [['label' => 'Pages', 'url' => '']];
?>
<?php require_once __DIR__ . '/includes/breadcrumbs.php'; ?>
<h1 class="mb-4">Pages</h1>
<ul class="list-group">
<?php foreach ($pages as $p): ?>
    <li class="list-group-item"><a href="single.php?type=page&slug=<?php echo urlencode($p['slug']); ?>"><?php echo escape($p['title']); ?></a></li>
<?php endforeach; ?>
</ul>
<?php if (empty($pages)): ?><p class="text-muted">No pages yet.</p><?php endif; ?>
<?php require_once __DIR__ . '/includes/footer.php'; ?>
