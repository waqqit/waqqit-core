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
