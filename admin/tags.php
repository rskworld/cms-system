<?php
/**
 * Content Management System - Admin Tags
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

if ($_SERVER['REQUEST_METHOD'] === 'POST' && !empty(trim($_POST['name'] ?? ''))) {
    $name = trim($_POST['name']);
    $slug = slugify($name);
    try {
        $stmt = $pdo->prepare("INSERT INTO tags (name, slug) VALUES (?, ?)");
        $stmt->execute([$name, $slug]);
        logActivity('create', 'tag', (int)$pdo->lastInsertId(), $name);
    } catch (PDOException $e) { /* duplicate slug */ }
    header('Location: tags.php');
    exit;
}

$tags = [];
try {
    $tags = $pdo->query("SELECT t.*, (SELECT COUNT(*) FROM content_tags ct WHERE ct.tag_id = t.id) AS usage FROM tags t ORDER BY t.name")->fetchAll();
} catch (Exception $e) {}

?>
<h1 class="mb-4"><i class="fas fa-tags me-2"></i>Tags</h1>
<div class="row">
    <div class="col-md-4 mb-4">
        <div class="card">
            <div class="card-header">Add tag</div>
            <div class="card-body">
                <form method="post">
                    <div class="mb-2"><input type="text" name="name" class="form-control" placeholder="Tag name" required></div>
                    <button type="submit" class="btn btn-primary btn-sm">Add</button>
                </form>
            </div>
        </div>
    </div>
    <div class="col-md-8">
        <div class="card">
            <div class="card-body p-0">
                <table class="table table-hover mb-0">
                    <thead class="table-light"><tr><th>Name</th><th>Slug</th><th>Used</th></tr></thead>
                    <tbody>
                    <?php foreach ($tags as $t): ?>
                        <tr>
                            <td><?php echo escape($t['name']); ?></td>
                            <td><code><?php echo escape($t['slug']); ?></code></td>
                            <td><?php echo (int)$t['usage']; ?></td>
                        </tr>
                    <?php endforeach; ?>
                    </tbody>
                </table>
                <?php if (empty($tags)): ?><p class="p-3 text-muted mb-0">No tags. Add one above.</p><?php endif; ?>
            </div>
        </div>
    </div>
</div>
<?php require_once __DIR__ . '/includes/admin_footer.php'; ?>
