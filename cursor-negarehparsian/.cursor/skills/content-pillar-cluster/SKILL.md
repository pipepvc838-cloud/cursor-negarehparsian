---
name: content-pillar-cluster
description: >
  This skill should be used when the user asks to "build a pillar cluster map",
  "content map", "keyword strategy", "keyword tiers", "quick-win / long-term /
  high-competition", "زودبازده", "دیر بازده", "پر رقابت", "internal link plan",
  "Art Magazine planning", "topical SEO architecture", "content gaps", or
  "cluster brief" for Negareh Parsian (EN/FA/DE). For competitor SERP/backlink
  research use competitor-intel first. Do not use for final article prose
  (content-editorial) or Rank Math/WP REST writes alone (wordpress-api-ops).
---

# Content Pillar–Cluster

## Load once

Read this file **once per task**; do not re-read. Read `docs/seo-baseline.md` only when topic ownership is unclear. Read `docs/seo-state/content-map.md` once before inventing pillars.
Load at most the refs needed:
- keyword tiers → `references/keyword-tiers.md`
- brief shape → `references/brief-template.md`

Competitor SERP/backlinks → skill `competitor-intel` (supporting), not a full re-read of legacy `references/competitor-audit.md` unless offline.
Do not load `content-editorial` until drafting.

## Scope

In scope: topic map, pillar vs cluster assignment, keyword tiers, cannibalization check, internal-link graph, publish-ready briefs (outline only).

Out of scope: final article copy; deep competitor API work (`competitor-intel`); Rank Math/WPML/FTP mutations (`wordpress-api-ops`).

## Workflow

1. **Target** — language(s) EN|FA|DE, site (`negarehparsian.com` / staging), topic or URL set.
2. **Inventory** — list existing related pages/posts (REST/search or `docs/seo-state/content-map.md`). Note orphans and overlapping intent.
3. **Map** — one pillar per core intent; clusters support the pillar; no two URLs share the same primary intent.
4. **Keywords** — classify per `references/keyword-tiers.md`. Prefer GSC + DataForSEO evidence via prior `search-console-seo` / `competitor-intel` outputs; label assumptions (`evidence: weak`).
5. **Competitors** — if ranking/gap asked and not already done, hand off to `competitor-intel`; ingest its action table into the map/briefs.
6. **Links** — crawlable HTML plan: cluster→pillar, pillar→best clusters, magazine↔masters/courses/artworks; same-language only.
7. **Briefs** — one brief per new/updated URL via `references/brief-template.md`.
8. **Roadmap waves** (when asked): W1 existing quick-wins → W2 missing clusters → W3 long-term pillars → W4 high-competition only with differentiation.
9. **Persist** — update `docs/seo-state/content-map.md` when the map changes.
10. **Handoff** — writing: `content-editorial`. Publish: `wordpress-api-ops`. GSC: `search-console-seo`. I18n: `seo-international`.

## Core topics (anchor)

Persian miniature · illumination · traditional Persian art · carpet design · masters · artworks · traditional art education · exhibitions · techniques/history · Art Magazine as support layer.

## Output (default)

Keep answers dense. Prefer tables.

| Section | Required |
|---|---|
| Pillar–cluster map | URL/role/intent/lang |
| Keyword tiers | term → tier + rationale |
| Cannibalization | conflicts + resolve |
| Internal links | from → to → anchor intent |
| Competitor findings | only if requested/needed; mapped to our actions |
| Briefs | outline + must-link list |
| Next step | editorial / publish / research gap |

## Guardrails

- Rank Math owns title/meta/canonical/robots/sitemap/schema; WPML owns language relations/hreflang.
- One canonical URL per language; no cross-language canonicalization.
- Do not invent rankings/volume; mark unknowns.
- Apify only for explicit research/competitor fetch; prefer `apify--web-fetch` / `apify--rag-web-browser`.
- Production content writes need task-scoped approval per `AGENTS.md`.

## Core Rule

Plan for our site architecture first; use competitors only as evidence for gaps and ranking factors, then ship briefs that strengthen our pillars and same-language internal links.
