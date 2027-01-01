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
export REVIEW_BOOT_TEST=1
bash deploy/review.sh >/tmp/qa-application.log 2>&1 &
# Hold the test database setup until we know Apache is answering safely.
python3 - <<'PY'
import time, ssl, urllib.error, urllib.request
ctx=ssl._create_unverified_context()
for i in range(70):
    try:
        urllib.request.urlopen("https://localhost/auth/login",context=ctx,timeout=1)
        raise RuntimeError("Application returned success before initialization")
    except urllib.error.HTTPError as e:
        assert e.code==503 and b'Opening WhatsJet' in e.read(), ('early GET',e.code)
        break
    except OSError: time.sleep(.15)
else: raise RuntimeError('Preview did not bind to its port')
for path,data in [('/up',None),('/api/crm/v1/test/leads',b'{}')]:
    try:
        urllib.request.urlopen("https://localhost"+path, data=data,context=ctx,timeout=2)
        raise RuntimeError("Endpoint was reachable too early")
    except urllib.error.HTTPError as e: assert e.code==503
print('PASS web server starts first, shows loading view, holds health and API checks until database is ready')
PY
touch /run/review-test-release
chromedriver --port=9515 >/tmp/qa-driver.log 2>&1 &
python3 -u /qa/browser.py
# Check all signed-in pages during the build, never on a visitor's first request.
export APP_URL=https://localhost WHATSJET_VPS=local
for pair in guest:/auth/login admin:/central-console workspace:/vendor-console workspace:/vendor-console/whatsapp/contact/chat workspace:/vendor-console/contacts/list workspace:/vendor-console/crm-sync; do
    runuser -u www-data -- env HOME=/var/www php deploy/review-check.php "${pair%%:*}" "${pair#*:}"
done
touch /checks-passed
