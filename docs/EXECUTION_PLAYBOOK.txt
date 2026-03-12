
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