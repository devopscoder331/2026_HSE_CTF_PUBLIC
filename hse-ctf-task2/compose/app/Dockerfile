FROM php:8.2-apache

COPY src/php.ini /usr/local/etc/php/conf.d/ctf.ini

RUN sed -i 's|<Directory /var/www/>|<Directory /var/www/html>|' /etc/apache2/apache2.conf || true \
    && a2enmod rewrite >/dev/null

COPY src/flag.txt    /flag.txt
COPY src/public/     /var/www/html/
COPY src/entrypoint.sh /usr/local/bin/entrypoint.sh

RUN chmod +x /usr/local/bin/entrypoint.sh \
    && chmod 0644 /flag.txt \
    && chown -R www-data:www-data /var/www/html

EXPOSE 80

ENTRYPOINT ["/usr/local/bin/entrypoint.sh"]
CMD ["apache2-foreground"]
