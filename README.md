# USA '24 Travel Site

This repo contains two versions of the project:

- `docs/` is the static GitHub Pages build. Open `docs/index.html`, or configure GitHub Pages to serve from the `/docs` folder on the main branch.
- `backend/` is a preserved snapshot of the original PHP-backed site, including the PHP endpoints, per-day content folders, tracker files, uploads/data layout, and admin/update code.

GitHub Pages does not execute PHP, so the live hosted version is generated as static HTML/CSS/JS while the backend source remains available for review.

## Rebuild the static site

```bash
node tools/build-static-site.js
```

The generator reads the current `days/`, `global/`, `tracker/`, PHP-era assets, and text files, then rebuilds `docs/` and refreshes the `backend/` snapshot.