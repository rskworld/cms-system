<?php
/**
 * Content Management System - Duplicate Content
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

if (!canEditContent()) {
    header('Location: content.php');
    exit;
}
$id = isset($_GET['id']) ? (int)$_GET['id'] : 0;
if ($id < 1) {
    header('Location: content.php');
    exit;
}
$pdo = getDbConnection();
$stmt = $pdo->prepare("SELECT content_type_id, author_id, title, slug, excerpt, body, featured_image_id, status, meta_title, meta_description FROM content WHERE id = ?");
$stmt->execute([$id]);
$row = $stmt->fetch();
if (!$row) {
    header('Location: content.php');
    exit;
}
$userId = $_SESSION['user_id'];
$newTitle = $row['title'] . ' (Copy)';
$newSlug = slugify($newTitle) . '-' . time();
$stmt = $pdo->prepare("INSERT INTO content (content_type_id, author_id, title, slug, excerpt, body, featured_image_id, status, published_at, meta_title, meta_description) VALUES (?, ?, ?, ?, ?, ?, ?, 'draft', NULL, ?, ?)");
$stmt->execute([
    $row['content_type_id'],
    $userId,
    $newTitle,
    $newSlug,
    $row['excerpt'],
    $row['body'],
    $row['featured_image_id'],
    $row['meta_title'],
    $row['meta_description']
]);
$newId = (int)$pdo->lastInsertId();
$contentCategories = getContentCategoryIds($id);
if ($newId && !empty($contentCategories)) setContentCategories($newId, $contentCategories);
logActivity('duplicate', 'content', $newId, 'Copied from #' . $id);
header('Location: content.php?toast=duplicated');
exit;
