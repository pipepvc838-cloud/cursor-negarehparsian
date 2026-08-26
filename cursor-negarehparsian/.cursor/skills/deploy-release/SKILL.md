---
name: deploy-release
description: >
  This skill should be used when the user asks to "deploy", "FTP upload",
  "pre-deploy check", "release QA", "rollback", or smoke-test after WordPress
  changes. Do not use for feature coding (wordpress-dev) or Cloudflare-only
  changes (cloudflare-safe-ops).
---

# Deploy & Release

## Load once

Read once per task. Load `references/ftp-mcp.md` only when uploading files; `references/qa-gate.md` for release/smoke scope.

## Default

Identify target (`baminu` / `negarehparsian`) → scope/diff → backup/rollback → upload via **negareh-ops MCP** (not ad-hoc FTP scripts unless MCP unavailable) → verify public result → purge only what is needed.

## Hard limits

No core/parent/plugin overwrite. No secrets in git. Production writes need task-scoped approval per `AGENTS.md`.

## Decision

`READY` | `READY WITH LOW-RISK NOTES` | `BLOCKED`

## Token rules

Do not re-read this skill mid-deploy. Verify only affected routes/languages. No full-site crawl unless risk is high.
