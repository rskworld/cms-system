<?php
/**
 * Content Management System - Admin Add/Edit Content (WYSIWYG, Schedule, Categories)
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
require_once __DIR__ . '/../includes/functions.php';
require_once __DIR__ . '/includes/admin_header.php';

if (!canEditContent()) {
    header('Location: index.php');
    exit;
}

$id = isset($_GET['id']) ? (int)$_GET['id'] : 0;
$pdo = getDbConnection();
$content = null;
if ($id > 0) {
    $stmt = $pdo->prepare("SELECT * FROM content WHERE id = ?");
    $stmt->execute([$id]);
    $content = $stmt->fetch();
    if (!$content) {
        header('Location: content.php');
        exit;
    }
}

$types = getContentTypes();
$categories = getCategories();
$errors = [];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $title = trim($_POST['title'] ?? '');
    $contentTypeId = (int)($_POST['content_type_id'] ?? 0);
    $excerpt = trim($_POST['excerpt'] ?? '');
    $body = trim($_POST['body'] ?? '');
    $status = $_POST['status'] ?? CONTENT_STATUS_DRAFT;
    $metaTitle = trim($_POST['meta_title'] ?? '');
    $metaDesc = trim($_POST['meta_description'] ?? '');
    $slug = trim($_POST['slug'] ?? '') ?: slugify($title);
    $publishedAtInput = trim($_POST['published_at'] ?? '');
    $categoryIds = $_POST['category_ids'] ?? [];
    $tagIds = $_POST['tag_ids'] ?? [];
    $isSticky = !empty($_POST['is_sticky']) && (int)$_POST['content_type_id'] === 2; // post type id usually 2

    if ($title === '') $errors[] = 'Title is required.';
    if ($contentTypeId < 1) $errors[] = 'Select a content type.';
    if (!in_array($status, [CONTENT_STATUS_DRAFT, CONTENT_STATUS_PENDING, CONTENT_STATUS_PUBLISHED, CONTENT_STATUS_ARCHIVED], true)) $status = CONTENT_STATUS_DRAFT;

    $publishedAt = null;
    if ($publishedAtInput !== '') {
        $publishedAt = date('Y-m-d H:i:s', strtotime($publishedAtInput));
        if ($status === 'published' && strtotime($publishedAt) > time()) $status = CONTENT_STATUS_PENDING;
    } elseif ($status === 'published') {
        $publishedAt = date('Y-m-d H:i:s');
    }

    if (empty($errors)) {
        $userId = $_SESSION['user_id'];
        $isAdmin = ($_SESSION['role_slug'] ?? '') === 'admin';

        $previewToken = ($status === 'draft') ? (isset($content['preview_token']) && $content['preview_token'] ? $content['preview_token'] : generatePreviewToken()) : null;
        $hasPreviewCol = false;
        $hasStickyCol = false;
        try {
            $hasPreviewCol = (bool) $pdo->query("SHOW COLUMNS FROM content LIKE 'preview_token'")->fetch();
            $hasStickyCol = (bool) $pdo->query("SHOW COLUMNS FROM content LIKE 'is_sticky'")->fetch();
        } catch (Exception $e) {}
        $stickyVal = ($hasStickyCol && $isSticky) ? 1 : 0;
        if ($id > 0) {
            saveRevision($id);
            if ($hasPreviewCol && $hasStickyCol) {
                $stmt = $pdo->prepare("UPDATE content SET content_type_id=?, title=?, slug=?, excerpt=?, body=?, status=?, published_at=?, meta_title=?, meta_description=?, updated_at=NOW(), preview_token=?, is_sticky=? WHERE id=? AND (author_id=? OR ?)");
                $stmt->execute([$contentTypeId, $title, $slug, $excerpt, $body, $status, $publishedAt, $metaTitle, $metaDesc, $previewToken, $stickyVal, $id, $userId, $isAdmin ? 1 : 0]);
            } elseif ($hasPreviewCol) {
                $stmt = $pdo->prepare("UPDATE content SET content_type_id=?, title=?, slug=?, excerpt=?, body=?, status=?, published_at=?, meta_title=?, meta_description=?, updated_at=NOW(), preview_token=? WHERE id=? AND (author_id=? OR ?)");
                $stmt->execute([$contentTypeId, $title, $slug, $excerpt, $body, $status, $publishedAt, $metaTitle, $metaDesc, $previewToken, $id, $userId, $isAdmin ? 1 : 0]);
            } elseif ($hasStickyCol) {
                $stmt = $pdo->prepare("UPDATE content SET content_type_id=?, title=?, slug=?, excerpt=?, body=?, status=?, published_at=?, meta_title=?, meta_description=?, updated_at=NOW(), is_sticky=? WHERE id=? AND (author_id=? OR ?)");
                $stmt->execute([$contentTypeId, $title, $slug, $excerpt, $body, $status, $publishedAt, $metaTitle, $metaDesc, $stickyVal, $id, $userId, $isAdmin ? 1 : 0]);
            } else {
                $stmt = $pdo->prepare("UPDATE content SET content_type_id=?, title=?, slug=?, excerpt=?, body=?, status=?, published_at=?, meta_title=?, meta_description=?, updated_at=NOW() WHERE id=? AND (author_id=? OR ?)");
                $stmt->execute([$contentTypeId, $title, $slug, $excerpt, $body, $status, $publishedAt, $metaTitle, $metaDesc, $id, $userId, $isAdmin ? 1 : 0]);
            }
            if ($status === 'pending') addWorkflowStep($id, $userId, WORKFLOW_STEP_SUBMIT, 'Submitted for review');
            setContentCategories($id, $categoryIds);
            setContentTags($id, $tagIds);
            logActivity('update', 'content', $id);
        } else {
            if ($hasPreviewCol && $hasStickyCol) {
                $stmt = $pdo->prepare("INSERT INTO content (content_type_id, author_id, title, slug, excerpt, body, status, published_at, meta_title, meta_description, preview_token, is_sticky) VALUES (?,?,?,?,?,?,?,?,?,?,?,?)");
                $stmt->execute([$contentTypeId, $userId, $title, $slug, $excerpt, $body, $status, $publishedAt, $metaTitle, $metaDesc, $previewToken, $stickyVal]);
            } elseif ($hasPreviewCol) {
                $stmt = $pdo->prepare("INSERT INTO content (content_type_id, author_id, title, slug, excerpt, body, status, published_at, meta_title, meta_description, preview_token) VALUES (?,?,?,?,?,?,?,?,?,?,?)");
                $stmt->execute([$contentTypeId, $userId, $title, $slug, $excerpt, $body, $status, $publishedAt, $metaTitle, $metaDesc, $previewToken]);
            } elseif ($hasStickyCol) {
                $stmt = $pdo->prepare("INSERT INTO content (content_type_id, author_id, title, slug, excerpt, body, status, published_at, meta_title, meta_description, is_sticky) VALUES (?,?,?,?,?,?,?,?,?,?,?)");
                $stmt->execute([$contentTypeId, $userId, $title, $slug, $excerpt, $body, $status, $publishedAt, $metaTitle, $metaDesc, $stickyVal]);
            } else {
                $stmt = $pdo->prepare("INSERT INTO content (content_type_id, author_id, title, slug, excerpt, body, status, published_at, meta_title, meta_description) VALUES (?,?,?,?,?,?,?,?,?,?)");
                $stmt->execute([$contentTypeId, $userId, $title, $slug, $excerpt, $body, $status, $publishedAt, $metaTitle, $metaDesc]);
            }
            $newId = (int)$pdo->lastInsertId();
            if ($newId) {
                if ($status === 'pending') addWorkflowStep($newId, $userId, WORKFLOW_STEP_SUBMIT, 'Submitted for review');
                setContentCategories($newId, $categoryIds);
                setContentTags($newId, $tagIds);
                logActivity('create', 'content', $newId);
            }
        }
        header('Location: content.php?toast=saved');
        exit;
    }
} else {
    if ($content) {
        $title = $content['title'];
        $contentTypeId = (int)$content['content_type_id'];
        $excerpt = $content['excerpt'];
        $body = $content['body'];
        $status = $content['status'];
        $metaTitle = $content['meta_title'];
        $metaDesc = $content['meta_description'];
        $slug = $content['slug'];
        $publishedAt = $content['published_at'];
        $categoryIds = getContentCategoryIds($id);
        $tagIds = getContentTagIds($id);
        $previewToken = $content['preview_token'] ?? '';
        $isSticky = !empty($content['is_sticky']);
    } else {
        $title = $excerpt = $body = $metaTitle = $metaDesc = $slug = $publishedAt = '';
        $contentTypeId = 1;
        $status = CONTENT_STATUS_DRAFT;
        $categoryIds = [];
        $tagIds = [];
        $previewToken = '';
        $isSticky = false;
    }
}
$tags = getTags();
$postTypeId = 2;
foreach ($types as $t) { if (($t['slug'] ?? '') === 'post') { $postTypeId = (int)$t['id']; break; } }
?>
<h1 class="mb-4"><?php echo $id ? 'Edit' : 'Add'; ?> Content</h1>
<?php foreach ($errors as $e): ?><div class="alert alert-danger"><?php echo escape($e); ?></div><?php endforeach; ?>
<form method="post" action="">
    <div class="row">
        <div class="col-lg-8">
            <div class="card mb-4">
                <div class="card-body">
                    <div class="mb-3">
                        <label class="form-label">Content Type</label>
                        <select name="content_type_id" class="form-select" required>
                            <?php foreach ($types as $t): ?>
                                <option value="<?php echo (int)$t['id']; ?>" <?php echo $contentTypeId == $t['id'] ? 'selected' : ''; ?>><?php echo escape($t['name']); ?></option>
                            <?php endforeach; ?>
                        </select>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Title *</label>
                        <input type="text" name="title" class="form-control form-control-lg" value="<?php echo escape($title); ?>" required>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Slug</label>
                        <input type="text" name="slug" class="form-control" value="<?php echo escape($slug); ?>" placeholder="Auto from title if empty">
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Excerpt</label>
                        <textarea name="excerpt" class="form-control" rows="2"><?php echo escape($excerpt); ?></textarea>
                    </div>
                    <div class="mb-3 summernote-wrapper">
                        <label class="form-label">Body</label>
                        <textarea name="body" id="body-editor" class="form-control"><?php echo escape($body); ?></textarea>
                    </div>
                </div>
            </div>
        </div>
        <div class="col-lg-4">
            <div class="card mb-4">
                <div class="card-header">Publish</div>
                <div class="card-body">
                    <div class="mb-3">
                        <label class="form-label">Status</label>
                        <select name="status" class="form-select">
                            <option value="draft" <?php echo $status === 'draft' ? 'selected' : ''; ?>>Draft</option>
                            <option value="pending" <?php echo $status === 'pending' ? 'selected' : ''; ?>>Pending</option>
                            <?php if (canPublishContent()): ?><option value="published" <?php echo $status === 'published' ? 'selected' : ''; ?>>Published</option><?php endif; ?>
                            <option value="archived" <?php echo $status === 'archived' ? 'selected' : ''; ?>>Archived</option>
                        </select>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Publish date / Schedule</label>
                        <input type="text" name="published_at" id="published_at" class="form-control" value="<?php echo $publishedAt ? date('Y-m-d H:i', strtotime($publishedAt)) : ''; ?>" placeholder="Leave empty for draft" readonly>
                    </div>
                    <?php if ($contentTypeId == $postTypeId): ?>
                    <div class="form-check mt-2">
                        <input type="checkbox" name="is_sticky" value="1" id="is_sticky" class="form-check-input" <?php echo $isSticky ? 'checked' : ''; ?>>
                        <label class="form-check-label" for="is_sticky">Stick this post to the top of the blog</label>
                    </div>
                    <?php endif; ?>
                </div>
            </div>
            <?php if (!empty($categories)): ?>
            <div class="card mb-4">
                <div class="card-header">Categories</div>
                <div class="card-body">
                    <?php foreach ($categories as $cat): ?>
                        <div class="form-check">
                            <input type="checkbox" name="category_ids[]" value="<?php echo (int)$cat['id']; ?>" id="cat<?php echo (int)$cat['id']; ?>" class="form-check-input" <?php echo in_array((int)$cat['id'], $categoryIds) ? 'checked' : ''; ?>>
                            <label class="form-check-label" for="cat<?php echo (int)$cat['id']; ?>"><?php echo escape($cat['name']); ?></label>
                        </div>
                    <?php endforeach; ?>
                </div>
            </div>
            <?php endif; ?>
            <?php if (!empty($tags)): ?>
            <div class="card mb-4">
                <div class="card-header">Tags</div>
                <div class="card-body">
                    <?php foreach ($tags as $tag): ?>
                        <div class="form-check">
                            <input type="checkbox" name="tag_ids[]" value="<?php echo (int)$tag['id']; ?>" id="tag<?php echo (int)$tag['id']; ?>" class="form-check-input" <?php echo in_array((int)$tag['id'], $tagIds) ? 'checked' : ''; ?>>
                            <label class="form-check-label" for="tag<?php echo (int)$tag['id']; ?>"><?php echo escape($tag['name']); ?></label>
                        </div>
                    <?php endforeach; ?>
                    <small class="text-muted"><a href="tags.php">Manage tags</a></small>
                </div>
            </div>
            <?php endif; ?>
            <?php if ($id && !empty($previewToken)): ?>
            <div class="card mb-4 border-info">
                <div class="card-header bg-info text-white">Preview draft</div>
                <div class="card-body small">
                    <a href="../preview.php?token=<?php echo escape($previewToken); ?>" target="_blank" rel="noopener">Open preview <i class="fas fa-external-link-alt"></i></a>
                </div>
            </div>
            <?php endif; ?>
            <div class="card mb-4">
                <div class="card-header">SEO</div>
                <div class="card-body">
                    <div class="mb-3">
                        <label class="form-label">Meta Title</label>
                        <input type="text" name="meta_title" class="form-control" value="<?php echo escape($metaTitle); ?>">
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Meta Description</label>
                        <textarea name="meta_description" class="form-control" rows="2"><?php echo escape($metaDesc); ?></textarea>
                    </div>
                </div>
            </div>
            <button type="submit" class="btn btn-primary btn-lg w-100 mb-2"><i class="fas fa-save me-1"></i> Save</button>
            <?php if ($id): ?><a href="content-revisions.php?content_id=<?php echo $id; ?>" class="btn btn-outline-secondary w-100 mb-2"><i class="fas fa-history me-1"></i> Revisions</a><?php endif; ?>
            <a href="content.php" class="btn btn-secondary w-100">Cancel</a>
        </div>
    </div>
</form>
<script>
document.addEventListener('DOMContentLoaded', function() {
    if (typeof $ !== 'undefined' && $.fn.summernote) {
        $('#body-editor').summernote({ height: 280, toolbar: [['style','bold','italic','underline'],['para','ul','ol'],['link','picture'],['view','code']] });
    }
    if (typeof flatpickr !== 'undefined') {
        flatpickr('#published_at', { enableTime: true, dateFormat: 'Y-m-d H:i', altInput: true, altFormat: 'M j, Y h:i K' });
    }
});
</script>
<?php require_once __DIR__ . '/includes/admin_footer.php'; ?>
