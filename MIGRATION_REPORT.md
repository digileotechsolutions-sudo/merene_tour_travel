# Merene Laravel Migration Report

## Status

The Laravel implementation and deployment configuration are in place, and local runtime validation has now been completed using XAMPP PHP 8.3.37. The migration is still **not production-verified**: the live Railway volume, Docker deployment, and production cutover have not been tested. The legacy SQLite source was not modified.

## Migrated functionality

- Replaced the custom Python WSGI routes with Laravel web routes and controllers for the homepage, standalone About/Services/Destinations/Gallery/Visa Assistance/Contact/Blog pages, service and destination detail pages, `/health`, `/consultations`, `/consultation-received.html`, `/media/{id}`, `/login`, `/logout`, and the protected `/admin` content/inbox pages.
- Converted the existing responsive home and success pages to Blade, added a reduced-motion-aware hero carousel using the local gallery photos, and replaced the remote About Us stock photo with the supplied local team photo. The 15 `IMG/` gallery photos and Merene logo remain in place.
- Added Eloquent models and migrations for administrators, consultation requests, and site content. The content migration retains legacy BLOB media and adds managed storage paths for new uploads; a partial unique index enforces one poster.
- Added Laravel session authentication with hashed passwords, administrator authorization, login throttling, CSRF, server validation, and response security headers. Public registration is disabled.
- Added an explicit, repeatable importer that performs source integrity/schema checks, sets SQLite `query_only`, preserves IDs/timestamps/BLOBs, skips identical rows, and aborts on conflicting IDs. The Railway entrypoint refuses to migrate the legacy SQLite file.
- Added an Apache/PHP 8.3 Railway container, persistent Laravel database/media/session paths, environment example, and installation, import, deployment, and rollback instructions.
- Removed the retired Python runtime files, `requirements.txt`, and Python bytecode cache from this checkout. The original SQLite file remains unchanged for migration/import.

## Data findings

The checked-in `.data/consultations.sqlite` passes SQLite `integrity_check`; both application tables contain zero rows. The live Railway volume was not accessible for inspection. Its contents must be backed up and verified independently before import. The source database was not modified.

## Validation performed

| Check | Result |
| --- | --- |
| Composer manifest JSON parse | Passed |
| PHPUnit XML parse | Passed |
| Composer dependency resolution and Laravel package discovery | Passed |
| PHP syntax checks | Passed (51 application, route, migration, view, test, and bootstrap files) |
| Laravel migrations | Passed against the separate local `database/database.sqlite` |
| `php artisan test` | Passed (13 tests, 262 assertions) |
| Local HTTP and browser smoke checks | Passed: public pages returned HTTP 200; service/destination cards opened detail pages; contact prefilled selections; gallery and About Us assets rendered |
| Asset copy comparison (15 photos and logo, SHA-256) | Passed |
| Bundled SQLite integrity check and table counts | Passed |
| VS Code Problems check on the new Laravel files | No editor errors reported |
| Docker build, browser authentication/submission flows, live-volume import, production cutover | Not run |

Focused Laravel feature tests cover public rendering, local country-flag assets and form values, standalone section and detail pages, consultation validation/storage, admin authentication/authorization, blog editing, gallery upload/replacement/media serving, robots/sitemap/canonical SEO routes, and import preservation/idempotency/conflict handling. See `CPANEL_DEPLOYMENT.md` for hosting prerequisites and deployment steps. The local Laravel server is running at `http://127.0.0.1:8124`; local verification does not replace the required production and live-data checks.

## Cutover requirements

1. Configure a new Laravel SQLite file under `/data/laravel`; never run migrations against `/data/consultations.sqlite`.
2. Back up the entire persistent volume and verify source integrity.
3. Deploy with a generated `APP_KEY`, HTTPS `APP_URL`, and `SESSION_SECURE_COOKIE=true`.
4. Create the Laravel admin account, then run the importer before accepting new consultations. Compare source and target row counts and verify sample legacy media.
5. Run feature tests and public/admin browser checks, verify `/health`, then switch traffic. Retain any existing Python deployment separately and preserve the original SQLite database for rollback.

The original implementation does not send email or expose an API, so neither behavior was invented during migration. The consultation inbox remains the destination for enquiries.
