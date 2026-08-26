# Negareh Parsian — Shared Agent Contract

This repository is shared by Cursor and Codex. `AGENTS.md` is the common project-level source of truth. Tool- or agent-specific files must extend it, not duplicate or contradict it.

## Project

WordPress multilingual art/education site using Enfold Child, WPML, Rank Math, LiteSpeed Cache, Memcached, Cloudflare, and QUIC.cloud. Current remote development/QA target: `https://baminu.ir`. Future production: `https://negarehparsian.com`.

## Operating Rule

Inspect → Decide → Modify minimally → Verify.

- Work only from current evidence; do not assume remote/local state.
- Read only task-relevant files/docs. Do not scan the full repository or load unrelated skills/tools.
- Preserve existing user/agent changes; inspect relevant `git status`/`git diff` before finishing code changes.
- Prefer the smallest complete, reversible change; avoid unrelated refactors.

## Ownership & Safety

- Never modify WordPress core, Enfold parent theme, or third-party plugin source.
- Custom code belongs in the Enfold Child Theme or other project-owned modules.
- Keep `functions.php` bootstrap/loader-only; prefer settings/API → hooks/filters → existing module → new module/component → template override only when necessary.
- WPML owns language routing/translation relations; Rank Math owns title/meta/canonical/robots/sitemap/schema; Enfold owns visible breadcrumbs.
- Preserve EN/DE LTR and FA RTL behavior. Keep important SEO content server-rendered/crawlable where practical.
- Protect LCP/CLS/INP; use mobile-first, semantic HTML, minimal JS, conditional assets, intrinsic media dimensions, and local fonts where practical.
- Never expose, print, log, commit, or embed credentials/secrets.

## Remote / Production Changes

Read-only inspection is the default. Any remote write affecting files, WordPress content/settings, DB, SEO, WPML, Cloudflare, caches, users/auth, or public behavior requires explicit user approval plus a rollback path. One approval covers the same continuous task, target environment, and agreed deployment scope; do not ask again for each related FTP/API write or normal verification read. Ask again only if the target, scope, risk level, or destructive nature materially changes. Deploy only the requested scope and verify the public result.

## Shared MCP

`negareh-ops` is the project MCP for FTP + authenticated WordPress REST operations. Both Cursor and Codex use the same server code and the same local secret file. Read operations are preferred; writes remain approval-gated by this contract, with approval scoped to the task rather than each individual tool call.

## Remote target routing

- For `baminu` / `baminu.ir`, use `negareh-ops-baminu`.
- For `negarehparsian` / `negarehparsian.com`, use `negareh-ops-negarehparsian`.
- Verify the target with `connection_status` before every remote write.

## On-demand Sources

Read only when relevant:
- `docs/architecture.md` — architecture/ownership
- `docs/design-system.md` — visual system
- `docs/seo-baseline.md` — SEO baseline
- `docs/environments.md` — targets/access
- `docs/deployment.md` — deploy/rollback
- `docs/integrations.md` — service ownership/MCP

## Skill Router (Cursor + Codex)

Shared skills live under `.cursor/skills/<name>/SKILL.md`. Both Cursor and Codex must use this table to pick **one primary skill**, then load only that `SKILL.md` (and its `references/` only when the skill says so). Do not load sibling skills unless handing off.

| Task signals (FA/EN) | Load |
|---|---|
| pillar/cluster, content map, topical architecture, keyword strategy, زودبازده/دیر بازده/پر رقابت, internal-link plan, Art Magazine planning, competitor SERP/content audit, why competitors rank, content gaps | `.cursor/skills/content-pillar-cluster/SKILL.md` |
| write/edit post or article, Art Magazine draft, hub/landing copy, rewrite thin content, editorial tone/structure | `.cursor/skills/content-editorial/SKILL.md` |
| WordPress REST read/write, Application Password ops, content/metadata API | `.cursor/skills/wordpress-api-ops/SKILL.md` |
| Cloudflare DNS/WAF/cache/SSL/Workers | `.cursor/skills/cloudflare-safe-ops/SKILL.md` |
| pre-deploy gate before staging/production | `.cursor/skills/pre-deploy-check/SKILL.md` |

Content pipeline order when multiple apply: `content-pillar-cluster` → `content-editorial` → `wordpress-api-ops` (publish only with approval).

Rules under `.cursor/rules/` remain Cursor-oriented constraints; Codex still honors ownership/safety in this file and `docs/*`. Do not dump every skill into context.

## Completion

Report briefly: what changed, where, validation performed, and remaining risk/limitation.
