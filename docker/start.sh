#!/bin/sh
set -eu
mkdir -p storage/app/private storage/framework/sessions storage/framework/views storage/framework/cache/data storage/logs bootstrap/cache
if [ "${APP_ENV:-local}" = production ]; then
  : "${APP_KEY:?Configure production APP_KEY}"
else
  if [ ! -f .env ]; then cp .env.example .env; fi
  if ! grep -q '^APP_KEY=base64:' .env && [ -z "${APP_KEY:-}" ]; then php artisan key:generate --force; fi
fi
php artisan config:clear
php artisan migrate --force
exec php artisan serve --host=0.0.0.0 --port="${PORT:-8000}"
