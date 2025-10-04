# gunakan iamge resmi PHP dengan Apache
FROM php:8.4-apache

#install depensi msql
RUN docker-php-ext-install mysqli pdo pdo_mysql

# salin source ke dalam container
COPY src/ /var/www/html/

# ekspos port 80
EXPOSE 80