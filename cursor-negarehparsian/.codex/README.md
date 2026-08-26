# Codex project adapter

`AGENTS.md` is the shared contract + **Skill Router**. Skills: `.cursor/skills/<name>/SKILL.md`.

## Token

Load-once: 1 primary skill, refs on demand, never re-read the same `SKILL.md` in a task.

## MCP

- Ops: `negareh-ops-baminu` / `negareh-ops-negarehparsian`
- SEO: `google-search-console`, `seo-audit`, `dataforseo` (env via `.cursor/mcp/bin/run-with-seo-env.mjs` + `.cursor/secrets/.env.seo`)

Secrets never go in this file.
