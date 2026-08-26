---
name: content-editorial
description: >
  This skill should be used when the user asks to "write a post", "edit an article",
  "Art Magazine draft", "pillar/cluster copy", "hub/landing copy", "rewrite thin
  content", "apply editorial standards", "fix headings", "add internal links to draft",
  or revise multilingual EN/FA/DE copy for Negareh Parsian. Do not use for
  pillar–cluster strategy, keyword tiers, or competitor SERP audits
  (content-pillar-cluster first). Do not publish via REST/FTP alone
  (wordpress-api-ops after approval).
---

# Content Editorial

## Load

1. Read this file fully.
2. If no brief exists, run or request `content-pillar-cluster` first (map + brief).
3. Load `references/voice-and-structure.md` only when drafting/revising prose.
4. Read `docs/seo-baseline.md` only for ownership/intent conflicts—not as a style guide dump.

## Scope

In scope: draft/revise body copy, headings, anchors, CTAs, alt-text suggestions, Rank Math title/meta **suggestions**.

Out of scope: topic strategy, competitor audits, keyword tiering, WP/Rank Math/WPML writes.

## Workflow

1. Confirm lang, URL role (pillar|cluster|magazine), primary keyword + tier, must-link list.
2. Draft from the brief outline; one H1; descriptive H2/H3; server-renderable text.
3. Insert crawlable same-language internal links with descriptive anchors (no “click here”).
4. Suggest title/meta only; Rank Math remains owner.
5. Return draft + checklist; hand publish to `wordpress-api-ops` when asked.

## Non-negotiables

- Accurate art/history claims only; no fabricated masters, dates, or attributions.
- No keyword stuffing; natural language for the target locale (proper FA RTL copy, not machine-calque).
- Do not cannibalize another URL’s primary intent.
- Do not add manual JSON-LD; do not fight Rank Math/WPML.
- Competitor text is reference only—never paste.

## Default output

1. Title suggestion  
2. Meta description suggestion (≤~155 chars where practical)  
3. Body (headings + prose + links)  
4. Internal-link list used  
5. Open factual gaps / image needs  
6. Publish readiness: READY | NEEDS BRIEF | NEEDS FACTS  

## Core Rule

Write for the reader and the topic map: clear structure, true claims, same-language links that reinforce our pillars—not SEO decoration.
