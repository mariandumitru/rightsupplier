#!/bin/bash
set -e

# Wait for the database to be ready
echo "Waiting for database connection..."
while ! (echo > /dev/tcp/"${DB_HOST}"/"${DB_PORT}" 2>/dev/null); do
    sleep 1
done
echo "Database is ready."

echo "Starting Supervisor..."
exec /usr/bin/supervisord -c /etc/supervisor/conf.d/supervisord.conf
