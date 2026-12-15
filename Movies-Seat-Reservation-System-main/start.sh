#!/bin/bash
set -e

# Default PORT to 10000 if not set by Render
PORT="${PORT:-10000}"

echo "============================================="
echo " Starting Movie Seat Reservation System"
echo " Listening on PORT: $PORT"
echo "============================================="

# Configure Apache to listen on dynamic Render $PORT
sed -i "s/Listen 80/Listen $PORT/g" /etc/apache2/ports.conf
sed -i "s/<VirtualHost \*:80>/<VirtualHost \*:$PORT>/g" /etc/apache2/sites-available/000-default.conf

# Reverse proxy & port stripping configurations
cat << 'EOF' > /etc/apache2/conf-available/reverse-proxy.conf
ServerName localhost
UseCanonicalName Off
UseCanonicalPhysicalPort Off

<IfModule mod_headers.c>
    RequestHeader set X-Forwarded-Proto "https" env=HTTPS
</IfModule>
EOF

a2enconf reverse-proxy || true

# Ensure permissions for uploaded posters and database directory
mkdir -p /var/www/html/assets/img /var/www/html/database
chown -R www-data:www-data /var/www/html/assets/img /var/www/html/database
chmod -R 777 /var/www/html/assets/img /var/www/html/database

# Pass Cloudflare D1 environment variables to Apache/PHP if configured
if [ -n "$CF_API_TOKEN" ] && [ -n "$CF_ACCOUNT_ID" ] && [ -n "$CF_D1_DATABASE_ID" ]; then
    echo "Configured for Cloudflare D1 Database: $CF_D1_DATABASE_ID"
    echo "export CF_API_TOKEN=\"$CF_API_TOKEN\"" >> /etc/apache2/envvars
    echo "export CF_ACCOUNT_ID=\"$CF_ACCOUNT_ID\"" >> /etc/apache2/envvars
    echo "export CF_D1_DATABASE_ID=\"$CF_D1_DATABASE_ID\"" >> /etc/apache2/envvars
elif [ -n "$DB_SERVER" ] && [ "$DB_SERVER" != "localhost" ] && [ "$DB_SERVER" != "127.0.0.1" ]; then
    echo "Configured for external MySQL database: $DB_SERVER"
    echo "export DB_SERVER=\"$DB_SERVER\"" >> /etc/apache2/envvars
    echo "export DB_PORT=\"${DB_PORT:-3306}\"" >> /etc/apache2/envvars
    echo "export DB_USERNAME=\"$DB_USERNAME\"" >> /etc/apache2/envvars
    echo "export DB_PASSWORD=\"$DB_PASSWORD\"" >> /etc/apache2/envvars
    echo "export DB_NAME=\"${DB_NAME:-theater_db}\"" >> /etc/apache2/envvars
    echo "export DB_SSL=\"${DB_SSL:-true}\"" >> /etc/apache2/envvars
else
    echo "No cloud DB env vars set; using embedded SQLite database fallback."
fi

# Launch Apache in foreground
exec apache2-foreground
