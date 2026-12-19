#!/usr/bin/env bash
set -euo pipefail

PORT="${PORT:-80}"

sed -i "s/^Listen .*/Listen ${PORT}/" /etc/apache2/ports.conf
sed -i "s/<VirtualHost \*:[0-9]*>/<VirtualHost *:${PORT}>/" /etc/apache2/sites-available/000-default.conf

if [ "${AUTO_INIT_DB:-false}" = "true" ]; then
    echo "[entrypoint] Running database initialization..."
    php /var/www/html/database/init_db.php || echo "[entrypoint] Warning: DB init failed; starting Apache anyway."
fi

exec apache2-foreground
