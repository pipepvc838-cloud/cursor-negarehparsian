# Design System — Negareh Parsian

## Direction

Minimal, editorial, gallery-like, refined, culturally sophisticated, art-first, premium without excess.

Artwork is the visual focus; UI frames it rather than competing with it.

## Colors

```text
Primary          #920D12
Primary Hover    #B4161D
Primary Dark     #6E090D
Primary Deep     #450609

White            #FFFFFF
Warm White       #FBF8F7
Soft Brand BG    #F7EEEE

Heading          #241A1A
Body             #4A4141
Muted            #756C6C
Border           #E8E1E1
Footer           #310507
```

```css
:root {
  --color-primary: #920D12;
  --color-primary-hover: #B4161D;
  --color-primary-dark: #6E090D;
  --color-primary-deep: #450609;
  --color-white: #FFFFFF;
  --color-bg: #FBF8F7;
  --color-bg-soft: #F7EEEE;
  --color-heading: #241A1A;
  --color-body: #4A4141;
  --color-muted: #756C6C;
  --color-border: #E8E1E1;
  --color-footer: #310507;
}
```

Do not add near-duplicate colors without need.

## Typography

- English/German: Inter
- Persian: Estedad
- self-hosted WOFF2
- preferred weights: 400 / 500 / 600 / 700
- responsive sizing with `clamp()` where useful
- editorial, calm rhythm

## Layout

- main container: 1280–1440px
- editorial text: 720–840px
- gutters: mobile 20–24px; tablet 32–48px; desktop 48–72px
- generous whitespace; consistent vertical rhythm
- avoid arbitrary widths

Spacing scale:

`4, 8, 12, 16, 24, 32, 48, 64, 80, 96, 128`

Section spacing:
- mobile: 56–72px
- tablet: 72–96px
- desktop: 96–128px

## Surface

- controls radius: 6–8px
- cards: 8–12px
- media: 8–16px
- border: `1px solid #E8E1E1`
- shadows: subtle and rare

Prefer whitespace/composition over excessive boxes.

## Buttons

Primary:
- background `#920D12`
- hover `#B4161D`
- text white

Secondary:
- transparent
- border/text `#920D12`

Rules:
- one dominant CTA per visual region
- minimum control height 44–48px
- avoid excessive pills
- use explicit action labels

## Artwork / Gallery

Preserve:
- aspect ratio
- color fidelity
- detail
- composition

Avoid:
- unnecessary crop
- heavy overlays/filters
- aggressive zoom
- text covering artwork

Preferred:
- editorial grid
- controlled asymmetry
- curated rhythm
- masonry only when image proportions justify it

## Hero

- one clear focal point
- restrained copy
- strong artwork
- limited CTA count
- minimal decoration
- one primary LCP candidate

Avoid heavy autoplay sliders unless justified.

## Components

Preferred reusable components:

`Hero`, `Artwork Card`, `Artwork Gallery`, `Master Card`, `Master Profile`, `Section Header`, `Editorial Intro`, `Course Block`, `CTA`, `Contact Block`, `Breadcrumb`, `Language Switcher`.

Reuse before creating variants.

## RTL / LTR

- English/German: LTR
- Persian: RTL

Prefer logical CSS:
`margin-inline`, `padding-inline`, `border-inline`, `inset-inline`, `text-align:start`.

Verify navigation, breadcrumbs, arrows, icons, galleries, forms, and language switching.

## Accessibility

Required:
- semantic HTML
- keyboard navigation
- visible focus
- sufficient contrast
- meaningful labels
- logical headings
- useful alt text
- touch-friendly controls

ARIA only when native semantics are insufficient.

## Motion

- subtle and purposeful
- 150–350ms typical
- prefer opacity/transform
- respect `prefers-reduced-motion`

Avoid continuous animation, heavy parallax, dramatic zoom, and layout-shifting motion.

## Images / Performance

- AVIF preferred, WebP fallback
- intrinsic dimensions
- responsive `srcset`/`sizes`
- optimize file size without degrading artwork
- lazy-load below fold
- never lazy-load confirmed LCP image

## Anti-Patterns

Avoid by default:
- generic purple SaaS gradients
- excessive glassmorphism/neon
- arbitrary bento grids
- excessive rounded cards/pills
- decorative blobs
- icon-heavy feature grids
- generic huge hero copy
- animation everywhere

## Priority

Artwork Integrity → Usability → Hierarchy → Accessibility → Brand → Responsive Quality → Performance → Decoration

## Core Rule

The artwork is the hero. Use typography, whitespace, proportion, and composition to create a quiet, premium gallery experience.
