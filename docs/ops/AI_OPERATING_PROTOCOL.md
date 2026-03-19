# AI Operating Protocol — Waqqit

## Fixed Runtime
- WordPress + Bricks + waqqit-core plugin
- No AI runtime inside wp-plugin/waqqit-core/**
- Staging first, production manual only

## Tool Roles
- Manus: browser execution only
- Cline: repo/code assistant only
- GitHub: central bridge
- Figma: visual source of truth
- Lovable: inspiration/experimental source only

## Manus Allowed
- Open site and wp-admin
- Review settings pages
- Review Bricks and plugins
- Run visual smoke checks
- Report findings

## Manus Forbidden
- Broad changes
- Bulk delete
- Production deploy
- Payment/domain changes
- Secret handling

## Cline Allowed
- Read files
- Propose diffs
- Edit only after approval
- Write docs/scripts/checklists

## Cline Forbidden
- No YOLO mode
- No destructive terminal commands
- No architecture changes
- No secret handling

## Workflow
1. Goal
2. Scope
3. Forbidden actions
4. Execute one small batch
5. Quick test
6. Report
7. Accept or rollback
