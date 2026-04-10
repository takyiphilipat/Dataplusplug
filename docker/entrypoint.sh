#!/bin/bash

set -e

echo "Starting VjayDataPlus..."

# Wait for database to be ready
echo "Waiting for database connection..."
until php artisan db:show --json > /dev/null 2>&1; do
    echo "Database not ready yet, waiting..."
    sleep 3
done
echo "Database connected!"

# Run migrations
echo "Running migrations..."
php artisan migrate --force

# Clear and cache config
echo "Optimizing application..."
php artisan config:cache
php artisan route:cache
php artisan view:cache
php artisan event:cache

# Set storage permissions
chown -R www-data:www-data /var/www/html/storage
chmod -R 775 /var/www/html/storage
chmod -R 775 /var/www/html/bootstrap/cache

# Create storage link
php artisan storage:link 2>/dev/null || true

echo "Starting services..."
exec /usr/bin/supervisord -c /etc/supervisor/conf.d/supervisord.conf
