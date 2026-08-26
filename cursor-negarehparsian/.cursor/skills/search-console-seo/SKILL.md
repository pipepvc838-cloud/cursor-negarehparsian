---
name: search-console-seo
description: >
  This skill should be used when the user asks for "Search Console", "GSC:",
  "clicks/impressions/CTR/position", "quick wins", "cannibalization",
  "URL Inspection", or "content opportunities from GSC". Do not use for full
  technical crawls (technical-seo) or competitor SERP APIs (competitor-intel).
---

# Search Console SEO

## Load once

Read once. Load `references/opportunities.md` only for quick-win/gap work. Read `docs/seo-state/quick-wins.md` once if present.

## MCP: google-search-console (`mcp-gsc`)

Requires `.cursor/secrets/gsc-credentials.json` + `.env.seo`. If missing: stop inventing metrics; ask for credentials.

Core: `list_properties` · `search_analytics` · `list_sitemaps` · `inspect_url` · `batch_inspect_urls` · `export_csv`

Extended (enabled in project config): `performance_overview` · `compare_periods` · `quick_wins` · `cannibalization` · `opportunity_finder` · `top_movers` · `weekly_seo_report` · `indexing_coverage` · `sitemap_health`

Default property: `https://negarehparsian.com/` (bare domain OK). Writes off (`GOOGLE_GSC_ENABLE_WRITES=false`).

## Defaults

28d vs prior 28d · sudden drop 7d vs 7d · long trend 90d vs 90d.

## Analyze (only what asked)

Clicks/impressions/CTR/position · query↔page · cannibalization · device/country · striking distance (pos ~4–15) · sitemap/index via inspection.

## Output

Dense tables with Evidence=GSC. Map actions to existing Negareh URLs. Update `docs/seo-state/quick-wins.md` when listing tracked opportunities. Handoff: cluster → `content-pillar-cluster`; rewrite → `content-editorial`; index bugs → `technical-seo`.

## Token rules

Prefer extended summary tools over huge `search_analytics` pulls. No raw dumps. No duplicate identical range queries.
