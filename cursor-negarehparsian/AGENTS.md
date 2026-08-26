# Negareh Parsian — Shared Agent Contract

Shared by Cursor and Codex. Extend this file; do not duplicate it into long skill catalogs.

## Project

WordPress multilingual art/education site: Enfold Child, WPML, Rank Math, LiteSpeed, Memcached, Cloudflare, QUIC.cloud. Targets: `https://baminu.ir` (QA) · `https://negarehparsian.com` (prod).

## Token & load rules (mandatory)

1. **Route first** — use Skill Router / shortcuts below; do not browse `.cursor/skills/` randomly.
2. **One primary skill** — load at most **1** `SKILL.md`. Add **1 supporting** only if the user asked two domains or the primary hits a hard blocker in another domain.
3. **Load once** — if a skill file was already read this task, **do not read it again**.
4. **Refs on demand** — open `references/*` only when the skill says so; never preload all refs.
5. **No skill dumps** — do not paste skill bodies into replies or memory stores; path + compliance is enough.
6. **Docs sparingly** — open only the single `docs/*.md` section needed; prefer skills for procedures.
7. **Smallest evidence** — summaries over raw dumps; scoped URLs over site-wide crawls.

## Operating rule

Inspect → Decide → Modify minimally → Verify. Work from evidence. Preserve unrelated changes. Prefer reversible edits.

## Ownership & safety

- Never edit WP core, Enfold parent, or third-party plugin source. Custom code → child theme / project modules.
- `functions.php` = loader only. Order: settings/API → hooks → module → template-part → override last.
- WPML owns languages/hreflang. Rank Math owns title/meta/canonical/robots/sitemap/schema. Enfold owns visible breadcrumbs.
- Preserve EN/DE LTR and FA RTL. Keep important SEO content crawlable.
- Protect LCP/CLS/INP; conditional assets; intrinsic media dimensions.
- Never expose or commit secrets.

## Remote writes

Read-only default. Remote file/DB/API/SEO/WPML/Cloudflare/cache/auth/public mutations need explicit task-scoped approval + rollback. After approval, do not re-ask per related tool call in the same scope.

## MCP targets

- `baminu` / `baminu.ir` → `negareh-ops-baminu`
- `negarehparsian` / `negarehparsian.com` → `negareh-ops-negarehparsian`
- Verify with `connection_status` before remote writes.

## Skill Router

Skills path: `.cursor/skills/<name>/SKILL.md` (Cursor + Codex shared).

| Signals / prefixes | Primary skill |
|---|---|
| `SEO:CLUSTER` · pillar/cluster · keyword tiers · زودبازده/دیر بازده/پر رقابت · internal-link plan · competitor content audit | `content-pillar-cluster` |
| `SEO:WRITE` · write/edit article · Art Magazine · hub copy · thin rewrite | `content-editorial` |
| `GSC:` · Search Console · CTR/position · quick wins · query opportunities | `search-console-seo` |
| `SEO:TECH` · canonical/robots/sitemap/index · Rank Math schema/JSON-LD | `technical-seo` |
| `UI:` · `UI-FIX:` · design/redesign · visual QA · RTL/responsive UI | `frontend-ui-ux` |
| `WP:` · child theme · hooks · enqueue · PHP modules | `wordpress-dev` |
| `API:` · WP REST · app-password content/meta ops | `wordpress-api-ops` |
| `DEPLOY:` · FTP upload · pre-deploy · release QA · rollback | `deploy-release` |
| `CF:` · Cloudflare DNS/WAF/cache/SSL/Workers | `cloudflare-safe-ops` |
| `OPS:` · 5xx · cPanel · DB audit · Core Web Vitals · host diagnostics | `site-diagnostics` |

### Pipelines (sequential; load next only when prior step done)

- Content: `search-console-seo`? → `content-pillar-cluster` → `content-editorial` → `wordpress-api-ops`
- Code ship: `wordpress-dev` / `frontend-ui-ux` → `deploy-release`
- SEO tech: `technical-seo` (+ `search-console-seo` only if GSC evidence required)

### Absorbed (do not recreate)

`keyword-cluster-topical-authority`, `internal-linking-seo`, `wordpress-content-seo`, `wordpress-seo-project-router`, `task-shortcuts`, `search-console-content-opportunities`, `rank-math-schema-audit`, `technical-seo-wordpress`, `frontend-design`, `web-design-guidelines`, `design-system-architect`, `professional-ui-ux-qa`, `wordpress-development`, `wordpress-hooks-architecture`, `wordpress-ftp-deployment`, `wordpress-release-qa`, `pre-deploy-check`, `core-web-vitals-wordpress`, `cpanel-wordpress-diagnostics`, `wp-toolkit-cpanel`, `wordpress-database-audit`, `wordpress-server-diagnostics` → merged into skills above. **Skip WooCommerce** (not in stack).

## Docs (open only if needed)

`docs/architecture.md` · `design-system.md` · `seo-baseline.md` · `environments.md` · `deployment.md` · `integrations.md`

## Completion

Report: what changed · where · validation · remaining risk. Keep it short.
