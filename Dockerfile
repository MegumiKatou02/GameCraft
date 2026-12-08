FROM php:8.2-apache

RUN docker-php-ext-install pdo pdo_mysql mysqli

RUN a2enmod rewrite \
    && a2enmod headers

COPY docker/apache-vhost.conf /etc/apache2/sites-available/000-default.conf
RUN a2dissite 000-default >/dev/null 2>&1 || true \
    && a2ensite 000-default >/dev/null

WORKDIR /var/www/html
