#!/bin/bash
set -e

# Seed the SQLite DB (idempotent)
php /var/www/init_db.php || true

# Make sure the FLAG env var is exported so the Apache workers inherit it.
# The intended final step is command-injection -> `printenv FLAG`, which reads
# the environment of the httpd worker process.
export FLAG

# Belt-and-suspenders: also forward it through mod_env for PHP's $_ENV.
echo "PassEnv FLAG" > /etc/apache2/conf-enabled/passenv.conf

exec apache2-foreground
