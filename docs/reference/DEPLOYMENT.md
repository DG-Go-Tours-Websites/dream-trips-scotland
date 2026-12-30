# Deployment (Hostinger shared hosting)

Preview server: https://hushed-slategray-stork-91.hostingersite.com (hidden from search engines). First published 1 December 2026.

The hosting account holds other websites. Only touch this site's folders. Never commit passwords, keys or `.env`.

## Layout on the server

| Path (under the home folder) | Holds |
|---|---|
| `apps/dream-trips-scotland/` | The application, `.env`, uploaded images. Not web accessible. |
| `domains/<domain>/public_html/` | `index.php`, `.htaccess`, built assets, icons and a `storage` link |

Server PHP: `/opt/alt/php83/usr/bin/php` (keep the site on PHP 8.3 in hPanel), written `php83` below. Node is not available, so assets are built on your PC. Packages are locked to run on PHP 8.2 or newer (`config.platform` in `composer.json`).

## Signing in without typing the password

In hPanel **Advanced > SSH Access**, add a public key (for example the contents of `~/.ssh/dts_deploy.pub`), then tell SSH to use it by adding to `~/.ssh/config`:

```
Host YOUR_SERVER_IP
    Port 65002
    IdentityFile ~/.ssh/dts_deploy
```

Without a key, SSH asks for the password twice per publish.

## Publish an update

From Git Bash in the project folder:

```bash
DEPLOY_HOST=USER@SERVER_IP DEPLOY_PORT=65002 DEPLOY_DOMAIN=hushed-slategray-stork-91.hostingersite.com \
  bash deploy/hostinger/deploy.sh
```

The script builds the assets, uploads the project (never `.env`, `vendor` or `node_modules`), installs PHP packages, runs new migrations, publishes the web files and rebuilds the caches. It uploads your working files, including uncommitted changes.

It does not change existing database content, and it does not delete files from the application folder that you removed locally; delete those by hand if needed.

## Rebuilding the preview database

Only for a site with no real content: this **erases the whole database**, including enquiries, admin accounts and admin edits.

```bash
cd ~/apps/dream-trips-scotland && php83 artisan migrate:fresh --seed --force
```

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
4. Create an admin account (asks for a password of 12 characters or more):

   ```bash
   cd ~/apps/dream-trips-scotland && php83 artisan admin:create you@example.com
   ```

   The same command resets a forgotten password.

The script stops if `public_html` already holds a different site. Hostinger's placeholder page is moved to `storage/app/`.

## After changing `.env`

```bash
cd ~/apps/dream-trips-scotland && php83 artisan config:cache
```

Changing `SITE_NOINDEX` also needs a fresh publish, which rewrites `.htaccess`.

Built files (`build/assets`) have a hash in their names, so a publish also puts `deploy/hostinger/build-assets.htaccess` in that folder as `.htaccess`: every file there is cached for a year with `immutable`. The main `.htaccess` also lists `application/x-javascript` for a year as a fallback. After a change, check one CSS, one JavaScript and one font file with `curl -sI` and look for `Cache-Control: public, max-age=31536000, immutable`; Hostinger's content network sits in front and could alter it.

## Email

Set the SMTP values in `.env` (see [FORMS_AND_TRACKING.md](FORMS_AND_TRACKING.md#email)), then `config:cache` and send a test enquiry. Until then emails only go to the log.

## Queue (retries for email and GoHighLevel)

With `QUEUE_CONNECTION=sync` no setup is needed, but failures are not retried. For retries:

1. Set `QUEUE_CONNECTION=database` in `.env`, then `config:cache`.
2. In hPanel **Advanced > Cron Jobs** add a job for every minute (replace `USER`):

   ```
   /opt/alt/php83/usr/bin/php /home/USER/apps/dream-trips-scotland/artisan queue:work --stop-when-empty --max-time=55
   ```

3. Send a test enquiry and check it arrives within a minute or two.

Do not switch to `database` without the cron job: nothing would be sent.

## Emptying the Trash (cron job)

Trash items older than 60 days are removed by a daily task. In hPanel add one cron job, every minute:

```
/opt/alt/php83/usr/bin/php /home/USER/apps/dream-trips-scotland/artisan schedule:run
```

Without it nothing is removed automatically. To run it by hand: `php artisan trash:purge`.

## GoHighLevel (GHL Integration tab)

See [GHL_INTEGRATION.md](GHL_INTEGRATION.md).

## Missing images

Upload the old site's uploads folder to `storage/app/import/uploads` inside the application folder, then run `php83 artisan media:import`.

## Before going live

- [ ] Live reCAPTCHA keys (reCAPTCHA tab), with "Use reCAPTCHA on my forms" ticked, a mail service, notification addresses.
- [ ] Security tab: alert email, your office IP in the allowlist, optionally an AbuseIPDB key and a secret sign-in address; two-step set up for every admin. Check what address the server sees for visitors; if the host uses a proxy, set `TRUSTED_PROXIES` in `.env` (`*` or a comma list) so lockouts use the visitor's address, not the proxy's.
- [ ] Google Tag Manager ID and a tested conversion.
- [ ] Clear [CONTENT_TO_CONFIRM.md](CONTENT_TO_CONFIRM.md); legal review.
- [ ] `APP_URL` set to the real domain and `SITE_NOINDEX=false`, then publish.
- [ ] The checks in [SEO_CHECKLIST.md](SEO_CHECKLIST.md).
- [ ] Database and `storage/app/public` backups switched on in hPanel.
