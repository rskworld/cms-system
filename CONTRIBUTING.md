# Contributing to RSK World CMS

Thank you for your interest in contributing. We welcome contributions from the community.

**Project:** [github.com/rskworld/cms-system](https://github.com/rskworld/cms-system)  
**Website:** [rskworld.in](https://rskworld.in)

---

## How to Contribute

### 1. Fork and clone

- Fork the repository on GitHub.
- Clone your fork locally:
  ```bash
  git clone https://github.com/YOUR_USERNAME/cms-system.git
  cd cms-system
  ```

### 2. Set up the project

- Copy `config/database.example.php` to `config/database.php` and set your database credentials.
- Run `setup.php` in the browser (or import `database/schema.sql` and migrations) so you have a working install.

### 3. Create a branch

- Create a branch for your change (use a short, descriptive name):
  ```bash
  git checkout -b fix/issue-description
  git checkout -b feature/new-feature-name
  ```

### 4. Make your changes

- Write clear, readable code consistent with the existing style (PHP, HTML, CSS, JS).
- Comment non-obvious logic where helpful.
- Test your changes (manual or automated if you add tests).

### 5. Commit

- Use clear commit messages, e.g.:
  - `Fix: prevent XSS in comment form`
  - `Add: optional RSS item count in feed`
- Avoid committing `config/database.php` or other secrets (see `.gitignore`).

### 6. Push and open a Pull Request

- Push your branch to your fork:
  ```bash
  git push origin fix/issue-description
  ```
- On GitHub, open a **Pull Request** against the `main` branch of `rskworld/cms-system`.
- In the PR description, explain what changed and why; reference any related issues.

---

## Code and style

- **PHP:** PSR-12–style formatting is appreciated (indentation, braces, naming). Use `escape()` or equivalent when outputting user/content data to avoid XSS.
- **SQL:** Use PDO prepared statements; avoid raw user input in queries.
- **Front-end:** The project uses Bootstrap 5 and plain JS; keep markup and scripts consistent with existing pages.
- **Files:** Use UTF-8. Keep line length reasonable (e.g. under 120 characters where practical).

---

## Reporting bugs or suggesting features

- **Bugs:** Open a [GitHub Issue](https://github.com/rskworld/cms-system/issues) with a clear title and steps to reproduce.
- **Features:** Open an issue with the label or title like “enhancement” or “feature request” and describe the use case.
- **Security issues:** Do **not** report in public issues. See [SECURITY.md](SECURITY.md).

---

## Questions

- **Email:** help@rskworld.in | support@rskworld.in  
- **Website:** [rskworld.in](https://rskworld.in)

Thank you for contributing.  
**© 2026 RSK World. All rights reserved.**
