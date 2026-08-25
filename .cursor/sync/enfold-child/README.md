# Enfold Child Theme Foundation

This Child Theme is intentionally narrow.

- `functions.php` is a loader only.
- Enfold/Avia owns page shell, normal page styling, footer, socket, builder output, and global colors.
- Enfold Theme Options remain the source of truth for global site colors.
- Child Theme visual scope is limited to:
  1. Header and mobile navigation (site-wide)
  2. Contact page
- Homepage layout and styling are owned by Enfold Advanced Layout Builder unless a future project decision adds Child components again.
- `assets/css/00-tokens.css` contains only non-color tokens needed by approved Child components.
- Contact-page assets load only on verified translated Contact page IDs.
- WPML integration helpers remain global when required.

Before release, verify Enfold rendering, WPML language variants, mobile navigation, the Contact page, caching, and console/PHP errors.
