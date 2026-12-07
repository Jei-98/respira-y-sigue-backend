# Imagen de Laravel: PHP 8.4 + extensiones + Composer
FROM php:8.4-cli

RUN apt-get update \
 && apt-get install -y --no-install-recommends git unzip libzip-dev \
 && docker-php-ext-install pdo_mysql zip opcache \
 && rm -rf /var/lib/apt/lists/*

COPY --from=composer:2 /usr/bin/composer /usr/bin/composer

# OPcache: PHP guarda el código ya compilado en memoria y no lo vuelve a leer en cada petición
COPY docker/php-rapido.ini /usr/local/etc/php/conf.d/zz-rapido.ini

WORKDIR /var/www
COPY . .
RUN composer install --no-interaction --prefer-dist || true

COPY docker/entrypoint.sh /usr/local/bin/entrypoint.sh
# quita saltos de linea de Windows por si acaso, y lo vuelve ejecutable
RUN sed -i 's/\r$//' /usr/local/bin/entrypoint.sh && chmod +x /usr/local/bin/entrypoint.sh

EXPOSE 8000
ENTRYPOINT ["entrypoint.sh"]
CMD ["serve"]
