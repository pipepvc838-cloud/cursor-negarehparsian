---
name: site-diagnostics
description: >
  This skill should be used when the user asks for "server diagnostics",
  "5xx/timeout", "cPanel", "WP Toolkit", "database audit", "autoload/transients",
  "Core Web Vitals", "LCP/CLS/INP/TTFB", or hosting/resource issues. Do not use
  for content SEO or routine deploys.
---

# Site Diagnostics

## Load once

Read once. Load **one** ref matching the symptom:
- HTTP/PHP/DNS/TLS → `references/server.md`
- cPanel / Toolkit UI → `references/hosting-ui.md`
- DB bloat/autoload → `references/database.md`
- LCP/CLS/INP/TTFB → `references/web-vitals.md`

## Method

Evidence first (HTTP headers, logs, DevTools, MCP). Separate origin vs CDN/cache vs app. Negareh stack: LiteSpeed, Memcached, Cloudflare (when proxied), QUIC.cloud—do not overlap fixes blindly.

## Output

Likely layer, evidence, impact, safest next action. Prefer reversible toggles over broad changes.

## Token rules

One incident thread. No loading all refs. No full log pastes—cite excerpts.
