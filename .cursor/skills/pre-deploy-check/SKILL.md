---
name: pre-deploy-check
description: Run a concise pre-deployment gate across code, WordPress runtime, UI, SEO, performance, multilingual behavior, security, integrations, and rollback readiness.
---

# Pre-Deploy Check

## Use For

Immediately before staging/production deployment of meaningful child-theme, UI, WordPress, SEO, WPML, performance, API, Cloudflare, or multi-file changes.

## Context

Identify target environment, inspect changed files/diff/routes, read `docs/deployment.md`, follow `.cursor/rules/70-deployment-ops.mdc`, and load only relevant rules/skills.

## Gate

Check:
1. environment/target
2. scope/diff
3. project-owned file ownership
4. PHP/JS/CSS syntax/runtime
5. affected WordPress pages/flows
6. UI mobile/desktop + RTL/LTR when relevant
7. SEO outputs when relevant
8. WPML routing/translation behavior
9. obvious performance regressions
10. API/Cloudflare/security risks
11. backup/rollback
12. targeted purge plan
13. post-deploy smoke test

Block on unresolved risk to availability, security, indexation, multilingual routing, data integrity, or critical flows.

## Production Approval

Explicit approval is required before production file/DB/API/WP-CLI writes, DNS/WAF/SSL/Workers/cache-rule changes, bulk content, and other material mutations. Treat approval as task-and-scope based rather than per tool call; request it again only when target, scope, risk, or destructive behavior changes.

## Decision

Return:
- READY
- READY WITH LOW-RISK NOTES
- BLOCKED

Report scope, concise pass/fail checks, blocking issues, and deploy/rollback notes.

## Core Rule

A successful upload is not a successful deployment until affected public behavior is verified.
