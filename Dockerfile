# syntax=docker/dockerfile:1

# ---------- Stage 1: Dependensi PHP (Composer) ----------
FROM composer:2 AS vendor

WORKDIR /app

COPY composer.json composer.lock ./

RUN composer install \
    --no-dev \
    --no-scripts \
    --prefer-dist \
    --no-interaction \
    --ignore-platform-reqs

# ---------- Stage 2: Build aset frontend (Vite + Tailwind CSS v4) ----------
FROM node:22-slim AS assets

WORKDIR /app

COPY package.json package-lock.json vite.config.js ./
COPY resources ./resources
COPY public ./public

# Vendor diperlukan agar direktif @source Tailwind v4 ke view pagination Laravel terbaca.
COPY --from=vendor /app/vendor ./vendor

RUN npm ci && npm run build

# ---------- Stage 3: Runtime produksi (FrankenPHP + Laravel) ----------
FROM dunglas/frankenphp:1-php8.4-bookworm AS runtime

WORKDIR /app

# Gunakan konfigurasi PHP produksi.
RUN cp "$PHP_INI_DIR/php.ini-production" "$PHP_INI_DIR/php.ini"

# Ekstensi PHP yang dibutuhkan Laravel + PostgreSQL (Supabase).
RUN install-php-extensions \
    pdo_pgsql \
    pgsql \
    intl \
    zip \
    opcache

ENV COMPOSER_ALLOW_SUPERUSER=1

# Salin kode aplikasi (file lokal sensitif dikecualikan melalui .dockerignore).
COPY . .

# Salin dependensi dan hasil build aset dari stage sebelumnya.
COPY --from=vendor /app/vendor ./vendor
COPY --from=assets /app/public/build ./public/build

# Binary Composer untuk dump-autoload (package discovery Laravel).
COPY --from=vendor /usr/bin/composer /usr/bin/composer

# Dump autoload tanpa menjalankan config:cache (env runtime Vercel harus tetap dinamis).
RUN composer dump-autoload --optimize --no-dev \
    && chown -R www-data:www-data /app/storage /app/bootstrap/cache

COPY --chown=www-data:www-data Caddyfile /etc/frankenphp/Caddyfile

RUN setcap CAP_NET_BIND_SERVICE=+eip /usr/local/bin/frankenphp \
    && chown -R www-data:www-data storage bootstrap/cache /config/caddy /data/caddy

ENV PORT=80 \
    APP_ENV=production \
    APP_DEBUG=false \
    LOG_CHANNEL=stderr

USER www-data

EXPOSE 80

CMD ["frankenphp", "run", "--config", "/etc/frankenphp/Caddyfile"]
