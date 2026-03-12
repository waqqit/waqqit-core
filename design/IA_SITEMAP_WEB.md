# Waqqit — Web Information Architecture & Sitemap
**Version:** 1.0  
**Date:** 2026-03-08  
**Runtime:** WordPress + Bricks Builder + Shortcodes + wp-admin
---
## 1. Sitemap Overview
```
waqqit.app/
├── / ................................. Landing (marketing home)
├── /templates/ ...................... Templates Library landing
│   └── /templates/{slug}/ ........... Template detail
├── /pricing/ ........................ Pricing (placeholder)
├── /faq/ ............................ FAQ
├── /about/ .......................... About
├── /privacy/ ........................ Privacy Policy
├── /terms/ .......................... Terms of Service
│
├── /login/ .......................... Login
├── /signup/ ......................... Signup
├── /reset-password/ ................. Password reset
│
├── /app/ ............................ App shell (authenticated)
│   ├── /app/today/ .................. My Day timeline (default)
│   ├── /app/tasks/ .................. Task list & management
│   ├── /app/templates/ .............. User templates library
│   ├── /app/trackers/ ............... Habit trackers (post-MVP)
│   ├── /app/goals/ .................. Goals overview (post-MVP)
│   ├── /app/insights/ ............... Weekly insights (post-MVP)
│   └── /app/settings/ ............... User settings
│
└── /wp-admin/
    └── waqqit/ ...................... Admin area
        ├── waqqit/settings/ ......... Global plugin settings
        ├── waqqit/tasks/ ............ Task management
        └── waqqit/templates/ ........ Templates management
```
---
## 2. Marketing Pages
| Path | Page | Purpose | MVP | Notes |
|---|---|---|---|---|
| `/` | Landing | Hero + value prop + CTA to signup | ✅ | Single H1: "Your prayers. Your plan. Your day." |
| `/templates/` | Templates Library | Browse pre-built day templates (Work Day, Ramadan, etc.) | ✅ | Grid layout, filterable by category |
| `/templates/{slug}/` | Template Detail | Preview a template's structure, schedule shape, and included tasks | ✅ | CTA: "Use this template" → signup/login |
| `/pricing/` | Pricing | Placeholder pricing tiers or "Free during beta" message | ✅ | Static Bricks page, no payment logic in MVP |
| `/faq/` | FAQ | Common questions about prayer-time calculation, privacy, data | ✅ | Accordion pattern, structured data (JSON-LD) |
| `/about/` | About | Mission, team, why Waqqit exists | ✅ | Editorial tone, no social links |
| `/privacy/` | Privacy Policy | Data handling, local storage, zero tracking commitment | ✅ | Legal text, plain language summary at top |
| `/terms/` | Terms of Service | Usage terms, liability, data ownership | ✅ | Standard legal page |
### Marketing Page Hierarchy
| Level | Parent | Children |
|---|---|---|
| L0 | `/` (Landing) | — |
| L1 | Global nav | `/templates/`, `/pricing/`, `/faq/`, `/about/` |
| L2 | `/templates/` | `/templates/{slug}/` |
| Footer only | — | `/privacy/`, `/terms/` |
---
## 3. Authentication Pages
| Path | Page | Purpose | MVP | Notes |
|---|---|---|---|---|
| `/login/` | Login | Email + password login | ✅ | Redirect to `/app/today/` on success |
| `/signup/` | Signup | Account creation → onboarding wizard | ✅ | 4-step onboarding starts after signup |
| `/reset-password/` | Password Reset | Email-based password recovery | ✅ | Standard WP password reset flow |
### Auth Flow
```
/signup/ → Onboarding Wizard (4 steps) → /app/today/
/login/ → /app/today/
/reset-password/ → email link → /login/
```
---
## 4. App Shell Pages (Authenticated)
All app pages live under `/app/` and share a common shell: sidebar navigation (LTR) or right-side navigation (RTL), top bar with prayer countdown, and adaptability buttons.
| Path | Page | Purpose | MVP | Progressive Disclosure Level |
|---|---|---|---|---|
| `/app/today/` | My Day | Vertical timeline showing today's prayer-anchored schedule | ✅ | L0 — visible from first use |
| `/app/tasks/` | Tasks | Full task list: add, edit, reorder, tag, set priority | ✅ | L1 — visible after 3 days |
| `/app/templates/` | My Templates | User's saved and applied day templates | ✅ | L2 — user explicitly enables |
| `/app/trackers/` | Trackers | Weekly habit grid (M–Su), no streaks, no shame colours | Post-MVP | L2 — user explicitly enables |
| `/app/goals/` | Goals | Long-term goals linked to daily tasks | Post-MVP | L2 — user explicitly enables |
| `/app/insights/` | Insights | Weekly patterns, energy distribution, schedule quality | Post-MVP | L3 — user explicitly enables |
| `/app/settings/` | Settings | Location, prayer calc method, sleep window, preferences | ✅ | L0 — always accessible |
### App Shell Layout
| Component | Position (LTR) | Position (RTL) | Content |
|---|---|---|---|
| Sidebar nav | Left | Right | Page links, user avatar, logout |
| Top bar | Top full-width | Top full-width | Current prayer countdown, date, adaptability buttons |
| Main content | Centre | Centre | Page-specific content |
| Bottom nav (mobile) | Bottom fixed | Bottom fixed | Today, Tasks, Templates, Settings |
### App Navigation Priority
| Priority | Desktop sidebar | Mobile bottom bar |
|---|---|---|
| Always visible | Today, Tasks, Settings | Today, Tasks, Settings |
| After L1 unlock | + Templates | + Templates (replaces overflow) |
| After L2 unlock | + Trackers, Goals | Overflow menu → Trackers, Goals |
| After L3 unlock | + Insights | Overflow menu → Insights |
---
## 5. My Day Page — Detailed IA
The primary screen. Structured as a vertical timeline between prayer anchors.
| Section | Content | Interaction |
|---|---|---|
| **Morning header** | Date (Gregorian + Hijri), greeting, weather icon (optional) | — |
| **Adaptability bar** | Three buttons: 🕐 Late · 🚨 Emergency · 🔋 Low Energy | One-tap triggers schedule regeneration |
| **Fajr anchor** | Prayer window block (time, mosque name if set) | Tap → mark prayed / not yet |
| **Morning block** | Tasks between Fajr and Dhuhr | Tap task → toggle done. Long-press → edit. |
| **Dhuhr anchor** | Prayer window block | Same as Fajr |
| **Afternoon block** | Tasks between Dhuhr and Asr | Same interaction |
| **Asr anchor** | Prayer window block | Same |
| **Late afternoon block** | Tasks between Asr and Maghrib | Same |
| **Maghrib anchor** | Prayer window block | Same |
| **Evening block** | Tasks between Maghrib and Isha | Same |
| **Isha anchor** | Prayer window block | Same |
| **Night wind-down** | Tasks/routines between Isha and sleep window | Same |
| **Sleep marker** | "Rest well. Tomorrow is a new day." | — |
---
## 6. Admin Pages (wp-admin)
Accessible only to site administrators via WordPress admin panel.
| Path | Page | Purpose | MVP |
|---|---|---|---|
| `/wp-admin/admin.php?page=waqqit` | Dashboard | Plugin status, API health, active user count | ✅ |
| `/wp-admin/admin.php?page=waqqit-settings` | Global Settings | Default prayer calc method, API endpoint, cache TTL, fallback location | ✅ |
| `/wp-admin/admin.php?page=waqqit-tasks` | Task Management | View/edit/delete default task library, manage task tags and categories | ✅ |
| `/wp-admin/admin.php?page=waqqit-templates` | Templates Management | Create/edit/delete day templates available to all users | ✅ |
### Admin Navigation
| Menu Item | Submenu Items |
|---|---|
| Waqqit (top-level) | Dashboard, Settings, Tasks, Templates |
---
## 7. Page Purpose Matrix
| Page | Primary User Action | Data Displayed | Data Modified | Auth Required |
|---|---|---|---|---|
| Landing | Read → signup | Marketing copy | None | No |
| Templates Library | Browse → select | Template cards | None | No |
| Template Detail | Preview → CTA | Template structure | None | No |
| Pricing | Read | Tier info | None | No |
| FAQ | Read | Q&A pairs | None | No |
| Login | Authenticate | Form | Session | No |
| Signup | Create account | Form | User record | No |
| My Day | View + interact with schedule | Today's timeline | Task completion status | Yes |
| Tasks | Manage task list | All user tasks | Tasks (CRUD) | Yes |
| My Templates | Apply/manage templates | User templates | Template assignments | Yes |
| Trackers | Track habits | Weekly grid | Habit check-ins | Yes |
| Goals | Review goals | Goal list + progress | Goals (CRUD) | Yes |
| Insights | Review patterns | Charts + summaries | None (read-only) | Yes |
| Settings | Configure preferences | Current settings | User preferences | Yes |
| wp-admin Settings | Configure plugin | Plugin config | Global settings | Yes (admin) |
| wp-admin Tasks | Manage defaults | Task library | Default tasks | Yes (admin) |
| wp-admin Templates | Manage templates | Template library | System templates | Yes (admin) |
---
## 8. URL Conventions
| Rule | Convention | Example |
|---|---|---|
| Marketing pages | Root-level slugs | `/pricing/` |
| Auth pages | Root-level slugs | `/login/` |
| App pages | `/app/` prefix | `/app/today/` |
| Admin pages | WP admin query params | `?page=waqqit-settings` |
| Template detail | Nested under `/templates/` | `/templates/ramadan-day/` |
| Trailing slashes | Always present | `/about/` not `/about` |
| Language prefix (post-MVP) | `/ar/`, `/ur/`, `/tr/` | `/ar/app/today/` |
---
## 9. Redirect Rules
| Condition | From | To |
|---|---|---|
| Authenticated user visits `/login/` | `/login/` | `/app/today/` |
| Authenticated user visits `/signup/` | `/signup/` | `/app/today/` |
| Unauthenticated user visits `/app/*` | `/app/*` | `/login/?redirect={path}` |
| New user completes signup | `/signup/` | Onboarding wizard → `/app/today/` |
| User visits `/app/` (no sub-path) | `/app/` | `/app/today/` |
| 404 inside `/app/` | `/app/unknown/` | `/app/today/` |
| 404 outside `/app/` | `/unknown/` | `/` (landing) |
---
## 10. RTL Considerations for IA
| Element | LTR Behaviour | RTL Behaviour |
|---|---|---|
| Sidebar nav | Left-aligned | Right-aligned (CSS `inset-inline-start`) |
| Timeline flow | Top-to-bottom, labels left | Top-to-bottom, labels right |
| Breadcrumbs | Left → Right arrows | Right → Left arrows (CSS `direction: rtl`) |
| URL structure | Unchanged | Unchanged (URLs are always LTR) |
| Reading order | Left-to-right | Right-to-left (`dir="rtl"` on `<html>`) |
---
*End of Waqqit Information Architecture & Sitemap*
