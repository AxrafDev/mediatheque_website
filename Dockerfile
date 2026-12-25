FROM php:8.3-apache
RUN docker-php-ext-install pdo pdo_mysql

WORKDIR /var/www/html
COPY src/ /var/www/html/
COPY sql/schema.sql docker/init-db.php /usr/local/share/app/

EXPOSE 80
CMD ["sh", "-c", "php /usr/local/share/app/init-db.php; exec apache2-foreground"]
