<?php
/**
 * Content Management System - Admin Comments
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

$action = $_GET['do'] ?? '';
$id = (int)($_GET['id'] ?? 0);
if ($action === 'approve' && $id) {
    $pdo->prepare("UPDATE comments SET status = 'approved' WHERE id = ?")->execute([$id]);
    logActivity('update', 'comment', $id, 'Approved');
    header('Location: comments.php');
    exit;
}
if ($action === 'delete' && $id) {
    $pdo->prepare("DELETE FROM comments WHERE id = ?")->execute([$id]);
    logActivity('delete', 'comment', $id);
    header('Location: comments.php');
    exit;
}
if ($action === 'spam' && $id) {
    $pdo->prepare("UPDATE comments SET status = 'spam' WHERE id = ?")->execute([$id]);
    header('Location: comments.php');
    exit;
}

$filter = $_GET['status'] ?? 'pending';
$sql = "SELECT co.*, c.title AS content_title, c.slug AS content_slug, ct.slug AS type_slug FROM comments co JOIN content c ON co.content_id = c.id JOIN content_types ct ON c.content_type_id = ct.id WHERE 1=1";
$params = [];
if ($filter !== '') {
    $sql .= " AND co.status = ?";
    $params[] = $filter;
}
$sql .= " ORDER BY co.created_at DESC";
$stmt = $pdo->prepare($sql);
$stmt->execute($params);
$comments = $stmt->fetchAll();
?>
<h1 class="mb-4"><i class="fas fa-comments me-2"></i>Comments</h1>
<p class="mb-3">
    <a href="comments.php" class="btn btn-sm btn-outline-secondary">All</a>
    <a href="comments.php?status=pending" class="btn btn-sm btn-outline-warning">Pending</a>
    <a href="comments.php?status=approved" class="btn btn-sm btn-outline-success">Approved</a>
    <a href="comments.php?status=spam" class="btn btn-sm btn-outline-danger">Spam</a>
</p>
<div class="card">
    <div class="card-body p-0">
        <div class="table-responsive">
            <table class="table table-hover mb-0">
                <thead class="table-light"><tr><th>Author</th><th>Comment</th><th>On</th><th>Status</th><th>Date</th><th>Actions</th></tr></thead>
                <tbody>
                <?php foreach ($comments as $c): ?>
                    <tr>
                        <td><?php echo escape($c['author_name']); ?><br><small class="text-muted"><?php echo escape($c['author_email']); ?></small></td>
                        <td><?php echo escape(substr($c['body'], 0, 80)); ?>...</td>
                        <td><a href="../single.php?type=<?php echo urlencode($c['type_slug']); ?>&slug=<?php echo urlencode($c['content_slug']); ?>"><?php echo escape($c['content_title']); ?></a></td>
                        <td><span class="badge bg-<?php echo $c['status'] === 'approved' ? 'success' : ($c['status'] === 'spam' ? 'danger' : 'warning'); ?>"><?php echo escape($c['status']); ?></span></td>
                        <td><?php echo escape($c['created_at']); ?></td>
                        <td>
                            <?php if ($c['status'] !== 'approved'): ?><a href="?do=approve&id=<?php echo $c['id']; ?>" class="btn btn-sm btn-outline-success">Approve</a><?php endif; ?>
                            <a href="?do=spam&id=<?php echo $c['id']; ?>" class="btn btn-sm btn-outline-secondary">Spam</a>
                            <a href="?do=delete&id=<?php echo $c['id']; ?>" class="btn btn-sm btn-outline-danger" onclick="return confirm('Delete?');">Delete</a>
                        </td>
                    </tr>
                <?php endforeach; ?>
                </tbody>
            </table>
        </div>
        <?php if (empty($comments)): ?><p class="p-3 text-muted mb-0">No comments.</p><?php endif; ?>
    </div>
</div>
<?php require_once __DIR__ . '/includes/admin_footer.php'; ?>
