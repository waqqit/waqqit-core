# Current WordPress Stack Snapshot (Extracted from `Waqqit — WordPress.pdf` via `الحزمة التقنية للموقع.docx`)

## 1. Hosting and platform
- Shared cPanel hosting on `waqqit.com`.
- Runtime constraints visible in the extracted notes: LiteSpeed-compatible shared hosting, PHP 8.x, MariaDB, no workers/daemons.
- This aligns directly with Waqqit's binding production constraint.

## 2. Builder and front-end layer
- Bricks Builder
- Bricksforge
- BricksExtras
- BricksUltimate
- Advanced Themer

**Decision:** keep runtime UI implementation Bricks-first. Do not introduce React/Next runtime.

## 3. Content modelling and forms
- ACPT is active and is the primary structured-content tool.
- ACF PRO and Meta Box packages are present but not active.
- Fluent Forms + Pro are active for forms.

**Decision:** treat ACPT as the current CMS modeling baseline; avoid adding a second active field framework in MVP.

## 4. Membership and learning
- Paid Memberships Pro is active.
- Tutor LMS and Tutor Certificate Builder are active.

**Decision:** PMPro can gate premium Waqqit features later. Tutor is external to MVP and should not shape plugin runtime design.

## 5. SEO and performance
- Rank Math + Rank Math Pro are active.
- FlyingPress is active.

**Decision:** Waqqit runtime should stay lean and compatible with page caching, minification, and LiteSpeed/FlyingPress behavior.
