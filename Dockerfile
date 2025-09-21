FROM php:8.2-fpm

RUN apt-get update && \
    apt-get install -y nginx supervisor && \
    docker-php-ext-install pdo pdo_mysql

COPY nginx.conf /etc/nginx/nginx.conf
COPY supervisord.conf /etc/supervisord.conf

WORKDIR /var/www/html
COPY src/ /var/www/html/

CMD ["/usr/bin/supervisord", "-c", "/etc/supervisord.conf"]