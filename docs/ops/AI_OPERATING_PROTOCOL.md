# AI Operating Protocol — Waqqit v1.1

## Fixed runtime
- WordPress + Bricks + `waqqit-core`
- No AI runtime inside `wp-plugin/waqqit-core/**`
- Staging first, production manual only

## Tool roles
- Cline + Codex: daily code execution
- GitHub Copilot coding agent: background PR helper only
- Google Stitch: concept generator only
- Figma: design source of truth
- Zed: optional editor only
- Manus: protected browser fallback only
- ChatGPT/Gemini: analysis and review only

## Cline allowed
- read repo files
- propose diffs
- edit after explicit approval
- run safe local commands after approval
- write docs/scripts/checklists

## Cline forbidden
- no YOLO mode
- no destructive terminal commands
- no secrets handling
- no architecture changes without explicit scope
- no broad refactors without batch scope

## Manus allowed
- authenticated browser navigation when needed
- wp-admin review
- visual smoke checks
- page/settings inspection

## Manus forbidden
- broad site changes
- payment/domain/live production actions
- secret handling
- using Manus as the daily primary execution engine

## Design protocol
- Stitch may generate first-pass screens
- Figma must hold the approved, final, reusable design system
- no Stitch output is final until reviewed and normalized in Figma

## Working style
1. read first
2. summarize scope
3. change one batch at a time
4. validate immediately
5. record rollback
6. move forward only after acceptance
