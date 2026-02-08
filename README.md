# Content Management System (CMS)

**Flexible CMS with dynamic content creation, user role management, media library, and workflow automation.**

---

## Author & Contact

- **Author:** Molla Samser (Founder - RSK World)
- **Website:** [https://rskworld.in](https://rskworld.in)
- **Email:** help@rskworld.in | support@rskworld.in
- **Phone:** +91 93305 39277
- **Address:** Nutanhat, Mongolkote, Purba Burdwan, West Bengal, India - 713147
- **Year:** 2026  
- **© 2026 RSK World. All rights reserved.**

---

## Features

- **Dynamic content creation** – Pages, posts, and articles with slug, excerpt, body, and meta fields
- **User role management** – Administrator, Editor, Author, Contributor
- **Media library** – Upload images (JPG, PNG, GIF, WebP), max 5MB; copy URL, lightbox preview
- **Workflow automation** – Submit for review, approve/reject with comments and log
- **Content management** – Draft, pending, published, archived; **scheduled publish** (date/time); **categories** (many-to-many)
- **Activity log** – Dashboard audit trail (create, update, bulk actions, media upload)
- **Bulk actions** – Publish, move to draft, archive, or delete multiple items
- **Duplicate content** – One-click copy with categories
- **Full-text search** – Public search across title, excerpt, and body
- **System architecture** – PHP, MySQL, Bootstrap 5, PDO, session-based auth

---

## UI/UX libraries (admin & frontend)

- **Bootstrap 5** – Layout and components
- **Summernote** – WYSIWYG rich text editor for content body
- **Chart.js** – Dashboard charts (content by type, by status)
- **DataTables** – Sortable, searchable content list with pagination
- **Flatpickr** – Date/time picker for scheduled publish
- **Toastr** – Toast notifications (saved, deleted, bulk, upload)
- **Font Awesome 6** – Icons

---

## Technologies

- PHP 7.4+
- MySQL 5.7+ / MariaDB
- Bootstrap 5, jQuery (for Summernote/DataTables)
- Font Awesome 6
- PDO, password_hash, sessions

---

## Installation

1. **Clone or extract** the project into your web root:
   ```bash
   git clone https://github.com/rskworld/cms-system.git
   ```

2. **Configure database:** Copy `config/database.example.php` to `config/database.php`, then set `$db_host`, `$db_name`, `$db_user`, `$db_pass` for your MySQL.

3. **Run the setup page** (recommended):
   - Open **`setup.php`** in your browser (e.g. `http://yoursite/cms-system/setup.php`).
   - Check that the connection to the database is OK.
   - Click **Run full schema (schema.sql)** to create all tables and seed data.
   - If you already had the base CMS installed, click **Run migration (migration_advanced.sql)** to add activity_log and categories.
   - After installation, delete or protect `setup.php` for security.

   Alternatively, import manually:
   ```bash
   mysql -h HOST -u USER -p DATABASE < database/schema.sql
   ```
   Or run `database/schema.sql` in phpMyAdmin.

4. **Configure site** in `config/config.php` (optional):
   - Update `SITE_URL` and `SITE_NAME` if needed.

5. **Create uploads directory** (if not present):
   - Ensure `uploads/media/` exists and is writable by the web server.

6. **Default admin login:**
   - **Email:** help@rskworld.in  
   - **Password:** password  
   (Change after first login in production.)

---

## Project Structure

```
cms-system/
├── config/
│   ├── config.php      # Site and app constants
│   └── database.php    # PDO connection
├── database/
│   ├── schema.sql     # Full schema (roles, users, content_types, media, content, workflow_log, activity_log, categories, content_categories)
│   └── migration_advanced.sql  # Optional: add activity_log + categories to existing DB
├── includes/
│   ├── auth.php       # Session, requireLogin, requireAdmin, canEditContent, etc.
│   ├── functions.php  # slugify, getContentBySlug, getPublishedContent, getMediaById, workflow helpers
│   ├── header.php     # Public header + nav
│   └── footer.php     # Public footer with RSK World credits
├── admin/
│   ├── includes/
│   │   ├── admin_header.php
│   │   └── admin_footer.php
│   ├── index.php      # Dashboard
│   ├── content.php    # Content list
│   ├── content-edit.php # Add/Edit content
│   ├── media.php      # Media library upload + list
│   ├── workflow.php   # Pending approval, approve/reject, log
│   ├── users.php      # User list (admin only)
│   ├── login.php      # Admin login
│   └── logout.php
├── assets/
│   ├── css/style.css
│   └── js/main.js
├── uploads/
│   ├── media/         # Uploaded images
│   └── index.php      # Block directory listing
├── index.php          # Homepage
├── posts.php          # Posts listing
├── pages.php          # Pages listing
├── single.php         # Single post/page by type & slug
├── login.php          # Public login
├── register.php       # Registration
├── logout.php
├── contact.php        # Contact page with RSK World details
└── README.md
```

---

## Usage

- **Public:** Open the site URL; browse Home, Posts, Pages, Contact. Login/Register for front-end login; use **Admin** link or go to `/admin/` for the dashboard.
- **Admin:** Dashboard shows counts and recent content. **Content** → Add/Edit content (draft/pending/published). **Media Library** → Upload images. **Workflow** → Approve or reject pending content. **Users** (admin only) → View users.

---

## Documentation

| Document | Description |
| -------- | ----------- |
| [RELEASE_NOTES.md](RELEASE_NOTES.md) | Version features and installation |
| [CHANGELOG.md](CHANGELOG.md) | Version history and changes |
| [SECURITY.md](SECURITY.md) | Security policy and reporting vulnerabilities |
| [CONTRIBUTING.md](CONTRIBUTING.md) | How to contribute (fork, PR, style) |
| [CODE_OF_CONDUCT.md](CODE_OF_CONDUCT.md) | Community guidelines |
| [PUSH_AND_RELEASE.md](PUSH_AND_RELEASE.md) | Push to GitHub and create a release |

---

## License & Credits

- **RSK World** – [https://rskworld.in](https://rskworld.in)  
- **Molla Samser** – Founder  
- **Contact:** help@rskworld.in | support@rskworld.in | +91 93305 39277  
- **© 2026 RSK World. All rights reserved.**

This project is for learning PHP CMS development, content management, and system architecture.
