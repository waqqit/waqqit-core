# Waqqit — WordPress + Bricks Builder Implementation Mapping
**Version:** 1.0  
**Date:** 2026-03-09  
**Runtime:** WordPress 6.x + Bricks Builder 1.x + Custom Plugin (shortcodes + wp-admin pages)
---
## 1. Page Type Definitions
| Type | Description | Rendering | Auth | Example |
|------|-------------|-----------|------|---------|
| **Content Page** | Static/editorial marketing content | Bricks Builder templates only | No | `/about/`, `/pricing/` |
| **Hybrid Page** | Bricks layout + dynamic shortcode regions | Bricks template wrapping `[waqqit_*]` shortcodes | Optional | `/templates/`, `/login/` |
| **App Page** | Fully dynamic, shortcode-driven UI | Minimal Bricks shell + `[waqqit_app]` shortcode | Yes | `/app/today/`, `/app/tasks/` |
| **Admin Page** | WordPress admin panel page | `add_menu_page()` / `add_submenu_page()` PHP callbacks | Yes (admin) | `?page=waqqit-settings` |
---
## 2. Full Screen → Implementation Mapping
### 2.1 Marketing Pages (Content / Hybrid)
| Screen | Path | Page Type | Bricks Template | Shortcodes Used | Notes |
|--------|------|-----------|-----------------|-----------------|-------|
| Landing | `/` | Content | `tpl-landing` | None | Pure Bricks: hero, features, trust bar, CTA sections |
| Templates Library | `/templates/` | Hybrid | `tpl-templates-library` | `[waqqit_templates_grid]` | Bricks handles header/footer; shortcode renders filterable template cards |
| Template Detail | `/templates/{slug}/` | Hybrid | `tpl-template-detail` | `[waqqit_template_preview]` | Bricks layout; shortcode renders schedule preview + CTA |
| Pricing | `/pricing/` | Content | `tpl-pricing` | None | Pure Bricks: tier cards, comparison table, FAQ |
| FAQ | `/faq/` | Content | `tpl-faq` | None | Bricks accordion elements; JSON-LD via plugin filter |
| About | `/about/` | Content | `tpl-about` | None | Pure Bricks: mission, team, story sections |
| Privacy Policy | `/privacy/` | Content | `tpl-legal` | None | Bricks text block, shared legal template |
| Terms of Service | `/terms/` | Content | `tpl-legal` | None | Same `tpl-legal` template, different content |
### 2.2 Authentication Pages (Hybrid)
| Screen | Path | Page Type | Bricks Template | Shortcodes Used | Notes |
|--------|------|-----------|-----------------|-----------------|-------|
| Login | `/login/` | Hybrid | `tpl-auth` | `[waqqit_login_form]` | Bricks handles branding/layout; shortcode renders form |
| Signup | `/signup/` | Hybrid | `tpl-auth` | `[waqqit_signup_form]` | Same `tpl-auth` template; shortcode renders form + onboarding trigger |
| Password Reset | `/reset-password/` | Hybrid | `tpl-auth` | `[waqqit_reset_form]` | Same template; shortcode renders email input + confirmation |
| Onboarding Wizard | `/signup/` (post-submit) | Hybrid | `tpl-auth` | `[waqqit_onboarding]` | Multi-step wizard rendered by shortcode after signup completes |
### 2.3 App Pages (App — Authenticated)
| Screen | Path | Page Type | Bricks Template | Shortcodes Used | Notes |
|--------|------|-----------|-----------------|-----------------|-------|
| App Shell | `/app/*` | App | `tpl-app-shell` | `[waqqit_app]` | Single Bricks template; shortcode handles all routing internally |
| My Day | `/app/today/` | App | (shell) | `[waqqit_app view="today"]` | Timeline, prayer anchors, task blocks, adaptability bar |
| Tasks | `/app/tasks/` | App | (shell) | `[waqqit_app view="tasks"]` | Task list, filters, CRUD, drag-reorder |
| My Templates | `/app/templates/` | App | (shell) | `[waqqit_app view="templates"]` | User's saved templates, apply/edit |
| Trackers | `/app/trackers/` | App | (shell) | `[waqqit_app view="trackers"]` | Weekly habit grid (post-MVP) |
| Goals | `/app/goals/` | App | (shell) | `[waqqit_app view="goals"]` | Goal list + progress (post-MVP) |
| Insights | `/app/insights/` | App | (shell) | `[waqqit_app view="insights"]` | Charts + summaries (post-MVP) |
| Settings | `/app/settings/` | App | (shell) | `[waqqit_app view="settings"]` | User preferences, location, calc method |
### 2.4 Admin Pages (wp-admin)
| Screen | Menu Slug | Page Type | Render Method | Notes |
|--------|-----------|-----------|---------------|-------|
| Dashboard | `waqqit` | Admin | `Waqqit_Admin::render_dashboard()` | Plugin status, API health, user count |
| Global Settings | `waqqit-settings` | Admin | `Waqqit_Admin::render_settings()` | Prayer calc method, API config, cache TTL |
| Task Management | `waqqit-tasks` | Admin | `Waqqit_Admin::render_tasks()` | Default task library CRUD, tags, categories |
| Templates Management | `waqqit-templates` | Admin | `Waqqit_Admin::render_templates()` | System template CRUD |
---
## 3. Shortcode Specifications
### 3.1 Marketing Shortcodes
#### `[waqqit_templates_grid]`
| Property | Value |
|----------|-------|
| **Purpose** | Render filterable grid of public day templates |
| **Inputs (attributes)** | `category` (optional filter), `columns` (default: 3), `limit` (default: 12) |
| **Data source** | `wp_query` on `waqqit_template` CPT |
| **Output HTML** | `<div class="waqqit-templates-grid">` → template cards with title, category badge, prayer count, task count, CTA link |
| **Interactions** | Category filter buttons (JS-free: query param reload; JS-enhanced: AJAX filter) |
| **Cache** | Object cache, 1 hour TTL |
#### `[waqqit_template_preview]`
| Property | Value |
|----------|-------|
| **Purpose** | Render a single template's schedule structure and details |
| **Inputs (attributes)** | `id` (template post ID; auto-detected from current post if on CPT single) |
| **Data source** | `waqqit_template` CPT post meta |
| **Output HTML** | `<div class="waqqit-template-preview">` → schedule timeline mockup, task list, prayer anchors, "Use this template" CTA |
| **Interactions** | CTA button → redirects to `/signup/?template={slug}` or `/app/templates/?apply={slug}` if logged in |
| **Cache** | Object cache, 1 hour TTL |
### 3.2 Authentication Shortcodes
#### `[waqqit_login_form]`
| Property | Value |
|----------|-------|
| **Purpose** | Render email + password login form |
| **Inputs (attributes)** | `redirect` (default: `/app/today/`) |
| **Data source** | None (form submission) |
| **Output HTML** | `<form class="waqqit-auth-form waqqit-login">` → email input, password input, submit button, "Forgot password?" link, "Create account" link |
| **Processing** | `wp_signon()` on POST; set auth cookies; redirect |
| **Validation** | Server-side: empty fields, invalid credentials. Client-side: required attribute + inline error spans |
| **Error output** | `<div class="waqqit-auth-error" role="alert">` above form |
#### `[waqqit_signup_form]`
| Property | Value |
|----------|-------|
| **Purpose** | Render account creation form |
| **Inputs (attributes)** | `template` (optional: pre-selected template slug from CTA) |
| **Data source** | None (form submission) |
| **Output HTML** | `<form class="waqqit-auth-form waqqit-signup">` → name, email, password, confirm password, submit, "Already have an account?" link |
| **Processing** | `wp_create_user()` on POST; auto-login; trigger `[waqqit_onboarding]` |
| **Validation** | Email format, password strength (8+ chars), password match |
| **Error output** | Same pattern as login |
#### `[waqqit_reset_form]`
| Property | Value |
|----------|-------|
| **Purpose** | Render password reset request form |
| **Inputs (attributes)** | None |
| **Output HTML** | `<form class="waqqit-auth-form waqqit-reset">` → email input, submit button |
| **Processing** | `retrieve_password()` on POST; sends WP password reset email |
| **States** | Default form → success confirmation message |
#### `[waqqit_onboarding]`
| Property | Value |
|----------|-------|
| **Purpose** | Render 4-step onboarding wizard after signup |
| **Inputs (attributes)** | `template` (optional: pre-apply a template) |
| **Data source** | User meta (saves preferences), Aladhan API (prayer times preview) |
| **Output HTML** | `<div class="waqqit-onboarding" role="region" aria-label="Setup wizard">` → step indicators, step content, nav buttons |
| **Steps** | 1) Location (browser geolocation or manual city) → 2) Prayer calc method (dropdown) → 3) Sleep window (time pickers) → 4) First template (select or skip) |
| **Processing** | Each step saves to `usermeta` via AJAX (`wp_ajax_waqqit_onboarding_step`); final step redirects to `/app/today/` |
| **Output (saved)** | `waqqit_location`, `waqqit_calc_method`, `waqqit_sleep_start`, `waqqit_sleep_end`, `waqqit_active_template` |
### 3.3 App Shortcode
#### `[waqqit_app]`
| Property | Value |
|----------|-------|
| **Purpose** | Render the full authenticated app experience |
| **Inputs (attributes)** | `view` (today / tasks / templates / trackers / goals / insights / settings) |
| **Auth guard** | If not logged in → redirect to `/login/?redirect={current_path}` |
| **Output HTML** | `<div id="waqqit-app" class="waqqit-app-shell" dir="auto">` → top bar + sidebar (desktop) / bottom nav (mobile) + main content area |
| **JS bundle** | Enqueues `waqqit-app.js` (vanilla JS or Alpine.js — no React/Next) + `waqqit-app.css` |
| **Data loading** | Initial data embedded as `<script>window.__WAQQIT__ = { user, prayerTimes, tasks, template }</script>` via `wp_localize_script()` |
| **AJAX endpoints** | All interactions via `wp_ajax_waqqit_*` handlers |
| **Offline** | Service Worker registered from shortcode; caches shell + last data snapshot |
---
## 4. App Shortcode — View Specifications
### 4.1 `view="today"` — My Day
| Component | Rendered By | Data In | Data Out | AJAX Action |
|-----------|-------------|---------|----------|-------------|
| Prayer countdown bar | PHP + JS timer | `prayerTimes` (today) | — | — |
| Adaptability bar | PHP + JS | — | Mode selection | `waqqit_adapt_schedule` |
| Fajr anchor block | PHP template | `prayerTimes.fajr` | Prayer status | `waqqit_mark_prayer` |
| Task block (per period) | PHP loop + JS | `tasks` filtered by period | Task completion | `waqqit_toggle_task` |
| Dhuhr–Isha anchors | Same as Fajr | Respective times | Same | Same |
| Sleep marker | PHP | `waqqit_sleep_end` | — | — |
### 4.2 `view="tasks"` — Task Management
| Component | Rendered By | Data In | Data Out | AJAX Action |
|-----------|-------------|---------|----------|-------------|
| Task list | PHP loop | All user tasks | — | — |
| Add task form | PHP form + JS | — | New task | `waqqit_create_task` |
| Edit task (inline) | JS overlay | Task data | Updated task | `waqqit_update_task` |
| Delete task | JS confirm | Task ID | — | `waqqit_delete_task` |
| Reorder (drag) | JS (Sortable.js) | Task order | New order | `waqqit_reorder_tasks` |
| Filter/search | JS | Filter params | — | Client-side filter |
### 4.3 `view="templates"` — User Templates
| Component | Rendered By | Data In | Data Out | AJAX Action |
|-----------|-------------|---------|----------|-------------|
| Template list | PHP loop | User's templates | — | — |
| Apply template | JS confirm | Template ID | Applied template | `waqqit_apply_template` |
| Preview template | JS modal | Template data | — | — |
| Remove template | JS confirm | Template ID | — | `waqqit_remove_user_template` |
### 4.4 `view="settings"` — User Preferences
| Component | Rendered By | Data In | Data Out | AJAX Action |
|-----------|-------------|---------|----------|-------------|
| Location setting | PHP form + JS | Current location | Updated location | `waqqit_update_setting` |
| Calc method dropdown | PHP select | Current method | Updated method | `waqqit_update_setting` |
| Sleep window pickers | PHP time inputs | Current window | Updated window | `waqqit_update_setting` |
| Language / direction | PHP select | Current lang | Updated lang | `waqqit_update_setting` |
| Privacy mode toggle | PHP checkbox + JS | Current state | Updated state | `waqqit_update_setting` |
| Export data | PHP button + JS | — | JSON download | `waqqit_export_data` |
| Delete account | PHP button + JS confirm | — | Account deletion | `waqqit_delete_account` |
---
## 5. Content vs App Page Summary
| Category | Pages | Bricks Dependency | JS Dependency | Auth | Data Source |
|----------|-------|-------------------|---------------|------|-------------|
| **Content** | Landing, Pricing, FAQ, About, Privacy, Terms | Full (layout + content) | None / minimal | No | Static Bricks content |
| **Hybrid** | Templates Library, Template Detail, Login, Signup, Reset, Onboarding | Layout only (header/footer/wrapper) | Minimal (form validation, filters) | Optional | CPT queries, form POST |
| **App** | Today, Tasks, Templates, Trackers, Goals, Insights, Settings | Shell only (`tpl-app-shell`) | Heavy (`waqqit-app.js`) | Yes | AJAX + `wp_localize_script` |
| **Admin** | Dashboard, Settings, Tasks, Templates | None (wp-admin) | WP admin JS + custom | Yes (admin) | Options API, CPT queries |
---
## 6. Custom Post Types & Taxonomies
| CPT / Taxonomy | Slug | Purpose | Public | Has Archive |
|----------------|------|---------|--------|-------------|
| `waqqit_template` | `waqqit-template` | Day templates (system + user) | Yes (marketing) | Yes (`/templates/`) |
| `waqqit_task` | `waqqit-task` | Default task library items | No | No |
| `waqqit_template_cat` (taxonomy) | `template-category` | Template categories (Ramadan, Work, etc.) | Yes | No |
| `waqqit_task_tag` (taxonomy) | `task-tag` | Task tags (worship, health, etc.) | No | No |
---
## 7. User Data Storage
| Data | Storage Method | Key / Table | Scope |
|------|---------------|-------------|-------|
| Location (lat/lng/city) | `usermeta` | `waqqit_location` | Per user |
| Prayer calc method | `usermeta` | `waqqit_calc_method` | Per user |
| Sleep window | `usermeta` | `waqqit_sleep_start`, `waqqit_sleep_end` | Per user |
| Active template | `usermeta` | `waqqit_active_template` | Per user |
| User tasks | Custom table | `wp_waqqit_user_tasks` | Per user |
| Task completions | Custom table | `wp_waqqit_completions` | Per user per day |
| Prayer log | Custom table | `wp_waqqit_prayer_log` | Per user per day |
| Habit check-ins | Custom table | `wp_waqqit_habit_checkins` | Per user per day |
| User preferences | `usermeta` | `waqqit_preferences` (serialized) | Per user |
---
## 8. AJAX Endpoint Registry
| Action | Method | Auth | Input | Output | Nonce Group |
|--------|--------|------|-------|--------|-------------|
| `waqqit_toggle_task` | POST | Yes | `task_id`, `completed` (bool) | `{ success, task }` | `waqqit_app` |
| `waqqit_create_task` | POST | Yes | `title`, `period`, `priority`, `tags[]` | `{ success, task }` | `waqqit_app` |
| `waqqit_update_task` | POST | Yes | `task_id`, `fields{}` | `{ success, task }` | `waqqit_app` |
| `waqqit_delete_task` | POST | Yes | `task_id` | `{ success }` | `waqqit_app` |
| `waqqit_reorder_tasks` | POST | Yes | `order[]` (task IDs) | `{ success }` | `waqqit_app` |
| `waqqit_mark_prayer` | POST | Yes | `prayer` (fajr–isha), `status` | `{ success }` | `waqqit_app` |
| `waqqit_adapt_schedule` | POST | Yes | `mode` (late/emergency/low-energy) | `{ success, schedule }` | `waqqit_app` |
| `waqqit_apply_template` | POST | Yes | `template_id` | `{ success, tasks[] }` | `waqqit_app` |
| `waqqit_remove_user_template` | POST | Yes | `template_id` | `{ success }` | `waqqit_app` |
| `waqqit_update_setting` | POST | Yes | `key`, `value` | `{ success }` | `waqqit_settings` |
| `waqqit_export_data` | GET | Yes | — | JSON file download | `waqqit_settings` |
| `waqqit_delete_account` | POST | Yes | `confirm` (string) | `{ success }` → logout | `waqqit_settings` |
| `waqqit_onboarding_step` | POST | Yes | `step` (1–4), `data{}` | `{ success, next_step }` | `waqqit_onboarding` |
---
## 9. Bricks Template Registry
| Template ID | Used By | Contains Shortcodes | Shared Elements |
|-------------|---------|---------------------|-----------------|
| `tpl-landing` | `/` | No | Header, Footer |
| `tpl-templates-library` | `/templates/` | `[waqqit_templates_grid]` | Header, Footer |
| `tpl-template-detail` | `/templates/{slug}/` | `[waqqit_template_preview]` | Header, Footer |
| `tpl-pricing` | `/pricing/` | No | Header, Footer |
| `tpl-faq` | `/faq/` | No | Header, Footer |
| `tpl-about` | `/about/` | No | Header, Footer |
| `tpl-legal` | `/privacy/`, `/terms/` | No | Header, Footer |
| `tpl-auth` | `/login/`, `/signup/`, `/reset-password/` | `[waqqit_login_form]`, `[waqqit_signup_form]`, `[waqqit_reset_form]`, `[waqqit_onboarding]` | Minimal header (logo only) |
| `tpl-app-shell` | `/app/*` | `[waqqit_app]` | None (self-contained) |
---
## 10. Enqueued Assets per Page Type
| Page Type | CSS | JS | Localized Data |
|-----------|-----|-----|----------------|
| Content | `waqqit-marketing.css` (via Bricks) | None | None |
| Hybrid (templates) | `waqqit-marketing.css` + `waqqit-templates.css` | `waqqit-templates.js` (filter UI) | `waqqitTemplates: { categories, ajaxUrl, nonce }` |
| Hybrid (auth) | `waqqit-auth.css` | `waqqit-auth.js` (validation, onboarding steps) | `waqqitAuth: { ajaxUrl, nonce, redirectUrl }` |
| App | `waqqit-app.css` | `waqqit-app.js` + `waqqit-sw.js` (service worker) | `__WAQQIT__: { user, prayerTimes, tasks, template, settings, ajaxUrl, nonce }` |
| Admin | `waqqit-admin.css` | `waqqit-admin.js` | `waqqitAdmin: { ajaxUrl, nonce }` |
---
*End of Waqqit WordPress + Bricks Builder Implementation Mapping*
