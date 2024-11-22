#!/bin/sh

set -e

echo "Running Composer Install"
composer install --no-dev --optimize-autoloader

echo "Running NPM Install and Build"
npm install && npm run build

echo "Clearing and Optimizing Cache"
php artisan optimize:clear

echo "Running the migrations"
php artisan migrate --force

exec /usr/bin/supervisord -c /etc/supervisor/conf.d/supervisord.conf
