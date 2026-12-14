FROM composer:2 AS composer
FROM debian:trixie-slim
RUN apt-get update && apt-get install -y --no-install-recommends \
    ca-certificates curl git unzip openssl procps php8.4-cli php8.4-bcmath \
    php8.4-curl php8.4-gd php8.4-intl php8.4-mbstring php8.4-mysql php8.4-pgsql \
    php8.4-xml php8.4-zip php8.4-opcache mariadb-client postgresql-17 \
    && rm -rf /var/lib/apt/lists/*
COPY --from=composer /usr/bin/composer /usr/local/bin/composer
RUN useradd --create-home --shell /bin/bash developer
WORKDIR /workspace
USER developer
