# RSK World CMS – Release Notes

**Repository:** [github.com/rskworld/cms-system](https://github.com/rskworld/cms-system)  
**Website:** [rskworld.in](https://rskworld.in)

---

## v1.0.0 (2026)

### Overview

Full-featured PHP Content Management System with WordPress-like options, roles, workflow, media, menus, and full-site customization. Built by **Molla Samser (RSK World)**.

### Features

- **Content:** Posts, pages, articles with WYSIWYG editor, featured image, excerpt, SEO meta, slug, categories & tags
- **Sticky posts** and **trash** (restore/delete)
- **Workflow:** Draft → Pending → Published/Archived; workflow log and activity log
- **Revisions:** Save and restore content revisions
- **Preview:** Draft preview via secure token link
- **Media library:** Upload images with alt/caption; used as featured images
- **Comments:** Threaded comments with moderation (pending/approved/spam)
- **Users & roles:** Admin, Editor, Author, Contributor; user management (admin)
- **Settings:** General (site title, tagline, admin email), Reading (posts per page, static homepage, homepage/post page selection)
- **Customize:** Full site control – header/footer/body/button colors, typography, container width, navbar style
- **Menus:** Custom navigation menus; drag-and-drop reorder; assign primary menu to header
- **RSS feed:** `feed.php` for posts
- **Breadcrumbs,** **author box,** **sidebar widgets** (Recent Posts, Categories, Tags, RSS)
- **Dark / light theme** toggle (persists in localStorage)
- **Admin bar** (sticky) when admin is logged in on frontend
- **Demo credentials** on login: Admin `help@rskworld.in` / `password`, Demo `demo@example.com` / `password`

### Requirements

- PHP 7.4+
- MySQL 5.7+ (or MariaDB)
- Web server (Apache/Nginx) with PHP

### Installation

1. Clone: `git clone https://github.com/rskworld/cms-system.git`
2. Copy `config/database.example.php` to `config/database.php` and set your database credentials.
3. Run **Setup** (`/setup.php`): execute schema + migration_advanced + migration_v2 + migration_wp.
4. (Optional) Delete or protect `setup.php` after installation.
5. Log in at `/admin/login.php` with the demo admin or create users.

### Database migrations

- `database/schema.sql` – Core tables, roles, content types, default admin/demo user
- `database/migration_advanced.sql` – Additional structures
- `database/migration_v2.sql` – Tags, comments, revisions, preview token, demo user
- `database/migration_wp.sql` – Options, sticky posts, trash, menus

### License & contact

© 2026 RSK World. All rights reserved.  
Contact: help@rskworld.in | support@rskworld.in | [rskworld.in](https://rskworld.in)
