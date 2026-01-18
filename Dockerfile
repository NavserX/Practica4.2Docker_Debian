FROM debian:latest

RUN apt-get update && apt-get install -y \
    apache2 \
    php \
    libapache2-mod-php \
    openssl \
 && apt-get clean \
 && rm -rf /var/lib/apt/lists/*

# Elimino la página por defecto de Apache porque no hay manera de mostrar la mia
RUN rm -f /var/www/html/index.html

RUN a2enmod ssl rewrite

COPY web/ /var/www/html/
COPY vhost.conf /etc/apache2/sites-available/000-default.conf
COPY certs/ /etc/apache2/ssl/

EXPOSE 80 443

CMD ["apachectl", "-D", "FOREGROUND"]


