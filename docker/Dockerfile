FROM php:8.1-fpm

# Install dependencies &extensions
RUN apt-get update && apt-get install -y \
    libonig-dev libxml2-dev libzip-dev libcurl4-openssl-dev \
    libicu-dev libpng-dev libjpeg-dev libfreetype6-dev libxslt1-dev \
    unzip git pkg-config libmagickwand-dev \
    && docker-php-ext-configure gd --with-freetype --with-jpeg \
    && docker-php-ext-install -j$(nproc) \
       gd mbstring intl xml xsl curl zip bcmath soap mysqli pdo pdo_mysql \
    && pecl install redis imagick xdebug \
    && docker-php-ext-enable redis imagick xdebug \
    && rm -rf /var/lib/apt/lists/* /tmp/pear

# Install Composer
COPY --from=composer:2 /usr/bin/composer /usr/bin/composer

# Set working directory
WORKDIR /var/www/html

# Expose PHP-FPM port
EXPOSE 9000

# Non-root user for security
RUN useradd -u 1000 -m www && chown -R www:www /var/www/html
USER www