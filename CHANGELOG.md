# Changelog

All notable changes to **RSK World CMS** are documented here.

**Repository:** [github.com/rskworld/cms-system](https://github.com/rskworld/cms-system) · **Website:** [rskworld.in](https://rskworld.in)

---

## [1.0.0] - 2026

### Added

- **Content:** Posts, pages, articles with WYSIWYG (Summernote), featured image, excerpt, SEO meta, slug, categories and tags.
- **Sticky posts** and **trash** (move to trash, restore, delete permanently).
- **Workflow:** Draft → Pending → Published/Archived; workflow log and activity log.
- **Revisions:** Save and restore content revisions.
- **Preview:** Draft preview via secure token link.
- **Media library:** Upload images (JPG, PNG, GIF, WebP), alt/caption, featured image support.
- **Comments:** Threaded comments with moderation (pending/approved/spam).
- **Users and roles:** Admin, Editor, Author, Contributor; user management (admin only).
- **Settings:** General (site title, tagline, admin email), Reading (posts per page, static homepage, page for posts).
- **Customize:** Full-site control — header/footer/body/button colors, typography, container width, navbar style.
- **Menus:** Custom navigation menus; drag-and-drop reorder; assign primary menu to header.
- **RSS feed:** `feed.php` for posts.
- **Front-end:** Breadcrumbs, author box, sidebar widgets (Recent Posts, Categories, Tags, RSS), category and tag archives.
- **Dark / light theme** toggle with persistence (localStorage).
- **Admin bar** (sticky) on front-end when admin is logged in.
- **Demo credentials** on login (Admin and Demo user).
- **Documentation:** README, RELEASE_NOTES, SECURITY, CONTRIBUTING, CODE_OF_CONDUCT, CHANGELOG, PUSH_AND_RELEASE.

### Security

- Database credentials kept out of repo via `config/database.example.php` and `.gitignore` for `config/database.php`.
- Prepared statements used for database queries; output escaped to reduce XSS risk.

### Technical

- PHP 7.4+, MySQL 5.7+ / MariaDB, PDO, Bootstrap 5, jQuery, Summernote, Chart.js, DataTables, Flatpickr, Toastr, Font Awesome 6.
- Migrations: `schema.sql`, `migration_advanced.sql`, `migration_v2.sql`, `migration_wp.sql`.

---

## Version format

We use [Semantic Versioning](https://semver.org/): `MAJOR.MINOR.PATCH`.  
- **MAJOR:** Incompatible API or behaviour changes.  
- **MINOR:** New features, backward compatible.  
- **PATCH:** Bug fixes, backward compatible.

---

**© 2026 RSK World. All rights reserved.**
