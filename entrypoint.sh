#!/bin/bash
set -e

# Flag is a pure runtime variable — refuse to start without it.
if [ -z "${FLAG:-}" ]; then
    echo "[entrypoint] ERROR: FLAG env var is not set." >&2
    echo "[entrypoint] Run with:  docker run -e FLAG='HTB{...}' -p 8080:80 neonvault-ctf" >&2
    exit 1
fi

# Seed the SQLite DB (idempotent)
php /var/www/init_db.php || true

# Make sure the FLAG env var is exported so the Apache workers inherit it.
# The intended final step is command-injection -> `printenv FLAG`, which reads
# the environment of the httpd worker process.
export FLAG

# Belt-and-suspenders: also forward it through mod_env for PHP's $_ENV.
echo "PassEnv FLAG" > /etc/apache2/conf-enabled/passenv.conf

exec apache2-foreground
