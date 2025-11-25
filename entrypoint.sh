#!/bin/sh
set -e

# Ensure storage and cache directories exist and have writable permissions
mkdir -p /var/www/html/storage /var/www/html/bootstrap/cache /var/www/html/database
chown -R www-data:www-data /var/www/html/storage /var/www/html/bootstrap/cache || true
chmod -R 0777 /var/www/html/storage /var/www/html/bootstrap/cache || true

exec "$@"
