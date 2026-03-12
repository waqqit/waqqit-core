# Waqqit — wp-admin Panel Design Specifications
**Version:** 1.0  
**Date:** 2026-03-09  
**Runtime:** WordPress 6.x Admin UI (native styles + custom panels)
---
## 1. Admin Menu Structure
```
Waqqit (dashicons-clock)
├── Dashboard        ← waqqit
├── Settings         ← waqqit-settings
├── Tasks            ← waqqit-tasks
└── Templates        ← waqqit-templates
```
**Capability gate:** All pages require `manage_options`. Each form action verifies `wp_nonce_field()` / `check_admin_referer()`.
---
## 2. Dashboard Page (`?page=waqqit`)
### 2.1 Layout
| Section | Content | Width |
|---------|---------|-------|
| **Status cards row** | 3 cards: Active Users (count), API Health (green/red dot + latency), Cache Status (hit rate %) | 33% each |
| **Quick links** | Buttons: "Manage Tasks", "Manage Templates", "Plugin Settings" | Full width |
| **Recent activity** | Table: last 10 user signups (date, email, location) | Full width |
### 2.2 Security Notes
- User emails in activity table are partially masked: `u***@domain.com`
- API health check uses `wp_remote_get()` with 5s timeout; no raw API keys displayed
- Nonce: not required (read-only page)
---
## 3. Settings Page (`?page=waqqit-settings`)
### 3.1 Page Layout
Uses WordPress native `settings_fields()` + `do_settings_sections()` pattern with tabbed navigation.
```
┌─────────────────────────────────────────────────────┐
│ Waqqit Settings                                     │
├──────────┬───────────┬──────────┬───────────────────┤
│ Prayer   │ Location  │ Privacy  │ Defaults          │  ← tabs
├──────────┴───────────┴──────────┴───────────────────┤
│                                                     │
│  [Tab content area]                                 │
│                                                     │
│  ┌─────────────────────────────────────────────┐    │
│  │ [Save Changes]                              │    │
│  └─────────────────────────────────────────────┘    │
└─────────────────────────────────────────────────────┘
```
### 3.2 Tab: Prayer Settings
| Field | Type | Default | Validation | Help Text |
|-------|------|---------|------------|-----------|
| **Calculation method** | `<select>` | `ISNA` | Required; must be one of allowed enum values | "Method used to calculate prayer times for new users. Users can override in their settings." |
| **Juristic school (Asr)** | `<select>` (Shafi / Hanafi) | `Shafi` | Required; `shafi` or `hanafi` | "Determines Asr prayer time calculation. Hanafi uses a later Asr time." |
| **High latitude rule** | `<select>` (None / NightMiddle / OneSeventh / AngleBased) | `NightMiddle` | Required; allowed enum | "How to calculate Fajr/Isha in extreme latitudes (above 48.5°). Affects northern Europe, Canada, etc." |
| **Prayer time adjustments** | 6 × `<input type="number">` (Fajr–Isha) | `0` each | Integer, range: `-30` to `+30` | "Manual offset in minutes. Positive = later, negative = earlier." |
| **Time format** | `<select>` (12h / 24h) | `12h` | Required | "Default display format for new users." |
| **API provider** | `<select>` (Aladhan / Custom) | `Aladhan` | Required | "Prayer time data source." |
| **Custom API endpoint** | `<input type="url">` | — | Valid URL if API provider is "Custom"; max 500 chars | "Only required if using a custom provider. Must return Aladhan-compatible JSON." |
| **API cache TTL** | `<input type="number">` | `3600` | Integer, range: `300`–`86400` | "How long to cache API responses (seconds). Lower = more API calls." |
#### Validation Messages (Prayer Tab)
| Condition | Message | Style |
|-----------|---------|-------|
| Invalid calc method value | "Invalid calculation method selected." | `notice-error` |
| Adjustment out of range | "Prayer adjustment must be between -30 and +30 minutes." | `notice-error` inline |
| Custom API URL missing | "Custom API endpoint is required when using a custom provider." | `notice-error` inline |
| Custom API URL invalid format | "Please enter a valid URL starting with https://." | `notice-error` inline |
| Save success | "Prayer settings saved." | `notice-success` |
### 3.3 Tab: Location Settings
| Field | Type | Default | Validation | Help Text |
|-------|------|---------|------------|-----------|
| **Fallback city** | `<input type="text">` | `Makkah` | Required; max 100 chars; letters, spaces, hyphens only | "City used when a user hasn't set their location yet." |
| **Fallback latitude** | `<input type="number" step="0.0001">` | `21.4225` | Required; range: `-90` to `90` | "Decimal degrees. Positive = North." |
| **Fallback longitude** | `<input type="number" step="0.0001">` | `39.8262` | Required; range: `-180` to `180` | "Decimal degrees. Positive = East." |
| **Fallback timezone** | `<select>` (WP timezone list) | `Asia/Riyadh` | Required; valid PHP timezone | "Timezone for the fallback location." |
| **Geocoding provider** | `<select>` (Nominatim / Google / None) | `Nominatim` | Required | "Service used to convert user-entered city names to coordinates." |
| **Google Maps API key** | `<input type="password">` | — | Required if provider is Google; max 100 chars | "Only needed for Google geocoding. Stored encrypted." |
#### Validation Messages (Location Tab)
| Condition | Message | Style |
|-----------|---------|-------|
| Latitude out of range | "Latitude must be between -90 and 90." | `notice-error` inline |
| Longitude out of range | "Longitude must be between -180 and 180." | `notice-error` inline |
| Google key missing | "Google Maps API key is required when using Google geocoding." | `notice-error` inline |
| City name invalid chars | "City name can only contain letters, spaces, and hyphens." | `notice-error` inline |
| Save success | "Location settings saved." | `notice-success` |
### 3.4 Tab: Privacy Settings
| Field | Type | Default | Validation | Help Text |
|-------|------|---------|------------|-----------|
| **Data retention period** | `<select>` (30 / 90 / 180 / 365 days / Forever) | `365` | Required; allowed values | "How long to keep user activity data (task completions, prayer logs). Does not affect account data." |
| **Allow analytics** | `<input type="checkbox">` | Unchecked | Boolean | "Enable anonymous usage analytics. No personal data is collected." |
| **Export format** | `<select>` (JSON / CSV) | `JSON` | Required | "Default format when users export their data from Settings." |
| **Show privacy summary** | `<input type="checkbox">` | Checked | Boolean | "Display a plain-language privacy summary above the legal text on /privacy/." |
| **Cookie consent banner** | `<input type="checkbox">` | Checked | Boolean | "Show a GDPR-style cookie consent banner to new visitors." |
| **Auto-delete on account removal** | `<input type="checkbox">` | Checked | Boolean | "When a user deletes their account, immediately remove all associated data." |
#### Validation Messages (Privacy Tab)
| Condition | Message | Style |
|-----------|---------|-------|
| Save success | "Privacy settings saved." | `notice-success` |
### 3.5 Tab: Defaults
| Field | Type | Default | Validation | Help Text |
|-------|------|---------|------------|-----------|
| **Default template** | `<select>` (from templates) | None | Optional; must be valid template ID if set | "Template automatically applied to new users. Leave blank for none." |
| **Onboarding enabled** | `<input type="checkbox">` | Checked | Boolean | "Show the 4-step setup wizard after signup." |
| **Progressive disclosure** | `<input type="checkbox">` | Checked | Boolean | "Gradually reveal advanced features (Templates, Trackers, Goals) over time." |
| **Days to unlock L1** | `<input type="number">` | `3` | Integer, range: `1`–`30` | "Days of activity before showing the Tasks page." |
| **Days to unlock L2** | `<input type="number">` | `7` | Integer, range: `1`–`90` | "Days before showing Templates, Trackers, Goals." |
| **Max tasks per user** | `<input type="number">` | `200` | Integer, range: `10`–`1000` | "Maximum tasks a single user can create." |
| **Max templates per user** | `<input type="number">` | `20` | Integer, range: `1`–`100` | "Maximum saved templates per user." |
#### Validation Messages (Defaults Tab)
| Condition | Message | Style |
|-----------|---------|-------|
| Unlock days out of range | "Must be between {min} and {max} days." | `notice-error` inline |
| Max tasks out of range | "Must be between 10 and 1000." | `notice-error` inline |
| Invalid template ID | "Selected template no longer exists." | `notice-warning` |
| Save success | "Default settings saved." | `notice-success` |
### 3.6 Security — Settings Page
| Measure | Implementation |
|---------|---------------|
| **Capability** | `manage_options` checked via `current_user_can()` in page callback |
| **Nonce** | `wp_nonce_field('waqqit_settings_save', 'waqqit_settings_nonce')` on form |
| **Verification** | `check_admin_referer('waqqit_settings_save', 'waqqit_settings_nonce')` on POST |
| **Sanitization** | `sanitize_text_field()` for strings, `absint()` for integers, `esc_url_raw()` for URLs |
| **API key storage** | Google Maps key encrypted via `wp_hash()` before `update_option()`; never displayed in full after save |
| **Audit** | Settings changes logged to `wp_waqqit_admin_log` with user ID, timestamp, and changed field |
---
## 4. Tasks Admin Page (`?page=waqqit-tasks`)
### 4.1 Page Layout — List View (Default)
```
┌─────────────────────────────────────────────────────┐
│ Tasks — Default Task Library              [Add New] │
├─────────────────────────────────────────────────────┤
│ Filter: [All Categories ▼] [All Tags ▼] [Search…]  │
├────┬──────────────────┬──────────┬────────┬─────────┤
│ ☐  │ Title            │ Category │ Tags   │ Actions │
├────┼──────────────────┼──────────┼────────┼─────────┤
│ ☐  │ Morning adhkar   │ Worship  │ daily  │ Edit|Del│
│ ☐  │ Read 10 pages    │ Learning │ quran  │ Edit|Del│
│ ☐  │ 30 min walk      │ Health   │ fitness│ Edit|Del│
│ …  │                  │          │        │         │
├────┴──────────────────┴──────────┴────────┴─────────┤
│ Bulk Actions: [Delete Selected]                     │
│ Showing 1–20 of 45  [← 1 2 3 →]                    │
└─────────────────────────────────────────────────────┘
```
### 4.2 List View Columns
| Column | Width | Content | Sortable |
|--------|-------|---------|----------|
| **Checkbox** | 40px | Bulk select | No |
| **Title** | 40% | Task title (link to edit) | Yes |
| **Category** | 15% | `waqqit_task_tag` taxonomy term (primary) | Yes |
| **Tags** | 20% | Additional tags as badges | No |
| **Period** | 10% | Default time period (Fajr–Dhuhr, etc.) | Yes |
| **Actions** | 15% | Edit · Delete (links) | No |
### 4.3 Page Layout — Create / Edit Form
```
┌─────────────────────────────────────────────────────┐
│ Add New Task  /  Edit Task: "Morning adhkar"        │
├─────────────────────────────────────────────────────┤
│                                                     │
│  Title *                                            │
│  ┌─────────────────────────────────────────────┐    │
│  │ Morning adhkar                              │    │
│  └─────────────────────────────────────────────┘    │
│  ⓘ Display title shown to users.                    │
│                                                     │
│  Arabic Title                                       │
│  ┌─────────────────────────────────────────────┐    │
│  │ أذكار الصباح                                │    │
│  └─────────────────────────────────────────────┘    │
│  ⓘ Arabic version displayed in RTL mode.            │
│                                                     │
│  Description                                        │
│  ┌─────────────────────────────────────────────┐    │
│  │                                             │    │
│  │ (textarea, 3 rows)                          │    │
│  └─────────────────────────────────────────────┘    │
│  ⓘ Optional guidance shown when user taps task.     │
│                                                     │
│  ┌─────────────────────┐  ┌────────────────────┐    │
│  │ Default Period *    │  │ Priority *         │    │
│  │ [Fajr – Dhuhr   ▼] │  │ [Normal        ▼] │    │
│  └─────────────────────┘  └────────────────────┘    │
│  ⓘ Time slot where this     ⓘ Affects sort order    │
│    task appears by default.    within a period.      │
│                                                     │
│  Duration (minutes)                                 │
│  ┌───────────┐                                      │
│  │ 15        │                                      │
│  └───────────┘                                      │
│  ⓘ Estimated time. Used for schedule fitting.       │
│                                                     │
│  Category                                           │
│  ┌─────────────────────────────────────────────┐    │
│  │ [Worship ▼]                                 │    │
│  └─────────────────────────────────────────────┘    │
│                                                     │
│  Tags                                               │
│  ┌─────────────────────────────────────────────┐    │
│  │ [daily] [adhkar] [+ Add tag]                │    │
│  └─────────────────────────────────────────────┘    │
│  ⓘ Comma-separated or click to add.                │
│                                                     │
│  ☐ Available in templates                           │
│  ⓘ Allow this task to appear in template builder.   │
│                                                     │
│  ☐ Repeatable (can be added multiple times/day)     │
│                                                     │
│  ┌──────────────┐  ┌──────────────┐                 │
│  │ Save Task    │  │ Cancel       │                 │
│  └──────────────┘  └──────────────┘                 │
│                                                     │
└─────────────────────────────────────────────────────┘
```
### 4.4 Task Form — Field Specifications
| Field | Required | Type | Validation Rules | Max Length |
|-------|----------|------|------------------|-----------|
| **Title** | Yes | `text` | Non-empty after trim; no HTML | 150 chars |
| **Arabic Title** | No | `text` | No HTML; must be valid Arabic/Unicode if provided | 200 chars |
| **Description** | No | `textarea` | No HTML (stripped on save) | 500 chars |
| **Default Period** | Yes | `select` | Must be one of: `fajr-dhuhr`, `dhuhr-asr`, `asr-maghrib`, `maghrib-isha`, `isha-sleep`, `anytime` | — |
| **Priority** | Yes | `select` | Must be one of: `high`, `normal`, `low` | — |
| **Duration** | No | `number` | Integer, range: `1`–`240` | — |
| **Category** | No | `select` | Must be valid `waqqit_task_tag` term ID or empty | — |
| **Tags** | No | `text` (comma-sep) | Each tag: max 30 chars, alphanumeric + hyphens only; max 10 tags | — |
| **Available in templates** | No | `checkbox` | Boolean | — |
| **Repeatable** | No | `checkbox` | Boolean | — |
### 4.5 Task Form — Validation Messages
| Condition | Message | Location |
|-----------|---------|----------|
| Title empty | "Task title is required." | Below title field |
| Title too long | "Title must be 150 characters or fewer." | Below title field |
| Description too long | "Description must be 500 characters or fewer." | Below description field |
| Duration out of range | "Duration must be between 1 and 240 minutes." | Below duration field |
| Invalid tag format | "Tags can only contain letters, numbers, and hyphens." | Below tags field |
| Too many tags | "Maximum 10 tags per task." | Below tags field |
| Duplicate title | "A task with this title already exists." | Below title field, `notice-warning` |
| Save success | "Task saved successfully." | Top of page, `notice-success` |
| Delete success | "Task deleted." | Top of page, `notice-success` |
| Bulk delete success | "{n} tasks deleted." | Top of page, `notice-success` |
### 4.6 Security — Tasks Admin
| Measure | Implementation |
|---------|---------------|
| **Capability** | `manage_options` on page load; `edit_posts` minimum for future role delegation |
| **Nonce (form)** | `wp_nonce_field('waqqit_task_save', 'waqqit_task_nonce')` |
| **Nonce (delete)** | `wp_create_nonce('waqqit_task_delete_' . $task_id)` per row |
| **Nonce (bulk)** | `wp_nonce_field('waqqit_task_bulk', 'waqqit_task_bulk_nonce')` |
| **Sanitization** | `sanitize_text_field()` for title/tags; `wp_kses_post()` stripped to plain text for description; `absint()` for duration/IDs |
| **SQL** | All queries via `$wpdb->prepare()` — never raw interpolation |
| **CSRF on delete** | Delete links include nonce: `&_wpnonce={nonce}` verified before processing |
---
## 5. Templates Admin Page (`?page=waqqit-templates`)
### 5.1 Page Layout — List View
```
┌─────────────────────────────────────────────────────────┐
│ Templates — Day Template Library              [Add New] │
├─────────────────────────────────────────────────────────┤
│ Filter: [All Categories ▼] [Search…]                    │
├────┬────────────────┬──────────┬───────┬───────┬────────┤
│ ☐  │ Name           │ Category │ Tasks │ Users │Actions │
├────┼────────────────┼──────────┼───────┼───────┼────────┤
│ ☐  │ Balanced Day   │ General  │ 12    │ 340   │Edit|Del│
│ ☐  │ Ramadan Focus  │ Ramadan  │ 18    │ 1.2k  │Edit|Del│
│ ☐  │ Work Day       │ Work     │ 10    │ 890   │Edit|Del│
│ …  │                │          │       │       │        │
├────┴────────────────┴──────────┴───────┴───────┴────────┤
│ Bulk Actions: [Delete Selected]                         │
│ Showing 1–20 of 32  [← 1 2 →]                          │
└─────────────────────────────────────────────────────────┘
```
### 5.2 List View Columns
| Column | Width | Content | Sortable |
|--------|-------|---------|----------|
| **Checkbox** | 40px | Bulk select | No |
| **Name** | 30% | Template name (link to edit) | Yes |
| **Category** | 15% | `waqqit_template_cat` taxonomy | Yes |
| **Tasks** | 10% | Count of tasks in template | Yes |
| **Active Users** | 10% | Count of users currently using | Yes |
| **Status** | 10% | Published / Draft badge | Yes |
| **Actions** | 15% | Edit · Duplicate · Delete | No |
### 5.3 Page Layout — Create / Edit Form
```
┌─────────────────────────────────────────────────────────┐
│ Add New Template  /  Edit: "Ramadan Focus"              │
├───────────────────────────────┬─────────────────────────┤
│ TEMPLATE DETAILS              │ PUBLISH                 │
│                               │ Status: [Published ▼]   │
│ Name *                        │ Visibility: Public      │
│ ┌───────────────────────┐     │                         │
│ │ Ramadan Focus         │     │ [Save] [Preview]        │
│ └───────────────────────┘     ├─────────────────────────┤
│ ⓘ Public display name.        │ CATEGORY                │
│                               │ ◉ General               │
│ Arabic Name                   │ ○ Ramadan               │
│ ┌───────────────────────┐     │ ○ Work                  │
│ │ تركيز رمضان           │     │ ○ Student               │
│ └───────────────────────┘     │ ○ Weekend               │
│                               │ [+ Add Category]        │
│ Slug                          ├─────────────────────────┤
│ ┌───────────────────────┐     │ THUMBNAIL               │
│ │ ramadan-focus         │     │ ┌───────────────────┐   │
│ └───────────────────────┘     │ │                   │   │
│ ⓘ URL-friendly name.          │ │   (image preview)  │   │
│   Auto-generated from title.  │ │                   │   │
│                               │ └───────────────────┘   │
│ Description *                 │ [Upload] [Remove]       │
│ ┌───────────────────────┐     │                         │
│ │ A focused schedule    │     │                         │
│ │ for Ramadan with      │     │                         │
│ │ extra worship blocks. │     │                         │
│ └───────────────────────┘     │                         │
│                               │                         │
├───────────────────────────────┴─────────────────────────┤
│ SCHEDULE BUILDER                                        │
│                                                         │
│ ┌─ Fajr – Dhuhr ─────────────────────────────────────┐  │
│ │ ⊕ Morning adhkar         [15 min] [high]    [✕]    │  │
│ │ ⊕ Read Quran             [30 min] [normal]  [✕]    │  │
│ │ [+ Add task to this period]                        │  │
│ └────────────────────────────────────────────────────┘  │
│                                                         │
│ ┌─ Dhuhr – Asr ──────────────────────────────────────┐  │
│ │ ⊕ Lunch break            [45 min] [normal]  [✕]    │  │
│ │ ⊕ Deep work              [60 min] [high]    [✕]    │  │
│ │ [+ Add task to this period]                        │  │
│ └────────────────────────────────────────────────────┘  │
│                                                         │
│ ┌─ Asr – Maghrib ────────────────────────────────────┐  │
│ │ ⊕ Evening adhkar         [10 min] [normal]  [✕]    │  │
│ │ [+ Add task to this period]                        │  │
│ └────────────────────────────────────────────────────┘  │
│                                                         │
│ ┌─ Maghrib – Isha ───────────────────────────────────┐  │
│ │ ⊕ Family time            [60 min] [normal]  [✕]    │  │
│ │ ⊕ Taraweeh prep          [15 min] [high]    [✕]    │  │
│ │ [+ Add task to this period]                        │  │
│ └────────────────────────────────────────────────────┘  │
│                                                         │
│ ┌─ Isha – Sleep ─────────────────────────────────────┐  │
│ │ ⊕ Night adhkar           [10 min] [normal]  [✕]    │  │
│ │ ⊕ Journal                [15 min] [low]     [✕]    │  │
│ │ [+ Add task to this period]                        │  │
│ └────────────────────────────────────────────────────┘  │
│                                                         │
│ Total tasks: 9 · Estimated day: 4h 20m                  │
└─────────────────────────────────────────────────────────┘
```
### 5.4 Template Form — Field Specifications
| Field | Required | Type | Validation Rules | Max Length |
|-------|----------|------|------------------|-----------|
| **Name** | Yes | `text` | Non-empty after trim; no HTML | 100 chars |
| **Arabic Name** | No | `text` | Valid Unicode if provided | 150 chars |
| **Slug** | Auto | `text` | Auto-generated; `sanitize_title()`; unique | 100 chars |
| **Description** | Yes | `textarea` | Non-empty; no HTML | 300 chars |
| **Category** | No | `radio` | Must be valid `waqqit_template_cat` term ID | — |
| **Status** | Yes | `select` | `publish` or `draft` | — |
| **Thumbnail** | No | `media` | Valid attachment ID; image mime types only | — |
| **Schedule tasks** | Yes (≥1) | Repeater | At least 1 task in at least 1 period | Max 30 tasks total |
#### Schedule Task (within repeater)
| Sub-field | Required | Type | Validation | Max |
|-----------|----------|------|------------|-----|
| **Task** | Yes | `select` (from task library) | Must be valid `waqqit_task` post ID | — |
| **Period** | Yes | `select` | Inherited from period group | — |
| **Duration override** | No | `number` | `1`–`240` if set | — |
| **Priority override** | No | `select` | `high`, `normal`, `low` if set | — |
| **Sort order** | Auto | `number` | Auto-incremented; adjustable via drag | — |
### 5.5 Template Form — Validation Messages
| Condition | Message | Location |
|-----------|---------|----------|
| Name empty | "Template name is required." | Below name field |
| Name too long | "Name must be 100 characters or fewer." | Below name field |
| Duplicate slug | "A template with this URL slug already exists. Slug has been auto-adjusted." | Below slug field, `notice-warning` |
| Description empty | "Please add a short description for this template." | Below description field |
| Description too long | "Description must be 300 characters or fewer." | Below description field |
| No tasks added | "A template must include at least one task." | Top of schedule builder, `notice-error` |
| Too many tasks | "Templates can include a maximum of 30 tasks." | Top of schedule builder, `notice-error` |
| Invalid task reference | "One or more selected tasks no longer exist. Please review the schedule." | Top of schedule builder, `notice-warning` |
| Thumbnail wrong type | "Please upload an image file (JPG, PNG, or WebP)." | Below thumbnail area |
| Save success | "Template saved successfully." | Top of page, `notice-success` |
| Delete confirm | "Delete "{name}"? {n} users currently use this template. They will keep their tasks but lose the template link." | JS `confirm()` dialog |
| Delete success | "Template deleted." | Top of page, `notice-success` |
| Duplicate success | "Template duplicated as "{name} (Copy)"." | Top of page, `notice-success` |
### 5.6 Security — Templates Admin
| Measure | Implementation |
|---------|---------------|
| **Capability** | `manage_options` on page load |
| **Nonce (form)** | `wp_nonce_field('waqqit_template_save', 'waqqit_template_nonce')` |
| **Nonce (delete)** | `wp_create_nonce('waqqit_template_delete_' . $template_id)` per row |
| **Nonce (duplicate)** | `wp_create_nonce('waqqit_template_duplicate_' . $template_id)` per row |
| **Nonce (bulk)** | `wp_nonce_field('waqqit_template_bulk', 'waqqit_template_bulk_nonce')` |
| **Sanitization** | `sanitize_text_field()` for name; `sanitize_title()` for slug; `wp_kses()` stripped for description; `absint()` for all IDs |
| **File upload** | Thumbnail via `wp_handle_upload()` with mime-type whitelist (`image/jpeg`, `image/png`, `image/webp`) |
| **Task references** | Verified against existing `waqqit_task` posts on save; orphaned references removed |
| **SQL** | All queries via `$wpdb->prepare()` |
---
## 6. Shared Admin UI Patterns
### 6.1 Notification Styles
| Type | WP Class | Usage |
|------|----------|-------|
| Success | `notice notice-success is-dismissible` | Save confirmations |
| Error | `notice notice-error` | Validation failures, permission errors |
| Warning | `notice notice-warning is-dismissible` | Non-blocking issues (duplicate slug, orphaned references) |
| Info | `notice notice-info is-dismissible` | Hints, feature announcements |
### 6.2 Inline Field Errors
```html
<tr class="waqqit-field waqqit-field--error">
  <th><label for="task_title">Title *</label></th>
  <td>
    <input type="text" id="task_title" name="task_title" class="regular-text" aria-describedby="task_title_error" aria-invalid="true" />
    <p id="task_title_error" class="waqqit-field-error" role="alert">Task title is required.</p>
    <p class="description">Display title shown to users.</p>
  </td>
</tr>
```
### 6.3 Help Text Pattern
All help text uses `<p class="description">` below the input (WordPress standard). For complex explanations, a `dashicons-editor-help` icon links to a contextual help tab via `get_current_screen()->add_help_tab()`.
### 6.4 Confirmation Dialogs
Destructive actions (Delete, Bulk Delete) use a two-step pattern:
1. Click action link → JavaScript `confirm()` with specific consequence message
2. On confirm → server request with nonce verification
For high-impact deletions (templates with active users), an additional inline warning is shown before the confirm dialog.
### 6.5 Admin CSS Classes (Namespaced)
| Class | Purpose |
|-------|---------|
| `.waqqit-admin-wrap` | Page wrapper |
| `.waqqit-admin-tabs` | Tab navigation |
| `.waqqit-field` | Form field row |
| `.waqqit-field--error` | Field with validation error |
| `.waqqit-field-error` | Error message text |
| `.waqqit-schedule-builder` | Template schedule repeater |
| `.waqqit-period-group` | Period section in schedule |
| `.waqqit-task-row` | Draggable task within period |
| `.waqqit-badge` | Status/category badge |
---
*End of Waqqit wp-admin Panel Design Specifications*
