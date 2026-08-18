# Batch 1 — Foundation Data and API Layer

## Goal
This batch establishes the minimum secure data and interface foundation required before the Arabic-first Waqqit application shell can be rendered through Bricks. It does not publish or alter the live site.

## Scope
The plugin schema advances from version 1 to version 2. It adds user-owned task storage, per-day task completions, prayer-status logging, and a reserved habit-check-in table. It also introduces the `waqqit_template` public content type, the internal task-library content type, protected AJAX actions, and authenticated REST endpoints for application context, tasks, completions, prayer logs, preferences, and public template discovery.

| Area | Included | Excluded from this batch |
|---|---|---|
| Data storage | Tasks, completions, prayer log, habit check-ins | Goals, insights, tracker UI |
| Application API | REST and nonce-protected AJAX for core flows | Service worker and offline cache |
| Content model | Templates, template categories, task library, task tags | Bricks templates and marketing content |
| Security | Session authentication, nonce verification, resource ownership checks, basic rate limits | Production deployment and live-site mutation |

## Invariants
The implementation remains deterministic and introduces no AI runtime. All write actions require an authenticated WordPress session, a valid nonce for AJAX, and ownership checks for user-owned tasks. The API is versioned under `waqqit/v1`.

## Runtime Validation Checklist
1. Activate or update `waqqit-core` on staging and confirm the schema option is set to `2`.
2. Confirm `GET /wp-json/waqqit/v1/health` returns `ok: true` and `schema_version: 2`.
3. Sign in as a non-administrative user and create, update, reorder, complete, and delete a task.
4. Confirm a user cannot read or mutate another user's task by changing an identifier.
5. Save one prayer status and one preference through an authenticated request.
6. Confirm public template retrieval works while private task endpoints require a session.
7. Confirm the Bricks permalink structure after activation because content type registration refreshes rewrite rules.

## Static Validation Completed
The batch passes PHP syntax checks for every plugin PHP file, Git whitespace checks, and repository guardrail scans for runtime AI indicators and secrets within the source scope. Runtime checks remain required on staging because this sandbox has no WordPress/Docker runtime configured.

## Rollback
Revert the batch commit in GitHub and activate the prior plugin release. The schema migration creates additive tables and does not delete existing scheduling or prayer-cache data. The content-type deactivation handler refreshes rewrite rules without deleting posts or user data.

## Next Batch
Build the RTL-native application shell and the My Day interface on top of these contracts. That batch must use tokenized CSS, no box shadows, 24/12/0 geometry, and the Monastic Grid structure.
