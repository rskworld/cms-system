<?php
/**
 * Content Management System - Draft Preview (by token)
 * Author: Molla Samser (Founder - RSK World)
 * Website: https://rskworld.in
 * Contact: help@rskworld.in | support@rskworld.in
 * Phone: +91 93305 39277
 * Address: Nutanhat, Mongolkote, Purba Burdwan, West Bengal, India - 713147
 * Year: 2026
 * © 2026 RSK World. All rights reserved.
 */
require_once __DIR__ . '/config/config.php';
require_once __DIR__ . '/includes/functions.php';

$token = trim($_GET['token'] ?? '');
if ($token === '') {
    header('HTTP/1.0 404 Not Found');
    exit('Not found');
}
$content = getContentByPreviewToken($token);
if (!$content) {
    header('HTTP/1.0 404 Not Found');
    exit('Not found');
}
$pageTitle = $content['title'] . ' (Preview) - ' . SITE_NAME;
require_once __DIR__ . '/includes/header.php';
$featuredUrl = '';
if (!empty($content['featured_image_id'])) {
    $med = getMediaById($content['featured_image_id']);
    if ($med) $featuredUrl = getMediaUrl($med);
}
?>
<div class="alert alert-warning mb-3">This is a preview of draft content. Not visible to the public.</div>
<article class="single-content">
    <h1><?php echo escape($content['title']); ?></h1>
    <p class="text-muted"><?php echo escape($content['author_name']); ?> — <?php echo $content['published_at'] ? date('F j, Y', strtotime($content['published_at'])) : 'Draft'; ?></p>
    <?php if ($featuredUrl): ?><img src="<?php echo escape($featuredUrl); ?>" alt="" class="img-fluid rounded mb-3"><?php endif; ?>
    <div class="content-body"><?php echo $content['body']; ?></div>
</article>
<?php require_once __DIR__ . '/includes/footer.php'; ?>
