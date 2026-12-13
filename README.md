# joemccaffery.com

Joe McCaffery's personal site on Bluehost (main domain).

## Athlete archive pages

Each folder in `pages/` is one page on the site: `pages/nolan` is joemccaffery.com/nolan, `pages/cody` is /cody, and `pages/brooks` is /brooks.

- `pages/<name>/stories.json` holds that athlete's stories, grouped by season. Add a story there and push. `"noindex": true` hides a page from search engines.
- `templates/archive.php` renders every page (PHP 8, no database). The deploy copies it into each folder as `index.php`.
- `.github/workflows/deploy.yml` uploads every `pages/<name>/` to `public_html/<name>` over SSH on each push to `main`.

The workflow needs these repository secrets: `SSH_HOST`, `SSH_USER`, `SSH_PRIVATE_KEY`, and `SSH_KEY_PASSPHRASE` if the key has one.
