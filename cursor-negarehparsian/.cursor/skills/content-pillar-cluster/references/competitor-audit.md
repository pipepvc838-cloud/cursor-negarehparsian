# Competitor SERP Audit (load on demand)

## When

Load only for competitor/ranking/gap analysis. Skip if user already supplied SERP notes.

## Select

- 3–5 organic competitors for the **same language + intent** (not ads, not directories unless they own the query).
- Run a **separate** shortlist per language (EN ≠ FA ≠ DE SERPs).
- Prefer pages that match the target intent type (hub, guide, master bio, course, magazine).
- Record: URL, title, apparent primary keyword, content type.

## Fetch

Use Apify `apify--web-fetch` (single URL) or `apify--rag-web-browser` (query → top pages). Extract only: title, H1/H2, word-depth signal, unique sections, CTA, internal-link patterns, media/schema clues, freshness cues. Do not dump full HTML into the answer.

## Score each competitor

| Factor | Look for | Ranking hypothesis |
|---|---|---|
| Intent match | answers the query type fully | primary reason they rank |
| Depth / structure | H2 coverage, examples, steps | topical completeness |
| E-E-A-T | author/org, sources, first-hand art expertise | trust vs thin rewrite |
| Internal links | hub↔spoke, related masters/courses | crawl + topical authority |
| UX / media | images of real works, TOC, scannability | engagement/CTR proxies |
| Technical | indexable, canonical clarity, speed clues | supporting, not sufficient alone |
| Freshness | updated dates, current exhibitions | recency boost if relevant |

Mark each factor: Strong / OK / Weak. State **why they likely rank** in one line per URL.

## Gaps & weaknesses (exploit)

List concrete gaps: missing subtopics, weak FA coverage, no course/master links, thin history, no visual examples, poor FAQ, language mismatch, orphaned articles, generic AI tone, outdated facts.

## Strengths (match or differentiate)

List strengths we must meet or beat with a **distinct** Negareh angle (academy + masters + artworks + courses)—do not copy structure/prose.

## Map to our site (required output)

For each finding → one action on **our** property:

| Finding | Our URL (existing or proposed) | Action | Tier fit |
|---|---|---|---|
| … | pillar/cluster/magazine path | create / expand / relink / differentiate | quick-win / long-term / high-competition |

Rules:
- Actions must fit core topics in `docs/seo-baseline.md`.
- Prefer strengthening an existing URL over spawning near-duplicates.
- Same-language targets only; plan WPML equivalents separately if multilingual rollout is in scope.
- Never paste competitor paragraphs into our briefs.

## Stop conditions

- Enough evidence for a brief/map → stop fetching.
- No reliable SERP evidence → state assumption and proceed with on-site gap analysis only.
