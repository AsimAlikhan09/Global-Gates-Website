# Global Gates Consultant — Build Progress

Stack: Laravel 12.74 · PHP 8.3 · Blade + Tailwind (compiled, self-hosted) · Yajra DataTables · SQLite/MySQL.
Plan of record: `global-gates-web-plan.md` (v1.0). Coding rules: `AGENTS.md`.

## Phase status

| Phase | Scope | Status |
|---|---|---|
| 0 | Spec, brand kit, rule boundaries | [x] |
| 1 | Migrations, models, services, Country → Program → Eligibility flow | [x] |
| 2 | Public pages, design system, animations, bilingual toggle + RTL | [x] |
| 3 | Admin panel, Yajra tables, lead pipeline, roles | [x] |
| 4 | Booking, notifications, case tracker | [x] |
| 5 | SEO, caching, performance pass | [x] |
| 6 | QA, security review, content upload (demo), packaging | [x] |

## What is built

**Public site (English + Urdu, RTL):** Home, About, Services, Success Stories, Blog (index + post),
Contact, Book Consultation, Case Tracker (case code + OTP), Legal (Privacy / Terms / Disclaimer),
per-country pages (New Zealand, Ireland, Australia, USA), per-program pages (AEWV, CSEP, 858, 189,
190, 491, EB-2 NIW), dynamic eligibility check with three result bands (Strong / Possible / Not Yet).

**Admin panel (`/admin`, max 3 users, roles: owner / manager / staff):** Dashboard KPIs, Leads
(Yajra) with status pipeline + notes, Consultations (Yajra), Cases (Yajra) + demo cases,
Case Stages (Yajra), Countries / Programs / Eligibility Forms / Blog / Stories / FAQs (Yajra),
Users (Yajra, owner+manager), Activity Log (Yajra).

**SEO:** `/sitemap.xml`, `/robots.txt`, per-page canonical + OpenGraph + Organization JSON-LD.

**Seeded demo content:** 4 countries, 7 programs (each with document checklist + FAQs), eligibility
forms and fields, 7 blog posts, 6 success stories (3 marked "Demo"), 5 team members (2 marked
"Demo"), 8 leads across every status/band, 3 consultations, 3 demo cases with timelines and
activity-log entries. Admin demo login documented in the README.

## Fixes made in the FINAL phase

1. **`User` mass-assignment bug** — the model used `#[Fillable]` / `#[Hidden]` PHP attributes that
   do not exist in Laravel 12.74 (the `Eloquent\Attributes` namespace has no `Fillable`/`Hidden`),
   which made every `User::create()` fail. Replaced with classic `protected $fillable` /
   `protected $hidden`.
2. **Portable eligibility scoring** — replaced MySQL-only `JSON_CONTAINS` / `JSON_EXTRACT` scoring
   with a portable `SUM(CASE WHEN … THEN weight ELSE 0 END)` expression built from the form's field
   definitions, so scoring works on both MySQL and SQLite.
3. **Activity Log module** — was missing end-to-end. Added `ActivityLogDataTable`,
   `ActivityLogController`, routes, view and admin nav entry, plus `ActivityService::filterOptions()`.
4. **Test suite** — added `phpunit.xml` and 6 feature test files (20 tests, 106 assertions) covering
   all public pages, the eligibility flow (all bands), booking, contact, the full admin panel and
   every DataTables endpoint, activity logging and the case tracker.
5. **Demo seeders** — `CatalogSeeder` (checklists), `ContentSeeder` (settings, team, stories, posts,
   FAQs) and a new `DemoSeeder` (case stages, 8 leads, 3 consultations, 3 cases).
6. **Self-hosted fonts** — `@import './fonts.css'` sat *after* the Tailwind directives in
   `resources/css/app.css`, so the compiled bundle had no `@font-face` rules and fell back to system
   fonts. Moved the import above the directives; the build now emits 46 `@font-face` rules.
7. **Broken JSON-LD `@context`** — inside `{!! json_encode([...]) !!}` blocks, the key `'@context'`
   was being swallowed by Laravel's `@context` Blade directive, so every page rendered an invalid
   `Organization`/`BreadcrumbList`/`Article`/`FAQPage` schema (the key became a block of PHP source).
   Escaped it as `'@@context'` in `layouts/app.blade.php`, `public/about.blade.php`,
   `public/country.blade.php`, `public/program.blade.php` and `public/blog/show.blade.php`.

## Tests

Run from the `app/` folder:

```
php vendor/phpunit/phpunit/phpunit        # or: composer test
```

Result: **OK (20 tests, 106 assertions)**.

> Note (this machine only): `pdo_sqlite` / `sqlite3` are disabled in the global `php.ini`, so run
> tests with `php -d extension=pdo_sqlite -d extension=sqlite3 vendor/phpunit/phpunit/phpunit`.
> `php artisan test` spawns a child process that does not inherit those flags, which is why PHPUnit
> is invoked directly.

## AGENTS.md audit — intentional exceptions

The audit greps (`foreach`, `map(`, `array_merge`, `->merge(`, `DB::raw`, `DB::table`, `@foreach`,
`@each`, `each(`, `select('*')`) were run over `app/`, `routes/` and `resources/`. Remaining hits are
intentional and listed here:

| Location | Hit | Why it is allowed |
|---|---|---|
| `resources/views/**/*.blade.php` | `@foreach` | Blade templating (allowed — the "no loops" rule targets PHP processing of DB result sets, not view rendering). |
| `app/Services/EligibilityService.php` | `foreach` | Builds a SQL `CASE` expression from form *field definitions* (config), not from a query result set. |
| `app/Models/Setting.php` (`values()`) | aggregation of defaults | Merges the `DEFAULTS` constant with a pluck result; no row-wise PHP processing of a result set. |
| `app/Http/Requests/StoreBookingRequest.php` | `$this->merge([...])` | Legitimate `prepareForValidation()` normalisation, not `array_merge` of result sets. |
| `database/seeders/*.php` | `foreach` | Seeders iterate over literal config arrays to create demo rows; not query processing. |

No `DB::raw` / `DB::table` / `DB::query`, no `select('*')`, no `array_merge` remain.
DataTables sorting uses `headers()['name']` as the single source of truth; default sort is
`$headers->column(2)->name` with `desc` (see `app/DataTables/BaseDataTable.php`).

## Packaging

The deliverable is the `GlobalGates-Website/` folder:

```
GlobalGates-Website/
├── OPEN-ME-FIRST.html      bilingual instructions + preview / full-site buttons
├── START-WEBSITE.bat       Windows one-click launcher
├── START-WEBSITE.sh        macOS / Linux launcher
├── README.txt              top-level readme
├── preview/                static clickable preview (opens from file://, no server)
└── app/                    the complete Laravel project
```

The preview is regenerated with `npm run preview` from inside `app/`
(`node scripts/build-preview.mjs`); it starts the app, crawls every public page in English and Urdu
and rewrites all links/assets to relative paths. It starts the built-in PHP server **directly**
(`-S 127.0.0.1:<port> vendor/.../server.php` from `public/`) rather than via `php artisan serve`,
because `artisan serve` spawns a child PHP process that does not inherit the `-d extension=pdo_sqlite`
flags on machines where SQLite is not enabled in `php.ini`. Output verified to contain no
`localhost` / `127.0.0.1` / CDN references; only `wa.me` (a click-through link) and the JSON-LD
`https://schema.org` identifier remain, as expected.

## Launch TODO (out of scope for this phase)

- Real licence number, phone, WhatsApp number and company address (currently placeholders in
  `settings`).
- Real photos (team, office) and final success-story copy / consent.
- Email (SMTP) credentials and real WhatsApp / SMS API keys (`MAIL_*`, `WHATSAPP_*`, `ADMIN_ALERT_EMAIL`).
- Production `.env` (`APP_ENV=production`, `APP_DEBUG=false`, a fresh `APP_KEY`), MySQL/other DB.
- Managed queue worker / scheduler, HTTPS certificates.
- Analytics IDs (GA4 / Meta Pixel), Cloudflare, DNS and hosting.
- Real payment gateway (future phase — not part of launch scope).
