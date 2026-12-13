# joemccaffery.com

Joe McCaffery's personal site on Bluehost (main domain).

## /nolan

`nolan/` is an archive of news coverage of Nolan McCaffery's pitching career, from the Missoula Mavericks to the University of Jamestown.

- `nolan/stories.json` holds the stories, grouped by season. Add a story there and push.
- `nolan/index.php` renders the page from that file (PHP 8, no database).
- `.github/workflows/deploy.yml` uploads `nolan/` to `public_html/nolan` over SSH on every push to `main`.

The workflow needs these repository secrets, the same values as Griz Fan News: `SSH_HOST`, `SSH_USER`, `SSH_PRIVATE_KEY`, and `SSH_PORT` / `SSH_KEY_PASSPHRASE` if you use them.
