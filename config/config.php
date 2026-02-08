<?php
/**
 * Content Management System - Main Configuration
 * Author: Molla Samser (Founder - RSK World)
 * Website: https://rskworld.in
 * Contact: help@rskworld.in | support@rskworld.in
 * Phone: +91 93305 39277
 * Address: Nutanhat, Mongolkote, Purba Burdwan, West Bengal, India - 713147
 * Year: 2026
 * © 2026 RSK World. All rights reserved.
 */

if (!defined('CMS_PATH')) {
    define('CMS_PATH', dirname(__DIR__) . DIRECTORY_SEPARATOR);
}

define('SITE_NAME', 'RSK World CMS');
define('SITE_URL', 'http://localhost/project/multi-language-projects/cms-system/cms-system');
define('ADMIN_EMAIL', 'help@rskworld.in');
define('SUPPORT_EMAIL', 'support@rskworld.in');
define('UPLOAD_PATH', CMS_PATH . 'uploads' . DIRECTORY_SEPARATOR);
define('MEDIA_PATH', CMS_PATH . 'uploads' . DIRECTORY_SEPARATOR . 'media' . DIRECTORY_SEPARATOR);
define('MAX_UPLOAD_SIZE', 5 * 1024 * 1024); // 5MB
define('ALLOWED_IMAGE_TYPES', ['image/jpeg', 'image/png', 'image/gif', 'image/webp']);
define('CONTENT_STATUS_DRAFT', 'draft');
define('CONTENT_STATUS_PENDING', 'pending');
define('CONTENT_STATUS_PUBLISHED', 'published');
define('CONTENT_STATUS_ARCHIVED', 'archived');
define('WORKFLOW_STEP_SUBMIT', 'submitted');
define('WORKFLOW_STEP_REVIEW', 'review');
define('WORKFLOW_STEP_APPROVED', 'approved');
define('WORKFLOW_STEP_REJECTED', 'rejected');
