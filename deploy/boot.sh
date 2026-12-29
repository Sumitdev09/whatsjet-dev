#!/bin/bash
set -euo pipefail
cd /srv/whatsjet
data=/var/lib/whatsjet
if ! runuser -u www-data -- test -x "$data"; then
    install -d -o root -g www-data -m 0750 "$data"
fi
install -d -o root -g www-data -m 0750 "$data/private"
if [[ "${WHATSJET_FREE_PREVIEW:-0}" == 1 || -n "${WHATSJET_VPS:-}" ]]; then
    printf 'Define WHATSJET_PREVIEW\n' > /etc/apache2/conf-enabled/preview.conf
fi
if [[ -n "${WHATSJET_VPS:-}" ]]; then
    # Keep signed-in sessions when applying a new container image.
    install -d -o www-data -g www-data -m 0700 "$data/sessions"
    mkdir -p storage/framework
    ln -sfnT "$data/sessions" storage/framework/sessions
fi
php deploy/setup.php
unset WHATSJET_DEPLOY_KEY SUPABASE_SESSION_URI SUPABASE_DB_PASSWORD ADMIN_EMAIL ADMIN_PASSWORD
chgrp www-data "$data/private/runtime.env" "$data/private/whatsjet-form.key"
chmod 0640 "$data/private/runtime.env" "$data/private/whatsjet-form.key"
install -d -o www-data -g www-data -m 0755 "$data/media" "$data/locale" "$data/files"
# The image has no runtime state. Keep credentials outside the writable uploads tree.
mkdir -p storage/framework/{cache/data,views,sessions,testing} storage/logs bootstrap/cache public
chown -R www-data:www-data storage/framework storage/logs bootstrap/cache
ln -sfnT "$data/private/runtime.env" .env
ln -sfnT "$data/private/whatsjet-form.key" storage/whatsjet-form.key
ln -sfnT "$data/files" storage/app
ln -sfnT "$data/media" public/media-storage
ln -sfnT "$data/locale" locale
runuser -u www-data -- php artisan package:discover --no-interaction
if [[ "${WHATSJET_FREE_PREVIEW:-0}" == 1 || -n "${WHATSJET_VPS:-}" ]]; then
    runuser -u www-data -- php artisan route:cache --no-interaction
fi
# Generate each page in a separate CLI process. These checks have no public endpoint.
for pair in guest:/auth/login admin:/central-console workspace:/vendor-console workspace:/vendor-console/whatsapp/contact/chat workspace:/vendor-console/contacts/list; do
    runuser -u www-data -- env HOME=/var/www php deploy/review-check.php "${pair%%:*}" "${pair#*:}" || echo "Review page check needs investigation: $pair" >&2
done
# A stopped container can retain the previous web server PID across restarts.
rm -f /run/apache2/apache2.pid
exec /usr/bin/supervisord -c /srv/whatsjet/deploy/supervisor.conf
