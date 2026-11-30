# Menggunakan base image PHP dengan Apache atau FPM (contoh ini memakai PHP 8.2 + Apache agar praktis tanpa perlu konfigurasi Nginx terpisah)
FROM php:8.4-apache

# Set working directory di dalam container
WORKDIR /var/www/html

# Install dependency sistem & ekstensi PHP yang dibutuhkan Laravel
RUN apt-get update && apt-get install -y \
    git \
    curl \
    libpng-dev \
    libonig-dev \
    libxml2-dev \
    zip \
    unzip \
    && docker-php-ext-install pdo_mysql mbstring exif pcntl bcmath gd

# Aktifkan Apache mod_rewrite untuk routing Laravel
RUN a2enmod rewrite

# Ubah DocumentRoot Apache agar mengarah ke folder /public milik Laravel
ENV APACHE_DOCUMENT_ROOT=/var/www/html/public
RUN sed -ri -e 's!/var/www/html!${APACHE_DOCUMENT_ROOT}!g' /etc/apache2/sites-available/*.conf
RUN sed -ri -e 's!/var/www/!${APACHE_DOCUMENT_ROOT}!g' /etc/apache2/apache2.conf /etc/apache2/conf-available/*.conf

# Install Composer
COPY --from=composer:latest /usr/bin/composer /usr/bin/composer

# Salin seluruh source code aplikasi ke dalam container
COPY . /var/www/html

# Install dependency Laravel via Composer
RUN composer install --no-interaction --optimize-autoloader --no-dev

# Atur hak akses folder storage dan bootstrap/cache agar bisa ditulis oleh web server
RUN chown -R www-data:www-data /var/www/html/storage /var/www/html/bootstrap/cache \
    && chmod -R 775 /var/www/html/storage /var/www/html/bootstrap/cache

# Expose port 80
EXPOSE 80