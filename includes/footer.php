<?php
/**
 * Content Management System - Public Footer
 * Author: Molla Samser (Founder - RSK World)
 * Website: https://rskworld.in
 * Contact: help@rskworld.in | support@rskworld.in
 * Phone: +91 93305 39277
 * Address: Nutanhat, Mongolkote, Purba Burdwan, West Bengal, India - 713147
 * Year: 2026
 * © 2026 RSK World. All rights reserved.
 */
$footerSiteName = function_exists('get_option') ? get_option('blogname', SITE_NAME) : SITE_NAME;
$footerTagline = function_exists('get_option') ? get_option('blogdescription', '') : '';
?>
</main>
<footer class="bg-dark text-white py-4 mt-5">
    <div class="container">
        <div class="row">
            <div class="col-md-6">
                <h6><?php echo escape($footerSiteName); ?></h6>
                <p class="small mb-0"><?php echo $footerTagline ? escape($footerTagline) : 'Flexible CMS with dynamic content and user roles.'; ?> By RSK World.</p>
                <p class="small mb-0 mt-1"><a href="feed.php" class="text-white"><i class="fas fa-rss me-1"></i>RSS Feed</a></p>
            </div>
            <div class="col-md-6 text-md-end small">
                <p class="mb-1"><strong>Author:</strong> Molla Samser (Founder - RSK World)</p>
                <p class="mb-1"><a href="https://rskworld.in" class="text-white">rskworld.in</a> | <a href="mailto:help@rskworld.in" class="text-white">help@rskworld.in</a></p>
                <p class="mb-0">+91 93305 39277 | Nutanhat, Mongolkote, Purba Burdwan, WB - 713147</p>
                <p class="mb-0 mt-2">&copy; 2026 RSK World. All rights reserved.</p>
            </div>
        </div>
    </div>
</footer>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
<script src="assets/js/main.js"></script>
</body>
</html>
