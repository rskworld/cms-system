<?php
/**
 * Content Management System - Settings (WordPress-like: General, Reading)
 * Author: Molla Samser (Founder - RSK World)
 * Year: 2026
 */
require_once __DIR__ . '/../config/config.php';
require_once __DIR__ . '/../config/database.php';
require_once __DIR__ . '/../includes/functions.php';
require_once __DIR__ . '/includes/admin_header.php';

// Only admins
if (($_SESSION['role_slug'] ?? '') !== 'admin') {
    header('Location: index.php');
    exit;
}

$saved = false;
$error = '';
$tab = $_GET['tab'] ?? 'general';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $action = $_POST['settings_tab'] ?? 'general';
    $tab = $action;
    $canSave = true;
    try { getDbConnection()->query("SELECT 1 FROM options LIMIT 1"); } catch (Exception $e) { $canSave = false; $error = 'Options table not found. Run Setup and execute migration_wp.sql.'; }
    if ($canSave && $action === 'general') {
        $blogname = trim($_POST['blogname'] ?? '');
        $blogdescription = trim($_POST['blogdescription'] ?? '');
        $admin_email = trim($_POST['admin_email'] ?? '');
        if ($blogname !== '') {
            update_option('blogname', $blogname);
            update_option('blogdescription', $blogdescription);
            update_option('admin_email', $admin_email);
            $saved = true;
        }
    } elseif ($canSave && $action === 'reading') {
        $posts_per_page = max(1, min(100, (int)($_POST['posts_per_page'] ?? 10)));
        $show_on_front = in_array($_POST['show_on_front'] ?? '', ['posts', 'page'], true) ? $_POST['show_on_front'] : 'posts';
        $page_on_front = (int)($_POST['page_on_front'] ?? 0);
        $page_for_posts = (int)($_POST['page_for_posts'] ?? 0);
        update_option('posts_per_page', (string)$posts_per_page);
        update_option('show_on_front', $show_on_front);
        update_option('page_on_front', (string)$page_on_front);
        update_option('page_for_posts', (string)$page_for_posts);
        $saved = true;
    }
}

$blogname = get_option('blogname', SITE_NAME);
$blogdescription = get_option('blogdescription', '');
$admin_email = get_option('admin_email', ADMIN_EMAIL);
$posts_per_page = (int) get_option('posts_per_page', 10);
$show_on_front = get_option('show_on_front', 'posts');
$page_on_front = (int) get_option('page_on_front', 0);
$page_for_posts = (int) get_option('page_for_posts', 0);

$pdo = getDbConnection();
$pagesList = [];
$postsList = [];
try {
    $stmt = $pdo->query("SELECT c.id, c.title FROM content c JOIN content_types ct ON c.content_type_id = ct.id WHERE ct.slug = 'page' AND c.status = 'published' ORDER BY c.title");
    $pagesList = $stmt->fetchAll();
    $stmt = $pdo->query("SELECT c.id, c.title FROM content c JOIN content_types ct ON c.content_type_id = ct.id WHERE ct.slug = 'post' AND c.status = 'published' ORDER BY c.title LIMIT 200");
    $postsList = $stmt->fetchAll();
} catch (Exception $e) {}
$optionsOk = true;
try { $pdo->query("SELECT 1 FROM options LIMIT 1"); } catch (Exception $e) { $optionsOk = false; }
?>
<h1 class="mb-4"><i class="fas fa-cog me-2"></i>Settings</h1>
<?php if (!$optionsOk): ?><div class="alert alert-warning"><i class="fas fa-exclamation-triangle me-1"></i>Options table not found. Run <a href="../setup.php">Setup</a> and execute <strong>migration_wp.sql</strong> to save settings.</div><?php endif; ?>
<?php if ($saved): ?><div class="alert alert-success"><i class="fas fa-check-circle me-1"></i>Settings saved.</div><?php endif; ?>
<?php if ($error): ?><div class="alert alert-danger"><?php echo escape($error); ?></div><?php endif; ?>

<ul class="nav nav-tabs mb-4">
    <li class="nav-item"><a class="nav-link <?php echo $tab === 'general' ? 'active' : ''; ?>" href="?tab=general"><i class="fas fa-info-circle me-1"></i>General</a></li>
    <li class="nav-item"><a class="nav-link <?php echo $tab === 'reading' ? 'active' : ''; ?>" href="?tab=reading"><i class="fas fa-book-reader me-1"></i>Reading</a></li>
</ul>

<?php if ($tab === 'general'): ?>
<form method="post">
    <input type="hidden" name="settings_tab" value="general">
    <div class="card mb-4">
        <div class="card-header">General</div>
        <div class="card-body">
            <div class="mb-3">
                <label class="form-label">Site Title</label>
                <input type="text" name="blogname" class="form-control" value="<?php echo escape($blogname); ?>" required>
            </div>
            <div class="mb-3">
                <label class="form-label">Tagline</label>
                <input type="text" name="blogdescription" class="form-control" value="<?php echo escape($blogdescription); ?>" placeholder="Brief description of your site">
            </div>
            <div class="mb-3">
                <label class="form-label">Administration Email</label>
                <input type="email" name="admin_email" class="form-control" value="<?php echo escape($admin_email); ?>">
            </div>
            <button type="submit" class="btn btn-primary"><i class="fas fa-save me-1"></i>Save</button>
        </div>
    </div>
</form>
<?php endif; ?>

<?php if ($tab === 'reading'): ?>
<form method="post">
    <input type="hidden" name="settings_tab" value="reading">
    <div class="card mb-4">
        <div class="card-header">Reading</div>
        <div class="card-body">
            <div class="mb-4">
                <label class="form-label fw-bold">Your homepage displays</label>
                <div class="form-check">
                    <input type="radio" name="show_on_front" value="posts" id="front_posts" class="form-check-input" <?php echo $show_on_front === 'posts' ? 'checked' : ''; ?>>
                    <label class="form-check-label" for="front_posts">Your latest posts</label>
                </div>
                <div class="form-check">
                    <input type="radio" name="show_on_front" value="page" id="front_page" class="form-check-input" <?php echo $show_on_front === 'page' ? 'checked' : ''; ?>>
                    <label class="form-check-label" for="front_page">A static page</label>
                </div>
            </div>
            <div class="mb-3" id="home-page-select" style="<?php echo $show_on_front === 'page' ? '' : 'display:none;'; ?>">
                <label class="form-label">Homepage</label>
                <select name="page_on_front" class="form-select">
                    <option value="0">— Select —</option>
                    <?php foreach ($pagesList as $p): ?><option value="<?php echo (int)$p['id']; ?>" <?php echo $page_on_front === (int)$p['id'] ? 'selected' : ''; ?>><?php echo escape($p['title']); ?></option><?php endforeach; ?>
                </select>
            </div>
            <div class="mb-3">
                <label class="form-label">Posts per page</label>
                <input type="number" name="posts_per_page" class="form-control" value="<?php echo (int)$posts_per_page; ?>" min="1" max="100" style="max-width:120px">
            </div>
            <button type="submit" class="btn btn-primary"><i class="fas fa-save me-1"></i>Save</button>
        </div>
    </div>
</form>
<script>
document.querySelectorAll('input[name="show_on_front"]').forEach(function(r) {
    r.addEventListener('change', function() {
        document.getElementById('home-page-select').style.display = this.value === 'page' ? '' : 'none';
    });
});
</script>
<?php endif; ?>

<?php require_once __DIR__ . '/includes/admin_footer.php'; ?>
