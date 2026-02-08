<?php
/**
 * Content Management System - Helper Functions
 * Author: Molla Samser (Founder - RSK World)
 * Website: https://rskworld.in
 * Contact: help@rskworld.in | support@rskworld.in
 * Phone: +91 93305 39277
 * Address: Nutanhat, Mongolkote, Purba Burdwan, West Bengal, India - 713147
 * Year: 2026
 * © 2026 RSK World. All rights reserved.
 */

require_once __DIR__ . '/../config/database.php';

function slugify($text) {
    $text = preg_replace('~[^\pL\d]+~u', '-', $text);
    $text = iconv('utf-8', 'us-ascii//TRANSLIT', $text);
    $text = preg_replace('~[^-\w]+~', '', $text);
    $text = trim($text, '-');
    $text = strtolower($text);
    return $text ?: 'item';
}

function getContentTypes() {
    $pdo = getDbConnection();
    $stmt = $pdo->query("SELECT * FROM content_types ORDER BY name");
    return $stmt->fetchAll();
}

function getContentBySlug($slug, $typeSlug = 'post', $publishedOnly = true) {
    $pdo = getDbConnection();
    $sql = "SELECT c.*, u.full_name AS author_name, ct.slug AS type_slug
            FROM content c
            JOIN users u ON c.author_id = u.id
            JOIN content_types ct ON c.content_type_id = ct.id
            WHERE c.slug = ? AND ct.slug = ?";
    if ($publishedOnly) {
        $sql .= " AND c.status = 'published' AND c.published_at <= NOW()";
    }
    $stmt = $pdo->prepare($sql);
    $stmt->execute([$slug, $typeSlug]);
    return $stmt->fetch();
}

function getContentById($id) {
    $pdo = getDbConnection();
    $stmt = $pdo->prepare("SELECT c.*, u.full_name AS author_name, u.email AS author_email, ct.name AS type_name, ct.slug AS type_slug
                           FROM content c
                           JOIN users u ON c.author_id = u.id
                           JOIN content_types ct ON c.content_type_id = ct.id
                           WHERE c.id = ?");
    $stmt->execute([$id]);
    return $stmt->fetch();
}

function getPublishedContent($typeSlug = 'post', $limit = 10, $offset = 0) {
    $pdo = getDbConnection();
    $limit = (int) $limit;
    $offset = (int) $offset;
    $stmt = $pdo->prepare("SELECT c.id, c.title, c.slug, c.excerpt, c.body, c.published_at, c.featured_image_id, u.full_name AS author_name
                          FROM content c
                          JOIN users u ON c.author_id = u.id
                          JOIN content_types ct ON c.content_type_id = ct.id
                          WHERE ct.slug = ? AND c.status = 'published' AND c.published_at <= NOW()
                          ORDER BY c.published_at DESC
                          LIMIT {$limit} OFFSET {$offset}");
    $stmt->execute([$typeSlug]);
    return $stmt->fetchAll();
}

function getMediaById($id) {
    $pdo = getDbConnection();
    $stmt = $pdo->prepare("SELECT * FROM media WHERE id = ?");
    $stmt->execute([$id]);
    return $stmt->fetch();
}

function getMediaUrl($media) {
    if (!$media || empty($media['filename'])) return '';
    $base = rtrim(dirname($_SERVER['SCRIPT_NAME']), '/');
    return $base . '/uploads/media/' . ($media['folder'] ? $media['folder'] . '/' : '') . $media['filename'];
}

function incrementViewCount($contentId) {
    $pdo = getDbConnection();
    $pdo->prepare("UPDATE content SET view_count = view_count + 1 WHERE id = ?")->execute([$contentId]);
}

function getWorkflowLog($contentId) {
    $pdo = getDbConnection();
    $stmt = $pdo->prepare("SELECT w.*, u.full_name AS user_name FROM workflow_log w JOIN users u ON w.user_id = u.id WHERE w.content_id = ? ORDER BY w.created_at DESC");
    $stmt->execute([$contentId]);
    return $stmt->fetchAll();
}

function addWorkflowStep($contentId, $userId, $step, $comment = null) {
    $pdo = getDbConnection();
    $stmt = $pdo->prepare("INSERT INTO workflow_log (content_id, user_id, step, comment) VALUES (?, ?, ?, ?)");
    $stmt->execute([$contentId, $userId, $step, $comment]);
}

function escape($s) {
    return htmlspecialchars($s ?? '', ENT_QUOTES, 'UTF-8');
}

/** Log activity (optional: call only if activity_log table exists) */
function logActivity($action, $entityType = null, $entityId = null, $details = null) {
    try {
        $pdo = getDbConnection();
        $stmt = $pdo->prepare("INSERT INTO activity_log (user_id, action, entity_type, entity_id, details, ip_address) VALUES (?, ?, ?, ?, ?, ?)");
        $userId = $_SESSION['user_id'] ?? null;
        $ip = $_SERVER['REMOTE_ADDR'] ?? null;
        $stmt->execute([$userId, $action, $entityType, $entityId, $details, $ip]);
    } catch (Exception $e) { /* table may not exist */ }
}

function getRecentActivity($limit = 15) {
    try {
        $pdo = getDbConnection();
        $limit = (int) $limit;
        $stmt = $pdo->prepare("SELECT a.*, u.full_name AS user_name FROM activity_log a LEFT JOIN users u ON a.user_id = u.id ORDER BY a.created_at DESC LIMIT {$limit}");
        $stmt->execute();
        return $stmt->fetchAll();
    } catch (Exception $e) { return []; }
}

function getCategories() {
    try {
        $pdo = getDbConnection();
        return $pdo->query("SELECT * FROM categories ORDER BY name")->fetchAll();
    } catch (Exception $e) { return []; }
}

function getContentCategoryIds($contentId) {
    try {
        $pdo = getDbConnection();
        $stmt = $pdo->prepare("SELECT category_id FROM content_categories WHERE content_id = ?");
        $stmt->execute([$contentId]);
        return array_column($stmt->fetchAll(), 'category_id');
    } catch (Exception $e) { return []; }
}

function setContentCategories($contentId, $categoryIds) {
    try {
        $pdo = getDbConnection();
        $pdo->prepare("DELETE FROM content_categories WHERE content_id = ?")->execute([$contentId]);
        $stmt = $pdo->prepare("INSERT INTO content_categories (content_id, category_id) VALUES (?, ?)");
        foreach (array_map('intval', (array)$categoryIds) as $cid) {
            if ($cid > 0) $stmt->execute([$contentId, $cid]);
        }
    } catch (Exception $e) { /* ignore */ }
}

/* ----- Tags ----- */
function getTags() {
    try {
        $pdo = getDbConnection();
        return $pdo->query("SELECT * FROM tags ORDER BY name")->fetchAll();
    } catch (Exception $e) { return []; }
}

function getContentTagIds($contentId) {
    try {
        $pdo = getDbConnection();
        $stmt = $pdo->prepare("SELECT tag_id FROM content_tags WHERE content_id = ?");
        $stmt->execute([$contentId]);
        return array_column($stmt->fetchAll(), 'tag_id');
    } catch (Exception $e) { return []; }
}

function setContentTags($contentId, $tagIds) {
    try {
        $pdo = getDbConnection();
        $pdo->prepare("DELETE FROM content_tags WHERE content_id = ?")->execute([$contentId]);
        $stmt = $pdo->prepare("INSERT INTO content_tags (content_id, tag_id) VALUES (?, ?)");
        foreach (array_map('intval', (array)$tagIds) as $tid) {
            if ($tid > 0) $stmt->execute([$contentId, $tid]);
        }
    } catch (Exception $e) { /* ignore */ }
}

function getTagsForContent($contentId) {
    try {
        $pdo = getDbConnection();
        $stmt = $pdo->prepare("SELECT t.* FROM tags t JOIN content_tags ct ON t.id = ct.tag_id WHERE ct.content_id = ? ORDER BY t.name");
        $stmt->execute([$contentId]);
        return $stmt->fetchAll();
    } catch (Exception $e) { return []; }
}

function getPublishedContentByTag($tagSlug, $typeSlug = 'post', $limit = 20, $offset = 0) {
    try {
        $pdo = getDbConnection();
        $limit = (int) $limit;
        $offset = (int) $offset;
        $hasSticky = @(bool) $pdo->query("SHOW COLUMNS FROM content LIKE 'is_sticky'")->fetch();
        $orderBy = $hasSticky ? 'c.is_sticky DESC, c.published_at DESC' : 'c.published_at DESC';
        $selectSticky = $hasSticky ? 'c.is_sticky, ' : '';
        $stmt = $pdo->prepare("SELECT c.id, c.title, c.slug, c.excerpt, c.body, c.published_at, c.featured_image_id, {$selectSticky}u.full_name AS author_name
            FROM content c
            JOIN users u ON c.author_id = u.id
            JOIN content_types ct ON c.content_type_id = ct.id
            JOIN content_tags ctg ON c.id = ctg.content_id
            JOIN tags t ON t.id = ctg.tag_id
            WHERE t.slug = ? AND ct.slug = ? AND c.status = 'published' AND (c.published_at IS NULL OR c.published_at <= NOW())
            ORDER BY {$orderBy} LIMIT {$limit} OFFSET {$offset}");
        $stmt->execute([$tagSlug, $typeSlug]);
        $rows = $stmt->fetchAll();
        if (!$hasSticky && !empty($rows)) { foreach ($rows as &$r) { $r['is_sticky'] = 0; } }
        return $rows;
    } catch (Exception $e) { return []; }
}

function getTagCloud($typeSlug = 'post', $limit = 20) {
    try {
        $pdo = getDbConnection();
        $limit = (int) $limit;
        $stmt = $pdo->prepare("SELECT t.id, t.name, t.slug, COUNT(ct.content_id) AS cnt FROM tags t
            JOIN content_tags ct ON t.id = ct.tag_id
            JOIN content c ON c.id = ct.content_id
            JOIN content_types ct2 ON c.content_type_id = ct2.id
            WHERE ct2.slug = ? AND c.status = 'published' AND (c.published_at IS NULL OR c.published_at <= NOW())
            GROUP BY t.id, t.name, t.slug ORDER BY cnt DESC LIMIT {$limit}");
        $stmt->execute([$typeSlug]);
        return $stmt->fetchAll();
    } catch (Exception $e) { return []; }
}

/* ----- Comments ----- */
function getCommentsForContent($contentId, $approvedOnly = true) {
    try {
        $pdo = getDbConnection();
        $sql = "SELECT co.*, u.full_name AS user_name FROM comments co LEFT JOIN users u ON co.user_id = u.id WHERE co.content_id = ? AND co.parent_id IS NULL";
        if ($approvedOnly) $sql .= " AND co.status = 'approved'";
        $sql .= " ORDER BY co.created_at ASC";
        $stmt = $pdo->prepare($sql);
        $stmt->execute([$contentId]);
        return $stmt->fetchAll();
    } catch (Exception $e) { return []; }
}

function addComment($contentId, $authorName, $authorEmail, $body, $parentId = null, $userId = null) {
    try {
        $pdo = getDbConnection();
        $ip = $_SERVER['REMOTE_ADDR'] ?? null;
        $stmt = $pdo->prepare("INSERT INTO comments (content_id, parent_id, user_id, author_name, author_email, body, status, ip_address) VALUES (?, ?, ?, ?, ?, ?, 'pending', ?)");
        $stmt->execute([$contentId, $parentId, $userId, $authorName, $authorEmail, $body, $ip]);
        return (int) $pdo->lastInsertId();
    } catch (Exception $e) { return 0; }
}

/* ----- Revisions ----- */
function getRevisions($contentId) {
    try {
        $pdo = getDbConnection();
        $stmt = $pdo->prepare("SELECT r.*, u.full_name AS user_name FROM content_revisions r LEFT JOIN users u ON r.revised_by = u.id WHERE r.content_id = ? ORDER BY r.revised_at DESC");
        $stmt->execute([$contentId]);
        return $stmt->fetchAll();
    } catch (Exception $e) { return []; }
}

function saveRevision($contentId) {
    try {
        $pdo = getDbConnection();
        $stmt = $pdo->prepare("SELECT title, slug, excerpt, body, meta_title, meta_description FROM content WHERE id = ?");
        $stmt->execute([$contentId]);
        $row = $stmt->fetch();
        if (!$row) return false;
        $userId = $_SESSION['user_id'] ?? null;
        $ins = $pdo->prepare("INSERT INTO content_revisions (content_id, title, slug, excerpt, body, meta_title, meta_description, revised_by) VALUES (?, ?, ?, ?, ?, ?, ?, ?)");
        $ins->execute([$contentId, $row['title'], $row['slug'], $row['excerpt'], $row['body'], $row['meta_title'], $row['meta_description'], $userId]);
        return true;
    } catch (Exception $e) { return false; }
}

function restoreRevision($revisionId) {
    try {
        $pdo = getDbConnection();
        $stmt = $pdo->prepare("SELECT content_id, title, slug, excerpt, body, meta_title, meta_description FROM content_revisions WHERE id = ?");
        $stmt->execute([$revisionId]);
        $row = $stmt->fetch();
        if (!$row) return false;
        $up = $pdo->prepare("UPDATE content SET title=?, slug=?, excerpt=?, body=?, meta_title=?, meta_description=?, updated_at=NOW() WHERE id=?");
        $up->execute([$row['title'], $row['slug'], $row['excerpt'], $row['body'], $row['meta_title'], $row['meta_description'], $row['content_id']]);
        return true;
    } catch (Exception $e) { return false; }
}

/* ----- Related content ----- */
function getRelatedContent($contentId, $typeSlug = 'post', $limit = 4) {
    try {
        $pdo = getDbConnection();
        $limit = (int) $limit;
        $stmt = $pdo->prepare("SELECT c.id, c.title, c.slug, c.published_at FROM content c
            JOIN content_types ct ON c.content_type_id = ct.id
            WHERE ct.slug = ? AND c.id != ? AND c.status = 'published' AND (c.published_at IS NULL OR c.published_at <= NOW())
            ORDER BY c.published_at DESC LIMIT {$limit}");
        $stmt->execute([$typeSlug, $contentId]);
        return $stmt->fetchAll();
    } catch (Exception $e) { return []; }
}

/* ----- Reading time (approx minutes) ----- */
function readingTimeMinutes($htmlOrText) {
    $text = strip_tags($htmlOrText);
    $words = str_word_count($text);
    return max(1, (int) ceil($words / 200));
}

/* ----- Preview token ----- */
function generatePreviewToken() {
    return bin2hex(random_bytes(16));
}

function getContentByPreviewToken($token) {
    try {
        $pdo = getDbConnection();
        $stmt = $pdo->prepare("SELECT c.*, u.full_name AS author_name, ct.slug AS type_slug FROM content c JOIN users u ON c.author_id = u.id JOIN content_types ct ON c.content_type_id = ct.id WHERE c.preview_token = ?");
        $stmt->execute([$token]);
        return $stmt->fetch();
    } catch (Exception $e) { return null; }
}

function getPendingContentCount() {
    try {
        $pdo = getDbConnection();
        return (int) $pdo->query("SELECT COUNT(*) FROM content WHERE status = 'pending'")->fetchColumn();
    } catch (Exception $e) { return 0; }
}

function getPendingCommentsCount() {
    try {
        $pdo = getDbConnection();
        return (int) $pdo->query("SELECT COUNT(*) FROM comments WHERE status = 'pending'")->fetchColumn();
    } catch (Exception $e) { return 0; }
}

function getPublishedContentByCategory($catSlug, $typeSlug = 'post', $limit = 20, $offset = 0) {
    try {
        $pdo = getDbConnection();
        $limit = (int) $limit;
        $offset = (int) $offset;
        $hasSticky = @(bool) $pdo->query("SHOW COLUMNS FROM content LIKE 'is_sticky'")->fetch();
        $orderBy = $hasSticky ? 'c.is_sticky DESC, c.published_at DESC' : 'c.published_at DESC';
        $selectSticky = $hasSticky ? 'c.is_sticky, ' : '';
        $stmt = $pdo->prepare("SELECT c.id, c.title, c.slug, c.excerpt, c.body, c.published_at, c.featured_image_id, {$selectSticky}u.full_name AS author_name
            FROM content c
            JOIN users u ON c.author_id = u.id
            JOIN content_types ct ON c.content_type_id = ct.id
            JOIN content_categories cc ON c.id = cc.content_id
            JOIN categories cat ON cat.id = cc.category_id
            WHERE cat.slug = ? AND ct.slug = ? AND c.status = 'published' AND (c.published_at IS NULL OR c.published_at <= NOW())
            ORDER BY {$orderBy} LIMIT {$limit} OFFSET {$offset}");
        $stmt->execute([$catSlug, $typeSlug]);
        $rows = $stmt->fetchAll();
        if (!$hasSticky && !empty($rows)) { foreach ($rows as &$r) { $r['is_sticky'] = 0; } }
        return $rows;
    } catch (Exception $e) { return []; }
}

function getPublishedCountByCategory($catSlug, $typeSlug = 'post') {
    try {
        $pdo = getDbConnection();
        $stmt = $pdo->prepare("SELECT COUNT(*) FROM content c JOIN content_types ct ON c.content_type_id = ct.id JOIN content_categories cc ON c.id = cc.content_id JOIN categories cat ON cat.id = cc.category_id WHERE cat.slug = ? AND ct.slug = ? AND c.status = 'published' AND (c.published_at IS NULL OR c.published_at <= NOW())");
        $stmt->execute([$catSlug, $typeSlug]);
        return (int) $stmt->fetchColumn();
    } catch (Exception $e) { return 0; }
}

function getPublishedCountByTag($tagSlug, $typeSlug = 'post') {
    try {
        $pdo = getDbConnection();
        $stmt = $pdo->prepare("SELECT COUNT(*) FROM content c JOIN content_types ct ON c.content_type_id = ct.id JOIN content_tags ctg ON c.id = ctg.content_id JOIN tags t ON t.id = ctg.tag_id WHERE t.slug = ? AND ct.slug = ? AND c.status = 'published' AND (c.published_at IS NULL OR c.published_at <= NOW())");
        $stmt->execute([$tagSlug, $typeSlug]);
        return (int) $stmt->fetchColumn();
    } catch (Exception $e) { return 0; }
}

/* ----- Options (WordPress-like) ----- */
function get_option($key, $default = '') {
    try {
        $pdo = getDbConnection();
        $stmt = $pdo->prepare("SELECT option_value FROM options WHERE option_name = ?");
        $stmt->execute([$key]);
        $row = $stmt->fetch();
        return $row ? $row['option_value'] : $default;
    } catch (Exception $e) { return $default; }
}

function update_option($key, $value) {
    try {
        $pdo = getDbConnection();
        $stmt = $pdo->prepare("INSERT INTO options (option_name, option_value, updated_at) VALUES (?, ?, NOW()) ON DUPLICATE KEY UPDATE option_value = VALUES(option_value), updated_at = NOW()");
        $stmt->execute([$key, is_array($value) || is_object($value) ? json_encode($value) : (string)$value]);
        return true;
    } catch (Exception $e) { return false; }
}

/* ----- Sticky posts ----- */
function getPublishedContentWithSticky($typeSlug = 'post', $limit = 10, $offset = 0) {
    try {
        $pdo = getDbConnection();
        $limit = (int) $limit;
        $offset = (int) $offset;
        $hasSticky = false;
        try {
            $hasSticky = (bool) $pdo->query("SHOW COLUMNS FROM content LIKE 'is_sticky'")->fetch();
        } catch (Exception $e) {}
        $orderBy = $hasSticky ? 'c.is_sticky DESC, c.published_at DESC' : 'c.published_at DESC';
        $selectSticky = $hasSticky ? 'c.is_sticky, ' : '';
        $stmt = $pdo->prepare("SELECT c.id, c.title, c.slug, c.excerpt, c.body, c.published_at, c.featured_image_id, {$selectSticky}u.full_name AS author_name
            FROM content c
            JOIN users u ON c.author_id = u.id
            JOIN content_types ct ON c.content_type_id = ct.id
            WHERE ct.slug = ? AND c.status = 'published' AND (c.published_at IS NULL OR c.published_at <= NOW())
            ORDER BY {$orderBy}
            LIMIT {$limit} OFFSET {$offset}");
        $stmt->execute([$typeSlug]);
        $rows = $stmt->fetchAll();
        if (!$hasSticky && !empty($rows)) {
            foreach ($rows as &$r) { $r['is_sticky'] = 0; }
        }
        return $rows;
    } catch (Exception $e) { return []; }
}

/* ----- Menus ----- */
function getMenus() {
    try {
        $pdo = getDbConnection();
        return $pdo->query("SELECT * FROM menus ORDER BY name")->fetchAll();
    } catch (Exception $e) { return []; }
}

function getMenuItems($menuId, $parentId = 0) {
    try {
        $pdo = getDbConnection();
        $stmt = $pdo->prepare("SELECT * FROM menu_items WHERE menu_id = ? AND parent_id = ? ORDER BY position ASC, id ASC");
        $stmt->execute([$menuId, $parentId]);
        return $stmt->fetchAll();
    } catch (Exception $e) { return []; }
}

function getMenuBySlug($slug) {
    try {
        $pdo = getDbConnection();
        $stmt = $pdo->prepare("SELECT * FROM menus WHERE slug = ?");
        $stmt->execute([$slug]);
        return $stmt->fetch();
    } catch (Exception $e) { return null; }
}

/* ----- Breadcrumbs ----- */
function getBreadcrumbs($items = []) {
    $base = [['label' => 'Home', 'url' => 'index.php']];
    return array_merge($base, $items);
}
