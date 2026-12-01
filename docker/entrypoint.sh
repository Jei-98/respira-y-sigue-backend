#!/bin/sh
# Se ejecuta cada vez que arranca el contenedor de Laravel.
set -e
cd /var/www

# 1. Si no hay .env (por ejemplo, recien clonado), lo crea desde el ejemplo
[ -f .env ] || cp .env.example .env

# 2. Si no esta la carpeta vendor, instala las dependencias de PHP
[ -d vendor ] || composer install --no-interaction --prefer-dist

if [ "$1" = "serve" ]; then
  # 3. Genera la llave de la app si falta
  grep -q '^APP_KEY=base64' .env || php artisan key:generate --force

  php artisan config:clear

  # 4. Crea o actualiza las tablas
  php artisan migrate --force

  # 5. Llena datos de prueba SOLO la primera vez (los seeders usan create y duplicarian datos)
  if [ ! -f storage/.seeded ]; then
    php artisan db:seed --force && touch storage/.seeded
  fi

  # 6. Enciende el servidor visible desde fuera del contenedor
  exec php artisan serve --host=0.0.0.0 --port=8000
fi

# Cualquier otro comando (por ejemplo: php artisan schedule:work)
exec "$@"
