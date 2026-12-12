# Image produksi KakTutor: PHP 8.3 + Apache.
# Dipakai Dokploy (Build Type: Dockerfile). Asset CSS/JS sudah ada di public/, jadi tidak perlu Node.
FROM php:8.3-apache

# Ekstensi PHP: pdo_mysql untuk MySQL/MariaDB, opcache supaya PHP lebih cepat.
# Ekstensi lain yang dibutuhkan Laravel (mbstring, fileinfo, openssl, dll.) sudah bawaan image.
RUN apt-get update \
    && apt-get install -y --no-install-recommends git unzip \
    && docker-php-ext-install pdo_mysql opcache \
    && rm -rf /var/lib/apt/lists/*

# Setelan PHP produksi + batas upload (avatar & bukti bayar maks. 2 MB).
RUN mv "$PHP_INI_DIR/php.ini-production" "$PHP_INI_DIR/php.ini"
COPY docker/php.ini "$PHP_INI_DIR/conf.d/zz-kaktutor.ini"

# Apache: arahkan ke folder public/ dan aktifkan mod_rewrite untuk .htaccess Laravel.
COPY docker/apache.conf /etc/apache2/sites-available/000-default.conf
RUN a2enmod rewrite \
    && echo "ServerName localhost" > /etc/apache2/conf-available/servername.conf \
    && a2enconf servername

COPY --from=composer:2 /usr/bin/composer /usr/bin/composer
ENV COMPOSER_ALLOW_SUPERUSER=1

WORKDIR /var/www/html

# Install dependency dulu (layer ini di-cache selama composer.lock tidak berubah).
COPY composer.json composer.lock ./
RUN composer install --no-dev --no-scripts --no-autoloader --prefer-dist --no-interaction --no-progress

COPY . .

RUN composer dump-autoload --optimize --no-dev --no-interaction \
    && ln -sfn ../storage/app/public public/storage \
    && chown -R www-data:www-data storage bootstrap/cache

COPY docker/entrypoint.sh /usr/local/bin/kaktutor-entrypoint
RUN sed -i 's/\r$//' /usr/local/bin/kaktutor-entrypoint \
    && chmod +x /usr/local/bin/kaktutor-entrypoint

EXPOSE 80

ENTRYPOINT ["kaktutor-entrypoint"]
CMD ["apache2-foreground"]
