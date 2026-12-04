# Official PHP + Apache image
FROM php:8.5-apache

# Suppress the AH00558 ServerName warning
RUN echo "ServerName localhost" >> /etc/apache2/apache2.conf

# Enable Apache's mod_rewrite (needed for clean URLs without query parameters)
RUN a2enmod rewrite

# Copy project files into the Apache web directory
COPY .htaccess index.php /var/www/html/
COPY src/ /var/www/html/src/

# Set proper permissions for the Apache user
RUN mkdir -p /var/www/html/data \
    && chown -R www-data:www-data /var/www/html/data

# Tell Docker/ECS that the container listens on port 80
EXPOSE 80
