# Hreflang checks (load on demand)

For each URL in the set:
1. HTTP 200 (or intentional redirect to language home)
2. `rel=canonical` = self language URL
3. hreflang entries for en/fa/de (+ x-default policy)
4. Return links: A↔B reciprocal
5. No hreflang pointing to noindex/non-200

Evidence: live HTML head or `audit_page` hreflang array. Document in `docs/seo-state/` if systemic.
