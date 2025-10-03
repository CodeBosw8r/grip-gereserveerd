FROM dunglas/frankenphp

COPY ./html /app/public
COPY ./php-config.ini /usr/local/etc/php/conf.d/
