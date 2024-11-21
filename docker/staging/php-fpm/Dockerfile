# Use the official PHP 8.3 FPM image as the base
FROM php:8.3-fpm

WORKDIR /var/www/html

# Install necessary system dependencies and PHP extensions
RUN apt-get update && apt-get install -y \
    curl \
    libpng-dev \
    libxml2-dev \
    libzip-dev \
    libonig-dev \
    mariadb-client \
    zip \
    git \
    vim \
    unzip \
    libgd-dev \
    supervisor && \
    docker-php-ext-configure gd && \
    docker-php-ext-install \
    gd \
    pdo_mysql \
    mbstring \
    exif \
    pcntl \
    zip && \
    docker-php-ext-enable \
    gd \
    exif \
    pcntl && \
    apt-get clean && rm -rf /var/lib/apt/lists/*

# Copy application code
COPY . /var/www/html

# Set permissions for Laravel directories
RUN chown -R www-data:www-data /var/www/html/storage /var/www/html/bootstrap/cache && \
    chmod -R 775 /var/www/html/storage /var/www/html/bootstrap/cache

# Expose PHP-FPM port
EXPOSE 9000

CMD ["php-fpm"]
