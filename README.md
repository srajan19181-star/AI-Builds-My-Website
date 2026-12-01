# AI Builds My Website

**Turn business information into an editable website — with AI-powered research, evidence verification and publishing.**

![Laravel](https://img.shields.io/badge/Laravel-12-FF2D20?logo=laravel&logoColor=white) ![PHP](https://img.shields.io/badge/PHP-8.2%2B-777BB4?logo=php&logoColor=white) ![MySQL](https://img.shields.io/badge/MySQL-8-4479A1?logo=mysql&logoColor=white) ![Docker](https://img.shields.io/badge/Docker-Ready-2496ED?logo=docker&logoColor=white) ![Gemini](https://img.shields.io/badge/AI-Gemini-4285F4) ![Tavily](https://img.shields.io/badge/Search-Tavily-2563EB)

[Repository](https://github.com/srajan19181-star/AI-Builds-My-Website) · [Engineering decisions](DECISIONS.md) · [Quick start](#quick-start-recommended-docker) · [Troubleshooting](#troubleshooting)

## 🚀 Live Demo

[![Live Demo](https://img.shields.io/badge/Live%20Demo-Visit%20Website-7C3AED?style=for-the-badge&logo=railway&logoColor=white)](https://ai-builds-my-website-production-617fd44c.up.railway.app/)

**Live Website:** [AI Builds My Website](https://ai-builds-my-website-production-617fd44c.up.railway.app/)

The application is deployed on Railway using Laravel, MySQL, and Docker, with Google Gemini and Tavily API integration.

> Hosted on Railway's free tier. Availability is subject to hosting and API usage limits.

## Overview

AI Builds My Website is an evidence-first website builder developed for a full-stack development internship assignment. Business owners provide their business name, city, links and supporting files. The application collects evidence, extracts structured facts, requests clarification where necessary, and generates an editable website from approved information.

Unlike a generator that treats AI output as verified truth, this application separates research, owner approval, generation and publication. Its central design principle is **never invent business facts**.

The workspace offers Pearl Glass (light) and Obsidian Glass (dark) themes and a three-panel editor. Generated websites have independent design tokens appropriate to their content.

## Contents

- [Features](#features)
- [Technology stack](#technology-stack)
- [Quick start](#quick-start-recommended-docker)
- [Environment configuration](#environment-configuration)
- [Installation without Docker](#installation-without-docker)
- [Using the application](#using-the-application)
- [Architecture](#architecture)
- [Testing](#testing)
- [Troubleshooting](#troubleshooting)
- [Deployment](#deployment)
- [Limitations and roadmap](#limitations-and-roadmap)
- [Submission and documentation](#submission-and-documentation)

## Features

| Feature | What it does |
| --- | --- |
| Business onboarding | Accepts business details, website and social links, Google Business hints and supporting files. |
| Live research | Uses Tavily when configured, otherwise the Gemini grounding path. |
| Document extraction | Reads ordinary text PDFs, CSV and TXT; Gemini supports AI extraction when configured. |
| Identity verification | Requires the owner to confirm the intended business and relevant sources. |
| Conflict resolution | Presents conflicting values and missing information for owner review. |
| AI generation | Produces a structured website using approved facts and constrained layout choices. |
| Visual editor | Supports headings, fact inclusion and corrections, photos, section ordering and themes. |
| Section regeneration | Proposes a new heading and ordering of approved facts for a selected section. |
| Publishing | Creates a public route backed by a published snapshot; draft changes remain separate. |
| Enquiries | Stores customer enquiries and displays them in the workspace. |
| Template fallback | Provides an explicitly labelled non-AI generation option. |

## Technology stack

| Layer | Technology |
| --- | --- |
| Backend | PHP 8.2+, Laravel 12, Eloquent ORM |
| Frontend | Blade, CSS, vanilla JavaScript (no Node build required) |
| Database | MySQL 8+ |
| AI | Google Gemini API |
| Web research | Tavily API / Gemini grounding |
| PDF extraction | Poppler (`pdftotext`), Gemini fallback when configured |
| Local infrastructure | Docker Desktop / Docker Engine with Compose v2 |
| Testing | Standalone PHP checks, PHPUnit |

## Quick start (recommended: Docker)

### 1. Prerequisites

Install [Git](https://git-scm.com/downloads) and [Docker Desktop](https://www.docker.com/products/docker-desktop/) (Windows/macOS) or Docker Engine with the Compose plugin (Linux). Start Docker and use Linux containers on Windows.

```bash
git --version
docker --version
docker compose version
```

### 2. Clone the repository

```bash
git clone https://github.com/srajan19181-star/AI-Builds-My-Website.git
cd AI-Builds-My-Website
```

### 3. Create the environment file

Windows PowerShell:

```powershell
Copy-Item .env.example .env
notepad .env
```

macOS/Linux:

```bash
cp .env.example .env
nano .env
```

For an existing installation, edit the existing `.env` instead of overwriting it. Configure the provider keys as described below. Preserve existing database credentials and `APP_KEY` when upgrading.

### 4. Build and start

```bash
docker compose up -d --build
docker compose ps
docker compose logs --tail=100 app
```

The first build requires internet access for container images and Composer dependencies. The Docker entrypoint generates a local application key if needed and runs migrations automatically. Wait until the application and database are ready.

### 5. Open the application

Visit **http://localhost:8000**, register an account and create your first business.

Useful commands:

```bash
docker compose logs -f app
docker compose exec app php artisan optimize:clear
docker compose exec app php artisan migrate:status
docker compose stop
docker compose start
```

Use `Ctrl+C` to exit the log viewer. To remove containers without deleting named volumes, use `docker compose down`. **Do not use `docker compose down -v` unless you intentionally want to erase local database and upload data.**

## Environment configuration

Obtain your own [Gemini API key](https://aistudio.google.com/apikey) and [Tavily API key](https://tavily.com). Edit the corresponding values in `.env` using `.env.example` as the authoritative list of supported settings.

| Variable | Local configuration / purpose |
| --- | --- |
| `APP_ENV` | `local` |
| `APP_DEBUG` | `false` (enable temporarily only for local debugging) |
| `APP_URL` | `http://localhost:8000` |
| `APP_KEY` | Generated on initial Docker startup; preserve afterwards |
| `DB_CONNECTION` | `mysql` |
| `DB_HOST` | `db` inside Compose; usually `127.0.0.1` outside Docker |
| `DB_PORT` | `3306` |
| `DB_DATABASE` | Match Compose / your MySQL database |
| `DB_USERNAME` | Match Compose / your MySQL account |
| `DB_PASSWORD` | Match Compose / your MySQL account |
| `GEMINI_API_KEY` | Your private Gemini key |
| `GEMINI_MODEL` | A supported model available to your key |
| `GEMINI_RESEARCH_MODEL` | A supported research model available to your key |
| `TAVILY_API_KEY` | Your private Tavily key |

Keep the database settings supplied by `.env.example` for a standard Docker installation unless you deliberately configure matching credentials. Model availability and quotas depend on your provider account; do not assume a model name is universally available.

After editing configuration:

```bash
docker compose up -d --build
docker compose exec app php artisan optimize:clear
```

### Can I run without API keys?

Yes. Ordinary text PDF/CSV/TXT extraction, manual verification, the labelled deterministic template, editing and local publishing can be used without Gemini. AI generation, AI extraction and regeneration require Gemini. Tavily enables independent live search; without it, Gemini grounding is the research fallback when supported. No mock AI is silently substituted.

## Installation without Docker

Install PHP 8.2+ (8.4 recommended), Composer 2, MySQL 8+, Laravel-required PHP extensions (including curl, dom, mbstring and pdo_mysql), and Poppler with `pdftotext` on PATH. Ensure any additional extensions required by Composer are installed.

Create a MySQL database and user with privileges on that database. Create `.env` using the platform-specific command above, configure `DB_*` for your local server, and add provider keys if needed.

```bash
composer install
php artisan key:generate
php artisan migrate
php artisan serve
```

Run `key:generate` only for a new installation without an existing application key. Open the URL printed by Artisan (normally http://127.0.0.1:8000). Set `APP_URL` to match. If Poppler is unavailable, PDF extraction can fall back to Gemini when configured. No npm installation or frontend compilation is required. Commit the generated `composer.lock` after verifying dependencies if it is not already tracked.

## Using the application

1. **Register and create a business.** Enter its name and city, add available links and upload relevant documents or authorized photos.
2. **Research.** Read supplied sources and optionally enable live web search. Google Business and social links are research hints, not authenticated scraping targets.
3. **Verify.** Select the correct identity source, confirm relevant sources and approve individual facts. Resolve conflicts and provide missing information manually where possible. Use `menu_item` for a complete verified menu row rather than an isolated price.
4. **Generate.** Save the profile and generate with Gemini, or explicitly choose the non-AI template fallback.
5. **Customize.** Edit headings, approved facts, photos, section order and theme. Save changes or use autosave. Regenerate a selected section and accept or reject its proposal.
6. **Publish.** Publish with the business owner's permission and open `/site/{slug}`. Unpublish to disable public access. Republish to make draft changes visible.

### Handling difficult inputs

| Situation | Application approach |
| --- | --- |
| Similar business names | Owner confirms identity and source relevance. |
| Conflicting hours or phone numbers | Owner selects or corrects the value before approval. |
| Missing information | Ask for clarification or omit unknown optional details. |
| Blocked social pages | Use available evidence or manual input rather than bypassing restrictions. |
| Unavailable AI provider | Retry after resolving the issue or use the explicitly labelled template. |

## Architecture

```mermaid
flowchart TD
    A[Blade UI / CSS / JavaScript] --> B[Laravel routes and controllers]
    B --> C[Eloquent / MySQL]
    B --> D[SafeFetch / Research / Gemini]
    D --> E[Evidence and extracted facts]
    E --> F[Owner verification]
    F --> G[Structured website draft]
    G --> H[Visual editor]
    H --> I[Published snapshot]
    I --> J[Public website route]
```

Users own businesses; businesses have sources and a website; websites have versions and enquiries. Facts and evidence links are structured JSON on the business. File metadata is stored in MySQL and binary files in private persistent storage. Public images are served only when referenced by a published snapshot.

## Testing

Docker:

```bash
docker compose exec app php tests/standalone.php
docker compose exec app vendor/bin/phpunit
```

Without Docker:

```bash
php tests/standalone.php
```

```bash
# macOS/Linux
vendor/bin/phpunit
```

```powershell
# Windows PowerShell
.\vendor\bin\phpunit.bat
```

Standalone checks do not require Composer. Feature tests use SQLite by default and require `pdo_sqlite`. For MySQL testing, use a separate disposable database and adjust `phpunit.xml`. Never run `RefreshDatabase` against production or valuable local data.

Manual acceptance checks: register, create a business, extract facts, resolve a conflict, confirm identity, generate, edit, regenerate, publish, verify access without login, republish and unpublish. Test live provider integrations with your own keys. See [QA guide](docs/QA.md), [test report](docs/TEST_REPORT.md) and [upgrade checks](docs/UPGRADE.md) for the project's documented checks and results.

The included `samples/cafe-test.pdf` is fictional and intentionally contains conflicting facts. Use it for testing only, not as one of the two real businesses required in the final demonstration.

## Troubleshooting

| Problem | What to check |
| --- | --- |
| Docker daemon unavailable | Start Docker Desktop / Docker Engine. |
| Port 8000 already in use | Stop the conflicting process or adjust the Compose host port and APP_URL. |
| MySQL connection refused | Check `docker compose ps`, database logs and `DB_HOST=db` inside Compose. |
| Database access denied | Match credentials with the existing MySQL volume; changing `.env` alone may not change an existing MySQL account. |
| Missing PHP extension | Rebuild the supplied Docker image or install the required extension locally. |
| Gemini 404 | Verify the configured model exists and supports the intended operation. |
| Gemini 429 | Check quota/rate limits and retry after the provider's recommended delay. |
| Invalid AI structured output | Retry generation; if unavailable, use the labelled template fallback. |
| No grounded research | Check Tavily/Gemini configuration, quota and source accessibility. |
| Changes to `.env` not reflected | Recreate containers as needed and clear Laravel caches. |

Diagnostics:

```bash
docker compose ps
docker compose logs --tail=100 db
docker compose logs --tail=100 app
docker compose exec app php artisan optimize:clear
```

Never share logs containing secrets or private business data.

## Security and data persistence

- Never commit `.env`, real API keys, private uploads or database dumps.
- Keep `.env.example` populated with safe placeholders only. Rotate any exposed credentials.
- Treat web snippets and extracted documents as untrusted evidence; approve facts before publishing.
- Preserve Docker volumes and the application key across restarts and upgrades.
- Use authorized business photos and obtain permission before publishing real business websites.
- Public sites are `noindex` by default; this is not an access-control mechanism.

## Deployment

The supplied Compose configuration is for local demonstration, not hardened production. Local URLs are not accessible on the public internet. A hosted deployment requires a PHP-capable host, HTTPS, persistent MySQL and private file storage.

Configure the host with `APP_ENV=production`, `APP_DEBUG=false`, a real HTTPS `APP_URL`, `SESSION_SECURE_COOKIE=true`, a durable `APP_KEY`, database credentials and provider keys. Configure `PORT` if required by the hosting platform and persistent storage at `/app/storage/app` for the bundled container layout. Ensure `storage` and `bootstrap/cache` are writable.

```bash
composer install --no-dev --optimize-autoloader
php artisan migrate --force
php artisan optimize
```

Use PHP-FPM/Nginx or managed PHP hosting with document root `public/`, not `artisan serve` or the bundled PHP development server for long-term production. Configure request/time limits, restricted outbound networking, backups and monitoring. A live deployment is not claimed here.

## Limitations and roadmap

This project is a scoped MVP. Research is synchronous and bounded; there is no background queue or percentage-based progress tracking. Google Business integration uses research hints rather than a dedicated Places API. Entity matching relies on explicit owner verification rather than automated clustering. AI generation and regeneration are constrained to layout, heading and approved fact selection rather than unrestricted marketing copy. PDF page-level provenance, OCR and price-table extraction are limited.

Potential next steps include background research jobs, improved document/table extraction, dedicated business listing integration, stronger automated entity matching, multi-page editing, visual version restore, analytics, password reset and custom domains. These are proposed improvements, not implemented features. See [DECISIONS.md](DECISIONS.md) for trade-offs.

## Submission and documentation

| Resource | Location |
| --- | --- |
| Source code | [GitHub repository](https://github.com/srajan19181-star/AI-Builds-My-Website) |
| Environment template | [.env.example](.env.example) |
| Engineering decisions | [DECISIONS.md](DECISIONS.md) |
| Demo recording guide | [DEMO_SCRIPT.md](DEMO_SCRIPT.md) |
| Acceptance checks | [docs/QA.md](docs/QA.md) |
| Test report | [docs/TEST_REPORT.md](docs/TEST_REPORT.md) |
| Upgrade guide | [docs/UPGRADE.md](docs/UPGRADE.md) |

**Demo video:** Add the final shareable video URL here. The assignment requires a video of no more than five minutes demonstrating two real businesses.

---

Developed by **Srajan Umrao** as a full-stack development internship assignment.

## Live Demo

**Live Application:** [AI Builds My Website](https://ai-builds-my-website-production-617fd44c.up.railway.app/)

The application is deployed on Railway using Docker, Laravel and MySQL.

> Hosted on Railway's free tier. Availability is subject to hosting and API usage limits.

