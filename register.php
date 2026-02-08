<?php
/**
 * Content Management System - Registration
 * Author: Molla Samser (Founder - RSK World)
 * Website: https://rskworld.in
 * Contact: help@rskworld.in | support@rskworld.in
 * Phone: +91 93305 39277
 * Address: Nutanhat, Mongolkote, Purba Burdwan, West Bengal, India - 713147
 * Year: 2026
 * © 2026 RSK World. All rights reserved.
 */
require_once __DIR__ . '/config/config.php';
require_once __DIR__ . '/config/database.php';
require_once __DIR__ . '/includes/auth.php';

if (isLoggedIn()) {
    header('Location: index.php');
    exit;
}

$errors = [];
$success = false;
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $username = trim($_POST['username'] ?? '');
    $email = trim($_POST['email'] ?? '');
    $fullName = trim($_POST['full_name'] ?? '');
    $password = $_POST['password'] ?? '';
    $confirm = $_POST['password_confirm'] ?? '';
    if (strlen($username) < 3) $errors[] = 'Username must be at least 3 characters.';
    if (!filter_var($email, FILTER_VALIDATE_EMAIL)) $errors[] = 'Valid email required.';
    if (strlen($password) < 6) $errors[] = 'Password must be at least 6 characters.';
    if ($password !== $confirm) $errors[] = 'Passwords do not match.';
    if (empty($errors)) {
        $pdo = getDbConnection();
        $stmt = $pdo->prepare("SELECT id FROM users WHERE email = ? OR username = ?");
        $stmt->execute([$email, $username]);
        if ($stmt->fetch()) {
            $errors[] = 'Email or username already registered.';
        } else {
            $hash = password_hash($password, PASSWORD_DEFAULT);
            $roleAuthor = 3; // Author role
            $stmt = $pdo->prepare("INSERT INTO users (role_id, username, email, password, full_name, is_active) VALUES (?,?,?,?,?,1)");
            $stmt->execute([$roleAuthor, $username, $email, $hash, $fullName]);
            $success = true;
        }
    }
}
$pageTitle = 'Register - ' . SITE_NAME;
require_once __DIR__ . '/includes/header.php';
?>
<div class="row justify-content-center">
    <div class="col-md-6">
        <div class="card shadow">
            <div class="card-body p-4">
                <h4 class="card-title mb-4"><i class="fas fa-user-plus me-2 text-primary"></i>Register</h4>
                <?php if ($success): ?>
                    <div class="alert alert-success"><i class="fas fa-check-circle me-1"></i>Registration successful. <a href="login.php">Login here</a>.</div>
                <?php else: ?>
                    <?php foreach ($errors as $e): ?><div class="alert alert-danger"><i class="fas fa-exclamation-circle me-1"></i><?php echo escape($e); ?></div><?php endforeach; ?>
                    <form method="post">
                        <div class="mb-3"><label class="form-label"><i class="fas fa-user me-1 text-muted"></i>Username *</label><input type="text" name="username" class="form-control" required value="<?php echo escape($_POST['username'] ?? ''); ?>"></div>
                        <div class="mb-3"><label class="form-label"><i class="fas fa-envelope me-1 text-muted"></i>Email *</label><input type="email" name="email" class="form-control" required value="<?php echo escape($_POST['email'] ?? ''); ?>"></div>
                        <div class="mb-3"><label class="form-label"><i class="fas fa-id-card me-1 text-muted"></i>Full name</label><input type="text" name="full_name" class="form-control" value="<?php echo escape($_POST['full_name'] ?? ''); ?>"></div>
                        <div class="mb-3"><label class="form-label"><i class="fas fa-lock me-1 text-muted"></i>Password *</label><input type="password" name="password" class="form-control" required></div>
                        <div class="mb-3"><label class="form-label"><i class="fas fa-lock me-1 text-muted"></i>Confirm password *</label><input type="password" name="password_confirm" class="form-control" required></div>
                        <button type="submit" class="btn btn-primary w-100"><i class="fas fa-user-plus me-1"></i>Register</button>
                    </form>
                <?php endif; ?>
                <p class="small text-muted mt-3 mb-0"><i class="fas fa-sign-in-alt me-1"></i>Already have an account? <a href="login.php">Login</a>.</p>
            </div>
        </div>
    </div>
</div>
<?php require_once __DIR__ . '/includes/footer.php'; ?>
