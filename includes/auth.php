<?php
/**
 * Content Management System - Authentication & Session
 * Author: Molla Samser (Founder - RSK World)
 * Website: https://rskworld.in
 * Contact: help@rskworld.in | support@rskworld.in
 * Phone: +91 93305 39277
 * Address: Nutanhat, Mongolkote, Purba Burdwan, West Bengal, India - 713147
 * Year: 2026
 * © 2026 RSK World. All rights reserved.
 */

if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

function isLoggedIn() {
    return !empty($_SESSION['user_id']);
}

function requireLogin() {
    if (!isLoggedIn()) {
        header('Location: ' . (strpos($_SERVER['PHP_SELF'], 'admin') !== false ? 'login.php' : '../login.php'));
        exit;
    }
}

function requireAdmin() {
    requireLogin();
    if (empty($_SESSION['role_slug']) || $_SESSION['role_slug'] !== 'admin') {
        header('Location: index.php');
        exit;
    }
}

function currentUser() {
    return [
        'id' => $_SESSION['user_id'] ?? null,
        'username' => $_SESSION['username'] ?? null,
        'email' => $_SESSION['email'] ?? null,
        'full_name' => $_SESSION['full_name'] ?? null,
        'role_slug' => $_SESSION['role_slug'] ?? null,
    ];
}

function canEditContent() {
    $role = $_SESSION['role_slug'] ?? '';
    return in_array($role, ['admin', 'editor', 'author'], true);
}

function canPublishContent() {
    $role = $_SESSION['role_slug'] ?? '';
    return in_array($role, ['admin', 'editor'], true);
}

function canManageUsers() {
    return ($_SESSION['role_slug'] ?? '') === 'admin';
}

function canManageMedia() {
    $role = $_SESSION['role_slug'] ?? '';
    return in_array($role, ['admin', 'editor', 'author'], true);
}
