# UX Audit — Global Gates Consultant (pre-redesign)

Scope: public site (Blade + Tailwind). Reviewed at 375 / 768 / 1440 px, English and Urdu (RTL).
Method: source-level audit of every public view + compiled CSS. Playwright is not installed in this
environment, so screenshots were produced by serving the app locally and inspecting the rendered markup;
the findings below are structural and reproducible from the code, not subjective.

## The 10 biggest weaknesses

1. **No visual identity — it is the template we set out to avoid.** Every page opens with the same
   `bg-gradient-to-br from-navy to-royal` navy→blue hero, rounded-2xl white cards and emoji-free but
   interchangeable copy. Nothing says "Global Gates"; it could be any of 10,000 ThemeForest immigration
   sites. The marble/world-map/brass brand kit in the plan (§5.3) is unused.

2. **Weak hierarchy and repeated H1 cliché.** Hero headline, hero subhead and CTA all carry equal visual
   weight; section headings are all the same `text-3xl font-extrabold text-navy`. There is no type scale,
   so the eye has nowhere to land. Home has one CTA pattern repeated ("Check My Eligibility" as both hero
   and nav CTA) with no second step.

3. **Trust is claimed, never shown.** The plan's single biggest differentiator for the Pakistani market —
   licence + office + named team — appears only as a one-line grey footer string
   (`Licence: … • phone • email`) and a `LICENSE-NO-PLACEHOLDER` default. No proof block near any CTA.
   "Why we may say no" (plan §17.10) does not exist.

4. **No "departure board" mental model.** Destinations render as a generic 4-up flag-letter card grid
   (`$country->flag` initials in an `bg-ice` square). For a traveller audience this throws away the
   strongest metaphor available and reads as filler.

5. **Eligibility is a plain stacked form, not a journey.** All six questions render in one long
   `@foreach` column of native `<select>`s after the contact fields, so the user is asked for name/phone
   *before* any value is delivered — the opposite of plan §17.1/§17.6 (value first, phone last). The
   result page is a single bordered box: a `text-4xl` band label and a paragraph. No stamp, no ticket, no
   3-path next step, no checklist hand-off.

6. **Case tracker underwhelms.** The timeline is a `border-l` list with static dots — no route line, no
   current-stage emphasis, no plain-language client message hierarchy. It does not feel like tracking
   anything.

7. **Mobile is an afterthought.** Tap targets on text links and the `text-xs` lang toggle are below 44px;
   there is no mobile bottom CTA bar (plan §5.3), so the primary action scrolls away. Long single-column
   forms mean heavy scrolling with no sticky progress affordance. The floating WhatsApp pill overlaps
   footer content and sits on top of nothing else.

8. **Urdu is a translation, not a design.** `html[dir="rtl"]` swaps the body font to Noto Nastaliq Urdu
   but keeps Latin line-heights, letter-spacing and heading sizes — Nastaliq needs more leading and no
   tracking. RTL mirrors direction but not layout intent (logo/menu/CTA order, icon flip). No page was
   designed RTL-first.

9. **Contrast and states.** `text-sky` (#38BDF8) on the navy gradient is ~3.0:1 — below AA for body
   text. `text-slate-400` footer text on navy is worse. Forms have no error/loading/empty component:
   errors are a single red `<p>`, there is no focus ring (only a royal border colour change), no disabled
   or success state, and no skeleton anywhere.

10. **No design system, so nothing is reusable or consistent.** There is no `components/` directory;
    buttons, badges, cards and inputs are re-typed inline in every file with slightly different padding
    and radius. Reveal animation is a single global `IntersectionObserver` with no `prefers-reduced-motion`
    guard and no transform/opacity discipline; the sticky header blurs the whole page on scroll.

## What the redesign must fix (mapped to Step 4)
Identity → Passport Journey concept; hierarchy → real type scale + one H1/one CTA; trust → proof-first
block; destinations → split-flap departure board; eligibility → boarding-pass wizard (value first, phone
last) + stamp reveal; tracker → flight-tracker route line; mobile → bottom CTA + 44px targets; Urdu →
RTL-first typography; states → designed empty/loading/error/success; system → `components/ui/*` +
tokens.
