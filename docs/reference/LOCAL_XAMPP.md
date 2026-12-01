# Running locally on XAMPP (Windows)

## 1. Requirements

| Tool | Needed | On the build PC (1 Dec 2026) |
|---|---|---|
| PHP (`C:\xampp\php`) | 8.2 or newer | 8.5.12 |
| MariaDB (XAMPP) | running on 127.0.0.1:3306 | 10.11.16 |
| Composer | 2.x | 2.11.2 |
| Node | 20.19 or newer | 26.13.1 |

Check with `php -v`. In `C:\xampp\php\php.ini` these extensions must be enabled (remove the leading `;`, then restart Apache): `mbstring`, `openssl`, `pdo_mysql`, `fileinfo`, `curl`, `gd`, `intl`, `zip`. `exif` is recommended. Verify with `php -m`. The tests also need `pdo_sqlite`.

## 2. Database

Start MySQL in the XAMPP Control Panel. In phpMyAdmin (http://localhost/phpmyadmin) create a database named `dream_trips_scotland` with collation `utf8mb4_unicode_ci`, or run:

```bash
C:\xampp\mysql\bin\mysql.exe -u root -e "CREATE DATABASE dream_trips_scotland CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;"
```

`.env.example` uses the XAMPP defaults (user `root`, empty password). To use a separate user instead:

```sql
CREATE USER 'dreamtrips'@'localhost' IDENTIFIED BY 'choose-a-password';
GRANT ALL PRIVILEGES ON dream_trips_scotland.* TO 'dreamtrips'@'localhost';
```

Then set `DB_USERNAME` and `DB_PASSWORD` in `.env`.

## 3. Install

```bash
composer install
composer setup
```

`composer setup` does the following, and can also be run step by step:

```bash
copy .env.example .env          # if .env does not exist
php artisan key:generate        # if APP_KEY is empty
php artisan migrate --seed      # tables and starting content (about 1-2 minutes)
php artisan storage:link
npm install
npm run build
```

To create the first admin account, set `ADMIN_SEED_EMAIL` and `ADMIN_SEED_PASSWORD` in `.env` before seeding, or run `php artisan admin:create you@example.com` afterwards. Sign in at http://127.0.0.1:8000/admin.

After pulling changes into an existing copy run `composer install`, `npm install`, `php artisan migrate` and `npm run build`.

## 4. View the site

**a. Built-in server**

```bash
php artisan serve
```

Open http://127.0.0.1:8000. Run `npm run dev` in a second terminal for live editing.

If `artisan serve` fails on Windows:

```bash
php -S 127.0.0.1:8000 -t public server.php
```

**b. Apache virtual host** (`dreamtrips.test`). These entries are provided but were not applied or tested on the build PC.

`C:\xampp\apache\conf\extra\httpd-vhosts.conf`:

```apache
<VirtualHost *:80>
    ServerName localhost
    DocumentRoot "C:/xampp/htdocs"
</VirtualHost>

<VirtualHost *:80>
    ServerName dreamtrips.test
    DocumentRoot "C:/AI Websites/dream-trips-scotland/public"
    <Directory "C:/AI Websites/dream-trips-scotland/public">
        AllowOverride All
        Require all granted
    </Directory>
</VirtualHost>
```

`C:\Windows\System32\drivers\etc\hosts` (edit as Administrator):

```
127.0.0.1 dreamtrips.test
```

Set `APP_URL=http://dreamtrips.test` in `.env`, run `php artisan config:clear`, and restart Apache.

## 5. Local services

| Service | Local setting |
|---|---|
| Mail | `MAIL_MAILER=log`: messages go to `storage/logs/laravel.log`. For a mail inbox use Mailpit: `MAIL_MAILER=smtp`, host `127.0.0.1`, port `1025`. |
| reCAPTCHA | `.env.example` holds Google's published test keys, which pass every submission. The check needs an internet connection. |
| Queue | `QUEUE_CONNECTION=sync`: no worker needed. For retries see DEPLOYMENT.md. |

## 6. Missing images

Copy the old site's `wp-content/uploads` contents into `storage/app/import/uploads` (so that, for example, `storage/app/import/uploads/2025/05/...` exists), then:

```bash
php artisan media:import          # fills placeholders
php artisan media:import --list   # shows what is still missing
```

## 7. Troubleshooting

| Problem | Fix |
|---|---|
| Apache will not start: port 80 in use | Stop the other program (often IIS or another web server) or change `Listen 80`. `php artisan serve` does not need Apache. |
| "could not find driver" or a missing function | Enable the extension in `php.ini` and restart. |
| Images broken | Run `php artisan storage:link`. If `public/storage` points to an old folder, delete it first. |
| Permission errors in `storage` | Make sure your Windows user can write to `storage` and `bootstrap/cache`; pause antivirus scanning of the folder if files are locked. |
| 419 Page Expired on a form | Reload the page; check `APP_URL` matches the address you use, then `php artisan config:clear`. |
| Unstyled page | Run `npm run build`, or keep `npm run dev` running. Delete `public/hot` if the dev server is stopped. |
| "An Application Control policy has blocked this file" | Windows Smart App Control is blocking a native Node file. The project already uses Rollup's WebAssembly build; run `npm install` again so the override applies. |
| Seeding runs out of memory | Raise `memory_limit` in `php.ini` to `512M`. |
| Forms say they are unavailable or reject the robot check | Check the reCAPTCHA keys, the internet connection and `storage/logs/laravel.log`. If PHP reports a certificate error, set `curl.cainfo` in `php.ini` to XAMPP's `curl-ca-bundle.crt`. |
