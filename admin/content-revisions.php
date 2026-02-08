<?php
/**
 * Content Management System - Content Revisions (view/restore)
 * Author: Molla Samser (Founder - RSK World)
 * Website: https://rskworld.in
 * Contact: help@rskworld.in | support@rskworld.in
 * Phone: +91 93305 39277
 * Address: Nutanhat, Mongolkote, Purba Burdwan, West Bengal, India - 713147
 * Year: 2026
 * © 2026 RSK World. All rights reserved.
 */
require_once __DIR__ . '/includes/admin_header.php';
require_once __DIR__ . '/../includes/functions.php';

$contentId = (int)($_GET['content_id'] ?? 0);
if ($contentId < 1) {
    header('Location: content.php');
    exit;
}
$content = getContentById($contentId);
if (!$content) {
    header('Location: content.php');
    exit;
}

$restoreId = (int)($_GET['restore'] ?? 0);
if ($restoreId && canEditContent()) {
    restoreRevision($restoreId);
    logActivity('restore_revision', 'content', $contentId, "Revision #{$restoreId}");
    header('Location: content-edit.php?id=' . $contentId . '&toast=restored');
    exit;
}

$revisions = getRevisions($contentId);
?>
<h1 class="mb-4"><i class="fas fa-history me-2"></i>Revisions: <?php echo escape($content['title']); ?></h1>
<p><a href="content-edit.php?id=<?php echo $contentId; ?>" class="btn btn-outline-primary">Back to edit</a></p>
<div class="card">
    <div class="card-body p-0">
        <table class="table table-hover mb-0">
            <thead class="table-light"><tr><th>Revised at</th><th>By</th><th>Title</th><th></th></tr></thead>
            <tbody>
            <?php foreach ($revisions as $r): ?>
                <tr>
                    <td><?php echo escape($r['revised_at']); ?></td>
                    <td><?php echo escape($r['user_name'] ?? '—'); ?></td>
                    <td><?php echo escape($r['title']); ?></td>
                    <td><a href="?content_id=<?php echo $contentId; ?>&restore=<?php echo (int)$r['id']; ?>" class="btn btn-sm btn-outline-success" onclick="return confirm('Restore this version?');">Restore</a></td>
                </tr>
            <?php endforeach; ?>
            </tbody>
        </table>
        <?php if (empty($revisions)): ?><p class="p-3 text-muted mb-0">No revisions yet. Revisions are saved when you update content.</p><?php endif; ?>
    </div>
</div>
<?php require_once __DIR__ . '/includes/admin_footer.php'; ?>
