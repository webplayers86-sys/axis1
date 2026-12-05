FROM php:8.3-apache

RUN apt-get update \
    && apt-get install -y --no-install-recommends libonig-dev unzip \
    && docker-php-ext-install mbstring \
    && rm -rf /var/lib/apt/lists/*

COPY --from=composer:2 /usr/bin/composer /usr/local/bin/composer

WORKDIR /var/www/html
# Resolve the supported mail dependency in a build-only Composer project.
RUN mkdir /tmp/render-php-dependencies \
    && COMPOSER_ALLOW_SUPERUSER=1 composer --working-dir=/tmp/render-php-dependencies \
       require 'phpmailer/phpmailer:^7.4.1' \
             --update-no-dev --no-interaction --prefer-dist --no-progress \
    && mv /tmp/render-php-dependencies/vendor /var/www/html/vendor \
    && rm -rf /tmp/render-php-dependencies
COPY composer.json ./

COPY index.php application.php submit-enquiry.php privacy.php terms.php ./
COPY includes/ includes/
COPY assets/ assets/

EXPOSE 80
