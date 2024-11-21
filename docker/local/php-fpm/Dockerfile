FROM php:8.3-fpm

# Set working directory
WORKDIR /var/www/html

# Install necessary system packages and Node.js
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
    supervisor && \
    curl -fsSL https://deb.nodesource.com/setup_21.x | bash - && \
    apt-get install -y nodejs && \
    npm install -g npm@latest && \
    docker-php-ext-configure zip && \
    docker-php-ext-install zip pdo_mysql mbstring exif pcntl bcmath gd && \
    docker-php-ext-enable zip pdo_mysql && \
    apt-get clean && rm -rf /var/lib/apt/lists/*

# Copy Composer binary from the official image
COPY --from=composer:latest /usr/bin/composer /usr/bin/composer

# Copy application code
COPY . /var/www/html

# Set permissions for Laravel
RUN chown -R www-data:www-data /var/www/html/storage /var/www/html/bootstrap/cache
RUN chmod -R 775 /var/www/html/storage /var/www/html/bootstrap/cache

# Install dependencies and build assets
RUN npm install && npm run build

# Copy Supervisor configuration
COPY docker/local/php-fpm/supervisord.conf /etc/supervisor/conf.d/supervisord.conf

# Expose PHP-FPM port
EXPOSE 9000

# Start Supervisor
CMD ["/usr/bin/supervisord", "-c", "/etc/supervisor/conf.d/supervisord.conf"]
