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
8. **SEO evidence** — every SEO claim needs Evidence source (GSC / seo-audit / DataForSEO / Live) · Confidence · Owner · Action · Verify.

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

Ops:
- `baminu` / `baminu.ir` → `negareh-ops-baminu`
- `negarehparsian` / `negarehparsian.com` → `negareh-ops-negarehparsian`
- Verify with `connection_status` before remote writes.

SEO (creds optional — skipped secrets = credential-free path):
- `seo-audit` → `mcp-seo-audit` (always on; page audit, crawl, schema; CrUX if `CRUX_API_KEY`)
- `google-search-console` / `dataforseo` → **optional**; enable only after `.cursor/secrets/.env.seo` + `gsc-credentials.json` (see `.cursor/mcp.seo-paid.example.json` and Codex `enabled = true`)
- Without GSC/DataForSEO: use `seo-audit` + Apify for competitor SERP; label evidence weak where metrics missing
- Apify — research when DataForSEO unavailable

## Skill Router

Skills path: `.cursor/skills/<name>/SKILL.md` (Cursor + Codex shared).

| Signals / prefixes | Primary skill |
|---|---|
| `SEO:CLUSTER` · pillar/cluster · keyword tiers · زودبازده/دیر بازده/پر رقابت · internal-link plan · Art Magazine planning | `content-pillar-cluster` |
| `SEO:WRITE` · write/edit article · hub copy · thin rewrite | `content-editorial` |
| `GSC:` · Search Console · CTR/position · quick wins · cannibalization | `search-console-seo` |
| `SEO:TECH` · `SEO:CRAWL` · canonical/robots/sitemap/index · schema/JSON-LD · site crawl | `technical-seo` |
| `SEO:COMP` · competitor SERP · keyword/backlink gap · why rivals rank | `competitor-intel` |
| `SEO:I18N` · hreflang · WPML language SEO · EN/FA/DE targeting | `seo-international` |
| `SEO:GEO` · AEO · AI Overviews · LLM citations | `seo-geo-aeo` |
| `UI:` · `UI-FIX:` · design/redesign · visual QA | `frontend-ui-ux` |
| `WP:` · child theme · hooks · enqueue | `wordpress-dev` |
| `API:` · WP REST · app-password ops | `wordpress-api-ops` |
| `DEPLOY:` · FTP · release QA · rollback | `deploy-release` |
| `CF:` · Cloudflare | `cloudflare-safe-ops` |
| `OPS:` · 5xx · cPanel · DB · Core Web Vitals host diagnostics | `site-diagnostics` |

### Ranking pipeline (load next only when prior step done)

1. `technical-seo` → 2. `search-console-seo` → 3. `competitor-intel` → 4. `content-pillar-cluster` → 5. `content-editorial` → 6. `wordpress-api-ops` → verify (GSC inspect + CWV if keyed)

State files: `docs/seo-state/content-map.md` · `last-crawl-summary.md` · `quick-wins.md`

### Absorbed (do not recreate)

Former zip SEO/UI/WP skills remain merged as before. Competitor deep-dive moved to `competitor-intel`. **Skip WooCommerce.**

## Docs (open only if needed)

`docs/architecture.md` · `design-system.md` · `seo-baseline.md` · `seo-state/*` · `environments.md` · `deployment.md` · `integrations.md`

## Completion

Report: what changed · where · validation · remaining risk. Keep it short.
