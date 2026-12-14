# Run the Laravel app with Supabase PostgreSQL

This path preserves the original PHP application. Supabase stores database records. Laravel handles login, authorization, file handling, billing, webhooks and jobs. Supabase Auth, Storage and Realtime are not replacements for those parts in this setup. You need a separate PHP server and a domain with HTTPS. GitHub Pages cannot run this application.

## 1. Try a private development environment first

Open [GitHub Codespaces](https://codespaces.new/Sumitdev09/whatsjet-dev) with the default development container. In the terminal run `bash bin/codespace`. The command creates an isolated local PostgreSQL cluster, applies the schema once, generates local keys, installs dependencies and serves port **8088**. No remote database is touched. Keep the forwarded port private. The same script works on Linux with Bash, OpenSSL, PHP 8.4, Composer 2 and PostgreSQL 17 server and client tools. Run it as a regular user in a fresh checkout.

In a second terminal run `php artisan whatsjet:activate-admin`. Enter your email and a unique password in the terminal. Open the forwarded URL at `/auth/login`. Restart with `bash bin/codespace`. The hidden local database and key files must stay out of Git. Deleting a codespace can delete its local data. This is a development server only.

## 2. Create a fresh hosted database

1. Create a **new, empty** Supabase project. This installer does not upgrade an existing database. Keep a separate staging project. Never apply both the MySQL and PostgreSQL schemas.
2. Open the Supabase SQL Editor and run [database/postgresql.sql](../database/postgresql.sql) as the project database administrator. It creates the `whatsjet_app` role without login, the private `whatsjet` schema, its tables, relationships, reference data and an inactive administrator. If the role or schema exists, stop and inspect it. Do not drop an existing installation.
3. In a trusted terminal use the project's **Connect → Direct connection** or **Session pooler** settings to connect with `psql` as the database administrator. Use the dashboard's actual host and username. Enter passwords only at prompts. Inside psql run the following, setting a new random password for the limited application role.

   ```text
   \password whatsjet_app
   ALTER ROLE whatsjet_app LOGIN;
   SELECT count(*) FROM pg_tables WHERE schemaname = 'whatsjet' AND rowsecurity;
   \q
   ```

   Expect 46 tables. Leave `whatsjet` out of exposed Data API schemas. The server role owns the tables and can access all vendors. The application must enforce tenant checks. Browser roles have no access by design. Do not add public read/write policies. If the host restricts role creation, consult the project administrator.

## 3. Configure a separate PHP server

Use the complete source on a 64-bit Linux host with Composer 2, PHP 8.4 CLI and PHP-FPM, PDO PostgreSQL, BCMath, cURL, fileinfo, GD, intl, mbstring, OpenSSL, XML and ZIP. Ensure PHP sessions work. The setup scripts for disposable databases are unnecessary on this host.

```sh
git clone https://github.com/Sumitdev09/whatsjet-dev.git
cd whatsjet-dev
umask 077
cp -n .env.example .env
test -e storage/whatsjet-form.key || openssl genpkey -algorithm RSA -pkeyopt rsa_keygen_bits:2048 -out storage/whatsjet-form.key
composer install --no-dev --no-scripts --prefer-dist --optimize-autoloader
composer check-platform-reqs --no-dev
```

Update existing entries in the **server's private .env**. Do not duplicate entries. Replace angle brackets locally.

```dotenv
APP_ENV=production
APP_DEBUG=false
APP_URL=https://<your-domain>
FORCE_HTTPS=true
DB_CONNECTION=pgsql
DB_SCHEMA=whatsjet
DB_HOST=<host-from-connect>
DB_PORT=5432
DB_DATABASE=postgres
DB_USERNAME=whatsjet_app
DB_PASSWORD="<application-role-password>"
DB_SSLMODE=require
QUEUE_CONNECTION=database
```

For the **session pooler**, use the pooler host and `whatsjet_app.<project-ref>` as the username. Avoid transaction pooling because Laravel sets a session search path. Use the direct hostname if IPv6 is available. Use `verify-full` with the correct trusted root certificate where available. Do not set a conflicting DB_URL. The database password is different from the Supabase API keys. [Supabase connection guide](https://supabase.com/docs/guides/database/connecting-to-postgres).

On the first installation only, run the commands below. Preserve the same APP_KEY, RSA key and media files across deployments. Keep the site inaccessible to visitors until setup and tests finish.

```sh
php artisan key:generate --force
php artisan package:discover
php artisan whatsjet:activate-admin
php artisan schedule:list
```

Set the document root to `public/`. Use a PHP-FPM or Apache configuration that sends application paths to `public/index.php`, blocks executable uploads and denies hidden files. Grant the runtime access to read the private environment and keys and write to `storage/`, `bootstrap/cache/` and `public/media-storage/`. Keep uploads and storage on persistent volumes. Do not serve the repository root or use the development server in production.

## 4. Enable real services before launch

- Configure the valid seller license, branding, actual prices, timezone, password recovery and SMTP. The example mailer only writes logs. Enable HTTPS and protect backups.
- Run one scheduler with `php artisan schedule:work` under a process manager or run `php artisan schedule:run` every minute via cron. Follow the campaign and webhook processing options in the admin UI. When using the database queue, supervise `php artisan queue:work --sleep=1 --tries=3 --timeout=60`. Check retries and delivery idempotency on staging. Restart workers after deployments.
- Configure Meta WhatsApp Business IDs, permissions, token, callback verification and webhook subscription using the app's settings. Check the HTTPS callback at `/whatsapp-webhook/{vendorUid}` using the actual vendor ID. Use test numbers. Configure real-time broadcasting and only the payment providers you intend to use. Test callbacks in sandbox mode.
- Review dependency advisories and run the [acceptance plan](migration/ACCEPTANCE.md). Back up the database, uploaded files and keys. Confirm recovery before switching traffic.

The database port has been exercised on local PostgreSQL 17. Hosted Supabase connectivity, pooler permissions, providers and exact parity for every workflow still need staging verification. PostgreSQL search and uniqueness can be case-sensitive where MySQL was case-insensitive. Check identifiers and email normalization before importing existing records.
