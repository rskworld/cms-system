# Security Policy

**RSK World CMS** · [rskworld.in](https://rskworld.in)

---

## Supported Versions

| Version | Supported          |
| ------- | ------------------ |
| 1.0.x   | :white_check_mark: |
| < 1.0   | :x:                |

---

## Reporting a Vulnerability

We take security seriously. If you discover a vulnerability, please report it responsibly.

**Do not** open a public GitHub issue for security-sensitive bugs.

**Instead:**

1. **Email:** [help@rskworld.in](mailto:help@rskworld.in) or [support@rskworld.in](mailto:support@rskworld.in)  
   Subject: `[SECURITY] RSK World CMS - brief description`

2. **Include (if possible):**
   - Description of the vulnerability
   - Steps to reproduce
   - Affected version
   - Suggested fix (optional)

3. **Response:** We aim to acknowledge within 48 hours and will keep you updated on progress and any fix/release.

4. **Disclosure:** We prefer coordinated disclosure. Please allow time for a patch before public disclosure.

---

## Security Best Practices (Deploying This CMS)

- **Database:** Never commit `config/database.php` with real credentials. Use `config/database.example.php` as a template and keep `database.php` in `.gitignore`.
- **Setup:** Delete or restrict access to `setup.php` after installation (e.g. remove file or protect via .htaccess / server config).
- **Admin URL:** Consider renaming or protecting the `/admin/` path (e.g. HTTP auth or IP allowlist) in production.
- **HTTPS:** Use HTTPS in production for login, admin, and all pages.
- **Sessions:** Ensure `session.cookie_httponly` and `session.cookie_secure` (when on HTTPS) are enabled in PHP.
- **Passwords:** Default demo credentials (e.g. `help@rskworld.in` / `password`) must be changed before production.
- **Uploads:** Keep `uploads/media/` writable only as needed; validate file types and size (the app limits image types and 5MB).
- **Updates:** Watch this repository for security-related releases and update when advised.

---

## Contact

- **RSK World:** [https://rskworld.in](https://rskworld.in)  
- **Email:** help@rskworld.in | support@rskworld.in  
- **© 2026 RSK World. All rights reserved.**
