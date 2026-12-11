# Merene Python-to-Laravel Migration Plan

## Project analysis

- **Backend:** a custom Python WSGI application (`app.py` and `content.py`), not Django, Flask, or FastAPI. It implements `/`, `/health`, `/admin`, `/admin/content`, `/consultations`, and `/media/{id}`.
- **Public functionality:** responsive travel-agency landing page; destinations select the matching enquiry destination; client-side enquiry feedback; consultation form; dynamic gallery, blog, and poster content; contact links to phone, email, WhatsApp, and Google Maps.
- **Admin functionality:** HTTP Basic authentication using username `admin` and `MERENE_ADMIN_PASSWORD`; dashboard lists up to 200 latest enquiries and allows create/update/remove for gallery images, blog posts, and the single poster. Failed admin logins are rate-limited in process.
- **Input/storage behavior:** enquiry fields are validated then persisted; the browser combines phone, departure date, traveller count, assistance, and message into `help_needed`. Gallery/poster uploads accept JPG and PNG only, currently stored as SQLite BLOBs. Blog posts are text. No email is sent by the server.
- **Database:** `.data/consultations.sqlite` contains `consultation_requests` (`id`, `created_at`, `name`, `email`, `country_of_interest`, `help_needed`) and `site_content` (`id`, `kind`, `title`, `body`, `mime`, `media`), plus the partial unique index `one_poster` enforcing one poster. There are no foreign keys or user tables. The bundled database passes `PRAGMA integrity_check` and both application tables have zero rows. The live Railway volume may contain records absent from this checkout.
- **Frontend/assets:** `website/index.html` contains the complete Blade-convertible markup, inline CSS, and vanilla JavaScript; `website/consultation-received.html` is the success page. `website/MERENE LOGO.jpeg` and all `IMG/` files must remain available. Fonts, travel photography, WhatsApp, and maps are external integrations/links.
- **Configuration/deployment:** current Railway deployment runs Gunicorn and requires `MERENE_SITE_ORIGIN`, `MERENE_ADMIN_PASSWORD`, and a persistent volume (`RAILWAY_VOLUME_MOUNT_PATH` or `MERENE_DATA_DIR`); Railway supplies `PORT`. The original DB is `consultations.sqlite`. This checkout has Node but no PHP or Composer, so PHP execution, Composer installation, and Laravel test execution cannot be performed here unless the runtime is made available.

## Target architecture

- Use Laravel 12 with PHP 8.2+ and Blade, compatible with common PHP hosting; use Laravel's session authentication, CSRF, validation, throttling, and Eloquent.
- Keep SQLite and preserve the original table columns and numeric IDs during import. Use Laravel-managed media files while retaining the legacy BLOB column for a safe, non-destructive import/cutover.
- Keep the legacy SQLite file read-only. Point Laravel at a separate database under the persistent volume; never run Laravel migrations against or overwrite `consultations.sqlite`.
- Do not add registration, unimplemented API endpoints, email delivery, or background jobs. There is no source behavior for these features to migrate.

## Incremental implementation and verification

1. Establish the plan and schema/data inventory (complete before implementation).
2. Create the Laravel project structure, PHP dependency manifest, environment example, and Railway container/startup configuration.
3. Add Eloquent models and migrations for administrators, consultation requests, and site content. Preserve source identifiers and content semantics; enforce the single-poster rule.
4. Implement a repeatable Artisan import command that reads the old SQLite DB without writing to it, retains record IDs/timestamps, transfers media safely, skips identical already-imported IDs, aborts on conflicting target IDs, and reports counts/errors.
5. Add login/logout, admin authorization middleware, login throttling, dashboard, content management, and consultation inbox. Do not expose public account creation.
6. Port public routes, consultation validation/storage, content rendering, and media responses into controllers/services. Keep existing public URLs and form behavior.
7. Convert the complete existing home and confirmation pages to Blade without changing layout, styles, responsive behavior, navigation, or external contact integrations; preserve the supplied image assets.
8. Document local installation, safe legacy import, Railway environment setup, persistent storage, admin creation, cutover, rollback, and deployment.
9. Run available syntax, migration, import/idempotency, route, auth/authorization, form, upload/media, and browser checks. Test against a copied fixture, never the source DB. Do not claim completion for checks blocked by missing PHP/Composer or production-only data.

## Data safety and cutover

Keep `/data/consultations.sqlite` unchanged and available for rollback. Configure a separate Laravel SQLite DB and persistent upload directory under `/data`; take a backup before production import. Run the import explicitly against the legacy database, verify source/target row and media counts, then switch traffic only after checks pass. Keep the legacy data intact after cutover.

After implementation, the Python runtime files, dependency manifest, and bytecode cache were removed from the checkout as requested. The original database and static HTML/assets remain untouched; retain any existing Python deployment separately until Laravel validation and cutover are complete.
