FROM php:8.2-fpm
WORKDIR /var/www/html
COPY app/ .
CMD ["php-fpm", "-F"]