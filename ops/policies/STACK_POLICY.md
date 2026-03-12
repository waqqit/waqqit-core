# STACK_POLICY (Binding)

## Hosting
- Shared cPanel/LiteSpeed + PHP 8.x + MariaDB
- No long-running workers/daemons in production (WP-Cron/cPanel Cron only)

## UI
- Bricks is used for front-end pages.
- Waqqit renders via shortcodes/blocks. No SPA framework required.

## Modeling
- Keep plugin data in custom DB tables for determinism and performance.
