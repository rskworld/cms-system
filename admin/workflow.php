<?php
/**
 * Content Management System - Admin Workflow (approval)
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

$pdo = getDbConnection();
$contentId = isset($_GET['content_id']) ? (int)$_GET['content_id'] : 0;

// Submit workflow action
if ($_SERVER['REQUEST_METHOD'] === 'POST' && $contentId > 0) {
    $action = $_POST['action'] ?? '';
    $comment = trim($_POST['comment'] ?? '');
    $content = getContentById($contentId);
    if ($content && canPublishContent()) {
        if ($action === 'approve') {
            $pdo->prepare("UPDATE content SET status = 'published', published_at = NOW() WHERE id = ?")->execute([$contentId]);
            addWorkflowStep($contentId, $_SESSION['user_id'], WORKFLOW_STEP_APPROVED, $comment);
        } elseif ($action === 'reject') {
            $pdo->prepare("UPDATE content SET status = 'draft' WHERE id = ?")->execute([$contentId]);
            addWorkflowStep($contentId, $_SESSION['user_id'], WORKFLOW_STEP_REJECTED, $comment);
        }
        header('Location: workflow.php?content_id=' . $contentId);
        exit;
    }
}

// Pending list
$pending = $pdo->query("SELECT c.id, c.title, c.updated_at FROM content c WHERE c.status = 'pending' ORDER BY c.updated_at DESC")->fetchAll();

$content = null;
$workflowLog = [];
if ($contentId > 0) {
    $content = getContentById($contentId);
    if ($content) $workflowLog = getWorkflowLog($contentId);
}
?>
<h1 class="mb-4">Workflow</h1>
<?php if ($content): ?>
<div class="card mb-4">
    <div class="card-header d-flex justify-content-between align-items-center">
        <span><?php echo escape($content['title']); ?> — <?php echo escape($content['status']); ?></span>
        <a href="content-edit.php?id=<?php echo (int)$content['id']; ?>" class="btn btn-sm btn-outline-primary">Edit</a>
    </div>
    <div class="card-body">
        <?php if ($content['status'] === 'pending' && canPublishContent()): ?>
        <form method="post" class="mb-3">
            <input type="hidden" name="action" value="approve">
            <div class="mb-2"><textarea name="comment" class="form-control" rows="2" placeholder="Comment (optional)"></textarea></div>
            <button type="submit" class="btn btn-success me-2">Approve & Publish</button>
        </form>
        <form method="post" class="d-inline">
            <input type="hidden" name="action" value="reject">
            <div class="mb-2"><textarea name="comment" class="form-control" rows="2" placeholder="Rejection reason (optional)"></textarea></div>
            <button type="submit" class="btn btn-danger">Reject</button>
        </form>
        <?php endif; ?>
        <h6 class="mt-3">Workflow log</h6>
        <ul class="list-unstyled small">
            <?php foreach ($workflowLog as $w): ?>
                <li><strong><?php echo escape($w['user_name']); ?></strong> — <?php echo escape($w['step']); ?> <?php if ($w['comment']): ?> (<?php echo escape($w['comment']); ?>)<?php endif; ?> — <?php echo escape($w['created_at']); ?></li>
            <?php endforeach; ?>
            <?php if (empty($workflowLog)): ?><li class="text-muted">No workflow steps yet.</li><?php endif; ?>
        </ul>
    </div>
</div>
<?php endif; ?>
<div class="card">
    <div class="card-header">Pending approval</div>
    <div class="card-body">
        <ul class="list-group list-group-flush">
            <?php foreach ($pending as $p): ?>
                <li class="list-group-item d-flex justify-content-between"><span><?php echo escape($p['title']); ?></span><a href="workflow.php?content_id=<?php echo (int)$p['id']; ?>">Review</a></li>
            <?php endforeach; ?>
        </ul>
        <?php if (empty($pending)): ?><p class="text-muted mb-0">No content pending approval.</p><?php endif; ?>
    </div>
</div>
<?php require_once __DIR__ . '/includes/admin_footer.php'; ?>
