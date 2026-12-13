FROM php:8.3-apache

RUN docker-php-ext-install mysqli \
    && a2enmod rewrite \
    && sed -ri 's/AllowOverride None/AllowOverride All/' /etc/apache2/sites-available/000-default.conf

WORKDIR /var/www/html
COPY . /var/www/html
COPY docker/render-start.sh /usr/local/bin/render-start
RUN chmod +x /usr/local/bin/render-start \
    && mkdir -p /var/www/html/public/assets/images/uploads \
    && chown -R www-data:www-data /var/www/html/public/assets/images/uploads

EXPOSE 10000
CMD ["/usr/local/bin/render-start"]
