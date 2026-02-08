<?php
/**
 * Content Management System - Public Login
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

$error = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $email = trim($_POST['email'] ?? '');
    $password = $_POST['password'] ?? '';
    if ($email && $password) {
        $pdo = getDbConnection();
        $stmt = $pdo->prepare("SELECT u.id, u.username, u.email, u.password, u.full_name, u.is_active, r.slug AS role_slug FROM users u JOIN roles r ON u.role_id = r.id WHERE u.email = ?");
        $stmt->execute([$email]);
        $user = $stmt->fetch();
        if ($user && $user['is_active'] && password_verify($password, $user['password'])) {
            $_SESSION['user_id'] = $user['id'];
            $_SESSION['username'] = $user['username'];
            $_SESSION['email'] = $user['email'];
            $_SESSION['full_name'] = $user['full_name'];
            $_SESSION['role_slug'] = $user['role_slug'];
            $pdo->prepare("UPDATE users SET last_login = NOW() WHERE id = ?")->execute([$user['id']]);
            header('Location: ' . ($_GET['redirect'] ?? 'admin/'));
            exit;
        }
    }
    $error = 'Invalid email or password.';
}
$pageTitle = 'Login - ' . SITE_NAME;
require_once __DIR__ . '/includes/header.php';
?>
<div class="row justify-content-center">
    <div class="col-md-5">
        <div class="card shadow">
            <div class="card-body p-4">
                <h4 class="card-title mb-4"><i class="fas fa-sign-in-alt me-2 text-primary"></i>Login</h4>
                <?php if ($error): ?><div class="alert alert-danger"><i class="fas fa-exclamation-circle me-1"></i><?php echo escape($error); ?></div><?php endif; ?>
                <form method="post">
                    <div class="mb-3">
                        <label class="form-label"><i class="fas fa-envelope me-1 text-muted"></i>Email</label>
                        <input type="email" name="email" class="form-control" placeholder="your@email.com" required>
                    </div>
                    <div class="mb-3">
                        <label class="form-label"><i class="fas fa-lock me-1 text-muted"></i>Password</label>
                        <input type="password" name="password" class="form-control" placeholder="••••••••" required>
                    </div>
                    <button type="submit" class="btn btn-primary w-100"><i class="fas fa-sign-in-alt me-1"></i>Login</button>
                </form>
                <div class="mt-4 p-3 bg-light rounded small">
                    <strong class="d-block mb-2"><i class="fas fa-info-circle me-1 text-info"></i>Demo credentials</strong>
                    <div class="mb-2">
                        <span class="badge bg-dark me-1">Admin</span>
                        <code>help@rskworld.in</code> / <code>password</code>
                    </div>
                    <div>
                        <span class="badge bg-secondary me-1">Demo</span>
                        <code>demo@example.com</code> / <code>password</code>
                    </div>
                </div>
                <p class="small text-muted mt-3 mb-0">
                    <i class="fas fa-user-plus me-1"></i><a href="register.php">Register</a> —
                    <i class="fas fa-cog me-1"></i><a href="admin/login.php">Admin login</a>
                </p>
            </div>
        </div>
    </div>
</div>
<?php require_once __DIR__ . '/includes/footer.php'; ?>
