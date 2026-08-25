# Deployment — Negareh Parsian

## Preferred Flow

Local → Validate → Diff → Staging when risk warrants → Production → Targeted purge → Smoke test

Production is not the default development environment.

## Before Deploy

Check only what is relevant:

- exact target environment/path
- intended files/routes
- current diff
- PHP syntax/lint/tests as applicable
- browser/mobile QA for UI changes
- SEO output for SEO-sensitive changes
- language variants for WPML changes
- rollback path
- cache invalidation plan

Do not deploy unrelated changes.

## Allowed Project-Owned Targets

Prefer:
- `wp-content/themes/enfold-child/`
- project-owned plugins/modules
- project-owned assets

Do not edit/deploy replacements for:
- `wp-admin/`
- `wp-includes/`
- Enfold parent theme
- third-party plugin source

## Production Interfaces

Available:
- cPanel
- FTP
- WP-CLI

Unavailable:
- SSH
- SFTP

FTP/cPanel file writes are high-risk. Back up/compare the exact target before replacement.

## WP-CLI

Read operations are preferred.

Writes such as search-replace, DB import, bulk content changes, users, updates, or deletes require explicit approval and rollback planning.

Use dry-run where supported.

## Database

Before production DB mutation:
- define exact scope
- verify backup
- use WordPress APIs/WP-CLI when safer
- test narrowly
- define rollback

Avoid raw SQL on serialized WordPress data unless necessary and understood.

## Backups / Rollback

Before major production changes, verify a usable backup/rollback path.

Do not leave `.sql`, `.zip`, `.tar.gz`, or other backups publicly accessible.

Rollback the smallest affected scope. Avoid restoring an old full DB if newer submissions/data could be lost.

## Cache

Layers may include:

Browser → Cloudflare → QUIC.cloud → LiteSpeed → Memcached → WordPress

Prefer targeted invalidation. Do not purge every layer by default.

Theme deploys that change markup need a LiteSpeed purge before verification, otherwise cached HTML hides the change while `filemtime` asset versions look correct.

LiteSpeed combines and delays JS until the first interaction, which swallows the first tap on interactive controls. It also strips query strings from static assets and serves them with a one-year max-age, so a `filemtime` version bump never reaches a visitor who already holds the old file.

A script that must run before any interaction therefore cannot be enqueued normally. `inc/enqueue.php` prints the mobile navigation script inline on `wp_footer`, tagged `data-no-optimize` / `data-no-defer` / `data-cfasync="false"`, so it ships with the markup it controls and a purge is enough to roll it out.

## Cloudflare / Infrastructure

DNS, WAF, SSL/TLS, cache rules, redirects, Workers, and origin-related changes require explicit approval and a rollback value/version.

Do not combine unrelated infrastructure changes in one deploy.

## Post-Deploy Smoke Test

Verify affected behavior:
- expected HTTP status
- page/UI rendering
- critical assets
- console/network
- EN/DE/FA routes when relevant
- forms/critical flow when affected
- canonical/robots/hreflang/schema when affected
- expected cache behavior

A successful upload is not a successful deployment until behavior is verified.

## Decision

Use:
- `READY`
- `READY WITH LOW-RISK NOTES`
- `BLOCKED`

Block unresolved risks to availability, security, indexation, multilingual routing, data integrity, or critical flows.

## Core Rule

Deploy only understood, minimal, reversible changes and verify the public result.
