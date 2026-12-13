#!/bin/sh
set -eu

port="${PORT:-10000}"
sed -ri "s/^Listen 80$/Listen ${port}/" /etc/apache2/ports.conf
sed -ri "s/<VirtualHost \*:80>/<VirtualHost *:${port}>/" /etc/apache2/sites-available/000-default.conf

upload_dir=/var/www/html/public/assets/images/uploads
mkdir -p "$upload_dir"
chown www-data:www-data "$upload_dir"

exec apache2-foreground
