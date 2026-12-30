#!/usr/bin/env bash
# Runs ON THE SERVER after deploy.sh has uploaded the code.
# Usage: remote.sh <domain> [--seed]
set -euo pipefail

DOMAIN="$1"
APP="$HOME/apps/dream-trips-scotland"
WEB="$HOME/domains/$DOMAIN/public_html"
PHP=/opt/alt/php83/usr/bin/php

[ -d "$WEB" ] || { echo "No such web folder: $WEB"; exit 1; }
cd "$APP"
[ -f .env ] || { echo "Create $APP/.env first (see docs/reference/DEPLOYMENT.md)."; exit 1; }

# Refuse to publish over a different site.
if [ -e "$WEB/wp-config.php" ] || { [ -e "$WEB/index.php" ] && ! grep -q 'apps/dream-trips-scotland' "$WEB/index.php"; }; then
    echo "$WEB already holds another site. Nothing was changed there."
    exit 1
fi

mkdir -p storage/app/public storage/framework/{cache/data,sessions,views} storage/logs bootstrap/cache

"$PHP" /usr/local/bin/composer2 install --no-dev --optimize-autoloader --no-interaction --no-progress
grep -q '^APP_KEY=base64:' .env || "$PHP" artisan key:generate --force
"$PHP" artisan config:clear
"$PHP" artisan migrate --force
if [ "${2:-}" = "--seed" ]; then
    "$PHP" artisan db:seed --force
fi

# Publish the web files. Hostinger's placeholder page is kept as a backup.
if [ -f "$WEB/default.php" ]; then
    mv "$WEB/default.php" "$APP/storage/app/hostinger-default.php.bak"
fi
rsync -a --delete public/build/ "$WEB/build/"
# Built files are named by hash, so they are cached for a year (the sync above would delete this file).
cp deploy/hostinger/build-assets.htaccess "$WEB/build/assets/.htaccess"
rsync -a public/images/ "$WEB/images/"
cp public/favicon.png "$WEB/favicon.png"
cp deploy/hostinger/index.php "$WEB/index.php"
cp public/.htaccess "$WEB/.htaccess"
if grep -qi '^SITE_NOINDEX=true' .env; then
    # Images and other files served without PHP are hidden from search engines too.
    printf '\n<IfModule mod_headers.c>\n    Header set X-Robots-Tag "noindex, nofollow"\n</IfModule>\n' >> "$WEB/.htaccess"
fi
# PHP's symlink() is disabled on this host, so the link is made by the shell.
[ -e "$WEB/storage" ] || ln -s "$APP/storage/app/public" "$WEB/storage"

"$PHP" artisan config:cache
"$PHP" artisan route:cache
"$PHP" artisan view:cache
echo "Published to https://$DOMAIN"
