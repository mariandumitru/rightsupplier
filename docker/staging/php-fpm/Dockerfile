FROM php:8.3-fpm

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
    pcntl

RUN apt-get clean && rm -rf /var/lib/apt/lists/*

WORKDIR /var/www/html

COPY . /var/www/html

RUN mkdir -p /var/www/html/storage/framework/{cache/data,sessions,views}

RUN mkdir -p /var/www/html/public/build && \
    chown -R www-data:www-data /var/www/html/public/build && \
    chmod -R 775 /var/www/html/public/build


RUN find /var/www -type d -exec chmod 775 {} \; && \
    find /var/www -type f -exec chmod 664 {} \; && \
    chown -R www-data:www-data /var/www


RUN curl -sS https://getcomposer.org/installer | php -- --install-dir=/usr/local/bin --filename=composer

COPY docker/staging/php-fpm/supervisord.conf /etc/supervisor/conf.d/supervisord.conf
COPY docker/staging/php-fpm/entrypoint.sh /usr/local/bin/entrypoint.sh
RUN chmod +x /usr/local/bin/entrypoint.sh

EXPOSE 9000

ENTRYPOINT ["/usr/local/bin/entrypoint.sh"]
