#!/bin/sh
# Se ejecuta cada vez que arranca el contenedor de Laravel.
set -e
cd /var/www

# 1. Si no hay .env (por ejemplo, recien clonado), lo crea desde el ejemplo
[ -f .env ] || cp .env.example .env

# 2. Copia al .env los valores de Docker (DB_HOST=db, Mailpit, etc.).
#    "php artisan serve" lee el .env, asi que deben estar escritos ahi.
for VAR in APP_URL FRONTEND_URL DB_CONNECTION DB_HOST DB_PORT DB_DATABASE DB_USERNAME DB_PASSWORD \
           MAIL_MAILER MAIL_HOST MAIL_PORT MAIL_FROM_ADDRESS MAIL_FROM_NAME; do
  VAL=$(printenv "$VAR") || continue
  if grep -q "^${VAR}=" .env; then
    sed -i "s|^${VAR}=.*|${VAR}=\"${VAL}\"|" .env
  else
    echo "${VAR}=\"${VAL}\"" >> .env
  fi
done

# 3. Si no esta la carpeta vendor, instala las dependencias de PHP
[ -d vendor ] || composer install --no-interaction --prefer-dist

if [ "$1" = "serve" ]; then
  # 4. Genera la llave de la app si falta
  grep -q '^APP_KEY=base64' .env || php artisan key:generate --force

  php artisan config:clear

  # 5. Crea o actualiza las tablas
  php artisan migrate --force

  # 6. Llena datos de prueba SOLO la primera vez (los seeders usan create y duplicarian datos)
  if [ ! -f storage/.seeded ]; then
    php artisan db:seed --force && touch storage/.seeded
  fi

  # 7. Enciende el servidor visible desde fuera del contenedor
  exec php artisan serve --host=0.0.0.0 --port=8000
fi

# Cualquier otro comando (por ejemplo: php artisan schedule:work)
exec "$@"
