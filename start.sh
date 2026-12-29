#!/usr/bin/env bash
# Menjalankan BrewCare di macOS / Linux. Butuh PHP 8.2+ (macOS: brew install php)
set -e
cd "$(dirname "$0")"
php -r 'exit(PHP_VERSION_ID >= 80200 ? 0 : 1);' || { echo "PHP 8.2+ tidak ditemukan"; exit 1; }
[ -f database/database.sqlite ] || touch database/database.sqlite
php artisan app:setup
php artisan pm:generate
echo "BrewCare berjalan di http://localhost:8000 (Ctrl+C untuk berhenti)"
( sleep 2; (command -v open >/dev/null && open http://localhost:8000) || (command -v xdg-open >/dev/null && xdg-open http://localhost:8000) || true ) &
php artisan serve --host=127.0.0.1 --port=8000
