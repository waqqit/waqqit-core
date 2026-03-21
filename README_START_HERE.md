# Waqqit v1.1 — Start Here

## What this repository is
This repository is the execution source of truth for Waqqit. It contains:
- the WordPress runtime plugin in `wp-plugin/waqqit-core`
- operations guardrails in `ops/`
- local runtime in `docker-compose.yml`
- staging automation in `.github/workflows/`
- canonical platform docs in `docs/`
- design reference assets in `design/`
- API examples in `api/`
- test scaffolds in `tests/`
- marketing and mobile skeletons in `website/` and `mobile/`

## Fixed guardrails
- Runtime is fixed: WordPress + Bricks + `waqqit-core`
- P0: no AI runtime inside `wp-plugin/waqqit-core/**`
- Hosting target: Shared cPanel/LiteSpeed + PHP 8.x + MariaDB
- Staging may be automated
- Production deployment is manual only
- Secrets do not belong in repo/docs/prompts; use GitHub Secrets or local `.env`

## What changed in v1.1
The starting point is no longer “extract ZIP and begin.”
The correct start is now:
1. Sync the local repo from GitHub
2. Run the local guardrail scans
3. Start Docker locally
4. Install/activate WordPress + plugin
5. Verify health/schema

## Start sequence (authoritative)
1. Read `docs/ops/EXECUTION_MODEL_V1_1.md`
2. Read `docs/EXECUTION_PLAYBOOK.md`
3. Read `docs/ops/AI_OPERATING_PROTOCOL.md`
4. Sync locally:
   - `git fetch origin`
   - `git pull --ff-only origin main`
5. Run guardrails:
   - `powershell -ExecutionPolicy Bypass -File .\ops\scripts\scan_no_ai.ps1`
   - `powershell -ExecutionPolicy Bypass -File .\ops\scripts\scan_secrets.ps1`
   - `powershell -ExecutionPolicy Bypass -File .\ops\scripts\smoke.ps1`
6. Copy local env only:
   - `Copy-Item .\.env.example .\.env`
7. Start Docker:
   - `docker compose up -d`
8. Install WordPress locally and activate `waqqit-core`
9. Verify:
   - `http://localhost:8080/wp-json/waqqit/v1/health`

## File map
- `docs/MASTER_PLAN.md` — canonical platform plan
- `docs/EXECUTION_PLAYBOOK.md` — step-by-step execution path
- `docs/ops/AI_OPERATING_PROTOCOL.md` — tool roles and constraints
- `docs/ops/EXECUTION_MODEL_V1_1.md` — v1.1 execution contract
- `docs/plugin-audit/FINAL_PLUGIN_STATE.md` — final plugin decisions
- `ops/scripts/*` — guardrails and smoke checks
- `wp-plugin/waqqit-core/*` — runtime code

## Local env policy
- `.env.example` stays in source control
- `.env` is local-only and must not be committed
- if `.env` exists in any working copy, treat it as local state, not package state
