#!/usr/bin/env sh
set -e

ROOT="$(CDPATH= cd -- "$(dirname -- "$0")/.." && pwd)"

sync_file() {
  src="$ROOT/seed/$1"
  dest="$ROOT/$1"
  if [ -e "$src" ]; then
    mkdir -p "$(dirname "$dest")"
    cp -a "$src" "$dest"
  fi
}

sync_file "routes/web.php"
sync_file "app/Http/Controllers/WidgetController.php"
sync_file "app/Models/Product.php"
sync_file "resources/views/demo.blade.php"
sync_file "public/widget.js"
sync_file "database/migrations/2026_01_21_000000_create_products_table.php"
sync_file "database/seeders/DatabaseSeeder.php"
sync_file "database/seeders/ProductSeeder.php"

echo "Seed synced into app."
