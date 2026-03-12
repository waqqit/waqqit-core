# Migration Guide — Legacy Packs to Final Unified Pack

## 1. Scope
This guide covers migration from the older AI-oriented or fragmented Waqqit packages to the final 2026-03-09 unified platform pack.

## 2. Pre-migration backup
- Export WordPress database.
- Backup `wp-content/plugins/waqqit-core`.
- Backup any page-builder pages that include Waqqit shortcodes.

## 3. Remove deprecated components
- Delete `waqqit-ai-bridge` or similar bridge plugins.
- Remove any worker or cron-sidecar deployment scripts that assume always-on processes.
- Stop using endpoints under `/wp-json/waqqit/v1/ai/*`.

## 4. Install the new runtime
- Copy `wp-plugin/waqqit-core` from this pack.
- Activate the plugin.
- Visit `wp-json/waqqit/v1/health`.
- Re-save Waqqit settings in wp-admin.

## 5. Rebuild presentation layer
- Keep Bricks pages.
- Use `[waqqit_my_day]` as the primary My Day rendering surface.
- Treat Tasks / Templates / Insights as staged UI work, not live runtime assumptions.

## 6. Verify after migration
- Guardrails pass.
- Health route returns `ok=true`.
- Generate stores a schedule row.
- Prayer source shows `aladhan`, `cache:*`, or `local_fallback`.

## 7. Rollback
- Restore previous plugin folder backup.
- Restore previous database backup if schema changes were applied manually.
- Re-run smoke checks.
