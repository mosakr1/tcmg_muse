#!/bin/bash
# TCMG launcher (Linux / macOS). Needs PHP 8.3+ and the database imported from database/sql/schema.sql
cd "$(dirname "$0")" || exit 1
command -v php >/dev/null || { echo "PHP 8.3+ is not installed."; exit 1; }
if [ ! -f .env ]; then
  cp .env.example .env
  php artisan key:generate --force
  echo "Created .env. Set DB_USERNAME / DB_PASSWORD if needed, then run ./start.sh again."
  exit 0
fi
php artisan migrate --force || exit 1
php artisan db:seed --force >/dev/null 2>&1
php artisan storage:link >/dev/null 2>&1
php artisan tcmg:create-admin --if-none || exit 1
PORT="${1:-8000}"
echo "Open http://127.0.0.1:${PORT} in your browser (Ctrl+C to stop)"
echo "(If the port is taken or reserved, run ./start.sh 9090)"
php artisan serve --host=127.0.0.1 --port="${PORT}" || {
  echo "Port ${PORT} is not available; trying 9090 ..."
  php artisan serve --host=127.0.0.1 --port=9090
}
