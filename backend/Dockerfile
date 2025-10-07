FROM php:8.1-apache

# Enable PDO MySQL
RUN docker-php-ext-install pdo pdo_mysql

# Copy source into container (done by docker-compose volumes for dev)
# Expose DocumentRoot (default /var/www/html)
