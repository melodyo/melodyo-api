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
    cron \
    unzip \
    supervisor

RUN apt-get install -y libmagickwand-dev --no-install-recommends

# Install PHP extensions
RUN docker-php-ext-install pdo_mysql mbstring exif pcntl bcmath

###########################################################################
# FFMpeg:
###########################################################################
ARG INSTALL_FFMPEG=true
RUN if [ ${INSTALL_FFMPEG} = true ]; then \
    apt-get install -y ffmpeg \
;fi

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
RUN docker-php-ext-install gd && \
    docker-php-ext-configure gd --with-freetype --with-jpeg && \
    docker-php-ext-install gd

# Clear cache
RUN apt-get clean && rm -rf /var/lib/apt/lists/*

# Get latest Composer
COPY --from=composer:latest /usr/bin/composer /usr/bin/composer


# Copy Uplaod configs
COPY docker/php/upload.ini /usr/local/etc/php/conf.d/upload.ini

###########################################################################
# SUPERVISOR:
###########################################################################
COPY docker/php-worker/supervisord.conf /etc/supervisord.conf

# Create system user to run Composer and Artisan Commands
RUN useradd -G www-data,root -u $uid -d /home/$user $user
RUN mkdir -p /home/$user/.composer && \
    chown -R $user:$user /home/$user

# Set working directory
WORKDIR /var/www
COPY --chown=$user:$user . /var/www
#RUN chown -R $user:$user -R /var/www/$user

###########################################################################
# Crontab
###########################################################################

USER root

COPY docker/crontab /etc/cron.d
RUN chmod -R 644 /etc/cron.d/*
RUN touch /var/log/cron.log

USER $user
