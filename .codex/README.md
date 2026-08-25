# Codex project adapter

`AGENTS.md` is the shared Cursor/Codex project contract. This directory only adds project-local Codex configuration.

## MCP

`.codex/config.toml` registers the same `negareh-ops` MCP server used by Cursor. The server loads credentials from `.cursor/secrets/.env.local`; credentials are not duplicated into Codex configuration.

Run Codex from the repository root and trust this repository when Codex prompts; project `.codex/config.toml` is ignored for untrusted repositories.

Do not copy secret values into `config.toml`, prompts, logs, or commits.
