# Final Plugin State — Waqqit v1.1

## 1) Keep as primary owners
### Runtime / product
- Bricks
- waqqit-core
- Paid Memberships Pro
- Fluent Forms (+ Pro if licensed)
- Rank Math SEO
- FlyingPress
- WP Ghost (+ Advanced Pack if already relied upon)

## 2) Keep but verify dependency before cleanup
- Bricksforge
- BricksExtras
- BricksUltimate
- Advanced Themer

These remain until the Bricks dependency map is fully validated in the live and local builders.

## 3) Prefer single owner, avoid overlap
### Performance
- FlyingPress is the preferred owner
- Perfmatters and Imagify should not remain enabled if their responsibilities duplicate FlyingPress without clear need

### Data modeling
- ACPT is the preferred owner in the current stack snapshot
- ACF / Meta Box should not both be reintroduced without a clear data-model decision

### Auth/security overlap
- WP Ghost should remain the central security owner for rewritten paths and hardened access
- additional auth-hardening plugins should be evaluated conservatively to avoid overlap/lockout

## 4) Stage-later / non-MVP
- Tutor LMS / LMS add-ons
- non-essential utility plugins not required by current product flows

## 5) Rule for any plugin change
1. one plugin change per batch
2. before/after smoke test required
3. rollback path must be recorded
