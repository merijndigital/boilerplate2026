# Figma and design implementation

## Current implementation tokens

Tailwind v4 theme values live in `wp-content/themes/devkit 2026/assets/styling/input.css`.

Current breakpoints are:

- `sm`: 640px
- `md`: 768px
- `lg`: 1024px
- `xl`: 1280px
- `2xl`: 1536px

The same file owns font families, type scales, radii, semantic colors, and primary/secondary aliases. Treat these tokens as placeholders to reconcile with the supplied Figma library; do not create parallel token systems in random templates.

## Figma-to-code workflow

Before implementing a design:

1. Inspect the exact Figma frames, components, variants, variables, and assets.
2. Identify which existing theme blocks and partials match the design.
3. Map Figma colors, typography, spacing, radii, and breakpoints according to `docs/TAILWIND.md`: prefer existing semantic tokens and standard utilities when they preserve the design; do not mechanically reproduce every Figma number as an arbitrary pixel class.
4. List genuine token gaps before adding values.
5. Determine editable content and model it with ACF fields.
6. Implement mobile and desktop behavior intentionally; do not infer responsive behavior solely by scaling the desktop frame.
7. Compare the rendered page against Figma at the relevant viewport sizes.

Prefer reusable SVG or image assets exported from Figma over approximating brand artwork in CSS. Preserve meaningful image aspect ratios and focal behavior. Decorative imagery must not create meaningless screen-reader output.

## Fidelity decisions

Figma is authoritative for visual intent, but code must also satisfy:

- semantic document structure.
- accessible interaction and focus behavior.
- real and variable CMS content.
- responsive layouts between supplied frames.
- the project's existing reusable patterns.

If those requirements conflict with a literal Figma implementation, document the decision rather than silently degrading either the design or usability.

## Figma value fidelity

Do not blindly copy every Figma measurement into an arbitrary Tailwind class. First compare it with the existing Tailwind scale and project tokens:

- Use the nearest existing spacing, size, radius, or breakpoint token when the difference is minor and does not materially change alignment, rhythm, wrapping, or composition.
- Do not round mechanically. Preserve an exact value when it is visually or structurally important, such as a container width, grid relationship, media ratio, intentional offset, or alignment shared across components.
- Do not approximate brand colors. Map them to `primary`, `secondary`, or another semantic token, adding or correcting the token definition when necessary.
- Do not casually round typography. Reconcile Figma text styles with the named project type scale; add or update a shared type token when the design requires a genuinely different reusable value.
- When an exceptional exact value is needed once, an arbitrary value is acceptable. When it recurs, promote it to a named token or utility.

The goal is a coherent design system that matches Figma, not a collection of unrelated pixel literals and not an approximation that visibly drifts from the design.
