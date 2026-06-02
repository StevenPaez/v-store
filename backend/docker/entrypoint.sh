#!/bin/sh
set -e

chown -R www-data:www-data /var/www/html/storage /var/www/html/bootstrap/cache 2>/dev/null || true

if [ ! -f /var/www/html/vendor/autoload.php ]; then
    composer install --no-interaction --optimize-autoloader
fi

php artisan storage:link --force 2>/dev/null || true
php artisan migrate --force 2>/dev/null || true

exec /usr/bin/supervisord -c /etc/supervisord.conf
