FROM php:8.1-apache

RUN a2enmod rewrite \
    && mv "$PHP_INI_DIR/php.ini-production" "$PHP_INI_DIR/php.ini" \
    && echo 'session.save_path = "/tmp"' > "$PHP_INI_DIR/conf.d/session.ini"

COPY docker/apache.conf /etc/apache2/sites-available/000-default.conf
COPY docker/start.sh /usr/local/bin/start-app
COPY . /var/www/html/

# Buang CR kalau file ter-checkout dengan line ending Windows
RUN sed -i 's/\r$//' /usr/local/bin/start-app && chmod +x /usr/local/bin/start-app

ENV CI_ENV=production PORT=8080
EXPOSE 8080

CMD ["start-app"]
