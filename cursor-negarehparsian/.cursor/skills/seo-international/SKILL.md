---
name: seo-international
description: >
  This skill should be used when the user asks for "SEO:I18N", "hreflang",
  "WPML SEO", "multilingual SEO", or EN/FA/DE language targeting and
  cross-language cannibalization. Do not use for single-language content drafting alone.
---

# SEO International (EN / FA / DE)

## Load once

Read once. Load `references/hreflang-checks.md` only for audit steps.

## Ownership

WPML owns language relationships and hreflang behavior. Each language canonicalizes to **itself**. Never cross-canonicalize translations.

## Rules

- Internal links stay same-language.
- FA = RTL; EN/DE = LTR — content and UI must match.
- Keyword tiers and SERP research are **per language** (separate competitor shortlists).
- One primary intent per language URL; translations are equivalents, not duplicates to merge.

## Workflow

1. Confirm language trio / missing translations via WPML or live hreflang.
2. Validate reciprocal hreflang + self-canonical per language (`seo-audit` `audit_page` or GSC inspect).
3. Flag x-default if present/missing intentionally.
4. Fix via WPML/Rank Math settings or child-theme filters — not parent/plugin hacks.

## Output

Language · URL · canonical · hreflang set · issues · owner · verify
