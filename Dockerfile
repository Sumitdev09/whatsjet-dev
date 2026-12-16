FROM debian:trixie-slim AS runtime
RUN apt-get update && DEBIAN_FRONTEND=noninteractive apt-get install --no-install-recommends -y \
      ca-certificates apache2 libapache2-mod-php8.4 php8.4-cli php8.4-pgsql php8.4-bcmath \
      php8.4-curl php8.4-gd php8.4-intl php8.4-mbstring php8.4-xml php8.4-zip \
      php8.4-opcache supervisor openssl unzip git composer \
    && rm -rf /var/lib/apt/lists/* && a2enmod rewrite headers expires
WORKDIR /srv/whatsjet

FROM runtime AS dependencies
COPY composer.json composer.lock ./
RUN --mount=type=secret,id=build_ca,target=/etc/ssl/certs/ca-certificates.crt,required=false COMPOSER_ALLOW_SUPERUSER=1 composer install --no-dev --no-plugins --no-scripts --prefer-dist --no-interaction --no-progress --no-autoloader \
    && rm -rf /root/.cache/composer /root/.composer/cache
RUN --mount=type=bind,source=.,target=/build cp -a /build/. . \
    && COMPOSER_ALLOW_SUPERUSER=1 composer dump-autoload --no-dev --no-plugins --no-scripts --optimize \
    && composer check-platform-reqs --no-dev --no-plugins \
    && cp deploy/apache.conf /etc/apache2/sites-available/000-default.conf \
    && printf 'Listen 10000\n' > /etc/apache2/ports.conf \
    && printf 'ServerName localhost\nServerTokens Prod\nServerSignature Off\n' > /etc/apache2/conf-enabled/whatsjet.conf \
    && cp deploy/php.ini /etc/php/8.4/apache2/conf.d/99-whatsjet.ini \
    && rm -rf public/media-storage locale && mkdir -p bootstrap/cache /var/lib/whatsjet \
    && chmod -R a+rX /srv/whatsjet \
    && php deploy/check-public-views.php \
    && php deploy/build-assets.php && chmod 0644 deploy/asset-hashes.php \
    && apache2ctl configtest
EXPOSE 10000
ENTRYPOINT ["bash", "/srv/whatsjet/deploy/boot.sh"]
