# Waqqit — Execution Playbook v1.1

## 0) First-use glossary
- Determinism: same inputs produce the same outputs. Example: identical date + tasks + prayer settings produce identical `inputs_hash`.
- Anchor: a fixed time block that must not be overlapped. Example: a prayer window.
- Fallback: a secondary path that keeps the system working when the primary path fails.
- Nonce: a WordPress verification token that protects requests from forgery.
- Shared hosting: constrained hosting with no long-running workers or daemons.

## 1) Execution order
The mandatory order is:
1. Stage 0 — Local Sync + Toolchain Bootstrap
2. Stage 1 — Guardrail Scans
3. Stage 2 — Local Runtime (Docker + WordPress + Plugin)
4. Stage 3 — Runtime Logic Verification
5. Stage 4 — Design Track (Stitch -> Figma)
6. Stage 5 — Bricks/UI Hookup
7. Stage 6 — Staging + Final Validation
8. Stage 7 — Production Manual Release

## 2) Stage 0 — Local Sync + Toolchain Bootstrap
### Batch 0.1 — Sync the local repo
Goal: ensure the local working copy matches the populated GitHub repository.
Commands:
- `git fetch origin`
- `git pull --ff-only origin main`
Expected output: clean or understood `git status`.
Quick test: `git remote -v` and `git status`.
DoD: repo is synced locally.

### Batch 0.2 — Install VS Code + Cline + Codex
Goal: establish the daily execution environment.
Steps:
1. Open the repo in VS Code
2. Install Cline
3. Connect OpenAI Codex via OAuth
4. Run a read-only validation prompt
Expected output: Cline can summarize runtime, plugin entrypoint, and P0 rules from the project.
DoD: Cline is operational and conservative.

## 3) Stage 1 — Guardrail Scans
### Batch 1.1 — No-AI scan
Goal: enforce P0 before any edits.
Command:
- `powershell -ExecutionPolicy Bypass -File .\ops\scripts\scan_no_ai.ps1`
Expected output: `OK: No AI runtime indicators found.`
DoD: plugin runtime remains clean.

### Batch 1.2 — Secrets scan
Goal: ensure no secrets are committed.
Command:
- `powershell -ExecutionPolicy Bypass -File .\ops\scripts\scan_secrets.ps1`
Expected output: no secret findings.
DoD: repository is clean of obvious secrets.

### Batch 1.3 — Smoke structure check
Goal: verify required files still exist.
Command:
- `powershell -ExecutionPolicy Bypass -File .\ops\scripts\smoke.ps1`
Expected output: `OK: Required files exist.`
DoD: structure is intact.

## 4) Stage 2 — Local Runtime
### Batch 2.1 — Prepare `.env`
Goal: create local runtime settings without committing secrets.
Command:
- `Copy-Item .\.env.example .\.env`
Expected output: local `.env` exists.
DoD: local env prepared.

### Batch 2.2 — Start Docker
Goal: boot local db/wp/wpcli services.
Command:
- `docker compose up -d`
Expected output: db/wp/wpcli services are running.
Quick test:
- `docker compose ps`
DoD: services are up.

### Batch 2.3 — Install WordPress locally
Goal: complete the WordPress setup wizard or run equivalent local setup.
Expected output: local WordPress admin is accessible.
DoD: local site installed.

### Batch 2.4 — Activate plugin + verify health
Goal: confirm plugin boot path works.
Quick tests:
- `http://localhost:8080/wp-json/waqqit/v1/health`
- plugin appears active
DoD: health endpoint returns ok.

### Batch 2.5 — Verify schema
Goal: confirm custom tables and schema version.
Quick tests:
- table existence for prayer cache and schedule instances
- `waqqit_schema_version = 1`
DoD: schema installed.

## 5) Stage 3 — Runtime Logic Verification
### Batch 3.1 — Prayer API path
Goal: verify `aladhan` source works.
DoD: prayer source reports `aladhan`.

### Batch 3.2 — Cache path
Goal: verify second run returns `cache:aladhan`.
DoD: cache confirmed.

### Batch 3.3 — Fallback path
Goal: verify local fallback works on invalid API settings.
DoD: prayer source reports `local_fallback`.

### Batch 3.4 — Determinism path
Goal: verify repeated identical inputs produce identical `inputs_hash`.
DoD: determinism confirmed.

## 6) Stage 4 — Design Track
### Batch 4.1 — Stitch concepts
Goal: generate first-pass dashboard/auth/account/billing screens quickly.
Output: concept screens only.

### Batch 4.2 — Figma systemization
Goal: convert accepted concepts into a design system and approved screens.
Output: source-of-truth design frames.

## 7) Stage 5 — Bricks / UI Hookup
### Batch 5.1 — Product page hookup
Goal: bind shortcode/product pages to Bricks.
DoD: one stable My Day page is working.

## 8) Stage 6 — Staging
### Batch 6.1 — Staging deploy
Goal: deploy to staging using guarded workflow.
DoD: staging is healthy.

## 9) Stage 7 — Production
### Batch 7.1 — Manual release only
Goal: ship to production using checklist, not autopilot.
DoD: manual release checklist completed.
