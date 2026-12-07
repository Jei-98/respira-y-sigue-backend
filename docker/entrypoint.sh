#!/bin/sh
# Se ejecuta cada vez que arranca el contenedor de Laravel.
set -e
cd /var/www

# 1. Si no hay .env (por ejemplo, recien clonado), lo crea desde el ejemplo
[ -f .env ] || cp .env.example .env

# 2a. Correo: si en el .env de la carpeta hay GMAIL_USUARIO y GMAIL_CLAVE_APP, los correos salen por Gmail.
#     Si no, se quedan en Mailpit (http://localhost:8025), que es lo que se usa para probar.
if [ -n "$GMAIL_USUARIO" ] && [ -n "$GMAIL_CLAVE_APP" ]; then
  export MAIL_MAILER=smtp
  export MAIL_SCHEME=smtp
  export MAIL_HOST=smtp.gmail.com
  export MAIL_PORT=587
  export MAIL_USERNAME="$GMAIL_USUARIO"
  export MAIL_PASSWORD="$(printf '%s' "$GMAIL_CLAVE_APP" | tr -d ' ')"   # Google la muestra con espacios
  export MAIL_FROM_ADDRESS="$GMAIL_USUARIO"
  echo "Correo: se envia por Gmail desde $GMAIL_USUARIO"
else
  export MAIL_SCHEME=smtp
  export MAIL_USERNAME=""
  export MAIL_PASSWORD=""
  echo "Correo: se guarda en Mailpit (http://localhost:8025)"
fi

# 2b. Copia al .env los valores de Docker (DB_HOST=db, Mailpit, etc.).
#    "php artisan serve" lee el .env, asi que deben estar escritos ahi.
for VAR in APP_URL FRONTEND_URL DB_CONNECTION DB_HOST DB_PORT DB_DATABASE DB_USERNAME DB_PASSWORD \
           MAIL_MAILER MAIL_SCHEME MAIL_HOST MAIL_PORT MAIL_USERNAME MAIL_PASSWORD MAIL_FROM_ADDRESS MAIL_FROM_NAME; do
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

  # Borra lo guardado en caché de un arranque anterior
  php artisan optimize:clear

  # 5. Crea o actualiza las tablas
  php artisan migrate --force

  # 6. Llena datos de prueba SOLO la primera vez (los seeders usan create y duplicarian datos)
  if [ ! -f storage/.seeded ]; then
    php artisan db:seed --force && touch storage/.seeded
  fi

  # 7. Guarda en caché la configuración y las rutas: cada petición ya no tiene que leerlas.
  #    OJO: si cambian una ruta o la configuración, reinicien con: docker compose restart backend scheduler
  php artisan optimize || php artisan optimize:clear

  # 8. Enciende el servidor visible desde fuera del contenedor.
  #    --no-reload permite usar varios procesos a la vez (PHP_CLI_SERVER_WORKERS en docker-compose.yml)
  exec php artisan serve --host=0.0.0.0 --port=8000 --no-reload
fi

# Cualquier otro comando (por ejemplo: php artisan schedule:work)
exec "$@"
