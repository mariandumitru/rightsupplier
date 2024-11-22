FROM php:8.3-fpm

WORKDIR /var/www/html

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
    curl -fsSL https://deb.nodesource.com/setup_21.x | bash - && \
    apt-get install -y nodejs && \
    npm install -g npm@latest && \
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

RUN git config --global --add safe.directory /var/www/html

COPY . /var/www/html

#RUN mkdir -p /var/www/html/storage/framework/{cache,sessions,views} && \
#    mkdir -p /var/www/html/bootstrap/cache && \
#    chown -R www-data:www-data /var/www/html/storage /var/www/html/bootstrap/cache && \
#    chmod -R 775 /var/www/html/storage /var/www/html/bootstrap/cache

RUN chown -R www-data:www-data /var/www/html/storage /var/www/html/bootstrap/cache && \
    chmod -R 775 /var/www/html/storage /var/www/html/bootstrap/cache

COPY docker/staging/php-fpm/supervisord.conf /etc/supervisor/conf.d/supervisord.conf

RUN curl -sS https://getcomposer.org/installer | php -- --install-dir=/usr/local/bin --filename=composer && \
    composer install --no-dev --optimize-autoloader --no-scripts && \
    npm install && \
    npm run build

RUN php artisan config:clear

EXPOSE 9000

CMD ["/usr/bin/supervisord", "-c", "/etc/supervisor/conf.d/supervisord.conf"]
