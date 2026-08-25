# Negareh Ops MCP — Shared Cursor + Codex

Project-local MCP for the current Negareh Parsian development target (`baminu.ir`): FTP/FTPS + authenticated WordPress REST API.

## One implementation, two hosts

- MCP server: `.cursor/mcp/negareh-ops/server.mjs`
- Cursor config: `.cursor/mcp.json`
- Codex config: `.codex/config.toml`
- Shared local secrets: `.cursor/secrets/.env.local`

Do not create a second credentials file for Codex. The server resolves the secret file relative to its own location, so both hosts use exactly the same credentials.

## Install dependencies

From the project root:

```powershell
cd .cursor\mcp\negareh-ops
npm ci
```

Or run `.\setup-agents.ps1` from the project root.

## Validate

```powershell
node --check .cursor\mcp\negareh-ops\server.mjs
cd .cursor\mcp\negareh-ops
npm run test:connections
```

`test:connections` performs remote connectivity checks. It does not need to be run for every chat.

## Tools

| Tool | Purpose |
|---|---|
| `connection_status` | Read-only WP + FTP connectivity test |
| `ftp_list` | List a remote directory |
| `ftp_read` | Read a remote UTF-8 text file |
| `ftp_write` | Replace/write a remote text file — use within an approved task/deployment scope |
| `wp_rest_get` | Authenticated GET |
| `wp_rest_request` | Authenticated REST request; mutations require task-scoped approval |

## Security

- `.cursor/secrets/.env.local` is intentionally local and gitignored.
- `.cursorignore` prevents Cursor indexing the secret directory.
- Never echo secrets into chat/output/logs.
- Never commit `node_modules`; restore it with `npm ci`.
- Remote mutations remain governed by `AGENTS.md` regardless of host. One approval covers related operations in the same continuous target/scope; re-approval is only for a material scope/target/risk change.
