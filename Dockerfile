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

# The flag is injected ONLY at runtime via the FLAG env var. No default is baked
# into the image. The container refuses to start unless FLAG is supplied:
#   docker run -e FLAG='HTB{your_flag}' ...
ENV FLAG=""

EXPOSE 80
ENTRYPOINT ["/usr/local/bin/entrypoint.sh"]
