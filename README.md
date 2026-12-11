# Merene Tour and Travel (Laravel)

The site now runs on Laravel 12, PHP 8.2+, Blade, and SQLite. Home, About, Services, Destinations, Gallery, Visa Assistance, Contact, and Blog each have standalone pages; service and destination cards open dedicated detail pages. The consultation flow, poster, admin inbox, and existing contact integrations are retained. The retired Python runtime and its dependency manifest have been removed from this checkout. The original SQLite database is retained unchanged for the explicit data import; keep the old deployed service available separately until Laravel is verified.

## Local setup

Requirements: PHP 8.2+, Composer, and PDO SQLite.

```sh
Copy-Item .env.example .env
if (-not (Test-Path database\database.sqlite)) { New-Item -ItemType File database\database.sqlite | Out-Null }
composer install
php artisan key:generate
php artisan migrate
php artisan merene:admin:create admin@example.com
php artisan serve
```

Set a unique administrator password of at least 16 characters when prompted. Visit `http://127.0.0.1:8000`; `/admin` redirects to the login form. No public registration is provided.

If XAMPP's PHP is not on `PATH`, run Artisan with `& 'C:\xampp\php\php.exe' artisan ...` instead of `php artisan ...`.

## Manage blog and gallery content

Create an administrator with `php artisan merene:admin:create admin@example.com`, then use the **Admin Login** link in the site footer or open `/admin`. The dashboard lets administrators add, edit, and remove blog posts and gallery uploads. Existing gallery uploads can be replaced without changing their public media URLs. The admin area requires login; public registration is disabled.

## Import existing data safely

The original database is `.data/consultations.sqlite` locally and is normally `/data/consultations.sqlite` on the existing Railway volume. Configure Laravel to use a *different* database file before importing:

```dotenv
DB_CONNECTION=sqlite
DB_DATABASE=/data/laravel/database.sqlite
MERENE_LEGACY_DATABASE=/data/consultations.sqlite
MEDIA_STORAGE_PATH=/data/media
```

For a local Windows PowerShell run, choose a separate target location and update `.env` accordingly:

```powershell
New-Item -ItemType Directory -Force C:\merene-data\laravel, C:\merene-data\media | Out-Null
# Set DB_DATABASE=C:\merene-data\laravel\database.sqlite,
# MEDIA_STORAGE_PATH=C:\merene-data\media in .env.
php artisan migrate
php artisan merene:import-legacy 'C:\path\to\consultations.sqlite'
```

On Linux, use the attached persistent directory and explicitly run migrations/import:

```sh
mkdir -p /data/laravel /data/media
php artisan migrate --force
php artisan merene:import-legacy /data/consultations.sqlite
```

The import command checks source integrity and schema, opens its source connection query-only, preserves the original record IDs/timestamps/content/BLOBs, and skips identical IDs on repeated runs. If an ID already exists with different target data, the transaction aborts rather than overwriting either side. It does not import admin credentials. Create the Laravel administrator separately. Back up the volume first and run the import before allowing new consultations, then compare source/target counts before cutover. Never point `DB_DATABASE` at the legacy source.

## Railway deployment

1. Deploy this repository using its included `Dockerfile`.
2. Attach a persistent Railway volume at `/data`. The container keeps the old `/data/consultations.sqlite` untouched; Laravel uses `/data/laravel/database.sqlite`, `/data/media`, and `/data/sessions`.
3. Configure `APP_KEY` (generate with `php artisan key:generate --show` in a trusted local environment), `APP_URL` (the HTTPS Railway origin), `APP_ENV=production`, `APP_DEBUG=false`, and `SESSION_SECURE_COOKIE=true`. Do not put an administrator password in source control or require the old `MERENE_ADMIN_PASSWORD`.
4. Deploy and wait for `/health` to pass. Startup runs Laravel migrations only against its separate database.
5. From a service shell, create the administrator with `php artisan merene:admin:create admin@example.com`. To reset an existing account, use `--reset-password`.
6. If migrating live data, run `php artisan merene:import-legacy /data/consultations.sqlite`, verify both tables and media, and then direct traffic to this service. Keep the original file and old deployment available for rollback.

The container reads Railway's `PORT`. Do not run multiple replicas with SQLite/file sessions unless the database, media, and session configuration is deliberately changed for shared storage.

## cPanel deployment

Follow [CPANEL_DEPLOYMENT.md](./CPANEL_DEPLOYMENT.md) for PHP/SQLite requirements, secure document-root setup, production environment configuration, legacy data import, verification, and Google Search Console submission. Confirm the cPanel host provides PDO SQLite before deploying; do not point this SQLite-configured project at MySQL by changing `.env` alone.

## Verification

Run the focused Laravel feature suite with:

```sh
php artisan test
```

It covers public rendering, standalone section/detail pages and navigation, destination/service contact prefills, consultation validation/persistence, hashed admin authentication and role checks, blog editing, gallery uploads/replacement/media serving, and safe/idempotent import. External Google Maps, Google Fonts, Unsplash, and WhatsApp links remain third-party integrations; consultation delivery is stored in the admin inbox and does not send email, matching the original application.
