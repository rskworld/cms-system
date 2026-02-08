<?php
/**
 * Output custom CSS from admin Customize (header, footer, colors, typography)
 * Full site control - applied on every page
 */
if (!function_exists('get_option')) return;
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
$header_bg = htmlspecialchars($header_bg, ENT_QUOTES, 'UTF-8');
$header_text = htmlspecialchars($header_text, ENT_QUOTES, 'UTF-8');
$header_hover = htmlspecialchars($header_hover, ENT_QUOTES, 'UTF-8');
$footer_bg = htmlspecialchars($footer_bg, ENT_QUOTES, 'UTF-8');
$footer_text = htmlspecialchars($footer_text, ENT_QUOTES, 'UTF-8');
$footer_link = htmlspecialchars($footer_link, ENT_QUOTES, 'UTF-8');
$primary = htmlspecialchars($primary, ENT_QUOTES, 'UTF-8');
$link_color = htmlspecialchars($link_color, ENT_QUOTES, 'UTF-8');
$body_bg = htmlspecialchars($body_bg, ENT_QUOTES, 'UTF-8');
$body_text = htmlspecialchars($body_text, ENT_QUOTES, 'UTF-8');
$btn_bg = htmlspecialchars($btn_bg, ENT_QUOTES, 'UTF-8');
$btn_text = htmlspecialchars($btn_text, ENT_QUOTES, 'UTF-8');
$font_family = $font_family ? htmlspecialchars($font_family, ENT_QUOTES, 'UTF-8') : '';
$container_max = $container_max ? htmlspecialchars($container_max, ENT_QUOTES, 'UTF-8') : '';
?>
<style id="cms-custom-styles">
:root {
    --cms-header-bg: <?php echo $header_bg; ?>;
    --cms-header-text: <?php echo $header_text; ?>;
    --cms-header-hover: <?php echo $header_hover; ?>;
    --cms-footer-bg: <?php echo $footer_bg; ?>;
    --cms-footer-text: <?php echo $footer_text; ?>;
    --cms-footer-link: <?php echo $footer_link; ?>;
    --cms-primary: <?php echo $primary; ?>;
    --cms-link: <?php echo $link_color; ?>;
    --cms-body-bg: <?php echo $body_bg; ?>;
    --cms-body-text: <?php echo $body_text; ?>;
    --cms-btn-bg: <?php echo $btn_bg; ?>;
    --cms-btn-text: <?php echo $btn_text; ?>;
}
body { background-color: var(--cms-body-bg); color: var(--cms-body-text); <?php if ($font_family): ?>font-family: <?php echo $font_family; ?>;<?php endif; ?> }
a { color: var(--cms-link); }
a:hover { color: var(--cms-primary); }
.btn-primary { background-color: var(--cms-btn-bg); border-color: var(--cms-btn-bg); color: var(--cms-btn-text); }
.btn-primary:hover { filter: brightness(1.1); color: var(--cms-btn-text); }
.bg-primary { background-color: var(--cms-header-bg) !important; }
.navbar.bg-primary, .navbar-dark { background-color: var(--cms-header-bg) !important; }
.navbar.bg-primary .navbar-brand, .navbar.bg-primary .nav-link { color: var(--cms-header-text) !important; }
.navbar.bg-primary .nav-link:hover { color: var(--cms-header-hover) !important; }
.navbar.bg-primary .navbar-toggler-icon { filter: invert(1); }
.navbar.bg-primary .navbar-toggler { border-color: rgba(255,255,255,0.5); }
footer.bg-dark, footer[class*="footer"] { background-color: var(--cms-footer-bg) !important; color: var(--cms-footer-text) !important; }
footer a { color: var(--cms-footer-link) !important; }
footer a:hover { color: var(--cms-footer-text) !important; }
<?php if ($container_max): ?>.container { max-width: <?php echo $container_max; ?>; }<?php endif; ?>
<?php if ($navbar_style === 'rounded'): ?>.navbar .container { border-radius: 1rem; } .navbar { padding-left: 0.5rem; padding-right: 0.5rem; } .navbar .container { margin-top: 0.5rem; box-shadow: 0 2px 8px rgba(0,0,0,0.1); }<?php endif; ?>
</style>
