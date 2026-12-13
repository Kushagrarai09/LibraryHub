#!/bin/sh
set -e
cd /var/www/html
mkdir -p storage/framework/cache storage/framework/sessions storage/framework/views storage/logs bootstrap/cache storage/app/public
chown -R www-data:www-data storage bootstrap/cache
if [ -z "$APP_KEY" ]; then
  if [ -f storage/app/libraryhub.key ]; then export APP_KEY="$(cat storage/app/libraryhub.key)"; else export APP_KEY="$(php artisan key:generate --show)"; printf '%s' "$APP_KEY" > storage/app/libraryhub.key; fi
fi
php artisan config:clear
until php artisan migrate:status >/dev/null 2>&1; do echo "Waiting for MySQL..."; sleep 3; done
php artisan migrate --force
php artisan db:seed --force
php artisan storage:link || true
exec apache2-foreground
