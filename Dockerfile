FROM php:8.3-apache
RUN docker-php-ext-install pdo_mysql \
    && a2enmod rewrite \
    && sed -i 's/AllowOverride None/AllowOverride All/' /etc/apache2/apache2.conf
COPY . /var/www/html/
# Apache + reconciliação de pagamentos ao subir e depois a cada 20 min (saída nos logs do container)
CMD ["sh", "-c", "(while :; do php /var/www/html/reconciliar.php; sleep 1200; done) & exec apache2-foreground"]
