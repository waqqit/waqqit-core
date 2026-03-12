# Waqqit UI Component Inventory
**Version:** 1.0  
**Date:** 2026-03-08  
**Scope:** WordPress (Bricks Builder + Shortcodes + wp-admin) & Mobile (Flutter concepts)  
**Rendering:** Server-side PHP templates + vanilla CSS/JS. No frontend framework.
---
## 1. Button
### 1.1 Variants
| Variant | Background | Text | Border | Usage |
# Waqqit — Component Library Inventory
> **Version:** 2.0  
> **Date:** 2026-03-09  
> **Purpose:** Complete UI component catalogue with pixel-level specs for WordPress / Bricks Builder implementation.  
> **Runtime:** Vanilla HTML + CSS + Alpine.js (or lightweight JS). No React/Vue/Next dependency.
---
## Table of Contents
1. [Design Tokens Reference](#1-design-tokens-reference)
2. [Buttons](#2-buttons)
3. [Inputs](#3-inputs)
4. [Select](#4-select)
5. [Date Picker](#5-date-picker)
6. [Time Picker](#6-time-picker)
7. [Toggles & Checkboxes](#7-toggles--checkboxes)
8. [Timeline / Prayer Blocks / Segments](#8-timeline--prayer-blocks--segments)
9. [Cards](#9-cards)
10. [Tables](#10-tables)
11. [Charts (Insights)](#11-charts-insights)
12. [Modals / Dialogs](#12-modals--dialogs)
13. [Toasts / Snackbars](#13-toasts--snackbars)
14. [Banners](#14-banners)
15. [Tabs](#15-tabs)
16. [Sidebar](#16-sidebar)
17. [Bottom Sheet (Mobile)](#17-bottom-sheet-mobile)
18. [Empty States](#18-empty-states)
19. [Bricks Implementation Notes](#19-bricks-implementation-notes)
---
## 1. Design Tokens Reference
All components consume these tokens. In WP, they are CSS custom properties on `:root`.
| Token | Light | Dark | Usage |
|---|---|---|---|
| `--wq-primary` | `hsl(162, 63%, 41%)` | `hsl(162, 63%, 51%)` | CTAs, active prayer |
| `--wq-primary-fg` | `hsl(0, 0%, 100%)` | `hsl(0, 0%, 100%)` | Text on primary |
| `--wq-surface` | `hsl(40, 20%, 98%)` | `hsl(220, 20%, 12%)` | Card / panel bg |
| `--wq-surface-elevated` | `hsl(0, 0%, 100%)` | `hsl(220, 18%, 16%)` | Modal / sheet bg |
| `--wq-text` | `hsl(220, 25%, 12%)` | `hsl(40, 15%, 92%)` | Body text |
| `--wq-text-secondary` | `hsl(220, 10%, 46%)` | `hsl(220, 10%, 60%)` | Captions, help |
| `--wq-border` | `hsl(220, 15%, 90%)` | `hsl(220, 15%, 22%)` | Default border |
| `--wq-error` | `hsl(0, 72%, 51%)` | `hsl(0, 72%, 61%)` | Validation errors |
| `--wq-success` | `hsl(145, 63%, 42%)` | `hsl(145, 63%, 52%)` | Success feedback |
| `--wq-warning` | `hsl(38, 92%, 50%)` | `hsl(38, 92%, 60%)` | Warning notices |
| `--wq-radius-sm` | `6px` | — | Inputs, small cards |
| `--wq-radius-md` | `10px` | — | Cards, modals |
| `--wq-radius-lg` | `16px` | — | Bottom sheets |
| `--wq-radius-full` | `9999px` | — | Pills, avatars |
| `--wq-shadow-sm` | `0 1px 3px hsl(0 0% 0% / 0.08)` | — | Cards |
| `--wq-shadow-md` | `0 4px 12px hsl(0 0% 0% / 0.12)` | — | Dropdowns |
| `--wq-shadow-lg` | `0 10px 30px hsl(0 0% 0% / 0.16)` | — | Modals |
| `--wq-transition` | `150ms ease` | — | All interactions |
### Prayer Palette
| Prayer | Token | Hue |
|---|---|---|
| Fajr | `--wq-prayer-fajr` | `hsl(220, 55%, 55%)` |
| Dhuhr | `--wq-prayer-dhuhr` | `hsl(45, 85%, 55%)` |
| Asr | `--wq-prayer-asr` | `hsl(28, 80%, 55%)` |
| Maghrib | `--wq-prayer-maghrib` | `hsl(340, 60%, 50%)` |
| Isha | `--wq-prayer-isha` | `hsl(260, 45%, 40%)` |
---
## 2. Buttons
### 2.1 Variants
| Variant | Class | Background | Text | Border |
|---|---|---|---|---|
| `primary` | `--color-primary-500` | `--color-neutral-0` | none | Main CTA (Generate, Save) |
| `secondary` | `transparent` | `--color-primary-500` | `1px solid --color-primary-500` | Secondary actions (Cancel, Back) |
| `ghost` | `transparent` | `--color-neutral-600` | none | Tertiary actions (Edit, Delete) |
| `danger` | `--color-danger-500` | `--color-neutral-0` | none | Destructive (Delete confirm) |
| `danger-ghost` | `transparent` | `--color-danger-500` | none | Soft destructive (Remove task) |
| `icon-only` | `transparent` | `--color-neutral-500` | none | Toolbar buttons (refresh, close) |
### 1.2 Sizes
| Size | Height | Padding Inline | Font Size | Icon Size | Min Width | Border Radius |
|---|---|---|---|---|---|---|
| `xs` | 28px | 8px | 12px | 14px | 56px | `--radius-sm` (4px) |
| `sm` | 32px | 12px | 14px | 16px | 64px | `--radius-md` (8px) |
| `md` | 40px | 16px | 16px | 18px | 80px | `--radius-md` (8px) |
| `lg` | 48px | 24px | 18px | 20px | 96px | `--radius-md` (8px) |
| `xl` | 56px | 32px | 20px | 24px | 120px | `--radius-md` (8px) |
**Icon-only sizes:** Square (height = width). Use `--radius-md` or `--radius-full` for circular.
### 1.3 States
| State | Visual Change | Cursor | Notes |
|---|---|---|---|
| Default | As defined by variant | `pointer` | — |
| Hover | Background lightens/darkens 10%. `primary` → `--color-primary-600` | `pointer` | `transition: var(--transition-fast)` |
| Active / Pressed | Background darkens 20%. `primary` → `--color-primary-700` | `pointer` | Scale `0.98` optional |
| Focus-visible | `--shadow-focus` ring (3px primary @ 40% opacity) | `pointer` | Keyboard only via `:focus-visible` |
| Disabled | `opacity: 0.5` | `not-allowed` | `pointer-events: none` in CSS |
| Loading | Text replaced by 16px spinner. Width preserved. | `wait` | `aria-busy="true"`, `aria-disabled="true"` |
### 1.4 Button with Icon
| Layout | Gap | Icon Position |
|---|---|---|
| Icon + Text | 8px (`--space-2`) | `inline-start` (mirrors in RTL) |
| Text + Icon | 8px | `inline-end` |
| Icon only | 0 | Centered. `aria-label` required. |
### 1.5 HTML Template
| **Primary** | `.wq-btn--primary` | `var(--wq-primary)` | `var(--wq-primary-fg)` | none |
| **Secondary** | `.wq-btn--secondary` | transparent | `var(--wq-primary)` | `1px solid var(--wq-primary)` |
| **Ghost** | `.wq-btn--ghost` | transparent | `var(--wq-text)` | none |
| **Destructive** | `.wq-btn--destructive` | `var(--wq-error)` | `#fff` | none |
| **Link** | `.wq-btn--link` | transparent | `var(--wq-primary)` | none, underline on hover |
### 2.2 Sizes
| Size | Class | Height | Padding (inline) | Font Size | Icon Size |
|---|---|---|---|---|---|
| **Small** | `.wq-btn--sm` | 32px | 12px | 13px | 16px |
| **Medium** (default) | `.wq-btn--md` | 40px | 16px | 14px | 18px |
| **Large** | `.wq-btn--lg` | 48px | 24px | 16px | 20px |
| **Icon only** | `.wq-btn--icon` | 40px | 0 (centered) | — | 20px |
### 2.3 States
| State | Styles |
|---|---|
| **Default** | As per variant |
| **Hover** | `filter: brightness(1.08)` + `box-shadow: var(--wq-shadow-sm)` |
| **Active / Pressed** | `filter: brightness(0.95)` + `transform: scale(0.98)` |
| **Focus-visible** | `outline: 2px solid var(--wq-primary); outline-offset: 2px` |
| **Disabled** | `opacity: 0.5; cursor: not-allowed; pointer-events: none` |
| **Loading** | Content hidden (`color: transparent`), spinner overlay via `::after` pseudo-element. `aria-busy="true"` |
### 2.4 Markup Pattern
```html
<button
  type="button"
  class="waqqit-btn waqqit-btn--primary waqqit-btn--md"
  aria-label="Generate schedule"
>
  <svg class="waqqit-btn__icon" aria-hidden="true">…</svg>
  <span class="waqqit-btn__label">Generate</span>
<button class="wq-btn wq-btn--primary wq-btn--md" type="button">
  <svg class="wq-btn__icon" aria-hidden="true">…</svg>
  <span class="wq-btn__label">Save Changes</span>
</button>
<!-- Loading state -->
<button
  type="button"
  class="waqqit-btn waqqit-btn--primary waqqit-btn--md is-loading"
  aria-busy="true"
  aria-disabled="true"
>
  <span class="waqqit-btn__spinner" aria-hidden="true"></span>
  <span class="waqqit-btn__label sr-only">Generating…</span>
<button class="wq-btn wq-btn--primary wq-btn--md is-loading" disabled aria-busy="true">
  <span class="wq-btn__label">Saving…</span>
</button>
```
---
## 2. Input
### 2.1 Sizes
| Size | Height | Padding Inline | Font Size | Border | Border Radius |
|---|---|---|---|---|---|
| `sm` | 32px | 8px | 14px | `1px solid --color-neutral-200` | `--radius-md` (8px) |
| `md` | 40px | 12px | 16px | `1px solid --color-neutral-200` | `--radius-md` (8px) |
| `lg` | 48px | 16px | 18px | `1px solid --color-neutral-200` | `--radius-md` (8px) |
### 2.2 States
| State | Border | Shadow | Background | Notes |
|---|---|---|---|---|
| Default | `--color-neutral-200` | none | `--color-neutral-0` | — |
| Hover | `--color-neutral-300` | none | `--color-neutral-0` | Subtle border darken |
| Focus | `--color-primary-500` | `--shadow-focus` | `--color-neutral-0` | Ring: 3px primary 40% |
| Filled | `--color-neutral-200` | none | `--color-neutral-0` | Value text: `--color-neutral-700` |
| Disabled | `--color-neutral-200` | none | `--color-neutral-100` | `opacity: 0.5`, `cursor: not-allowed` |
| Error | `--color-danger-500` | `--shadow-focus-danger` | `--color-neutral-0` | Error message below in `--color-danger-700` |
| Read-only | `--color-neutral-200` | none | `--color-neutral-50` | `cursor: default` |
### 2.3 Anatomy
```
┌──────────────────────────────────────────┐
│  Label*                    (optional tag) │  ← 14px semibold, margin-bottom: 4px
├──────────────────────────────────────────┤
│ [icon]  Placeholder text          [icon] │  ← 40px height (md)
├──────────────────────────────────────────┤
│  Helper text or error message            │  ← 12px, margin-top: 4px
└──────────────────────────────────────────┘
```
- **Label:** `--text-sm` (14px), `--font-semibold`, color `--color-neutral-700`. Required fields marked with `*` in `--color-danger-500`.
- **Placeholder:** `--color-neutral-400`.
- **Helper text:** `--text-xs` (12px), `--color-neutral-500`.
- **Error text:** `--text-xs` (12px), `--color-danger-700`. Replaces helper text.
- **Prefix/suffix icons:** 18px, `--color-neutral-400`, padding-inline-start/end += 36px when present.
### 2.4 Input Types
| Type | Behavior | Notes |
|---|---|---|
| `text` | Free text | Max-length enforced |
| `number` | Numeric keyboard on mobile | `min`/`max`/`step` attributes |
| `time` | Native `<input type="time">` | 24h format. Styled via wrapper. |
| `search` | Clear button (×) when filled | `type="search"`, `role="searchbox"` |
| `textarea` | Multi-line, auto-resize optional | Min 3 rows, max 8 rows |
### 2.5 HTML Template
## 3. Inputs
### 3.1 Text Input
| Property | Value |
|---|---|
| Height | 40px |
| Padding | 12px inline, 8px block |
| Font size | 14px |
| Border | `1px solid var(--wq-border)` |
| Border radius | `var(--wq-radius-sm)` |
| Background | `var(--wq-surface)` |
| Placeholder color | `var(--wq-text-secondary)` |
### 3.2 States
| State | Visual |
|---|---|
| **Default** | Border: `var(--wq-border)` |
| **Hover** | Border: `hsl(220, 15%, 78%)` |
| **Focus** | Border: `var(--wq-primary)`, `box-shadow: 0 0 0 3px hsl(162 63% 41% / 0.15)` |
| **Error** | Border: `var(--wq-error)`, `box-shadow: 0 0 0 3px hsl(0 72% 51% / 0.1)` |
| **Disabled** | `opacity: 0.5; background: var(--wq-border); cursor: not-allowed` |
| **Read-only** | Normal opacity, no focus ring, `cursor: default` |
### 3.3 Anatomy
```
┌─────────────────────────────────────────┐
│ [icon?]  placeholder / value   [action?]│  ← 40px height
└─────────────────────────────────────────┘
  Label (above, 14px, font-weight: 500)
  Helper text (below, 12px, --wq-text-secondary)
  Error text (below, 12px, --wq-error, role="alert")
```
### 3.4 Variants
| Variant | Notes |
|---|---|
| **Text** | Standard single-line |
| **Password** | With show/hide toggle icon button |
| **Search** | Leading search icon, trailing clear (×) button when non-empty |
| **Number** | `inputmode="decimal"`, optional stepper buttons |
| **Textarea** | Min-height: 80px, resize: vertical, same border/state rules |
### 3.5 Markup
```html
<div class="waqqit-field waqqit-field--md">
  <label class="waqqit-field__label" for="sleep-time">
    Sleep time <span class="waqqit-field__required" aria-label="required">*</span>
  </label>
  <div class="waqqit-field__input-wrap">
    <input
      id="sleep-time"
      type="time"
      class="waqqit-input"
      required
      aria-describedby="sleep-time-help"
    />
<div class="wq-field" data-state="error">
  <label class="wq-field__label" for="task-title">Task title *</label>
  <div class="wq-input-wrapper">
    <input class="wq-input" id="task-title" type="text"
           aria-required="true" aria-invalid="true"
           aria-describedby="task-title-error" />
  </div>
  <span id="sleep-time-help" class="waqqit-field__helper">When do you go to bed?</span>
  <p class="wq-field__error" id="task-title-error" role="alert">
    Title is required.
  </p>
</div>
<!-- Error state -->
<div class="waqqit-field waqqit-field--md is-error">
  <label class="waqqit-field__label" for="city">City *</label>
  <input id="city" class="waqqit-input" aria-invalid="true" aria-describedby="city-error" />
  <span id="city-error" class="waqqit-field__error" role="alert">City is required</span>
</div>
```
---
## 3. Select
### 3.1 Sizes
Same height/padding/radius as Input (sm/md/lg).
### 3.2 States
Same as Input states plus:
| State | Visual Change |
|---|---|
| Open | Border `--color-primary-500`, dropdown shadow `--shadow-md`, chevron rotates 180° |
| Option hover | Background `--color-primary-50` |
| Option selected | Background `--color-primary-50`, checkmark icon inline-end, text `--font-medium` |
### 3.3 Dropdown Panel
| Property | Value |
|---|---|
| Max height | 240px (scrollable) |
| Item height | 36px |
| Item padding | `8px 12px` |
| Border radius | `--radius-md` (8px) |
| Shadow | `--shadow-md` |
| Background | `--color-neutral-0` |
| Z-index | 50 |
### 3.4 Implementation
Use native `<select>` for wp-admin pages (inherits WP styling).  
Use custom dropdown (vanilla JS) for Bricks shortcode pages only when native `<select>` styling is insufficient.
```
---
## 4. Select
### 4.1 Specs
| Property | Value |
|---|---|
| Trigger height | 40px (matches input) |
| Dropdown max-height | 240px (scrollable) |
| Option height | 36px |
| Option padding | 8px 12px |
| Dropdown shadow | `var(--wq-shadow-md)` |
| Dropdown radius | `var(--wq-radius-sm)` |
| Dropdown bg | `var(--wq-surface-elevated)` |
### 4.2 States
| State | Visual |
|---|---|
| **Default** | Same border treatment as Input |
| **Open** | Border: `var(--wq-primary)`, chevron rotates 180° |
| **Option hover** | Background: `hsl(162 63% 41% / 0.08)` |
| **Option selected** | Background: `hsl(162 63% 41% / 0.12)`, checkmark icon trailing |
| **Disabled** | Trigger: `opacity: 0.5`, dropdown won't open |
| **Empty** | Placeholder text in trigger: `"Select…"` in `--wq-text-secondary` |
### 4.3 Variants
| Variant | Notes |
|---|---|
| **Single select** | Default. One value. |
| **Multi-select** | Checkboxes per option. Selected shown as pills in trigger. |
| **Grouped** | Options grouped under non-interactive headings (`<optgroup>` equivalent). |
| **Searchable** | Text input at top of dropdown to filter options. |
### 4.4 Markup (native-enhanced)
```html
<!-- wp-admin: native -->
<select id="country" name="country" class="waqqit-select">
  <option value="">Select country…</option>
  <option value="SA">Saudi Arabia</option>
</select>
<!-- Bricks: custom dropdown (progressive enhancement) -->
<div class="waqqit-dropdown" data-waqqit-dropdown>
  <button
    type="button"
    class="waqqit-dropdown__trigger waqqit-input"
    aria-haspopup="listbox"
    aria-expanded="false"
  >
    <span class="waqqit-dropdown__value">Select country…</span>
    <svg class="waqqit-dropdown__chevron" aria-hidden="true">…</svg>
<div class="wq-select" data-state="closed">
  <button class="wq-select__trigger" aria-haspopup="listbox" aria-expanded="false">
    <span class="wq-select__value">Select prayer…</span>
    <svg class="wq-select__chevron" aria-hidden="true">…</svg>
  </button>
  <ul class="waqqit-dropdown__panel" role="listbox" aria-label="Country">
    <li role="option" data-value="SA">Saudi Arabia</li>
  <ul class="wq-select__dropdown" role="listbox" aria-label="Prayer">
    <li class="wq-select__option" role="option" aria-selected="false">Fajr</li>
    <li class="wq-select__option" role="option" aria-selected="true">Dhuhr</li>
  </ul>
</div>
```
---
## 4. Date Picker
### 4.1 Trigger
Uses an Input (`md` size) with calendar icon suffix. Value displays formatted date (e.g., `8 Mar 2026` or `٨ مارس ٢٠٢٦` in Arabic locales).
### 4.2 Calendar Panel
| Property | Value |
|---|---|
| Width | 280px |
| Cell size | 36px × 36px |
| Cell gap | 2px |
| Header height | 40px (month/year + prev/next arrows) |
| Day label height | 28px |
| Border radius | `--radius-lg` (12px) |
| Shadow | `--shadow-lg` |
| Padding | 12px |
### 4.3 Cell States
| State | Background | Text | Border |
## 5. Date Picker
### 5.1 Specs
| Property | Value |
|---|---|
| Trigger | Text input (40px) with calendar icon trailing |
| Calendar width | 280px |
| Day cell size | 36×36px |
| Day font size | 13px |
| Calendar padding | 12px |
| Calendar radius | `var(--wq-radius-md)` |
| Calendar shadow | `var(--wq-shadow-md)` |
### 5.2 Calendar Grid
```
┌──────────────────────────────────────┐
│  ◀   Ramadan 1447 / March 2026   ▶  │  ← Month nav, 40px
├──────────────────────────────────────┤
│  Su   Mo   Tu   We   Th   Fr   Sa   │  ← Day headers, 28px, --wq-text-secondary
├──────────────────────────────────────┤
│  ·    ·    ·     1    2    3    4    │
│  5    6    7     8    9   [10]  11   │  ← [selected]
│  12   13   14   15   16   17   18   │
│  19   20   21   22   23   24   25   │  ← today: ring
│  26   27   28   29   30   31    ·   │
└──────────────────────────────────────┘
```
### 5.3 Day Cell States
| State | Visual |
|---|---|
| **Default** | Transparent bg, `var(--wq-text)` |
| **Hover** | `background: hsl(162 63% 41% / 0.08)`, rounded |
| **Today** | `border: 1.5px solid var(--wq-primary)`, rounded |
| **Selected** | `background: var(--wq-primary); color: var(--wq-primary-fg)` |
| **Range (start/end)** | Rounded corners on range edges |
| **Range (middle)** | `background: hsl(162 63% 41% / 0.1)` |
| **Outside month** | `opacity: 0.3` |
| **Disabled** | `opacity: 0.3; pointer-events: none` |
### 5.4 Features
- **Hijri / Gregorian toggle** — button in calendar header to switch calendar system
- **Keyboard**: Arrow keys to navigate days, Enter to select, Escape to close
- **Mobile**: Full-width dropdown positioned below trigger
- **Date format**: Configurable via `data-format` attribute (default: `YYYY-MM-DD`)
---
## 6. Time Picker
### 6.1 Specs
| Property | Value |
|---|---|
| Trigger | Text input (40px) with clock icon trailing |
| Dropdown | Scrollable list, max-height 200px |
| Option height | 36px |
| Interval | 15-minute increments (configurable) |
### 6.2 Variants
| Variant | Description |
|---|---|
| **Scroll list** (default) | Dropdown with time slots. Fast, accessible. |
| **Dual column** | Separate hour + minute columns, side by side. |
| **Relative** | Shows "After Fajr +10m", "Before Dhuhr −5m" — prayer-anchored. |
### 6.3 States
| State | Visual |
|---|---|
| **Default** | Same as Select trigger |
| **Open** | Scrolls current/closest time into view |
| **Selected time** | Highlighted with primary bg |
| **Prayer-anchored** | Small colored dot next to time matching prayer color |
| **Disabled slot** | `opacity: 0.3`, non-interactive (e.g., past times) |
| **Error** | Red border, error text: "Select a valid time" |
### 6.4 Markup
```html
<div class="wq-timepicker">
  <label class="wq-field__label" for="task-time">Start time</label>
  <div class="wq-input-wrapper">
    <input class="wq-input" id="task-time" type="text"
           readonly inputmode="none"
           aria-haspopup="listbox" aria-expanded="false"
           value="06:30 AM" />
    <svg class="wq-input__icon" aria-hidden="true"><!-- clock --></svg>
  </div>
  <ul class="wq-timepicker__list" role="listbox">
    <li role="option" aria-selected="true">06:30 AM</li>
    <li role="option">06:45 AM</li>
  </ul>
</div>
```
---
## 7. Toggles & Checkboxes
### 7.1 Toggle / Switch
| Property | Value |
|---|---|
| Track size | 44×24px |
| Thumb size | 20×20px |
| Thumb offset (off) | 2px from inset-inline-start |
| Thumb offset (on) | 2px from inset-inline-end |
| Track color (off) | `var(--wq-border)` |
| Track color (on) | `var(--wq-primary)` |
| Transition | `var(--wq-transition)` |
| State | Visual |
|---|---|
| **Off** | Grey track, thumb start |
| **On** | Primary track, thumb end |
| **Hover** | Thumb: `box-shadow: 0 0 0 4px hsl(0 0% 0% / 0.06)` |
| **Focus** | Track: `outline: 2px solid var(--wq-primary); outline-offset: 2px` |
| **Disabled** | `opacity: 0.4` |
| **Loading** | Spinner replaces thumb momentarily |
### 7.2 Checkbox
| Property | Value |
|---|---|
| Box size | 20×20px |
| Border radius | 4px |
| Border | `1.5px solid var(--wq-border)` |
| Checked bg | `var(--wq-primary)` |
| Checkmark | White SVG, 12px |
| Indeterminate | Horizontal dash instead of checkmark |
| State | Visual |
|---|---|
| **Unchecked** | Empty box |
| **Checked** | Primary bg + white checkmark |
| **Indeterminate** | Primary bg + white dash |
| **Hover** | Border: `var(--wq-primary)` |
| **Focus** | `outline: 2px solid var(--wq-primary); outline-offset: 2px` |
| **Disabled** | `opacity: 0.4` |
| **Error** | Border: `var(--wq-error)` |
### 7.3 Radio Button
| Property | Value |
|---|---|
| Circle size | 20×20px |
| Border radius | `50%` |
| Selected indicator | 8px inner circle, `var(--wq-primary)` |
| States | Same hover/focus/disabled pattern as Checkbox |
---
## 8. Timeline / Prayer Blocks / Segments
This is Waqqit's core UI component — the day view broken into prayer-anchored time periods.
### 8.1 Timeline Container
| Property | Value |
|---|---|
| Class | `.wq-timeline` |
| Layout | Vertical stack, full width |
| Gap | 0 (segments are edge-to-edge) |
| Role | `role="feed"` with `aria-label="Today's schedule"` |
### 8.2 Prayer Header (Segment Divider)
```
┌──────────────────────────────────────────────────┐
│ ● Dhuhr                              12:15 PM   │  ← 48px height
│   Remaining: 2h 30m                              │  ← Only on current prayer
└──────────────────────────────────────────────────┘
```
| Property | Value |
|---|---|
| Height | 48px (collapsed), 56px (with countdown) |
| Padding | 12px 16px |
| Background | `hsl(var(--wq-prayer-{name}) / 0.08)` |
| Border-inline-start | `3px solid var(--wq-prayer-{name})` |
| Prayer dot | 10px circle, `var(--wq-prayer-{name})` |
| Time label | 14px, `var(--wq-text-secondary)`, font-variant: tabular-nums |
| Countdown | 12px, `var(--wq-primary)`, only on active segment |
### 8.3 Segment States
| State | Visual |
|---|---|
| **Upcoming** | Full opacity, default bg |
| **Current / Active** | Elevated: `var(--wq-shadow-sm)`, stronger tint bg `(/ 0.12)`, countdown visible |
| **Passed** | `opacity: 0.6`, tasks show completion status |
| **Collapsed** | Chevron rotated, tasks hidden, only header visible |
| **Empty (no tasks)** | Dashed border interior: "No tasks — Tap to add" in `--wq-text-secondary` |
### 8.4 Task Row (inside segment)
```
┌──────────────────────────────────────────────────┐
│ [○]  Read 1 page of Quran           5 min    ⋮  │  ← 52px min-height
│      Repeated daily                              │  ← Optional subtitle
└──────────────────────────────────────────────────┘
```
| Property | Value |
|---|---|
| Min-height | 52px |
| Padding | 8px 16px |
| Checkbox | 20px (see §7.2) |
| Title | 14px, `var(--wq-text)` |
| Subtitle | 12px, `var(--wq-text-secondary)` |
| Duration badge | `12px`, `var(--wq-text-secondary)`, inline-end |
| Overflow menu | 20px icon button (⋮), inline-end |
| Border-bottom | `1px solid var(--wq-border)` |
#### Task Row States
| State | Visual |
|---|---|
| **Default** | As above |
| **Hover** | `background: hsl(0 0% 0% / 0.02)` |
| **Completed** | Title: `text-decoration: line-through; opacity: 0.6`, checkbox filled |
| **Skipped** | Title: `opacity: 0.4`, "Skipped" badge |
| **Overdue** | Left border: `2px solid var(--wq-error)`, subtle red tint bg |
| **Dragging** | `var(--wq-shadow-md)`, slight scale `1.02`, `opacity: 0.9` |
| **Loading** | Skeleton pulse on title area |
### 8.5 Segment Progress Bar
| Property | Value |
|---|---|
| Height | 3px |
| Position | Bottom of prayer header |
| Track | `var(--wq-border)` |
| Fill | `var(--wq-prayer-{name})` |
| Width | Percentage of completed tasks in segment |
| Transition | `width 300ms ease` |
### 8.6 Markup
```html
<section class="wq-timeline" role="feed" aria-label="Today's schedule">
  
  <article class="wq-segment" data-prayer="dhuhr" data-state="current"
           aria-labelledby="seg-dhuhr-label">
    <header class="wq-segment__header">
      <span class="wq-segment__dot" aria-hidden="true"></span>
      <h3 class="wq-segment__title" id="seg-dhuhr-label">Dhuhr</h3>
      <time class="wq-segment__time">12:15 PM</time>
      <span class="wq-segment__countdown" aria-live="polite">2h 30m left</span>
      <div class="wq-segment__progress" role="progressbar"
           aria-valuenow="60" aria-valuemin="0" aria-valuemax="100"></div>
    </header>
    
    <ul class="wq-segment__tasks" role="list">
      <li class="wq-task" data-state="default">
        <input type="checkbox" class="wq-checkbox" id="task-1"
               aria-label="Read 1 page of Quran" />
        <div class="wq-task__body">
          <label class="wq-task__title" for="task-1">Read 1 page of Quran</label>
          <span class="wq-task__meta">Repeated daily</span>
        </div>
        <span class="wq-task__duration">5 min</span>
        <button class="wq-btn wq-btn--icon wq-btn--ghost" aria-label="Task options">⋮</button>
      </li>
    </ul>
    
    <!-- Empty state -->
    <div class="wq-segment__empty" role="status">
      <p>No tasks scheduled</p>
      <button class="wq-btn wq-btn--ghost wq-btn--sm">+ Add task</button>
    </div>
  </article>
  
</section>
```
---
## 9. Cards
### 9.1 Base Card
| Property | Value |
|---|---|
| Background | `var(--wq-surface)` |
| Border | `1px solid var(--wq-border)` |
| Border radius | `var(--wq-radius-md)` |
| Shadow | `var(--wq-shadow-sm)` |
| Padding | 16px (body), 16px (header/footer) |
### 9.2 Variants
| Variant | Additions |
|---|---|
| **Template Card** | Thumbnail area (160px height), title, description, tag pills, "Use template" CTA |
| **Insight Card** | Metric value (28px, bold), label, sparkline or mini-chart, trend arrow |
| **Streak Card** | Flame icon, streak count (32px bold), "days" label, calendar heat-map strip |
| **Prayer Summary Card** | Prayer-colored left border, prayer name, completed/total count, progress ring |
### 9.3 States
| State | Visual |
|---|---|
| **Default** | As specified |
| **Hover** | `box-shadow: var(--wq-shadow-md); transform: translateY(-1px)` |
| **Active / Pressed** | `transform: translateY(0); box-shadow: var(--wq-shadow-sm)` |
| **Selected** | `border-color: var(--wq-primary); box-shadow: 0 0 0 2px hsl(162 63% 41% / 0.15)` |
| **Loading** | Content replaced with skeleton blocks (pulsing `var(--wq-border)` → `var(--wq-surface)`) |
| **Empty** | Dashed border, illustration + text centered |
### 9.4 Template Card Markup
```html
<article class="wq-card wq-card--template">
  <div class="wq-card__thumbnail">
    <img src="…" alt="Ramadan Focus template preview" loading="lazy" />
    <span class="wq-badge wq-badge--sm">Popular</span>
  </div>
  <div class="wq-card__body">
    <h3 class="wq-card__title">Ramadan Focus</h3>
    <p class="wq-card__desc">Optimized schedule for the blessed month</p>
    <div class="wq-card__tags">
      <span class="wq-pill">Ramadan</span>
      <span class="wq-pill">Intensive</span>
    </div>
  </div>
  <footer class="wq-card__footer">
    <button class="wq-btn wq-btn--primary wq-btn--sm">Use template</button>
  </footer>
</article>
```
---
## 10. Tables
### 10.1 Specs
| Property | Value |
|---|---|
| Header height | 44px |
| Row height | 48px (min) |
| Cell padding | 12px 16px |
| Header bg | `var(--wq-surface)` |
| Header text | 12px, uppercase, `var(--wq-text-secondary)`, `font-weight: 600` |
| Body text | 14px |
| Row border | `1px solid var(--wq-border)` |
| Stripe (optional) | Alternate rows: `hsl(0 0% 0% / 0.02)` |
### 10.2 States
| State | Visual |
|---|---|
| **Hover** | Row bg: `hsl(0 0% 0% / 0.03)` |
| **Selected** | Row bg: `hsl(162 63% 41% / 0.06)`, checkbox checked |
| **Sortable header** | Chevron icon, toggles asc/desc/none on click |
| **Loading** | Skeleton rows (3–5 pulsing rows) |
| **Empty** | Full-width cell spanning all columns, illustration + "No data" message |
| **Error** | Full-width cell: error icon + message + "Retry" ghost button |
### 10.3 Features
- **Responsive**: On mobile (< 640px), table switches to stacked card layout
- **Bulk actions**: Top bar appears when ≥1 row selected — "X selected" + action buttons
- **Pagination**: Below table (see Pagination sub-component)
### 10.4 Pagination Sub-component
| Property | Value |
|---|---|
| Height | 40px |
| Button size | 32×32px |
| Active page | `background: var(--wq-primary); color: var(--wq-primary-fg)` |
| Disabled (prev/next) | `opacity: 0.4` |
| Display | "Page X of Y" on mobile; numbered buttons on desktop |
---
## 11. Charts (Insights)
### 11.1 Common Properties
| Property | Value |
|---|---|
| Container padding | 16px |
| Axis label | 11px, `var(--wq-text-secondary)` |
| Grid lines | `1px solid var(--wq-border)`, dashed |
| Tooltip bg | `var(--wq-surface-elevated)` |
| Tooltip shadow | `var(--wq-shadow-md)` |
| Tooltip radius | `var(--wq-radius-sm)` |
| Tooltip text | 12px |
| Animation | 400ms ease-out on mount |
### 11.2 Chart Types
| Type | Use Case | Data Shape |
|---|---|---|
| **Bar (vertical)** | Weekly task completion | `[{ day, completed, total }]` |
| **Bar (stacked)** | Tasks by prayer period | `[{ day, fajr, dhuhr, asr, maghrib, isha }]` |
| **Line** | Streak / consistency trend | `[{ date, score }]` |
| **Donut / Ring** | Day completion percentage | `{ completed, remaining }` |
| **Heat map** | Monthly consistency | `[{ date, level: 0-4 }]` — GitHub-style grid |
| **Radial (prayer)** | 5-segment prayer ring | `[{ prayer, pct }]` |
### 11.3 Colors
Charts use the prayer palette for prayer-segmented data, otherwise:
| Series | Color |
|---|---|
| Series 1 | `var(--wq-primary)` |
| Series 2 | `hsl(220, 55%, 55%)` |
| Series 3 | `hsl(38, 92%, 50%)` |
| Series 4 | `hsl(340, 60%, 50%)` |
### 11.4 States
| State | Visual |
|---|---|
| **Loading** | Pulsing skeleton matching chart shape |
| **Empty** | Illustration + "Complete tasks to see insights" |
| **Error** | Error icon + "Failed to load" + "Retry" button |
| **Hover (bar/segment)** | `filter: brightness(1.1)`, tooltip shown |
### 11.5 Implementation Note (WP)
Use `<canvas>` via Chart.js (lightweight, no framework dependency) or inline SVG for simple charts. Data is injected via `wp_localize_script()` into `window.__WAQQIT__.chartData`.
---
## 12. Modals / Dialogs
### 12.1 Specs
| Property | Value |
|---|---|
| Overlay | `hsl(0 0% 0% / 0.5)`, `backdrop-filter: blur(4px)` |
| Container bg | `var(--wq-surface-elevated)` |
| Border radius | `var(--wq-radius-md)` |
| Shadow | `var(--wq-shadow-lg)` |
| Width | 480px (default), 640px (large), 360px (small) |
| Max-width | `calc(100vw - 32px)` |
| Max-height | `calc(100vh - 64px)` |
| Padding | 24px |
| Header height | 56px (title + close button) |
| Footer height | 64px (action buttons) |
| Z-index | `100` |
### 12.2 Anatomy
```
┌─────────────────────────────────────┐
│  Modal Title                    ✕   │  ← Header: 56px
├─────────────────────────────────────┤
│                                     │
│  Body content (scrollable)          │  ← Flex-grow, overflow-y: auto
│                                     │
├─────────────────────────────────────┤
│           [Cancel]   [Confirm]      │  ← Footer: 64px, justify-end
└─────────────────────────────────────┘
```
### 12.3 States
| State | Behavior |
|---|---|
| **Opening** | Overlay fades in (150ms), modal scales from `0.95` → `1` + fades in |
| **Open** | Focus trapped inside, `aria-modal="true"`, body scroll locked |
| **Closing** | Reverse of opening. Focus returns to trigger element. |
| **Loading** | Body replaced with centered spinner. Footer buttons disabled. |
### 12.4 Variants
| Variant | Notes |
|---|---|
| **Confirmation** | Small (360px), icon + message + Cancel/Confirm. Destructive variant uses red confirm button. |
| **Form** | Default (480px), scrollable body with form fields. |
| **Full-screen (mobile)** | Below 640px breakpoint: width 100%, height 100%, border-radius 0. Slide up animation. |
### 12.5 Keyboard & Accessibility
- `Escape` closes modal (unless `data-persistent="true"`)
- `Tab` cycles through focusable elements inside modal
- First focusable element receives focus on open
- `aria-labelledby` points to title, `aria-describedby` to body (optional)
- Close button: `aria-label="Close dialog"`
---
## 13. Toasts / Snackbars
### 13.1 Specs
| Property | Value |
|---|---|
| Position | Bottom-center (mobile), bottom-right (desktop) |
| Width | `min(400px, calc(100vw - 32px))` |
| Min-height | 48px |
| Padding | 12px 16px |
| Border radius | `var(--wq-radius-sm)` |
| Shadow | `var(--wq-shadow-md)` |
| Background | `var(--wq-surface-elevated)` |
| Z-index | `200` |
| Auto-dismiss | 5000ms (configurable) |
| Max visible | 3 (stacked with 8px gap) |
### 13.2 Variants
| Variant | Icon | Left Accent |
|---|---|---|
| **Info** | ℹ️ info circle | `3px solid var(--wq-primary)` |
| **Success** | ✓ check circle | `3px solid var(--wq-success)` |
| **Warning** | ⚠ triangle | `3px solid var(--wq-warning)` |
| **Error** | ✕ x circle | `3px solid var(--wq-error)` |
### 13.3 Anatomy
```
┌─ accent ─────────────────────────────────────┐
│  [icon]  Message text              [✕] [Undo]│  ← 48px min-height
└──────────────────────────────────────────────┘
```
### 13.4 States
| State | Behavior |
|---|---|
| **Enter** | Slide up (mobile) / slide left (desktop) + fade in, 200ms |
| **Visible** | Progress bar at bottom shrinks over duration |
| **Hover** | Pauses auto-dismiss timer |
| **Exit** | Fade out + slide, 150ms |
| **Action** | Optional "Undo" / "Retry" ghost button, inline-end |
### 13.5 Accessibility
- `role="status"` for info/success (polite)
- `role="alert"` for warning/error (assertive)
- Action button is focusable
- Dismiss button: `aria-label="Dismiss notification"`
---
## 14. Banners
### 14.1 Specs
| Property | Value |
|---|---|
| Position | Top of content area (below top bar), full width |
| Min-height | 48px |
| Padding | 12px 16px |
| Border-radius | 0 (full-width) or `var(--wq-radius-sm)` (inline) |
| Layout | Icon + message (flex-grow) + action button + dismiss |
### 14.2 Variants
| Variant | Background | Border | Icon Color |
|---|---|---|---|
| Default | transparent | `--color-neutral-700` | none |
| Hover | `--color-primary-50` | `--color-neutral-700` | none |
| Selected (today) | `--color-primary-500` | `--color-neutral-0` | none |
| Today (not selected) | transparent | `--color-primary-500` | `1px solid --color-primary-500` |
| Disabled (past/future limit) | transparent | `--color-neutral-300` | none |
| Other month | transparent | `--color-neutral-300` | none |
### 4.4 Navigation
| Action | Key | Behavior |
|---|---|---|
| Next day | `→` (or `←` in RTL) | Move focus |
| Prev day | `←` (or `→` in RTL) | Move focus |
| Next week | `↓` | Move focus |
| Prev week | `↑` | Move focus |
| Select | `Enter` / `Space` | Confirm date, close panel |
| Close | `Escape` | Close panel, return focus to trigger |
### 4.5 Implementation Note
Use native `<input type="date">` on mobile (detected via `matchMedia` or user-agent).  
Custom panel for desktop only. Progressive enhancement — JS-disabled fallback is native `<input type="date">`.
---
## 5. Toggle / Switch
### 5.1 Sizes
| Size | Track W × H | Thumb Diameter | Thumb Offset |
|---|---|---|---|
| `sm` | 36px × 20px | 16px | 2px inset |
| `md` | 44px × 24px | 20px | 2px inset |
### 5.2 States
| State | Track Background | Thumb Position | Notes |
|---|---|---|---|
| Off | `--color-neutral-200` | `inline-start` | Default |
| Off + Hover | `--color-neutral-300` | `inline-start` | — |
| On | `--color-primary-500` | `inline-end` | — |
| On + Hover | `--color-primary-600` | `inline-end` | — |
| Disabled | `--color-neutral-100` | Current position | `opacity: 0.5` |
| Focus-visible | Current | Current | `--shadow-focus` on track |
### 5.3 Accessibility
| **Info** | `hsl(162 63% 41% / 0.06)` | `1px solid hsl(162 63% 41% / 0.2)` | `var(--wq-primary)` |
| **Warning** | `hsl(38 92% 50% / 0.06)` | `1px solid hsl(38 92% 50% / 0.2)` | `var(--wq-warning)` |
| **Error** | `hsl(0 72% 51% / 0.06)` | `1px solid hsl(0 72% 51% / 0.2)` | `var(--wq-error)` |
| **Promotional** | Gradient or brand color | none | — |
### 14.3 States
| State | Behavior |
|---|---|
| **Visible** | Slide down from top, 200ms |
| **Dismissible** | ✕ button inline-end. Once dismissed, stored in `localStorage` / cookie to prevent re-show. |
| **Persistent** | No dismiss button. Stays until condition resolves (e.g., "Location not set"). |
| **With action** | Ghost or secondary button: "Set up now", "Learn more" |
### 14.4 Markup
```html
<button
  role="switch"
  aria-checked="false"
  aria-label="Enable auto-refresh"
  class="waqqit-toggle waqqit-toggle--md"
>
  <span class="waqqit-toggle__thumb"></span>
</button>
```
- Toggles with `Enter` or `Space`.
- `aria-checked` reflects state.
- Label can be external `<label>` linked via `aria-labelledby`.
---
## 6. Table
### 6.1 Row Density
| Density | Row Height | Padding Block | Font Size |
|---|---|---|---|
| Compact | 36px | 6px | 14px |
| Default | 48px | 12px | 16px |
| Relaxed | 56px | 16px | 16px |
### 6.2 Header Row
| Property | Value |
|---|---|
| Height | Same as chosen density |
| Font weight | `--font-semibold` (600) |
| Background | `--color-neutral-100` |
| Text color | `--color-neutral-600` |
| Border bottom | `2px solid --color-neutral-200` |
| Text transform | None (sentence case) |
### 6.3 Body Row States
| State | Background | Notes |
|---|---|---|
| Default | `--color-neutral-0` | — |
| Hover | `--color-neutral-50` | Entire row highlights |
| Selected | `--color-primary-50` | Checkbox checked, subtle accent |
| Striped (alt row) | `--color-neutral-50` | Optional. Used in wp-admin task lists. |
### 6.4 Cell Alignment
| Content Type | Alignment |
|---|---|
| Text | `start` (logical) |
| Numbers | `end` (logical) |
| Dates | `start` |
| Status badges | `start` |
| Actions | `end` |
### 6.5 Empty State
```
┌──────────────────────────────────────────────────┐
│                                                  │
│         [illustration: empty clipboard]          │
│                                                  │
│            No tasks found                        │  ← --text-lg, --color-neutral-500
│     Add your first task to get started.          │  ← --text-sm, --color-neutral-400
│                                                  │
│           [ + Add Task ]                         │  ← primary button, sm
│                                                  │
└──────────────────────────────────────────────────┘
```
### 6.6 Responsive Behavior
- Desktop (≥1024px): Full table with all columns.
- Tablet (768–1023px): Hide low-priority columns (e.g., created date). Horizontal scroll if needed.
- Mobile (<768px): Convert to card layout. Each row becomes a stacked card.
### 6.7 wp-admin Implementation
Use WordPress native `widefat` table class with Waqqit-specific overrides:
<div class="wq-banner wq-banner--warning" role="alert">
  <svg class="wq-banner__icon" aria-hidden="true"><!-- warning icon --></svg>
  <p class="wq-banner__message">Prayer times may be inaccurate. Please set your location.</p>
  <button class="wq-btn wq-btn--ghost wq-btn--sm">Set location</button>
  <button class="wq-banner__dismiss" aria-label="Dismiss">✕</button>
</div>
```
---
## 15. Tabs
### 15.1 Specs
| Property | Value |
|---|---|
| Tab bar height | 44px |
| Tab padding | 12px 16px |
| Tab font size | 14px |
| Active indicator | 2px bottom border, `var(--wq-primary)` |
| Tab text (inactive) | `var(--wq-text-secondary)` |
| Tab text (active) | `var(--wq-text)`, `font-weight: 600` |
| Gap between tabs | 0 (edge-to-edge) or 4px (pill variant) |
### 15.2 Variants
| Variant | Visual |
|---|---|
| **Underline** (default) | Bottom border indicator slides to active tab |
| **Pill** | Active tab: `background: var(--wq-primary); color: var(--wq-primary-fg)`, rounded-full |
| **Segmented** | All tabs in a bordered container, active tab fills its segment |
### 15.3 States
| State | Visual |
|---|---|
| **Inactive** | Secondary text color |
| **Hover** | `background: hsl(0 0% 0% / 0.03)` |
| **Active** | Bold text + indicator |
| **Focus** | `outline: 2px solid var(--wq-primary); outline-offset: -2px` |
| **Disabled** | `opacity: 0.4; pointer-events: none` |
| **With badge** | Small count badge (16px circle) inline-end of label |
### 15.4 Behaviour
- **Scroll (mobile)**: If tabs overflow, horizontal scroll with fade gradient on edges
- **Keyboard**: Arrow keys move between tabs, Enter/Space activates
- Tab panels use `role="tabpanel"` linked via `aria-labelledby`
- URL hash sync optional (`#tab=insights`)
### 15.5 Markup
```html
<table class="widefat waqqit-table waqqit-table--default">
  <thead>
    <tr>
      <th scope="col">Task</th>
      <th scope="col">Duration</th>
      <th scope="col">Priority</th>
      <th scope="col">Actions</th>
    </tr>
  </thead>
  <tbody>
    <tr>
      <td>Read Quran</td>
      <td>30 min</td>
      <td><span class="waqqit-badge waqqit-badge--sm">P1</span></td>
      <td>
        <button class="waqqit-btn waqqit-btn--ghost waqqit-btn--xs">Edit</button>
        <button class="waqqit-btn waqqit-btn--danger-ghost waqqit-btn--xs">Delete</button>
      </td>
    </tr>
  </tbody>
</table>
```
---
## 7. Card
### 7.1 Variants
| Variant | Padding | Radius | Shadow | Border | Usage |
|---|---|---|---|---|---|
| Compact | 12px | `--radius-md` (8px) | `--shadow-xs` | `1px solid --color-neutral-200` | Task items in list |
| Default | 16px | `--radius-md` (8px) | `--shadow-sm` | `1px solid --color-neutral-200` | Timeline blocks, settings groups |
| Elevated | 24px | `--radius-lg` (12px) | `--shadow-md` | none | Template cards, summary cards |
### 7.2 States
| State | Visual Change |
|---|---|
| Default | As defined by variant |
| Hover (clickable) | Shadow upgrades one level (e.g., `--shadow-sm` → `--shadow-md`). `transition: var(--transition-fast)` |
| Active (clickable) | Shadow downgrades. Subtle `translateY(1px)` |
| Selected | Border `--color-primary-500`, background `--color-primary-50` |
| Disabled | `opacity: 0.5`, `pointer-events: none` |
| Loading | Content replaced by skeleton placeholders (see §12) |
### 7.3 Timeline Block Cards
Specialized cards for the My Day timeline:
| Block Type | Accent | Min Height | Icon | Background |
|---|---|---|---|---|
| Prayer (anchor) | `3px inline-start border --color-primary-500` | 56px | Mosque (🕌) | `--color-primary-50` |
| Task | `3px inline-start border --color-secondary-500` | 64px | Checkmark circle | `--color-neutral-0` |
| Break | `dashed 1px --color-neutral-300` | 32px | Coffee (☕) | `--color-neutral-50` |
| Sleep | `3px inline-start border --color-neutral-400` | 48px | Moon (🌙) | `--color-neutral-100` |
| Buffer | none | 24px | none | transparent |
### 7.4 Card Anatomy (Default)
```
┌─────────────────────────────────────────────┐
│  [icon]  Title                    [actions] │  ← 16px from top
│          Subtitle / meta                    │  ← 4px gap from title
│                                             │
│  Body content / description                 │  ← 12px gap from subtitle
│                                             │
│  [tags/badges]               [CTA button]  │  ← 16px from bottom
└─────────────────────────────────────────────┘
```
---
## 8. Modal / Dialog
### 8.1 Sizes
| Size | Max Width | Usage |
|---|---|---|
| `sm` | 480px | Confirmations, simple forms |
| `md` | 640px | Task create/edit, template select |
| `lg` | 768px | Onboarding wizard, complex forms |
### 8.2 Anatomy
| Property | Value |
|---|---|
| Padding | 24px |
| Border radius | `--radius-lg` (12px) |
| Shadow | `--shadow-xl` |
| Overlay | `hsl(0 0% 0% / 0.5)` |
| Title | `--text-xl` (20px), `--font-semibold` |
| Close button | 32px square, top `inline-end` corner, `--radius-md` |
| Title–body gap | 16px |
| Body–footer gap | 24px |
| Footer alignment | `justify-content: flex-end`, gap 12px |
### 8.3 States
| State | Behavior |
|---|---|
| Opening | Overlay fades in (200ms). Dialog scales from 0.95 → 1.0, opacity 0 → 1 (200ms) |
| Closing | Reverse of opening (150ms). Focus returns to trigger element. |
| Scrollable body | Body scrolls independently. Header and footer fixed. Max body height: `calc(80vh - header - footer)` |
| Mobile (< 640px) | Full-width, bottom-anchored (like a bottom sheet). `--radius-lg` on top corners only. |
### 8.4 Focus Management
1. On open: Focus moves to first focusable element (or close button).
2. Tab trap: `Tab` / `Shift+Tab` cycles within dialog.
3. `Escape` closes dialog.
4. On close: Focus returns to the element that triggered the dialog.
### 8.5 Implementation
```html
<!-- Native <dialog> element — progressive enhancement -->
<dialog class="waqqit-dialog waqqit-dialog--md" aria-labelledby="dlg-title">
  <div class="waqqit-dialog__header">
    <h2 id="dlg-title" class="waqqit-dialog__title">Add Task</h2>
    <button class="waqqit-btn waqqit-btn--icon-only waqqit-btn--xs waqqit-dialog__close"
            aria-label="Close dialog">
      <svg aria-hidden="true">…</svg>
<div class="wq-tabs">
  <div class="wq-tabs__list" role="tablist" aria-label="Schedule views">
    <button class="wq-tab" role="tab" aria-selected="true" 
            aria-controls="panel-today" id="tab-today">Today</button>
    <button class="wq-tab" role="tab" aria-selected="false" 
            aria-controls="panel-week" id="tab-week">This Week</button>
    <button class="wq-tab" role="tab" aria-selected="false" 
            aria-controls="panel-insights" id="tab-insights">
      Insights <span class="wq-badge wq-badge--dot"></span>
    </button>
  </div>
  <div class="waqqit-dialog__body">
    <!-- Form content -->
  </div>
  <div class="waqqit-dialog__footer">
    <button class="waqqit-btn waqqit-btn--secondary waqqit-btn--md" data-dialog-close>Cancel</button>
    <button class="waqqit-btn waqqit-btn--primary waqqit-btn--md">Save Task</button>
  </div>
</dialog>
```
### 8.6 Confirmation Dialog (Destructive)
| Property | Value |
|---|---|
| Icon | Warning triangle, 48px, `--color-danger-500` |
| Title | "Delete task?" |
| Body | "This action cannot be undone. The task 'Read Quran' will be permanently removed." |
| Cancel button | `secondary` variant |
| Confirm button | `danger` variant, text "Delete" |
---
## 9. Toast / Notification
### 9.1 Sizing
| Property | Value |
|---|---|
| Max width | 400px |
| Min height | 48px |
| Padding | `12px 16px` |
| Border radius | `--radius-md` (8px) |
| Shadow | `--shadow-md` |
| Font size | 14px (`--text-sm`) |
| Icon size | 20px |
| Gap (icon–text) | 12px |
### 9.2 Position
| Platform | Position |
|---|---|
| Desktop | Bottom-end (`inset-block-end: 16px; inset-inline-end: 16px`) |
| Mobile | Bottom-center, full-width with 16px margin inline |
Stack: Multiple toasts stack upward with 8px gap. Max visible: 3.
### 9.3 Variants
| Variant | Background | Accent Border | Icon | ARIA Role |
|---|---|---|---|---|
| Success | `--color-neutral-0` | `3px inline-start --color-success-500` | ✓ checkmark | `status` |
| Error | `--color-neutral-0` | `3px inline-start --color-danger-500` | ✗ cross | `alert` |
| Warning | `--color-neutral-0` | `3px inline-start --color-warning-500` | ⚠ triangle | `status` |
| Info | `--color-neutral-0` | `3px inline-start --color-primary-500` | ℹ info | `status` |
### 9.4 Behavior
| Property | Value |
|---|---|
| Auto-dismiss | 4 seconds (success, info), 6 seconds (warning), persistent (error — requires manual dismiss) |
| Dismiss | Click × button or swipe horizontal (mobile) |
| Enter animation | Slide from inline-end + fade in, 250ms |
| Exit animation | Slide to inline-end + fade out, 200ms |
| Pause on hover | Timer pauses when mouse enters toast |
### 9.5 Implementation
```html
<div class="waqqit-toast-container" aria-live="polite" aria-relevant="additions">
  <!-- Dynamically injected -->
  <div class="waqqit-toast waqqit-toast--success" role="status">
    <svg class="waqqit-toast__icon" aria-hidden="true">…</svg>
    <div class="waqqit-toast__content">
      <p class="waqqit-toast__message">Schedule generated successfully</p>
    </div>
    <button class="waqqit-toast__dismiss" aria-label="Dismiss notification">
      <svg aria-hidden="true">…</svg>
    </button>
  <div class="wq-tabs__panel" role="tabpanel" id="panel-today" aria-labelledby="tab-today">
    <!-- content -->
  </div>
</div>
```
---
## 10. Tabs
### 10.1 Sizes
| Size | Tab Height | Padding Inline | Font Size | Indicator Height |
|---|---|---|---|---|
| `sm` | 36px | 12px | 14px | 2px |
| `md` | 44px | 16px | 16px | 2px |
### 10.2 States
| State | Text Color | Background | Indicator |
|---|---|---|---|
| Default | `--color-neutral-500` | transparent | none |
| Hover | `--color-neutral-700` | `--color-neutral-50` | none |
| Active / Selected | `--color-primary-500` | transparent | `2px solid --color-primary-500` at `block-end` |
| Focus-visible | Current | Current | `--shadow-focus` |
| Disabled | `--color-neutral-300` | transparent | none |
### 10.3 Tab Bar Behavior
| Property | Value |
|---|---|
| Border bottom | `1px solid --color-neutral-200` (full width) |
| Indicator animation | Slides horizontally, 200ms ease |
| Overflow (mobile) | Horizontal scroll with fade-out edge indicator |
| Min tab width | 64px |
| Gap between tabs | 0 (tabs are adjacent) |
### 10.4 Keyboard Navigation
| Key | Behavior |
|---|---|
| `→` (or `←` in RTL) | Move to next tab |
| `←` (or `→` in RTL) | Move to previous tab |
| `Home` | Move to first tab |
| `End` | Move to last tab |
| `Enter` / `Space` | Activate focused tab (if using manual activation) |
### 10.5 Implementation
## 16. Sidebar
### 16.1 Specs (Desktop)
| Property | Value |
|---|---|
| Width | 260px (expanded), 64px (collapsed) |
| Background | `var(--wq-surface)` |
| Border-inline-end | `1px solid var(--wq-border)` |
| Padding | 12px |
| Position | Fixed, inset-inline-start: 0, top: 0, bottom: 0 |
| Z-index | `50` |
### 16.2 Nav Item
| Property | Value |
|---|---|
| Height | 40px |
| Padding | 8px 12px |
| Border radius | `var(--wq-radius-sm)` |
| Icon size | 20px |
| Label font size | 14px |
| Gap (icon → label) | 12px |
### 16.3 States
| State | Visual |
|---|---|
| **Default** | Transparent bg |
| **Hover** | `background: hsl(0 0% 0% / 0.04)` |
| **Active / Current** | `background: hsl(162 63% 41% / 0.1); color: var(--wq-primary); font-weight: 600` |
| **Focus** | `outline: 2px solid var(--wq-primary); outline-offset: -2px` |
| **Collapsed** | Only icon visible, label hidden. Tooltip on hover shows label. |
| **With badge** | Small dot or count badge after label |
### 16.4 Sections
```
┌──────────────────────┐
│  🌙 Waqqit           │  ← Logo, 56px header
├──────────────────────┤
│  📅 Today            │
│  📋 Schedule         │  ← Primary nav
│  📊 Insights         │
│  📚 Templates        │
├──────────────────────┤
│  MANAGE              │  ← Section label, 12px uppercase
│  ⚙️ Settings         │
│  👤 Profile          │
├──────────────────────┤
│                      │  ← Spacer (flex-grow)
├──────────────────────┤
│  [◀] Collapse        │  ← Toggle, bottom
└──────────────────────┘
```
### 16.5 Mobile Behaviour
- Sidebar becomes an **overlay drawer** sliding from inline-start
- Overlay: `hsl(0 0% 0% / 0.5)`
- Triggered by hamburger button in top bar
- Swipe-to-dismiss (inline-start direction)
- `aria-modal="true"` when open
---
## 17. Bottom Sheet (Mobile)
### 17.1 Specs
| Property | Value |
|---|---|
| Breakpoint | Appears only below 640px |
| Background | `var(--wq-surface-elevated)` |
| Border-radius | `var(--wq-radius-lg) var(--wq-radius-lg) 0 0` |
| Shadow | `0 -4px 20px hsl(0 0% 0% / 0.15)` |
| Handle | 32×4px rounded bar, centered top, `var(--wq-border)` |
| Overlay | `hsl(0 0% 0% / 0.5)` |
| Z-index | `150` |
| Max-height | `85vh` |
| Padding | 16px, 24px top (below handle) |
### 17.2 Snap Points
| Point | Height | Use Case |
|---|---|---|
| **Peek** | 30vh | Quick actions, task options menu |
| **Half** | 50vh | Forms, filters |
| **Full** | 85vh | Complex content, long lists |
### 17.3 States
| State | Behavior |
|---|---|
| **Opening** | Slide up from bottom, 250ms `ease-out` |
| **Dragging** | Follows finger, velocity-based snap on release |
| **Snapped** | Settled at snap point |
| **Closing** | Slide down + overlay fade, 200ms |
| **Scrolling** | Internal scroll activates only when sheet is at max snap point and content overflows |
### 17.4 Variants
| Variant | Content |
|---|---|
| **Action sheet** | List of action buttons (Add task, Edit, Delete…) |
| **Form sheet** | Input fields for quick task creation |
| **Detail sheet** | Task or insight detail view |
| **Filter sheet** | Filter controls for list/table views |
### 17.5 Accessibility
- `role="dialog"` + `aria-modal="true"`
- `aria-label` describes purpose
- Focus trapped while open
- `Escape` closes
- Handle: `role="separator"` (visual only, not interactive via keyboard)
- Drag gesture has button alternative: explicit close button in header
### 17.6 Markup
```html
<div class="waqqit-tabs" data-waqqit-tabs>
  <div role="tablist" aria-label="Settings sections" class="waqqit-tabs__list">
    <button role="tab" aria-selected="true" aria-controls="panel-general"
            id="tab-general" class="waqqit-tabs__tab is-active">
      General
    </button>
    <button role="tab" aria-selected="false" aria-controls="panel-prayer"
            id="tab-prayer" class="waqqit-tabs__tab" tabindex="-1">
      Prayer Times
    </button>
  </div>
  <div role="tabpanel" id="panel-general" aria-labelledby="tab-general"
       class="waqqit-tabs__panel">
    <!-- Tab content -->
<div class="wq-overlay" aria-hidden="true"></div>
<div class="wq-sheet" role="dialog" aria-modal="true" aria-label="Task options"
     data-snap="peek">
  <div class="wq-sheet__handle" aria-hidden="true"></div>
  <header class="wq-sheet__header">
    <h2 class="wq-sheet__title">Task Options</h2>
    <button class="wq-btn wq-btn--icon wq-btn--ghost" aria-label="Close">✕</button>
  </header>
  <div class="wq-sheet__body">
    <!-- content -->
  </div>
</div>
```
---
## 11. Sidebar / Navigation
### 11.1 Web (Bricks Pages) — Top Nav
Waqqit uses **top navigation** on Bricks pages (not a sidebar), because shortcodes render inside Bricks layouts:
| Property | Value |
|---|---|
| Height | 56px |
| Background | `--color-neutral-0` |
| Shadow | `--shadow-xs` |
| Padding inline | `--space-4` (mobile), `--space-8` (desktop) |
| Logo max height | 32px |
| Nav item gap | 24px |
| Nav item font | `--text-sm` (14px), `--font-medium` |
| Active indicator | `2px solid --color-primary-500` at `block-end` |
Mobile (< 768px): Hamburger menu → full-screen overlay or side-drawer (240px wide).
### 11.2 wp-admin Sidebar
Uses WordPress native admin menu. Waqqit adds its menu items:
| Menu Item | Icon | Submenu Items |
## 18. Empty States
Every data-driven component must have an empty state.
### 18.1 Pattern
```
┌─────────────────────────────────────┐
│                                     │
│        [illustration / icon]        │  ← 64px icon or 120px illustration
│                                     │
│       Primary empty message         │  ← 16px, --wq-text, font-weight: 500
│     Secondary helpful context       │  ← 14px, --wq-text-secondary
│                                     │
│        [ Action Button ]            │  ← Primary or ghost button
│                                     │
└─────────────────────────────────────┘
```
### 18.2 Messages by Context
| Context | Primary | Secondary | Action |
|---|---|---|---|
| **Timeline (no tasks)** | No tasks today | Add tasks or choose a template to get started | + Add task |
| **Templates (none)** | No templates yet | Templates help you set up your day in one tap | Browse templates |
| **Insights (no data)** | No insights yet | Complete a few days of tasks to unlock your stats | Go to today |
| **Search (no results)** | No results found | Try a different search term | Clear search |
| **Table (no rows)** | Nothing here | — | — |
| **Chart (no data)** | Not enough data | Check back after a few days of tracking | — |
| **Task list (all done)** | All done! 🎉 | You've completed everything for this period | — |
---
## 19. Bricks Implementation Notes
### 19.1 Component → Bricks Element Mapping
| Waqqit Component | Bricks Element | Enhancement |
|---|---|---|
| Waqqit | 🕌 (custom SVG) | My Day, Tasks, Templates, Settings |
| My Day | — | (links to Bricks front-end page) |
| Tasks | — | All Tasks |
| Templates | — | All Templates, Add New |
| Settings | — | General, Prayer Times, Integrations |
### 11.3 Implementation
```php
// WordPress admin menu registration
add_menu_page(
    'Waqqit',
    'Waqqit',
    'read',                    // All logged-in users
    'waqqit',
    'waqqit_admin_dashboard',
    'dashicons-clock',         // Or custom SVG
    25
);
add_submenu_page('waqqit', 'Tasks', 'Tasks', 'read', 'waqqit-tasks', 'waqqit_admin_tasks');
add_submenu_page('waqqit', 'Templates', 'Templates', 'read', 'waqqit-templates', 'waqqit_admin_templates');
add_submenu_page('waqqit', 'Settings', 'Settings', 'manage_options', 'waqqit-settings', 'waqqit_admin_settings');
```
---
## 12. Skeleton Loading
### 12.1 Skeleton Primitives
| Shape | Dimensions | Radius | Animation |
|---|---|---|---|
| Text line | `100% × 16px` | `--radius-sm` | Pulse (opacity 0.4 → 1.0, 1.5s) |
| Text line (short) | `60% × 16px` | `--radius-sm` | Pulse |
| Heading | `40% × 24px` | `--radius-sm` | Pulse |
| Circle (avatar) | `40px × 40px` | `--radius-full` | Pulse |
| Rect (card) | `100% × var` | `--radius-md` | Pulse |
| Badge | `48px × 20px` | `--radius-2xl` | Pulse |
### 12.2 Skeleton Color
| Theme | Background | Animation Peak |
|---|---|---|
| Light | `--color-neutral-200` | `--color-neutral-100` |
| Dark | `--color-neutral-700` | `--color-neutral-600` |
### 12.3 Timeline Skeleton
```
┌──────────────────────────────────────┐
│ ▓▓▓▓▓▓ 16px   ▓▓▓▓ 12px            │  ← Date header skeleton
├──────────────────────────────────────┤
│ █ 40px │ ▓▓▓▓▓▓▓▓ 16px  ▓▓▓ 12px  │  ← Prayer block skeleton
│        │ ▓▓▓▓▓▓▓▓▓▓▓▓▓▓ 14px      │
├──────────────────────────────────────┤
│ █ 40px │ ▓▓▓▓▓▓▓▓▓▓ 16px  ▓▓ 12px │  ← Task block skeleton
│        │ ▓▓▓▓▓▓▓▓ 14px             │
├──────────────────────────────────────┤
│ █ 40px │ ▓▓▓▓▓▓▓▓▓ 16px           │  ← Task block skeleton
│        │ ▓▓▓▓▓ 14px                │
└──────────────────────────────────────┘
```
Repeat 5 blocks. `aria-busy="true"` on container. `aria-label="Loading schedule"`.
### 12.4 Implementation
```html
<div class="waqqit-skeleton-timeline" aria-busy="true" aria-label="Loading schedule">
  <div class="waqqit-skeleton waqqit-skeleton--heading" style="width:40%"></div>
  <div class="waqqit-skeleton-block">
    <div class="waqqit-skeleton waqqit-skeleton--circle"></div>
    <div class="waqqit-skeleton-block__lines">
      <div class="waqqit-skeleton waqqit-skeleton--text" style="width:70%"></div>
      <div class="waqqit-skeleton waqqit-skeleton--text" style="width:50%"></div>
    </div>
  </div>
  <!-- Repeat -->
</div>
```
```css
.waqqit-skeleton {
  background: hsl(210 16% 90%);
  border-radius: var(--radius-sm);
  animation: waqqit-pulse 1.5s ease-in-out infinite;
}
@keyframes waqqit-pulse {
  0%, 100% { opacity: 0.4; }
  50% { opacity: 1; }
}
```
---
## 13. Admin Page Layouts
### 13.1 Settings Page (wp-admin)
**Route:** `admin.php?page=waqqit-settings`  
**Capability:** `manage_options` (admin only)
```
┌─────────────────────────────────────────────────────────────────┐
│ WordPress Admin Header                                          │
├──────┬──────────────────────────────────────────────────────────┤
│      │                                                          │
│  WP  │  ┌─ Waqqit Settings ──────────────────────────────────┐ │
│ Admin│  │                                                     │ │
│ Menu │  │  [ General ] [ Prayer Times ] [ Integrations ]      │ │  ← Tabs (§10)
│      │  │                                                     │ │
│      │  │  ┌─ General Settings ────────────────────────────┐  │ │
│      │  │  │                                               │  │ │
│      │  │  │  Default City          [____________ ▼]       │  │ │  ← Select (§3)
│      │  │  │  Default Country       [____________ ▼]       │  │ │
│      │  │  │  Calculation Method    [____________ ▼]       │  │ │
│      │  │  │  Time Format           ○ 12h  ● 24h          │  │ │  ← Radio group
│      │  │  │  Language              [____________ ▼]       │  │ │
│      │  │  │                                               │  │ │
│      │  │  └───────────────────────────────────────────────┘  │ │
│      │  │                                                     │ │
│      │  │  ┌─ Schedule Defaults ───────────────────────────┐  │ │
│      │  │  │                                               │  │ │
│      │  │  │  Default Sleep Time    [  22:30  ]            │  │ │  ← Time input (§2)
│      │  │  │  Default Wake Time     [  05:00  ]            │  │ │
│      │  │  │  Buffer Minutes        [  15     ]            │  │ │  ← Number input
│      │  │  │  Auto-refresh          [  toggle  ]           │  │ │  ← Toggle (§5)
│      │  │  │                                               │  │ │
│      │  │  └───────────────────────────────────────────────┘  │ │
│      │  │                                                     │ │
│      │  │                              [ Save Settings ]      │ │  ← Primary button (§1)
│      │  │                                                     │ │
│      │  └─────────────────────────────────────────────────────┘ │
│      │                                                          │
└──────┴──────────────────────────────────────────────────────────┘
```
**Save behavior:**
1. Button shows loading spinner.
2. POST to WP REST API or `admin-post.php`.
3. Success → green toast "Settings saved".
4. Error → red toast with error message + field highlighting.
### 13.2 Tasks List Page (wp-admin)
**Route:** `admin.php?page=waqqit-tasks`  
**Capability:** `read` (all logged-in users)
```
┌─────────────────────────────────────────────────────────────────┐
│ WordPress Admin Header                                          │
├──────┬──────────────────────────────────────────────────────────┤
│      │                                                          │
│  WP  │  ┌─ Your Tasks ──────────────────────────────────────┐  │
│ Admin│  │                                                     │ │
│ Menu │  │  [ + Add Task ]              Search: [________🔍]  │ │
│      │  │                                                     │ │
│      │  │  ┌──────────────────────────────────────────────┐   │ │
│      │  │  │ ☐ │ Task          │ Duration │ Priority │ ⋮  │   │ │  ← Table (§6)
│      │  │  ├───┼───────────────┼──────────┼──────────┼────┤   │ │
│      │  │  │ ☐ │ Read Quran    │ 30 min   │ P1       │ ⋮  │   │ │
│      │  │  │ ☐ │ Exercise      │ 45 min   │ P2       │ ⋮  │   │ │
│      │  │  │ ☐ │ Study Arabic  │ 60 min   │ P1       │ ⋮  │   │ │
│      │  │  │ ☐ │ Review notes  │ 20 min   │ P3       │ ⋮  │   │ │
│      │  │  └──────────────────────────────────────────────┘   │ │
│      │  │                                                     │ │
│      │  │  Showing 4 of 4 tasks              [ ← 1 → ]       │ │  ← Pagination
│      │  │                                                     │ │
│      │  └─────────────────────────────────────────────────────┘ │
│      │                                                          │
└──────┴──────────────────────────────────────────────────────────┘
```
**Row action menu (⋮):**
- Edit → opens modal (§8)
- Duplicate
- Delete → confirmation dialog (§8.6)
**Empty state (no tasks):**
```
┌──────────────────────────────────────────┐
│                                          │
│        [clipboard illustration]          │
│                                          │
│         No tasks yet                     │
│   Add tasks to build your daily plan.    │
│                                          │
│           [ + Add Task ]                 │
│                                          │
└──────────────────────────────────────────┘
```
### 13.3 Template CRUD Page (wp-admin)
**Route:** `admin.php?page=waqqit-templates`  
**Capability:** `read` (all logged-in users)
#### Template List View
```
┌──────────────────────────────────────────────────────────────────┐
│                                                                  │
│  ┌─ Your Templates ─────────────────────────────────────────┐   │
│  │                                                           │   │
│  │  [ + Create Template ]                                    │   │
│  │                                                           │   │
│  │  ┌─────────────────────┐  ┌─────────────────────┐        │   │
│  │  │ ★ Weekday Routine   │  │   Weekend Light      │        │   │  ← Elevated cards (§7.1)
│  │  │                     │  │                       │        │   │
│  │  │ 5 tasks · 3h 15m    │  │ 3 tasks · 1h 45m     │        │   │
│  │  │                     │  │                       │        │   │
│  │  │ Read Quran (30m)    │  │ Exercise (45m)        │        │   │
│  │  │ Exercise (45m)      │  │ Family time (60m)     │        │   │
│  │  │ Study Arabic (60m)  │  │                       │        │   │
│  │  │ +2 more             │  │                       │        │   │
│  │  │                     │  │                       │        │   │
│  │  │ [Use Today] [Edit]  │  │ [Use Today] [Edit]   │        │   │
│  │  └─────────────────────┘  └─────────────────────┘        │   │
│  │                                                           │   │
│  └───────────────────────────────────────────────────────────┘   │
│                                                                  │
└──────────────────────────────────────────────────────────────────┘
```
- **★ star** = default template. One per user.
- **"Use Today"** = calls `POST /generate` with this template's tasks.
- Grid: 2 columns on desktop, 1 column on mobile.
#### Template Edit View (Modal or Inline)
**MVP:** Modal dialog (§8, `md` size).  
**Later:** Dedicated page with drag-and-drop task reordering.
```
┌─────────────────────────────────────────────────┐
│  Edit Template                              ✕   │
├─────────────────────────────────────────────────┤
│                                                  │
│  Template Name    [ Weekday Routine        ]     │
│  Set as default   [ toggle ]                     │
│                                                  │
│  ┌─ Tasks ─────────────────────────────────┐     │
│  │ ≡  Read Quran     30 min   P1    [🗑]  │     │  ← Draggable rows (later)
│  │ ≡  Exercise       45 min   P2    [🗑]  │     │
│  │ ≡  Study Arabic   60 min   P1    [🗑]  │     │
│  │                                         │     │
│  │ [ + Add Task to Template ]              │     │
│  └─────────────────────────────────────────┘     │
│                                                  │
│  Total: 3 tasks · 2h 15m                        │
│                                                  │
│                     [ Cancel ]  [ Save Template ] │
└─────────────────────────────────────────────────┘
```
**Empty template:**
```
┌─────────────────────────────────────────┐
│                                         │
│     This template has no tasks yet.     │
│     Add tasks to get started.           │
│                                         │
│     [ + Add Task to Template ]          │
│                                         │
└─────────────────────────────────────────┘
```
---
## 14. Bricks Pages
### 14.1 My Day Page (Bricks + Shortcode)
**Bricks page structure:**
```
┌─ Bricks Page: /my-day ──────────────────────────────────────────┐
│                                                                  │
│  ┌─ Bricks Section: Header ──────────────────────────────────┐  │
│  │  [waqqit_nav]                                              │  │  ← Shortcode: top nav
│  └────────────────────────────────────────────────────────────┘  │
│                                                                  │
│  ┌─ Bricks Section: Hero ────────────────────────────────────┐  │
│  │  [waqqit_myday_header]                                     │  │  ← Shortcode: date, greeting
│  └────────────────────────────────────────────────────────────┘  │
│                                                                  │
│  ┌─ Bricks Section: Main Content ────────────────────────────┐  │
│  │  [waqqit_myday]                                            │  │  ← Shortcode: full timeline
│  └────────────────────────────────────────────────────────────┘  │
│                                                                  │
│  ┌─ Bricks Section: Footer ──────────────────────────────────┐  │
│  │  [waqqit_footer]                                           │  │  ← Shortcode: footer
│  └────────────────────────────────────────────────────────────┘  │
│                                                                  │
└──────────────────────────────────────────────────────────────────┘
```
### 14.2 My Day Header Shortcode
```
┌──────────────────────────────────────────────────────────────┐
│                                                              │
│  Good morning, Ahmad                                         │  ← --text-2xl, greeting based on time
│  Saturday, 8 March 2026 · Riyadh                            │  ← --text-sm, --color-neutral-500
│                                                              │
│  [  ← Prev  ]  [  Today  ]  [  Next →  ]     [ 🔄 Refresh] │  ← Date nav + refresh
│                                                              │
└──────────────────────────────────────────────────────────────┘
```
### 14.3 Timeline Shortcode
```
┌──────────────────────────────────────────────────────────────┐
│                                                              │
│  NOW ─ ─ ─ ─ ─ ─ ─ ─ ─ ─ ─ ─ ─ ─ ─ ─ ─ ─ ─ ─ 09:47      │  ← Current time indicator
│                                                              │
│  ┌─ 🕌 Fajr ──────────────────────── 05:10 – 05:25 ──────┐ │  ← Prayer card (§7.3)
│  │  Adhan → Prayer → Adhkar                                │ │
│  └─────────────────────────────────────────────────────────┘ │
│                                                              │
│  ┌─ ✅ Read Quran ────────────────── 05:25 – 05:55 ──────┐  │  ← Task card
│  │  30 min · P1                            [ ○ Done ]      │  │  ← Toggle button
│  └─────────────────────────────────────────────────────────┘ │
│                                                              │
│  ┌─ ☕ Break ──────────────────────── 05:55 – 06:10 ──────┐ │  ← Break card
│  │  15 min                                                  │ │
│  └─────────────────────────────────────────────────────────┘ │
│                                                              │
│  ┌─ ✅ Exercise ──────────────────── 06:10 – 06:55 ──────┐  │  ← Task card
│  │  45 min · P2                            [ ● Done ]      │  │  ← Completed state
│  └─────────────────────────────────────────────────────────┘ │
│                                                              │
│  ⋮ (more blocks)                                             │
│                                                              │
│  ┌─ 🕌 Dhuhr ─────────────────────── 12:10 – 12:25 ─────┐  │
│  │  Adhan → Prayer → Adhkar                                │ │
│  └─────────────────────────────────────────────────────────┘ │
│                                                              │
│  ⋮                                                           │
│                                                              │
│  ┌─ 🌙 Sleep ─────────────────────── 22:30 → ────────────┐  │  ← Sleep block
│  │  Wind-down and rest                                      │ │
│  └─────────────────────────────────────────────────────────┘ │
│                                                              │
└──────────────────────────────────────────────────────────────┘
```
### 14.4 Empty State (No Schedule)
```
┌──────────────────────────────────────────────────────────────┐
│                                                              │
│              [illustration: empty calendar]                   │
│                                                              │
│              No schedule for today                            │  ← --text-xl
│     Generate a schedule to plan your day around prayers.     │  ← --text-sm, --color-neutral-500
│                                                              │
│              [ Generate Schedule ]                            │  ← primary button, lg
│                                                              │
│   ── or ──                                                   │
│                                                              │
│   Use a template:                                            │
│   ┌─────────────┐  ┌─────────────┐                          │
│   │ Weekday ★   │  │ Weekend     │                          │  ← Compact template cards
│   │ 5 tasks     │  │ 3 tasks     │                          │
│   └─────────────┘  └─────────────┘                          │
│                                                              │
└──────────────────────────────────────────────────────────────┘
```
### 14.5 Error State (API Failure)
```
┌──────────────────────────────────────────────────────────────┐
│                                                              │
│        [illustration: broken connection]                      │
│                                                              │
│        Something went wrong                                  │  ← --text-xl
│   We couldn't load your schedule. Please try again.          │  ← --text-sm
│                                                              │
│        [ Retry ]                                             │  ← primary button
│                                                              │
│   Error: 500 — Internal server error                         │  ← --text-xs, --color-neutral-400
│                                                              │
└──────────────────────────────────────────────────────────────┘
```
---
## 15. Mobile-Friendly Patterns (Conceptual)
These patterns are for the **Flutter mobile app** (future). They are documented here to ensure design consistency.
### 15.1 Bottom Navigation Bar
| Property | Value |
|---|---|
| Height | 56px (+ safe area inset) |
| Background | `--color-neutral-0` (light), `--color-neutral-800` (dark) |
| Shadow | `--shadow-sm` (inverted, above bar) |
| Items | 4 max: My Day, Tasks, Templates, Settings |
| Icon size | 24px |
| Label size | 12px |
| Active color | `--color-primary-500` |
| Inactive color | `--color-neutral-400` |
```
┌──────────────────────────────────────────────────┐
│  🕐 My Day  │  ✅ Tasks  │  📋 Templates │  ⚙️  │
│   (active)  │            │               │ More  │
└──────────────────────────────────────────────────┘
```
### 15.2 Tab Bar (Within Page)
Used for filtering or section switching within a single screen (e.g., Task list → All / Today / Upcoming).
| Property | Value |
|---|---|
| Style | Scrollable pill tabs (not underline) |
| Pill height | 32px |
| Pill padding inline | 16px |
| Active pill bg | `--color-primary-500` |
| Active pill text | `--color-neutral-0` |
| Inactive pill bg | `--color-neutral-100` |
| Inactive pill text | `--color-neutral-600` |
| Gap | 8px |
```
┌──────────────────────────────────────────────────┐
│  [ All ]  ( Today )  ( Upcoming )  ( Completed ) │
│  active                                  → scroll│
└──────────────────────────────────────────────────┘
```
### 15.3 Bottom Sheet
Used for task actions, quick-add forms, and confirmations on mobile.
| Property | Value |
|---|---|
| Corner radius | `--radius-xl` (16px) top corners only |
| Handle bar | 32px × 4px, centered, `--color-neutral-300`, `--radius-full` |
| Max height | 90vh |
| Snap points | 40vh (peek), 70vh (half), 90vh (full) |
| Overlay | `hsl(0 0% 0% / 0.3)` |
| Padding | 16px inline, 12px block-start (below handle) |
| Animation | Spring curve, 300ms |
```
┌──────────────────────────────────────────────────┐
│              ──────── (handle)                    │
│                                                  │
│  Task Actions                                    │
│                                                  │
│  ┌──────────────────────────────────────────┐    │
│  │  ✏️  Edit Task                           │    │
│  ├──────────────────────────────────────────┤    │
│  │  📋  Duplicate                           │    │
│  ├──────────────────────────────────────────┤    │
│  │  ⏰  Set Reminder                        │    │
│  ├──────────────────────────────────────────┤    │
│  │  🗑  Delete Task                         │    │  ← --color-danger-500
│  └──────────────────────────────────────────┘    │
│                                                  │
│  [ Cancel ]                                      │
│                                                  │
└──────────────────────────────────────────────────┘
```
### 15.4 Pull-to-Refresh
| Property | Value |
|---|---|
| Trigger distance | 80px pull |
| Indicator | Circular spinner, 24px, `--color-primary-500` |
| Haptic | Light impact on trigger threshold |
| Timeout | 10 seconds max |
---
## 16. Bricks-Friendly Mapping Summary
| Screen | Rendering | Location | Shortcode |
|---|---|---|---|
| My Day (timeline) | Bricks page + shortcode | `/my-day` | `[waqqit_myday]` |
| My Day header | Bricks page + shortcode | `/my-day` | `[waqqit_myday_header]` |
| Onboarding | Bricks page + shortcode | `/get-started` | `[waqqit_onboarding]` |
| Task list (admin) | wp-admin PHP | `admin.php?page=waqqit-tasks` | N/A |
| Task add/edit | wp-admin modal | Modal on tasks page | N/A |
| Template list (admin) | wp-admin PHP | `admin.php?page=waqqit-templates` | N/A |
| Template edit (admin) | wp-admin modal (MVP) / page (later) | Modal or `admin.php?page=waqqit-template-edit&id=X` | N/A |
| Settings | wp-admin PHP | `admin.php?page=waqqit-settings` | N/A |
| Top navigation | Bricks shortcode | All front-end pages | `[waqqit_nav]` |
| Footer | Bricks shortcode | All front-end pages | `[waqqit_footer]` |
---
## 17. Acceptance Criteria
All components in this inventory **must be implementable in WordPress + Bricks Builder without a frontend JS framework**.
### 17.1 Technical Constraints
| # | Constraint | Verified By |
|---|---|---|
| 1 | Every component renders from PHP template + vanilla CSS + vanilla JS (ES2020) | Code review |
| 2 | No React, Vue, Angular, Svelte, or Alpine.js in runtime | `grep` check on enqueued scripts |
| 3 | JS is progressive enhancement only — all content readable without JS | Disable JS, verify content visible |
| 4 | All CSS uses logical properties (`margin-inline-start` not `margin-left`) | CSS lint rule |
| 5 | All interactive elements keyboard-accessible | Manual keyboard walkthrough |
| 6 | All ARIA attributes present per §6.3 of design system | aXe / Lighthouse audit |
| 7 | All color pairings meet WCAG AA (4.5:1 normal, 3:1 large) | Contrast checker |
| 8 | Skeleton loading displays within 100ms of page load, replaced when data arrives | Network throttle test |
| 9 | Modals use native `<dialog>` element with JS polyfill for older browsers | Browser matrix test |
| 10 | Toast container uses `aria-live="polite"` (or `assertive` for errors) | Screen reader test |
### 17.2 Browser Support
| Browser | Version |
|---|---|
| Chrome | Last 2 major |
| Firefox | Last 2 major |
| Safari | Last 2 major |
| Edge | Last 2 major |
| Samsung Internet | Last 2 major |
| iOS Safari | 15+ |
### 17.3 Performance Budgets
| Metric | Target |
|---|---|
| CSS bundle (Waqqit) | < 30 KB gzipped |
| JS bundle (Waqqit) | < 20 KB gzipped |
| LCP (My Day page) | < 2.5s on 3G |
| FID | < 100ms |
| CLS | < 0.1 |
| Skeleton → real content | < 500ms on broadband |
### 17.4 Component Checklist
| Component | Sizes | States | RTL | Keyboard | ARIA | Skeleton | Empty State |
|---|---|---|---|---|---|---|---|
| Button | ✅ xs–xl | ✅ 6 states | ✅ icon mirrors | ✅ Enter/Space | ✅ aria-label (icon-only) | N/A | N/A |
| Input | ✅ sm–lg | ✅ 7 states | ✅ logical props | ✅ Tab | ✅ aria-invalid, describedby | N/A | N/A |
| Select | ✅ sm–lg | ✅ 5 states | ✅ logical + chevron | ✅ Arrow keys | ✅ listbox, option | N/A | N/A |
| Date Picker | ✅ single | ✅ 5 cell states | ✅ arrow swap | ✅ Arrow/Enter/Esc | ✅ grid, gridcell | N/A | N/A |
| Toggle | ✅ sm–md | ✅ 5 states | ✅ thumb direction | ✅ Enter/Space | ✅ role=switch | N/A | N/A |
| Table | ✅ 3 densities | ✅ 4 row states | ✅ cell alignment | ✅ Tab through cells | ✅ scope=col | ✅ rows | ✅ clipboard |
| Card | ✅ 3 variants | ✅ 5 states | ✅ accent border | ✅ (if clickable) | ✅ article (timeline) | ✅ block | N/A |
| Modal | ✅ sm–lg | ✅ 3 states | ✅ close position | ✅ Tab trap, Esc | ✅ dialog, modal | N/A | N/A |
| Toast | ✅ single | ✅ 4 variants | ✅ position + border | ✅ dismiss button | ✅ live region | N/A | N/A |
| Tabs | ✅ sm–md | ✅ 4 states | ✅ arrow swap | ✅ Arrow/Home/End | ✅ tablist, tab, tabpanel | N/A | N/A |
| Sidebar/Nav | ✅ defined | ✅ active state | ✅ logical props | ✅ Tab + Enter | ✅ navigation | N/A | N/A |
| Skeleton | ✅ 6 shapes | N/A | ✅ logical props | N/A | ✅ aria-busy | N/A | N/A |
---
*End of Waqqit UI Component Inventory*
| Button | Bricks Button | Custom classes + `wq-btn` stylesheet |
| Input / Select | Bricks Form fields | Custom styling via `wq-input` classes |
| Card | Bricks `div` + Nestable | CSS classes for variant |
| Table | Bricks Code block or shortcode | `[waqqit_admin_table]` for dynamic data |
| Timeline | Shortcode | `[waqqit_timeline]` — fully dynamic |
| Modal | Bricks Popup (native) | Triggered via interaction, custom body via shortcode |
| Toast | JS-rendered (no Bricks) | Injected via `wp_footer` action |
| Tabs | Bricks Tabs element | Custom styling override |
| Sidebar | Bricks Template (Header) | Fixed position, custom nav items |
| Bottom Sheet | JS-rendered (no Bricks) | CSS + Alpine.js for gesture handling |
| Chart | Shortcode + Chart.js | `[waqqit_chart type="bar" data="weekly"]` |
### 19.2 CSS Architecture
```
waqqit-plugin/
├── assets/
│   ├── css/
│   │   ├── tokens.css          ← Design tokens (custom properties)
│   │   ├── components/
│   │   │   ├── button.css
│   │   │   ├── input.css
│   │   │   ├── select.css
│   │   │   ├── card.css
│   │   │   ├── table.css
│   │   │   ├── timeline.css
│   │   │   ├── modal.css
│   │   │   ├── toast.css
│   │   │   ├── tabs.css
│   │   │   ├── sidebar.css
│   │   │   ├── sheet.css
│   │   │   ├── chart.css
│   │   │   ├── banner.css
│   │   │   └── empty-state.css
│   │   └── main.css            ← Imports all above
│   └── js/
│       ├── alpine-init.js      ← Alpine.js component registrations
│       ├── toast.js
│       ├── sheet.js
│       └── charts.js
```
### 19.3 Naming Convention
All Waqqit classes use the `.wq-` prefix to avoid collisions with Bricks or theme styles.
```
.wq-{component}                    → block
.wq-{component}__{element}         → element
.wq-{component}--{modifier}        → modifier
[data-state="{state}"]             → state (JS-controlled)
.is-{state}                        → transient state (loading, open)
```
### 19.4 Dark Mode
- Class-based: `.wq-dark` on `<body>` or wrapper element
- All color tokens have dark overrides in `tokens.css`
- Respects `prefers-color-scheme` as default, with manual toggle stored in `localStorage`
### 19.5 RTL
- All components use CSS Logical Properties
- Directional icons auto-flip via `[dir="rtl"] .wq-icon--directional { transform: scaleX(-1) }`
- No `left`/`right` in CSS — exclusively `inline-start`/`inline-end`, `block-start`/`block-end`
---
*End of Component Library Inventory — Waqqit v2.0*
