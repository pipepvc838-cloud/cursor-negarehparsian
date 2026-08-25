# Architecture — Negareh Parsian

## Project

- Domain: `https://negarehparsian.com`
- Type: multilingual WordPress art / education / landing website
- Primary language: English
- Secondary: German, Persian
- Main goals: present masters/artworks, support exhibition/in-person sales interest, generate education leads

## Stack

- WordPress: current stable
- PHP: 8.3
- DB: MySQL/MariaDB-compatible
- Web server: LiteSpeed
- Theme: Enfold + Enfold Child
- Builder: Enfold Advanced Layout Builder + Gutenberg where suitable
- Multilingual: WPML
- SEO: Rank Math
- Cache/performance: LiteSpeed Cache + Memcached
- Edge/CDN: Cloudflare + QUIC.cloud
- Fonts: Inter (EN/DE), Estedad (FA), local WOFF2
- Image formats: AVIF / WebP

## URL Architecture

- English: `/`
- German: `/de/`
- Persian: `/fa/`
- HTTPS
- non-www

## Ownership

| Concern | Owner |
|---|---|
| Page/content rendering | WordPress + Enfold Child |
| Desktop header (990px and up) | Enfold |
| Mobile header + burger menu (989px and down) | Enfold Child (`inc/mobile-header.php`) |
| Multilingual routing/translation relations | WPML |
| Title/meta/canonical/robots/sitemap/schema | Rank Math |
| Visible breadcrumbs | Enfold |
| WordPress cache/asset optimization | LiteSpeed Cache |
| Object cache | Memcached |
| Edge/DNS/WAF | Cloudflare |
| Additional CDN/performance services | QUIC.cloud |

Do not create competing owners.

## Implementation Order

Configuration  
→ Native WordPress/Enfold setting  
→ Hook/filter  
→ Existing child-theme module  
→ New child-theme module/component  
→ Template part  
→ Template override  
→ Client-side workaround only when necessary

## Child Theme

Production path:

`public_html/wp-content/themes/enfold-child/`

Preferred structure:

```text
enfold-child/
├── functions.php
├── inc/
│   ├── setup.php
│   ├── enqueue.php
│   ├── hooks/
│   ├── integrations/
│   └── helpers/
├── template-parts/
│   ├── components/
│   ├── sections/
│   └── content/
├── assets/
│   ├── css/
│   ├── js/
│   ├── fonts/
│   └── images/
└── lang/
```

`functions.php` is loader/bootstrap only.

## Frontend Principles

- mobile-first
- server-render critical content
- semantic HTML
- minimal JS
- conditional assets
- reusable components/tokens
- RTL/LTR-safe CSS using logical properties
- artwork remains visually dominant

## SEO Principles

- Rank Math owns SEO output.
- Enfold owns visible breadcrumbs.
- WPML owns language routing/translation relationships.
- Avoid duplicate JSON-LD or metadata.
- Manual JSON-LD already present is legacy; verify ownership before changing.
- Important content/links remain visible and crawlable.

## Performance Principles

- measure before optimizing
- protect LCP/CLS/INP
- do not lazy-load confirmed LCP image
- responsive images with intrinsic dimensions
- local fonts; preload only critical resources
- avoid overlapping Cloudflare/LiteSpeed/QUIC optimizations
- prefer targeted cache invalidation

## Security / Operations

- no dedicated security plugin currently
- Cloudflare WAF not fully configured
- MFA/login protection/backups require formalization
- Application Password available for API work
- scoped Cloudflare token available
- no secrets in repository/docs

## Infrastructure

- Hosting: Pars Pack cloud, Europe
- cPanel: available
- FTP: available
- WP-CLI: available
- SSH/SFTP/root shell: unavailable
- web root: `public_html`
- server cron: not configured

## Critical User Flows

1. Home/Landing → Masters/Categories → Artwork/Master → inquiry/contact
2. Course/Master → form/contact → lead
3. Language switch → equivalent EN/DE/FA page

## High-Risk Areas

- canonical / robots / hreflang
- language URL structure
- production REST/WP-CLI writes
- DNS / WAF / SSL / Workers
- production file/DB changes
- broad cache/optimization changes

## Core Rule

Preserve ownership, keep changes small, use supported extension points, and verify the rendered/public result.
