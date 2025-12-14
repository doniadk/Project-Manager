# Use official PHP with Apache image
FROM php:8.2-apache

# Enable required PHP extensions (adjust if needed)
RUN docker-php-ext-install pdo pdo_mysql mbstring

# Enable Apache rewrite module
RUN a2enmod rewrite

# Copy app code to /var/www/html
COPY . /var/www/html/

# Set working directory
WORKDIR /var/www/html

# Configure Apache to use webroot as document root
RUN sed -i 's|DocumentRoot /var/www/html|DocumentRoot /var/www/html/webroot|' /etc/apache2/sites-available/000-default.conf

# Set permissions for logs/tmp if needed
RUN chown -R www-data:www-data /var/www/html/tmp /var/www/html/logs

# Expose port 80
EXPOSE 80

# Start Apache in foreground
CMD ["apache2-foreground"]
