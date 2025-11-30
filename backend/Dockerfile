# Use official PHP with Apache
FROM php:8.2-apache

# Install PDO MySQL extension and other necessary tools
RUN docker-php-ext-install pdo pdo_mysql

# Enable Apache rewrite module (optional, useful for .htaccess)
RUN a2enmod rewrite

# Set working directory
WORKDIR /var/www/html

# Copy all project files into container
COPY . /var/www/html/

# Expose port 80 (inside container)
EXPOSE 80
