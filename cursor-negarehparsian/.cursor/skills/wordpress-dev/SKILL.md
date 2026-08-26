---
name: wordpress-dev
description: >
  This skill should be used when the user asks for "WordPress development",
  "child theme", "hooks/filters", "enqueue", "PHP module", "template part",
  or safe WordPress implementation. Do not use for FTP deploy gates
  (deploy-release), REST-only ops (wordpress-api-ops), or pure visual design
  (frontend-ui-ux).
---

# WordPress Dev

## Load once

Read once per task. Load `references/hooks-enqueue.md` only for hook/enqueue deep work.

## Never edit

WP core · Enfold parent · third-party plugin source.

## Order

Setting/API → hook/filter → existing child module → new module → template-part → override only if necessary. Keep `functions.php` loader-thin (`inc/`, `template-parts/`, `assets/`).

## Code standards

- WP APIs; sanitize in, escape out; capabilities + nonces where needed.
- `$wpdb->prepare` for custom SQL; prefix/namespace all symbols.
- Conditional enqueue; no global heavy assets for one page.
- Preserve WPML language resolution; Rank Math owns SEO output—no duplicate JSON-LD.

## Verify

PHP lint · affected URL(s) · EN/DE/FA when relevant · no new console/PHP errors.

## Token rules

Touch only needed files. No broad refactors. Diff before deploy handoff (`deploy-release`).
