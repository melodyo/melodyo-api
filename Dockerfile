FROM php:7.4-fpm

# Arguments defined in docker-compose.yml
ARG user
ARG uid

# Install system dependencies
RUN apt-get update && apt-get install -y \
    git \
    curl \
    libpng-dev \
    libonig-dev \
    libxml2-dev \
    zip \
    libzip-dev \
    cron \
    unzip \
    ffmpeg \
    mariadb-client \
    supervisor

RUN apt-get install -y libmagickwand-dev --no-install-recommends

# Install PHP extensions
RUN docker-php-ext-install pdo_mysql mbstring exif pcntl bcmath gd zip

###########################################################################
# ImageMagick:
###########################################################################
ARG INSTALL_IMAGEMAGICK=true
RUN if [ ${INSTALL_IMAGEMAGICK} = true ]; then \
  apt-get install -y imagemagick-dev imagemagick; \
  pecl install imagick; \
  docker-php-ext-enable imagick \
;fi

# Install the PHP gd library
RUN docker-php-ext-configure gd --with-freetype --with-jpeg && \
    docker-php-ext-install gd

# Clear cache
RUN apt-get clean && rm -rf /var/lib/apt/lists/*

# Get latest Composer
COPY --from=composer:latest /usr/bin/composer /usr/bin/composer


# Copy PHP config
COPY docker/php/laravel.ini /usr/local/etc/php/conf.d

# Copy PHP-FPM Config
COPY docker/php-fpm/xlaravel.pool.conf /usr/local/etc/php-fpm.d

###########################################################################
# SUPERVISOR:
###########################################################################
COPY docker/php-worker/supervisord.conf /etc/supervisord.conf
COPY docker/php-worker/supervisord.d /etc/supervisord.d

# Create system user to run Composer and Artisan Commands
RUN useradd -G www-data,root -u $uid -d /home/$user $user
RUN mkdir -p /home/$user/.composer && \
    chown -R $user:$user /home/$user

# Set working directory
WORKDIR /var/www

###########################################################################
# Crontab
###########################################################################

COPY docker/crontab /etc/cron.d
RUN chmod -R 644 /etc/cron.d/*
RUN touch /var/log/cron.log
RUN service cron restart
RUN crontab /etc/cron.d/*

COPY . .

RUN chown -R $user:$user /var/www

VOLUME /var/www/storage

USER $user
