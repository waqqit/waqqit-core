
# WAQQIT — MASTER PLAN (Unified Final Pack) — 2026-03-09

> هذه الوثيقة هي النسخة الحاكمة بعد الدمج بين جميع الحزم المرفوعة، مع تثبيت No-AI runtime داخل `wp-plugin/waqqit-core/**`.
> ملاحظة تنفيذية: `Logo Model.pdf` غير موجود ضمن المواد المرفوعة؛ تم الاعتماد على مخرجات الاستخراج الموجودة في `design/DESIGN_SYSTEM_TOKENS.md` كبديل مرجعي.

## 0) افتراضات تنفيذية إضافية بعد الدمج
0.1) المنتج النهائي في هذا الريبو هو **منصة Waqqit**: Website + UX specs + WordPress plugin + API tooling + test scaffolds + mobile client skeleton.  
0.2) runtime الفعلي على الاستضافة المشتركة يظل WordPress + Bricks + plugin فقط.  
0.3) أي منطق AI أو scheduling خارجي ليس جزءًا من runtime MVP النهائي داخل الاستضافة.  
0.4) ملفات الفكرة العربية هي المرجع الأعلى في تحديد الوظائف ونبرة المنتج.  
0.5) طبقة التصميم الكاملة موجودة في `design/`، وطبقة التشغيل موجودة في `wp-plugin/` + `ops/` + `.github/`.

## 0.1) لقطة stack الحالية من WordPress baseline
راجع أيضًا: `docs/CURRENT_STACK_FROM_WORDPRESS_PDF.md`
- Builder layer: Bricks + Bricksforge + BricksExtras + BricksUltimate + Advanced Themer
- Data modeling: ACPT active, ACF/Meta Box installed but not active
- Forms: Fluent Forms
- Membership: PMPro
- SEO/performance: Rank Math + FlyingPress
- LMS exists but خارج MVP runtime



> وثيقة حاكمة “موسوعية” لتصميم وبناء وتشغيل Waqqit (Website + App UX + WP Plugin) من الصفر حتى الإطلاق.
> **ثابت P0:** ممنوع أي AI Runtime داخل `wp-plugin/waqqit-core/**`.

---

## 1) افتراضات تنفيذية (Binding)
1.1) المنتج الأساسي في هذه المرحلة = **WordPress Plugin** + صفحات Bricks + تحكم وصول Paid Memberships Pro (PMPro).  
1.2) موقع التسويق (Marketing) وصفحات Docs جزء من نفس الدومين (داخل WordPress)، لكن نضيف محتوى/قوالب أيضًا في هذا الريبو لسهولة البناء.  
1.3) التطبيق Mobile ليس جزءًا من استضافة cPanel؛ هو **عميل** يستهلك REST API من WordPress لاحقًا.  
1.4) مصدر مواقيت الصلاة:
1.4.1) الحالة (1): AlAdhan API + كاش DB داخل WP.  
1.4.2) الحالة (2): حساب محلي deterministic fallback عند فشل API.  
1.5) نافذة الصلاة الافتراضية (قابلة للتخصيص لاحقًا):
- start = adhan - 5 دقائق  
- end = adhan + 10 دقائق  
- تقريب start/end لأقرب 5 دقائق  
1.6) الاستضافة Production = Shared cPanel/LiteSpeed + PHP 8.x + MariaDB، بدون workers/daemons.  
1.7) CI/CD:
1.7.1) Staging Autopilot مسموح.  
1.7.2) Production نشر يدوي فقط (ZIP + Checklist).  
1.8) لا أسرار في الريبو/الوثائق/البرومبتات. الأسرار مكانها GitHub Secrets فقط.

**مخرجات قابلة للتنفيذ:** `ops/policies/*.md` + `.github/workflows/*` + `ops/scripts/*`.

---

## 2) تعريف المنتج (Product Definition)
### 2.1 الرؤية Vision
2.1.1) Waqqit يساعد المستخدم على “يوم واقعي متوازن” تكون الصلاة هي **Backbone**، ثم تُملأ الفترات بين الصلوات بما يمكن إنجازه فعليًا.  
2.1.2) Waqqit لا يعاقب المستخدم؛ بل يعلّمه “التكيّف” مع الواقع (Late/Emergency/Low energy).  

**مخرجات قابلة للتنفيذ:** نص الرؤية يُستخدم في Landing + Docs: `website/marketing/*`.

### 2.2 قيمة المنتج Value Proposition
2.2.1) تخطيط يومي “واعي بالصلاة” + تحويله إلى Timeline جاهز للتنفيذ.  
2.2.2) حفظ خطط الأيام داخل DB وإعادة عرضها.  
2.2.3) زر واحد لإعادة توليد خطة حتمية عند التغيير (بدون فوضى).

**مخرجات قابلة للتنفيذ:** شاشة Today/My Day specs في `design/UX_SPECS.md`.

### 2.3 Personas (نماذج المستخدمين) — أمثلة تنفيذية
2.3.1) طالب جامعي: يريد تقسيم اليوم حول محاضرات + صلوات + مذاكرة.  
2.3.2) موظف: يريد يومًا بين عمل/تنقل/صلاة/عائلة.  
2.3.3) أم/مسؤول رعاية: يوم غير ثابت، يحتاج “تكيّف” سريع.  
2.3.4) طالب علم/حفظ قرآن: يريد وحدات ثابتة (ورد/مراجعة) مع مرونة.

**مخرجات قابلة للتنفيذ:** `design/PERSONAS_JTBD.md`.

### 2.4 User Journeys (رحلات الاستخدام)
2.4.1) Journey 1 (Onboarding سريع):
- يختار المدينة/الدولة/الطريقة، وقت النوم، ثم Generate → يرى يومه.
2.4.2) Journey 2 (يوم عادي):
- فتح Today → تنفيذ → وضع علامة “تم” على المهام (Post-MVP) → حفظ.
2.4.3) Journey 3 (تكيّف):
- ضغط “تأخرت/طارئ/طاقة منخفضة” → Generate → خطة جديدة حتمية.
2.4.4) Journey 4 (Templates):
- اختيار Template (Post-MVP) → تطبيقه على اليوم → Generate.

**مخرجات قابلة للتنفيذ:** `design/FLOWS_WIREFLOWS.md`.

---

## 3) نطاق العمل Scope (MVP + Post-MVP) مع P0/P1/P2
### 3.1 MVP (P0) — لا تفاوض
3.1.1) Prayer Pipeline (الحالتان) + كاش DB.  
3.1.2) Deterministic Scheduler v1:
- Inputs: date_ymd + sleep + anchors + tasks
- Output: DayPlan JSON (blocks + anchors + inputs_hash)
3.1.3) Storage:
- حفظ DayPlan في schedule_instances
- قراءة آخر خطة لليوم
3.1.4) REST:
- health + generate + get instances
3.1.5) Admin:
- Settings (city/country/method/school/lat/lng/tz/sleep)
3.1.6) Rendering:
- Shortcode `[waqqit_my_day]` لعرض اليوم داخل Bricks.

**مخرجات قابلة للتنفيذ:** `wp-plugin/waqqit-core/**` (موجودة بالباك).

### 3.2 Post-MVP (P1)
3.2.1) Tasks CRUD كاملة (DB + REST + UI).  
3.2.2) Templates CRUD + Rules engine v1 (no-overlap/curfew/breaks).  
3.2.3) Trackers/Habits + privacy mode.  
3.2.4) PMPro gating (خطط مدفوعة/مستويات).  
3.2.5) Insights/Reports.

**مخرجات قابلة للتنفيذ:** تصميم DB/API جاهز هنا + Queue tasks.

### 3.3 Roadmap (P2)
3.3.1) Mobile App (Flutter) كعميل REST.  
3.3.2) Sync/offline-first cues + background sync (mobile only).  
3.3.3) Advanced prayer calculations library (تحسين fallback).

**مخرجات قابلة للتنفيذ:** `mobile/flutter/*` + `api/*` + `design/*`.

---

## 4) IA (Information Architecture) — Web + Mobile + حالات
### 4.1 Website (Marketing + Legal + Auth)
4.1.1) Landing  
4.1.2) Templates Library landing  
4.1.3) Template details  
4.1.4) Pricing (placeholder)  
4.1.5) FAQ  
4.1.6) About  
4.1.7) Privacy Policy  
4.1.8) Terms  
4.1.9) Login / Signup  

**حالات:**  
4.1.10) Empty: “لا توجد قوالب بعد”  
4.1.11) Error: “تعذر تحميل البيانات”  
4.1.12) Loading: skeleton sections

**مخرجات قابلة للتنفيذ:** `website/marketing/*.md` + `design/MICROCOPY_AR_EN.md`.

### 4.2 App Shell (Web داخل WP عبر Bricks)
4.2.1) Today / My Day  
4.2.2) Tasks  
4.2.3) Templates  
4.2.4) Trackers  
4.2.5) Goals  
4.2.6) Insights  
4.2.7) Settings  

**حالات:** empty/loading/error لكل صفحة.  
**مخرجات قابلة للتنفيذ:** `design/UX_SPECS.md` + `design/BRICKS_MAPPING.md`.

### 4.3 Mobile App IA
4.3.1) Onboarding  
4.3.2) Today / My Day  
4.3.3) Tasks  
4.3.4) Templates  
4.3.5) Trackers/Habits  
4.3.6) Goals  
4.3.7) Insights  
4.3.8) Settings  
4.3.9) Modules: Quran/Prayer/Athkar/Workout/Language/Relationships (Post-MVP)

**مخرجات قابلة للتنفيذ:** `design/MOBILE_IA.md` + `mobile/flutter/README.md`.

---

## 5) Design System (مستوحى من الشعار) + RTL/LTR + Accessibility
> ملاحظة مهمة: ملف Logo Model.pdf غير موجود ضمن الملفات المتاحة في هذه الحزمة هنا، لذلك:
> 5.0.1) نضع Tokens “افتراضية” كBaseline (Serene / Spiritual).  
> 5.0.2) ونضيف خطوة إلزامية لاستخراج palette من الشعار عند توفره (داخل Lovable Prompt Pack + داخل docs/design).  

### 5.1 Design Tokens (Baseline)
5.1.1) Colors (Tokens)
- --primary-500: #1F6F5B
- --primary-700: #155244
- --accent-500:  #C9A227
- --neutral-50:  #F8FAFC
- --neutral-900: #0B1220
- --success-500: #16A34A
- --warn-500:    #F59E0B
- --danger-500:  #DC2626

5.1.2) Typography
- Arabic: "Cairo" (fallback: "Noto Sans Arabic")
- Latin: "Inter" (fallback: system-ui)
Scale (px): 12 / 14 / 16 / 18 / 20 / 24 / 32  
Line-heights: 1.2 (headings), 1.5 (body)

5.1.3) Spacing scale (px): 4, 8, 12, 16, 24, 32, 48, 64  
5.1.4) Radius (px): 8, 12, 16, 24  
5.1.5) Shadows:
- sm: 0 1px 2px rgba(0,0,0,0.06)
- md: 0 6px 18px rgba(0,0,0,0.10)

5.1.6) Grid/Breakpoints
- Mobile: 360–480
- Tablet: 768
- Desktop: 1280
- Max content width: 1120

### 5.2 RTL/LTR Rules
5.2.1) استخدام CSS logical properties (padding-inline-start).  
5.2.2) عكس الأسهم والأيقونات الاتجاهية في RTL.  
5.2.3) الأرقام: حسب locale.

### 5.3 Accessibility
5.3.1) Focus ring: 2px outline (primary-500) + offset 2px.  
5.3.2) Contrast: نص أساسي ≥ 4.5:1  
5.3.3) Keyboard: tab order واضح + skip links (web).

**مخرجات قابلة للتنفيذ:** `design/DESIGN_SYSTEM_TOKENS.md`.

---

## 6) Component Library (بالأرقام + الحالات)
6.1) Button
- Height: 40px
- Padding: 0 16px
- Radius: 12px
- States: default/hover/active/disabled/loading
6.2) Input
- Height: 40px
- Padding: 0 12px
- Error state: border danger-500 + helper text
6.3) Card
- Padding: 16px
- Radius: 16px
6.4) Timeline Block (بين الصلوات)
- Row height: 56px
- Left time column: 72px
- Content: title + meta + status
6.5) Toast
- Width: 320px
- Auto-dismiss: 4s (success/info), sticky for error

**مخرجات قابلة للتنفيذ:** `design/COMPONENT_LIBRARY.md`.

---

## 7) معمارية النظام داخل WordPress (Modules + Data Flow)
### 7.1 Modules
7.1.1) Settings module (wp-admin)  
7.1.2) Prayer module (cache + API + fallback + anchors)  
7.1.3) Scheduler module (deterministic)  
7.1.4) Storage module (instances)  
7.1.5) REST module  
7.1.6) UI Rendering (shortcode)  
7.1.7) Tasks module (Stage 7)

### 7.2 Data Flow (E2E)
7.2.1) User settings → (city/country/method + lat/lng/tz + sleep)  
7.2.2) Generate(date_ymd,tasks)  
→ prayer_get_timings (cache→API→fallback)  
→ timings_to_anchors (rounding)  
→ build_dayplan (canonicalize + inputs_hash + schedule blocks)  
→ save instance (DB)  
→ render via shortcode/REST.

**مخرجات قابلة للتنفيذ:** `wp-plugin/waqqit-core/includes/*.php`.

---

## 8) قاعدة البيانات (ERD + DDL + Indexes + Migrations + Seed)
8.1) ERD (نصي)
- User (wp_users) 1—N ScheduleInstance
- PrayerCache (lookup by date+city+country+method+school) مستقل
8.2) DDL: داخل plugin عبر dbDelta.  
8.3) Migrations: نستخدم schema_version option.

**مخرجات قابلة للتنفيذ:** `db/schema.sql` + `wp-plugin/waqqit-core/includes/db.php`.

---

## 9) REST API Design (Schemas + Errors + Auth)
9.1) GET health → {ok, version, time}  
9.2) POST generate → {ok, id, inputs_hash, prayer_source, dayplan}  
9.3) Errors:
- 401 unauthorized (not logged in)
- 404 not_found (instance)
9.4) Auth:
- WP sessions (cookies) + nonce للواجهات.
9.5) RBAC:
- Admin settings: manage_options
- User generate: logged-in

**مخرجات قابلة للتنفيذ:** `api/postman/waqqit.postman_collection.json` + `api/curl/*`.

---

## 10) Determinism Spec (Canonicalization + inputs_hash + Test vectors)
10.1) Canonicalization:
- ترتيب tasks ثابت
- ترتيب anchors ثابت
- key sorting للأجسام
10.2) inputs_hash:
- sha256(canonical_json)
10.3) Test vectors (أمثلة):
- نفس payload مرتين → نفس inputs_hash
- API فشل → fallback → outputs ثابتة لنفس settings/date

**مخرجات قابلة للتنفيذ:** `tests/phpunit/*` + `design/DETERMINISM_TEST_VECTORS.md`.

---

## 11) Security + Secrets + Audit
11.1) OWASP:
- CSRF: Nonce
- XSS: escape output
- SQLi: prepared statements
11.2) Secrets policy:
- لا مفاتيح داخل repo
11.3) Audit log (Post-MVP):
- جدول waqqit_audit_log (Stage 8)

**مخرجات قابلة للتنفيذ:** `ops/policies/SECRETS_POLICY.md` + `design/SECURITY_HARDENING.md`.

---

## 12) Performance
12.1) budgets:
- generate endpoint ≤ 300ms (بعد caching)
- DB queries per request: ≤ 20
12.2) caching:
- prayer cache DB
- future: transient cache for instance

**مخرجات قابلة للتنفيذ:** `design/PERFORMANCE_BUDGETS.md`.

---

## 13) Tests (Unit/Integration/E2E)
13.1) Unit-ish:
- determinism hash
- rounding logic
13.2) Integration:
- generate stores instance
13.3) E2E (staging):
- health endpoint
- login + shortcode (post-mvp)

**مخرجات قابلة للتنفيذ:** `tests/phpunit/*` + `tests/playwright/*`.

---

## 14) DevOps (dev/staging/prod) + rollback + monitoring
14.1) dev: docker-compose  
14.2) staging: GitHub Actions deploy via secrets + keep prev folder for rollback  
14.3) prod: manual ZIP release checklist  
14.4) monitoring:
- health endpoint periodic check (external uptime tool لاحقًا)

**مخرجات قابلة للتنفيذ:** `.github/workflows/*` + `docs/RELEASE_CHECKLISTS.md`.

---

## 15) Risk Register
15.1) API outage → local fallback + cache.  
15.2) wrong tz/lat/lng → admin settings validation (Stage 5 hardening).  
15.3) shared hosting limits → minimal runtime.

**مخرجات قابلة للتنفيذ:** `docs/RISK_REGISTER.md`.

---