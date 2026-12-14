FROM php:8.3-apache

RUN apt-get update \
    && apt-get install -y --no-install-recommends ca-certificates \
    && rm -rf /var/lib/apt/lists/* \
    && docker-php-ext-install pdo_mysql \
    && printf '\n<Directory /var/www/html>\n    AllowOverride All\n</Directory>\n' >> /etc/apache2/apache2.conf

WORKDIR /var/www/html
COPY . .
COPY docker-entrypoint.sh /usr/local/bin/portfolio-entrypoint
RUN chmod +x /usr/local/bin/portfolio-entrypoint

EXPOSE 10000
CMD ["portfolio-entrypoint"]
