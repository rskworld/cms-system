# Push to GitHub & Create Release

Your repo is ready: **initial commit** and **tag v1.0.0** are created locally.  
Run these from the project folder when your connection/auth are working.

---

## 1. Push main branch

```bash
cd c:\laragon\www\project\multi-language-projects\cms-system\cms-system
git push -u origin main
```

If GitHub asks for credentials:
- **Username:** your GitHub username
- **Password:** use a **Personal Access Token** (not your account password)  
  Create one: GitHub → Settings → Developer settings → Personal access tokens → Generate new token (with `repo` scope).

---

## 2. Push the tag

```bash
git push origin v1.0.0
```

---

## 3. Create a GitHub Release (with release notes)

1. Open **https://github.com/rskworld/cms-system**
2. Click **Releases** → **Create a new release**
3. **Choose a tag:** `v1.0.0`
4. **Release title:** `v1.0.0 - RSK World CMS`
5. **Description:** Copy from `RELEASE_NOTES.md` (or paste the content below).
6. Click **Publish release**.

**Suggested release description** (copy-paste):

```markdown
# RSK World CMS v1.0.0

**Website:** [rskworld.in](https://rskworld.in)

Full-featured PHP CMS with WordPress-like options: content (posts/pages), sticky posts, trash, workflow, revisions, preview, media library, comments, users & roles, Settings, **full-site Customize** (header/footer/colors/typography), **custom menus** (drag-and-drop), RSS, breadcrumbs, author box, sidebar widgets, **dark/light theme**, admin bar.

**Install:** Clone → copy `config/database.example.php` to `config/database.php` → run `setup.php` (schema + migrations).  
See [RELEASE_NOTES.md](https://github.com/rskworld/cms-system/blob/main/RELEASE_NOTES.md) for full features and install steps.

© 2026 RSK World. All rights reserved.
```

---

## One-line push (branch + tag)

```bash
git push -u origin main && git push origin v1.0.0
```
