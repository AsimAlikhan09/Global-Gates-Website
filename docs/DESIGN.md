# Design System — "The Passport Journey"

One concept, applied everywhere. The site should feel like **travelling with a trusted guide**, not
browsing a brochure. Materials are passport pages, visa stamps, boarding passes, a departures board and
map pins — navy ink on marble paper, brass accents. No gradient blobs, no stock photography, no emoji.

Tone: confident, honest, calm. Never "100% guarantee". No pricing.

---

## 1. Colour roles (existing brand variables, re-roled)

All colours are CSS variables in `resources/css/app.css` and mirrored in `tailwind.config.js`, so dark
mode is a drop-in later.

| Token | Hex | Role (Passport Journey) |
|---|---|---|
| `--gg-navy` | `#0B1F4B` | Passport cover, ink blocks, header, footer |
| `--gg-royal` | `#1D4ED8` | Primary action, links, focus |
| `--gg-sky` | `#38BDF8` | Accents on dark only at `>= #7DD3FC` for text; lines/routes |
| `--gg-gold` | `#C9A227` | Brass: stamps, seals, premium badges, route pins |
| `--gg-marble` | `#F8FAFC` | Page background (marble paper) |
| `--gg-ice` | `#EAF2FF` | Soft section bands, ticket perforation tint |
| `--gg-ink` | `#0F172A` | Primary text on light |
| `--gg-slate` | `#475569` | Secondary text |
| `--gg-line` | `#E2E8F0` | Hairlines, dividers, table rules |
| `--gg-emerald` | `#16A34A` | "Strong" band, success |
| `--gg-amber` | `#F59E0B` | "Possible" band, warning |
| `--gg-rose` | `#DC2626` | "Not yet" band, error |

Contrast rule: on navy, sky text must be `#7DD3FC` or lighter (AA). Slate text is never used on navy.

## 2. Type scale

Fonts (self-hosted, `font-display: swap`): **Plus Jakarta Sans** (headings, UI numerals),
**Inter** (body/UI), **Noto Nastaliq Urdu** (Urdu).

| Token | Size / line | Weight | Use |
|---|---|---|---|
| `display-xl` | 48/52 → 60/64 | 800 | Hero H1 (desktop) |
| `display` | 36/42 | 800 | Page H1 |
| `h2` | 30/36 | 700 | Section header |
| `h3` | 20/28 | 700 | Card title |
| `body-lg` | 18/30 | 400 | Lead paragraphs |
| `body` | 16/26 | 400 | Default |
| `small` | 14/22 | 400/500 | Meta, helper |
| `eyebrow` | 12/16 | 700 uppercase `.14em` | Section kicker |

Urdu: body `font-urdu`, `line-height: 2` (Nastaliq needs lead), `letter-spacing: 0` on all headings,
headings one step smaller optically. `.ar-numerals` keeps Latin digits in Urdu for scores/dates.

## 3. Spacing scale

4px base: `1=4 · 2=8 · 3=12 · 4=16 · 5=20 · 6=24 · 8=32 · 10=40 · 12=48 · 16=64 · 20=80 · 24=96`.
Section rhythm: mobile `py-16`, desktop `py-24`. Container: `max-w-7xl` (reading `max-w-3xl`), gutters
`px-4 sm:px-6 lg:px-8`.

## 4. Radii, elevation, texture

- Radii: `sm=6`, `DEFAULT=10`, `lg=14`, `xl=18`, `2xl=22`, `ticket=18`, `full`.
- Elevation (flat-first, paper shadows, never neon): `e1` hairline only; `e2` `0 1px 2px rgba(11,31,75,.06),
  0 8px 24px -12px rgba(11,31,75,.14)`; `e3` lifted card on hover; `stamp` inner ring for seals.
- Texture: marble = very low-opacity SVG grain + faint route arcs, CSS only (`background-image` with
  inline SVG data-URI, no image files). Brass = `linear-gradient(135deg,#E3C567,#C9A227 45%,#9C7C1A)`.

## 5. Iconography

Custom inline SVG only (no icon font, no raster). 24px grid, 1.75 stroke, round caps, `currentColor`.
Two families: **line icons** (globe, passport, stamp, plane, pin, shield, phone, whatsapp, arrow, check,
clock, doc, users, spark) and **illustration SVGs** (world route map, stamp seals, perforation). Icons
flip horizontally under RTL when directional.

## 6. Components (`resources/views/components/ui/*`)

`button`, `icon-button`, `stamp`, `ticket-card`, `departure-row`, `route-line`, `stage-timeline`,
`trust-badge`, `section-header`, `form-field`, `select-field`, `checkbox-field`, `alert`, `modal`,
`toast`, `skeleton`, `empty-state`, `badge`, `breadcrumb`, `card`. Plus `components/icon.blade.php`
(inline SVG set) and `components/ui/icon.blade.php` wrapper.

Every component: RTL-safe (logical properties / `rtl:` variants), keyboard focus-visible ring, and
`aria-*` where stateful. Buttons/links meet 44px min height.

## 7. Signature moments

- **Hero** — editorial, calm. One action: *"Check my eligibility"*. A CSS-only, subtle world-route SVG
  (arcs PK → NZ/IE/AU/US) that draws on load and respects reduced motion.
- **Destinations** — split-flap **departure board**: rows of `FLIGHT · DESTINATION · PROGRAMMES ·
  VERDICT · BOARD`. Flap animation on reveal; degrades to stacked cards on mobile. No flag grid.
- **Eligibility** — **boarding pass** wizard: one question per screen, big tap targets, progress shown as
  flight stages (Check-in → Boarding → In flight → Arrival), microcopy reassurance, no reloads. Value
  first, phone last. Result = **stamp reveal** (STRONG / POSSIBLE / NOT YET as an ink stamp) + honest
  next steps + 3 paths (WhatsApp pre-filled, book call, checklist).
- **Case tracker** — flight-tracker route line: stages on an arc, current stage pulsing, plain-language
  client message.
- **Trust** — proof-first: licence/registration block, named team with photo slots, and **"Why we may say
  no"** as a confident feature section (not a footnote).
- **Urdu** — designed, not translated: RTL-mirrored layouts, Nastaliq type scale, mirrored route/pins.

## 8. Motion rules

Purposeful only: reveal-on-scroll, stamp impact, route draw, departure flap, page fade. Duration
160–420ms, easing `cubic-bezier(.22,.61,.36,1)`. Animate **transform/opacity only**. All motion wrapped
in `@media (prefers-reduced-motion: reduce)` → instant/opacity-only. No parallax, no auto-playing loops,
no counter animations.

## 9. Accessibility & performance targets

WCAG AA contrast; visible `:focus-visible` ring (2px royal + 2px offset); 44px targets; one H1/page;
`skeleton`/`empty-state`/`alert` for loading/empty/error; `aria-live` on the eligibility result.
LCP < 2.0s (inline critical CSS, deferred Alpine only), CLS < 0.05 (no font swap shift: `size-adjust`
fallbacks), Lighthouse mobile 90/95/95/95.
