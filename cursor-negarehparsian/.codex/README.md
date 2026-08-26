# Codex project adapter

`AGENTS.md` is the shared contract + **Skill Router**. Skills live only at `.cursor/skills/<name>/SKILL.md`—do not duplicate under `~/.codex/skills` for this project.

## Token

Follow AGENTS.md load-once rules: 1 primary skill, refs on demand, never re-read the same `SKILL.md` in a task.

## MCP

`.codex/config.toml` → same `negareh-ops` as Cursor; secrets from `.cursor/secrets/.env.local` only.
