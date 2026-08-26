# SEO Baseline — Negareh Parsian

## Ownership

Rank Math owns:
- title/meta
- canonical
- robots
- XML sitemap
- schema

Enfold owns visible breadcrumbs.  
WPML owns multilingual routing/translation relationships.

Do not create duplicate SEO systems.

## Languages / URLs

- English: `/`
- German: `/de/`
- Persian: `/fa/`
- HTTPS
- non-www

Each translated page should:
- canonicalize to its own preferred language URL
- use valid reciprocal hreflang for true equivalents
- link internally to the correct language version where practical

Do not canonicalize translated pages across languages.

## Indexation

Primary indexable types:
- Pages
- Posts
- useful Categories

Evaluate other archives before indexing.

Do not index by default:
- internal search
- thin/duplicate archives
- utility pages
- parameter duplicates
- non-canonical URLs

Indexation must be intentional.

## Search Intent / Topical Focus

Avoid multiple pages competing for the same primary intent.

Core topics:
- Persian miniature
- Persian illumination
- traditional Persian art
- carpet design
- Persian masters
- artworks
- traditional art education
- exhibitions
- techniques/history where relevant

Art Magazine should support core master/artwork/education pages through useful editorial content and internal links.

## Metadata

Titles:
- unique
- accurate
- intent-aligned
- natural
- no keyword stuffing

Meta descriptions:
- useful for CTR
- aligned with visible content

Rank Math remains the output owner.

## Canonical / Robots

Canonical:
- valid preferred HTTPS non-www URL
- language-specific
- no unnecessary parameters
- no chains/conflicts

Robots:
- use intentionally
- do not use noindex as a generic technical fix
- confirm purpose, canonical, sitemap, and internal linking first

Canonical/robots changes are high-risk.

## Sitemap / robots.txt

Sitemap should contain useful canonical 200 URLs only.

Avoid redirects, noindex pages, error pages, and duplicates.

Keep robots.txt simple; use it for crawl control, not index removal. Do not block resources needed for rendering.

## Headings / Content

- one clear H1 where appropriate
- logical H2/H3 structure
- headings describe content, not decoration
- important text remains visible/server-rendered where practical

## Internal Linking

Prefer crawlable HTML links with descriptive anchors.

Connect:
- masters
- artworks
- categories
- education/course pages
- relevant Art Magazine articles

Identify and fix meaningful orphan pages.

Planning/drafting: `content-pillar-cluster` → `content-editorial`. Evidence: `search-console-seo` + `competitor-intel`. Tech/schema/crawl: `technical-seo` (`seo-audit` MCP). I18n: `seo-international`. State: `docs/seo-state/`. Router: `AGENTS.md`.

## Schema

Rank Math is primary schema owner.

Requirements:
- schema matches visible content
- avoid duplicate/conflicting entities
- breadcrumbs align with visible navigation when represented

Manual JSON-LD exists as legacy; do not add new manual schema without verified ownership.

## Images

- meaningful alt text based on visual/contextual purpose
- correct dimensions
- responsive delivery
- avoid keyword stuffing

## Search Console

Use GSC as evidence for:
- queries/pages
- indexing
- CTR/position
- language performance
- sitemap status

Compare meaningful periods and segment when useful. Do not overreact to short-term volatility.

## Duplicate URL Checks

Investigate:
- language variants
- query parameters
- slash variants
- www/non-www
- HTTP/HTTPS
- archives/pagination
- media attachment URLs

Fix the source of duplication rather than only symptoms.

## SEO Change Priority

Crawlability → Indexation → Canonical → Language Targeting → Intent → Content → Internal Links → Schema → CTR

## Core Rule

Use evidence first. Preserve Rank Math/WPML ownership and keep SEO-sensitive changes narrow, visible, and verifiable.
