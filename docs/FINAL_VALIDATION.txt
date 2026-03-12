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
