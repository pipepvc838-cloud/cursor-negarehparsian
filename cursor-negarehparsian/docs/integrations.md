# Integrations — Negareh Parsian

## Rules

- Read before write; least-privilege credentials; one owner per responsibility.
- Never store secrets in docs/source.
- Production mutations need task-scoped approval (`AGENTS.md`).
- Skill selection: **AGENTS.md Skill Router** only—do not load extra skills for caution.

## Ownership

| Responsibility | Owner | Skill (if needed) |
|---|---|---|
| WP content/API | REST | `wordpress-api-ops` |
| Child-theme code | Enfold child | `wordpress-dev` |
| Multilingual | WPML | — |
| SEO meta/schema | Rank Math | `technical-seo` |
| GSC data | Search Console | `search-console-seo` |
| Content strategy | Editorial | `content-pillar-cluster` → `content-editorial` |
| UI/UX | Child theme + tokens | `frontend-ui-ux` |
| Edge DNS/WAF | Cloudflare | `cloudflare-safe-ops` |
| Cache | LiteSpeed / QUIC | `site-diagnostics` / `deploy-release` |
| Deploy/FTP | negareh-ops MCP | `deploy-release` |
| Host/DB/CWV | Hosting stack | `site-diagnostics` |

## Apify

Inactive by default. Use only for explicit competitor/research (`content-pillar-cluster` competitor ref).

## Shared MCP

`.cursor/mcp/negareh-ops` · secrets in `.cursor/secrets/.env.local` · Cursor: `.cursor/mcp.json` · Codex: `.codex/config.toml`
