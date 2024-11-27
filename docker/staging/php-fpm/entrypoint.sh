#!/bin/sh

set -e

git config --global --add safe.directory /var/www/html

chown -R www-data:www-data /var/www/.gitconfig || true
if [ -d "/var/www/html/.git" ]; then
    chown -R www-data:www-data /var/www/html/.git || echo "Skipping .git ownership adjustment"
fi
chown -R www-data:www-data /var/www/html/storage /var/www/html/bootstrap/cache
chmod -R 775 /var/www/html/storage /var/www/html/bootstrap/cache

export GIT_CONFIG_GLOBAL=/var/www/html/.gitconfig
git config --global --add safe.directory /var/www/html

composer install --no-dev --optimize-autoloader

npm install && npm run build

php artisan optimize:clear

php artisan migrate --force

exec /usr/bin/supervisord -c /etc/supervisor/conf.d/supervisord.conf
