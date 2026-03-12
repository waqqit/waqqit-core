# PHPUnit Plan (WordPress plugin)

## Why this is still a scaffold
Running WordPress unit tests on a shared-hosting oriented plugin is possible, but it requires a dedicated WP test bootstrap in CI. This pack therefore ships test cases and naming conventions first.

## Priority test groups
1. Determinism
2. Prayer pipeline
3. REST behavior
4. Settings sanitization
5. Shortcode rendering
