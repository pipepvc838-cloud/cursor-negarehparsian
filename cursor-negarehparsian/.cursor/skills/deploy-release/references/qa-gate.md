# Release QA Gate (load on demand)

Scale tests to risk (copy/CSS = light; bootstrap/auth/SEO/index = heavy).

Check as relevant: PHP/JS errors · key templates · WPML routes · Rank Math outputs · cache headers · forms · obvious CWV regressions.

Post-deploy: smoke affected URLs desktop+mobile; FA RTL if touched. Fix only with approval; otherwise report `BLOCKED` issues.
