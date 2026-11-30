# -----------------------------------------------------------------------------
# Stage 1: Build aset frontend production (Vite 7 + Tailwind CSS v4)
# -----------------------------------------------------------------------------
FROM node:22-alpine AS assets

WORKDIR /app

COPY package.json package-lock.json ./
RUN npm ci

COPY vite.config.js ./
COPY resources ./resources
COPY public ./public

RUN npm run build

# -----------------------------------------------------------------------------
# Stage 2: Instalasi dependensi PHP production (Composer)
# -----------------------------------------------------------------------------
FROM composer:2 AS vendor

WORKDIR /app

COPY composer.json composer.lock ./
RUN composer install \
    --no-dev \
    --no-interaction \
    --no-scripts \
    --prefer-dist \
    --optimize-autoloader

# -----------------------------------------------------------------------------
# Stage 3: Runtime Production (FrankenPHP + PHP 8.4 + Caddy)
# -----------------------------------------------------------------------------
FROM dunglas/frankenphp:1-php8.4-alpine

RUN install-php-extensions \
    bcmath \
    intl \
    opcache \
    zip

RUN cp "$PHP_INI_DIR/php.ini-production" "$PHP_INI_DIR/php.ini" \
    && printf 'variables_order = "EGPCS"\n' > "$PHP_INI_DIR/conf.d/99-env.ini"

WORKDIR /app

# Salin kode aplikasi, vendor production, dan aset Vite hasil build
COPY . /app
COPY --from=vendor /app/vendor /app/vendor
COPY --from=assets /app/public/build /app/public/build
COPY Caddyfile /etc/frankenphp/Caddyfile

# Siapkan direktori writable Laravel dan discover package
RUN mkdir -p storage/framework/cache/data \
    storage/framework/sessions \
    storage/framework/views \
    storage/logs \
    bootstrap/cache \
    && chmod -R 775 storage bootstrap/cache \
    && php artisan package:discover --ansi

# Default environment stateless production (APP_KEY & APP_URL diatur di Vercel Dashboard)
ENV APP_ENV=production \
    APP_DEBUG=false \
    APP_LOCALE=id \
    APP_FALLBACK_LOCALE=id \
    SESSION_DRIVER=cookie \
    CACHE_STORE=array \
    QUEUE_CONNECTION=sync \
    LOG_CHANNEL=stderr \
    PORT=80

EXPOSE 80

CMD ["frankenphp", "run", "--config", "/etc/frankenphp/Caddyfile", "--adapter", "caddyfile"]
