# Waqqit — Full Screen Design Specifications
**Version:** 1.0 | **Date:** 2026-03-09 | **Stack:** React + Tailwind / WordPress + Bricks Builder
---
## Design Tokens (Global Reference)
| Token | Value | Usage |
|---|---|---|
| `--background` | `0 0% 100%` | Page backgrounds |
| `--foreground` | `222.2 84% 4.9%` | Body text |
| `--primary` | `222.2 47.4% 11.2%` | CTAs, active states |
| `--muted` | `210 40% 96.1%` | Subtle fills, skeleton |
| `--muted-foreground` | `215.4 16.3% 46.9%` | Secondary text |
| `--border` | `214.3 31.8% 91.4%` | Dividers, card edges |
| `--radius` | `0.5rem` | All rounded corners |
| Font — Display | `Fraunces` (serif) | Hero headings, H1 |
| Font — Body | `Inter` (sans) | All body, UI labels |
| Spacing grid | 4 px base | All spacing multiples of 4 |
| Max content width | `1200px` | Centred with `px-6` gutters |
### Colour Palette Extensions (add to `index.css`)
```css
:root {
  /* Prayer / brand palette */
  --prayer-fajr:     220 60% 56%;   /* dawn blue */
  --prayer-dhuhr:    45 90% 55%;    /* noon gold */
  --prayer-asr:      30 80% 60%;    /* afternoon amber */
  --prayer-maghrib:  15 85% 55%;    /* sunset orange */
  --prayer-isha:     250 40% 40%;   /* night indigo */
  /* Status */
  --success:         142 71% 45%;
  --warning:         38 92% 50%;
  --danger:          0 84% 60%;
  --info:            210 80% 55%;
  /* Surface tiers */
  --surface-raised:  0 0% 98%;
  --surface-sunken:  210 20% 94%;
}
```
---
## 1. Landing Page (`/`)
### Purpose
Convert visitors into signed-up users. Communicate Waqqit's prayer-anchored productivity philosophy in one scroll.
### Wireframe
```
┌──────────────────────────────────────────────────────┐
│  NAV: Logo · Templates · Pricing · FAQ · [Sign up]   │
├──────────────────────────────────────────────────────┤
│                    HERO SECTION                      │
│  ┌────────────────────────┐  ┌──────────────────┐   │
│  │ H1: "Your prayers.     │  │  Animated day    │   │
│  │  Your plan. Your day." │  │  timeline UI     │   │
│  │ Sub: 1-line value prop │  │  mock (SVG/CSS)  │   │
│  │ [Get started free]     │  │                  │   │
│  │ [See how it works ↓]   │  └──────────────────┘   │
│  └────────────────────────┘                         │
├──────────────────────────────────────────────────────┤
│  TRUST BAR: "Prayer times · No ads · No tracking"   │
├──────────────────────────────────────────────────────┤
│  FEATURES (3-column cards)                          │
│  [🕌 Prayer anchors] [📋 Task slots] [🔋 Adaptable] │
├──────────────────────────────────────────────────────┤
│  HOW IT WORKS (3-step numbered list + illustration) │
├──────────────────────────────────────────────────────┤
│  TEMPLATES PREVIEW (horizontal scroll, 4 cards)     │
├──────────────────────────────────────────────────────┤
│  FINAL CTA: "Start planning your day" [Sign up]     │
├──────────────────────────────────────────────────────┤
│  FOOTER: Logo · Links · Privacy · Terms · © 2026    │
└──────────────────────────────────────────────────────┘
```
### High-Fidelity Specs
**Navigation**
- Height: 64px, `sticky top-0`, `backdrop-blur-sm bg-background/90`
- Logo: 32×32px mark + wordmark, `font-display text-lg font-bold`
- Nav links: `text-sm text-muted-foreground hover:text-foreground`, gap-8
- CTA button: `Button` variant `default`, size `sm`
- Mobile: hamburger at 768px breakpoint, drawer slide-in from right
**Hero**
- Layout: 2-column grid, 50/50 at ≥1024px; stacked below
- H1: `font-display text-5xl md:text-6xl font-bold leading-tight`, max-width 480px
- Subtitle: `text-lg text-muted-foreground`, max-width 400px, mt-4
- Primary CTA: `Button` size `lg`, full-width mobile
- Secondary: `Button` variant `ghost` with arrow icon
- Hero image/animation: 560×480px container, `rounded-2xl shadow-xl`
- Section padding: `pt-24 pb-16`
**Trust bar**
- `bg-muted`, py-3, 3 items with icons, `text-sm font-medium`, border-y
- Icons: `lucide-react`: `Shield`, `EyeOff`, `Clock`
**Feature cards (×3)**
- Grid `grid-cols-1 md:grid-cols-3`, gap-8, section py-20
- Each card: `Card` component, p-6, icon 40×40px in `bg-primary/10 rounded-xl`
- Title: `text-lg font-semibold`, body: `text-sm text-muted-foreground`
**How it works (×3 steps)**
- Numbered indicator: `w-10 h-10 rounded-full bg-primary text-primary-foreground`
- Connected by vertical dashed line `border-l-2 border-dashed border-muted`
- Section: py-20, max-w-2xl centred
**Templates preview**
- Horizontal scroll `overflow-x-auto`, `flex gap-4`, py-4
- Cards: 280×200px, `rounded-xl border hover:shadow-md transition`
- "Browse all →" link at section title
**Final CTA**
- Full-width band, `bg-primary text-primary-foreground`, py-20
- H2: `font-display text-4xl font-bold`, centre aligned
- Single button: `Button` variant `secondary` size `lg`
**Footer**
- 4-column grid: Brand | Product | Legal | (empty)
- `text-sm text-muted-foreground`, links `hover:text-foreground`
- Border-top, py-12
### States
| State | Treatment |
|---|---|
| Loading (first paint) | Hero skeleton: two `Skeleton` blocks 480×64px + 400×24px |
| Scroll in viewport | Sections animate `opacity-0 → opacity-100 translate-y-4 → 0` via Intersection Observer |
| Mobile (<768px) | Nav collapses; hero stacks; features single-column |
### Primary CTA
- **Hero:** "Get started free" → `/signup/`
- **Final band:** "Start planning" → `/signup/`
### Secondary Actions
- "See how it works" → smooth scroll to `#how-it-works`
- "Browse templates" → `/templates/`
---
## 2. Templates Library (`/templates/`)
### Purpose
Showcase pre-built day templates (Work Day, Ramadan Day, Weekend, etc.). Help users find a starting point. Convert browsers to signups.
### Wireframe
```
┌──────────────────────────────────────────────────────┐
│  NAV (shared)                                        │
├──────────────────────────────────────────────────────┤
│  PAGE HEADER                                         │
│  H1: "Day Templates"   [Filter: All · Work · ...   ]│
├──────────────────────────────────────────────────────┤
│  TEMPLATE GRID (3-column → 2 → 1)                   │
│  ┌──────────┐ ┌──────────┐ ┌──────────┐            │
│  │ Card     │ │ Card     │ │ Card     │            │
│  │ Name     │ │ Name     │ │ Name     │            │
│  │ Tags     │ │ Tags     │ │ Tags     │            │
│  │ [Preview]│ │ [Preview]│ │ [Preview]│            │
│  └──────────┘ └──────────┘ └──────────┘            │
│  (pagination or infinite scroll)                    │
├──────────────────────────────────────────────────────┤
│  FOOTER (shared)                                     │
└──────────────────────────────────────────────────────┘
```
### High-Fidelity Specs
**Page header**
- `pt-16 pb-8`; H1 `font-display text-4xl font-bold`
- Filter pills: `Badge` variant `outline`, toggle → `Badge` variant `default`
- Filter categories: All · Work · Ramadan · Weekend · Student · Family · Custom
**Template grid**
- `grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-6`, `py-8`
- **Template card**: `Card` with `hover:shadow-lg transition-shadow cursor-pointer`
  - Thumbnail: 100% width × 160px, `rounded-t-lg bg-gradient-to-br` per category
  - Category badge: top-left overlay, `Badge` variant `secondary`
  - `CardHeader`: Template name `font-semibold text-base`, subtitle `text-sm text-muted-foreground`
  - `CardFooter`: tag chips + "Preview →" `Button` variant `ghost` size `sm`
**Empty state (no results after filter)**
- Centred illustration (SVG clock), text: "No templates match this filter.", `Button` "Clear filters"
**Loading state**
- 6× `Skeleton` cards matching grid layout, `h-[280px] rounded-xl`
### Primary CTA
- Each card: "Preview →" → `/templates/{slug}/`
### Secondary
- "Use this template" (on card hover overlay) → `/signup/?template={slug}`
---
## 3. Template Detail (`/templates/{slug}/`)
### Purpose
Let visitor preview exactly what a template includes before committing to sign up.
### Wireframe
```
┌──────────────────────────────────────────────────────┐
│  NAV                                                 │
├──────────────────────────────────────────────────────┤
│  BREADCRUMB: Templates / Ramadan Day                 │
│  H1: "Ramadan Day Template"                          │
│  Tags: [Ramadan] [Fasting] [Spiritual]               │
├──────────────────────────────────────────────────────┤
│  ┌───────────────────────────┐  ┌─────────────────┐ │
│  │  TIMELINE PREVIEW (L)     │  │  SUMMARY (R)    │ │
│  │  Prayer anchor blocks     │  │  Task count     │ │
│  │  Task slot rows           │  │  Duration       │ │
│  │                           │  │  Difficulty     │ │
│  │                           │  │  [Use template] │ │
│  └───────────────────────────┘  └─────────────────┘ │
├──────────────────────────────────────────────────────┤
│  TASK LIST TABLE (all tasks in template)             │
├──────────────────────────────────────────────────────┤
│  RELATED TEMPLATES (3 cards)                        │
└──────────────────────────────────────────────────────┘
```
### High-Fidelity Specs
**Breadcrumb**
- `Breadcrumb` component, `text-sm text-muted-foreground`, chevron separator
- pt-8
**Hero area**
- 2-column, 60/40 split at ≥1024px
- Left: Timeline preview (read-only, CSS-rendered; see §My Day for prayer block specs)
  - Max-height 480px, overflow hidden with `mask-image: linear-gradient(to bottom, black 80%, transparent)`
- Right: Sticky summary `Card`, p-6
  - Stat rows: icon + label + value, `text-sm`, `border-b` between rows
  - Primary CTA: `Button` full-width `"Use this template"` → `/signup/?template={slug}`
  - Secondary: `Button` variant `outline` full-width `"Preview all tasks"`
**Task list table**
- `Table` component, columns: Task name · Prayer block · Duration · Priority
- Row hover `bg-muted/50`
- Priority shown as coloured dot (`Badge` size custom 8px circle)
**Related templates**
- 3-card horizontal row, same card as library grid, pt-12
### States
| State | Treatment |
|---|---|
| Loading | Left: 5× skeleton rows; Right: skeleton card |
| Error (slug not found) | Full-page 404 with "Browse templates →" CTA |
### Primary CTA
- "Use this template" → `/signup/?template={slug}` (pre-selects on onboarding)
---
## 4. Pricing (`/pricing/`)
### Purpose
Set expectations. During MVP/beta: single free tier. No payment logic.
### Wireframe
```
┌──────────────────────────────────────────────────────┐
│  NAV                                                 │
├──────────────────────────────────────────────────────┤
│  H1: "Free during beta"                              │
│  Sub: "No card needed. No limits."                   │
├──────────────────────────────────────────────────────┤
│  SINGLE PRICING CARD (centred, max-w-sm)            │
│  Free · £0 / month                                  │
│  ✓ Feature list (8 items)                           │
│  [Get started free]                                 │
├──────────────────────────────────────────────────────┤
│  FAQ ACCORDION (4 Qs about future pricing)          │
├──────────────────────────────────────────────────────┤
│  FOOTER                                             │
└──────────────────────────────────────────────────────┘
```
### High-Fidelity Specs
**Hero**
- `pt-24 pb-12`, centred, max-w-2xl
- H1: `font-display text-5xl font-bold`
- "Beta" badge: `Badge` variant `secondary`, positioned inline after H1
**Pricing card**
- `Card` centred, max-w-sm, `ring-2 ring-primary shadow-xl p-8`
- Price: `text-5xl font-bold` + `text-sm text-muted-foreground /month`
- Feature list: `ul` with `Check` icon (lucide) in `text-success`, `text-sm`, gap-3
- CTA: `Button` full-width size `lg`, mt-8
**FAQ accordion**
- `Accordion` component, max-w-2xl centred, pt-16
- 4 items covering: "Will it stay free?", "What happens after beta?", "Is there a team plan?", "Can I export my data?"
### States
- Static page — no loading/error states required
### Primary CTA
- "Get started free" → `/signup/`
---
## 5. FAQ (`/faq/`)
### Purpose
Answer common questions; reduce support load; aid SEO with structured data.
### Wireframe
```
┌──────────────────────────────────────────────────────┐
│  NAV                                                 │
├──────────────────────────────────────────────────────┤
│  H1: "Frequently Asked Questions"                   │
│  Search input: "Search questions…"                  │
├──────────────────────────────────────────────────────┤
│  CATEGORY TABS: General · Prayer Times · Privacy    │
│             · Data · Technical                      │
├──────────────────────────────────────────────────────┤
│  ACCORDION LIST (per category)                      │
│  Q: How does prayer time calculation work?          │
│  ▼ A: [expanded content]                            │
├──────────────────────────────────────────────────────┤
│  STILL HAVE QUESTIONS? → contact link               │
└──────────────────────────────────────────────────────┘
```
### High-Fidelity Specs
**Header**
- `pt-16 pb-8`; H1 `font-display text-4xl font-bold`
- Search: `Input` full-width max-w-xl, `placeholder="Search questions…"`, with `Search` icon inside
**Category tabs**
- `Tabs` component, `TabsList` scrollable on mobile
- Active tab: default variant; inactive: ghost
**Accordion**
- `Accordion type="multiple"` (multiple open allowed)
- Trigger: `text-base font-medium`
- Content: `text-sm text-muted-foreground leading-relaxed`
- `AccordionItem` last has no border-b
**Structured data**
- `<script type="application/ld+json">` FAQPage schema injected in `<head>`
**Empty state (no search results)**
- "No results for '{query}'" + `Button` "Clear search"
### Primary CTA
- "Still have questions? Contact us" → mailto link in footer area
---
## 6. About (`/about/`)
### Purpose
Build trust. Explain the mission, the "why", and the team ethos.
### Wireframe
```
┌──────────────────────────────────────────────────────┐
│  NAV                                                 │
├──────────────────────────────────────────────────────┤
│  MISSION SECTION                                     │
│  H1: "Why we built Waqqit"                          │
│  Editorial paragraph (3–4 sentences)                │
├──────────────────────────────────────────────────────┤
│  VALUES (3-column cards: icon + title + text)        │
├──────────────────────────────────────────────────────┤
│  STORY TIMELINE (vertical, alternating L/R)         │
├──────────────────────────────────────────────────────┤
│  CLOSING CTA                                        │
└──────────────────────────────────────────────────────┘
```
### High-Fidelity Specs
**Mission**
- `pt-24 pb-16`, max-w-3xl centred
- H1: `font-display text-5xl font-bold`
- Body: `text-lg text-muted-foreground leading-relaxed`, max-w-2xl, mt-6
**Values cards**
- Same grid + card spec as Landing features
- Values: Privacy-first · Prayer-rooted · Shame-free
**Story timeline**
- Vertical centre line `w-px bg-border`
- Alternating entries: year badge + paragraph, 64px gap between items
- Year badge: `rounded-full bg-primary text-primary-foreground text-xs px-3 py-1`
### Primary CTA
- "Start planning with Waqqit" → `/signup/`
---
## 7. Privacy Policy (`/privacy/`)
### Purpose
Inform users of data practices in plain language. Required for trust and compliance.
### Wireframe
```
┌──────────────────────────────────────────────────────┐
│  NAV                                                 │
├──────────────────────────────────────────────────────┤
│  H1: "Privacy Policy"   Last updated: 2026-03-09   │
│  PLAIN LANGUAGE SUMMARY (highlighted box)           │
├──────────────────────────────────────────────────────┤
│  TABLE OF CONTENTS (anchor links)                   │
├──────────────────────────────────────────────────────┤
│  SECTION 1: What we collect                         │
│  SECTION 2: How we use it                           │
│  SECTION 3: What we never do                        │
│  SECTION 4: Local storage                           │
│  SECTION 5: Your rights                             │
│  SECTION 6: Contact                                 │
└──────────────────────────────────────────────────────┘
```
### High-Fidelity Specs
**Plain language summary box**
- `bg-info/10 border border-info/30 rounded-xl p-6 mt-8`
- `text-sm leading-relaxed`
- Opens with: *"Short version: We collect the minimum needed to run the service. We don't sell data. We don't run ads. Your prayer times and tasks stay yours."*
**Privacy wording — Key statements**
| Section | Required text |
|---|---|
| Data collected | Email address, hashed password, location (city-level only), prayer calc preference, tasks and templates you create. |
| Never collected | Device identifiers, behavioural tracking pixels, advertising IDs. |
| Local storage | Prayer time cache stored locally in your browser. Cleared when you clear browser data. |
| Sharing | We do not sell, rent, or share your personal data with third parties for commercial purposes. |
| Retention | Account data deleted within 30 days of account deletion request. |
| Your rights | Right to access, export, correct, or delete your data at any time via Settings → Data. |
**Typography**
- H2 sections: `text-2xl font-semibold`, mt-12 mb-4
- Body: `text-sm leading-7 text-foreground/80`
- Table of contents: `text-sm` anchor links, sticky left sidebar at ≥1024px
---
## 8. Terms of Service (`/terms/`)
### Purpose
Define usage terms, liability limits, and data ownership.
### Wireframe
Identical layout pattern to `/privacy/` — TOC + sectioned content.
### High-Fidelity Specs
- Same typography and container specs as Privacy
- Summary box: *"You own your data. You can leave at any time. We provide the service as-is."*
### Key Sections
1. Acceptance of terms
2. Account responsibilities
3. Acceptable use
4. Data ownership (user retains full ownership)
5. Service availability
6. Limitation of liability
7. Governing law
8. Changes to terms
9. Contact
---
## 9. Login (`/login/`)
### Purpose
Authenticate returning users efficiently and securely.
### Wireframe
```
┌──────────────────────────────────────────────────────┐
│  NAV (minimal: Logo only)                           │
├──────────────────────────────────────────────────────┤
│  ┌─────────────────────────────────┐                │
│  │  LOGO  (centred)                │                │
│  │  H1: "Welcome back"            │                │
│  │  [Email input]                  │                │
│  │  [Password input]               │                │
│  │  Forgot password?      ↗        │                │
│  │  [Sign in]                      │                │
│  │  ─── or ───                     │                │
│  │  Don't have an account? Sign up │                │
│  └─────────────────────────────────┘                │
└──────────────────────────────────────────────────────┘
```
### High-Fidelity Specs
**Layout**
- Full viewport height, `flex items-center justify-center bg-background`
- Form card: `Card` max-w-sm w-full, p-8, `shadow-lg`
**Inputs**
- `Label` + `Input` pairs, gap-2, mb-4
- Email: `type="email"`, `placeholder="you@example.com"`, `autoComplete="email"`
- Password: `type="password"`, `autoComplete="current-password"`, with show/hide toggle (`Eye`/`EyeOff` icon button)
**Forgot password**
- `text-sm text-primary hover:underline`, right-aligned above submit button
**Submit button**
- `Button` full-width size `lg`, `"Sign in"`
- Loading state: `Button` disabled with `Loader2` spin icon
**Divider + social CTA**
- `<hr>` with "or" text overlay, `text-xs text-muted-foreground`
- Signup link: `text-sm`, centred
**Error states**
| Error | Display |
|---|---|
| Invalid credentials | `Alert` variant `destructive` above form: "Email or password is incorrect." |
| Email not found | Same alert: "No account found. [Sign up →]" |
| Network error | Alert: "Something went wrong. Please try again." |
| Rate limited | Alert: "Too many attempts. Please wait 5 minutes." |
**Redirect**
- On success → `/app/today/` or `?redirect=` param destination
---
## 10. Signup (`/signup/`)
### Purpose
Create a new account and guide user through a 4-step onboarding wizard.
### Wireframe — Step 1: Account
```
┌──────────────────────────────────────────────────────┐
│  NAV (Logo only)                                    │
│  Progress: ●●○○  Step 1 of 4                       │
├──────────────────────────────────────────────────────┤
│  H1: "Create your account"                          │
│  [Full name input]                                  │
│  [Email input]                                      │
│  [Password input]                                   │
│  [Confirm password]                                 │
│  ☐ I agree to Terms & Privacy Policy               │
│  [Continue →]                                       │
└──────────────────────────────────────────────────────┘
```
### Wireframe — Step 2: Location
```
│  H1: "Where are you based?"                        │
│  Sub: "Used only for prayer time calculation"      │
│  [City search autocomplete]                         │
│  OR [Use my location] (geolocation)                │
│  [← Back]  [Continue →]                            │
```
### Wireframe — Step 3: Prayer method
```
│  H1: "Choose your calculation method"              │
│  Radio list: MWL · ISNA · Egypt · Makkah · Karachi │
│  [← Back]  [Continue →]                            │
```
### Wireframe — Step 4: First template
```
│  H1: "Pick a starting template"                    │
│  Sub: "You can change this anytime"                │
│  Template cards (3, horizontal): Work · Student    │
│                                   · Blank          │
│  [← Back]  [Go to my day →]                       │
```
### High-Fidelity Specs
**Progress bar**
- `Progress` component, `value={step * 25}`, h-1, `bg-primary`, w-full at top of card
**Step card**
- Same `Card` max-w-sm spec as Login
**Location step privacy note**
- `text-xs text-muted-foreground` below input: *"Your city is used locally to fetch prayer times. We never store precise GPS coordinates."*
**Template cards (step 4)**
- 3× `Card` 160×120px, radio-style selection (ring on selected)
- Selected: `ring-2 ring-primary`
- Each: icon (lucide) + template name
**Validation**
- Inline `text-xs text-danger` beneath each field
- Submit blocked until all required fields valid (via react-hook-form + zod)
**Error states**
| Error | Display |
|---|---|
| Email already used | Inline error: "This email is already registered. [Log in →]" |
| Weak password | Inline: "Password must be at least 8 characters." |
| Location not found | Alert: "We couldn't find that city. Try a nearby city name." |
---
## 11. App: Today / My Day (`/app/today/`)
### Purpose
The primary daily interface. A vertical prayer-anchored timeline for the current day.
### Wireframe
```
┌──────────────────────────────────────────────────────┐
│  SIDEBAR (64px collapsed / 240px expanded)          │
│  + TOP BAR (56px)                                   │
├────────┬─────────────────────────────────────────── │
│ SIDE   │  TOP BAR: Prayer countdown · Date · Adaptability buttons │
│ BAR    ├──────────────────────────────────────────── │
│        │  MORNING HEADER: Mon 9 Mar · 15 Ramadan    │
│  ☀️    │  ──────────────────────────────────────── │
│  Today │  [🕌 Fajr  04:52 – 06:10]  PRAYER ANCHOR │
│  ✓ Tasks│  ┌──────────────────────────────────────┐ │
│  📋    │  │ Task: Morning Adhkar         ○  15min │ │
│  Templ.│  │ Task: Read Quran (1 juz)     ○  30min │ │
│  ⚙️   │  └──────────────────────────────────────┘ │
│  Settgs│  [🕌 Dhuhr 12:34]  PRAYER ANCHOR         │
│        │  + Add task                               │
│        │  [🕌 Asr  15:48]                         │
│        │  ...                                      │
│        │  💤 Rest well. Tomorrow is a new day.     │
└────────┴──────────────────────────────────────────── │
```
### High-Fidelity Specs
**App shell**
- Sidebar: `w-16 md:w-60`, `bg-sidebar-background border-r`, transition width on hover/toggle
- Top bar: `h-14 border-b bg-background/80 backdrop-blur-sm sticky top-0 z-30`
- Main content: `ml-16 md:ml-60`, `px-4 md:px-8`, `max-w-2xl mx-auto`
**Top bar contents**
- Left: Page title `"My Day"`, `text-lg font-semibold`
- Centre: Prayer countdown chip: `[🕌 Dhuhr in 1h 23m]`
  - `bg-muted rounded-full px-4 py-1 text-sm font-mono`
- Right: Adaptability buttons
  - 🕐 Late · 🚨 Emergency · 🔋 Low Energy
  - Each: `Button` variant `outline` size `sm` with icon
**Morning header**
- Gregorian date: `text-2xl font-display font-bold`
- Hijri date: `text-sm text-muted-foreground`
- Weather (optional): `text-sm` inline icon + temp
- `pb-4 border-b mb-6`
**Prayer anchor block**
- Full-width, `bg-gradient-to-r from-[hsl(var(--prayer-fajr)/0.1)] to-transparent`
- `rounded-xl px-4 py-3 flex items-center gap-3`
- Left: mosque icon (custom SVG or lucide `Sunset`) 24×24px
- Prayer name: `text-base font-semibold`
- Time window: `text-sm text-muted-foreground font-mono`
- Right: "Mark prayed" checkbox (`Checkbox` component)
- Top/bottom margin: `my-4`
**Prayer-specific gradient tokens**
| Prayer | Gradient start |
|---|---|
| Fajr | `--prayer-fajr` (dawn blue) |
| Dhuhr | `--prayer-dhuhr` (gold) |
| Asr | `--prayer-asr` (amber) |
| Maghrib | `--prayer-maghrib` (orange) |
| Isha | `--prayer-isha` (indigo) |
**Task row**
- `flex items-center gap-3 py-3 border-b border-border/50`
- Left: `Checkbox`, 20×20px
- Middle: task name `text-sm font-medium` (strike-through when done: `line-through text-muted-foreground`)
- Right: duration chip `text-xs text-muted-foreground bg-muted rounded px-2 py-0.5`
- Long-press / right-click → context menu: Edit · Move · Delete
- Completed task: `opacity-60`
**"+ Add task" inline**
- `Button` variant `ghost` size `sm` with `Plus` icon
- Appears below last task in each prayer block
**Sleep marker**
- `text-center text-sm text-muted-foreground italic py-8`
- Crescent icon above text
**Empty state (no tasks for a block)**
- `text-xs text-muted-foreground italic` "No tasks scheduled here yet."
- Tap to add
**Loading state**
- 5× skeleton prayer blocks, each `h-16 rounded-xl`, with 2× task skeleton rows each
**Adaptability modal (on button tap)**
- `Dialog` component
- Late: "How late are you running?" → 15/30/45/60min → regenerates slots
- Emergency: "Something came up" → collapses all non-essential tasks
- Low Energy: "Low energy day" → reduces task count by 50%
### Primary CTA
- Per task: tap checkbox to complete
- Per prayer: tap to mark prayed
### Secondary Actions
- "+ Add task" in each block
- Adaptability buttons (top bar)
- Swipe left on task → delete (mobile)
---
## 12. My Day as Bricks Page (Shortcode Rendering)
### WordPress / Bricks Implementation
The `/app/today/` page in the WordPress context is rendered via a Bricks Builder page template with a single central shortcode.
**Page template structure (Bricks)**
```
[Section: app-shell]
  [Div: app-sidebar]          ← Bricks Nav Element
  [Div: app-main]
    [Div: top-bar]
      [Shortcode: waqqit_prayer_countdown]
      [Shortcode: waqqit_adaptability_buttons]
    [Div: timeline-content]
      [Shortcode: waqqit_today_timeline]
```
**Shortcode: `[waqqit_today_timeline]`**
```php
// Renders the full prayer-anchored timeline for the current user's day.
// Attributes:
//   user_id    – int, defaults to current logged-in user
//   date       – Y-m-d, defaults to today
//   show_done  – true/false, default true
//   compact    – true/false, default false (compact hides duration chips)
//
// Output: server-rendered HTML div.waqqit-timeline
//         Hydrated client-side via wp_localize_script() data
//
// Example:
[waqqit_today_timeline date="today" show_done="true" compact="false"]
```
**Output HTML skeleton**
```html
<div class="waqqit-timeline" data-user="<?php echo $user_id; ?>" data-date="<?php echo $date; ?>">
  <div class="waqqit-day-header">
    <h2 class="waqqit-date-gregorian"><!-- e.g. Monday, 9 March 2026 --></h2>
    <span class="waqqit-date-hijri"><!-- e.g. 15 Ramadan 1447 --></span>
  </div>
  <!-- Repeated per prayer block -->
  <div class="waqqit-prayer-anchor waqqit-prayer-fajr">
    <span class="waqqit-prayer-icon">🕌</span>
    <span class="waqqit-prayer-name">Fajr</span>
    <span class="waqqit-prayer-time">04:52 – 06:10</span>
    <label class="waqqit-prayer-check">
      <input type="checkbox" data-prayer="fajr" data-date="<?php echo $date; ?>">
      Mark prayed
    </label>
  </div>
  <div class="waqqit-task-block" data-block="post-fajr">
    <!-- Repeated per task -->
    <div class="waqqit-task-row" data-task-id="42">
      <input type="checkbox" class="waqqit-task-check" data-task="42">
      <span class="waqqit-task-name">Morning Adhkar</span>
      <span class="waqqit-task-duration">15 min</span>
    </div>
    <button class="waqqit-add-task" data-block="post-fajr">+ Add task</button>
  </div>
  <!-- ... additional prayer anchors + task blocks ... -->
  <div class="waqqit-sleep-marker">
    <span>💤 Rest well. Tomorrow is a new day.</span>
  </div>
</div>
```
**CSS class mapping (Bricks-compatible)**
| BEM class | Tailwind equivalent | Notes |
|---|---|---|
| `.waqqit-timeline` | `max-w-2xl mx-auto px-4` | Container |
| `.waqqit-prayer-anchor` | `rounded-xl px-4 py-3 my-4` | Per-prayer |
| `.waqqit-prayer-fajr` | `bg-[hsl(220,60%,56%,0.1)]` | Dawn blue tint |
| `.waqqit-prayer-dhuhr` | `bg-[hsl(45,90%,55%,0.1)]` | Gold tint |
| `.waqqit-prayer-maghrib` | `bg-[hsl(15,85%,55%,0.1)]` | Orange tint |
| `.waqqit-task-row` | `flex items-center gap-3 py-3 border-b` | Task item |
| `.waqqit-task-check` | `w-5 h-5 rounded border-2` | Checkbox |
| `.waqqit-sleep-marker` | `text-center text-sm italic py-8` | Footer |
**JS interactions (vanilla, enqueued via `wp_enqueue_script`)**
```javascript
// waqqit-timeline.js
document.querySelectorAll('.waqqit-task-check').forEach(cb => {
  cb.addEventListener('change', async (e) => {
    const taskId = e.target.closest('.waqqit-task-row').dataset.taskId;
    const done = e.target.checked;
    const row = e.target.closest('.waqqit-task-row');
    row.classList.toggle('waqqit-task-done', done);
    await fetch(waqqitData.ajaxUrl, {
      method: 'POST',
      headers: { 'Content-Type': 'application/json' },
      body: JSON.stringify({ action: 'waqqit_toggle_task', task_id: taskId, done, nonce: waqqitData.nonce })
    });
  });
});
document.querySelectorAll('.waqqit-prayer-check input').forEach(cb => {
  cb.addEventListener('change', async (e) => {
    const prayer = e.target.dataset.prayer;
    const date = e.target.dataset.date;
    await fetch(waqqitData.ajaxUrl, {
      method: 'POST',
      headers: { 'Content-Type': 'application/json' },
      body: JSON.stringify({ action: 'waqqit_mark_prayer', prayer, date, done: e.target.checked, nonce: waqqitData.nonce })
    });
  });
});
```
---
## 13. App: Tasks (`/app/tasks/`)
### Purpose
Full CRUD task management. Add, edit, reorder, tag, and prioritise all user tasks.
### Wireframe
```
┌──────────────────────────────────────────────────────┐
│  SIDEBAR + TOP BAR                                  │
├────────┬─────────────────────────────────────────── │
│        │  H1: Tasks       [+ New task]              │
│        │  ──────────────────────────────────────── │
│        │  FILTER BAR: All · Today · Upcoming · Done │
│        │  Sort: [Priority ▼] [Prayer block ▼]       │
│        │  ──────────────────────────────────────── │
│        │  TASK LIST                                 │
│        │  ┌───────────────────────────────────────┐ │
│        │  │ ☐ Task name          [Fajr] [High] …  │ │
│        │  │ ☐ Task name          [Asr]  [Med]  …  │ │
│        │  └───────────────────────────────────────┘ │
└────────┴──────────────────────────────────────────── │
```
### High-Fidelity Specs
**Page header**
- H1 `text-2xl font-bold` inline with `Button` "+ New task" (right-aligned)
**Filter bar**
- `Tabs` component: All · Today · Upcoming · Done
- Sort dropdowns: `Select` component, `text-sm`
**Task list**
- `w-full` table-like rows, no `<table>` element (accessibility: use `role="list"`)
- Each row: `flex items-center gap-3 px-4 py-3 border-b hover:bg-muted/50 rounded-lg`
  - Drag handle: `GripVertical` icon, `text-muted-foreground`, leftmost (desktop only)
  - `Checkbox` 20px
  - Task name: `text-sm font-medium`, flex-1
  - Prayer block badge: `Badge` variant `outline` size `sm`
  - Priority dot: 8px circle, colour by priority
  - Duration: `text-xs text-muted-foreground`
  - `MoreHorizontal` icon → dropdown: Edit · Duplicate · Move to · Delete
**New task sheet (slide-in)**
- `Sheet` from right, 400px wide
- Fields: Name (required) · Description (textarea) · Prayer block (select) · Duration (input) · Priority (radio) · Tags (multi-input)
- `Button` "Save task" + `Button` variant `ghost` "Cancel"
**Empty state**
- Illustration (pencil + notepad SVG), "No tasks yet.", `Button` "+ Add your first task"
**Loading**
- 8× skeleton rows `h-12`
### Primary CTA
- "New task" button → opens `Sheet`
---
## 14. App: My Templates (`/app/templates/`)
### Purpose
View, apply, and manage the user's saved day templates.
### Wireframe
```
┌──────────────────────────────────────────────────────┐
│  SIDEBAR + TOP BAR                                  │
├────────┬─────────────────────────────────────────── │
│        │  H1: My Templates    [+ Create template]   │
│        │  ──────────────────────────────────────── │
│        │  APPLIED TODAY: [Ramadan Day] [Change]     │
│        │  ──────────────────────────────────────── │
│        │  SAVED TEMPLATES GRID (2-col)              │
│        │  ┌─────────────┐  ┌─────────────┐         │
│        │  │ Template    │  │ Template    │         │
│        │  │ [Apply] [✎] │  │ [Apply] [✎] │         │
│        │  └─────────────┘  └─────────────┘         │
│        │  BROWSE LIBRARY →                          │
└────────┴──────────────────────────────────────────── │
```
### High-Fidelity Specs
**Applied today banner**
- `bg-primary/5 border border-primary/20 rounded-xl p-4 mb-6 flex items-center justify-between`
- Left: `"Active: Ramadan Day"` `text-sm font-medium`
- Right: `Button` variant `outline` size `sm` "Change"
**Template grid**
- `grid-cols-1 sm:grid-cols-2 gap-4`
- Card: `Card` p-4, `cursor-pointer hover:shadow-md`
  - Header: name `font-semibold`, task count `text-xs text-muted-foreground`
  - Footer: `Button` size `sm` "Apply today" + `Button` variant `ghost` size `icon` edit icon
**Create template dialog**
- `Dialog` (not Sheet for this one — needs more vertical space)
- Fields: Name · Description · Base on (select existing or blank) · [Save]
**Empty state**
- "You haven't saved any templates yet." + `Button` "Browse library"
---
## 15. App: Trackers (`/app/trackers/`) — Post-MVP
### Purpose
Weekly habit grid (M–Su). No streaks, no shame colours. Neutral check-in only.
### Wireframe
```
┌──────────────────────────────────────────────────────┐
│  SIDEBAR + TOP BAR                                  │
├────────┬─────────────────────────────────────────── │
│        │  H1: Trackers   [← This week]  [Next →]   │
│        │  ──────────────────────────────────────── │
│        │  WEEK GRID (7 columns)                     │
│        │        M  T  W  T  F  S  S                │
│        │  Habit1 ○  ●  ●  ○  ●  ○  ○              │
│        │  Habit2 ●  ●  ○  ●  ●  ●  ○              │
│        │  [+ Add habit]                             │
└────────┴──────────────────────────────────────────── │
```
### High-Fidelity Specs
**Week header**
- `flex justify-between items-center mb-6`
- Week range: `"3 – 9 March 2026"`, `text-base font-semibold`
- Prev/Next: `Button` variant `ghost` size `icon` with `ChevronLeft/Right`
**Grid**
- `Table` component, 8 columns (label + 7 days)
- Day header cells: `text-xs text-muted-foreground uppercase` (Mon, Tue…)
- Today column: header `text-primary font-bold`
- Check cell: 32×32px `Button` variant `ghost` size `icon`
  - Unchecked: `Circle` icon, `text-muted-foreground/40`
  - Checked: `CheckCircle2` icon, `text-primary` (neutral blue — no green/red shame)
**Colour philosophy**
- Checked: `text-primary` (brand blue only — no "achievement green")
- No streaks counter, no heatmap, no "you broke your streak" states
**Add habit sheet**
- `Sheet` from right: Habit name (text) · Prayer block link (optional select) · Frequency (daily/weekdays/weekends) · [Save]
**Empty state**
- "No habits tracked yet. Add one to get started." + `Button` "+ Add habit"
---
## 16. App: Goals (`/app/goals/`) — Post-MVP
### Purpose
Long-term goals linked to daily tasks. Overview of progress without gamification.
### Wireframe
```
┌──────────────────────────────────────────────────────┐
│  SIDEBAR + TOP BAR                                  │
├────────┬─────────────────────────────────────────── │
│        │  H1: Goals          [+ New goal]           │
│        │  ──────────────────────────────────────── │
│        │  GOAL CARDS (1-col list)                   │
│        │  ┌──────────────────────────────────────┐  │
│        │  │ 📖 Finish reading Fiqh primer        │  │
│        │  │ Progress: ████████░░  80%             │  │
│        │  │ 8/10 tasks · Due: Ramadan end        │  │
│        │  └──────────────────────────────────────┘  │
└────────┴──────────────────────────────────────────── │
```
### High-Fidelity Specs
**Goal card**
- `Card` p-5, `mb-4`
- Icon (emoji or lucide): 32×32px, `text-2xl`
- Title: `font-semibold text-base`
- Progress bar: `Progress` component, `h-2`, mt-2, mb-1
- Sub-row: `text-xs text-muted-foreground` "8 of 10 tasks · Due Ramadan end"
- `CardFooter`: `Button` variant `ghost` size `sm` "View tasks" + `Button` variant `ghost` size `icon` edit
**New goal dialog**
- `Dialog`: Name · Description · Target date (`Calendar` popover) · Link tasks (multi-select) · [Create goal]
**Empty state**
- "No goals yet. Set a meaningful one." + `Button` "+ Add goal"
---
## 17. App: Insights (`/app/insights/`) — Post-MVP
### Purpose
Weekly patterns, energy distribution, schedule quality. Read-only, no gamification.
### Wireframe
```
┌──────────────────────────────────────────────────────┐
│  SIDEBAR + TOP BAR                                  │
├────────┬─────────────────────────────────────────── │
│        │  H1: Insights   Week of 3–9 March 2026    │
│        │  ──────────────────────────────────────── │
│        │  SUMMARY ROW (3 stat cards)                │
│        │  Tasks done / Prayer completion / Focus hrs│
│        │  ──────────────────────────────────────── │
│        │  CHART: Tasks by prayer block (bar)        │
│        │  CHART: Completion trend (line, 4 weeks)   │
│        │  CHART: Energy by day (stacked bar)        │
└────────┴──────────────────────────────────────────── │
```
### High-Fidelity Specs
**Stat summary cards (×3)**
- `grid-cols-3 gap-4`; each `Card` p-4
- Big number: `text-3xl font-bold font-display`
- Label: `text-xs text-muted-foreground uppercase tracking-wider`
- No colours for up/down — plain text only
**Charts (recharts)**
- Container: `w-full h-[240px]`
- All charts: `text-sm` axis labels, `--foreground` gridlines at 10% opacity
- Bar chart fills: prayer colour tokens
- Tooltip: `bg-background border rounded-lg shadow-lg px-3 py-2 text-sm`
- No animation surprises — `isAnimationActive={false}` by default
**Week navigation**
- Same prev/next chevron pattern as Trackers
**Empty state (< 3 days of data)**
- "Not enough data yet. Come back after a few days." — no chart rendered
**Loading state**
- Skeleton stat cards + skeleton chart placeholder `h-[240px] rounded-xl`
---
## 18. App: Settings (`/app/settings/`)
### Purpose
Configure location, prayer method, sleep window, language, notification preferences, and data management.
### Wireframe
```
┌──────────────────────────────────────────────────────┐
│  SIDEBAR + TOP BAR                                  │
├────────┬─────────────────────────────────────────── │
│        │  H1: Settings                              │
│        │  ──────────────────────────────────────── │
│        │  TABS: General · Prayer · Notifications   │
│        │        Appearance · Data                  │
│        │  ──────────────────────────────────────── │
│        │  [Tab content below]                       │
│        │  [Save changes]                            │
└────────┴──────────────────────────────────────────── │
```
### High-Fidelity Specs
**Tabs**
- `Tabs` component; 5 tabs
- Tab content: `max-w-lg` form, gap-6 between field groups
**General tab**
- Display name (text input)
- Language (`Select`: English · عربي · اردو · Türkçe)
- Date format (toggle: DD/MM/YYYY · MM/DD/YYYY · Hijri primary)
- Time format (toggle: 12h · 24h)
**Prayer tab**
- City / Location (`Input` + `Button` "Detect" with `MapPin` icon)
  - Privacy note: `text-xs text-muted-foreground` *"City-level only. Never stored as GPS coordinates."*
- Calculation method (`Select`: MWL · ISNA · Egypt · Makkah · Karachi · Tehran · Jafari)
- Madhab for Asr (toggle: Shafi'i / Hanbali / Maliki · Hanafi)
- Sleep window: Start time + End time (`Input type="time"`)
**Notifications tab**
- Prayer reminder: `Switch` + `Select` (5/10/15/30 min before)
- Daily plan reminder: `Switch` + `Input type="time"` "Every day at…"
- Weekly insights digest: `Switch`
**Appearance tab**
- Theme: `RadioGroup` Dark · Light · System
- Timeline density: `Slider` min=1 max=3 (Compact · Default · Spacious)
- RTL/LTR: auto-detect (shown, not editable — reflects browser language)
**Data tab**
- Export data: `Button` variant `outline` "Download my data (JSON)"
- Delete account: `Button` variant `destructive` "Delete my account"
  - Triggers `AlertDialog`: "Are you sure? This is permanent." with `Button` destructive confirm
**Save button**
- `Button` size `default` "Save changes", sticky bottom of content area on mobile
- Success: `Toast` (sonner) "Settings saved."
- Error: `Toast` variant `destructive` "Failed to save. Try again."
---
## 19. Global Error & Loading Patterns
### App shell loading (initial auth check)
- Full-screen `flex items-center justify-center h-screen`
- `Loader2` 40px `animate-spin text-primary`
### 404 — inside `/app/`
- "Page not found. Let's go back to your day." + `Button` → `/app/today/`
### 404 — outside `/app/`
- "Hmm, that page doesn't exist." + `Button` → `/`
### 500 / Unhandled error (Error Boundary)
- Full-screen friendly error card
- "Something went wrong. Reload the page."
- `Button` "Reload" (calls `window.location.reload()`)
- `Button` variant `ghost` "Contact support" (mailto)
### Offline banner
- Fixed top banner: `bg-warning/10 border-b border-warning text-warning-foreground`
- "You're offline. Changes will sync when you reconnect."
- `XIcon` dismiss button
---
## 20. Mobile-Specific Patterns
### Bottom navigation (< 768px)
```
┌─────────────────────────────────────────────────────┐
│  [☀️ Today]  [✓ Tasks]  [📋 Templates]  [⚙️ Settings] │
└─────────────────────────────────────────────────────┘
```
- `fixed bottom-0 left-0 right-0 h-16 border-t bg-background`
- 4 icon + label items; active item `text-primary`
- After L1 unlock: 3 items + `MoreHorizontal` overflow → `Sheet`
### Mobile task interaction
- Tap: toggle done
- Long press (300ms): open context menu (`ContextMenu` → Sheet with edit form)
- Swipe left → delete with undo `Toast`
### Prayer anchor mobile
- Full-width tap target minimum 48px height (WCAG 2.5.5)
- "Mark prayed" label visible; not icon-only
---
*End of Waqqit Screen Design Specifications — v1.0*
