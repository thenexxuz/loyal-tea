#!/bin/sh
cd /app

if [ ! -f .env ]; then
    cp .env.dev .env
fi

composer install --no-interaction --optimize-autoloader --no-dev

#chown -R www-data:www-data /app

chmod -R 777 /app
