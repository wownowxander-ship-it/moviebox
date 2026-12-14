FROM dunglas/frankenphp:php8.5 AS app
RUN install-php-extensions pdo_pgsql intl zip bcmath
COPY --from=composer:2 /usr/bin/composer /usr/bin/composer
WORKDIR /app
COPY . .
RUN composer install --no-dev --optimize-autoloader --no-interaction

# Build CSS and JavaScript (needs vendor/ from the stage above)
FROM node:22 AS assets
WORKDIR /app
COPY --from=app /app .
RUN npm ci && npm run build

# Final image
FROM app
COPY --from=assets /app/public/build public/build
CMD php artisan migrate --force && php artisan storage:link --force && php artisan config:cache && exec frankenphp php-server --root public/ --listen :${PORT:-10000}
