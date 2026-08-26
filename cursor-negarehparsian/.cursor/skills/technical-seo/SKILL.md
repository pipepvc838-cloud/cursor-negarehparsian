---
name: technical-seo
description: >
  This skill should be used when the user asks for "technical SEO", "SEO:TECH",
  "SEO:CRAWL", "canonical", "robots", "sitemap", "indexability", "redirects",
  "hreflang", "Rank Math schema", "JSON-LD", or site crawl audits. Do not use for
  GSC-only analysis (search-console-seo) or competitor SERP research (competitor-intel).
---

# Technical SEO

## Load once

Read once per task. Do not re-read.
- Schema/JSON-LD → `references/schema-audit.md`
- EN/FA/DE hreflang deep dive → hand off to `seo-international` (or load that skill as supporting only if user asked both)
- Before inventing issues, read `docs/seo-state/last-crawl-summary.md` once if present

## MCP tools (prefer)

**seo-audit** (`mcp-seo-audit`):
1. `audit_page` — single URL
2. `crawl_site` — `{ startUrl, maxPages: 20–50 }` (default cap 25)
3. `check_robots` — `{ siteUrl }`
4. `parse_sitemap` — `{ sitemapUrl }`
5. `extract_schema` — `{ url }`
6. `extract_links` — `{ url }`
7. `check_vitals` — needs `CRUX_API_KEY`

**google-search-console** (when creds exist): `inspect_url` / `batch_inspect_urls` for index confirmation.

Do not start LibreCrawl/Docker in this project; `seo-audit` is the v1 crawler.

## Ownership

Rank Math: title/meta/canonical/robots/sitemap/schema. WPML: language/hreflang. Enfold: visible breadcrumbs. No parallel JSON-LD.

## Workflow

1. Scope URL or `startUrl` + `maxPages`.
2. Crawl/audit via MCP; filter Critical/High only for the reply.
3. Map each issue → owner (Rank Math / WPML / theme / host / content).
4. Update `docs/seo-state/last-crawl-summary.md` with Critical/High bullets when a crawl ran.
5. Mutations: approval + rollback; verify live.

## Output columns

Evidence source · Confidence · Owner · Action · Verify

## Token rules

Cap crawl pages. No HTML dumps. One URL set per task unless asked otherwise.
