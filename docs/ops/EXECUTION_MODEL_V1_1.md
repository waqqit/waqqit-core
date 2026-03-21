# Waqqit Execution Model v1.1

## 1) Purpose
This file is the self-contained execution contract for moving Waqqit forward from the current repository state.

## 2) Current truth
- GitHub repository is populated and usable
- local sync is the correct starting point
- guardrail scans must run before Docker and before code edits

## 3) Primary toolchain
### 3.1 code
- VS Code + Cline + OpenAI Codex
### 3.2 background work
- GitHub Copilot coding agent
### 3.3 design
- Stitch -> Figma
### 3.4 optional editor
- Zed only as a secondary editor
### 3.5 browser fallback
- Manus only for authenticated browser flows that truly require it

## 4) Batch rule
Every batch must contain:
- goal
- why now
- steps
- commands
- expected output
- validation
- 5 likely errors + fixes
- checklist

## 5) Immediate path
1. Batch 0.1 — Local Sync + Toolchain Bootstrap
2. Batch 0.2 — Guardrail Scans
3. Batch 0.3 — Docker local runtime
4. Batch 0.4 — Local WordPress + plugin activation
5. Batch 0.5 — Health + schema verification

## 6) Out of scope for now
- broad live-site cleanup
- deep plugin refactors before local runtime
- Zed migration
- Stitch production usage without Figma normalization
- using Manus as the daily driver
