#!/bin/bash
set -eu
cd /srv/whatsjet
# Local-only test domain and ephemeral accounts. This stage never reaches the final image.
export RENDER_EXTERNAL_URL=https://localhost
export REVIEW_OWNER="$(openssl rand -hex 15)Ab1"
export REVIEW_TEAM="$(openssl rand -hex 15)Ab1"
openssl req -x509 -nodes -days 1 -newkey rsa:2048 -keyout /tmp/qa.key -out /tmp/qa.crt -subj '/CN=localhost' >/dev/null 2>&1
a2enmod ssl >/dev/null
echo "Listen 127.0.0.1:443" > /etc/apache2/ports.conf
sed -i 's/VirtualHost \*:10000/VirtualHost *:443/; /DocumentRoot/a\    SSLEngine on\n    SSLCertificateFile /tmp/qa.crt\n    SSLCertificateKeyFile /tmp/qa.key' /etc/apache2/sites-available/000-default.conf
echo '<!doctype html><meta charset="utf-8"><style>*{margin:0;border:0}</style><iframe id="module" width="1440" height="910" src="/auth/login"></iframe>' >public/ui-check.html
bash deploy/review.sh >/tmp/qa-application.log 2>&1 &
chromedriver --port=9515 >/tmp/qa-driver.log 2>&1 &
python3 -u /qa/browser.py
touch /checks-passed
