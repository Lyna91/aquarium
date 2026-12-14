FROM php:8.3-fpm
RUN docker-php-ext-install pdo_mysql
RUN cp "$PHP_INI_DIR/php.ini-development" "$PHP_INI_DIR/php.ini"