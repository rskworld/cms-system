<?php
/**
 * Content Management System - Admin Content List (DataTables & Bulk Actions)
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
$filter = $_GET['status'] ?? '';
$sql = "SELECT c.id, c.title, c.slug, c.status, c.published_at, c.updated_at, ct.name AS type_name, u.full_name AS author_name
        FROM content c
        JOIN content_types ct ON c.content_type_id = ct.id
        JOIN users u ON c.author_id = u.id
        WHERE 1=1";
$params = [];
if ($filter === 'trash') {
    $sql .= " AND c.status = 'trash'";
} elseif ($filter !== '') {
    $sql .= " AND c.status = ? AND c.status != 'trash'";
    $params[] = $filter;
} else {
    $sql .= " AND c.status != 'trash'";
}
$sql .= " ORDER BY c.updated_at DESC";
$stmt = $pdo->prepare($sql);
$stmt->execute($params);
$items = $stmt->fetchAll();
?>
<h1 class="mb-4"><i class="fas fa-file-alt me-2"></i>Content</h1>
<div class="d-flex flex-wrap gap-2 mb-3">
    <a href="content-edit.php" class="btn btn-primary"><i class="fas fa-plus me-1"></i> Add Content</a>
    <a href="content.php" class="btn btn-outline-secondary">All</a>
    <a href="content.php?status=published" class="btn btn-outline-success">Published</a>
    <a href="content.php?status=pending" class="btn btn-outline-warning">Pending</a>
    <a href="content.php?status=draft" class="btn btn-outline-secondary">Draft</a>
    <a href="content.php?status=trash" class="btn btn-outline-danger"><i class="fas fa-trash-alt me-1"></i>Trash</a>
</div>

<form method="post" action="content-bulk.php" id="bulk-form">
    <input type="hidden" name="redirect_status" value="<?php echo escape($filter); ?>">
    <div class="bulk-actions-bar d-none" id="bulk-bar">
        <span class="me-3"><strong id="bulk-count">0</strong> selected</span>
                        <select name="bulk_action" class="form-select form-select-sm d-inline-block w-auto me-2">
                            <option value="">— Bulk action —</option>
                            <?php if (canPublishContent()): ?><option value="publish">Publish</option><?php endif; ?>
                            <option value="draft">Move to Draft</option>
                            <option value="archive">Archive</option>
                            <?php if ($filter !== 'trash'): ?><option value="trash">Move to Trash</option><?php else: ?><option value="restore">Restore</option><option value="delete">Delete Permanently</option><?php endif; ?>
                        </select>
        <button type="submit" class="btn btn-sm btn-primary">Apply</button>
    </div>

    <div class="card">
        <div class="card-body p-0">
            <div class="table-responsive">
                <table class="table table-hover mb-0 datatable" id="content-table">
                    <thead class="table-light">
                        <tr>
                            <th width="40"><input type="checkbox" id="select-all" aria-label="Select all"></th>
                            <th>Title</th>
                            <th>Type</th>
                            <th>Author</th>
                            <th>Status</th>
                            <th>Updated</th>
                            <th width="220">Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                    <?php foreach ($items as $row): ?>
                        <tr>
                            <td><input type="checkbox" name="ids[]" value="<?php echo (int)$row['id']; ?>" class="row-select"></td>
                            <td><?php echo escape($row['title']); ?></td>
                            <td><?php echo escape($row['type_name']); ?></td>
                            <td><?php echo escape($row['author_name']); ?></td>
                            <td><span class="badge bg-<?php echo $row['status'] === 'published' ? 'success' : ($row['status'] === 'pending' ? 'warning' : ($row['status'] === 'trash' ? 'danger' : 'secondary')); ?>"><?php echo escape($row['status']); ?></span></td>
                            <td data-order="<?php echo strtotime($row['updated_at']); ?>"><?php echo escape($row['updated_at']); ?></td>
                            <td>
                                <div class="btn-group btn-group-actions">
                                    <a href="content-edit.php?id=<?php echo (int)$row['id']; ?>" class="btn btn-sm btn-outline-primary" title="Edit">Edit</a>
                                    <a href="content-duplicate.php?id=<?php echo (int)$row['id']; ?>" class="btn btn-sm btn-outline-secondary" title="Duplicate">Copy</a>
                                    <a href="workflow.php?content_id=<?php echo (int)$row['id']; ?>" class="btn btn-sm btn-outline-info" title="Workflow">Workflow</a>
                                </div>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                    </tbody>
                </table>
            </div>
            <?php if (empty($items)): ?><p class="p-3 text-muted mb-0">No content. <a href="content-edit.php">Add content</a>.</p><?php endif; ?>
        </div>
    </div>
</form>
<script>
document.addEventListener('DOMContentLoaded', function() {
    var selectAll = document.getElementById('select-all');
    var rowSelect = document.querySelectorAll('.row-select');
    var bulkBar = document.getElementById('bulk-bar');
    var bulkCount = document.getElementById('bulk-count');
    function updateBulk() {
        var n = document.querySelectorAll('.row-select:checked').length;
        bulkCount.textContent = n;
        bulkBar.classList.toggle('d-none', n === 0);
    }
    if (selectAll) selectAll.addEventListener('change', function() { rowSelect.forEach(function(cb) { cb.checked = selectAll.checked; }); updateBulk(); });
    rowSelect.forEach(function(cb) { cb.addEventListener('change', updateBulk); });
});
</script>
<?php require_once __DIR__ . '/includes/admin_footer.php'; ?>
