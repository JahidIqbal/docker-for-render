# Use official PHP image with FPM
FROM php:8.3.10

# Install system dependencies + MySQL client
RUN apt-get update && apt-get install -y \
    openssl \
    zip \
    unzip \
    git \
    default-mysql-client \
    && docker-php-ext-install pdo pdo_mysql

# Install Composer
RUN curl -sS https://getcomposer.org/installer | php -- \
    --install-dir=/usr/local/bin --filename=composer

# Set working directory
WORKDIR /app

# Copy application files
COPY . /app

# Install Laravel dependencies
RUN composer install --no-interaction --prefer-dist

# Expose port 8000
EXPOSE 8000

# Start Laravel dev server
CMD ["php", "artisan", "serve", "--host=0.0.0.0", "--port=8000"]
