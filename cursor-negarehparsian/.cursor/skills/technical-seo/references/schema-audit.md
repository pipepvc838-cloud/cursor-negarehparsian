# Schema / Rank Math Audit (load on demand)

## Workflow

1. Extract JSON-LD entities only (`@type`, `@id`, `url`, likely source).
2. Flag duplicate `@id`/type and conflicting values.
3. Align schema URLs with language-specific canonicals.
4. Fix via Rank Math/settings/child-theme filters—never patch parent/plugin source.

## Ownership hints

- BreadcrumbList: one source; match visible crumbs when represented.
- Organization/WebSite/WebPage: stable `@id`; do not merge Person/Org without cause.
- FAQPage only for visible FAQs; reviews only if real.
- Hubs/archives: CollectionPage/ItemList without entity spam.
- Avoid duplicate Article/Person on non-article pages.

## Output

Critical→Low: entity, source, evidence, impact, fix, verification. Counts: sources, duplicates, conflicts.
