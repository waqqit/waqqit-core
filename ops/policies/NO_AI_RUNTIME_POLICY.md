# NO_AI_RUNTIME_POLICY (Binding)

## P0 (Non-negotiable)
No AI runtime is allowed inside plugin runtime code:
- Forbidden inside: wp-plugin/waqqit-core/**
- Forbidden indicators: ollama/openai/anthropic/gemini/llm/rag/langchain/llamaindex

## Enforcement
- Run ops/scripts/scan_no_ai.ps1 locally before every commit/PR.
- GitHub Actions PR checks must fail if any indicator appears.

## Why
Production must be deterministic and safe on shared hosting (no agents, no model calls).
