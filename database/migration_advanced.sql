-- Content Management System - Advanced Features Migration
-- Author: Molla Samser (Founder - RSK World)
-- Website: https://rskworld.in
-- Contact: help@rskworld.in | support@rskworld.in
-- Phone: +91 93305 39277
-- Address: Nutanhat, Mongolkote, Purba Burdwan, West Bengal, India - 713147
-- Year: 2026
-- © 2026 RSK World. All rights reserved.
-- Run this after schema.sql if you already have the base CMS installed.

USE sql8816516;

-- Activity log for dashboard and audit
CREATE TABLE IF NOT EXISTS activity_log (
    id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    user_id INT UNSIGNED NULL,
    action VARCHAR(80) NOT NULL,
    entity_type VARCHAR(50) NULL,
    entity_id INT UNSIGNED NULL,
    details TEXT NULL,
    ip_address VARCHAR(45) NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE SET NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Categories for content
CREATE TABLE IF NOT EXISTS categories (
    id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(100) NOT NULL,
    slug VARCHAR(100) NOT NULL UNIQUE,
    description TEXT,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Content <-> Categories (many-to-many)
CREATE TABLE IF NOT EXISTS content_categories (
    content_id INT UNSIGNED NOT NULL,
    category_id INT UNSIGNED NOT NULL,
    PRIMARY KEY (content_id, category_id),
    FOREIGN KEY (content_id) REFERENCES content(id) ON DELETE CASCADE,
    FOREIGN KEY (category_id) REFERENCES categories(id) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

INSERT IGNORE INTO categories (name, slug, description) VALUES
('Uncategorized', 'uncategorized', 'Default category'),
('News', 'news', 'News and updates'),
('Tutorials', 'tutorials', 'How-to and tutorials'),
('Projects', 'projects', 'Project updates');

CREATE INDEX idx_activity_created ON activity_log(created_at);
CREATE INDEX idx_activity_entity ON activity_log(entity_type, entity_id);
