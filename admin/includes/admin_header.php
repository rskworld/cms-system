<?php
/**
 * Content Management System - Admin Header
 * Author: Molla Samser (Founder - RSK World)
 * Website: https://rskworld.in
 * Contact: help@rskworld.in | support@rskworld.in
 * Phone: +91 93305 39277
 * Address: Nutanhat, Mongolkote, Purba Burdwan, West Bengal, India - 713147
 * Year: 2026
 * © 2026 RSK World. All rights reserved.
 */
require_once __DIR__ . '/../../config/config.php';
require_once __DIR__ . '/../../includes/auth.php';
require_once __DIR__ . '/../../includes/functions.php';
requireAdmin();
$adminTitle = $adminTitle ?? 'Admin - ' . SITE_NAME;
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="author" content="Molla Samser - RSK World - https://rskworld.in">
    <title><?php echo escape($adminTitle); ?></title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/summernote@0.8.20/dist/summernote-lite.min.css" rel="stylesheet">
    <link href="https://cdn.datatables.net/1.13.6/css/dataTables.bootstrap5.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/flatpickr/dist/flatpickr.min.css" rel="stylesheet">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/toastr.js/latest/toastr.min.css" rel="stylesheet">
    <link href="../assets/css/admin.css" rel="stylesheet">
</head>
<body class="admin-body">
<nav class="navbar navbar-expand-lg navbar-dark bg-dark shadow-sm">
    <div class="container-fluid">
        <a class="navbar-brand fw-bold" href="index.php"><i class="fas fa-layer-group me-2"></i>CMS Admin</a>
        <div class="navbar-nav ms-auto align-items-center">
            <?php $pending = function_exists('getPendingContentCount') ? getPendingContentCount() : 0; if ($pending): ?><a class="nav-link text-warning px-2" href="workflow.php" title="Pending review"><i class="fas fa-clock me-1"></i><span class="badge bg-warning"><?php echo $pending; ?></span></a><?php endif; ?>
            <a class="nav-link text-white px-3" href="../index.php"><i class="fas fa-external-link-alt me-1"></i> View Site</a>
            <span class="text-white-50 small d-none d-md-inline"><?php echo escape($_SESSION['full_name'] ?? $_SESSION['username'] ?? ''); ?></span>
            <a class="nav-link text-white px-3" href="logout.php"><i class="fas fa-sign-out-alt me-1"></i> Logout</a>
        </div>
    </div>
</nav>
<div class="container-fluid py-4">
    <div class="row">
        <aside class="col-md-2 col-lg-2 admin-sidebar border-end bg-light">
            <ul class="nav flex-column py-2">
                <li class="nav-item"><a class="nav-link rounded mx-2" href="index.php"><i class="fas fa-tachometer-alt me-2 text-primary"></i>Dashboard</a></li>
                <li class="nav-item"><a class="nav-link rounded mx-2" href="content.php"><i class="fas fa-file-alt me-2 text-info"></i>Content</a></li>
                <li class="nav-item"><a class="nav-link rounded mx-2" href="content-edit.php"><i class="fas fa-plus me-2 text-success"></i>Add Content</a></li>
                <li class="nav-item"><a class="nav-link rounded mx-2" href="media.php"><i class="fas fa-images me-2 text-warning"></i>Media Library</a></li>
                <li class="nav-item"><a class="nav-link rounded mx-2" href="workflow.php"><i class="fas fa-tasks me-2 text-secondary"></i>Workflow</a></li>
                <li class="nav-item"><a class="nav-link rounded mx-2" href="tags.php"><i class="fas fa-tags me-2 text-info"></i>Tags</a></li>
                <li class="nav-item"><a class="nav-link rounded mx-2" href="comments.php"><i class="fas fa-comments me-2 text-success"></i>Comments<?php $pc = function_exists('getPendingCommentsCount') ? getPendingCommentsCount() : 0; if ($pc): ?> <span class="badge bg-warning"><?php echo $pc; ?></span><?php endif; ?></a></li>
                <?php if (canManageUsers()): ?>
                <li class="nav-item"><a class="nav-link rounded mx-2" href="users.php"><i class="fas fa-users me-2 text-danger"></i>Users</a></li>
                <?php endif; ?>
                <li class="nav-item"><a class="nav-link rounded mx-2" href="export.php"><i class="fas fa-download me-2 text-secondary"></i>Export</a></li>
                <?php if (($_SESSION['role_slug'] ?? '') === 'admin'): ?>
                <li class="nav-item"><a class="nav-link rounded mx-2" href="customize.php"><i class="fas fa-palette me-2 text-warning"></i>Customize</a></li>
                <li class="nav-item"><a class="nav-link rounded mx-2" href="settings.php"><i class="fas fa-cog me-2 text-primary"></i>Settings</a></li>
                <li class="nav-item"><a class="nav-link rounded mx-2" href="menus.php"><i class="fas fa-bars me-2 text-info"></i>Menus</a></li>
                <?php endif; ?>
            </ul>
            <hr class="my-3">
            <div class="px-3 small text-muted">
                <strong>RSK World CMS</strong><br>&copy; 2026<br>Molla Samser
            </div>
        </aside>
        <main class="col-md-10 col-lg-10 admin-main">
