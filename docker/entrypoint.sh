#!/usr/bin/env sh
set -e

if [ ! -f /var/www/html/artisan ]; then
  tmpdir="/tmp/laravel"
  rm -rf "$tmpdir"
  composer create-project laravel/laravel "$tmpdir"
  cp -a "$tmpdir"/. /var/www/html/
fi

if [ -d /seed ]; then
  mkdir -p /var/www/html/app/Http/Controllers /var/www/html/resources/views /var/www/html/public /var/www/html/routes /var/www/html/app/Models /var/www/html/database/migrations /var/www/html/database/seeders
  cp -f /seed/routes/web.php /var/www/html/routes/web.php
  cp -f /seed/app/Http/Controllers/WidgetController.php /var/www/html/app/Http/Controllers/WidgetController.php
  cp -f /seed/app/Models/Product.php /var/www/html/app/Models/Product.php
  cp -f /seed/resources/views/demo.blade.php /var/www/html/resources/views/demo.blade.php
  cp -f /seed/public/widget.js /var/www/html/public/widget.js
  cp -f /seed/database/migrations/2026_01_21_000000_create_products_table.php /var/www/html/database/migrations/2026_01_21_000000_create_products_table.php
  cp -f /seed/database/seeders/DatabaseSeeder.php /var/www/html/database/seeders/DatabaseSeeder.php
  cp -f /seed/database/seeders/ProductSeeder.php /var/www/html/database/seeders/ProductSeeder.php
fi

if [ -d /var/www/html/storage ]; then
  chown -R www-data:www-data /var/www/html/storage /var/www/html/bootstrap/cache
fi

if [ -f /var/www/html/.env ]; then
  if ! grep -q '^DB_CONNECTION=sqlite' /var/www/html/.env; then
    sed -i 's/^DB_CONNECTION=.*/DB_CONNECTION=sqlite/' /var/www/html/.env || true
    sed -i 's/^DB_DATABASE=.*/DB_DATABASE=database\\/database.sqlite/' /var/www/html/.env || true
  fi
  mkdir -p /var/www/html/database
  if [ ! -f /var/www/html/database/database.sqlite ]; then
    touch /var/www/html/database/database.sqlite
  fi
  php /var/www/html/artisan migrate --force || true
  php /var/www/html/artisan db:seed --force || true
fi

exec "$@"
