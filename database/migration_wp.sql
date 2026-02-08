-- Content Management System - WordPress-like features (options, sticky, trash, menus)
-- Author: Molla Samser (Founder - RSK World)
-- Year: 2026

-- Site options (like wp_options)
CREATE TABLE IF NOT EXISTS options (
    id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    option_name VARCHAR(191) NOT NULL UNIQUE,
    option_value LONGTEXT,
    autoload VARCHAR(20) DEFAULT 'yes',
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at DATETIME NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Sticky posts (posts only)
ALTER TABLE content ADD COLUMN is_sticky TINYINT(1) DEFAULT 0 AFTER status;

-- Trash status (add to enum; run once - ignore error if already applied)
ALTER TABLE content MODIFY COLUMN status ENUM('draft','pending','published','archived','trash') DEFAULT 'draft';

-- Navigation menus
CREATE TABLE IF NOT EXISTS menus (
    id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(100) NOT NULL,
    slug VARCHAR(100) NOT NULL UNIQUE,
    description VARCHAR(255) DEFAULT NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at DATETIME NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE IF NOT EXISTS menu_items (
    id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    menu_id INT UNSIGNED NOT NULL,
    parent_id INT UNSIGNED DEFAULT 0,
    title VARCHAR(255) NOT NULL,
    url VARCHAR(500) NOT NULL,
    type VARCHAR(50) NOT NULL DEFAULT 'custom',
    object_id INT UNSIGNED DEFAULT NULL,
    position INT NOT NULL DEFAULT 0,
    target VARCHAR(20) DEFAULT '_self',
    css_class VARCHAR(100) DEFAULT NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (menu_id) REFERENCES menus(id) ON DELETE CASCADE,
    INDEX idx_menu_position (menu_id, position)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Seed default options
INSERT IGNORE INTO options (option_name, option_value, autoload) VALUES
('blogname', 'RSK World CMS', 'yes'),
('blogdescription', 'Flexible CMS with dynamic content, user roles, and workflow.', 'yes'),
('admin_email', 'help@rskworld.in', 'yes'),
('posts_per_page', '10', 'yes'),
('show_on_front', 'posts', 'yes'),
('page_on_front', '0', 'yes'),
('page_for_posts', '0', 'yes'),
('permalink_structure', '', 'yes'),
('default_role', 'author', 'yes');
