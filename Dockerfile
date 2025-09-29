FROM php:8.2-fpm

# Tambahkan instalasi Node.js dan npm
RUN apt-get update && apt-get install -y nodejs npm

WORKDIR /var/www/html

RUN apt-get update && apt-get install -y \
    git \
    curl \
    libpng-dev \
    libonig-dev \
    libxml2-dev \
    zip \
    unzip

RUN apt-get clean && rm -rf /var/lib/apt/lists/*

RUN docker-php-ext-install pdo_mysql mbstring exif pcntl bcmath gd

COPY --from=composer:latest /usr/bin/composer /usr/local/bin/composer

COPY . /var/www/html

RUN composer install --no-dev --no-interaction --optimize-autoloader

EXPOSE 9000
CMD ["php-fpm"]