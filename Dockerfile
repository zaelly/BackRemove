FROM php:8.1-apache

RUN apt-get update && apt-get install -y \
    libicu-dev \
    libzip-dev \
    unzip \
    zip \
    && docker-php-ext-install intl pdo pdo_mysql zip

RUN a2enmod rewrite

# 🔥 DEFINE O ROOT CORRETO
ENV APACHE_DOCUMENT_ROOT=/var/www/html/public

# 🔥 FORÇA A ALTERAÇÃO (esse aqui resolve de verdade)
RUN sed -i "s#/var/www/html#${APACHE_DOCUMENT_ROOT}#g" /etc/apache2/sites-available/000-default.conf
RUN sed -i "s#/var/www/#${APACHE_DOCUMENT_ROOT}#g" /etc/apache2/apache2.conf

RUN echo '<Directory /var/www/html/public>\n\
    AllowOverride All\n\
    Require all granted\n\
</Directory>' >> /etc/apache2/apache2.conf

WORKDIR /var/www/html