# Codex project adapter

`AGENTS.md` is the shared Cursor/Codex project contract. This directory only adds project-local Codex configuration.

## Skills

Codex must follow the **Skill Router** in `AGENTS.md` and load skills from `.cursor/skills/<name>/SKILL.md` (same paths as Cursor). Do not maintain a duplicate Codex skill tree.

Content tasks: `content-pillar-cluster` → `content-editorial` → `wordpress-api-ops` when publishing.

## MCP

`.codex/config.toml` registers the same `negareh-ops` MCP server used by Cursor. The server loads credentials from `.cursor/secrets/.env.local`; credentials are not duplicated into Codex configuration.

Run Codex from the repository root and trust this repository when Codex prompts; project `.codex/config.toml` is ignored for untrusted repositories.

Do not copy secret values into `config.toml`, prompts, logs, or commits.
