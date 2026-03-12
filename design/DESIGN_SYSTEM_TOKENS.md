# Waqqit Design System Tokens

> ملاحظة تنفيذية: ملف `Logo Model.pdf` غير موجود داخل المواد المرفوعة. تم اعتماد هذا الملف باعتباره الاستخراج الأقرب من الشعار، مع مراجعته مقابل نبرة المنتج ومواد WordPress الحالية.

## 1. Visual DNA
- **Feel:** Modern, structured, and approachable. Blends technical precision (time management) with human warmth.
- **Shapes:** A balance of solid geometric blocks and elegant sweeping curves. The logo heavily features semi-circles and U-shapes interlocked with straight structural pillars.
- **Corner Style:** Softened geometric. Outer silhouettes use sweeping curves, while inner structural elements maintain medium border radii. No harsh 90-degree sharp corners on primary brand elements.
- **Icon Style:** Thick, uniform line weights with subtle rounded caps. Filled, solid vector styles are preferred over delicate wireframes. High contrast with a mix of solid brand colors and soft neutral accents.

---

## 2. Color Palette

*Extracted directly from the Waqqit brand logo.*

### Primary Brand: Teal (Time & Growth)
Base HEX: `#48A69D`
- `teal-50`: `#EBF6F5`
- `teal-100`: `#CDE8E6`
- `teal-200`: `#A1D3D0`
- `teal-300`: `#74BDB8`
- `teal-400`: `#54ADA7`
- `teal-500`: `#48A69D` (Brand Primary)
- `teal-600`: `#398C84`
- `teal-700`: `#2E706A`
- `teal-800`: `#255954`
- `teal-900`: `#1E4844`

### Secondary Brand: Navy (Structure & Trust)
Base HEX: `#0A2540`
- `navy-50`: `#E7EAEF`
- `navy-100`: `#C3CAD6`
- `navy-200`: `#9BAABA`
- `navy-300`: `#73899E`
- `navy-400`: `#557088`
- `navy-500`: `#365873`
- `navy-600`: `#26435C`
- `navy-700`: `#1A3146`
- `navy-800`: `#102131`
- `navy-900`: `#0A2540` (Brand Secondary)

### Accent: Sand / Beige (Warmth & Canvas)
Base HEX: `#EFE6D5`
- `sand-50`: `#FDFCFA`
- `sand-100`: `#FAF7F2`
- `sand-200`: `#EFE6D5` (Brand Accent)
- `sand-300`: `#E3D1B4`
- `sand-400`: `#D8BF97`
- `sand-500`: `#C9A873`

### Neutrals: Charcoal (Typography & UI)
Base HEX: `#26282B`
- `neutral-50`: `#F6F7F8`
- `neutral-100`: `#E5E7EA`
- `neutral-200`: `#CDD2D7`
- `neutral-300`: `#AFB6BE`
- `neutral-400`: `#8E97A1`
- `neutral-500`: `#6E7781`
- `neutral-600`: `#545B63`
- `neutral-700`: `#3E4349`
- `neutral-800`: `#26282B` (Text Primary)
- `neutral-900`: `#17181A`

---

## 3. Typography

**Arabic-First Strategy with Latin Fallback**

- **Display & Headings (Arabic):** `Tajawal` or `IBM Plex Sans Arabic` (Matches the geometric, rounded nature of the logo)
- **Body & UI (Arabic):** `Noto Sans Arabic` 
- **Display & Headings (Latin):** `Plus Jakarta Sans` or `Outfit`
- **Body & UI (Latin):** `Inter` or `DM Sans`

### Type Scale
- `text-xs`: 12px / 18px line-height (Weights: 400, 500)
- `text-sm`: 14px / 20px line-height (Weights: 400, 500, 600)
- `text-base`: 16px / 24px line-height (Weights: 400, 500, 600)
- `text-lg`: 18px / 28px line-height (Weights: 500, 600)
- `text-xl`: 20px / 28px line-height (Weights: 600, 700)
- `text-2xl`: 24px / 32px line-height (Weights: 600, 700)
- `text-3xl`: 30px / 36px line-height (Weights: 700, 800)
- `text-4xl`: 36px / 44px line-height (Weights: 700, 800)

*Note: Arabic fonts typically require a +10% to +15% line-height bump to prevent diacritic clipping. Avoid negative letter-spacing on Arabic text.*

---

## 4. Spacing Scale

Based on an 8px foundational grid with a 4px sub-grid for micro-adjustments.

- `space-1`: 4px (Tight gaps, inner icon spacing)
- `space-2`: 8px (Small gaps, badge padding)
- `space-3`: 12px (Form input padding, tight list gaps)
- `space-4`: 16px (Standard UI padding, card inner spacing)
- `space-6`: 24px (Component margins, section dividers)
- `space-8`: 32px (Desktop card padding, layout gaps)
- `space-12`: 48px (Major section breaks)
- `space-16`: 64px (Hero padding, wide layout dividers)

---

## 5. Radius & Shadows

### Border Radius
Aligning with the logo's soft geometric feel:
- `radius-sm`: 4px (Checkboxes, small tags)
- `radius-md`: 8px (Buttons, standard inputs)
- `radius-lg`: 12px (Cards, dropdowns)
- `radius-xl`: 24px (Modals, prominent widgets)
- `radius-full`: 9999px (Avatars, pill badges, floating action buttons)

### Shadows
- `shadow-sm`: `0 1px 3px rgba(38, 40, 43, 0.08)` (Subtle borders/cards)
- `shadow-md`: `0 4px 6px -1px rgba(38, 40, 43, 0.1)` (Standard hover states)
- `shadow-lg`: `0 10px 15px -3px rgba(38, 40, 43, 0.1)` (Dropdowns, flyouts)
- `shadow-xl`: `0 20px 25px -5px rgba(38, 40, 43, 0.15)` (Modals, overlays)

---

## 6. Grid & Breakpoints

Standard 12-column fluid grid.

- **Mobile (`sm`):** `< 768px`
  - 4 columns, 16px margins, 16px gutters.
- **Tablet (`md`):** `768px - 1023px`
  - 8 columns, 24px margins, 24px gutters.
- **Desktop (`lg`):** `1024px+`
  - 12 columns, 32px margins, 24px gutters. Container max-width: `1280px`.

---

## 7. RTL/LTR Rules

- **Logical Properties:** Strictly enforce CSS logical properties (`margin-inline-start`, `padding-block`, `inset-inline-end`) across the entire application to ensure seamless flipping between English (LTR) and Arabic (RTL).
- **Icons:** Directional icons (arrows, chevrons, progress bars) must mirror via `transform: scaleX(-1)` in RTL. Non-directional icons (clocks, checkmarks, calendars) remain static.
- **Typography Alignment:** Default text alignment should use `start` and `end` rather than `left` or `right`.
- **Numbers:** Clock times and dates should remain LTR even in RTL layouts (e.g., `05:30` stays `05:30`) to match universal time-reading standards, unless localized numerals (١٢٣) are explicitly requested by user preferences.

---

## 8. Accessibility Rules

- **Focus Ring:** All interactive elements must have a highly visible focus ring. Standard: `outline: 2px solid #48A69D; outline-offset: 2px;`.
- **Contrast Ratios:**
  - `teal-700` and darker on `white`/`sand-50` for text.
  - `white` text on `teal-600` and `navy-600` or darker.
  - Minimum 4.5:1 ratio for standard text, 3:1 for large UI components and graphics (WCAG AA compliant).
- **Keyboard Navigation:** Full support for `Tab`, `Shift+Tab`, `Enter`, `Space`, and `Escape` (for modals). Logical DOM ordering must strictly match the visual layout reading direction (LTR or RTL respectively).
