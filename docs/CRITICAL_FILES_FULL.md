FILE: /README_START_HERE.md
```md
# Waqqit Platform — Final Unified Pack (2026-03-09)

## What this package is
A single-source-of-truth repo for Waqqit covering:
- WordPress runtime plugin (`wp-plugin/waqqit-core`)
- operations guardrails (`ops/`)
- local/staging workflow (`docker-compose.yml` + `.github/workflows`)
- platform docs (`docs/`)
- design system and UX specs (`design/`)
- API examples (`api/`)
- test scaffolds (`tests/`)
- website content drafts (`website/marketing/`)
- mobile client skeleton (`mobile/flutter/`)

## Binding guardrails
- P0: no AI runtime inside `wp-plugin/waqqit-core/**`
- Hosting: Shared cPanel/LiteSpeed + PHP 8.x + MariaDB
- Determinism: same inputs => same output
- Staging deploy can be automated
- Production deploy must stay manual
- Secrets belong in GitHub Secrets only

## Start from zero
1. Read `docs/MERGE_REPORT.md`
2. Read `docs/MASTER_PLAN.md`
3. Follow `docs/EXECUTION_PLAYBOOK.md`
4. Run the local guardrails:
   - `powershell -ExecutionPolicy Bypass -File .\ops\scripts\scan_no_ai.ps1`
   - `powershell -ExecutionPolicy Bypass -File .\ops\scripts\scan_secrets.ps1`
   - `powershell -ExecutionPolicy Bypass -File .\ops\scripts\smoke.ps1`
5. Copy `.env.example` to `.env`
6. Run `docker compose up -d`
7. Install WordPress and activate Waqqit Core
8. Verify `http://localhost:8080/wp-json/waqqit/v1/health`

## File map
- `docs/MERGE_REPORT.md` — inventory, decision matrix, changelog, migration steps
- `docs/MASTER_PLAN.md` — the canonical plan
- `docs/EXECUTION_PLAYBOOK.md` — step-by-step execution
- `docs/FINAL_VALIDATION.md` — final release checklist
- `design/` — full UI/UX artifacts
- `wp-plugin/waqqit-core/` — runtime code

## Notes about the logo
The original `Logo Model.pdf` is not present in the uploaded files. The final design layer therefore uses the extracted brand tokens in `design/DESIGN_SYSTEM_TOKENS.md` as the closest authoritative surrogate.

```

FILE: /docs/MERGE_REPORT.md
```md
# (0) Merge Report — Waqqit Unified Final Pack

## 1. افتراضات تنفيذية
1.1) ملف `Logo Model.pdf` غير موجود ضمن الملفات المرفوعة في هذه المحادثة. لذلك تم اعتماد `design_bible_20260308/06_DESIGN_SYSTEM_FROM_LOGO.md` باعتباره ناتج الاستخراج المتاح من الشعار، مع مراجعته مقابل نبرة المنتج الواردة في ملفي الفكرة.  
1.2) ملفا الفكرة الحاكمان هما: `فكرة الموقع + الحزمة التقنية.docx` و`فكرة الموقع_.docx`. أي اقتراح خارج هذه المواد عومل كافتراض تنفيذي واضح لا كحقيقة مصدرية.  
1.3) الاستضافة الحاكمة Runtime هي Shared cPanel/LiteSpeed + PHP 8.x + MariaDB، لذلك تم استبعاد كل بنية تعتمد على workers/daemons أو agent bridge دائم التشغيل.  
1.4) معيار الاختيار الأول في الدمج كان: **لا خرق لـ P0 داخل `wp-plugin/waqqit-core/**`**، ثم التوافق مع الاستضافة، ثم الحتمية، ثم شمول المنصة.

## 2. corpus / source inventory
### 2.1) المصادر المرجعية الحاكمة
- ملفات الفكرة والمحتوى: `فكرة الموقع + الحزمة التقنية.docx` و`فكرة الموقع_.docx`
- ملف الحزمة التقنية/WordPress environment: `الحزمة التقنية للموقع.docx` + `Waqqit — WordPress.pdf`
- حزم baselines: كل ملفات ZIP المرفوعة في `/mnt/data`
- مرجع التصميم: `design_bible_20260308.zip`

### 2.2) الجرد الشامل للحزم
| Package | Files | Plugin | Platform | Design | Tests | Mobile | Docker | CI | Policies | Scripts | Master Plan | AI Signals |
|---|---|---|---|---|---|---|---|---|---|---|---|---|
| Waqqit_All_Packages_For_NewRepo_and_Codex_20260220.zip | 15 | no | no | no | no | no | no | no | no | no | no | clean-or-docs-only |
| Waqqit_Codex_NewRepo_Template_20260220.zip | 31 | yes | no | no | no | no | yes | yes | no | no | no | possible |
| Waqqit_Codex_NewRepo_Template_APPROVED_20260220 (8).zip | 40 | yes | no | no | no | no | yes | yes | yes | yes | no | possible |
| Waqqit_Codex_NewRepo_Template_APPROVED_20260220.zip | 42 | yes | no | no | no | no | yes | yes | yes | yes | no | possible |
| Waqqit_Codex_Starter_Package_20260220.zip | 30 | no | no | no | no | no | no | yes | no | no | no | possible |
| Waqqit_FINAL_RELEASE_BUNDLE_REFRESH_20260217_2.zip | 6 | no | no | no | no | no | no | no | no | no | no | clean-or-docs-only |
| Waqqit_Final_File_Pack_Staging_Autopilot.zip | 49 | yes | no | no | no | no | yes | yes | yes | yes | no | possible |
| Waqqit_Final_File_Pack_Staging_Autopilot_20260309.zip | 32 | yes | no | yes | no | no | yes | yes | yes | yes | yes | clean-or-docs-only |
| Waqqit_Final_Platform_File_Pack_20260309.zip | 53 | yes | yes | yes | yes | yes | yes | yes | yes | yes | yes | possible |
| Waqqit_Final_Project_Package_20260220.zip | 36 | no | no | no | no | no | no | no | no | no | no | possible |
| Waqqit_Instructions_Package_20260220 (5).zip | 25 | no | no | no | no | no | no | yes | yes | yes | no | possible |
| Waqqit_Master_Pack_StagingAutopilot_v1.0.0.zip | 54 | yes | no | no | no | no | yes | yes | yes | yes | no | possible |
| Waqqit_Production_Delivery_Package_vFinal_20260216_20260216R1771264887.zip | 35 | yes | no | no | no | no | no | no | no | no | no | possible |
| Waqqit_Project_Organized_docs_bundle.zip | 29 | no | no | no | no | no | no | no | no | no | no | clean-or-docs-only |
| Waqqit_verified_bundle_20260216.zip | 7 | yes | no | no | no | no | no | no | no | no | no | possible |
| design_bible_20260308.zip | 16 | no | no | yes | no | no | no | no | no | no | no | clean-or-docs-only |
| waqqit-ai-agent-plus_0.2.1_verified.zip | 12 | no | no | no | no | no | no | no | no | no | no | possible |
| waqqit-core-0.2.0.zip | 18 | yes | no | no | no | no | no | no | no | no | no | clean-or-docs-only |
| waqqit-core_0.1.0_verified.zip | 32 | yes | no | no | no | no | no | no | no | no | no | clean-or-docs-only |
| waqqit-core_20260309.zip | 10 | yes | no | no | no | no | no | no | no | no | no | clean-or-docs-only |
| waqqit-github-repo.zip | 60 | yes | no | no | no | no | no | yes | no | no | no | possible |
| waqqit_exec_agent_full.zip | 26 | no | no | no | no | no | no | no | no | no | no | possible |
| waqqit_exec_agent_full_fixed.zip | 15 | no | no | no | no | no | no | no | no | no | no | possible |
| waqqit_final_stack_package.zip | 15 | no | no | no | no | no | no | no | no | no | no | possible |
| waqqit_final_stack_package_v1_1.zip | 33 | no | no | no | no | no | no | no | no | no | no | possible |
| waqqit_stage0_hotfix_20260309.zip | 10 | no | no | no | no | no | no | yes | no | yes | no | clean-or-docs-only |


> النسخة المهيكلة نفسها محفوظة أيضًا في:
- `docs/inventory/packages_inventory.csv`
- `docs/inventory/packages_inventory.json`

### 2.3) الحزم ذات التأثير الأعلى في القرار
| Package | What it contains | Decision |
|---|---|---|
| Waqqit_All_Packages_For_NewRepo_and_Codex_20260220.zip | Aggregator bundle containing the idea docs and most older baselines. | Use as corpus container only; not as runtime base. |
| Waqqit_Final_File_Pack_Staging_Autopilot_20260309.zip | Cleanest no-AI repo baseline for plugin/runtime/ops. | Adopt runtime plugin + core docs + workflows as primary technical base. |
| Waqqit_Final_Platform_File_Pack_20260309.zip | Only baseline that extends beyond plugin into design/tests/api/mobile/website. | Adopt as repository skeleton for final unified platform pack. |
| design_bible_20260308.zip | Most complete UI/UX corpus, extracted from brand/logo decisions. | Adopt as canonical design layer. |
| waqqit_stage0_hotfix_20260309.zip | Fixes false positives and script defects in guardrail scans. | Adopt scripts and PR scan immediately. |
| waqqit-core-0.2.0.zip | Older plugin with wider schema and AI-adjacent route family. | Reject as runtime base because it conflicts with P0. |
| waqqit-github-repo.zip | Historical repo snapshot including agent and releases. | Use only as historical comparison source. |
| waqqit_final_stack_package_v1_1.zip | AI bridge + external agent orchestration. | Reject from final runtime; document migration away from it. |
| waqqit_exec_agent_full_fixed.zip | External executive agent with worker/rag automation. | Reject from runtime and final pack due hosting/P0 mismatch. |


## 3. Deep Comparison Matrix
المعايير الثابتة في المقارنة:
- الالتزام بـ P0 (No AI runtime in plugin)
- الالتزام بالاستضافة المشتركة
- الحتمية وقابلية الاختبار
- جودة DB schema/migrations
- جودة REST/auth/nonce/caps
- جودة DevOps/CI/local runbook
- جودة UI/UX artifacts وملاءمتها لـ Bricks / WordPress

| Baseline | P0 | Shared Hosting | Determinism | DB/API | CI/Runbook | Design/UX | Platform Coverage | Result |
|---|---|---|---|---|---|---|---|---|
| Waqqit_Final_File_Pack_Staging_Autopilot_20260309 | 5/5 | 5/5 | 5/5 | 4/5 | 4/5 | 4/5 | 3/5 | Runtime winner |
| Waqqit_Final_Platform_File_Pack_20260309 | 5/5 | 5/5 | 5/5 | 4/5 | 4/5 | 4/5 | 5/5 | Repository skeleton winner |
| design_bible_20260308 | N/A | N/A | N/A | N/A | N/A | 5/5 | 5/5 | Design winner |
| waqqit_stage0_hotfix_20260309 | 5/5 | 5/5 | N/A | 5/5 | 5/5 | N/A | N/A | Guardrail winner |
| waqqit-core-0.2.0 | 1/5 | 2/5 | 2/5 | 4/5 | 2/5 | 1/5 | 1/5 | Rejected: AI routes + schema drift |
| waqqit-github-repo | 1/5 | 2/5 | 2/5 | 3/5 | 2/5 | 1/5 | 1/5 | Rejected: mixed agent/runtime repo |
| waqqit_final_stack_package_v1_1 | 0/5 | 0/5 | 1/5 | 3/5 | 1/5 | 1/5 | 0/5 | Rejected: AI bridge architecture |
| waqqit_exec_agent_full_fixed | 0/5 | 0/5 | 1/5 | 2/5 | 0/5 | 0/5 | 0/5 | Rejected: worker/RAG package |


## 4. Decision Log
### 4.1) Product definition and scope
- **Selected from:** `فكرة الموقع + الحزمة التقنية.docx` + `فكرة الموقع_.docx`
- **Why:** هما المصدران الوحيدان اللذان يحددان الفكرة الأصلية: جداول يومية/شهرية/سنوية، anchors للصلاة، تخصيص حسب persona، مكتبة قوالب، trackers، goals، app + website.
- **Rejected alternatives:** أي توسع تقني غير منصوص عليه في الفكرة الأصلية إلا إذا كان لازمًا للتنفيذ (مثل Docker, CI, scans).

### 4.2) Runtime repository skeleton
- **Selected from:** `Waqqit_Final_Platform_File_Pack_20260309.zip`
- **Why:** هي الوحيدة التي تحتوي plugin + docs + design + tests + mobile + api + website في شجرة واحدة.
- **How merged:** استُخدمت هذه الحزمة كهيكل أساسي ثم استُبدلت ملفات plugin/ops/workflows بالنسخة الأنظف والأكثر انضباطًا.

### 4.3) WordPress plugin runtime
- **Selected from:** `Waqqit_Final_File_Pack_Staging_Autopilot_20260309.zip` / `waqqit-core_20260309.zip`
- **Why:** plugin صغير، حتمي، ويحقق P0. يحتوي prayer cache + local fallback + scheduler + REST + admin + shortcode بدون أي AI routes.
- **Rejected:** `waqqit-core-0.2.0.zip` و`waqqit-core_0.1.0_verified.zip` لأنهما تاريخيًا مرتبطان ببنية أوسع، ونسخة `0.2.0` خصوصًا انحرفت إلى مخطط multi-tenant / jobs / AI-adjacent routes.

### 4.4) Ops scripts and PR guardrails
- **Selected from:** `waqqit_stage0_hotfix_20260309.zip`
- **Why:** أصلح العيوب التنفيذية الموجودة في scripts الأقدم: backslash زائد، false positive على كلمة `pragmatic`, وself-match في secret scanning.

### 4.5) Design layer
- **Selected from:** `design_bible_20260308.zip`
- **Why:** أكثر corpus تصميمًا اكتمالًا: product brief, personas, IA, flows, design system, components, web/mobile specs, microcopy, accessibility, Bricks mapping, wp-admin layouts.
- **Assumption:** بما أن `Logo Model.pdf` غير موجود، اعتُبر ملف design-system الناتج surrogate موثوقًا للشعار.

### 4.6) AI/agent packages
- **Rejected:** `waqqit_final_stack_package*.zip`, `waqqit_exec_agent_full*.zip`, `waqqit-ai-agent-plus_0.2.1_verified.zip`, أجزاء الـagent داخل `waqqit-github-repo.zip`
- **Why:** تخالف P0 وبيئة Shared Hosting؛ تضيف jobs/lease/complete/worker/rag patterns لا يمكن تشغيلها بأمان ولا باستمرارية على cPanel.

## 5. Smart Merge Summary
### 5.1) ما الذي تم دمجه؟
- هيكل repo واسع من `waqqit-platform`
- plugin runtime النظيف من `waqqit-core 20260309`
- guardrail scans/workflow من Stage0 hotfix
- design corpus الكامل من `design_bible_20260308`
- docs جديدة: Merge Report + Final Validation + Current Stack + Migration Guide ضمن نفس الحزمة

### 5.2) ما الذي تم حذفه؟ ولماذا؟
- كل agent / bridge / worker / ai-job artifacts من النسخة النهائية
- أي اعتماد على cron worker دائم أو daemon sidecar
- أي اقتراح React/Next runtime للواجهة الأساسية

### 5.3) ما الذي تم توحيده؟
- naming: `waqqit-platform-final-20260309` كحزمة واحدة
- docs: جميع الوثائق الحاكمة أصبحت تحت `docs/`
- design: جميع artifacts تحت `design/`
- runtime: plugin واحد فقط هو `wp-plugin/waqqit-core`
- workflows: staging autopilot only, production manual only

## 6. Changelog / Diff Summary
### 6.1) Added
- `docs/MERGE_REPORT.md`
- `docs/FINAL_VALIDATION.md`
- `docs/CURRENT_STACK_FROM_WORDPRESS_PDF.md`
- `docs/MIGRATION_GUIDE.md`
- `docs/CRITICAL_FILES_FULL.md`
- `docs/PROJECT_TREE.txt`

### 6.2) Replaced
- `design/*` placeholders replaced with full design-bible files
- `ops/scripts/*` replaced by hotfix versions
- `.github/workflows/pr-checks.yml` replaced by hotfix version
- `README_START_HERE.md` rewritten for final unified pack
- `api/postman/waqqit.postman_collection.json` expanded
- `db/schema.sql` rewritten from placeholder into executable reference DDL

### 6.3) Removed from final runtime scope
- AI bridge plugin
- AI jobs schema
- agent lease/complete endpoints
- worker/rag/sidecar assumptions

## 7. Breaking Changes
7.1) أي تكامل قديم كان يعتمد على `/wp-json/waqqit/v1/ai/*` لم يعد موجودًا.  
7.2) أي جداول قديمة مثل `wp_waqqit_ai_jobs` أو `wp_waqqit_tenants` أو `wp_waqqit_templates` ليست جزءًا من MVP runtime النهائي.  
7.3) لم يعد مسموحًا وجود أي AI indicator داخل `wp-plugin/waqqit-core/**`; هذا أصبح gate فاشل في PR checks.  
7.4) production deployment لم يعد workflow أوتوماتيكيًا؛ أصبح ZIP + checklist + manual release فقط.

## 8. Migration Steps
### 8.1) From AI-era packs to final no-AI runtime
1. خذ نسخة احتياطية من قاعدة البيانات والمجلد `wp-content/plugins/waqqit-core`.  
2. عطّل واحذف أي plugin باسم `waqqit-ai-bridge` أو ما شابهه.  
3. انسخ plugin الجديد فقط: `wp-plugin/waqqit-core`.  
4. لا تُنفّذ أي migrations لجداول AI jobs في الإنتاج الجديد.  
5. أعد ضبط صفحات Bricks لتستخدم `[waqqit_my_day]` وواجهات REST الحالية فقط.  
6. اختبر `/wp-json/waqqit/v1/health` ثم generate عبر الصفحة أو Postman.  
7. راقب logs وراجع checklist النهائي قبل النشر اليدوي.

### 8.2) From older 2026-02 packs to the unified 2026-03-09 pack
1. استبدل docs المتفرقة بالحزمة الموحدة الحالية.  
2. استبدل scripts القديمة بـ Stage0 hotfix scripts.  
3. استبدل design placeholders بملفات design bible الفعلية.  
4. استبدل README القديم بملف `README_START_HERE.md` الجديد.  
5. أعد بناء plugin ZIP من الشجرة النهائية قبل أي staging deploy.

## 9. Final Single Source of Truth
النسخة النهائية المعتمدة في هذه الحزمة هي:
- **Repo skeleton:** `Waqqit_Final_Platform_File_Pack_20260309`
- **Runtime plugin:** `Waqqit_Final_File_Pack_Staging_Autopilot_20260309` / `waqqit-core_20260309`
- **Ops hotfix:** `waqqit_stage0_hotfix_20260309`
- **Design system and UX:** `design_bible_20260308`
- **Product meaning and scope:** `فكرة الموقع + الحزمة التقنية.docx` + `فكرة الموقع_.docx`

```

FILE: /docs/MASTER_PLAN.md
```md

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
```

FILE: /docs/EXECUTION_PLAYBOOK.md
```md

# WAQQIT — EXECUTION PLAYBOOK (Unified Final Pack)

> هذا هو المسار التطبيقي الرسمي بعد توحيد الحزم.
> الترتيب الإلزامي: Stage 0 Local Guardrails → Stage 1 Plugin + DB → Stage 2 Prayer Pipeline → Stage 3 Bricks/UI hookup → Stage 4 Staging → Stage 5 Production manual.
> أي اختلاف بين playbook قديم وحزمة AI قديمة يُتجاهل لصالح هذه الوثيقة.

## 0) Definitions (first-use glossary)
- **Determinism / الحتمية:** نفس المدخلات تعطي نفس المخرجات دائمًا. مثال: نفس date + same tasks + same prayer times => same `inputs_hash`. نستخدمه حتى يكون التخطيط قابلًا للاختبار ولا يتغير عشوائيًا.  
- **Anchor / مرساة:** فترة ثابتة لا يجوز أن تتقاطع معها مهمة أخرى. مثال: نافذة صلاة الظهر. نستخدمها لأن الصلاة هي backbone اليوم.  
- **Fallback / بديل احتياطي:** مسار ثانٍ يعمل عند فشل المسار الأول. مثال: حساب محلي للمواقيت عند فشل AlAdhan. نستخدمه حتى لا يتعطل المنتج إذا فشل API.  
- **Nonce:** رمز تحقق قصير المدى يحمي طلبات WordPress من التزوير. نستخدمه في wp-admin والـshortcode generation.  
- **Shared Hosting:** استضافة مشتركة لا تسمح غالبًا بخدمات دائمة. نستخدم هذا القيد لتجنب workers وdaemons.



> الهدف: تشغيل Waqqit End-to-End محليًا (Local) ثم على Staging، ثم تجهيز Production manual release.
> كل Batch ينتهي بـ Expected Output + Quick Test + 5 Errors + DoD.

---

## Stage 0 — Governance + Repo + CI + Docker (P0 Guardrails)
### Batch 0.1 — وضع الريبو في المسار الصحيح
- Goal: وضع المشروع في `C:\waqqit\repo\waqqit-core`
- Requirements: لديك ملف ZIP النهائي.
- GUI:
  1) Win+E → افتح `C:\waqqit\repo`
  2) أنشئ مجلد `waqqit-core`
  3) Extract ZIP داخله
- CLI:
  - `cd C:\waqqit\repo\waqqit-core`
- Paths: (لا تعدّل أي شيء)
- Expected Output: ترى `ops/` و`wp-plugin/` و`.github/`
- Quick Test:
  - `dir ops; dir wp-plugin`
- 5 Errors:
  1) الملفات داخل مجلد زائد → انقلها مستوى للأعلى
  2) المسار خطأ → استخدم المسار الثابت أعلاه
  3) zip تالف → أعد التحميل
  4) امتداد الملفات مخفي → فعّل extensions
  5) PowerShell لا يفتح في المكان → Shift+Right click → Open PowerShell here
- DoD: structure موجود ✅

### Batch 0.2 — تشغيل فحوصات الحراسة (No-AI + Secrets)
- Goal: التأكد أن P0 وSecrets policy تعمل قبل أي تطوير.
- When/Where: PowerShell داخل `C:\waqqit\repo\waqqit-core`
- Commands:
  - `powershell -ExecutionPolicy Bypass -File .\ops\scripts\scan_no_ai.ps1`
  - `powershell -ExecutionPolicy Bypass -File .\ops\scripts\scan_secrets.ps1`
- Paths: لا شيء
- Expected Output: رسائل OK خضراء
- Quick Test:
  - إعادة تشغيل نفس الأمرين ويظلان OK
- 5 Errors:
  1) policy blocked → استخدم ExecutionPolicy Bypass
  2) script missing → أعد استخراج الحزمة
  3) scan_no_ai فشل → لا تضع مؤشرات AI داخل plugin runtime
  4) scan_secrets فشل → احذف النص الحساس فورًا
  5) encoding issues → احفظ الملفات UTF-8
- DoD: PASS ✅

### Batch 0.3 — تثبيت Git (إن لم يكن مثبتًا) + تهيئة repo
- Goal: يكون عندك commits/branches وPR workflow.
- GUI:
  1) ثبّت Git for Windows
- CLI:
  - `git --version`
  - `git status`
- Expected Output: يظهر إصدار Git، وgit status يعمل.
- 5 Errors:
  1) git not recognized → restart terminal
  2) repo not initialized → `git init`
  3) line endings warnings → اتركها default
  4) permission errors → شغّل PowerShell كـUser عادي
  5) path spaces → استخدم المسار الثابت
- DoD: git يعمل ✅

### Batch 0.4 — Docker Check + تشغيل WordPress محليًا
- Goal: تشغيل WP محليًا لاختبار plugin قبل staging.
- Docker check:
  - `docker --version`
  - `docker compose version`
- Start:
  - `copy .\.env.example .\.env`
  - `docker compose up -d`
  - `docker compose ps`
- Expected Output: services running (wp/db/wpcli)
- Quick Test:
  - افتح: `http://localhost:8080`
- 5 Errors:
  1) docker not installed → ثبّت Docker Desktop
  2) WSL2 not enabled → Docker Desktop سيطلب تفعيلها
  3) port 8080 in use → غيّر WP_PORT في .env
  4) volumes permission → restart Docker Desktop
  5) db not healthy → انتظر 20 ثانية ثم `docker compose logs db`
- DoD: صفحة تثبيت WP تظهر ✅

### Batch 0.5 — CI visibility (GitHub Actions)
- Goal: فهم أين سترى checks لاحقًا.
- Steps:
  1) ارفع repo إلى GitHub (new repo)
  2) افتح PR → تبويب Checks
- Local alternative:
  - `powershell -ExecutionPolicy Bypass -File .\ops\scripts\smoke.ps1`
- DoD: تعرف مكان checks ✅

---

## Stage 1 — Plugin Bootstrap + DB install/upgrade + Health
### Batch 1.1 — تثبيت WordPress (Wizard) + تفعيل Waqqit Core
- Goal: plugin active + menu يظهر.
- GUI:
  1) افتح `http://localhost:8080`
  2) أكمل WP install (Site title/admin user/pass)
  3) wp-admin → Plugins → Activate “Waqqit Core”
- Expected Output:
  - قائمة “Waqqit” تظهر في wp-admin
- Quick Test:
  - افتح: `http://localhost:8080/wp-json/waqqit/v1/health`
- 5 Errors:
  1) plugin لا يظهر → تأكد volume mapping في docker-compose
  2) white screen → افحص wp logs: `docker compose logs wp`
  3) DB connection error → `docker compose ps` ثم restart
  4) permalinks → غير مطلوب الآن
  5) health 404 → تأكد plugin activated
- DoD: health ok=true ✅

### Batch 1.2 — التحقق من الجداول + schema_version
- Goal: تأكيد dbDelta أنشأ الجداول.
- Where: PowerShell
- Commands:
  - `docker compose exec wpcli wp db tables --path=/var/www/html | findstr waqqit`
  - `docker compose exec wpcli wp option get waqqit_schema_version --path=/var/www/html`
- Expected Output:
  - جدولين: waqqit_prayer_cache + waqqit_schedule_instances
  - schema_version = 1
- 5 Errors:
  1) wpcli container not running → `docker compose ps`
  2) findstr no output → يعني الجداول لم تُنشأ: أعد تفعيل plugin
  3) option empty → أعد activate
  4) permission issue → restart containers
  5) wrong path → استخدم /var/www/html
- DoD: الجداول موجودة ✅

---

## Stage 2 — Prayer Pipeline (cache → AlAdhan → local fallback)
### Batch 2.1 — ضبط Settings (تشغيل الحالتين)
- Goal: إعدادات الصلاة + fallback جاهزة.
- GUI:
  1) wp-admin → Waqqit → أدخل City/Country/Method/School
  2) أدخل lat/lng/tz للفallback
  3) Save
- Expected Output: Saved notice
- Quick Test:
  - health لا يزال ok=true
- Errors:
  1) menu Waqqit غير موجود → plugin غير مفعّل
  2) nonce failed → refresh page
  3) save لا يعمل → تحقق manage_options user
  4) tz غير صحيح → أدخله رقمًا (2.0)
  5) lat/lng غير أرقام → استخدم أرقام عشرية
- DoD: settings محفوظة ✅

### Batch 2.2 — إثبات الحالة الأولى (API) + الكاش
- Goal: API يعمل مرة + cache يعمل مرة ثانية.
- Steps:
  1) افتح صفحة Bricks لاحقًا أو استخدم shortcode page (Stage 6). الآن: استخدم REST generate عبر واجهة shortcode داخل wp (أبسط).
  2) أنشئ Page جديدة في WP وضع shortcode: `[waqqit_my_day]` ثم افتحها وأضغط Generate.
- Expected Output:
  - رسالة Generated. Source: aladhan (أول مرة)
  - ثم Generated. Source: cache:aladhan (ثاني مرة)
- Quick Test:
  - `docker compose exec wpcli wp db query "SELECT COUNT(*) FROM wp_waqqit_prayer_cache" --path=/var/www/html`
- 5 Errors:
  1) API blocked → انتظر/أعد التجربة
  2) city/country غير صحيح → صححهما
  3) SSL error → check container time
  4) cache table empty → verify db table name prefix
  5) لا تظهر source → تحقق من shortcode.php
- DoD: aladhan + cache ✅

### Batch 2.3 — إثبات الحالة الثانية (Fallback)
- Goal: fallback يعمل عند فشل API.
- Steps:
  1) غيّر City إلى قيمة خاطئة (مثال: Xxxxxx) واحفظ.
  2) Generate مرة ثانية.
- Expected Output:
  - Source: local_fallback
- Quick Test:
  - تحقق من prayer_cache أن source=local_fallback
- 5 Errors:
  1) ما زال aladhan → لم يفشل API (city ما زال مقبول)
  2) لا يظهر fallback → lat/lng/tz ناقصة
  3) timings null → تحقق من praytimes.php
  4) caching يكرر source قديم → امسح cache row لليوم
  5) timezone mismatch → هذا fallback تقريبي (baseline)
- DoD: local_fallback ✅

---

## Stage 3 — Deterministic Scheduler + inputs_hash
### Batch 3.1 — Test determinism (same inputs)
- Goal: نفس inputs => نفس hash.
- Steps:
  1) Generate مرتين بدون تغيير أي إعداد.
- Expected Output:
  - inputs_hash ثابت
- Quick Test:
  - Instances endpoint يعرض نفس inputs_hash للـdate
- DoD: hash ثابت ✅

---

## Stage 4 — Storage + REST
### Batch 4.1 — Instances list
- Goal: قراءة آخر الخطط.
- Steps:
  1) افتح: `/wp-json/waqqit/v1/instances?date=YYYY-MM-DD` (وأنت logged in)
- Expected Output: item with schedule blocks
- DoD: REST يعمل ✅

---

## Stage 5 — Admin UI (Nonce/Caps)
- Already baseline in plugin. Hardening لاحقًا: validation + better inputs.

---

## Stage 6 — Shortcode + Bricks integration
### Batch 6.1 — صفحة Bricks “My Day”
- Goal: صفحة رسمية تعرض اليوم.
- Steps:
  1) Bricks → New page “My Day”
  2) Add shortcode element: `[waqqit_my_day]`
- Expected Output: timeline blocks visible
- DoD: view works ✅

---

## Stage 9 — Staging Autopilot
### Batch 9.1 — GitHub Environments + Secrets
- Goal: deploy to staging only.
- Steps:
  1) Settings → Environments → create `staging`
  2) Add secrets:
     - STAGING_SSH_HOST, STAGING_SSH_USER, STAGING_SSH_PORT, STAGING_SSH_KEY
     - STAGING_PLUGIN_PATH, STAGING_TMP_PATH
  3) Push to main → workflow deploy-staging runs
- Expected Output: artifact + deploy + waqqit-core.prev rollback folder
- DoD: staging updated ✅

---

## Stage 10 — Production manual release
- Goal: no automation to prod.
- Steps:
  1) build zip from wp-plugin/waqqit-core
  2) upload manually
  3) run health
- DoD: prod ok ✅
```

FILE: /docs/LOVABLE_PROMPT_PACK.md
```md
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

```

FILE: /docs/FINAL_VALIDATION.md
```md
# (E) Final Validation Checklist

## 1. P0 / Runtime purity
- [ ] `wp-plugin/waqqit-core/**` contains no AI runtime indicators.
- [ ] No `/ai/*` endpoints exist in the final plugin.
- [ ] No worker, lease, queue, or agent sidecar is required for MVP runtime.

## 2. Local run
- [ ] `.env` copied from `.env.example`
- [ ] `docker compose up -d` succeeds
- [ ] WordPress installer opens at `http://localhost:8080`
- [ ] Plugin activates without fatal error
- [ ] `/wp-json/waqqit/v1/health` returns `ok=true`

## 3. Core functional checks
- [ ] Generate stores exactly one schedule row per user/date
- [ ] Prayer source shows one of: `aladhan`, `cache:*`, `local_fallback`
- [ ] Anchors respect `-5 / +10 / nearest 5 minutes`
- [ ] Same inputs produce same `inputs_hash`

## 4. Security and governance
- [ ] `scan_no_ai.ps1` passes
- [ ] `scan_secrets.ps1` passes
- [ ] `smoke.ps1` passes
- [ ] Admin save requires nonce + `manage_options`
- [ ] No secrets committed to repo

## 5. DB and API
- [ ] `wp_waqqit_schedule_instances` exists
- [ ] `wp_waqqit_prayer_cache` exists
- [ ] REST routes `health`, `generate`, `instances` respond as designed

## 6. Docs and design completeness
- [ ] Merge report exists and is current
- [ ] Master plan exists and matches runtime constraints
- [ ] Execution playbook is step-by-step and current
- [ ] Design folder contains personas, IA, flows, design system, components, web/mobile specs, microcopy, accessibility, Bricks mapping
- [ ] Lovable prompt pack exists and forbids React/Next runtime assumptions

## 7. Staging and production
- [ ] Staging workflow is configured through GitHub Secrets only
- [ ] Production release is ZIP + manual checklist only
- [ ] Rollback path is documented

```

FILE: /db/schema.sql
```sql
-- Waqqit reference schema
-- Runtime source of truth remains dbDelta inside the plugin.
-- This SQL file exists for review, onboarding, and staging verification.

CREATE TABLE IF NOT EXISTS `wp_waqqit_schedule_instances` (
  `id` BIGINT UNSIGNED NOT NULL AUTO_INCREMENT,
  `user_id` BIGINT UNSIGNED NOT NULL,
  `date_ymd` CHAR(10) NOT NULL,
  `inputs_hash` CHAR(64) NOT NULL,
  `schedule_json` LONGTEXT NOT NULL,
  `created_at` DATETIME NOT NULL,
  `updated_at` DATETIME NOT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `uniq_user_date` (`user_id`, `date_ymd`),
  KEY `idx_user` (`user_id`),
  KEY `idx_date` (`date_ymd`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

CREATE TABLE IF NOT EXISTS `wp_waqqit_prayer_cache` (
  `id` BIGINT UNSIGNED NOT NULL AUTO_INCREMENT,
  `date_ymd` CHAR(10) NOT NULL,
  `city` VARCHAR(190) NOT NULL,
  `country` VARCHAR(190) NOT NULL,
  `method_id` INT NOT NULL,
  `school` INT NOT NULL DEFAULT 0,
  `timings_json` LONGTEXT NOT NULL,
  `source` VARCHAR(50) NOT NULL,
  `fetched_at` DATETIME NOT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `uniq_lookup` (`date_ymd`, `city`, `country`, `method_id`, `school`),
  KEY `idx_date` (`date_ymd`),
  KEY `idx_city_country` (`city`, `country`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- Post-MVP reference tables (not active runtime yet)
-- They are intentionally documented here instead of shipping dbDelta migrations.
-- Future candidates:
-- wp_waqqit_tasks
-- wp_waqqit_templates
-- wp_waqqit_trackers
-- wp_waqqit_goals

```

FILE: /.github/workflows/pr-checks.yml
```yml
name: PR Checks (P0 + Secrets + Smoke)

on:
  pull_request:
    types: [opened, synchronize, reopened]

jobs:
  checks:
    runs-on: ubuntu-latest
    steps:
      - uses: actions/checkout@v4

      - name: P0 No-AI scan (must fail)
        run: |
          set -e
          TARGET="wp-plugin/waqqit-core"
          PATTERN="(ollama|openai|anthropic|gemini|llm|langchain|llamaindex)"
          if grep -RInE "$PATTERN" "$TARGET"; then
            echo "❌ AI runtime indicator found in plugin runtime."
            exit 1
          fi
          echo "✅ No AI runtime indicators found."

      - name: Secrets scan (must fail)
        run: |
          set -e
          FILES=$(find . -type f \
            -not -path './ops/scripts/*' \
            -not -path './.github/workflows/*')
          PATTERNS=(
            "BEGIN OPENSSH PRIVATE KEY"
            "BEGIN RSA PRIVATE KEY"
            "AKIA[0-9A-Z]{16}"
            "ghp_[A-Za-z0-9]{30,}"
            "github_pat_[A-Za-z0-9_]{20,}"
            "xox[baprs]-[A-Za-z0-9-]{10,}"
            "AIza[0-9A-Za-z\-_]{35}"
          )
          for p in "${PATTERNS[@]}"; do
            if grep -InE "$p" $FILES; then
              echo "❌ Potential secret found for pattern: $p"
              exit 1
            fi
          done
          echo "✅ No secrets found."

      - name: Smoke (file existence)
        run: |
          set -e
          test -f wp-plugin/waqqit-core/waqqit-core.php
          test -f wp-plugin/waqqit-core/includes/db.php
          test -f wp-plugin/waqqit-core/includes/prayer.php
          test -f wp-plugin/waqqit-core/includes/scheduler.php
          test -f wp-plugin/waqqit-core/includes/rest.php
          test -f wp-plugin/waqqit-core/includes/admin.php
          test -f wp-plugin/waqqit-core/includes/shortcode.php
          echo "✅ Smoke OK."

```

FILE: /.github/workflows/deploy-staging.yml
```yml
name: Deploy to Staging (Manual approve via Environment)

on:
  push:
    branches: [ main ]

jobs:
  build-and-deploy:
    runs-on: ubuntu-latest
    environment: staging
    steps:
      - uses: actions/checkout@v4

      - name: Build plugin ZIP
        run: |
          set -e
          cd wp-plugin
          zip -r waqqit-core.zip waqqit-core
          mv waqqit-core.zip ..

      - name: Upload artifact
        uses: actions/upload-artifact@v4
        with:
          name: waqqit-core
          path: waqqit-core.zip

      - name: Deploy via SFTP (recommended)
        if: ${{ secrets.STAGING_SSH_HOST != '' }}
        uses: appleboy/scp-action@v0.1.7
        with:
          host: ${{ secrets.STAGING_SSH_HOST }}
          username: ${{ secrets.STAGING_SSH_USER }}
          port: ${{ secrets.STAGING_SSH_PORT }}
          key: ${{ secrets.STAGING_SSH_KEY }}
          source: "waqqit-core.zip"
          target: ${{ secrets.STAGING_TMP_PATH }}

      - name: Remote install (requires SSH)
        if: ${{ secrets.STAGING_SSH_HOST != '' }}
        uses: appleboy/ssh-action@v1.0.3
        with:
          host: ${{ secrets.STAGING_SSH_HOST }}
          username: ${{ secrets.STAGING_SSH_USER }}
          port: ${{ secrets.STAGING_SSH_PORT }}
          key: ${{ secrets.STAGING_SSH_KEY }}
          script: |
            set -e
            cd "${{ secrets.STAGING_TMP_PATH }}"
            unzip -o waqqit-core.zip -d .
            PLUGINS_DIR="${{ secrets.STAGING_PLUGIN_PATH }}"
            if [ -d "$PLUGINS_DIR/waqqit-core" ]; then
              rm -rf "$PLUGINS_DIR/waqqit-core.prev" || true
              mv "$PLUGINS_DIR/waqqit-core" "$PLUGINS_DIR/waqqit-core.prev"
            fi
            rm -rf "$PLUGINS_DIR/waqqit-core"
            mv "./waqqit-core" "$PLUGINS_DIR/waqqit-core"
            echo "Deployed. Previous kept as waqqit-core.prev"

```

FILE: /ops/scripts/scan_no_ai.ps1
```ps1
$ErrorActionPreference = "Stop"

$target = "wp-plugin\waqqit-core"
$patterns = @(
  "ollama",
  "openai",
  "anthropic",
  "gemini",
  "llm",
  "langchain",
  "llamaindex"
)

Write-Host "Scanning $target for AI runtime indicators..."

foreach ($pat in $patterns) {
  $hits = Select-String -Path "$target\**\*" -Pattern $pat -SimpleMatch -ErrorAction SilentlyContinue
  if ($hits) {
    Write-Host "FAILED: Found '$pat' in plugin runtime:" -ForegroundColor Red
    $hits | ForEach-Object { Write-Host $_.Path ":" $_.LineNumber ":" $_.Line }
    exit 1
  }
}

Write-Host "OK: No AI runtime indicators found." -ForegroundColor Green

```

FILE: /ops/scripts/scan_secrets.ps1
```ps1
$ErrorActionPreference = "Stop"

$patterns = @(
  "BEGIN OPENSSH PRIVATE KEY",
  "BEGIN RSA PRIVATE KEY",
  "AKIA[0-9A-Z]{16}",
  "ghp_[A-Za-z0-9]{30,}",
  "github_pat_[A-Za-z0-9_]{20,}",
  "xox[baprs]-[A-Za-z0-9-]{10,}",
  "AIza[0-9A-Za-z\-_]{35}"
)

$files = Get-ChildItem -Path . -Recurse -File -ErrorAction SilentlyContinue | Where-Object {
  $_.FullName -notmatch "[\\/]ops[\\/]scripts[\\/]" -and
  $_.FullName -notmatch "[\\/]\.github[\\/]workflows[\\/]"
}

Write-Host "Scanning repo for secrets patterns..."

foreach ($pat in $patterns) {
  $hits = $files | Select-String -Pattern $pat -ErrorAction SilentlyContinue
  if ($hits) {
    Write-Host "FAILED: Potential secret found for pattern: $pat" -ForegroundColor Red
    $hits | ForEach-Object { Write-Host $_.Path ":" $_.LineNumber ":" $_.Line }
    exit 1
  }
}

Write-Host "OK: No secrets patterns found." -ForegroundColor Green

```

FILE: /ops/scripts/smoke.ps1
```ps1
$ErrorActionPreference = "Stop"

Write-Host "== Waqqit Smoke =="

$repo = (Get-Location).Path
$paths = @(
  "ops\scripts\scan_no_ai.ps1",
  "ops\scripts\scan_secrets.ps1",
  "wp-plugin\waqqit-core\waqqit-core.php",
  "wp-plugin\waqqit-core\includes\db.php",
  "wp-plugin\waqqit-core\includes\prayer.php",
  "wp-plugin\waqqit-core\includes\scheduler.php",
  "wp-plugin\waqqit-core\includes\rest.php",
  "wp-plugin\waqqit-core\includes\admin.php",
  "wp-plugin\waqqit-core\includes\shortcode.php"
)

foreach ($p in $paths) {
  if (-not (Test-Path (Join-Path $repo $p))) {
    Write-Host "Missing: $p" -ForegroundColor Red
    exit 1
  }
}

Write-Host "OK: Required files exist." -ForegroundColor Green

```

FILE: /wp-plugin/waqqit-core/waqqit-core.php
```php
<?php
/**
 * Plugin Name: Waqqit Core
 * Description: Prayer-aware deterministic day planner (NO AI runtime). Generates DayPlan JSON and renders via shortcode.
 * Version: 1.0.0
 * Author: Waqqit
 * Text Domain: waqqit-core
 */

if (!defined('ABSPATH')) exit;

define('WAQQIT_CORE_VERSION', '1.0.0');
define('WAQQIT_CORE_TEXTDOMAIN', 'waqqit-core');
define('WAQQIT_CORE_PATH', plugin_dir_path(__FILE__));
define('WAQQIT_CORE_URL', plugin_dir_url(__FILE__));

require_once WAQQIT_CORE_PATH . 'includes/constants.php';
require_once WAQQIT_CORE_PATH . 'includes/i18n.php';
require_once WAQQIT_CORE_PATH . 'includes/db.php';
require_once WAQQIT_CORE_PATH . 'includes/prayer.php';
require_once WAQQIT_CORE_PATH . 'includes/scheduler.php';
require_once WAQQIT_CORE_PATH . 'includes/rest.php';
require_once WAQQIT_CORE_PATH . 'includes/admin.php';
require_once WAQQIT_CORE_PATH . 'includes/shortcode.php';

register_activation_hook(__FILE__, 'waqqit_core_activate');
function waqqit_core_activate() {
  waqqit_core_db_install();
}

add_action('plugins_loaded', function () {
  waqqit_core_load_textdomain();
  waqqit_core_db_upgrade_if_needed();
  waqqit_core_register_rest_routes();
  waqqit_core_register_admin();
  waqqit_core_register_shortcodes();
});

```

FILE: /wp-plugin/waqqit-core/includes/constants.php
```php
<?php
if (!defined('ABSPATH')) exit;

define('WAQQIT_CORE_SCHEMA_VERSION', 1);
define('WAQQIT_CORE_OPT_SCHEMA_VERSION', 'waqqit_schema_version');

define('WAQQIT_CORE_OPT_SETTINGS', 'waqqit_settings_v1');

define('WAQQIT_CORE_TABLE_INSTANCES_SUFFIX', 'waqqit_schedule_instances');
define('WAQQIT_CORE_TABLE_PRAYER_CACHE_SUFFIX', 'waqqit_prayer_cache');

```

FILE: /wp-plugin/waqqit-core/includes/db.php
```php
<?php
if (!defined('ABSPATH')) exit;

function waqqit_core_table($suffix) {
  global $wpdb;
  return $wpdb->prefix . $suffix;
}

function waqqit_core_db_install() {
  global $wpdb;
  require_once ABSPATH . 'wp-admin/includes/upgrade.php';

  $charset = $wpdb->get_charset_collate();

  $table_instances = waqqit_core_table(WAQQIT_CORE_TABLE_INSTANCES_SUFFIX);
  $sql_instances = "CREATE TABLE IF NOT EXISTS `$table_instances` (
    `id` BIGINT UNSIGNED NOT NULL AUTO_INCREMENT,
    `user_id` BIGINT UNSIGNED NOT NULL,
    `date_ymd` CHAR(10) NOT NULL,
    `inputs_hash` CHAR(64) NOT NULL,
    `schedule_json` LONGTEXT NOT NULL,
    `created_at` DATETIME NOT NULL,
    `updated_at` DATETIME NOT NULL,
    PRIMARY KEY (`id`),
    UNIQUE KEY `uniq_user_date` (`user_id`, `date_ymd`),
    KEY `idx_user` (`user_id`),
    KEY `idx_date` (`date_ymd`)
  ) $charset;";

  $table_prayer = waqqit_core_table(WAQQIT_CORE_TABLE_PRAYER_CACHE_SUFFIX);
  $sql_prayer = "CREATE TABLE IF NOT EXISTS `$table_prayer` (
    `id` BIGINT UNSIGNED NOT NULL AUTO_INCREMENT,
    `date_ymd` CHAR(10) NOT NULL,
    `city` VARCHAR(190) NOT NULL,
    `country` VARCHAR(190) NOT NULL,
    `method_id` INT NOT NULL,
    `school` INT NOT NULL DEFAULT 0,
    `timings_json` LONGTEXT NOT NULL,
    `source` VARCHAR(50) NOT NULL,
    `fetched_at` DATETIME NOT NULL,
    PRIMARY KEY (`id`),
    UNIQUE KEY `uniq_lookup` (`date_ymd`, `city`, `country`, `method_id`, `school`),
    KEY `idx_date` (`date_ymd`),
    KEY `idx_city_country` (`city`, `country`)
  ) $charset;";

  dbDelta($sql_instances);
  dbDelta($sql_prayer);

  update_option(WAQQIT_CORE_OPT_SCHEMA_VERSION, WAQQIT_CORE_SCHEMA_VERSION, false);
}

function waqqit_core_db_upgrade_if_needed() {
  $current = intval(get_option(WAQQIT_CORE_OPT_SCHEMA_VERSION, 0));
  if ($current >= WAQQIT_CORE_SCHEMA_VERSION) return;
  waqqit_core_db_install();
}

```

FILE: /wp-plugin/waqqit-core/includes/prayer.php
```php
<?php
if (!defined('ABSPATH')) exit;

require_once WAQQIT_CORE_PATH . 'includes/praytimes.php';

function waqqit_time_round5($hhmm) {
  if (!preg_match('/^(\d{2}):(\d{2})$/', $hhmm, $m)) return $hhmm;
  $h = intval($m[1]); $min = intval($m[2]);
  $total = $h * 60 + $min;
  $rounded = intdiv($total + 2, 5) * 5; // nearest 5 minutes
  $rounded = $rounded % (24 * 60);
  $rh = intdiv($rounded, 60);
  $rm = $rounded % 60;
  return sprintf('%02d:%02d', $rh, $rm);
}

function waqqit_time_add_minutes($hhmm, $delta) {
  if (!preg_match('/^(\d{2}):(\d{2})$/', $hhmm, $m)) return $hhmm;
  $h = intval($m[1]); $min = intval($m[2]);
  $total = ($h * 60 + $min + intval($delta)) % (24 * 60);
  if ($total < 0) $total += 24 * 60;
  $rh = intdiv($total, 60);
  $rm = $total % 60;
  return sprintf('%02d:%02d', $rh, $rm);
}

function waqqit_prayer_cache_get($date_ymd, $city, $country, $method_id, $school) {
  global $wpdb;
  $table = waqqit_core_table(WAQQIT_CORE_TABLE_PRAYER_CACHE_SUFFIX);
  $sql = $wpdb->prepare(
    "SELECT timings_json, source FROM `$table`
     WHERE date_ymd=%s AND city=%s AND country=%s AND method_id=%d AND school=%d
     LIMIT 1",
    $date_ymd, $city, $country, intval($method_id), intval($school)
  );
  $row = $wpdb->get_row($sql, ARRAY_A);
  if (!$row) return null;
  $timings = json_decode($row['timings_json'], true);
  if (!is_array($timings)) return null;
  return array('timings' => $timings, 'source' => $row['source']);
}

function waqqit_prayer_cache_put($date_ymd, $city, $country, $method_id, $school, $timings, $source) {
  global $wpdb;
  $table = waqqit_core_table(WAQQIT_CORE_TABLE_PRAYER_CACHE_SUFFIX);
  $now = gmdate('Y-m-d H:i:s');

  $wpdb->query($wpdb->prepare(
    "DELETE FROM `$table` WHERE date_ymd=%s AND city=%s AND country=%s AND method_id=%d AND school=%d",
    $date_ymd, $city, $country, intval($method_id), intval($school)
  ));

  $wpdb->insert($table, array(
    'date_ymd' => $date_ymd,
    'city' => $city,
    'country' => $country,
    'method_id' => intval($method_id),
    'school' => intval($school),
    'timings_json' => wp_json_encode($timings),
    'source' => sanitize_text_field($source),
    'fetched_at' => $now,
  ), array('%s','%s','%s','%d','%d','%s','%s','%s'));
}

function waqqit_prayer_fetch_aladhan($date_ymd, $city, $country, $method_id, $school) {
  $dt = DateTime::createFromFormat('Y-m-d', $date_ymd, new DateTimeZone('UTC'));
  if (!$dt) return null;
  $date_param = $dt->format('d-m-Y');

  $url = add_query_arg(array(
    'city' => $city,
    'country' => $country,
    'method' => intval($method_id),
    'school' => intval($school),
  ), "https://api.aladhan.com/v1/timingsByCity/$date_param");

  $resp = wp_remote_get($url, array(
    'timeout' => 8,
    'redirection' => 2,
    'headers' => array('Accept' => 'application/json'),
  ));
  if (is_wp_error($resp)) return null;
  $code = wp_remote_retrieve_response_code($resp);
  if ($code < 200 || $code >= 300) return null;

  $body = wp_remote_retrieve_body($resp);
  $json = json_decode($body, true);
  if (!is_array($json)) return null;
  if (!isset($json['data']['timings']) || !is_array($json['data']['timings'])) return null;

  $raw = $json['data']['timings'];
  $keys = array('Fajr','Dhuhr','Asr','Maghrib','Isha');
  $out = array();
  foreach ($keys as $k) {
    if (!isset($raw[$k])) return null;
    if (preg_match('/^(\d{2}:\d{2})/', $raw[$k], $m)) $out[$k] = $m[1];
    else return null;
  }
  return $out;
}

function waqqit_prayer_local_fallback($date_ymd, $lat, $lng, $tz, $method_id) {
  $calc = new Waqqit_Prays($lat, $lng, $tz, $method_id);
  return $calc->calculate($date_ymd);
}

function waqqit_prayer_get_timings($date_ymd, $settings) {
  $city = sanitize_text_field($settings['city'] ?? 'Cairo');
  $country = sanitize_text_field($settings['country'] ?? 'Egypt');
  $method_id = intval($settings['method_id'] ?? 5);
  $school = intval($settings['school'] ?? 0);

  $cache = waqqit_prayer_cache_get($date_ymd, $city, $country, $method_id, $school);
  if ($cache) return array('timings' => $cache['timings'], 'source' => 'cache:' . $cache['source']);

  $api = waqqit_prayer_fetch_aladhan($date_ymd, $city, $country, $method_id, $school);
  if ($api) {
    waqqit_prayer_cache_put($date_ymd, $city, $country, $method_id, $school, $api, 'aladhan');
    return array('timings' => $api, 'source' => 'aladhan');
  }

  $lat = floatval($settings['lat'] ?? 30.0444);
  $lng = floatval($settings['lng'] ?? 31.2357);
  $tz  = floatval($settings['tz']  ?? 2.0);

  $local = waqqit_prayer_local_fallback($date_ymd, $lat, $lng, $tz, $method_id);
  if ($local) {
    waqqit_prayer_cache_put($date_ymd, $city, $country, $method_id, $school, $local, 'local_fallback');
    return array('timings' => $local, 'source' => 'local_fallback');
  }

  return array('timings' => null, 'source' => 'none');
}

function waqqit_prayer_timings_to_anchors($timings) {
  if (!is_array($timings)) return array();
  $anchors = array();
  $map = array('Fajr'=>'fajr','Dhuhr'=>'dhuhr','Asr'=>'asr','Maghrib'=>'maghrib','Isha'=>'isha');
  foreach ($map as $k => $id) {
    if (!isset($timings[$k])) continue;
    $adhan = $timings[$k];
    $start = waqqit_time_round5(waqqit_time_add_minutes($adhan, -5));
    $end   = waqqit_time_round5(waqqit_time_add_minutes($adhan, 10));
    $anchors[] = array(
      'id'=>$id,'type'=>'prayer','name'=>$k,'adhan'=>$adhan,'start'=>$start,'end'=>$end
    );
  }
  return $anchors;
}

```

FILE: /wp-plugin/waqqit-core/includes/scheduler.php
```php
<?php
if (!defined('ABSPATH')) exit;

function waqqit_deep_ksort($value) {
  if (is_array($value)) {
    $is_assoc = array_keys($value) !== range(0, count($value) - 1);
    if ($is_assoc) {
      ksort($value);
      foreach ($value as $k => $v) $value[$k] = waqqit_deep_ksort($v);
      return $value;
    }
    $out = array();
    foreach ($value as $v) $out[] = waqqit_deep_ksort($v);
    return $out;
  }
  return $value;
}

function waqqit_canonicalize_inputs($inputs) {
  $out = $inputs;

  $tasks = $out['tasks'] ?? array();
  if (is_array($tasks)) {
    usort($tasks, function($a, $b) {
      $pa = intval($a['priority'] ?? 0);
      $pb = intval($b['priority'] ?? 0);
      if ($pa !== $pb) return ($pb <=> $pa);
      $ta = strtolower(strval($a['title'] ?? ''));
      $tb = strtolower(strval($b['title'] ?? ''));
      if ($ta !== $tb) return ($ta <=> $tb);
      $da = intval($a['duration_min'] ?? 0);
      $db = intval($b['duration_min'] ?? 0);
      return ($da <=> $db);
    });
  }
  $out['tasks'] = $tasks;

  $anchors = $out['anchors'] ?? array();
  if (is_array($anchors)) {
    usort($anchors, function($a, $b) {
      $sa = strval($a['start'] ?? '00:00');
      $sb = strval($b['start'] ?? '00:00');
      if ($sa !== $sb) return ($sa <=> $sb);
      return (strval($a['id'] ?? '') <=> strval($b['id'] ?? ''));
    });
  }
  $out['anchors'] = $anchors;

  $out['date_ymd'] = sanitize_text_field($out['date_ymd'] ?? gmdate('Y-m-d'));
  return $out;
}

function waqqit_inputs_hash($canonical_inputs) {
  $sorted = waqqit_deep_ksort($canonical_inputs);
  $json = wp_json_encode($sorted, JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE);
  return hash('sha256', $json);
}

function waqqit_hhmm_to_minutes($hhmm) {
  if (!preg_match('/^(\d{2}):(\d{2})$/', $hhmm, $m)) return 0;
  return intval($m[1]) * 60 + intval($m[2]);
}

function waqqit_minutes_to_hhmm($min) {
  $min = $min % (24*60);
  if ($min < 0) $min += 24*60;
  $h = intdiv($min, 60);
  $m = $min % 60;
  return sprintf('%02d:%02d', $h, $m);
}

function waqqit_build_dayplan($inputs) {
  $inputs = waqqit_canonicalize_inputs($inputs);
  $hash = waqqit_inputs_hash($inputs);

  $date = $inputs['date_ymd'];
  $sleep_start = sanitize_text_field($inputs['sleep_start'] ?? '23:00');
  $sleep_end = sanitize_text_field($inputs['sleep_end'] ?? '06:00');
  $anchors = $inputs['anchors'] ?? array();
  $tasks = $inputs['tasks'] ?? array();

  $busy = array();

  $ss = waqqit_hhmm_to_minutes($sleep_start);
  $se = waqqit_hhmm_to_minutes($sleep_end);
  if ($se <= $ss) {
    $busy[] = array('type'=>'sleep','start'=>$ss,'end'=>1440,'label'=>'Sleep');
    $busy[] = array('type'=>'sleep','start'=>0,'end'=>$se,'label'=>'Sleep');
  } else {
    $busy[] = array('type'=>'sleep','start'=>$ss,'end'=>$se,'label'=>'Sleep');
  }

  foreach ($anchors as $a) {
    $busy[] = array(
      'type'=>'anchor',
      'start'=>waqqit_hhmm_to_minutes($a['start']),
      'end'=>waqqit_hhmm_to_minutes($a['end']),
      'label'=>strval($a['name'] ?? 'Anchor'),
      'meta'=>$a
    );
  }

  usort($busy, fn($x,$y) => $x['start'] <=> $y['start']);

  $merged = array();
  foreach ($busy as $b) {
    if (!$merged) { $merged[] = $b; continue; }
    $last_i = count($merged)-1;
    $last = $merged[$last_i];
    if ($b['start'] <= $last['end']) {
      $merged[$last_i]['end'] = max($last['end'], $b['end']);
    } else {
      $merged[] = $b;
    }
  }

  $free = array();
  $cursor = 0;
  foreach ($merged as $b) {
    if ($cursor < $b['start']) $free[] = array('start'=>$cursor,'end'=>$b['start']);
    $cursor = max($cursor, $b['end']);
  }
  if ($cursor < 1440) $free[] = array('start'=>$cursor,'end'=>1440);

  $scheduled = array();
  $break_min = 5;

  foreach ($tasks as $t) {
    $title = sanitize_text_field($t['title'] ?? 'Task');
    $dur = max(5, intval($t['duration_min'] ?? 30));
    $id = sanitize_key($t['id'] ?? strtolower(preg_replace('/\s+/', '-', $title)));

    $placed = false;
    for ($i=0; $i<count($free); $i++) {
      $win = $free[$i];
      if (($win['end'] - $win['start']) >= $dur) {
        $task_start = $win['start'];
        $task_end = $win['start'] + $dur;

        $scheduled[] = array(
          'id'=>$id,'type'=>'task','title'=>$title,
          'start'=>waqqit_minutes_to_hhmm($task_start),
          'end'=>waqqit_minutes_to_hhmm($task_end),
          'duration_min'=>$dur
        );

        $new_start = min($win['end'], $task_end + $break_min);
        if ($new_start >= $win['end']) array_splice($free, $i, 1);
        else $free[$i]['start'] = $new_start;

        $placed = true;
        break;
      }
    }

    if (!$placed) {
      $scheduled[] = array(
        'id'=>$id,'type'=>'task','title'=>$title,
        'start'=>null,'end'=>null,
        'duration_min'=>$dur,'status'=>'unscheduled'
      );
    }
  }

  $blocks = array();
  foreach ($merged as $b) {
    $blocks[] = array(
      'type'=>$b['type'],
      'title'=>$b['label'],
      'start'=>waqqit_minutes_to_hhmm($b['start']),
      'end'=>waqqit_minutes_to_hhmm($b['end']),
      'meta'=>$b['meta'] ?? null
    );
  }
  foreach ($scheduled as $s) $blocks[] = $s;

  usort($blocks, function($a,$b){
    $sa = $a['start'] ?? '99:99';
    $sb = $b['start'] ?? '99:99';
    if ($sa !== $sb) return ($sa <=> $sb);
    return (strval($a['type']) <=> strval($b['type']));
  });

  return array('date_ymd'=>$date,'inputs_hash'=>$hash,'anchors'=>$anchors,'blocks'=>$blocks);
}

```

FILE: /wp-plugin/waqqit-core/includes/rest.php
```php
<?php
if (!defined('ABSPATH')) exit;

function waqqit_core_register_rest_routes() {
  add_action('rest_api_init', function () {
    register_rest_route('waqqit/v1', '/health', array(
      'methods' => 'GET',
      'permission_callback' => '__return_true',
      'callback' => function () {
        return new WP_REST_Response(array('ok'=>true,'version'=>WAQQIT_CORE_VERSION,'time'=>gmdate('c')), 200);
      }
    ));

    register_rest_route('waqqit/v1', '/generate', array(
      'methods' => 'POST',
      'permission_callback' => fn() => is_user_logged_in(),
      'callback' => 'waqqit_rest_generate'
    ));

    register_rest_route('waqqit/v1', '/instances', array(
      'methods' => 'GET',
      'permission_callback' => fn() => is_user_logged_in(),
      'callback' => 'waqqit_rest_instances'
    ));

    register_rest_route('waqqit/v1', '/instances/(?P<id>\d+)', array(
      'methods' => 'GET',
      'permission_callback' => fn() => is_user_logged_in(),
      'callback' => 'waqqit_rest_instance_by_id'
    ));
  });
}

function waqqit_get_settings() {
  $defaults = array(
    'city' => 'Cairo',
    'country' => 'Egypt',
    'method_id' => 5,
    'school' => 0,
    'lat' => 30.0444,
    'lng' => 31.2357,
    'tz' => 2.0,
    'sleep_start' => '23:00',
    'sleep_end' => '06:00',
  );
  $s = get_option(WAQQIT_CORE_OPT_SETTINGS, array());
  if (!is_array($s)) $s = array();
  return array_merge($defaults, $s);
}

function waqqit_rest_generate(WP_REST_Request $req) {
  $user_id = get_current_user_id();
  $body = $req->get_json_params();
  if (!is_array($body)) $body = array();

  $date_ymd = sanitize_text_field($body['date_ymd'] ?? gmdate('Y-m-d'));

  $settings = waqqit_get_settings();
  $sleep_start = sanitize_text_field($body['sleep_start'] ?? $settings['sleep_start']);
  $sleep_end = sanitize_text_field($body['sleep_end'] ?? $settings['sleep_end']);

  $tasks = $body['tasks'] ?? array();
  if (!is_array($tasks)) $tasks = array();

  $pr = waqqit_prayer_get_timings($date_ymd, $settings);
  $anchors = waqqit_prayer_timings_to_anchors($pr['timings']);

  $inputs = array(
    'date_ymd' => $date_ymd,
    'sleep_start' => $sleep_start,
    'sleep_end' => $sleep_end,
    'anchors' => $anchors,
    'tasks' => $tasks,
    'prayer_source' => $pr['source'],
  );

  $dayplan = waqqit_build_dayplan($inputs);

  global $wpdb;
  $table = waqqit_core_table(WAQQIT_CORE_TABLE_INSTANCES_SUFFIX);
  $now = gmdate('Y-m-d H:i:s');

  $wpdb->query($wpdb->prepare("DELETE FROM `$table` WHERE user_id=%d AND date_ymd=%s", $user_id, $date_ymd));
  $wpdb->insert($table, array(
    'user_id' => $user_id,
    'date_ymd' => $date_ymd,
    'inputs_hash' => $dayplan['inputs_hash'],
    'schedule_json' => wp_json_encode($dayplan),
    'created_at' => $now,
    'updated_at' => $now,
  ), array('%d','%s','%s','%s','%s','%s'));

  $id = $wpdb->insert_id;

  return new WP_REST_Response(array(
    'ok' => true,
    'id' => $id,
    'inputs_hash' => $dayplan['inputs_hash'],
    'prayer_source' => $pr['source'],
    'dayplan' => $dayplan
  ), 200);
}

function waqqit_rest_instances(WP_REST_Request $req) {
  $user_id = get_current_user_id();
  $date = sanitize_text_field($req->get_param('date') ?? '');
  global $wpdb;
  $table = waqqit_core_table(WAQQIT_CORE_TABLE_INSTANCES_SUFFIX);

  if ($date) $sql = $wpdb->prepare("SELECT * FROM `$table` WHERE user_id=%d AND date_ymd=%s LIMIT 1", $user_id, $date);
  else $sql = $wpdb->prepare("SELECT * FROM `$table` WHERE user_id=%d ORDER BY date_ymd DESC LIMIT 10", $user_id);

  $rows = $wpdb->get_results($sql, ARRAY_A);
  foreach ($rows as &$r) {
    $r['schedule'] = json_decode($r['schedule_json'], true);
    unset($r['schedule_json']);
  }
  return new WP_REST_Response(array('ok'=>true,'items'=>$rows), 200);
}

function waqqit_rest_instance_by_id(WP_REST_Request $req) {
  $user_id = get_current_user_id();
  $id = intval($req->get_param('id'));
  global $wpdb;
  $table = waqqit_core_table(WAQQIT_CORE_TABLE_INSTANCES_SUFFIX);
  $sql = $wpdb->prepare("SELECT * FROM `$table` WHERE id=%d AND user_id=%d LIMIT 1", $id, $user_id);
  $row = $wpdb->get_row($sql, ARRAY_A);
  if (!$row) return new WP_REST_Response(array('ok'=>false,'error'=>'not_found'), 404);

  $row['schedule'] = json_decode($row['schedule_json'], true);
  unset($row['schedule_json']);
  return new WP_REST_Response(array('ok'=>true,'item'=>$row), 200);
}

```

FILE: /wp-plugin/waqqit-core/includes/admin.php
```php
<?php
if (!defined('ABSPATH')) exit;

function waqqit_core_register_admin() {
  add_action('admin_menu', function () {
    add_menu_page(
      __('Waqqit', WAQQIT_CORE_TEXTDOMAIN),
      __('Waqqit', WAQQIT_CORE_TEXTDOMAIN),
      'manage_options',
      'waqqit-core',
      'waqqit_admin_page',
      'dashicons-calendar-alt',
      65
    );
  });
}

function waqqit_admin_page() {
  if (!current_user_can('manage_options')) wp_die(__('You do not have permission.', WAQQIT_CORE_TEXTDOMAIN));

  $settings = waqqit_get_settings();
  $notice = '';

  if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['waqqit_settings_nonce'])) {
    if (!wp_verify_nonce($_POST['waqqit_settings_nonce'], 'waqqit_save_settings')) {
      $notice = '<div class="notice notice-error"><p>Nonce failed.</p></div>';
    } else {
      $settings['city'] = sanitize_text_field($_POST['city'] ?? $settings['city']);
      $settings['country'] = sanitize_text_field($_POST['country'] ?? $settings['country']);
      $settings['method_id'] = intval($_POST['method_id'] ?? $settings['method_id']);
      $settings['school'] = intval($_POST['school'] ?? $settings['school']);
      $settings['lat'] = floatval($_POST['lat'] ?? $settings['lat']);
      $settings['lng'] = floatval($_POST['lng'] ?? $settings['lng']);
      $settings['tz'] = floatval($_POST['tz'] ?? $settings['tz']);
      $settings['sleep_start'] = sanitize_text_field($_POST['sleep_start'] ?? $settings['sleep_start']);
      $settings['sleep_end'] = sanitize_text_field($_POST['sleep_end'] ?? $settings['sleep_end']);
      update_option(WAQQIT_CORE_OPT_SETTINGS, $settings, false);
      $notice = '<div class="notice notice-success"><p>Saved.</p></div>';
    }
  }

  echo '<div class="wrap"><h1>Waqqit Settings</h1>' . $notice . '<form method="post">';
  echo wp_nonce_field('waqqit_save_settings', 'waqqit_settings_nonce', true, false);
  echo '<table class="form-table" role="presentation">';
  waqqit_admin_row('city', 'City', $settings['city']);
  waqqit_admin_row('country', 'Country', $settings['country']);
  waqqit_admin_row('method_id', 'Method ID (AlAdhan)', strval($settings['method_id']));
  waqqit_admin_row('school', 'School (0 Shafi / 1 Hanafi)', strval($settings['school']));
  waqqit_admin_row('lat', 'Latitude (fallback)', strval($settings['lat']));
  waqqit_admin_row('lng', 'Longitude (fallback)', strval($settings['lng']));
  waqqit_admin_row('tz', 'Timezone offset (e.g. 2.0)', strval($settings['tz']));
  waqqit_admin_row('sleep_start', 'Sleep start (HH:MM)', $settings['sleep_start']);
  waqqit_admin_row('sleep_end', 'Sleep end (HH:MM)', $settings['sleep_end']);
  echo '</table>';
  submit_button('Save Settings');
  echo '</form><hr /><p>Health endpoint: <code>' . esc_html(rest_url('waqqit/v1/health')) . '</code></p></div>';
}

function waqqit_admin_row($name, $label, $value) {
  echo '<tr><th scope="row"><label for="'.esc_attr($name).'">'.esc_html($label).'</label></th>';
  echo '<td><input name="'.esc_attr($name).'" id="'.esc_attr($name).'" type="text" class="regular-text" value="'.esc_attr($value).'"/></td></tr>';
}

```

FILE: /wp-plugin/waqqit-core/includes/shortcode.php
```php
<?php
if (!defined('ABSPATH')) exit;

function waqqit_core_register_shortcodes() {
  add_shortcode('waqqit_my_day', 'waqqit_shortcode_my_day');
}

function waqqit_shortcode_my_day($atts) {
  if (!is_user_logged_in()) return '<div class="waqqit-notice">Please log in.</div>';

  $date = isset($_GET['waqqit_date']) ? sanitize_text_field($_GET['waqqit_date']) : gmdate('Y-m-d');

  global $wpdb;
  $table = waqqit_core_table(WAQQIT_CORE_TABLE_INSTANCES_SUFFIX);
  $user_id = get_current_user_id();
  $sql = $wpdb->prepare("SELECT schedule_json, inputs_hash FROM `$table` WHERE user_id=%d AND date_ymd=%s LIMIT 1", $user_id, $date);
  $row = $wpdb->get_row($sql, ARRAY_A);

  $out = '<div class="waqqit-my-day">';
  $out .= '<div class="waqqit-header"><strong>My Day</strong> <span style="opacity:.7">(' . esc_html($date) . ')</span></div>';

  $out .= '<form method="post" style="margin:12px 0;">';
  $out .= wp_nonce_field('waqqit_generate_from_shortcode', 'waqqit_generate_nonce', true, false);
  $out .= '<input type="hidden" name="waqqit_generate" value="1"/>';
  $out .= '<input type="hidden" name="date_ymd" value="'.esc_attr($date).'"/>';
  $out .= '<button type="submit">Generate</button>';
  $out .= '</form>';

  if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['waqqit_generate']) && isset($_POST['waqqit_generate_nonce'])) {
    if (wp_verify_nonce($_POST['waqqit_generate_nonce'], 'waqqit_generate_from_shortcode')) {
      $payload = array('date_ymd' => sanitize_text_field($_POST['date_ymd'] ?? $date), 'tasks' => array());
      $req = new WP_REST_Request('POST', '/waqqit/v1/generate');
      $req->set_json_params($payload);
      $resp = waqqit_rest_generate($req);
      if ($resp instanceof WP_REST_Response) {
        $data = $resp->get_data();
        $out .= '<div style="padding:8px;background:#e8f5e9;margin:8px 0;">Generated. Source: ' . esc_html($data['prayer_source'] ?? '') . '</div>';
        $sql = $wpdb->prepare("SELECT schedule_json, inputs_hash FROM `$table` WHERE user_id=%d AND date_ymd=%s LIMIT 1", $user_id, $date);
        $row = $wpdb->get_row($sql, ARRAY_A);
      }
    } else {
      $out .= '<div style="padding:8px;background:#ffebee;margin:8px 0;">Nonce failed.</div>';
    }
  }

  if (!$row) return $out . '<div class="waqqit-empty">No plan yet. Click Generate.</div></div>';

  $plan = json_decode($row['schedule_json'], true);
  $out .= '<div style="font-size:12px;opacity:.75;">inputs_hash: <code>'.esc_html($row['inputs_hash']).'</code></div>';

  $blocks = $plan['blocks'] ?? array();
  $out .= '<div style="margin-top:12px;">';
  foreach ($blocks as $b) {
    $type = esc_html($b['type'] ?? '');
    $title = esc_html($b['title'] ?? ($b['name'] ?? $type));
    $start = esc_html($b['start'] ?? '--:--');
    $end = esc_html($b['end'] ?? '--:--');
    $out .= '<div style="border:1px solid #ddd;padding:10px;border-radius:10px;margin-bottom:8px;">';
    $out .= '<div style="font-weight:600;">'.$title.' <span style="opacity:.6;font-weight:400;">('.$type.')</span></div>';
    $out .= '<div style="opacity:.8;">'.$start.' → '.$end.'</div>';
    if (($b['status'] ?? '') === 'unscheduled') $out .= '<div style="color:#b71c1c;">Unscheduled</div>';
    $out .= '</div>';
  }
  $out .= '</div></div>';
  return $out;
}

```
