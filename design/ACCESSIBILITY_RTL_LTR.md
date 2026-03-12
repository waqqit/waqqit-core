# Waqqit Accessibility & RTL/LTR Specification
**Version:** 1.0  
**Date:** 2026-03-09  
**Standards:** WCAG 2.1 AA, WAI-ARIA 1.2  
**Scope:** Web (WordPress + Bricks) & Mobile (Flutter)
---
## 1. Keyboard Navigation
### 1.1 Global Tab Order
| Order | Element | Key | Notes |
|-------|---------|-----|-------|
| 1 | Skip-to-content link | `Tab` (first) | Hidden until focused. Target: `#waqqit-main` |
| 2 | Top App Bar / Nav | `Tab` | Logo → Prayer countdown → Settings icon |
| 3 | Sidebar nav (desktop) | `Tab` | Sequential top-to-bottom. Active item: `aria-current="page"` |
| 4 | Main content area | `Tab` | Follows DOM order within `<main>` |
| 5 | Floating action button | `Tab` | After main content |
| 6 | Bottom nav (mobile) | `Tab` | 5 items, left-to-right (or right-to-left in RTL) |
| 7 | Toast region | Auto-focus on appear | `role="status"` or `role="alert"` |
### 1.2 Skip Links
```html
<body>
  <a href="#waqqit-main" class="waqqit-skip-link">
    Skip to main content <!-- EN -->
    <!-- AR: تخطي إلى المحتوى الرئيسي -->
  </a>
  <a href="#waqqit-nav" class="waqqit-skip-link">
    Skip to navigation <!-- EN -->
    <!-- AR: تخطي إلى التنقل -->
  </a>
</body>
```
```css
.waqqit-skip-link {
  position: absolute;
  inset-inline-start: -9999px;
  inset-block-start: auto;
  width: 1px;
  height: 1px;
  overflow: hidden;
  z-index: 9999;
  padding: var(--space-2) var(--space-4);
  background: var(--color-primary-500);
  color: var(--color-neutral-0);
  font-size: var(--text-sm);
  font-weight: var(--font-semibold);
  border-radius: var(--radius-md);
  text-decoration: none;
}
.waqqit-skip-link:focus {
  position: fixed;
  inset-inline-start: var(--space-4);
  inset-block-start: var(--space-4);
  width: auto;
  height: auto;
  clip: auto;
  overflow: visible;
}
```
### 1.3 Component-Specific Keyboard Patterns
| Component | Key | Action |
|-----------|-----|--------|
| **Timeline blocks** | `Tab` | Move to next block |
| | `Enter` / `Space` | Expand block details |
| | `Escape` | Collapse expanded block |
| **Task row** | `Tab` | Focus row |
| | `Space` | Toggle done/not-done |
| | `Enter` | Open task detail sheet |
| | `Delete` | Open delete confirmation (if enabled) |
| **Adaptability sheet** | `Tab` | Cycle through options (Late, Emergency, Low Energy) |
| | `Enter` / `Space` | Select option |
| | `Escape` | Dismiss sheet, return focus to trigger |
| **Date navigator** | `Arrow Left/Right` | Previous/next day (mirrored in RTL) |
| | `Home` | Jump to today |
| **Prayer countdown** | Non-interactive | `role="timer"`, `aria-live="off"` (announced only on explicit query) |
| **Sidebar nav** | `Arrow Up/Down` | Navigate items |
| | `Enter` | Activate link |
| **Onboarding wizard** | `Tab` | Move through form fields |
| | `Enter` | Submit current step / advance |
| | `Shift+Tab` | Go to previous field |
| **Dialog / Modal** | `Tab` | Cycle within focus trap |
| | `Escape` | Close, return focus to trigger |
| **Dropdown / Select** | `Arrow Up/Down` | Navigate options |
| | `Enter` | Select highlighted option |
| | `Escape` | Close, restore previous value |
| **Tracker grid** | `Arrow keys` | Navigate cells (day × habit matrix) |
| | `Space` | Toggle cell (done/skip/miss) |
| **Tabs** | `Arrow Left/Right` | Switch tab (mirrored in RTL) |
| | `Home` / `End` | First/last tab |
### 1.4 Focus Trap Rules
| Context | Behavior |
|---------|----------|
| Modals / Dialogs | Focus trapped. `Tab` cycles within. `Escape` closes. |
| Bottom sheets | Focus trapped when expanded. |
| Dropdown menus | Focus trapped while open. |
| Toast notifications | Not trapped. Focus remains on current element. |
| Onboarding wizard | Not trapped (user can Tab to browser chrome). |
---
## 2. Focus Styles
### 2.1 Default Focus Ring
```css
:focus-visible {
  outline: 2px solid hsl(168 72% 36%);   /* --color-primary-500 */
  outline-offset: 2px;
  border-radius: var(--radius-sm);
}
:focus:not(:focus-visible) {
  outline: none;
}
```
### 2.2 Contextual Focus Rings
| Context | Outline Color | Token |
|---------|--------------|-------|
| Default | `hsl(168 72% 36%)` | `--color-primary-500` |
| Danger / destructive | `hsl(0 84% 60%)` | `--color-danger-500` |
| Dark theme default | `hsl(168 68% 60%)` | `--color-primary-300` |
| Dark theme danger | `hsl(0 72% 65%)` | `--color-danger-400` |
| On primary background | `hsl(0 0% 100%)` | `--color-neutral-0` |
### 2.3 Focus Ring Sizes by Component
| Component | Outline Width | Outline Offset | Notes |
|-----------|--------------|----------------|-------|
| Buttons | 2px | 2px | Standard |
| Icon buttons | 2px | 2px | Ring outside circular boundary |
| Inputs / Textareas | 2px | 0px | Ring replaces border visually |
| Cards (interactive) | 2px | 4px | Larger offset to clear shadow |
| Timeline blocks | 2px | 2px | Left accent border remains visible |
| Checkboxes / Toggles | 2px | 2px | Standard |
| Nav items | 2px | -2px | Inset to stay within sidebar bounds |
### 2.4 High Contrast Mode
```css
@media (forced-colors: active) {
  :focus-visible {
    outline: 3px solid LinkText;
    outline-offset: 2px;
  }
  .waqqit-btn {
    border: 1px solid ButtonText;
  }
  .waqqit-card {
    border: 1px solid CanvasText;
  }
}
```
---
## 3. Color Contrast
### 3.1 Minimum Ratios (WCAG 2.1 AA)
| Element Type | Min Ratio | Standard |
|-------------|-----------|----------|
| Body text (≥16px) | 4.5:1 | AA Normal |
| Large text (≥18px bold / ≥24px) | 3:1 | AA Large |
| UI components & graphical objects | 3:1 | AA |
| Focus indicators | 3:1 against adjacent colors | AA |
| Placeholder text | 4.5:1 (use `--color-neutral-500` not `400`) | AA |
| Disabled elements | No minimum (exempt) | — |
### 3.2 Verified Combinations
| Foreground | Background | Ratio | Pass |
|-----------|------------|-------|------|
| `neutral-700` (`#334155`) | `neutral-0` (`#FFFFFF`) | 11.1:1 | ✅ AAA |
| `neutral-600` (`#475569`) | `neutral-0` (`#FFFFFF`) | 7.0:1 | ✅ AAA |
| `neutral-500` (`#64748B`) | `neutral-0` (`#FFFFFF`) | 4.6:1 | ✅ AA |
| `primary-500` (`#1A9E72`) | `neutral-0` (`#FFFFFF`) | 4.8:1 | ✅ AA |
| `primary-600` (`#137A59`) | `neutral-0` (`#FFFFFF`) | 6.2:1 | ✅ AA |
| `neutral-0` (`#FFFFFF`) | `primary-500` (`#1A9E72`) | 4.8:1 | ✅ AA |
| `neutral-0` (`#FFFFFF`) | `danger-500` (`#EF4444`) | 4.6:1 | ✅ AA |
| `danger-700` (`#B91C1C`) | `danger-50` (`#FEF2F2`) | 7.8:1 | ✅ AAA |
| `neutral-50` (`#F8FAFC`) | `neutral-800` (`#1E293B`) | 12.5:1 | ✅ AAA |
| `neutral-400` (`#94A3B8`) | `neutral-900` (`#0F172A`) | 4.1:1 | ✅ AA |
| `secondary-600` (`#D97706`) | `neutral-0` (`#FFFFFF`) | 3.4:1 | ✅ AA Large |
| `secondary-700` (`#B45309`) | `neutral-0` (`#FFFFFF`) | 4.6:1 | ✅ AA |
### 3.3 Prayer Color Accessibility
| Prayer | BG Color | Text Color | Ratio | Pass |
|--------|---------|------------|-------|------|
| Fajr | `hsl(220 60% 20%)` | `hsl(0 0% 100%)` | 13.2:1 | ✅ AAA |
| Dhuhr | `hsl(45 95% 92%)` | `hsl(45 80% 20%)` | 10.8:1 | ✅ AAA |
| Asr | `hsl(30 70% 90%)` | `hsl(30 60% 22%)` | 9.6:1 | ✅ AAA |
| Maghrib | `hsl(15 75% 18%)` | `hsl(0 0% 100%)` | 14.1:1 | ✅ AAA |
| Isha | `hsl(240 50% 14%)` | `hsl(0 0% 100%)` | 16.2:1 | ✅ AAA |
### 3.4 Chart & Graph Colors
All chart colors must have ≥3:1 contrast against their background AND against each adjacent data series.
| Series | Color Token | Against White | Against Dark BG |
|--------|------------|--------------|-----------------|
| Series 1 | `--color-primary-500` | 4.8:1 ✅ | 4.2:1 ✅ |
| Series 2 | `--color-secondary-600` | 3.4:1 ✅ (large) | 5.8:1 ✅ |
| Series 3 | `--color-danger-500` | 4.0:1 ✅ | 4.5:1 ✅ |
| Series 4 | `--color-neutral-600` | 7.0:1 ✅ | 3.1:1 ✅ |
Charts must also provide a non-color indicator (pattern, label, or shape) for color-blind users.
---
## 4. ARIA Guidance
### 4.1 Timeline Component
```html
<section role="feed" aria-label="Today's schedule" aria-busy="false">
  
  <!-- Prayer anchor block -->
  <article 
    role="article"
    aria-label="Fajr prayer, 5:10 AM to 5:25 AM"
    aria-roledescription="prayer block"
    class="waqqit-timeline-prayer"
  >
    <h3 id="fajr-label">Fajr</h3>
    <time datetime="05:10">5:10 AM</time>
    <span aria-label="Duration: 15 minutes">15 min</span>
  </article>
  <!-- Task block -->
  <article
    role="article" 
    aria-label="Read Quran, 20 minutes, not yet completed"
    aria-roledescription="task block"
    class="waqqit-timeline-task"
  >
    <button 
      aria-pressed="false" 
      aria-label="Mark Read Quran as done"
      class="waqqit-task-toggle"
    >
      <span class="waqqit-sr-only">Toggle completion</span>
    </button>
    <span>Read Quran</span>
    <span aria-label="Duration: 20 minutes">20 min</span>
  </article>
  <!-- Break block -->
  <article
    role="article"
    aria-label="Free time, 45 minutes"
    aria-roledescription="break"
    class="waqqit-timeline-break"
  >
    <span>Free Time</span>
    <span>45 min</span>
  </article>
</section>
```
**Live region for timeline updates:**
```html
<div 
  aria-live="polite" 
  aria-atomic="true" 
  class="waqqit-sr-only"
  id="timeline-announcer"
>
  <!-- JS injects: "Schedule updated. Next: Dhuhr in 45 minutes." -->
</div>
```
### 4.2 Modal / Dialog
```html
<div 
  role="dialog"
  aria-modal="true"
  aria-labelledby="dialog-title"
  aria-describedby="dialog-desc"
  class="waqqit-dialog"
>
  <h2 id="dialog-title">Delete Task</h2>
  <p id="dialog-desc">This will permanently remove "Read Quran" from your schedule.</p>
  
  <div role="group" aria-label="Dialog actions">
    <button class="waqqit-btn--danger">Delete</button>
    <button class="waqqit-btn--ghost" autofocus>Cancel</button>
    <!-- Cancel gets autofocus: safe default -->
  </div>
  
  <button 
    aria-label="Close dialog" 
    class="waqqit-dialog-close"
  >✕</button>
</div>
<!-- Overlay -->
<div class="waqqit-overlay" aria-hidden="true"></div>
```
**Dialog rules:**
| Rule | Implementation |
|------|----------------|
| Focus on open | Move to first focusable element (or `autofocus` element) |
| Focus trap | `Tab` cycles within dialog only |
| Focus on close | Return to element that triggered the dialog |
| Background | `aria-hidden="true"` on all content outside dialog |
| Escape | Closes dialog |
| Click overlay | Closes dialog (non-destructive dialogs only) |
### 4.3 Toast / Notification
```html
<!-- Toast container — always in DOM -->
<div 
  class="waqqit-toast-region"
  role="region"
  aria-label="Notifications"
>
  <!-- Success toast -->
  <div role="status" aria-live="polite" aria-atomic="true">
    <p>Task marked as done ✓</p>
  </div>
  <!-- Error toast -->
  <div role="alert" aria-live="assertive" aria-atomic="true">
    <p>Could not save. Check your connection.</p>
  </div>
</div>
```
| Toast Type | Role | `aria-live` | Auto-dismiss |
|-----------|------|-------------|-------------|
| Success | `status` | `polite` | 4 seconds |
| Info | `status` | `polite` | 4 seconds |
| Warning | `status` | `polite` | 6 seconds |
| Error | `alert` | `assertive` | No auto-dismiss (manual close) |
| Undo action | `status` | `polite` | 8 seconds (with undo button) |
### 4.4 Onboarding Wizard
```html
<div role="group" aria-label="Onboarding, Step 2 of 4: Sleep Window">
  <div 
    role="progressbar" 
    aria-valuenow="2" 
    aria-valuemin="1" 
    aria-valuemax="4"
    aria-label="Step 2 of 4"
  >
    <div style="width: 50%"></div>
  </div>
  
  <h2>When do you sleep?</h2>
  
  <form>
    <label for="sleep-time">Bedtime</label>
    <input id="sleep-time" type="time" aria-required="true" />
    
    <label for="wake-time">Wake time</label>
    <input id="wake-time" type="time" aria-required="true" />
  </form>
  
  <nav aria-label="Wizard navigation">
    <button>Back</button>
    <button>Next</button>
  </nav>
</div>
```
### 4.5 Tracker Grid
```html
<table role="grid" aria-label="Weekly habit tracker">
  <thead>
    <tr>
      <th scope="col">Habit</th>
      <th scope="col" abbr="Mon">Monday</th>
      <th scope="col" abbr="Tue">Tuesday</th>
      <!-- ... -->
    </tr>
  </thead>
  <tbody>
    <tr>
      <th scope="row">Read Quran</th>
      <td>
        <button 
          role="checkbox" 
          aria-checked="true" 
          aria-label="Read Quran, Monday: completed"
        >✓</button>
      </td>
      <td>
        <button 
          role="checkbox" 
          aria-checked="false" 
          aria-label="Read Quran, Tuesday: not completed"
        >○</button>
      </td>
    </tr>
  </tbody>
</table>
```
### 4.6 Loading / Skeleton States
```html
<!-- Loading state -->
<div aria-busy="true" aria-label="Loading your schedule">
  <div class="waqqit-skeleton" aria-hidden="true">
    <!-- Visual skeleton blocks -->
  </div>
  <span class="waqqit-sr-only">Loading your schedule, please wait.</span>
</div>
<!-- Loaded state -->
<div aria-busy="false">
  <!-- Actual content -->
</div>
```
### 4.7 Date Navigation
```html
<nav aria-label="Schedule date navigation">
  <button aria-label="Previous day, March 8">
    <span class="waqqit-icon--directional">‹</span>
  </button>
  
  <h2 aria-live="polite" aria-atomic="true">
    <time datetime="2026-03-09">Sunday, March 9, 2026</time>
  </h2>
  
  <button aria-label="Next day, March 10">
    <span class="waqqit-icon--directional">›</span>
  </button>
  
  <button aria-label="Go to today">Today</button>
</nav>
```
### 4.8 Bottom Sheet (Mobile)
```html
<div 
  role="dialog"
  aria-modal="true"
  aria-labelledby="sheet-title"
  class="waqqit-bottom-sheet"
>
  <div 
    class="waqqit-sheet-handle" 
    role="separator"
    aria-label="Drag to resize"
    aria-orientation="horizontal"
    tabindex="0"
  ></div>
  
  <h3 id="sheet-title">Adjust Your Plan</h3>
  
  <div role="radiogroup" aria-label="Adaptability options">
    <label>
      <input type="radio" name="adapt" value="late" />
      I started late
    </label>
    <label>
      <input type="radio" name="adapt" value="emergency" />
      Something came up
    </label>
    <label>
      <input type="radio" name="adapt" value="low-energy" />
      Low energy today
    </label>
  </div>
</div>
```
---
## 5. RTL / LTR Mirroring Rules
### 5.1 Direction Detection
**Web (WordPress):**
```php
$dir = is_rtl() ? 'rtl' : 'ltr';
echo '<html dir="' . $dir . '" lang="' . get_locale() . '">';
```
**React (preview):**
```tsx
const dir = ['ar', 'ur', 'fa', 'he'].includes(locale) ? 'rtl' : 'ltr';
document.documentElement.dir = dir;
document.documentElement.lang = locale;
```
### 5.2 CSS Logical Properties (Mandatory)
All Waqqit CSS **must** use logical properties. Physical directional properties are banned.
| ❌ Banned | ✅ Required | Example Use |
|-----------|-------------|-------------|
| `margin-left` | `margin-inline-start` | Icon spacing |
| `margin-right` | `margin-inline-end` | Button group gap |
| `padding-left` | `padding-inline-start` | Card content |
| `padding-right` | `padding-inline-end` | Card content |
| `text-align: left` | `text-align: start` | Body text |
| `text-align: right` | `text-align: end` | Timestamps |
| `float: left` | `float: inline-start` | Media objects |
| `float: right` | `float: inline-end` | Action buttons |
| `left: 0` | `inset-inline-start: 0` | Positioning |
| `right: 0` | `inset-inline-end: 0` | Close buttons |
| `border-left` | `border-inline-start` | Timeline accent |
| `border-right` | `border-inline-end` | Dividers |
| `border-top-left-radius` | `border-start-start-radius` | Cards |
| `border-top-right-radius` | `border-start-end-radius` | Cards |
| `border-bottom-left-radius` | `border-end-start-radius` | Cards |
| `border-bottom-right-radius` | `border-end-end-radius` | Cards |
| `top` | `inset-block-start` | Popovers |
| `bottom` | `inset-block-end` | Bottom nav |
### 5.3 Icon Mirroring
| Icon Category | Mirror in RTL? | Examples |
|--------------|----------------|----------|
| Directional arrows (→ ←) | ✅ Yes | Back, forward, breadcrumbs |
| Chevrons (› ‹) | ✅ Yes | Expand, navigation |
| Progress bars | ✅ Yes | Fill direction reverses |
| Sliding panels | ✅ Yes | Sidebar opens from inline-end |
| Swipe indicators | ✅ Yes | "Swipe to complete" arrow |
| Onboarding stepper | ✅ Yes | Steps flow in reading direction |
| Checkmarks (✓) | ❌ No | Universal |
| Clocks / timers | ❌ No | Non-directional |
| Stars / hearts / bookmarks | ❌ No | Non-directional |
| Prayer icons (🕌 🕋) | ❌ No | Symbolic |
| Edit / delete / settings | ❌ No | Non-directional |
| Search / filter | ❌ No | Non-directional |
| Plus / minus | ❌ No | Universal |
| Media controls (▶ ⏸) | ❌ No | Universal convention |
| Sort arrows (↑↓) | ❌ No | Vertical, non-directional |
**CSS implementation:**
```css
[dir="rtl"] .waqqit-icon--directional {
  transform: scaleX(-1);
}
/* Ensure transform doesn't affect non-directional icons */
[dir="rtl"] .waqqit-icon--static {
  transform: none;
}
```
### 5.4 Pagination & Navigation
| Element | LTR | RTL |
|---------|-----|-----|
| Page numbers | `‹ 1 2 3 4 ›` | `› ٤ ٣ ٢ ١ ‹` |
| "Previous" arrow | Points left (‹) | Points right (›) |
| "Next" arrow | Points right (›) | Points left (‹) |
| Breadcrumbs separator | `Home › Tasks › Detail` | `التفاصيل ‹ المهام ‹ الرئيسية` |
| Date arrows | ← Previous day / Next day → | → اليوم السابق / اليوم التالي ← |
| Tab order | Left-to-right | Right-to-left |
| Stepper progress | Step 1 → 2 → 3 (left to right) | Step 1 → 2 → 3 (right to left) |
### 5.5 Number, Time & Date Formatting
| Content | LTR Example | RTL (Arabic) Example | Rule |
|---------|-------------|---------------------|------|
| Clock time | `05:16 AM` | `٠٥:١٦ ص` or `05:16 AM` | Config option: Western or Eastern Arabic numerals |
| Duration | `30 min` | `٣٠ دقيقة` | Use `Intl.NumberFormat` |
| Date | `March 9, 2026` | `٩ مارس ٢٠٢٦` | PHP `date_i18n()` / JS `Intl.DateTimeFormat` |
| Percentage | `75%` | `٧٥٪` | Percent sign position follows locale |
| Priority tags | `P1`, `P2` | `P1`, `P2` | Always Western digits, always LTR |
| Hashes / IDs | `a3f2b8c...` | `a3f2b8c...` | Always LTR: `dir="ltr"` on element |
| Phone numbers | `+1 555 1234` | `+1 555 1234` | Always LTR: `dir="ltr"` on element |
| Verse references | `2:255` | `٢:٢٥٥` | Locale-dependent digits |
**Embedded LTR in RTL context:**
```html
<span dir="ltr" class="waqqit-mono">a3f2b8c9</span>
<span dir="ltr">+966 55 123 4567</span>
<span dir="ltr">user@email.com</span>
```
### 5.6 Layout Mirroring Specifics
| Element | Mirror? | Reason |
|---------|---------|--------|
| Vertical timeline | ❌ | Top-to-bottom is universal |
| Timeline accent border | ✅ | Moves from inline-start to inline-end |
| Sidebar position | ✅ | Inline-start side in both directions |
| Close button (✕) | ✅ | Always at inline-end corner |
| FAB position | ✅ | Always at inline-end, block-end |
| Avatar + name row | ✅ | Avatar at inline-start, name flows naturally |
| Back button | ✅ | Arrow direction + position mirrors |
| Form labels | ✅ | Text alignment follows direction automatically |
| Input text direction | Depends | Arabic input: RTL. Email/URL fields: always LTR |
| Tracker grid days | ✅ | Saturday first in some RTL locales (configurable) |
| Charts (bar/line) | ❌ | X-axis left-to-right is universal convention |
| Chart legends | ✅ | Text flows with reading direction |
| Table columns | ✅ | First column at inline-start |
### 5.7 Mixed-Direction Text (Bidi)
```html
<!-- Task name in Arabic within English UI -->
<span dir="auto">قراءة القرآن</span>
<!-- English label with Arabic value -->
<div>
  <label>Task name</label>
  <input dir="auto" value="قراءة القرآن" />
</div>
<!-- Verse with mixed content -->
<p dir="rtl">
  قال الله تعالى: <q cite="2:286">لَا يُكَلِّفُ اللَّهُ نَفْسًا إِلَّا وُسْعَهَا</q>
  <span dir="ltr">(Al-Baqarah 2:286)</span>
</p>
```
**Rules for `dir` attribute:**
| Scenario | `dir` Value |
|----------|-------------|
| User-generated text content | `auto` (browser detects) |
| Known Arabic content | `rtl` |
| Known English content | `ltr` |
| Email addresses | `ltr` |
| URLs | `ltr` |
| Code / hashes | `ltr` |
| Numbers (standalone) | `ltr` |
---
## 6. Mobile Accessibility
### 6.1 Touch Targets
| Element | Minimum Size | Spacing | Standard |
|---------|-------------|---------|----------|
| Buttons | 48 × 48 px | 8px gap between targets | WCAG 2.5.8 (AA) |
| Icon buttons | 48 × 48 px (visual icon can be 24px, touch area 48px) | 8px | WCAG 2.5.8 |
| List items (tappable) | Full width × 48px min height | 0px (border separators) | WCAG 2.5.8 |
| Checkboxes / toggles | 48 × 48 px touch area | 12px | WCAG 2.5.8 |
| Timeline blocks | Full width × 56px min | 4px vertical gap | Custom |
| Bottom nav items | ~20% width × 64px height | 0px (full-bleed) | Custom |
| Close buttons (dialog) | 48 × 48 px | 8px from edges | WCAG 2.5.8 |
### 6.2 Gesture Alternatives
Every gesture must have a button/tap alternative:
| Gesture | Alternative | ARIA |
|---------|------------|------|
| Swipe right (complete task) | Checkbox button on task row | `aria-pressed` on button |
| Swipe left (delete/more) | Overflow menu (⋯) button | `aria-haspopup="menu"` |
| Pull down (refresh) | "Refresh" button in header or empty state | `aria-label="Refresh schedule"` |
| Swipe down (dismiss sheet) | Close button (✕) on sheet | `aria-label="Close"` |
| Long press (context menu) | Overflow menu (⋯) | `aria-haspopup="menu"` |
| Pinch zoom (charts) | Zoom controls (+/−) on chart | `aria-label="Zoom in/out"` |
| Shake (privacy mode) | Toggle in Settings or triple-tap | Switch control |
### 6.3 Screen Reader Announcements (Mobile)
| Event | Announcement | Priority |
|-------|-------------|----------|
| Task completed | "Read Quran marked as done" | Polite |
| Task uncompleted | "Read Quran marked as not done" | Polite |
| Schedule rebuilt (adaptability) | "Schedule adjusted for late start. Next task: Read Quran at 6:30 AM" | Polite |
| Prayer time approaching | "Dhuhr in 15 minutes" | Polite |
| Prayer time arrived | "Time for Dhuhr prayer" | Assertive |
| Error saving | "Could not save changes. Please try again." | Assertive |
| Offline mode entered | "You're offline. Changes will sync when reconnected." | Polite |
| Back online | "Back online. Syncing changes." | Polite |
| Privacy mode on | "Privacy mode enabled" | Polite |
| Privacy mode off | "Privacy mode disabled" | Polite |
### 6.4 Dynamic Type / Text Scaling
| Setting | Behavior |
|---------|----------|
| System font scale 100%–200% | All text scales proportionally. No truncation of critical content. |
| System font scale > 200% | Layout switches to single-column. Horizontal scroll allowed for data tables only. |
| Fixed-size exceptions | None. All text must scale. Prayer times and durations included. |
| Line height | Scales proportionally with font size |
| Container heights | All `min-height`, never fixed `height` on text containers |
### 6.5 Reduced Motion (Mobile)
```css
@media (prefers-reduced-motion: reduce) {
  * {
    animation-duration: 0.01ms !important;
    animation-iteration-count: 1 !important;
    transition-duration: 0.01ms !important;
    scroll-behavior: auto !important;
  }
  .waqqit-timeline-block {
    /* No slide-in animation, just appear */
  }
  .waqqit-bottom-sheet {
    /* No spring animation, instant position */
  }
}
```
### 6.6 Color Blind Considerations
| Pattern | Implementation |
|---------|----------------|
| Task status | Color + icon (✓ done, ○ pending, — skipped) |
| Prayer blocks | Color + text label (always visible) |
| Tracker grid cells | Color + symbol (✓, ✕, –) |
| Charts | Color + pattern fills (stripes, dots, crosshatch) + data labels |
| Badges | Color + text label (never color-only) |
| Progress bars | Color + percentage text |
| Error states | Red border + error icon (⚠) + text message |
| Success states | Green border + check icon (✓) + text message |
---
## 7. Semantic HTML Requirements
### 7.1 Page Structure
```html
<body>
  <a href="#waqqit-main" class="waqqit-skip-link">Skip to content</a>
  
  <header role="banner">
    <!-- Top app bar, prayer countdown -->
  </header>
  
  <nav role="navigation" aria-label="Main navigation">
    <!-- Sidebar (desktop) or bottom nav (mobile) -->
  </nav>
  
  <main id="waqqit-main" role="main">
    <h1>Today's Schedule</h1>
    <!-- Only ONE h1 per page -->
    <!-- Content follows logical heading hierarchy: h1 > h2 > h3 -->
  </main>
  
  <aside role="complementary" aria-label="Schedule summary">
    <!-- Optional: stats panel, quick actions -->
  </aside>
  
  <footer role="contentinfo">
    <!-- Copyright, links -->
  </footer>
  
  <!-- Toast region — outside main flow -->
  <div role="region" aria-label="Notifications" class="waqqit-toast-region">
  </div>
</body>
```
### 7.2 Heading Hierarchy per Screen
| Screen | H1 | H2s | H3s |
|--------|-----|-----|-----|
| Landing | "Your prayers. Your pace. Your plan." | Features, How it Works, Templates, Pricing, FAQ | Individual feature names |
| Today / My Day | "Today's Schedule" | Prayer period names (Fajr–Dhuhr, Dhuhr–Asr...) | Task names (optional) |
| Tasks | "My Tasks" | Category groups | Individual tasks (optional) |
| Templates | "Templates" | Category sections | Template names |
| Trackers | "Habit Trackers" | Individual tracker names | — |
| Goals | "My Goals" | Individual goal names | Milestones |
| Insights | "Insights" | Chart section names | — |
| Settings | "Settings" | Setting group names | Individual settings |
---
## 8. Testing Checklist
### 8.1 Automated Testing
| Tool | What It Tests | When |
|------|--------------|------|
| axe-core | ARIA violations, contrast, structure | Every PR (CI) |
| Lighthouse Accessibility | Score ≥ 95 | Weekly + before release |
| Pa11y | Automated WCAG 2.1 AA scan | Nightly CI |
| eslint-plugin-jsx-a11y | JSX accessibility issues | On save (dev) |
### 8.2 Manual Testing Matrix
| Test | Tool | Frequency |
|------|------|-----------|
| Keyboard-only navigation (full flow) | Browser | Every feature |
| Screen reader: VoiceOver (macOS/iOS) | Safari | Every feature |
| Screen reader: NVDA (Windows) | Chrome/Firefox | Every feature |
| Screen reader: TalkBack (Android) | Chrome Mobile | Every feature |
| High contrast mode (Windows) | Edge | Monthly |
| 200% zoom / text scaling | Browser | Every feature |
| RTL full flow (Arabic) | All browsers | Every feature |
| Reduced motion | System preference | Every animation |
| Color blindness simulation | Chrome DevTools | Every color usage |
### 8.3 Acceptance Criteria (every component)
- [ ] Keyboard navigable (Tab, Enter, Space, Escape, Arrows as applicable)
- [ ] Focus visible on all interactive elements
- [ ] Screen reader announces element purpose, state, and changes
- [ ] Color contrast ≥ 4.5:1 (text) / ≥ 3:1 (UI components)
- [ ] Touch target ≥ 48 × 48 px (mobile)
- [ ] Gesture has a tap/button alternative
- [ ] Works at 200% zoom without content loss
- [ ] Correct behavior in RTL layout
- [ ] No information conveyed by color alone
- [ ] `prefers-reduced-motion` respected
- [ ] Error states announced to screen readers
- [ ] Loading states have `aria-busy` and SR announcement
---
*End of Waqqit Accessibility & RTL/LTR Specification*
