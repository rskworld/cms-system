<?php
/**
 * Content Management System - Admin Media Library (Copy URL, Lightbox)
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

if (!canManageMedia()) {
    header('Location: index.php');
    exit;
}

$pdo = getDbConnection();

if ($_SERVER['REQUEST_METHOD'] === 'POST' && !empty($_FILES['file']['name'])) {
    $file = $_FILES['file'];
    if ($file['error'] === UPLOAD_ERR_OK && in_array($file['type'], ALLOWED_IMAGE_TYPES) && $file['size'] <= MAX_UPLOAD_SIZE) {
        $ext = pathinfo($file['name'], PATHINFO_EXTENSION) ?: 'jpg';
        $filename = date('Ymd_His') . '_' . uniqid() . '.' . $ext;
        $dir = MEDIA_PATH;
        if (!is_dir($dir)) mkdir($dir, 0755, true);
        if (move_uploaded_file($file['tmp_name'], $dir . $filename)) {
            $stmt = $pdo->prepare("INSERT INTO media (user_id, filename, original_name, mime_type, size, folder) VALUES (?,?,?,?,?, '')");
            $stmt->execute([$_SESSION['user_id'], $filename, $file['name'], $file['type'], $file['size']]);
            logActivity('create', 'media', (int)$pdo->lastInsertId(), $file['name']);
        }
    }
    header('Location: media.php?toast=uploaded');
    exit;
}

$items = $pdo->query("SELECT m.*, u.full_name AS user_name FROM media m JOIN users u ON m.user_id = u.id ORDER BY m.created_at DESC")->fetchAll();
$baseUrl = rtrim(dirname(dirname($_SERVER['SCRIPT_NAME'])), '/') . '/uploads/media/';
?>
<h1 class="mb-4"><i class="fas fa-images me-2"></i>Media Library</h1>
<div class="card mb-4">
    <div class="card-body">
        <form method="post" enctype="multipart/form-data" class="row g-2 align-items-end">
            <div class="col-auto flex-grow-1"><label class="form-label mb-0">Upload image (JPG, PNG, GIF, WebP, max 5MB)</label><input type="file" name="file" accept="image/*" class="form-control" required></div>
            <div class="col-auto"><button type="submit" class="btn btn-primary"><i class="fas fa-upload me-1"></i> Upload</button></div>
        </form>
    </div>
</div>
<div class="row g-3" id="media-grid">
<?php foreach ($items as $m):
    $url = $baseUrl . $m['filename'];
?>
    <div class="col-6 col-md-4 col-lg-2">
        <div class="card h-100 shadow-sm">
            <a href="<?php echo escape($url); ?>" data-bs-toggle="modal" data-bs-target="#mediaLightbox" data-img="<?php echo escape($url); ?>" data-title="<?php echo escape($m['original_name']); ?>">
                <img src="<?php echo escape($url); ?>" class="card-img-top media-thumb" alt="<?php echo escape($m['alt_text'] ?? $m['original_name']); ?>">
            </a>
            <div class="card-body p-2 small">
                <div class="text-truncate" title="<?php echo escape($m['original_name']); ?>"><?php echo escape($m['original_name']); ?></div>
                <div class="text-muted"><?php echo number_format($m['size']/1024); ?> KB · ID: <?php echo (int)$m['id']; ?></div>
                <button type="button" class="btn btn-sm btn-outline-secondary mt-1 w-100 copy-url-btn" data-url="<?php echo escape($url); ?>"><i class="fas fa-link me-1"></i> Copy URL</button>
            </div>
        </div>
    </div>
<?php endforeach; ?>
</div>
<?php if (empty($items)): ?><p class="text-muted">No media yet. Upload an image above.</p><?php endif; ?>

<div class="modal fade" id="mediaLightbox" tabindex="-1">
    <div class="modal-dialog modal-dialog-centered modal-lg">
        <div class="modal-content">
            <div class="modal-header py-2"><h6 class="modal-title" id="mediaLightboxTitle">—</h6><button type="button" class="btn-close" data-bs-dismiss="modal"></button></div>
            <div class="modal-body p-0 text-center"><img id="mediaLightboxImg" src="" alt="" class="img-fluid"></div>
        </div>
    </div>
</div>
<script>
document.addEventListener('DOMContentLoaded', function() {
    var lb = document.getElementById('mediaLightbox');
    if (lb) {
        lb.addEventListener('show.bs.modal', function(e) {
            var btn = e.relatedTarget;
            if (btn) {
                document.getElementById('mediaLightboxImg').src = btn.dataset.img || '';
                document.getElementById('mediaLightboxTitle').textContent = btn.dataset.title || '';
            }
        });
    }
    document.querySelectorAll('.copy-url-btn').forEach(function(btn) {
        btn.addEventListener('click', function() {
            var url = this.getAttribute('data-url');
            if (navigator.clipboard && navigator.clipboard.writeText) {
                navigator.clipboard.writeText(url).then(function() {
                    if (typeof toastr !== 'undefined') toastr.success('URL copied to clipboard');
                });
            }
        });
    });
});
</script>
<?php require_once __DIR__ . '/includes/admin_footer.php'; ?>
