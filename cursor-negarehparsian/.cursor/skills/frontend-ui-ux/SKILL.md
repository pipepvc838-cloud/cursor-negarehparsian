---
name: frontend-ui-ux
description: >
  This skill should be used when the user asks to "design UI", "redesign", "UI-FIX",
  "visual QA", "responsive/RTL check", "design system", "typography/layout",
  "spacing/overflow", or implement frontend visuals for Negareh Parsian. Do not use
  for SEO content strategy or WordPress PHP architecture alone.
---

# Frontend UI/UX

## Load once

Read once per task. Then load **one** ref max unless both design+QA are explicit:
- new/redesign → `references/design.md`
- visual QA / UI-FIX → `references/qa.md`
- tokens/system → `docs/design-system.md` (not both design+full docs unless needed)

## Project constraints

Preserve Negareh identity/tokens. EN/DE LTR + FA RTL. Mobile-first. Semantic HTML, minimal JS. Intrinsic media dims. Child-theme assets only; conditional enqueue. Prefer reuse over one-offs.

## Modes

| Mode | Do |
|---|---|
| Design | Distinctive art-academy direction; follow `references/design.md`; avoid generic AI looks |
| Implement | Smallest CSS/JS/PHP template change; match existing patterns |
| QA | Evidence via browser/screenshots; `references/qa.md` |

## Output

Design: brief direction (palette/type/layout/signature) then code. QA: viewport defects with severity. Always note LTR/RTL coverage when FA involved.

## Token rules

No redesign when a fix suffices. No dumping entire design-system doc. Screenshots over long prose when available.
