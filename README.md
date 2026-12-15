# WhatsJet 7.2.5

Independent development copy of the LivelyWorks WhatsJet release. The application runs on Laravel 12 and ships with compiled browser assets. Use requires a valid LivelyWorks license. Preserve the original copyright notices. Public access does not grant an additional software license.

## Free preview with Supabase

[Preview on Render Free](docs/RENDER-FREE.md) using the Blueprint path `render-free.yaml`. This single web service sleeps when idle. Keep the generated deployment key safe. Local files are temporary.

## Launch the original app with Supabase and a paid disk

**[Start the guided setup](docs/LAUNCH.md)** · [Deploy to Render](https://render.com/deploy?repo=https://github.com/Sumitdev09/whatsjet-dev)

Use a new Supabase project. Render runs PHP and sets up the database, keys, first administrator, background jobs and persistent storage on first startup. Render charges for this configuration. You can review the price before deploying. No Lovable rebuild, terminal or SQL editor is needed.

## Other ways to work with the code

- **Keep the Laravel application and use Supabase** — Follow [the PostgreSQL guide](docs/SUPABASE.md). For a private local preview open [Codespaces](https://codespaces.new/Sumitdev09/whatsjet-dev), run `bash bin/codespace`, then run `php artisan whatsjet:activate-admin` in another terminal. Open port 8088 at `/auth/login`. This preview uses a local database.
- **Migrate into Lovable** — Download [the migration ZIP](https://raw.githubusercontent.com/Sumitdev09/whatsjet-dev/downloads/WhatsJet-Lovable.zip), read [the import guide](docs/LOVABLE.md), and use [the prompt](docs/LOVABLE-PROMPT.txt). Lovable rebuilds the application. Verify the result against the [acceptance plan](docs/migration/ACCEPTANCE.md).
- **Run the original database type** — Use the manual MySQL instructions below or run `bash bin/dev` in a fresh Linux checkout with Docker Compose v2 and OpenSSL. Run `bash bin/dev logs` until the server is ready, then `bash bin/dev admin`. Open http://127.0.0.1:8088/auth/login and stop with `bash bin/dev stop`. Keep the generated local environment files with the database volume. Use separate checkouts for the two local development stacks.

GitHub stores the source. A live deployment also requires a PHP host, HTTPS, persistent storage, workers and server-side provider credentials. Never commit real keys or database exports.

## Repository layout

| Path | Contents |
| --- | --- |
| `app/Yantrana/` | WhatsJet components, helpers and Laraware code |
| `config/`, `routes/` | Application settings, HTTP routes and console commands |
| `resources/` | Blade templates, JavaScript sources and translations |
| `public/` | Web root, entry point and bundled assets |
| `database/data-schema.sql` | Fresh database schema with country and role data and an inactive administrator |
| `docs/Upgrade-Guides/` | Original, version-specific upgrade notes and SQL files |
| `storage/`, `public/media-storage/` | Local runtime files and uploads |

## Fresh local installation with MySQL or MariaDB

Use 64-bit PHP 8.2 or later within PHP 8, Composer 2, OpenSSL and MySQL or MariaDB. Enable PDO MySQL, BCMath, cURL, fileinfo, GD, intl, mbstring, OpenSSL, XML and ZIP. The setup below uses a POSIX shell. Point the web server only at `public/`.

1. From a fresh checkout, create local settings and a unique RSA form key. Skip key generation when restoring an existing installation. Keep keys in a secure backup.

   ```sh
   cp .env.example .env
   (umask 077 && test ! -e storage/whatsjet-form.key && openssl genpkey -algorithm RSA -pkeyopt rsa_keygen_bits:2048 -out storage/whatsjet-form.key)
   composer install --no-scripts
   composer check-platform-reqs
   ```

2. Create an **empty** database and a dedicated user with access to it. Set the database credentials and application URL in `.env`. Import the schema once, replacing the example username and database name as needed. The application reads its settings from the database during startup.

   ```sh
   mysql -h 127.0.0.1 -u whatsjet -p whatsjet < database/data-schema.sql
   ```

3. Ensure PHP can write to `storage/`, `bootstrap/cache/` and `public/media-storage/`. Generate the Laravel application key once, discover the packages and activate the initial administrator from an interactive terminal.

   ```sh
   php artisan key:generate
   php artisan package:discover
   php artisan whatsjet:activate-admin
   php artisan serve --host=127.0.0.1 --port=8000
   ```

4. Open [the local application](http://127.0.0.1:8000) and sign in with the email and password entered during activation. The activation command only works on the uninitialized administrator row. Configure licensing, mail, WhatsApp credentials and any required workers or scheduled tasks according to your licensed deployment. The sample settings log outgoing mail locally.

## Import and maintenance notes

- The repository contains the unpacked application. The original ZIPs, nested Git pointers, generated caches, `.env` and installed `vendor/` tree are excluded. The supplied JavaScript and CSS are already built.
- The original release had no lockfile. `composer.lock` records the 170 package versions and references reconstructed from its `vendor/composer/installed.json`. If an upstream archive is unavailable, restore `vendor/` from the licensed 7.2.5 `source.zip` and run `composer install --no-scripts` to refresh autoloading. Review dependencies before production use, including the abandoned `box/spout` package.
- The shared form private key and default administrator credentials have been removed. The server now reads the local RSA key and passes its public key to the browser. When restoring, retain the original Laravel application key, use a matching form key for all app servers and update mobile clients that embed the public key.
- Back up existing installations before upgrades. Do not import the fresh schema over live data or run historical upgrade scripts on a fresh install. Review each applicable guide and preserve local configuration, keys, translations, uploads and custom changes.
- For deployment use HTTPS, set `APP_ENV=production`, turn debugging off and configure mail delivery. Keep secrets, database exports and runtime files outside Git.

## Smoke checks

On an isolated test database with the schema imported, run the following checks.

```sh
php artisan view:cache
php vendor/bin/phpunit tests/Unit tests/Feature/ExampleTest.php
php artisan view:clear
```

Use a disposable database for the full suite. Some of the bundled Laravel feature tests use `RefreshDatabase`, which can drop tables.
