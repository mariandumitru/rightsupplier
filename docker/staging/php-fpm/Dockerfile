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

RUN chown -R www-data:www-data /var/www/html/storage /var/www/html/bootstrap/cache && \
    chmod -R 775 /var/www/html/storage /var/www/html/bootstrap/cache

RUN curl -sS https://getcomposer.org/installer | php -- --install-dir=/usr/local/bin --filename=composer && \
    composer install --no-dev --optimize-autoloader

EXPOSE 9000

CMD ["php-fpm"]
