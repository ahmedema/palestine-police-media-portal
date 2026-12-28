#!/usr/bin/env bash
set -e

if [ ! -f .env ] && [ -f .env.example ]; then
    cp .env.example .env
fi

mkdir -p database storage/framework/cache storage/framework/sessions storage/framework/views storage/logs
touch database/database.sqlite

if [ -z "${APP_KEY:-}" ]; then
    export APP_KEY="$(php artisan key:generate --show)"
fi

php artisan migrate --force --ansi

COUNT=$(php -r "require 'vendor/autoload.php'; \$app = require 'bootstrap/app.php'; \$app->make(Illuminate\Contracts\Console\Kernel::class)->bootstrap(); echo App\Models\NewsArticle::count();" || echo "0")
if [ "$COUNT" = "0" ]; then
    php artisan db:seed --force --ansi
fi

php artisan config:cache
php artisan route:cache
php artisan view:cache

export PHP_CLI_SERVER_WORKERS=4
exec php artisan serve --host=0.0.0.0 --port="${PORT:-8080}"
