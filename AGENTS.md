# AGENTS

Project: `cursor-negarehparsian`  
Local path: `C:\Users\Asus\Documents\cursor-negarehparsian`

## Layout

- `.cursor/rules/` — Cursor rules (`.mdc`)
- `.cursor/mcp.json` — project MCP servers
- `.cursor/agents/` — specialized agents
- `.cursor/commands/` — reusable prompts
- `docs/policies/` — security, git, and agent policies

## Operating rules

Follow `.cursor/rules/` and `docs/policies/`.

- Inspect before editing.
- Smallest safe change.
- No secrets in git.
- Verify before claiming done.
- Persian user messages → Persian replies; keep technical tokens in original form.

## MCP

Enable servers in Cursor (Customize → MCP) and complete OAuth. See `.env.example` for optional token names.
