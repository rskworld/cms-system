<?php
/**
 * AJAX: Reorder menu items (drag and drop)
 * POST: menu_id, order[] = item_id1, item_id2, ...
 */
require_once __DIR__ . '/../config/config.php';
require_once __DIR__ . '/../config/database.php';
require_once __DIR__ . '/../includes/auth.php';

header('Content-Type: application/json');
if (($_SESSION['role_slug'] ?? '') !== 'admin' || $_SERVER['REQUEST_METHOD'] !== 'POST') {
    echo json_encode(['ok' => false, 'error' => 'Forbidden']);
    exit;
}
$menuId = (int)($_POST['menu_id'] ?? 0);
$order = $_POST['order'] ?? [];
if ($menuId < 1 || !is_array($order)) {
    echo json_encode(['ok' => false, 'error' => 'Invalid input']);
    exit;
}
$pdo = getDbConnection();
$stmt = $pdo->prepare("UPDATE menu_items SET position = ? WHERE id = ? AND menu_id = ?");
foreach ($order as $pos => $itemId) {
    $id = (int) $itemId;
    if ($id > 0) $stmt->execute([$pos, $id, $menuId]);
}
echo json_encode(['ok' => true]);
