# Use official PHP with Apache
FROM php:8.2-apache

# Install PDO MySQL extension
RUN docker-php-ext-install pdo pdo_mysql

# Enable Apache rewrite module (optional)
RUN a2enmod rewrite

# Set working directory inside container
WORKDIR /var/www/html

# Copy all backend files into container
COPY . /var/www/html/

# Expose port 80
EXPOSE 80

# Start Apache in the foreground
CMD ["apache2-foreground"]
