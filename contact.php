<?php
/**
 * Content Management System - Contact Page
 * Author: Molla Samser (Founder - RSK World)
 * Website: https://rskworld.in
 * Contact: help@rskworld.in | support@rskworld.in
 * Phone: +91 93305 39277
 * Address: Nutanhat, Mongolkote, Purba Burdwan, West Bengal, India - 713147
 * Year: 2026
 * © 2026 RSK World. All rights reserved.
 */
$pageTitle = 'Contact - ' . (defined('SITE_NAME') ? SITE_NAME : 'CMS');
require_once __DIR__ . '/config/config.php';
require_once __DIR__ . '/includes/header.php';

$sent = false;
if ($_SERVER['REQUEST_METHOD'] === 'POST' && !empty(trim($_POST['message'] ?? ''))) {
    // In a full implementation you would send email or store in DB
    $sent = true;
}
?>
<h1 class="mb-4"><i class="fas fa-envelope me-2"></i>Contact</h1>
<?php if ($sent): ?>
<div class="alert alert-success"><i class="fas fa-check-circle me-1"></i>Thank you for your message. We will get back to you soon.</div>
<?php endif; ?>
<div class="row">
    <div class="col-md-6">
        <div class="card mb-4">
            <div class="card-body">
                <h5 class="card-title"><i class="fas fa-address-card me-1 text-primary"></i>RSK World – Project author</h5>
                <p class="mb-1"><i class="fas fa-user me-1 text-muted"></i><strong>Founder:</strong> Molla Samser</p>
                <p class="mb-1"><i class="fas fa-envelope me-1 text-muted"></i><strong>Email:</strong> <a href="mailto:help@rskworld.in">help@rskworld.in</a>, <a href="mailto:support@rskworld.in">support@rskworld.in</a></p>
                <p class="mb-1"><i class="fas fa-phone me-1 text-muted"></i><strong>Phone:</strong> +91 93305 39277</p>
                <p class="mb-0"><i class="fas fa-map-marker-alt me-1 text-muted"></i><strong>Address:</strong> Nutanhat, Mongolkote, Purba Burdwan, West Bengal, India – 713147</p>
                <p class="mt-2 small"><i class="fas fa-globe me-1"></i><a href="https://rskworld.in" target="_blank" rel="noopener">rskworld.in</a> | &copy; 2026 RSK World. All rights reserved.</p>
            </div>
        </div>
    </div>
    <div class="col-md-6">
        <div class="card">
            <div class="card-body">
                <h5 class="card-title"><i class="fas fa-paper-plane me-1 text-primary"></i>Send a message</h5>
                <form method="post">
                    <div class="mb-3"><label class="form-label"><i class="fas fa-user me-1 text-muted"></i>Your name</label><input type="text" name="name" class="form-control" value="<?php echo escape($_POST['name'] ?? ''); ?>"></div>
                    <div class="mb-3"><label class="form-label"><i class="fas fa-envelope me-1 text-muted"></i>Email</label><input type="email" name="email" class="form-control" required value="<?php echo escape($_POST['email'] ?? ''); ?>"></div>
                    <div class="mb-3"><label class="form-label"><i class="fas fa-comment-alt me-1 text-muted"></i>Message</label><textarea name="message" class="form-control" rows="4" required><?php echo escape($_POST['message'] ?? ''); ?></textarea></div>
                    <button type="submit" class="btn btn-primary"><i class="fas fa-paper-plane me-1"></i>Send</button>
                </form>
            </div>
        </div>
    </div>
</div>
<?php require_once __DIR__ . '/includes/footer.php'; ?>
