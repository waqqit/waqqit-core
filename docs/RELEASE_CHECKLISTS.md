# Release Checklists

## Staging Deploy Checklist
- [ ] PR merged to main
- [ ] PR checks passed (no-ai, secrets, smoke)
- [ ] GitHub Actions deploy-staging succeeded
- [ ] On staging: /wp-json/waqqit/v1/health => ok=true
- [ ] Generate works; source cache/aladhan/local_fallback as expected
- [ ] Rollback folder exists: waqqit-core.prev

## Production Manual Deploy Checklist
- [ ] Build plugin ZIP from wp-plugin/waqqit-core
- [ ] Upload to production manually
- [ ] Activate/update plugin
- [ ] Verify health endpoint
- [ ] Verify generate and shortcode
- [ ] Backup DB before changes
