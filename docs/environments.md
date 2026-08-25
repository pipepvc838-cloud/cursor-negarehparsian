# Environments — Negareh Parsian

## Production

- URL: `https://negarehparsian.com`
- Hosting: Pars Pack cloud
- Region: Europe
- Web server: LiteSpeed
- PHP: 8.3
- Web root: `public_html`
- Control panel: cPanel
- Child theme: `public_html/wp-content/themes/enfold-child/`

Access:
- cPanel: yes
- FTP: yes
- WP-CLI: yes
- SSH: no
- SFTP: no
- root shell: no

Services:
- Cloudflare: active
- QUIC.cloud: active
- LiteSpeed Cache: active
- Memcached: active
- WPML: active
- Rank Math: active
- Google Search Console: connected

Production is high-risk. Default to read-only diagnostics until a write is explicitly approved.

## Local

Preferred development target for code/design iteration.

Workflow:

Edit → Validate → Browser QA → Diff → Deploy

Do not hard-code local URLs or credentials.

## Staging

Recommended for:
- template overrides
- major UI changes
- WPML routing/settings
- Rank Math global SEO changes
- LiteSpeed/Cloudflare optimization changes
- PHP/plugin/theme updates
- risky API/integration work

If staging is unavailable, increase backup, diff, rollback, and smoke-test discipline.

## Current Gaps

Not formally established/configured:
- backup policy
- MFA
- login protection
- full Cloudflare WAF policy
- server cron
- continuous CWV monitoring

Treat these as operational debt, not assumptions that a tool may silently change.

## Secrets

Never store credentials in this file or repository.

## Core Rule

Always identify the target environment before any remote, destructive, infrastructure, database, or production write.
## Current Active Test Environment

- URL: `https://baminu.ir`
- Purpose: active development and testing environment
- This is the primary remote target during the current build phase.
- Use this environment for browser inspection and QA unless the task says otherwise.

## Future Production

- URL: `https://negarehparsian.com`
- Status: future final production domain
- Do not treat this domain as the current implementation during development.
- Migration will occur after development and validation are complete.

## Environment Selection Rule

Unless explicitly instructed otherwise:

1. Local workspace → code inspection/editing
2. `negarehparsian.com` → current remote browser/testing target
3. `baminu.ir` → legacy/alternate target only when explicitly requested

Do not inspect or modify another domain based only on project naming.
