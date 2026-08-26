---
name: technical-seo
description: >
  This skill should be used when the user asks for "technical SEO", "canonical",
  "robots", "sitemap", "indexability", "redirects", "parameter URLs", "crawlability",
  "Rank Math schema audit", "JSON-LD", "duplicate schema", or "structured data conflicts".
  Do not use for content writing (content-editorial) or GSC-only analysis (search-console-seo).
---

# Technical SEO

## Load once

Read once per task. Load `references/schema-audit.md` only for schema/JSON-LD work.

## Ownership

Rank Math: title/meta/canonical/robots/sitemap/schema. WPML: language/hreflang. Enfold: visible breadcrumbs. No parallel SEO systems. No new manual JSON-LD unless explicitly required.

## URL audit (minimal)

For each target URL, collect only needed signals: status, redirect chain, robots meta / X-Robots-Tag, canonical, title, H1, indexability, rendered critical HTML, sitemap membership. Prefer live HTTP/browser evidence; separate observation vs inference.

## Focus areas

Indexability · canonical conflicts · robots intent · duplicates (lang/param/slash/www/http) · soft 404 · pagination/archives · multilingual self-canonical per language.

## Changes

Read-only default. Mutations need approval + rollback. Verify live after change.

## Output

Severity table: issue, evidence, owner (Rank Math/WPML/theme/host), fix, verify. No full HTML dumps.

## Token rules

One URL (or small set) at a time unless asked otherwise. Do not load schema ref for pure canonical/robots checks.
