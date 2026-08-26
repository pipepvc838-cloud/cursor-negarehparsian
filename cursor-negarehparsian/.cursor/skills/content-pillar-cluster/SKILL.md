---
name: content-pillar-cluster
description: >
  This skill should be used when the user asks to "build a pillar cluster map",
  "content map", "keyword strategy", "keyword tiers", "quick-win / long-term /
  high-competition", "زودبازده", "دیر بازده", "پر رقابت", "internal link plan",
  "Art Magazine planning", "topical SEO architecture", "competitor SERP audit",
  "why competitors rank", "content gaps", or "cluster brief" for Negareh Parsian
  (EN/FA/DE). Do not use for final article prose (content-editorial) or Rank Math/WP
  REST writes alone (wordpress-api-ops).
---

# Content Pillar–Cluster

## Load once

Read this file **once per task**; do not re-read. Read `docs/seo-baseline.md` only when topic ownership is unclear. Load at most the refs needed:
- competitor SERP → `references/competitor-audit.md`
- keyword tiers → `references/keyword-tiers.md`
- brief shape → `references/brief-template.md`

Do not load `content-editorial` until drafting. Absorbs former `keyword-cluster-topical-authority` + `internal-linking-seo`.

## Scope

In scope: topic map, pillar vs cluster assignment, keyword tiers, cannibalization check, internal-link graph, competitor audit → actionable site plan, publish-ready briefs (outline only).

Out of scope: final article copy; Rank Math/WPML/FTP mutations (hand off to `wordpress-api-ops` after approval).

## Workflow

1. **Target** — language(s) EN|FA|DE, site (`negarehparsian.com` / staging), topic or URL set.
2. **Inventory** — list existing related pages/posts (REST/search or provided URLs). Note orphans and overlapping intent.
3. **Map** — one pillar per core intent; clusters support the pillar; no two URLs share the same primary intent.
4. **Keywords** — classify each primary/secondary term per `references/keyword-tiers.md` (quick-win / long-term / high-competition). Prefer evidence (GSC, SERP, Apify); label assumptions.
5. **Competitors** — if ranking/gap/SERP asked, follow `references/competitor-audit.md`. Output must serve **our** URLs/briefs, never clone competitor copy.
6. **Links** — crawlable HTML plan: cluster→pillar, pillar→best clusters, magazine↔masters/courses/artworks; same-language only.
7. **Briefs** — one brief per new/updated URL via `references/brief-template.md`.
8. **Roadmap waves** (when asked): W1 existing quick-wins → W2 missing clusters → W3 long-term pillars → W4 high-competition only with differentiation.
9. **Handoff** — writing: `content-editorial`. Publish: `wordpress-api-ops`. GSC evidence: `search-console-seo`.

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
