FROM php:8.2-apache

# ping (for the diagnostics feature / cmd-injection sink) + sqlite tooling
RUN apt-get update \
    && apt-get install -y --no-install-recommends iputils-ping sqlite3 \
    && rm -rf /var/lib/apt/lists/*

RUN docker-php-ext-install pdo pdo_sqlite

# App source -> webroot
COPY src/ /var/www/html/
# DB bootstrap lives OUTSIDE the webroot so it can't be browsed
COPY init_db.php /var/www/init_db.php
COPY entrypoint.sh /usr/local/bin/entrypoint.sh

RUN mkdir -p /var/www/data \
    && chown -R www-data:www-data /var/www/data /var/www/html \
    && chmod +x /usr/local/bin/entrypoint.sh

# Default flag. Override at runtime:  docker run -e FLAG='HTB{your_flag}' ...
ENV FLAG="HTB{n30n_v4ult_sqli_2_lfi_2_rce_pwn3d}"

EXPOSE 80
ENTRYPOINT ["/usr/local/bin/entrypoint.sh"]
