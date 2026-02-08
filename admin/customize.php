<?php
/**
 * Content Management System - Full Site Customizer (Admin 100% control)
 * Header, Footer, Colors, Typography - drag & drop, every page control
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

$saved = false;
$error = '';
$tab = $_GET['tab'] ?? 'header';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $tab = $_POST['customize_tab'] ?? 'header';
    $canSave = true;
    try { getDbConnection()->query("SELECT 1 FROM options LIMIT 1"); } catch (Exception $e) { $canSave = false; $error = 'Options table not found. Run Setup and execute migration_wp.sql.'; }
    if ($canSave) {
    $def = function($v, $d) { $t = trim($v ?? ''); return $t !== '' ? $t : $d; };
    update_option('header_bg_color', $def($_POST['header_bg_color'] ?? '', '#0d6efd'));
    update_option('header_text_color', $def($_POST['header_text_color'] ?? '', '#ffffff'));
    update_option('header_hover_color', $def($_POST['header_hover_color'] ?? '', '#ffffff'));
    update_option('footer_bg_color', $def($_POST['footer_bg_color'] ?? '', '#212529'));
    update_option('footer_text_color', $def($_POST['footer_text_color'] ?? '', '#ffffff'));
    update_option('footer_link_color', $def($_POST['footer_link_color'] ?? '', '#adb5bd'));
    update_option('primary_color', $def($_POST['primary_color'] ?? '', '#0d6efd'));
    update_option('link_color', $def($_POST['link_color'] ?? '', '#0d6efd'));
    update_option('body_bg_color', $def($_POST['body_bg_color'] ?? '', '#ffffff'));
    update_option('body_text_color', $def($_POST['body_text_color'] ?? '', '#212529'));
    update_option('button_bg_color', $def($_POST['button_bg_color'] ?? '', '#0d6efd'));
    update_option('button_text_color', $def($_POST['button_text_color'] ?? '', '#ffffff'));
    update_option('font_family', trim($_POST['font_family'] ?? ''));
    update_option('container_max_width', trim($_POST['container_max_width'] ?? ''));
    update_option('navbar_style', in_array($_POST['navbar_style'] ?? '', ['default', 'rounded'], true) ? $_POST['navbar_style'] : 'default');
    $saved = true;
    }
}

$header_bg = get_option('header_bg_color', '#0d6efd');
$header_text = get_option('header_text_color', '#ffffff');
$header_hover = get_option('header_hover_color', '#ffffff');
$footer_bg = get_option('footer_bg_color', '#212529');
$footer_text = get_option('footer_text_color', '#ffffff');
$footer_link = get_option('footer_link_color', '#adb5bd');
$primary = get_option('primary_color', '#0d6efd');
$link_color = get_option('link_color', '#0d6efd');
$body_bg = get_option('body_bg_color', '#ffffff');
$body_text = get_option('body_text_color', '#212529');
$btn_bg = get_option('button_bg_color', '#0d6efd');
$btn_text = get_option('button_text_color', '#ffffff');
$font_family = get_option('font_family', '');
$container_max = get_option('container_max_width', '');
$navbar_style = get_option('navbar_style', 'default');
$optionsOk = true;
try { getDbConnection()->query("SELECT 1 FROM options LIMIT 1"); } catch (Exception $e) { $optionsOk = false; }
?>
<h1 class="mb-4"><i class="fas fa-palette me-2"></i>Customize Site</h1>
<p class="text-muted">Full control over header, footer, colors, and typography. Changes apply to the entire website.</p>
<?php if (!$optionsOk): ?><div class="alert alert-warning"><i class="fas fa-exclamation-triangle me-1"></i>Options table not found. Run <a href="../setup.php">Setup</a> and execute <strong>migration_wp.sql</strong> to enable customization.</div><?php endif; ?>
<?php if ($error): ?><div class="alert alert-danger"><?php echo escape($error); ?></div><?php endif; ?>
<?php if ($saved): ?><div class="alert alert-success"><i class="fas fa-check me-1"></i>Customization saved. <a href="../index.php" target="_blank">View site</a></div><?php endif; ?>

<ul class="nav nav-tabs mb-4">
    <li class="nav-item"><a class="nav-link <?php echo $tab === 'header' ? 'active' : ''; ?>" href="?tab=header"><i class="fas fa-header me-1"></i>Header</a></li>
    <li class="nav-item"><a class="nav-link <?php echo $tab === 'footer' ? 'active' : ''; ?>" href="?tab=footer"><i class="fas fa-window-minimize me-1"></i>Footer</a></li>
    <li class="nav-item"><a class="nav-link <?php echo $tab === 'colors' ? 'active' : ''; ?>" href="?tab=colors"><i class="fas fa-fill-drip me-1"></i>Colors</a></li>
    <li class="nav-item"><a class="nav-link <?php echo $tab === 'typography' ? 'active' : ''; ?>" href="?tab=typography"><i class="fas fa-font me-1"></i>Typography & Layout</a></li>
</ul>

<form method="post" id="customize-form">
    <input type="hidden" name="customize_tab" value="<?php echo escape($tab); ?>">

    <div class="tab-pane-content" id="panel-header" style="display:<?php echo $tab === 'header' ? 'block' : 'none'; ?>">
        <div class="card mb-4">
            <div class="card-header">Header / Navigation</div>
            <div class="card-body">
                <div class="row g-3">
                    <div class="col-md-4">
                        <label class="form-label">Background color</label>
                        <input type="color" name="header_bg_color" value="<?php echo escape($header_bg); ?>" class="form-control form-control-color d-block mb-1">
                        <input type="text" class="form-control form-control-sm" value="<?php echo escape($header_bg); ?>" onchange="this.previousElementSibling.previousElementSibling.value=this.value">
                    </div>
                    <div class="col-md-4">
                        <label class="form-label">Text color</label>
                        <input type="color" name="header_text_color" value="<?php echo escape($header_text); ?>" class="form-control form-control-color d-block mb-1">
                        <input type="text" class="form-control form-control-sm" value="<?php echo escape($header_text); ?>" onchange="this.previousElementSibling.previousElementSibling.value=this.value">
                    </div>
                    <div class="col-md-4">
                        <label class="form-label">Link hover color</label>
                        <input type="color" name="header_hover_color" value="<?php echo escape($header_hover); ?>" class="form-control form-control-color d-block mb-1">
                        <input type="text" class="form-control form-control-sm" value="<?php echo escape($header_hover); ?>" onchange="this.previousElementSibling.previousElementSibling.value=this.value">
                    </div>
                    <div class="col-md-4">
                        <label class="form-label">Navbar style</label>
                        <select name="navbar_style" class="form-select">
                            <option value="default" <?php echo $navbar_style === 'default' ? 'selected' : ''; ?>>Default</option>
                            <option value="rounded" <?php echo $navbar_style === 'rounded' ? 'selected' : ''; ?>>Rounded</option>
                        </select>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <div class="tab-pane-content" id="panel-footer" style="display:<?php echo $tab === 'footer' ? 'block' : 'none'; ?>">
        <div class="card mb-4">
            <div class="card-header">Footer</div>
            <div class="card-body">
                <div class="row g-3">
                    <div class="col-md-4">
                        <label class="form-label">Background color</label>
                        <input type="color" name="footer_bg_color" value="<?php echo escape($footer_bg); ?>" class="form-control form-control-color d-block mb-1">
                        <input type="text" class="form-control form-control-sm" value="<?php echo escape($footer_bg); ?>" onchange="this.previousElementSibling.previousElementSibling.value=this.value">
                    </div>
                    <div class="col-md-4">
                        <label class="form-label">Text color</label>
                        <input type="color" name="footer_text_color" value="<?php echo escape($footer_text); ?>" class="form-control form-control-color d-block mb-1">
                        <input type="text" class="form-control form-control-sm" value="<?php echo escape($footer_text); ?>" onchange="this.previousElementSibling.previousElementSibling.value=this.value">
                    </div>
                    <div class="col-md-4">
                        <label class="form-label">Link color</label>
                        <input type="color" name="footer_link_color" value="<?php echo escape($footer_link); ?>" class="form-control form-control-color d-block mb-1">
                        <input type="text" class="form-control form-control-sm" value="<?php echo escape($footer_link); ?>" onchange="this.previousElementSibling.previousElementSibling.value=this.value">
                    </div>
                </div>
            </div>
        </div>
    </div>

    <div class="tab-pane-content" id="panel-colors" style="display:<?php echo $tab === 'colors' ? 'block' : 'none'; ?>">
        <div class="card mb-4">
            <div class="card-header">Global Colors</div>
            <div class="card-body">
                <div class="row g-3">
                    <div class="col-md-4">
                        <label class="form-label">Primary color (accents)</label>
                        <input type="color" name="primary_color" value="<?php echo escape($primary); ?>" class="form-control form-control-color d-block mb-1">
                        <input type="text" class="form-control form-control-sm" value="<?php echo escape($primary); ?>" onchange="this.previousElementSibling.previousElementSibling.value=this.value">
                    </div>
                    <div class="col-md-4">
                        <label class="form-label">Link color</label>
                        <input type="color" name="link_color" value="<?php echo escape($link_color); ?>" class="form-control form-control-color d-block mb-1">
                        <input type="text" class="form-control form-control-sm" value="<?php echo escape($link_color); ?>" onchange="this.previousElementSibling.previousElementSibling.value=this.value">
                    </div>
                    <div class="col-md-4">
                        <label class="form-label">Body background</label>
                        <input type="color" name="body_bg_color" value="<?php echo escape($body_bg); ?>" class="form-control form-control-color d-block mb-1">
                        <input type="text" class="form-control form-control-sm" value="<?php echo escape($body_bg); ?>" onchange="this.previousElementSibling.previousElementSibling.value=this.value">
                    </div>
                    <div class="col-md-4">
                        <label class="form-label">Body text color</label>
                        <input type="color" name="body_text_color" value="<?php echo escape($body_text); ?>" class="form-control form-control-color d-block mb-1">
                        <input type="text" class="form-control form-control-sm" value="<?php echo escape($body_text); ?>" onchange="this.previousElementSibling.previousElementSibling.value=this.value">
                    </div>
                    <div class="col-md-4">
                        <label class="form-label">Button background</label>
                        <input type="color" name="button_bg_color" value="<?php echo escape($btn_bg); ?>" class="form-control form-control-color d-block mb-1">
                        <input type="text" class="form-control form-control-sm" value="<?php echo escape($btn_bg); ?>" onchange="this.previousElementSibling.previousElementSibling.value=this.value">
                    </div>
                    <div class="col-md-4">
                        <label class="form-label">Button text color</label>
                        <input type="color" name="button_text_color" value="<?php echo escape($btn_text); ?>" class="form-control form-control-color d-block mb-1">
                        <input type="text" class="form-control form-control-sm" value="<?php echo escape($btn_text); ?>" onchange="this.previousElementSibling.previousElementSibling.value=this.value">
                    </div>
                </div>
            </div>
        </div>
    </div>

    <div class="tab-pane-content" id="panel-typography" style="display:<?php echo $tab === 'typography' ? 'block' : 'none'; ?>">
        <div class="card mb-4">
            <div class="card-header">Typography & Layout</div>
            <div class="card-body">
                <div class="row g-3">
                    <div class="col-md-6">
                        <label class="form-label">Font family</label>
                        <select name="font_family" class="form-select">
                            <option value="">Default (system)</option>
                            <option value="'Inter', sans-serif" <?php echo $font_family === "'Inter', sans-serif" ? 'selected' : ''; ?>>Inter</option>
                            <option value="'Open Sans', sans-serif" <?php echo $font_family === "'Open Sans', sans-serif" ? 'selected' : ''; ?>>Open Sans</option>
                            <option value="'Roboto', sans-serif" <?php echo $font_family === "'Roboto', sans-serif" ? 'selected' : ''; ?>>Roboto</option>
                            <option value="'Lato', sans-serif" <?php echo $font_family === "'Lato', sans-serif" ? 'selected' : ''; ?>>Lato</option>
                            <option value="'Georgia', serif" <?php echo $font_family === "'Georgia', serif" ? 'selected' : ''; ?>>Georgia</option>
                        </select>
                    </div>
                    <div class="col-md-6">
                        <label class="form-label">Container max width (e.g. 1140px or 100%)</label>
                        <input type="text" name="container_max_width" class="form-control" value="<?php echo escape($container_max); ?>" placeholder="1140px">
                    </div>
                </div>
            </div>
        </div>
    </div>

    <div class="card mb-4">
        <div class="card-body">
            <p class="mb-0">Change any option above and click Save. All customization applies to the entire website.</p>
        </div>
    </div>
    <button type="submit" class="btn btn-primary btn-lg"><i class="fas fa-save me-1"></i>Save customization</button>
</form>
<script>
document.querySelectorAll('.nav-tabs a[href^="?tab="]').forEach(function(a) {
    a.addEventListener('click', function(e) {
        e.preventDefault();
        var tab = new URL(this.href).searchParams.get('tab');
        document.querySelectorAll('.tab-pane-content').forEach(function(p) { p.style.display = 'none'; });
        var panel = document.getElementById('panel-' + tab);
        if (panel) panel.style.display = 'block';
        document.querySelector('input[name="customize_tab"]').value = tab;
        document.querySelectorAll('.nav-tabs .nav-link').forEach(function(l) { l.classList.remove('active'); });
        this.classList.add('active');
    });
});
</script>
<?php require_once __DIR__ . '/includes/admin_footer.php'; ?>
