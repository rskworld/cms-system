<?php
/**
 * Content Management System - Admin Bulk Actions
 * Author: Molla Samser (Founder - RSK World)
 * Website: https://rskworld.in
 * Contact: help@rskworld.in | support@rskworld.in
 * Phone: +91 93305 39277
 * Address: Nutanhat, Mongolkote, Purba Burdwan, West Bengal, India - 713147
 * Year: 2026
 * © 2026 RSK World. All rights reserved.
 */
require_once __DIR__ . '/../config/config.php';
require_once __DIR__ . '/../config/database.php';
require_once __DIR__ . '/../includes/auth.php';
require_once __DIR__ . '/../includes/functions.php';

if (!canEditContent() || $_SERVER['REQUEST_METHOD'] !== 'POST') {
    header('Location: content.php');
    exit;
}
$ids = array_filter(array_map('intval', $_POST['ids'] ?? []));
$action = $_POST['bulk_action'] ?? '';
if (empty($ids) || !in_array($action, ['publish', 'archive', 'draft', 'delete', 'trash', 'restore'], true)) {
    header('Location: content.php?toast=bulk');
    exit;
}
$pdo = getDbConnection();
$canPublish = canPublishContent();
$userId = $_SESSION['user_id'];
$isAdmin = ($_SESSION['role_slug'] ?? '') === 'admin';

foreach ($ids as $id) {
    $stmt = $pdo->prepare("SELECT id, author_id FROM content WHERE id = ?");
    $stmt->execute([$id]);
    $row = $stmt->fetch();
    if (!$row) continue;
    if (!$isAdmin && (int)$row['author_id'] !== $userId) continue;

    if ($action === 'publish' && $canPublish) {
        $pdo->prepare("UPDATE content SET status = 'published', published_at = COALESCE(published_at, NOW()) WHERE id = ?")->execute([$id]);
        logActivity('bulk_publish', 'content', $id);
    } elseif ($action === 'archive') {
        $pdo->prepare("UPDATE content SET status = 'archived' WHERE id = ?")->execute([$id]);
        logActivity('bulk_archive', 'content', $id);
    } elseif ($action === 'draft') {
        $pdo->prepare("UPDATE content SET status = 'draft' WHERE id = ?")->execute([$id]);
        logActivity('bulk_draft', 'content', $id);
    } elseif ($action === 'trash') {
        $pdo->prepare("UPDATE content SET status = 'trash' WHERE id = ?")->execute([$id]);
        logActivity('trash', 'content', $id);
    } elseif ($action === 'restore') {
        $pdo->prepare("UPDATE content SET status = 'draft' WHERE id = ?")->execute([$id]);
        logActivity('restore', 'content', $id);
    } elseif ($action === 'delete') {
        $pdo->prepare("DELETE FROM content WHERE id = ?")->execute([$id]);
        logActivity('delete', 'content', $id, 'Bulk delete');
    }
}
$redirectStatus = trim($_POST['redirect_status'] ?? '');
header('Location: content.php?' . ($redirectStatus !== '' ? 'status=' . urlencode($redirectStatus) . '&' : '') . 'toast=bulk');
exit;
