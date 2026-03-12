# Critical Test Cases

## 1. Determinism
1. Same settings + same date + same tasks => same `inputs_hash`.
2. Reordered input tasks => same canonical order and same output hash.
3. Sleep window crossing midnight is handled deterministically.

## 2. Prayer pipeline
1. API success => `prayer_source=aladhan` and DB cache row created.
2. Second fetch same lookup => `prayer_source=cache:aladhan`.
3. API failure => `prayer_source=local_fallback`.
4. Anchors always round to nearest 5 minutes.

## 3. REST
1. `/health` returns `ok=true`.
2. `/generate` stores exactly one row per user/date.
3. `/instances` returns current user's data only.

## 4. Admin
1. Nonce failure blocks save.
2. Numeric values are sanitized.
3. Settings persist after save.

## 5. Shortcode
1. Guest sees login prompt.
2. Authenticated user can generate.
3. Timeline displays stored blocks.
