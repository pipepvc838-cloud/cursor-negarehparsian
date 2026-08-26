# Integrations — Negareh Parsian

## Rules

- Read before write; least-privilege credentials; one owner per responsibility.
- Never store secrets in docs/source.
- Production mutations need task-scoped approval (`AGENTS.md`).
- Skill selection: **AGENTS.md Skill Router** only.

## Ownership

| Responsibility | Owner | Skill / MCP |
|---|---|---|
| WP content/API | REST | `wordpress-api-ops` / negareh-ops |
| Child-theme code | Enfold child | `wordpress-dev` |
| Multilingual | WPML | `seo-international` |
| SEO meta/schema | Rank Math | `technical-seo` |
| GSC data | Search Console | `search-console-seo` / **google-search-console** |
| Site crawl / on-page / CrUX | Public fetch + CrUX API | `technical-seo` / **seo-audit** |
| SERP / KW / backlinks | DataForSEO | `competitor-intel` / **dataforseo** |
| Content strategy | Editorial | `content-pillar-cluster` → `content-editorial` |
| AI-answer readiness | Editorial + schema | `seo-geo-aeo` |
| UI/UX | Child theme + tokens | `frontend-ui-ux` |
| Edge DNS/WAF | Cloudflare | `cloudflare-safe-ops` |
| Deploy/FTP | negareh-ops MCP | `deploy-release` |
| Host/DB/CWV ops | Hosting stack | `site-diagnostics` |

## SEO secrets

**Credential-free default:** only `seo-audit` is registered in `.cursor/mcp.json`.

Optional GSC + DataForSEO: copy `.env.seo.example` → `.env.seo`, add `gsc-credentials.json`, then merge `.cursor/mcp.seo-paid.example.json` into `mcp.json` (and set Codex `enabled = true` for those servers).

Loader: `.cursor/mcp/bin/run-with-seo-env.mjs`.

## Apify

Optional. Use only when DataForSEO is unavailable or JS-render is required (`competitor-intel`).

## Shared MCP registration

- Cursor: `.cursor/mcp.json`
- Codex: `.codex/config.toml`
- Servers: `negareh-ops*`, `seo-audit` (always); optional `google-search-console`, `dataforseo` via `mcp.seo-paid.example.json`
