---
name: cloudflare-safe-ops
description: Safely inspect and manage Cloudflare using read-first diagnostics, scoped DNS/WAF/cache/SSL/Workers changes, rollback planning, and production verification.
---

# Cloudflare Safe Ops

## Load once

Read this file **once per task**; do not re-read.

## Use For

DNS, proxy/CDN, SSL/TLS, WAF/firewall, cache rules, redirects, Workers, zone diagnostics, and scoped Cloudflare changes.

## Default

Read-only first:

Inspect → confirm zone/resource → identify owning layer/root cause → capture current value → plan rollback → mutate only when explicitly required → verify.

Use scoped least-privilege API tokens; never expose secrets.

## High-Risk Areas

- DNS / proxy status
- SSL/TLS
- WAF/firewall
- redirects
- cache rules
- Workers/routes
- origin/zone security settings

Production mutations require explicit approval.

## Safety

DNS:
- confirm hostname/type/value/proxy/dependencies/rollback

WAF:
- prefer narrow path/method/host rules
- do not disable protection globally

Cache:
- inspect headers/rules/cookies/query behavior
- avoid caching admin/login/authenticated/write routes
- prefer targeted purge

Redirects:
- check WordPress/Rank Math ownership
- avoid loops/chains and broad patterns

Workers:
- inspect route binding and current behavior
- keep changes minimal
- preserve rollback version
- verify SEO/status/cache/bypass behavior

## Layer Ownership

Clarify Cloudflare vs LiteSpeed vs QUIC.cloud before changing optimization.

Do not strip/rewrite query parameters blindly; preserve functional WordPress/WPML parameters.

## Verification

Check DNS/HTTP, SSL, route behavior, cache status, WordPress/UI, multilingual routes, and SEO-sensitive headers/redirects when relevant.

## Core Rule

Read first, change narrowly, keep rollback, and never trade security/availability/SEO for a quick fix.
