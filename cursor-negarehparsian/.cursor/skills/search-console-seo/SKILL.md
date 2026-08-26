---
name: search-console-seo
description: >
  This skill should be used when the user asks for "Search Console", "GSC",
  "clicks/impressions/CTR/position", "query/page performance", "URL Inspection",
  "sitemap status", "quick wins", "queries in positions 4–20", "CTR opportunities",
  or "content opportunities from GSC". Do not use for pillar maps without GSC data
  (content-pillar-cluster) or full technical audits (technical-seo).
---

# Search Console SEO

## Load once

Read this file **once per task**. Do not re-read. Load `references/opportunities.md` only for quick-win / content-gap work.

## Tools (prefer lean)

If GSC MCP exists: `overview` → `compare` → narrow `performance` → `inspect_url` / sitemaps only as needed. Prefer summaries; cap rows; use file output for large sets. Do not re-query identical ranges.

Without GSC MCP: state the gap; use provided exports or skip invented metrics.

## Defaults

- Current: last 28d vs prior 28d  
- Sudden drop: 7d vs prior 7d  
- Long trend: 90d vs prior 90d  

## Analyze (only what the ask needs)

Clicks, impressions, CTR, position; query↔page map; cannibalization hints; device/country splits if relevant; sitemap/index signals via inspection when needed.

## Output

Dense tables. Label evidence vs inference. End with ranked actions mapped to **existing Negareh URLs** when possible; hand content plans to `content-pillar-cluster` / drafts to `content-editorial`.

## Token rules

No raw GSC dumps in chat. No second full pull of the same window. Stop when actions are clear.
