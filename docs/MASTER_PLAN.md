# Waqqit — Master Plan v1.1

## 1) Product definition
Waqqit is a prayer-aware day planning platform. The production runtime is a WordPress plugin rendered through Bricks pages and WordPress shortcodes. The system must remain deterministic: identical inputs must produce identical day plans and identical `inputs_hash` values.

## 2) Runtime boundary
### 2.1 What the runtime is
- WordPress
- Bricks
- `waqqit-core` plugin
- MariaDB

### 2.2 What the runtime is not
- No AI runtime inside the plugin
- No workers/daemons
- No external agent loop inside production hosting

## 3) MVP scope
The MVP includes:
- prayer timings path: cache -> AlAdhan -> deterministic local fallback
- deterministic scheduler
- custom storage tables
- admin settings
- REST endpoints for generate/instances
- shortcode rendering for “My Day”

## 4) Deferred scope
The following are later items, not current runtime blockers:
- advanced task CRUD UI
- deeper analytics/insights
- expanded membership flows
- mobile production client beyond skeleton
- extensive LMS integration

## 5) Data model
### 5.1 prayer cache
Stores timings by date/city/country/method/school.
### 5.2 schedule instances
Stores per-user per-day generated plans and inputs hash.

## 6) API model
The runtime exposes:
- `GET /waqqit/v1/health`
- `POST /waqqit/v1/generate`
- `GET /waqqit/v1/instances`
- `GET /waqqit/v1/instances/{id}`

## 7) Security model
- WordPress capabilities control admin access
- REST routes requiring plan data must require authenticated users
- Nonces protect admin and shortcode-triggered generation paths
- secrets do not live in repository or docs

## 8) Toolchain model
### 8.1 Daily execution
- VS Code + Cline + OpenAI Codex
### 8.2 Background help
- GitHub Copilot coding agent
### 8.3 Design
- Google Stitch for rapid first-pass concepts
- Figma as the final design source of truth
### 8.4 Optional editor
- Zed as optional high-performance secondary editor
### 8.5 Browser fallback
- Manus only when protected browser flows require it

## 9) Release model
- local first
- staging via guarded automation
- production via manual checklist only

## 10) v1.1 changes
- starting point is local sync, not ZIP extraction
- `.env` is local-only and not part of the operational package
- execution methodology is formalized in `docs/ops/EXECUTION_MODEL_V1_1.md`
- final plugin decisions are formalized in `docs/plugin-audit/FINAL_PLUGIN_STATE.md`
