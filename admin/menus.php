<?php
/**
 * Content Management System - Custom Menus (WordPress-like)
 * Author: Molla Samser (Founder - RSK World)
 * Year: 2026
 */
require_once __DIR__ . '/../config/config.php';
require_once __DIR__ . '/../config/database.php';
require_once __DIR__ . '/../includes/functions.php';
require_once __DIR__ . '/includes/admin_header.php';

if (($_SESSION['role_slug'] ?? '') !== 'admin') {
    header('Location: index.php');
    exit;
}

$pdo = getDbConnection();
$message = '';
$error = '';

// Create menu
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['create_menu'])) {
    $name = trim($_POST['menu_name'] ?? '');
    $slug = trim($_POST['menu_slug'] ?? '') ?: slugify($name);
    if ($name !== '') {
        try {
            $stmt = $pdo->prepare("INSERT INTO menus (name, slug) VALUES (?, ?)");
            $stmt->execute([$name, $slug]);
            $message = 'Menu created.';
        } catch (Exception $e) {
            $error = 'Slug may already exist.';
        }
    }
}

// Save menu location
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['save_location'])) {
    $primary = trim($_POST['primary_menu'] ?? '');
    update_option('primary_menu', $primary);
    $message = 'Menu location saved.';
}

// Add menu item
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['add_item'])) {
    $menuId = (int)($_POST['menu_id'] ?? 0);
    $title = trim($_POST['item_title'] ?? '');
    $url = trim($_POST['item_url'] ?? '');
    $type = $_POST['item_type'] ?? 'custom';
    $objectId = (int)($_POST['object_id_page'] ?? $_POST['object_id_post'] ?? 0);
    if ($menuId && $title !== '') {
        if ($type === 'custom') {
            $url = $url ?: '#';
        } else {
            $c = getContentById($objectId);
            if ($c) $url = 'single.php?type=' . ($c['type_slug'] ?? 'post') . '&slug=' . urlencode($c['slug'] ?? '');
            else $url = '#';
        }
        $pos = (int) $pdo->query("SELECT COALESCE(MAX(position),0)+1 FROM menu_items WHERE menu_id = $menuId")->fetchColumn();
        $stmt = $pdo->prepare("INSERT INTO menu_items (menu_id, title, url, type, object_id, position) VALUES (?, ?, ?, ?, ?, ?)");
        $stmt->execute([$menuId, $title, $url, $type, $objectId ?: null, $pos]);
        $message = 'Item added.';
    }
}

// Delete item
if (isset($_GET['delete_item'])) {
    $itemId = (int)$_GET['delete_item'];
    $pdo->prepare("DELETE FROM menu_items WHERE id = ?")->execute([$itemId]);
    $message = 'Item removed.';
}

// Delete menu
if (isset($_GET['delete_menu'])) {
    $menuId = (int)$_GET['delete_menu'];
    $pdo->prepare("DELETE FROM menus WHERE id = ?")->execute([$menuId]);
    $message = 'Menu deleted.';
}

$menus = getMenus();
$primaryMenu = get_option('primary_menu', '');
$pages = [];
$posts = [];
try {
    $pages = $pdo->query("SELECT c.id, c.title, c.slug FROM content c JOIN content_types ct ON c.content_type_id = ct.id WHERE ct.slug = 'page' AND c.status = 'published' ORDER BY c.title")->fetchAll();
    $posts = $pdo->query("SELECT c.id, c.title, c.slug FROM content c JOIN content_types ct ON c.content_type_id = ct.id WHERE ct.slug = 'post' AND c.status = 'published' ORDER BY c.title LIMIT 100")->fetchAll();
} catch (Exception $e) {}
?>
<h1 class="mb-4"><i class="fas fa-bars me-2"></i>Menus</h1>
<?php if ($message): ?><div class="alert alert-success"><?php echo escape($message); ?></div><?php endif; ?>
<?php if ($error): ?><div class="alert alert-danger"><?php echo escape($error); ?></div><?php endif; ?>

<div class="card mb-4">
    <div class="card-header">Menu location</div>
    <div class="card-body">
        <form method="post" class="d-inline">
            <input type="hidden" name="save_location" value="1">
            <label class="me-2">Primary navigation:</label>
            <select name="primary_menu" class="form-select d-inline-block w-auto me-2">
                <option value="">— Default (Home, Posts, Pages, Contact) —</option>
                <?php foreach ($menus as $m): ?><option value="<?php echo escape($m['slug']); ?>" <?php echo $primaryMenu === $m['slug'] ? 'selected' : ''; ?>><?php echo escape($m['name']); ?></option><?php endforeach; ?>
            </select>
            <button type="submit" class="btn btn-primary btn-sm">Save</button>
        </form>
    </div>
</div>

<div class="card mb-4">
    <div class="card-header">Create menu</div>
    <div class="card-body">
        <form method="post" class="row g-2 align-items-end">
            <input type="hidden" name="create_menu" value="1">
            <div class="col-auto"><input type="text" name="menu_name" class="form-control" placeholder="Menu name" required></div>
            <div class="col-auto"><input type="text" name="menu_slug" class="form-control" placeholder="slug (optional)"></div>
            <div class="col-auto"><button type="submit" class="btn btn-primary">Create</button></div>
        </form>
    </div>
</div>

<?php foreach ($menus as $menu):
    $items = getMenuItems($menu['id'], 0);
?>
<div class="card mb-4">
    <div class="card-header d-flex justify-content-between align-items-center">
        <span><?php echo escape($menu['name']); ?> <code class="small"><?php echo escape($menu['slug']); ?></code></span>
        <a href="?delete_menu=<?php echo (int)$menu['id']; ?>" class="btn btn-sm btn-outline-danger" onclick="return confirm('Delete this menu?');">Delete</a>
    </div>
    <div class="card-body">
        <p class="small text-muted mb-2"><i class="fas fa-arrows-alt me-1"></i>Drag items to reorder.</p>
        <ul class="list-group list-group-flush mb-3 sortable-menu" data-menu-id="<?php echo (int)$menu['id']; ?>">
            <?php foreach ($items as $item): ?>
            <li class="list-group-item d-flex justify-content-between align-items-center" data-id="<?php echo (int)$item['id']; ?>">
                <span class="drag-handle text-muted me-2 cursor-grab"><i class="fas fa-grip-vertical"></i></span>
                <a href="<?php echo escape($item['url']); ?>" target="<?php echo escape($item['target'] ?? '_self'); ?>" class="flex-grow-1"><?php echo escape($item['title']); ?></a>
                <a href="?delete_item=<?php echo (int)$item['id']; ?>" class="btn btn-sm btn-outline-secondary ms-2">Remove</a>
            </li>
            <?php endforeach; ?>
        </ul>
        <form method="post" class="row g-2 align-items-end">
            <input type="hidden" name="add_item" value="1">
            <input type="hidden" name="menu_id" value="<?php echo (int)$menu['id']; ?>">
            <div class="col-md-2">
                <select name="item_type" class="form-select form-select-sm item-type-select">
                    <option value="custom">Custom URL</option>
                    <option value="page">Page</option>
                    <option value="post">Post</option>
                </select>
            </div>
            <div class="col-md-3 item-custom-url">
                <input type="text" name="item_title" class="form-control form-control-sm" placeholder="Link text" required>
            </div>
            <div class="col-md-3 item-custom-url">
                <input type="text" name="item_url" class="form-control form-control-sm" placeholder="https://">
            </div>
            <div class="col-md-3 item-page-select d-none">
                <select name="object_id_page" class="form-select form-select-sm page-select">
                    <option value="0">— Select page —</option>
                    <?php foreach ($pages as $p): ?><option value="<?php echo (int)$p['id']; ?>"><?php echo escape($p['title']); ?></option><?php endforeach; ?>
                </select>
            </div>
            <div class="col-md-3 item-post-select d-none">
                <select name="object_id_post" class="form-select form-select-sm post-select">
                    <option value="0">— Select post —</option>
                    <?php foreach ($posts as $p): ?><option value="<?php echo (int)$p['id']; ?>"><?php echo escape($p['title']); ?></option><?php endforeach; ?>
                </select>
            </div>
            <div class="col-auto"><button type="submit" class="btn btn-primary btn-sm">Add</button></div>
        </form>
        <small class="text-muted">When adding a Page or Post, enter the same title as the page/post in "Link text" above (first field).</small>
    </div>
</div>
<?php endforeach; ?>

<script src="https://cdn.jsdelivr.net/npm/sortablejs@1.15.0/Sortable.min.js"></script>
<script>
document.querySelectorAll('.item-type-select').forEach(function(sel) {
    sel.addEventListener('change', function() {
        var row = this.closest('form');
        row.querySelectorAll('.item-custom-url, .item-page-select, .item-post-select').forEach(function(el) { el.classList.add('d-none'); });
        if (this.value === 'custom') {
            row.querySelectorAll('.item-custom-url').forEach(function(el) { el.classList.remove('d-none'); });
        } else if (this.value === 'page') {
            row.querySelector('.item-custom-url').classList.remove('d-none');
            row.querySelector('.item-page-select').classList.remove('d-none');
        } else if (this.value === 'post') {
            row.querySelector('.item-custom-url').classList.remove('d-none');
            row.querySelector('.item-post-select').classList.remove('d-none');
        }
    });
});
document.querySelectorAll('.sortable-menu').forEach(function(list) {
    if (typeof Sortable !== 'undefined') {
        new Sortable(list, {
            handle: '.drag-handle',
            animation: 150,
            onEnd: function() {
                var menuId = list.getAttribute('data-menu-id');
                var order = [];
                list.querySelectorAll('li[data-id]').forEach(function(li) { order.push(li.getAttribute('data-id')); });
                var fd = new FormData();
                fd.append('menu_id', menuId);
                order.forEach(function(id) { fd.append('order[]', id); });
                fetch('menus-reorder.php', { method: 'POST', body: fd, credentials: 'same-origin' })
                    .then(function(r) { return r.json(); })
                    .then(function(data) {
                        if (data.ok) {
                            if (typeof toastr !== 'undefined') toastr.success('Order saved');
                            else alert('Order saved.');
                        }
                    });
            }
        });
    }
});
</script>
<style>.cursor-grab { cursor: grab; } .cursor-grab:active { cursor: grabbing; }</style>
<?php require_once __DIR__ . '/includes/admin_footer.php'; ?>
