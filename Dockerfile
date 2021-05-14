FROM php:7.4-fpm

# Set working directory
WORKDIR /app

# Install system dependencies
RUN apt-get update && apt-get install -y \
    build-essential \
    git \
    zip \
    vim \
    curl \
    cron \
    unzip \
    ffmpeg \
    libpng-dev \
    libonig-dev \
    libxml2-dev \
    libjpeg-dev \
    libzip-dev \
    libfreetype6-dev \
    libjpeg62-turbo-dev \
    mariadb-client \
    jpegoptim optipng pngquant gifsicle \
    supervisor

# Clear cache
RUN apt-get clean && rm -rf /var/lib/apt/lists/*

# Install extensions for php
RUN docker-php-ext-install pdo_mysql mbstring zip exif pcntl bcmath
RUN docker-php-ext-configure gd --with-freetype --with-jpeg
RUN docker-php-ext-install gd

# Get latest Composer
COPY --from=composer:latest /usr/bin/composer /usr/bin/composer

# Copy PHP config
COPY docker/php/laravel.ini /usr/local/etc/php/conf.d

# Copy PHP-FPM Config
COPY docker/php-fpm/xlaravel.pool.conf /usr/local/etc/php-fpm.d

# Copy Supervisor Config
COPY docker/php-worker/supervisord.conf /etc/supervisord.conf

# Copy Crontab Config
COPY docker/crontab /etc/cron.d
RUN touch /var/log/cron.log
RUN service cron restart
RUN crontab /etc/cron.d/*

# Copy existing application directory contents to the working directory
COPY . .

# Create system user to run Composer and Artisan Commands
RUN chown -R www-data:www-data /app

VOLUME /app/storage

USER www-data
