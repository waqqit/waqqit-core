# (D) Lovable Prompt Pack — Waqqit UI/UX

## D.1 Guardrails (paste before every other prompt)
- Output Markdown only.
- Runtime web stack is WordPress + Bricks + Shortcodes + wp-admin.
- Do not suggest React, Next.js, Node SSR, client-side SPA shells, or any JS framework runtime as the production web runtime.
- Respect RTL + LTR from the start.
- Respect Waqqit values: mercy, realism, privacy-first, progressive complexity, adaptability.
- Respect prayer anchors: start = adhan - 5 min, end = adhan + 10 min, rounded to nearest 5 min.
- Keep production hosting compatible with Shared cPanel/LiteSpeed.
- No secrets. No external links.

## D.2 Outputs Map
| Prompt | Output | Save into |
|---|---|---|
| Prompt 01 | Brand token extraction / confirmation | `design/DESIGN_SYSTEM_TOKENS.md` |
| Prompt 02 | Personas + JTBD | `design/PERSONAS_JTBD.md` |
| Prompt 03 | IA (web + mobile) | `design/IA_SITEMAP_WEB.md`, `design/IA_SITEMAP_MOBILE.md` |
| Prompt 04 | User flows + wireflows | `design/USER_FLOWS_WIREFLOWS.md` |
| Prompt 05 | Component library | `design/COMPONENT_LIBRARY.md` |
| Prompt 06 | Web screens specs | `design/WEB_SCREENS_SPECS.md` |
| Prompt 07 | Mobile screens specs | `design/MOBILE_SCREENS_SPECS.md` |
| Prompt 08 | wp-admin layouts | `design/ADMIN_WPADMIN_LAYOUTS.md` |
| Prompt 09 | Microcopy AR/EN | `design/MICROCOPY_AR_EN.md` |
| Prompt 10 | Bricks mapping | `design/BRICKS_MAPPING.md` |
| Prompt 11 | Accessibility + RTL/LTR | `design/ACCESSIBILITY_RTL_LTR.md` |
| Prompt 12 | Final QA checklist | `design/ACCEPTANCE_CHECKLIST.md` |

## D.3 Prompt 01 — Brand system from available evidence
استخدم هذه المادة فقط:  
- `design/DESIGN_SYSTEM_TOKENS.md` الحالي كاستخراج مرجعي للشعار  
- نبرة المنتج من ملفات الفكرة  
- stack visual context من WordPress/Bricks  

المطلوب:  
1. ثبّت palette scales.  
2. ثبّت typography AR-first/LTR fallback.  
3. حدّد radius/shadow/spacing scales.  
4. أعطِ usage rules للون الأساسي والثانوي.  
5. امنع أي اقتراح visual يناقض shared-hosting / Bricks reality.

## D.4 Prompt 02 — Personas + JTBD
ابنِ personas قابلة للقياس لهذه الفئات: طالب، موظف، أم/مسؤول رعاية، طالب علم/حافظ قرآن.  
لكل persona:  
- context  
- pain points  
- JTBD  
- barriers  
- accessibility/privacy considerations  
- success signals

## D.5 Prompt 03 — IA web + mobile
أخرج شجرتين منفصلتين:
1. Web IA: marketing + auth + app shell + legal + wp-admin touchpoints  
2. Mobile IA: tabs, onboarding, offline cues, sync state  

أضف states: empty / loading / error لكل منطقة رئيسية.

## D.6 Prompt 04 — User flows and wireflows
أخرج flows لهذه السيناريوهات:
- onboarding السريع
- generate first day
- late / emergency / low energy
- browse/apply template
- update prayer settings
- view insights
- export data

كل flow يجب أن يذكر: trigger, system response, edge cases, empty/error/loading, Bricks/shortcode/wp-admin ownership.

## D.7 Prompt 05 — Component library
أنتج inventory كامل للمكونات مع:
- الاسم
- الغرض
- props/content slots
- states
- RTL/LTR notes
- accessibility notes
- Bricks implementation hint

ركز على:
- timeline blocks
- between-prayer segment headers
- prayer anchor cards
- adaptability buttons
- template cards
- tracker grids
- settings forms
- notices

## D.8 Prompt 06 — Web screens specs
أنشئ مواصفات تفصيلية لكل شاشة ويب:
- Landing
- Template Library
- Template Details
- Pricing
- FAQ
- About
- Privacy
- Terms
- Login/Signup
- Today / My Day
- Tasks
- Templates
- Trackers
- Goals
- Insights
- Settings

لكل شاشة: objective, sections, components, interactions, empty/error/loading, analytics events (if any), and Bricks mapping.

## D.9 Prompt 07 — Mobile screens specs
أنشئ مواصفات screens للهاتف مع مراعاة:
- bottom nav
- offline state
- sync banners
- privacy mode
- compact timeline
- tap targets and thumb reach

## D.10 Prompt 08 — wp-admin layouts
أنشئ layouts للإدارة تشمل:
- Waqqit settings
- task library admin (future)
- template admin (future)
- release status / health admin widget (future)

## D.11 Prompt 09 — Microcopy AR/EN
أنتج microcopy ثنائي اللغة لكل:
- CTA buttons
- onboarding labels
- empty states
- non-destructive warnings
- errors
- privacy summaries
- adaptability actions

ممنوع اللغة العقابية مثل: فشل، خسرت، متأخر جدًا، missed streak.

## D.12 Prompt 10 — Bricks mapping
أنشئ جدول mapping بين كل شاشة/قسم وبين:
- Bricks Page
- Shortcode block
- wp-admin page
- REST endpoint
- Optional ACPT/PMPro dependency

## D.13 Prompt 11 — Accessibility + RTL/LTR
أنتج قواعد صارمة حول:
- focus rings
- semantic heading order
- keyboard support
- color contrast
- logical properties
- icon mirroring
- numerals and time formatting

## D.14 Prompt 12 — Final QA
ابنِ checklist نهائي يثبت أن كل screens والمكونات:
- تتبع الفكرة الأصلية
- لا تفترض React/Next runtime
- قابلة للتنفيذ في Bricks/WordPress
- تلتزم بهوية Waqqit
- تدعم AR/EN وRTL/LTR
