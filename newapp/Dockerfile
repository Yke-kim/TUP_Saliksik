# syntax=docker/dockerfile:1

################################################################################
# Stage 1: Dependency Installation (Build Stage)
################################################################################
FROM composer:lts AS deps

WORKDIR /app

# Copy only composer files to leverage Docker caching and install dependencies
COPY composer.json composer.lock ./

# Mount cache for faster rebuilds
RUN --mount=type=cache,target=/tmp/cache \
    composer install --no-dev --no-interaction --prefer-dist --no-scripts

################################################################################
# Stage 2: Final Application Image (Production/Runtime Stage)
################################################################################
FROM php:8.2-fpm AS final

# Install system dependencies including GD libraries
RUN apt-get update && apt-get install -y \
    git \
    libpq-dev \
    libzip-dev \
    unzip \
    libpng-dev \
    libjpeg-dev \
    libfreetype6-dev \
    postgresql-client \
    && rm -rf /var/lib/apt/lists/*

# Install GD extension WITH JPEG & Freetype support
RUN docker-php-ext-configure gd \
    --with-freetype \
    --with-jpeg \
    && docker-php-ext-install gd

# Install required PHP extensions
RUN docker-php-ext-install pdo pdo_pgsql zip

WORKDIR /var/www/html

# Copy full application
COPY . .

# Copy vendor from composer stage
COPY --from=deps /app/vendor /var/www/html/vendor

# Add your custom PHP configuration to override defaults
COPY custom.ini /usr/local/etc/php/conf.d/custom.ini

# 1. Set general ownership to www-data
# 2. Grant write access (g+w) only to the specific writable directories.
# 3. Create the symbolic link (php artisan storage:link).
RUN chown -R www-data:www-data /var/www/html \
    && chmod -R ug+w storage bootstrap/cache \
    && php artisan storage:link

EXPOSE 9000

CMD sh -c "umask 0022 && php-fpm"
