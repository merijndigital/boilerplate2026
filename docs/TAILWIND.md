# Tailwind and CSS conventions

This project uses Tailwind CSS v4 through PostCSS and CodeKit. The editable entry point and theme tokens are in `wp-content/themes/devkit 2026/assets/styling/input.css`.

## Utility-first markup

- Write Tailwind utility classes directly in editable PHP and HTML markup by default.
- “Inline Tailwind” means utilities in `class=""`. Do not use HTML `style=""` attributes unless a genuinely dynamic value cannot be represented safely by a class or CSS custom property.
- Do not create a CSS rule merely to hide an otherwise readable list of utilities from markup.
- Do not invent presentational hook classes whose only purpose is to target a separate stylesheet.
- Prefer data attributes and ARIA attributes as JavaScript hooks. A minimal semantic state class such as `is-open` is acceptable when useful.

Use source CSS when WordPress or a plugin generates markup that cannot be edited, or when the requirement involves shared rich-text rules, complex pseudo-elements, keyframes, intricate nested states, or a genuinely reusable component pattern.

## Semantic colors

Prefer color names that describe their design role rather than their raw appearance.

- Use `primary` for the main brand/action color.
- Use `secondary` for the supporting brand color.
- Use `body` for normal foreground text and icons.
- Use `background` for the normal page/surface background.
- Add explicit semantic tokens such as `surface`, `border`, `muted`, `error`, `success`, or `warning` when the design requires those recurring roles.
- Use palette names such as `blue`, `green`, `black`, or `white` only when that literal palette color—not a semantic role—is intentionally required.
- Keep raw hex, RGB, HSL, and OKLCH values in the `@theme` token layer rather than scattering them through templates or component files.

For example, prefer `bg-primary`, `text-secondary`, `text-body`, and `bg-background` where those roles apply. Do not replace a semantic token with its current underlying color name; the aliases must remain free to change for a future design.

## Figma values and Tailwind scales

Figma provides the visual specification, but its numeric output is not automatically the code architecture.

1. Check the existing Tailwind scale, `@theme` values, and project utilities first.
2. For spacing, dimensions, and radii, use the nearest existing utility when the difference is minor and visual fidelity is preserved.
3. Do not round values mechanically or change a value that controls important alignment, wrapping, ratios, container geometry, or a repeated design relationship.
4. Preserve exact brand colors through semantic tokens; never approximate them to a nearby default Tailwind color.
5. Map Figma text styles to named typography tokens. Do not scatter one-off font sizes or line heights through templates.
6. Use a one-off arbitrary value only when the exact value is genuinely necessary and no suitable token exists.
7. Promote a repeated arbitrary value to a named token or custom utility.

Avoid arbitrary pixel utilities such as `w-[69px]` when a standard utility is visually equivalent. Exact arbitrary values remain valid for exceptional structural needs such as a deliberate container width, calculated size, unusual aspect ratio, or a design-specific offset.

## Typography

- Prefer the named project scale: `text-h1` through `text-h6`, `text-lg`, `text-base`, `text-sm`, and `text-xs`.
- Choose semantic heading elements according to document hierarchy; visual size comes from the type token.
- Do not add `leading-*` utilities in template markup. Normal line height belongs to the typography token.
- If a component needs a deliberate exception, scope it in `assets/styling/typography.css` or add an appropriate reusable type token.
- Keep WordPress rich text within `.user-content` and centralize its unclassed headings, paragraphs, lists, tables, quotes, and links.
- Do not specify defaults such as `text-base`, `font-normal`, or `leading-normal` when inheritance already provides them.

## Dynamic class names

Tailwind must be able to discover every complete class literal. Do not construct utility names with PHP concatenation.

Avoid:

```php
$class = 'grid-cols-' . $columns;
```

Prefer:

```php
$class = match ( $columns ) {
	2       => 'grid-cols-2',
	3       => 'grid-cols-3',
	4       => 'grid-cols-4',
	default => 'grid-cols-1',
};
```

Keep presentation mappings near the component that owns them. Use `@source inline()` in `input.css` only when complete literal classes cannot reasonably appear in a scanned source file.

## Source CSS conventions

- Register every authored stylesheet through `assets/styling/input.css`.
- Prefer `@apply` with existing utilities and theme tokens when styling generated markup or a reusable component.
- Use raw CSS properties when Tailwind cannot express the rule clearly.
- Use native CSS nesting for descendants, modifiers, states, and pseudo-elements under the owning component root.
- Scope WordPress and plugin overrides beneath a component or plugin root.
- Reuse WordPress state classes such as `.current-menu-item` rather than creating a duplicate state system.
- Keep only useful technical comments; do not narrate obvious CSS.
- Avoid IDs for styling.
- Never edit generated `style.css` or its source map.

## Interactive and responsive states

- Implement all applicable states: default, hover, `focus-visible`, selected, active, open, disabled, loading, and error.
- Render the initial state server-side where practical.
- Let JavaScript update semantic state or ARIA attributes and let CSS control presentation.
- Respect `prefers-reduced-motion` for meaningful movement.
- Prefer responsive variants over duplicated mobile and desktop markup.
- Consider container queries when a reusable component depends on its own available width rather than the viewport.

## Build ownership

The user runs CodeKit. Agents edit only source PHP/CSS and tell the user when `style.css` must be regenerated. Do not introduce npm commands or another compiler to bypass the project workflow.
