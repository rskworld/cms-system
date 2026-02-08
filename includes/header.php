<?php
/**
 * Content Management System - Public Header
 * Author: Molla Samser (Founder - RSK World)
 * Website: https://rskworld.in
 * Contact: help@rskworld.in | support@rskworld.in
 * Phone: +91 93305 39277
 * Address: Nutanhat, Mongolkote, Purba Burdwan, West Bengal, India - 713147
 * Year: 2026
 * © 2026 RSK World. All rights reserved.
 */
if (!defined('SITE_NAME')) {
    require_once __DIR__ . '/../config/config.php';
}
require_once __DIR__ . '/auth.php';
require_once __DIR__ . '/functions.php';
$pageTitle = $pageTitle ?? 'Content Management System - RSK World';
$siteName = function_exists('get_option') ? get_option('blogname', SITE_NAME) : SITE_NAME;
$primaryMenuSlug = function_exists('get_option') ? get_option('primary_menu', '') : '';
$navMenuItems = [];
if ($primaryMenuSlug !== '' && function_exists('getMenuBySlug')) {
    $navMenu = getMenuBySlug($primaryMenuSlug);
    if ($navMenu) $navMenuItems = getMenuItems($navMenu['id'], 0);
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="author" content="Molla Samser - RSK World - https://rskworld.in">
    <title><?php echo escape($pageTitle); ?></title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css" rel="stylesheet">
    <link href="assets/css/style.css" rel="stylesheet">
    <link rel="alternate" type="application/rss+xml" title="<?php echo escape($siteName); ?> RSS" href="feed.php">
    <?php require_once __DIR__ . '/custom-styles.php'; ?>
</head>
<body>
<script>(function(){if(localStorage.getItem('cms_theme_dark')==='1')document.body.classList.add('theme-dark');})();</script>
<?php
$isAdminLoggedIn = isLoggedIn() && ($_SESSION['role_slug'] ?? '') === 'admin';
if ($isAdminLoggedIn):
?>
<div id="admin-bar" class="admin-bar">
    <div class="container-fluid d-flex align-items-center justify-content-between py-1 px-3">
        <span class="text-white small"><i class="fas fa-crown me-1"></i>Admin</span>
        <div class="d-flex gap-2 flex-wrap">
            <a href="admin/index.php" class="admin-bar-link">Dashboard</a>
            <a href="admin/customize.php" class="admin-bar-link">Customize</a>
            <a href="admin/content.php" class="admin-bar-link">Content</a>
            <a href="admin/content-edit.php" class="admin-bar-link">New post</a>
            <a href="admin/menus.php" class="admin-bar-link">Menus</a>
            <a href="admin/settings.php" class="admin-bar-link">Settings</a>
            <a href="admin/logout.php" class="admin-bar-link">Logout</a>
        </div>
    </div>
</div>
<style>
.admin-bar { background: #1d1d1d; color: #fff; font-size: 13px; position: sticky; top: 0; z-index: 1030; box-shadow: 0 1px 3px rgba(0,0,0,0.2); }
.admin-bar a { color: #a0aec0 !important; text-decoration: none; padding: 2px 8px; border-radius: 4px; }
.admin-bar a:hover { color: #fff !important; background: rgba(255,255,255,0.1); }
</style>
<?php endif; ?>
<nav class="navbar navbar-expand-lg navbar-dark bg-primary">
    <div class="container">
        <a class="navbar-brand" href="index.php"><i class="fas fa-layer-group me-2"></i><?php echo escape($siteName); ?></a>
        <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#nav" aria-controls="nav" aria-expanded="false" aria-label="Toggle navigation">
            <span class="navbar-toggler-icon"></span>
        </button>
        <div class="collapse navbar-collapse" id="nav">
            <ul class="navbar-nav me-auto">
                <?php if (!empty($navMenuItems)): ?>
                    <?php foreach ($navMenuItems as $mi): ?>
                    <li class="nav-item"><a class="nav-link" href="<?php echo escape($mi['url']); ?>" target="<?php echo escape($mi['target'] ?? '_self'); ?>"><?php echo escape($mi['title']); ?></a></li>
                    <?php endforeach; ?>
                <?php else: ?>
                <li class="nav-item"><a class="nav-link" href="index.php"><i class="fas fa-home me-1"></i>Home</a></li>
                <li class="nav-item"><a class="nav-link" href="posts.php"><i class="fas fa-newspaper me-1"></i>Posts</a></li>
                <li class="nav-item"><a class="nav-link" href="pages.php"><i class="fas fa-file-alt me-1"></i>Pages</a></li>
                <li class="nav-item"><a class="nav-link" href="contact.php"><i class="fas fa-envelope me-1"></i>Contact</a></li>
                <?php endif; ?>
            </ul>
            <form action="search.php" method="get" class="d-flex me-3 search-form">
                <input type="search" name="q" class="form-control form-control-sm" placeholder="Search..." value="<?php echo escape($_GET['q'] ?? ''); ?>" style="min-width:160px">
                <button type="submit" class="btn btn-light btn-sm ms-1"><i class="fas fa-search"></i></button>
            </form>
            <ul class="navbar-nav align-items-center">
                <li class="nav-item"><button type="button" class="btn btn-link nav-link py-1 px-2" id="dark-mode-toggle" aria-label="Toggle dark mode" title="Toggle dark mode"><i class="fas fa-moon" id="dark-icon"></i></button></li>
                <?php if (isLoggedIn()): ?>
                    <li class="nav-item"><a class="nav-link" href="admin/"><i class="fas fa-cog me-1"></i>Admin</a></li>
                    <li class="nav-item"><a class="nav-link" href="logout.php"><i class="fas fa-sign-out-alt me-1"></i>Logout</a></li>
                <?php else: ?>
                    <li class="nav-item"><a class="nav-link" href="login.php"><i class="fas fa-sign-in-alt me-1"></i>Login</a></li>
                    <li class="nav-item"><a class="nav-link" href="register.php"><i class="fas fa-user-plus me-1"></i>Register</a></li>
                <?php endif; ?>
            </ul>
        </div>
    </div>
</nav>
<main class="container py-4">
