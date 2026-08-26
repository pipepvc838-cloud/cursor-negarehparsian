# Handoff — save this project to a Cursor-hosted repo

Target chat ID (user requested): `bc-c9b484aa-3182-4a22-82f9-87d0096087c0`

## Ready package (isolated git root)

Path: `C:\Users\Asus\Documents\negarehparsian`

- Clean copy of the full Negareh Parsian agent/project structure
- Secrets excluded (no `.cursor/secrets`, no `.env*`)
- Own `git` repo on branch `main` (not the home-directory git at `C:\Users\Asus`)
- Initial commit already created

## Included

- `AGENTS.md`
- `.cursor/rules/` (WordPress, UI/UX, SEO, performance, security, deployment)
- `.cursor/skills/` — see `AGENTS.md` Skill Router (content, technical-seo, GSC, competitor-intel, i18n, GEO, UI, WP, deploy, diagnostics)
- SEO MCP: `google-search-console`, `seo-audit`, `dataforseo` (creds: `.cursor/secrets/.env.seo.example`)
- SEO state: `docs/seo-state/`
- `.cursor/mcp.json` + `.cursor/mcp/negareh-ops/` (MCP server + FTP scripts; no `node_modules`)
- `.cursor/sync/enfold-child/` (child theme sync)
- `.codex/`
- `docs/`
- `template-parts/`
- `.gitignore` / `.cursorignore`

## Excluded on purpose

- `.cursor/secrets/**`
- `.env` / `.env.local` / credential files
- `node_modules`

## What the receiving chat should do

1. Open workspace root: `C:\Users\Asus\Documents\negarehparsian`
2. Confirm `git rev-parse --show-toplevel` equals that folder
3. Save to Cursor-hosted repo named `negarehparsian` (Origin / share flow)
4. If on native Windows and Origin is unavailable, use WSL or a cloud agent, or push to GitHub with user approval
5. Never commit secrets

## Paste prompt for chat `bc-c9b484aa-3182-4a22-82f9-87d0096087c0`

```text
Workspace ready at C:\Users\Asus\Documents\negarehparsian
This is a clean isolated git repo (main) with the full Negareh Parsian structure:
rules, skills, MCP (negareh-ops), docs, Codex config, and enfold-child sync.
Secrets were excluded. Please save it to a Cursor-hosted repo named negarehparsian and return the codebase URL.
Do not commit secrets.
```

## Note from source chat

Resume of composer `bc-c9b484aa-3182-4a22-82f9-87d0096087c0` failed from this session (`Composer not found`). Open that chat manually and paste the prompt above, or continue save from a chat that has this folder open.
