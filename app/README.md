# Global Gates Consultant — Laravel application

Immigration / visa consultancy website: bilingual public site (English + Urdu, RTL), an eligibility
checker, consultation booking, a client case tracker and a full admin panel.

- **Stack:** Laravel 12 · PHP 8.2+ · Blade + Tailwind CSS (compiled locally, self-hosted fonts) ·
  jQuery + DataTables (self-hosted) · Yajra Laravel DataTables · session-based bilingual toggle.
- **UI:** Blade only (no React/Vue/Inertia). Controllers are thin; business logic lives in services.
- **Conventions:** see [`AGENTS.md`](AGENTS.md). Build history and rule exceptions: [`docs/PROGRESS.md`](docs/PROGRESS.md).

## Requirements

- PHP 8.2+ with `pdo_sqlite` (demo) or `pdo_mysql` (production)
- Composer
- Node.js 18+ and npm

## Setup

The easiest path is the top-level launcher (`../START-WEBSITE.bat` or `../START-WEBSITE.sh`), which runs
all of the steps below automatically. To do it manually:

```bash
cp .env.example .env
php artisan key:generate
composer install
npm install
npm run build
php artisan migrate:fresh --seed
php artisan serve
```

Then open <http://127.0.0.1:8000>.

The demo database is SQLite (`database/database.sqlite`) so there is nothing to configure.
For production switch `DB_CONNECTION` to `mysql` in `.env` (see "Launch TODO" below).

### Demo logins / data

| What | Value |
|---|---|
| Admin (owner) | `admin@globalgates.test` / `password` |
| Admin panel | `/admin` |
| Case tracker demo codes | `GG-DEMO-0001`, `GG-DEMO-0002`, `GG-DEMO-0003` |

All demo content (countries, programs, blog posts, stories, leads, cases) is clearly seeded by
`database/seeders`. Items that are placeholders are prefixed with "Demo —".

## Public site

| Page | Route |
|---|---|
| Home | `/` |
| About, Services, Success Stories | `/about`, `/services`, `/success-stories` |
| Countries | `/countries/{slug}` (New Zealand, Ireland, Australia, USA) |
| Programs | `/programs/{slug}` (AEWV, CSEP, 858, 189, 190, 491, EB-2 NIW) |
| Eligibility check | `/eligibility/{slug}` → result |
| Blog | `/blog`, `/blog/{slug}` |
| Contact / Booking | `/contact`, `/book` |
| Case tracker | `/case-tracker` (case code + one-time passcode) |
| Legal | `/legal/privacy`, `/legal/terms`, `/legal/disclaimer` |
| Language switch | `/lang/{en\|ur}` |
| SEO | `/sitemap.xml`, `/robots.txt` |

## Admin panel

Leads (pipeline + notes), Consultations, Cases, Case Stages, Countries, Programs, Eligibility Forms,
Blog, Stories, FAQs, Users (max 3, roles owner/manager/staff) and the Activity Log — all backed by
server-side Yajra DataTables.

## Testing

```bash
php vendor/phpunit/phpunit/phpunit     # or: composer test
```

Suite: `tests/Feature` (public pages, eligibility bands, booking, admin panel + every DataTable
endpoint, activity log, case tracker). Expected: **20 tests, 106 assertions, all passing**.

> Some PHP installs ship with `pdo_sqlite` disabled in `php.ini`. If the suite reports
> "could not find driver", run it directly with the extensions enabled:
> `php -d extension=pdo_sqlite -d extension=sqlite3 vendor/phpunit/phpunit/phpunit`
> (`php artisan test` spawns a child process that does not inherit the `-d` flags).

## Static preview

```bash
npm run preview
```

Crawls the running public site (English + Urdu) and writes a `file://`-safe static copy to
`../preview/`. Links, assets and fonts are rewritten to relative paths and a "Preview mode" ribbon is
injected. Dynamic behaviour (eligibility, booking) is simulated client-side using the seeded data.

## Launch TODO

- Real licence number, phone, WhatsApp number and address (in the `settings` table).
- Real photos and final testimonial copy.
- SMTP credentials and real WhatsApp / SMS API keys (`MAIL_*`, `WHATSAPP_*`, `ADMIN_ALERT_EMAIL`).
- Production `.env` (`APP_ENV=production`, `APP_DEBUG=false`, fresh `APP_KEY`) on MySQL.
- Domain, DNS, hosting, SSL, Cloudflare; queue worker + scheduler.
- Analytics IDs; payment gateway (future phase).
