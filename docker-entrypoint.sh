#!/bin/sh
set -eu

apache_port="${PORT:-10000}"
sed -ri "s/^Listen 80$/Listen ${apache_port}/" /etc/apache2/ports.conf
sed -ri "s#<VirtualHost .:80>#<VirtualHost *:${apache_port}>#" /etc/apache2/sites-available/000-default.conf

for relative_path in assets/images uploads; do
    data_path="/var/data/$(basename "$relative_path")"
    mkdir -p "$data_path"

    if [ ! -L "/var/www/html/$relative_path" ]; then
        cp -an "/var/www/html/$relative_path/." "$data_path/"
        rm -rf "/var/www/html/$relative_path"
        ln -s "$data_path" "/var/www/html/$relative_path"
    fi
done

chown -R www-data:www-data /var/data/images /var/data/uploads
exec apache2-foreground
