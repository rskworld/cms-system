<?php
/**
 * Content Management System - Export Content (JSON)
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
$typeSlug = $_GET['type'] ?? 'post';
$format = $_GET['format'] ?? 'json';

if ($format === 'download' || isset($_GET['download'])) {
    $stmt = $pdo->prepare("SELECT c.id, c.title, c.slug, c.excerpt, c.body, c.status, c.published_at, c.created_at, u.full_name AS author_name, ct.slug AS type_slug
        FROM content c JOIN users u ON c.author_id = u.id JOIN content_types ct ON c.content_type_id = ct.id WHERE ct.slug = ? ORDER BY c.published_at DESC");
    $stmt->execute([$typeSlug]);
    $rows = $stmt->fetchAll(PDO::FETCH_ASSOC);
    header('Content-Type: application/json; charset=utf-8');
    header('Content-Disposition: attachment; filename="cms-export-' . $typeSlug . '-' . date('Y-m-d') . '.json"');
    echo json_encode(['exported' => date('c'), 'type' => $typeSlug, 'items' => $rows], JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE);
    exit;
}

$count = $pdo->prepare("SELECT COUNT(*) FROM content c JOIN content_types ct ON c.content_type_id = ct.id WHERE ct.slug = ?");
$count->execute([$typeSlug]);
$total = (int) $count->fetchColumn();
?>
<h1 class="mb-4"><i class="fas fa-download me-2"></i>Export Content</h1>
<div class="card">
    <div class="card-body">
        <p class="text-muted">Export published content as JSON. Choose content type and download.</p>
        <form method="get" class="row g-2 align-items-end">
            <div class="col-auto">
                <label class="form-label mb-0">Content type</label>
                <select name="type" class="form-select">
                    <option value="post" <?php echo $typeSlug === 'post' ? 'selected' : ''; ?>>Post</option>
                    <option value="page" <?php echo $typeSlug === 'page' ? 'selected' : ''; ?>>Page</option>
                    <option value="article" <?php echo $typeSlug === 'article' ? 'selected' : ''; ?>>Article</option>
                </select>
            </div>
            <div class="col-auto">
                <input type="hidden" name="download" value="1">
                <button type="submit" class="btn btn-primary"><i class="fas fa-file-download me-1"></i> Download JSON</button>
            </div>
        </form>
        <p class="small text-muted mt-2 mb-0">Total <?php echo $total; ?> item(s) for <?php echo escape($typeSlug); ?>.</p>
    </div>
</div>
<?php require_once __DIR__ . '/includes/admin_footer.php'; ?>
