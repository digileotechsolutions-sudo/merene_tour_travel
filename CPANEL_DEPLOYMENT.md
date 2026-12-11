# cPanel deployment checklist

This project is configured for Laravel 12, PHP 8.2+, and SQLite. It requires `pdo_sqlite` and `fileinfo`. Confirm your cPanel account provides those PHP extensions before deploying; this project is not configured for MySQL/MariaDB, and changing `DB_CONNECTION` alone will not make it compatible.

## 1. Prepare the hosting account

1. Back up the current site and original database. Keep the existing deployment and database untouched until the Laravel site is verified.
2. In cPanel MultiPHP Manager, select PHP 8.2 or newer for the domain. Confirm `pdo_sqlite` and `fileinfo` are enabled. If Terminal/SSH is available, run `composer check-platform-reqs --no-dev` after installing dependencies.
3. Enable SSL/AutoSSL and use the final HTTPS domain in `APP_URL`.
4. Prefer setting the domain document root to the Laravel `public` directory. Keep the rest of the Laravel project outside `public_html`.

If cPanel does not allow a custom document root, keep the application outside `public_html`, copy only the contents of its `public` directory into `public_html`, copy `public/.htaccess` as well, and update `public_html/index.php` to require the app's absolute `vendor/autoload.php` and `bootstrap/app.php` paths. Never put `.env`, `vendor`, `storage`, or the application source tree inside the public document root.

## 2. Upload and install

Upload the project files, including `vendor` only if you cannot run Composer on the host. Do not upload `.env` from a development machine. From the project root in cPanel Terminal:

```sh
composer install --no-dev --no-interaction --prefer-dist --optimize-autoloader
composer check-platform-reqs --no-dev
```

Set ownership and permissions so the cPanel PHP process can write to `storage`, `bootstrap/cache`, the SQLite database directory, and the media directory. Use the hosting account's normal user/group permissions; do not use `777`.

## 3. Configure production environment

Create a production `.env` in the private project root. Keep the SQLite database and uploaded media outside the public document root, for example:

```dotenv
APP_NAME="Merene Tour and Travel"
APP_ENV=production
APP_DEBUG=false
APP_URL=https://your-domain.example
APP_KEY=

DB_CONNECTION=sqlite
DB_DATABASE=/home/CPANEL_USER/merene-private/database.sqlite
DB_FOREIGN_KEYS=true

MEDIA_STORAGE_PATH=/home/CPANEL_USER/merene-private/media
FILESYSTEM_DISK=local
SESSION_DRIVER=file
SESSION_SECURE_COOKIE=true
CACHE_STORE=file
QUEUE_CONNECTION=sync
LOG_CHANNEL=single
```

Replace the example domain and account paths with the actual cPanel values. Create the private data and media directories and the SQLite database file before running migrations. Generate `APP_KEY` once on the server with `php artisan key:generate`; retain the same key during future updates. Do not share or commit `.env`.

## 4. Migrate and preserve existing data

Run this only if importing the original SQLite database:

1. Copy the original database to a private path on the cPanel account. Do not move, edit, or overwrite the original.
2. Set `MERENE_LEGACY_DATABASE` in `.env` to that copied source file. Ensure `DB_DATABASE` points to a different, new SQLite target file.
3. Run:

   ```sh
   php artisan migrate --force
   php artisan merene:import-legacy "$MERENE_LEGACY_DATABASE"
   ```

4. Review the import counts and verify consultations, blog/gallery content, and uploaded media before switching traffic. Keep the source backup and old site available for rollback.

If no legacy data is being imported, omit `MERENE_LEGACY_DATABASE` and run only the migrations. Create the administrator interactively with `php artisan merene:admin:create admin@example.com`; set a unique password when prompted.

## 5. Cache and verify

After the final `.env` is in place:

```sh
php artisan optimize:clear
php artisan config:cache
php artisan view:cache
```

Check the HTTPS homepage, `/health`, `/login`, `/admin`, `/robots.txt`, and `/sitemap.xml`; submit a test consultation and verify the admin inbox and gallery uploads. Confirm the storage directories remain writable after deployment. Updates to `.env` require clearing and rebuilding the config cache.

The site publishes a sitemap and canonical URLs using `APP_URL`. After the domain is live, verify ownership in Google Search Console and submit `https://your-domain.example/sitemap.xml`. Search engines decide when pages are indexed; deployment alone does not guarantee immediate indexing.

## Deployment limitation

This is a preparation guide, not a completed cPanel deployment. The hosting domain, cPanel access, PHP extensions, and account paths have not been provided or verified. Do not switch DNS or remove the current deployment until the cPanel checks and data verification above pass.
