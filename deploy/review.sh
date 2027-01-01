#!/bin/bash
set -euo pipefail
cd /srv/whatsjet
export APP_URL="${RENDER_EXTERNAL_URL%/}"
export WHATSJET_VPS=local
: "${APP_URL:?Missing preview host}" "${REVIEW_OWNER:?Missing admin password}" "${REVIEW_TEAM:?Missing workspace password}"
if [[ "${#REVIEW_OWNER}" -lt 16 || "${#REVIEW_TEAM}" -lt 16 ]]; then exit 1; fi
# The public server only exposes a retry page until setup has completed.
rm -f /run/whatsjet-review-ready /run/apache2/apache2.pid
printf 'Define WHATSJET_PREVIEW\n' > /etc/apache2/conf-enabled/preview.conf
parent=$$
(
    set -Eeuo pipefail
    trap 'echo "Preview initialization failed on line $LINENO" >&2; kill -TERM "$parent"' ERR
    if [[ "$APP_URL" == https://localhost && "${REVIEW_BOOT_TEST:-}" == 1 ]]; then
        for tick in {1..250}; do
            if [[ -e /run/review-test-release ]]; then break; fi
            sleep .1
        done
        test -e /run/review-test-release
    fi
    pg=/usr/lib/postgresql/17/bin
    dir=/var/lib/postgresql/review
    install -d -m 0700 -o postgres -g postgres "$dir"
    install -d -m 0755 -o postgres -g postgres /run/postgresql
    if [ ! -e "$dir/PG_VERSION" ]; then
        runuser -u postgres -- "$pg/initdb" -D "$dir" --encoding=UTF8 --locale=C.UTF-8 --auth-local=peer --auth-host=scram-sha-256 --no-sync >/dev/null
    fi
    runuser -u postgres -- "$pg/pg_ctl" -D "$dir" -o "-h 127.0.0.1 -N 22 -B 2048 -c work_mem=1MB -c shared_preload_libraries='' -c jit=off" -l "$dir/server.log" -w start
    if [ ! -s /var/lib/whatsjet/private/installation.json ]; then
        export DB_SETUP="$(openssl rand -hex 36)"
        printf "ALTER ROLE postgres WITH PASSWORD '%s';\n" "$DB_SETUP" | runuser -u postgres -- "$pg/psql" -X -v ON_ERROR_STOP=1 -d postgres >/dev/null
        php -r 'echo json_encode(["ADMIN_EMAIL"=>"admin@example.test","ADMIN_PASSWORD"=>getenv("REVIEW_OWNER"),"SUPABASE_DB_PASSWORD"=>getenv("DB_SETUP")]);' | php deploy/vps-install.php
        unset DB_SETUP
    fi
    php deploy/review-seed.php
    unset REVIEW_OWNER REVIEW_TEAM
    bash deploy/boot.sh
    touch /run/whatsjet-review-ready
    echo "Preview initialized in ${SECONDS}s. Login enabled."
) &
# Keep the fixture passwords out of web and queue processes.
unset REVIEW_OWNER REVIEW_TEAM
exec /usr/bin/supervisord -c /srv/whatsjet/deploy/supervisor.conf
