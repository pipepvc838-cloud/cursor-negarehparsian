# Integrations — Negareh Parsian

## Rules

- Read before write.
- Use least-privilege credentials.
- Keep one owner per responsibility.
- Do not duplicate plugin/CDN/custom-code ownership.
- Never store secrets in project docs/source control.
- Production changes affecting availability, SEO, security, multilingual routing, data, or public content require explicit approval. Approval is scoped to the continuous task and intended change set, not each individual tool call.

## Ownership

| Responsibility | Owner | Default |
|---|---|---|
| WordPress content/API | WordPress REST API | Read-only |
| CLI WordPress operations | WP-CLI | Read-only |
| Multilingual routing | WPML | Preserve |
| SEO metadata/schema | Rank Math | Preserve |
| Search performance data | Google Search Console | Read-only |
| DNS/WAF/edge | Cloudflare | Read-only |
| WordPress cache/optimization | LiteSpeed Cache | Preserve |
| CDN/performance extension | QUIC.cloud | Preserve |
| Object cache | Memcached | Preserve |
| API testing | Postman | Local/read-first |
| External web extraction | Apify when explicitly used | Inactive by default |

## WordPress REST API

Active for `https://negarehparsian.com`; Application Password is stored only in the local secrets file.

- credentials stay outside source
- read current state before writes
- production writes require approval
- verify by reading back and checking rendered output when relevant

Skill: `.cursor/skills/wordpress-api-ops/SKILL.md`

## Content / SEO editorial

| Responsibility | Skill |
|---|---|
| Pillar–cluster map, keyword tiers, internal-link plan, competitor content audit → site actions | `.cursor/skills/content-pillar-cluster/SKILL.md` |
| Article/post/hub prose, tone, heading structure, on-page internal links | `.cursor/skills/content-editorial/SKILL.md` |

Pipeline: plan (`content-pillar-cluster`) → draft (`content-editorial`) → publish (`wordpress-api-ops` + Rank Math/WPML ownership). Router: `AGENTS.md` Skill Router.

## WP-CLI

Available.

High-risk writes include DB/search-replace, bulk delete/update, users/roles, plugin/theme/core updates, and production content changes.

## WPML

Languages:
- English `/`
- German `/de/`
- Persian `/fa/`

Owns routing, translation relationships, multilingual URL mapping, hreflang integration, and language switching.

## Rank Math

Owns title/meta, canonical, robots, sitemap, and schema.

Do not create duplicate SEO output. Manual JSON-LD is legacy until ownership is verified.

## Google Search Console

Connected, read-only. Use for indexing and query/page performance evidence.

Content planning: prefer GSC queries/pages as evidence when classifying quick-win vs long-term vs high-competition keywords (`content-pillar-cluster`).

## Cloudflare

Active; scoped API token available.

Owns DNS, proxy/CDN, SSL/TLS, WAF/firewall, cache rules, redirects, and Workers.

Production mutations require approval.

Skill: `.cursor/skills/cloudflare-safe-ops/SKILL.md`

## LiteSpeed / QUIC.cloud / Memcached

- LiteSpeed Cache: WordPress page/asset optimization owner
- QUIC.cloud: additional CDN/performance services where enabled
- Memcached: object cache only

Avoid overlapping optimizations. Avoid global flush/purge without evidence.

## Postman

Available for REST testing. Separate local/staging/production environments and keep secrets in environment variables.

## Apify

Optional and inactive by default. Use only for explicit competitor/research/extraction tasks.

For competitor SERP audits in `content-pillar-cluster`, prefer `apify--web-fetch` / `apify--rag-web-browser`; map findings to our URLs/briefs only (see skill `references/competitor-audit.md`).

## Browser / DevTools

Use for rendered UI, responsive/RTL-LTR, console/network, accessibility spot checks, and performance diagnostics.

Use the active host's visual QA workflow/skill when rendered validation is needed; do not depend on a removed project-local visual-QA skill.

## Core Rule

Use the minimum integration surface required. Read first, write narrowly, preserve ownership, and verify resulting state.

## Shared Cursor + Codex MCP

Project MCP: `negareh-ops`

Single implementation:
- server: `.cursor/mcp/negareh-ops/server.mjs`
- secrets: `.cursor/secrets/.env.local` (local + gitignored; configured from the owner-provided credential file)
- Cursor registration: `.cursor/mcp.json`
- Codex registration: `.codex/config.toml`

Both agents must use this same server instead of maintaining duplicate FTP/API credentials or duplicate MCP implementations. Secrets are loaded by the server at runtime and must never be copied into prompts/configuration. Read first; remote writes require explicit task-scoped approval and rollback planning under `AGENTS.md`. After approval, related writes in the same target/scope should not re-prompt per tool call.
