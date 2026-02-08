<?php
/**
 * Content Management System - Admin Users (admin only)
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

if (!canManageUsers()) {
    header('Location: index.php');
    exit;
}

$pdo = getDbConnection();
$users = $pdo->query("SELECT u.id, u.username, u.email, u.full_name, u.is_active, u.created_at, r.name AS role_name FROM users u JOIN roles r ON u.role_id = r.id ORDER BY u.id")->fetchAll();
?>
<h1 class="mb-4">Users</h1>
<div class="card">
    <div class="card-body p-0">
        <table class="table table-hover mb-0">
            <thead class="table-light"><tr><th>ID</th><th>Username</th><th>Email</th><th>Full name</th><th>Role</th><th>Active</th><th>Created</th></tr></thead>
            <tbody>
            <?php foreach ($users as $u): ?>
                <tr>
                    <td><?php echo (int)$u['id']; ?></td>
                    <td><?php echo escape($u['username']); ?></td>
                    <td><?php echo escape($u['email']); ?></td>
                    <td><?php echo escape($u['full_name']); ?></td>
                    <td><?php echo escape($u['role_name']); ?></td>
                    <td><?php echo $u['is_active'] ? 'Yes' : 'No'; ?></td>
                    <td><?php echo escape($u['created_at']); ?></td>
                </tr>
            <?php endforeach; ?>
            </tbody>
        </table>
    </div>
</div>
<?php require_once __DIR__ . '/includes/admin_footer.php'; ?>
