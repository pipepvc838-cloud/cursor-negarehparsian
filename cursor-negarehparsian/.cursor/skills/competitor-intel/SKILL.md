---
name: competitor-intel
description: >
  This skill should be used when the user asks for "SEO:COMP", "competitor analysis",
  "why competitors rank", "keyword gap", "SERP audit", "backlink gap", or DataForSEO
  SERP/keyword/backlink research for Negareh (EN/FA/DE). Do not use for on-site crawls
  (technical-seo) or final article prose (content-editorial).
---

# Competitor Intel

## Load once

Read once. Load `references/dataforseo.md` for endpoint recipes. Load `references/output-map.md` when mapping findings to our URLs.

## Tools

1. **dataforseo** MCP — primary (SERP, keywords, backlinks, labs). Needs `DATAFORSEO_LOGIN` / `DATAFORSEO_PASSWORD` in `.env.seo`.
2. **Apify** `apify--web-fetch` / `apify--rag-web-browser` — only if DataForSEO unavailable or JS-render needed.
3. Never invent volume/KD/DR.

If DataForSEO creds missing: say so; optional Apify SERP fetch only; mark `evidence: weak`.

## Workflow

1. Target keyword + language + market (FA/IR, EN/US or EN/GB, DE/DE).
2. Pull SERP top 3–5 organics (same language).
3. Score: intent match, depth, E-E-A-T signals, links, media, technical clues, freshness.
4. Keyword metrics (volume/competition) when needed for tiering.
5. Backlink summary for top rival only if ranking-authority question is in scope (cost-aware).
6. Map every finding → Negareh URL action (create/expand/relink/differentiate). Never clone copy.

## Handoff

Briefs/maps → `content-pillar-cluster`. Writing → `content-editorial`. On-site tech issues → `technical-seo`.

## Output columns

Finding · Evidence (DataForSEO/Apify) · Our URL · Action · Tier fit · Confidence

## Token rules

One keyword (or small set) per task. Cap API calls; cache key findings into `docs/seo-state/` when substantial.
