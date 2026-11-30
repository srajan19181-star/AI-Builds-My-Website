# AI Builds My Website

An evidence-first Laravel/MySQL website builder for the internship assignment. The owner supplies business details, links and files, reviews evidence, approves information, generates an editable site and publishes a public route. The application has Pearl Glass light and Obsidian Glass dark themes, a compact workspace and a three-panel editor. The generated sites use their own design tokens.

## Quick start (Windows / Docker Desktop)

1. Install Docker Desktop with Linux containers, start it, and extract this project folder.
2. Open PowerShell inside the project folder.
3. Run:

```powershell
Copy-Item .env.example .env
notepad .env
```

Set `GEMINI_API_KEY` to your own key from https://aistudio.google.com/apikey. Check that the configurable model names are available for your key and support the intended features. Set a non-default database password if desired. Never commit `.env`.

```powershell
docker compose up --build
```

Open http://localhost:8000 and register. The Docker entrypoint generates a local application key and runs migrations automatically. First build requires internet access for images and Composer dependencies. MySQL and source uploads are stored in Docker volumes. Do not use `docker compose down -v` unless you intend to delete your local data.

Without a Gemini key the app can read ordinary text PDFs, CSV and TXT, accept manual verification, generate a clearly labelled deterministic template, edit and publish locally. Live AI generation, grounded web research, AI extraction and regeneration require a valid key. No mock AI is silently substituted.

## Local setup without Docker

Install PHP 8.2+ (8.4 recommended), Composer 2, MySQL 8+, PHP extensions required by Laravel plus curl, dom, mbstring and pdo_mysql; install Poppler (`pdftotext` on PATH). On Windows you may use a Laravel-compatible PHP distribution and Poppler binaries. Create a MySQL database and account, set DB_* in `.env`, then:

```powershell
Copy-Item .env.example .env # only if it does not exist
composer install
php artisan key:generate
php artisan migrate
php artisan serve
```

If you lack Poppler, text extraction falls back to Gemini for PDFs when configured. The frontend is Blade, CSS and plain JS; there is no Node build dependency. Laravel framework version constraint is ^12.0; Composer resolves the exact versions on first install. Commit the generated composer.lock after verifying the install.

## User workflow

1. Register, create a business with any of the supported inputs.
2. Read sources and run optional live web search. Ordinary websites use a constrained HTTP reader; blocked sites and redirects prompt manual input. Google Business/social links are supplied as research hints, not scraped behind login.
3. Review extracted facts, candidate notes and conflicting values. Select only facts for the intended business; confirm the identity and manually correct or add facts. Choose only authorized photos.
4. Save profile, generate with Gemini or the explicitly labelled non-AI template fallback.
5. Edit headings, verified fact inclusion, corrected fact values, photos, section order and theme. Save or use autosave. AI regeneration proposes a heading and reordering of approved facts for a selected section; accept or reject.
6. Publish with permission; open `/site/{slug}`. Draft changes stay private until republished. Unpublish disables access. Customer enquiries are saved and listed in the workspace.

## Architecture

```text
Blade UI + CSS + JS → Laravel routes/controllers → Eloquent → MySQL
                                    ↓
                      SafeFetch / Research / Gemini
                                    ↓
                     evidence + owner-approved facts
                                    ↓
                  structured draft → published snapshot
```

Data: users 1—N businesses 1—N sources; businesses 1—1 websites 1—N website_versions/enquiries. Facts and evidence links are stored as structured JSON on the business. Uploaded file metadata is in MySQL; binary files are in private persistent storage. Public images are served only when referenced in a published snapshot.

## Testing

```bash
php tests/standalone.php
vendor/bin/phpunit
```

With Docker: `docker compose exec app php tests/standalone.php` and `docker compose exec app vendor/bin/phpunit`. Feature tests use SQLite by default (requires pdo_sqlite); to test with MySQL, use a separate disposable database and adjust phpunit.xml environment variables. Never point RefreshDatabase at production data. Standalone tests do not require Composer.

Use `docs/QA.md` for live integration and UI acceptance checks. `docs/TEST_REPORT.md` states actual checks completed in the delivery environment. `samples/cafe-test.pdf` is fictional and contains intentional conflicts. It is not one of the two real businesses required for the final demonstration.

## Deployment

The Docker Compose configuration is a local demonstration setup, not a hardened production stack. To publish on the internet, deploy Laravel on a PHP-capable host with HTTPS, persistent MySQL and private file storage. Configure the web server document root to `public/`; use PHP-FPM/Nginx or managed PHP hosting, not `artisan serve` in production. Set `APP_ENV=production`, `APP_DEBUG=false`, `APP_URL=https://your-real-domain`, `SESSION_SECURE_COOKIE=true`, and a durable secret `APP_KEY`. Run `composer install --no-dev --optimize-autoloader` and `php artisan migrate --force`. Ensure storage and bootstrap/cache are writable. Configure request/time limits for document processing and a restricted outbound network. Local public URLs work only on your machine; this archive does not include a hosted deployment or demo recording.

## Submission

- Repository: publish this folder to your own GitHub repository after testing; do not upload `.env`.
- Demo: see `DEMO_SCRIPT.md` for the required five-minute video with two real businesses.
- Engineering choices: `DECISIONS.md`.

## Limitations

This is a scoped MVP source delivery, not a verified production deployment. Research runs synchronously with a bounded number of sources; no background queue, progress percentages, advanced OCR, dedicated Google Places API, multi-page site editor, visual history restore, analytics, password reset, or custom domains. Web matching uses grounded candidate notes and explicit owner fact selection, not automated entity clustering. AI generation and regeneration use constrained layout/heading/fact selection instead of freeform marketing copy. PDF page-level provenance and price-table extraction are limited to text evidence. Browser and end-to-end runtime checks require dependency installation. All public sites are noindex by default. See DECISIONS.md for trade-offs.

## Compliance upgrade configuration

Set `TAVILY_API_KEY` privately in `.env` (obtain a key at https://tavily.com). When configured, live search uses Tavily independently of Gemini grounding; otherwise the original Gemini grounding path is used. Search snippets are untrusted evidence and must be reviewed. Select an identity source, confirm each relevant source, then approve individual facts. Use `menu_item` for a complete verified menu row, not an isolated price. Unknown optional details can be omitted. For a new installation copy `.env.example` to `.env` before starting Compose. For an existing installation preserve the original APP_KEY and database credentials, add the new search key, and rebuild once. Rotate exposed keys. The sample PDF is fictional and must not be used as one of the two real businesses in the final demo.

Deployment: set APP_ENV=production, APP_KEY, APP_URL, DB_* and provider keys in the hosting environment; set PORT to the exposed port and mount persistent storage at /app/storage/app. The bundled PHP development server is for demonstration, not long-term production. See docs/UPGRADE.md for acceptance checks and limitations.
