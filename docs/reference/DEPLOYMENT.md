# Deployment (Hostinger shared hosting)

Preview server: https://hushed-slategray-stork-91.hostingersite.com (hidden from search engines). First published 1 December 2026.

The hosting account holds other websites. Only touch this site's folders.

## Layout on the server

| Path (under the home folder) | Holds |
|---|---|
| `apps/dream-trips-scotland/` | The application, `.env`, uploaded images. Not web accessible. |
| `domains/<domain>/public_html/` | `index.php`, `.htaccess`, built assets, icons and a `storage` link |

Server PHP: `/opt/alt/php83/usr/bin/php` (keep the site on PHP 8.3 in hPanel). Node is not available, so assets are built on your PC. Packages are locked to run on PHP 8.2 or newer (`config.platform` in `composer.json`).

## Publish an update

From Git Bash in the project folder. SSH details are in hPanel under **Advanced > SSH Access**. The password is asked for twice.

```bash
DEPLOY_HOST=USER@SERVER_IP DEPLOY_PORT=65002 DEPLOY_DOMAIN=hushed-slategray-stork-91.hostingersite.com \
  bash deploy/hostinger/deploy.sh
```

The script builds the assets, uploads the project (never `.env`, `vendor` or `node_modules`), installs PHP packages, runs new migrations, publishes the web files and rebuilds the caches. It uploads your working files, including uncommitted changes.

It does not change existing database content. It also does not delete files from the application folder that you have removed locally; delete those by hand if needed.

### One-time reset for the page build

The preview database was filled when only the home page existed. Publishing the full site adds the new pages only after the database is rebuilt, which **erases everything in it** (at present only starting content). After publishing, run over SSH:

```bash
cd ~/apps/dream-trips-scotland && /opt/alt/php83/usr/bin/php artisan migrate:fresh --seed --force
```

Never do this once staff have edited content or enquiries are being saved.

## First-time setup on a new site

1. In hPanel create a MySQL database and user, set PHP 8.3 and turn on SSL.
2. Over SSH create `~/apps/dream-trips-scotland/.env` from `.env.example`, then `chmod 600 .env`. Set:

   | Setting | Value |
   |---|---|
   | `APP_ENV` / `APP_DEBUG` | `production` / `false` |
   | `APP_URL` | `https://your-domain` |
   | `SITE_NOINDEX` | `true` for a preview, `false` for the live site |
   | `DB_HOST` | `localhost` |
   | `DB_DATABASE`, `DB_USERNAME`, `DB_PASSWORD` | from hPanel (quote the password) |
   | `SESSION_SECURE_COOKIE` | `true` |
   | `LOG_STACK` / `LOG_LEVEL` | `daily` / `warning` |

3. Run the publish command with `--seed` added at the end.

The script stops if `public_html` already holds a different site. Hostinger's placeholder page is moved to `storage/app/`.

## After changing `.env`

```bash
cd ~/apps/dream-trips-scotland && /opt/alt/php83/usr/bin/php artisan config:cache
```

Changing `SITE_NOINDEX` also needs a fresh publish, which rewrites `.htaccess`.

## Missing images

Upload the old site's uploads folder to `storage/app/import/uploads` inside the application folder, then run `/opt/alt/php83/usr/bin/php artisan media:import`.

## Queue and scheduler

Not needed yet: `QUEUE_CONNECTION=sync` and there are no scheduled tasks. When enquiry sending is built, switch to the database queue and add an hPanel cron job (steps to be added then).

## Before going live

- Working forms, live reCAPTCHA keys and a real mail service.
- Clear [CONTENT_TO_CONFIRM.md](CONTENT_TO_CONFIRM.md).
- Set `APP_URL` to the real domain and `SITE_NOINDEX=false`, then publish.
- The checks in SEO_CHECKLIST.md (to be written).
