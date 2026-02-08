<?php
/**
 * Content Management System - Admin Dashboard (Charts & Activity)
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
$stats = [
    'content' => (int)$pdo->query("SELECT COUNT(*) FROM content")->fetchColumn(),
    'published' => (int)$pdo->query("SELECT COUNT(*) FROM content WHERE status = 'published'")->fetchColumn(),
    'pending' => (int)$pdo->query("SELECT COUNT(*) FROM content WHERE status = 'pending'")->fetchColumn(),
    'draft' => (int)$pdo->query("SELECT COUNT(*) FROM content WHERE status = 'draft'")->fetchColumn(),
    'users' => (int)$pdo->query("SELECT COUNT(*) FROM users")->fetchColumn(),
    'media' => (int)$pdo->query("SELECT COUNT(*) FROM media")->fetchColumn(),
];
$recent = $pdo->query("SELECT c.id, c.title, c.status, c.updated_at FROM content c ORDER BY c.updated_at DESC LIMIT 8")->fetchAll();
$activity = getRecentActivity(12);

// Chart data: content by type
$chartTypes = $pdo->query("SELECT ct.name, COUNT(c.id) AS cnt FROM content_types ct LEFT JOIN content c ON c.content_type_id = ct.id GROUP BY ct.id, ct.name")->fetchAll();
$chartStatus = $pdo->query("SELECT status, COUNT(*) AS cnt FROM content GROUP BY status")->fetchAll();
?>
<h1 class="mb-4"><i class="fas fa-tachometer-alt me-2"></i>Dashboard</h1>

<div class="row g-3 mb-4">
    <div class="col-6 col-md-4 col-lg-2">
        <div class="card stat-card h-100">
            <div class="card-body d-flex align-items-center">
                <div class="stat-icon bg-primary bg-opacity-10 text-primary me-3"><i class="fas fa-file-alt"></i></div>
                <div><h5 class="mb-0"><?php echo $stats['content']; ?></h5><small class="text-muted">Total Content</small></div>
            </div>
        </div>
    </div>
    <div class="col-6 col-md-4 col-lg-2">
        <div class="card stat-card h-100">
            <div class="card-body d-flex align-items-center">
                <div class="stat-icon bg-success bg-opacity-10 text-success me-3"><i class="fas fa-check-circle"></i></div>
                <div><h5 class="mb-0"><?php echo $stats['published']; ?></h5><small class="text-muted">Published</small></div>
            </div>
        </div>
    </div>
    <div class="col-6 col-md-4 col-lg-2">
        <div class="card stat-card h-100">
            <div class="card-body d-flex align-items-center">
                <div class="stat-icon bg-warning bg-opacity-10 text-warning me-3"><i class="fas fa-clock"></i></div>
                <div><h5 class="mb-0"><?php echo $stats['pending']; ?></h5><small class="text-muted">Pending</small></div>
            </div>
        </div>
    </div>
    <div class="col-6 col-md-4 col-lg-2">
        <div class="card stat-card h-100">
            <div class="card-body d-flex align-items-center">
                <div class="stat-icon bg-secondary bg-opacity-10 text-secondary me-3"><i class="fas fa-users"></i></div>
                <div><h5 class="mb-0"><?php echo $stats['users']; ?></h5><small class="text-muted">Users</small></div>
            </div>
        </div>
    </div>
    <div class="col-6 col-md-4 col-lg-2">
        <div class="card stat-card h-100">
            <div class="card-body d-flex align-items-center">
                <div class="stat-icon bg-info bg-opacity-10 text-info me-3"><i class="fas fa-images"></i></div>
                <div><h5 class="mb-0"><?php echo $stats['media']; ?></h5><small class="text-muted">Media</small></div>
            </div>
        </div>
    </div>
</div>

<div class="row g-4">
    <div class="col-lg-6">
        <div class="card h-100">
            <div class="card-header">Content by type</div>
            <div class="card-body"><canvas id="chartTypes" height="200"></canvas></div>
        </div>
    </div>
    <div class="col-lg-6">
        <div class="card h-100">
            <div class="card-header">Content by status</div>
            <div class="card-body"><canvas id="chartStatus" height="200"></canvas></div>
        </div>
    </div>
</div>

<div class="row g-4 mt-2">
    <div class="col-lg-6">
        <div class="card">
            <div class="card-header d-flex justify-content-between align-items-center">
                <span>Recent Content</span>
                <a href="content.php" class="btn btn-sm btn-outline-primary">View all</a>
            </div>
            <div class="card-body p-0">
                <div class="table-responsive">
                    <table class="table table-hover mb-0">
                        <thead class="table-light"><tr><th>Title</th><th>Status</th><th>Updated</th><th></th></tr></thead>
                        <tbody>
                        <?php foreach ($recent as $r): ?>
                            <tr>
                                <td><?php echo escape($r['title']); ?></td>
                                <td><span class="badge bg-<?php echo $r['status'] === 'published' ? 'success' : ($r['status'] === 'pending' ? 'warning' : 'secondary'); ?>"><?php echo escape($r['status']); ?></span></td>
                                <td class="small text-muted"><?php echo escape($r['updated_at']); ?></td>
                                <td><a href="content-edit.php?id=<?php echo (int)$r['id']; ?>" class="btn btn-sm btn-outline-primary">Edit</a></td>
                            </tr>
                        <?php endforeach; ?>
                        </tbody>
                    </table>
                </div>
                <?php if (empty($recent)): ?><p class="p-3 text-muted mb-0">No content yet. <a href="content-edit.php">Add content</a>.</p><?php endif; ?>
            </div>
        </div>
    </div>
    <div class="col-lg-6">
        <div class="card">
            <div class="card-header">Recent Activity</div>
            <div class="card-body">
                <ul class="list-unstyled mb-0">
                    <?php foreach ($activity as $a): ?>
                        <li class="activity-item <?php echo escape($a['action']); ?> py-2 border-bottom border-light">
                            <small class="text-muted"><?php echo escape($a['created_at']); ?></small>
                            <span class="d-block"><?php echo escape($a['user_name'] ?: 'System'); ?> — <?php echo escape($a['action']); ?><?php if ($a['details']): ?> (<?php echo escape($a['details']); ?>)<?php endif; ?></span>
                        </li>
                    <?php endforeach; ?>
                </ul>
                <?php if (empty($activity)): ?><p class="text-muted mb-0">No activity yet.</p><?php endif; ?>
            </div>
        </div>
    </div>
</div>

<script>
document.addEventListener('DOMContentLoaded', function() {
    if (typeof Chart === 'undefined') return;
    var typesData = <?php echo json_encode($chartTypes); ?>;
    var statusData = <?php echo json_encode($chartStatus); ?>;
    if (typesData.length) {
        new Chart(document.getElementById('chartTypes'), {
            type: 'doughnut',
            data: {
                labels: typesData.map(function(r) { return r.name; }),
                datasets: [{ data: typesData.map(function(r) { return r.cnt; }), backgroundColor: ['#0d6efd','#198754','#ffc107'] }]
            },
            options: { responsive: true, maintainAspectRatio: false }
        });
    }
    if (statusData.length) {
        new Chart(document.getElementById('chartStatus'), {
            type: 'bar',
            data: {
                labels: statusData.map(function(r) { return r.status; }),
                datasets: [{ label: 'Count', data: statusData.map(function(r) { return r.cnt; }), backgroundColor: ['#6c757d','#ffc107','#198754','#0d6efd'] }]
            },
            options: { responsive: true, maintainAspectRatio: false, scales: { y: { beginAtZero: true } } }
        });
    }
});
</script>
<?php require_once __DIR__ . '/includes/admin_footer.php'; ?>
