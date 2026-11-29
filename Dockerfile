# Stage 1: Build aset frontend (Vite + Tailwind)
FROM node:20-alpine AS assets

WORKDIR /app
COPY package.json vite.config.js ./
COPY resources ./resources
COPY public ./public

RUN npm install && npm run build

# Stage 2: Runtime PHP 8.3 + Apache
FROM php:8.3-apache

WORKDIR /var/www/html

# Install dependency sistem & ekstensi PHP yang dibutuhkan Laravel + MySQL/PostgreSQL
RUN apt-get update && apt-get install -y --no-install-recommends \
    git \
    unzip \
    ca-certificates \
    libpq-dev \
    libzip-dev \
    libonig-dev \
    libpng-dev \
    libjpeg62-turbo-dev \
    libfreetype6-dev \
    && docker-php-ext-configure gd --with-freetype --with-jpeg \
    && docker-php-ext-install -j$(nproc) pdo_mysql pdo_pgsql mbstring zip bcmath gd opcache \
    && rm -rf /var/lib/apt/lists/*

# Aktifkan mod_rewrite dan arahkan DocumentRoot ke folder public Laravel
RUN a2enmod rewrite \
    && sed -ri -e 's!/var/www/html!/var/www/html/public!g' /etc/apache2/sites-available/*.conf \
    && sed -ri -e 's!/var/www/!/var/www/html/public!g' /etc/apache2/apache2.conf /etc/apache2/conf-available/*.conf

RUN printf '<Directory /var/www/html/public>\n    AllowOverride All\n    Require all granted\n</Directory>\n' > /etc/apache2/conf-available/laravel.conf \
    && a2enconf laravel

# Install Composer
COPY --from=composer:2 /usr/bin/composer /usr/bin/composer

# Salin source code proyek dan hasil build aset dari Stage 1
COPY . .
COPY --from=assets /app/public/build ./public/build

# Install dependency PHP production
RUN composer install --no-dev --optimize-autoloader --no-interaction --no-progress

# Siapkan script startup (hapus CRLF jika diedit di Windows)
COPY docker/start.sh /usr/local/bin/start.sh
RUN sed -i 's/\r$//' /usr/local/bin/start.sh \
    && chmod +x /usr/local/bin/start.sh \
    && chown -R www-data:www-data storage bootstrap/cache

EXPOSE 10000

CMD ["/usr/local/bin/start.sh"]
