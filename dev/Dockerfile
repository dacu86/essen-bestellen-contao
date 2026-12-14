# Testumgebung: PHP 8.3 mit den Erweiterungen, die Contao braucht (baut auf dem schon vorhandenen WordPress-Abbild auf, spart Platz).
FROM wordpress:6-php8.3-apache
RUN docker-php-ext-install pdo_mysql \
 && curl -sS https://getcomposer.org/installer | php -- --install-dir=/usr/local/bin --filename=composer \
 && apt-get update && apt-get install -y --no-install-recommends unzip git && rm -rf /var/lib/apt/lists/*
ENV COMPOSER_HOME=/cache/composer COMPOSER_MEMORY_LIMIT=-1
ENTRYPOINT []
WORKDIR /var/www/contao
