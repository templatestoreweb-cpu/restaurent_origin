#!/bin/bash
set -e

cd /var/www/html

# Generate app key if not set
if [ -z "$APP_KEY" ]; then
    php artisan key:generate --force
fi

# Create storage symlink
php artisan storage:link --force 2>/dev/null || true

# Run migrations (safe with --force in production)
php artisan migrate --force 2>/dev/null || true

# Clear and cache config/routes for performance
php artisan config:cache
php artisan route:cache
php artisan view:cache

exec "$@"
