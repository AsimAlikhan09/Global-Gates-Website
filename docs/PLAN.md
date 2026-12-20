# Global Gates Consultant: Website Master Plan (v1.0)

**Stack:** Laravel + Blade + Yajra DataTables + Tailwind/Alpine (Next.js-style animations)
**Scale target:** ~1 lakh (100,000) users
**Tagline:** Tourism | Study Visa | Immigration | Citizenship
**Launch programs:** NZ AEWV, Ireland CSEP, Australia 858 / 189 / 190 / 491, USA EB-2 NIW

---

## 1. Goals and Success Metrics

| Goal | Metric (first 90 days) |
|---|---|
| Generate qualified leads | 300+ eligibility submissions/month |
| Build trust | 25+ verified success stories, visible team and license info |
| Reduce junk enquiries | 60%+ of leads pre-qualified by the eligibility flow |
| Speed | LCP under 2.0s on 4G mobile, Lighthouse 90+ |
| Retention | Case tracker used by 70%+ of active clients |

---

## 2. Target Audience

**Primary:** Pakistanis aged 25-45 who want to work or settle abroad (skilled workers, professionals, IT, healthcare, trades).
**Secondary:** Students (study visa) and families (tourism and dependents).
**Awareness level:** Mostly top-of-funnel. They know they want to leave, but not which country or visa suits them.

| Pain / Fear | What the site must answer |
|---|---|
| "Will I get scammed?" | License info, real team, transparent process, honest verdicts |
| "Am I even eligible?" | Instant eligibility check before any commitment |
| "Which country is right for me?" | Country → Program → Eligibility guided flow |
| "Where is my file?" | Live case tracker |
| "Too complicated" | Plain Urdu/English, checklists, short videos |
| "Hidden costs" | Clear process steps. Pricing is not public; consultation is the entry point |

**Mobile first:** most Pakistani traffic is mobile and WhatsApp-driven. Every CTA has a WhatsApp option.

---

## 3. Market Analysis (Visa Consultant Websites)

**What competitors and templates typically do:**
- Use stock WordPress/Divi/ThemeForest immigration themes: service pages, testimonials, a contact form, a pricing block.
- Rely on a generic "Get a Quote / Contact Us" form, so every visitor looks the same to the sales team.
- Pakistani consultancies mostly lead with years of experience and country lists (Canada, UK, Australia, USA).
- Some template sites are described as outdated, with limited functionality and obsolete patterns.

**Gaps we can own:**

| Gap in the market | Our answer |
|---|---|
| Generic contact form, no qualification | Dynamic eligibility flow per visa type |
| No visibility after signup | Client case tracker |
| Trust claims with no proof | Verified stories, license numbers, named team |
| English-only, corporate tone | Urdu + English toggle, conversational copy |
| Template look | Custom brand: marble and world-map identity from the logo |
| Slow, heavy sites | Cached, optimised, Yajra server-side data |

---

## 4. USP: Why Global Gates Stands Out

### Core USP
> **"Know Before You Apply. Check your visa eligibility in 3 minutes, free, before you pay anyone."**

### The 5 pillars behind it
1. **Eligibility-First Engine.** Visitors pick a country, program and answer a short dynamic form (age, education, experience, English level, funds). They get an instant, honest result: *Strong / Possible / Not Yet*, with next steps. No other local consultancy leads with this.
2. **Honest Verdict Promise.** If someone is not eligible, we say so and show what to fix (IELTS score, experience, documents). This builds trust that competitors' "100% visa guarantee" claims destroy.
3. **Live Case Tracker.** Clients log in with a case ID and phone OTP and see stage-by-stage progress (Documents → Submission → Assessment → Decision).
4. **Document Checklist Generator.** Each program produces its own personalised checklist after eligibility, so the lead is warm before the first call.
5. **Bilingual and WhatsApp-native.** Urdu/English toggle and one-tap WhatsApp handoff with the lead's eligibility summary pre-filled.

### USP one-liners (test these)
- "Pehle eligibility check karein, phir faisla."
- "Your gateway to abroad, with the truth upfront."
- "No guarantees. Just a clear path."

---

## 5. Design System

### 5.1 Color Theme (derived from the white marble GG on blue world-map logo)

| Role | Name | Hex |
|---|---|---|
| Primary | Deep Navy | `#0B1F4B` |
| Primary Action | Royal Blue | `#1D4ED8` |
| Accent (links, highlights) | Sky Blue | `#38BDF8` |
| Premium Accent (badges, CTAs) | Gate Gold | `#C9A227` |
| Background | Marble White | `#F8FAFC` |
| Surface / Cards | Pure White | `#FFFFFF` |
| Soft Section BG | Ice Blue | `#EAF2FF` |
| Text Primary | Ink | `#0F172A` |
| Text Secondary | Slate | `#475569` |
| Success | Emerald | `#16A34A` |
| Warning | Amber | `#F59E0B` |
| Danger | Rose | `#DC2626` |

**Gradients:** Hero `#0B1F4B → #1D4ED8`. CTA glow `#1D4ED8 → #38BDF8`. Gold shimmer on premium badges only.
**Dark mode:** a future enhancement. Build every color as a CSS variable now so it is a drop-in later.

### 5.2 Typography
- **Headings:** Plus Jakarta Sans (700/800)
- **Body:** Inter (400/500)
- **Urdu:** Noto Nastaliq Urdu (RTL support)
- Self-host fonts and use `font-display: swap` for performance.

### 5.3 Visual Style (eye-catching, updated)
- Hero with a subtle animated world-map background (SVG, not video) and floating country flags.
- Glassmorphism cards over the navy gradient, with large rounded corners (`rounded-2xl`).
- Marble-texture section dividers as a nod to the logo.
- Scroll-reveal animations (Alpine + CSS, `IntersectionObserver`), card tilt on hover, animated counters.
- Micro-interactions on the eligibility form: progress bar, confetti on a "Strong" result.
- Sticky WhatsApp button and a mobile bottom CTA bar.
- Real photos of the team and office only. No generic stock handshakes.

---

## 6. Sitemap and Pages

**Public**
1. **Home**: hero + "Check Eligibility" CTA, country strip, how it works, stats, success stories, FAQ, final CTA
2. **Countries**: one page per country (NZ, Ireland, Australia, USA)
3. **Programs / Visa Types**: dynamic pages (AEWV, CSEP, 858, 189, 190, 491, EB-2 NIW)
4. **Eligibility Check**: Country → Program → dynamic form → result
5. **Services**: Tourism, Study Visa, Immigration, Citizenship
6. **Success Stories**: filterable, with consent-based proof
7. **Blog / Guides**: SEO content ("AEWV requirements for Pakistanis")
8. **About / Team / Licenses**
9. **Book Consultation**: slot booking
10. **Contact**: map, WhatsApp, form
11. **Case Tracker**: public login by case ID + OTP
12. **Legal**: Privacy, Terms, Disclaimer

**Admin panel** (max 3 users): see Section 8.

> No public pricing or packages. Fees fluctuate, so the consultation is the pricing conversation.

---

## 7. Core Modules (Launch Scope)

### 7.1 Dynamic Eligibility Engine
- Flow: **Country → Program → Eligibility Form → Result → Lead captured**
- Admin builds forms per program: fields, types, validation, scoring weight, conditional visibility.
- Result bands: Strong / Possible / Not Yet, plus recommended next steps.
- Lead stores the full answer snapshot (JSON column) so changing the form later never corrupts old leads.

### 7.2 Lead Management
- Lead status pipeline: New → Contacted → Consultation → Documents → Submitted → Decision → Closed.
- Source tracking (UTM, WhatsApp, organic) and assigned staff.
- Notes, follow-up reminders, activity timeline.

### 7.3 Consultation Booking
- Slot-based booking (online / office), email + WhatsApp confirmation.

### 7.4 Case Tracker
- Stages configurable per program, with client-visible status messages.

### 7.5 Content (CMS-lite)
- Countries, programs, blog, FAQs, stories, team. All DB-driven and cached.

### 7.6 Notifications
- Email and WhatsApp (via queue). Admin alert on a new "Strong" lead.

---

## 8. Admin Panel (Yajra DataTables everywhere)

| Module | Table | Notes |
|---|---|---|
| Leads | Yajra server-side | Filter by status, country, program, score, date, assignee |
| Consultations | Yajra | Calendar view later |
| Cases | Yajra | Stage badge, progress column |
| Countries / Programs | Yajra | Toggle active, sort order |
| Eligibility Forms | Yajra + builder UI | |
| Blog / Stories / FAQs | Yajra | |
| Users (max 3) | Yajra | Roles: Owner, Manager, Staff |
| Activity Log | Yajra | Who changed what |

**Dashboard:** KPIs (leads today/week, conversion rate, top country, top program), all from cached aggregate queries.

---

## 9. Architecture

### 9.1 Pattern
```
Route → FormRequest (validation) → Controller (thin) → Service (all logic) → Model / Query Scopes
                                                   ↓
                                           Resource / Yajra / View
```

**Folder structure**
```
app/
  Http/
    Controllers/{Public,Admin}/...
    Requests/...
  Services/
    EligibilityService.php
    LeadService.php
    CaseTrackerService.php
    BookingService.php
    CountryService.php
    ProgramService.php
    NotificationService.php
    DashboardService.php
  Models/
  DataTables/            // Yajra table classes
  Jobs/
  Enums/
```

### 9.2 Controller Rules
- One responsibility: receive the request, call one service method, return a response.
- No queries and no business logic in controllers.
- Services are bound through constructor injection.

**Example (controller):**
```php
class LeadController extends Controller
{
    public function __construct(private LeadService $leads) {}

    public function datatable(): JsonResponse
    {
        return $this->leads->datatable();
    }

    public function store(StoreLeadRequest $request): RedirectResponse
    {
        $this->leads->createFromEligibility($request);
        return redirect()->route('eligibility.result');
    }
}
```

**Example (service with Yajra):**
```php
class LeadService
{
    public function datatable(): JsonResponse
    {
        return DataTables::eloquent(
            Lead::query()
                ->select('id', 'name', 'phone', 'status', 'score', 'program_id', 'created_at')
                ->with('program:id,name')
        )
            ->editColumn('created_at', fn (Lead $lead) => $lead->created_at->diffForHumans())
            ->toJson();
    }
}
```

### 9.3 Development Rules (as specified)
1. **No loops** (`for`, `foreach`, `while`) in application code.
2. **No `each`** (`->each()`, `@each`).
3. **No array merging** (`array_merge`, spread merges, `->merge()`).
4. **No arrays in app logic.** Use models, relationships, query scopes, DB-level aggregates, and DTO/value objects.
5. **Controller + Service pattern only.**
6. **Yajra DataTables instead of plain tables** for every listing.

**How to stay compliant (practical substitutes)**
- Aggregations → SQL (`count`, `sum`, `groupBy`, `withCount`, `withAvg`) instead of PHP iteration.
- Bulk work → `Model::upsert`, `insertUsing`, `update` on a query, and queued jobs per record.
- Relationships → eager loading (`with`, `withCount`) instead of loops.
- Lists on the page → see 9.4.

> **Interpretation note:** framework calls that take arrays internally (`$request->validated()`, `Model::create(...)`, `DataTables::of(...)`) are allowed. The rule applies to code *we* write. Confirm this boundary before the build, because Laravel cannot run without them.

### 9.4 Rendering Lists Without Loops or Each
Blade's `@foreach` / `@each` are banned, so use these approaches:
- **Public lists (countries, programs, stories, FAQs, blog):** serve them through a cached Yajra JSON endpoint and render **card-style DataTables rows** (DataTables `columns.render` templates). Pagination, search and filters come built in.
- **Static fragments (home page country strip):** build once in SQL (`GROUP_CONCAT` or a pre-rendered cached HTML fragment via a Blade component per item inside a service-generated string) and cache for 24h.
- **Admin lists:** Yajra as normal.
- This also gives infinite-scroll feel, instant search and SEO fallback through a server-rendered first page of results.

> **Flag:** if SEO needs fully server-rendered lists on a few pages (country/program index), we will need a small, documented exception to rule 1/2 for those Blade templates only. Decide this before the build.

---

## 10. Database Design (core tables)

| Table | Key columns | Indexes |
|---|---|---|
| `countries` | id, name, slug, flag, summary, is_active, sort_order | unique(slug), index(is_active, sort_order) |
| `programs` | id, country_id, name, slug, code, summary, is_active | unique(slug), index(country_id, is_active) |
| `eligibility_forms` | id, program_id, version, is_active | index(program_id, is_active) |
| `eligibility_fields` | id, form_id, label, type, rules(json), weight, depends_on, sort_order | index(form_id, sort_order) |
| `leads` | id, name, phone, email, program_id, score, band, answers(json), status, source, assigned_to, utm_*, created_at | index(status), index(program_id), index(phone), index(created_at), index(assigned_to, status) |
| `lead_notes` | id, lead_id, user_id, note, follow_up_at | index(lead_id), index(follow_up_at) |
| `consultations` | id, lead_id, slot_at, mode, status | index(slot_at), unique(slot_at, mode) where applicable |
| `cases` | id, lead_id, program_id, case_code, stage_id, status | unique(case_code), index(stage_id) |
| `case_stages` | id, program_id, name, client_message, sort_order | index(program_id, sort_order) |
| `case_updates` | id, case_id, stage_id, message, created_at | index(case_id, created_at) |
| `posts` | id, title, slug, body, published_at, meta | unique(slug), index(published_at) |
| `stories` | id, name, program_id, country_id, summary, proof_media, consent_at, is_published | index(is_published) |
| `faqs` | id, program_id nullable, question, answer, sort_order | index(program_id) |
| `team_members` | id, name, role, photo, bio, sort_order | |
| `users` | id, name, email, role, last_login_at | unique(email) (max 3) |
| `activity_logs` | id, user_id, subject_type, subject_id, action, changes(json), created_at | index(subject_type, subject_id) |
| `settings` | key, value | unique(key) |

**Notes**
- Use `unsignedBigInteger` FKs with indexes. Soft deletes on leads, cases and posts.
- Store the eligibility **answers snapshot** and **form version** on each lead.
- Add a `FULLTEXT` index on `posts(title, body)` for blog search.
- Archive leads older than 24 months into a `leads_archive` table.

---

## 11. Optimization for 1 Lakh Users

### 11.1 Backend
| Area | Action |
|---|---|
| Queries | Eager load everything (`with`), select only needed columns, no N+1. Enable `Model::preventLazyLoading()` outside production-critical paths |
| Indexing | Composite indexes matching the exact `where + order` of each Yajra filter |
| Caching | Redis for content (countries, programs, FAQs, stories, settings). Cache by key + tag, bust on admin save |
| Full-page cache | Cache anonymous public pages (home, country, program, blog) for 10-60 min |
| Queues | Redis queue for email, WhatsApp, PDF checklists, lead notifications |
| Sessions / Cache driver | Redis |
| DB | MySQL 8, InnoDB, read replica when traffic justifies |
| Yajra | Server-side processing always. Use `->toJson()` with column whitelist. Avoid heavy `LIKE '%x%'`. Use prefix search or FULLTEXT |
| Rate limiting | Throttle eligibility submit, OTP, tracker lookups, contact form |
| Pagination | Cursor / simple pagination on public feeds |
| Production | `config:cache`, `route:cache`, `view:cache`, `event:cache`, OPcache + JIT, `composer install --optimize-autoloader --no-dev` |
| Horizon | Monitor queues |

### 11.2 Frontend
- Tailwind with purge, compiled via Vite, minified, hashed assets.
- Images: WebP/AVIF, `srcset`, `loading="lazy"`, explicit width/height (no layout shift).
- Critical CSS inline, defer non-critical JS, Alpine only (tiny footprint).
- Self-hosted subsetted fonts, preload the hero font.
- Gzip/Brotli, HTTP/2, far-future cache headers for assets.
- Cloudflare (free tier) for CDN, WAF and bot protection.
- Animations via CSS transforms/opacity only (GPU friendly).

### 11.3 Capacity Notes
- 1 lakh users is mostly read traffic on cached public pages, so full-page cache + CDN carries most of the load.
- The write-heavy paths are the eligibility submit, booking and OTP. Keep them lean, queue side effects, and rate limit.
- Since hosting already exists, **load test early** (k6 or Apache Bench) on the eligibility submit and Yajra endpoints to confirm the plan fits the host. Upgrade to a VPS with Redis if shared hosting cannot run Redis/queues.

---

## 12. Security and Compliance
- Role-based access (Owner / Manager / Staff), policies per model, max 3 admin users enforced in the service layer.
- CSRF, XSS escaping, prepared statements, strict validation through FormRequests.
- OTP for case tracker (rate limited, 5-min expiry).
- Private storage for client documents, signed temporary URLs only.
- Admin 2FA, login throttling, activity log.
- Encrypted sensitive columns (passport/CNIC numbers if collected later).
- Privacy policy and consent checkbox on every form. Story publishing requires recorded consent.
- Regular DB backups (daily) and off-site copy.
- **Legal disclaimer:** "Global Gates is a consultancy. Visa decisions are made solely by the immigration authorities." Display near every result.

---

## 13. SEO and Content Strategy
- Program pages targeting Pakistani intent, for example "AEWV requirements for Pakistanis", "Ireland CSEP from Pakistan", "Australia 491 visa points".
- Schema markup: `Organization`, `LocalBusiness`, `FAQPage`, `Article`, `BreadcrumbList`.
- Clean slugs, sitemap.xml, robots.txt, canonical tags, OpenGraph/Twitter cards.
- Blog cadence: 4 guides/month, each ending in the eligibility CTA.
- Google Business Profile + local SEO for the office city.
- Content pipeline connects to the social media plan: every carousel and reel links to its matching program page or eligibility check.
- Track with GA4 + Meta Pixel + Search Console. Events: `eligibility_started`, `eligibility_completed`, `whatsapp_click`, `booking_confirmed`.

---

## 14. Conversion Design (Funnel)

```
Social / Search → Program page → Eligibility check → Result
   → WhatsApp (pre-filled summary) / Book consultation
   → Lead pipeline → Case → Tracker → Success story
```

**Conversion elements**
- Above-the-fold CTA: "Check My Eligibility, Free".
- Result page: three paths (WhatsApp, book call, download checklist).
- Exit-intent / scroll prompt: "Not sure which country? Take the 60-second quiz."
- Social proof strip near every CTA (stories, counters, license badges).
- Trust bar: license number, office address, team photos.

---

## 15. Build Roadmap

| Phase | Scope | Duration |
|---|---|---|
| 0 | Final spec confirmation, brand kit, rule boundaries (see 9.3, 9.4) | 2-3 days |
| 1 | Migrations, models, services, Country → Program → Eligibility flow | 1.5 weeks |
| 2 | Public pages, design system, animations, bilingual toggle | 2 weeks |
| 3 | Admin panel, Yajra tables, lead pipeline, roles | 1.5 weeks |
| 4 | Booking, notifications, case tracker | 1 week |
| 5 | SEO, caching, performance pass, load test | 1 week |
| 6 | QA, security review, content upload, launch | 1 week |

---

## 16. Future Enhancements
1. **Payment gateway** (JazzCash, Easypaisa, bank transfer, card). Method not yet decided.
2. **Client portal:** document upload, e-checklist ticking, secure chat.
3. **AI visa assistant** (WhatsApp + web) trained on program requirements.
4. **Points calculator** for Australia (189/190/491) with live score.
5. **IELTS/PTE partner module** and booking referrals.
6. **Multi-branch** support (currently single branch).
7. **Multi-language:** add Arabic, Punjabi, Pashto.
8. **Mobile app / PWA** with push notifications for case updates.
9. **Dark mode** (variables already prepared).
10. **E-signature** for agreements and automated invoices.
11. **Referral program** with tracked codes and rewards.
12. **Webinar / event module** with registrations and reminders.
13. **CRM integrations:** HubSpot / Zoho, and WhatsApp Business API automation.
14. **Video testimonials** with verified badge and consent log.
15. **Analytics dashboard:** funnel drop-off per eligibility question, country demand heatmap.
16. **Smart document checker:** OCR validation of passport/degree uploads.
17. **Live visa news feed** (policy updates per country) managed from admin.

---

## 17. Suggestions (Strategist Notes)
1. **Lead with the eligibility check, not "Contact Us".** It qualifies leads and saves sales time.
2. **Use real proof or none.** Unverified "1000+ visas" claims hurt trust. Start with fewer, verified stories with consent.
3. **Show the license and office prominently.** This is the single biggest trust factor in the Pakistani market because of consultant scams.
4. **Do not promise guarantees** anywhere in the copy. Make "honest verdict" a brand voice.
5. **WhatsApp is the real CRM for this audience.** Pre-fill messages with the lead's score and program.
6. **Keep the first eligibility form under 8 questions.** Collect phone number at the end of the result teaser (value first, then ask).
7. **Launch with 4 country pages done well** instead of 10 thin ones.
8. **Add an Urdu video explainer** (60s) on each program page. It increases time on page and trust.
9. **Reuse social content:** each reel/carousel topic becomes a blog guide and each guide becomes 3 social posts.
10. **Publish a "Why we may say no" page.** It reinforces the USP and filters time-wasters.

---

## 18. Open Decisions
- [ ] Confirm the rule boundary for framework array usage (9.3).
- [ ] Decide on the SEO exception for server-rendered lists (9.4).
- [ ] Payment methods and timeline.
- [ ] Final bilingual scope at launch (Urdu on all pages or key pages only).
- [ ] Redis availability on current hosting.
- [ ] License and registration details to display in the trust bar.

---

*Prepared for: Global Gates Consultant | Version 1.0 | Aligned with spec v1.2 rules (Controller + Service, Yajra, no loops/arrays).*
