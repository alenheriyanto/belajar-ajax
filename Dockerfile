FROM php:8.3-apache

# Paket sistem yang dibutuhkan Composer (unzip/git) + sqlite CLI untuk debugging
RUN apt-get update \
    && apt-get install -y --no-install-recommends git unzip sqlite3 \
        libzip-dev libpng-dev libjpeg62-turbo-dev libfreetype6-dev \
    && rm -rf /var/lib/apt/lists/*

# Ekstensi PHP untuk export Excel (zip, gd) dan PDF (gd)
RUN docker-php-ext-configure gd --with-freetype --with-jpeg \
    && docker-php-ext-install -j"$(nproc)" zip gd

# Composer
COPY --from=composer:2 /usr/bin/composer /usr/bin/composer

# Mode pengembangan: perubahan file PHP langsung terbaca (tanpa jeda cache opcache)
RUN echo "opcache.revalidate_freq=0" > /usr/local/etc/php/conf.d/zz-dev.ini

# Apache: document root ke public/ dan aktifkan mod_rewrite (.htaccess Laravel)
ENV APACHE_DOCUMENT_ROOT=/var/www/html/public
RUN sed -ri 's!/var/www/html!${APACHE_DOCUMENT_ROOT}!g' /etc/apache2/sites-available/*.conf \
    && sed -ri 's!/var/www/!${APACHE_DOCUMENT_ROOT}!g' /etc/apache2/apache2.conf /etc/apache2/conf-available/*.conf \
    && sed -ri 's/AllowOverride None/AllowOverride All/g' /etc/apache2/apache2.conf \
    && a2enmod rewrite

WORKDIR /var/www/html

COPY . .

COPY entrypoint.sh /usr/local/bin/entrypoint.sh
RUN chmod +x /usr/local/bin/entrypoint.sh

EXPOSE 80

ENTRYPOINT ["entrypoint.sh"]
CMD ["apache2-foreground"]
