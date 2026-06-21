# ─────────────────────────────────────────────────────────────────────────────
# Stage 1 — Build frontend assets (Vite + Tailwind)
# ─────────────────────────────────────────────────────────────────────────────
FROM node:22-alpine AS frontend-builder

WORKDIR /app

COPY package*.json ./
RUN npm ci

# Salin seluruh project (kecuali yang dikecualikan .dockerignore: vendor, node_modules, .env, dll)
# laravel-vite-plugin butuh bootstrap/, public/, dan file Laravel lainnya
COPY . .

# vendor/ tidak masuk build context (diexclude .dockerignore), tapi app.css punya
# @source ke vendor/laravel/framework/.../Pagination/views — buat stub kosong agar
# glob Tailwind tidak error (tidak ada file di dalamnya, jadi tidak ada class yang di-scan)
RUN mkdir -p vendor/laravel/framework/src/Illuminate/Pagination/resources/views

RUN npm run build


# ─────────────────────────────────────────────────────────────────────────────
# Stage 2 — Production PHP image
# ─────────────────────────────────────────────────────────────────────────────
FROM php:8.4-fpm-alpine AS production

# System dependencies
RUN apk add --no-cache \
    nginx \
    supervisor \
    bash \
    curl \
    git \
    unzip \
    # pdo_pgsql
    libpq-dev \
    # gd (barcode, product images)
    libpng-dev \
    libjpeg-turbo-dev \
    freetype-dev \
    libwebp-dev \
    # zip
    libzip-dev \
    # intl (number formatting)
    icu-dev \
    # mbstring
    oniguruma-dev

# PHP extensions
RUN docker-php-ext-configure gd \
        --with-freetype \
        --with-jpeg \
        --with-webp \
    && docker-php-ext-install -j$(nproc) \
        pdo_pgsql \
        pgsql \
        gd \
        zip \
        bcmath \
        intl \
        mbstring \
        opcache \
        pcntl \
        exif

# Composer (dari official image, bukan install ulang)
COPY --from=composer:2 /usr/bin/composer /usr/bin/composer

WORKDIR /app

# Install PHP dependencies (layer terpisah agar cache hit saat kode berubah)
COPY composer.json composer.lock ./
RUN composer install \
        --no-dev \
        --optimize-autoloader \
        --no-interaction \
        --no-scripts

# Salin seluruh kode aplikasi
COPY . .

# Salin hasil build Vite dari stage 1
COPY --from=frontend-builder /app/public/build ./public/build

# Jalankan post-install scripts (package:discover) setelah kode tersalin
RUN php artisan package:discover --ansi 2>/dev/null || true

# Buat direktori yang diperlukan dan set permission
RUN mkdir -p \
        storage/framework/cache/data \
        storage/framework/sessions \
        storage/framework/views \
        storage/logs \
        bootstrap/cache \
        public/uploads/products \
        public/uploads/logos \
        public/uploads/qris \
        /var/www/.postgresql \
    && chown -R www-data:www-data \
        storage \
        bootstrap/cache \
        public/uploads \
        /var/www \
    && chmod -R 755 storage bootstrap/cache \
    && chmod +x start.sh

# Salin konfigurasi server
COPY docker/nginx.conf      /etc/nginx/nginx.conf
COPY docker/supervisord.conf /etc/supervisord.conf
COPY docker/php.ini         $PHP_INI_DIR/conf.d/99-app.ini
COPY docker/opcache.ini     $PHP_INI_DIR/conf.d/99-opcache.ini
COPY docker/www.conf        /usr/local/etc/php-fpm.d/www.conf

# Hapus zz-docker.conf bawaan image PHP yang meng-override listen ke TCP port 9000
# (bertentangan dengan Unix socket kita di www.conf)
RUN rm -f /usr/local/etc/php-fpm.d/zz-docker.conf

EXPOSE 8080

CMD ["/bin/bash", "start.sh"]
