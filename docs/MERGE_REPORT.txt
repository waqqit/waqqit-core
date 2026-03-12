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
