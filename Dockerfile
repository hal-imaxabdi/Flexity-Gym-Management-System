FROM php:8.3-apache

# SQLite and mbstring are already included in this image
COPY . /var/www/html/
COPY docker/security.conf /etc/apache2/conf-enabled/security-app.conf

# Database lives outside the web root
ENV DB_PATH=/var/flexity/flexity.sqlite
RUN mkdir -p /var/flexity && chown www-data:www-data /var/flexity

# Hosts such as Render set $PORT; default to 80 locally
ENV PORT=80
RUN sed -i 's/^Listen 80$/Listen ${PORT}/' /etc/apache2/ports.conf \
 && sed -i 's/:80>/:${PORT}>/' /etc/apache2/sites-available/000-default.conf
 