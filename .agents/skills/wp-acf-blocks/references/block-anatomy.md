# ACF block anatomy

Apply these rules to new work and improve touched legacy code where doing so remains in scope.

## Data boundary

- Normalize callback input first: `$block = is_array($block ?? null) ? $block : array();`.
- Read each field once when practical, then normalize its expected shape.
- Confirm ACF return formats in JSON, especially images, links, relationships, and post objects.
- Supply deliberate defaults for optional choices and booleans.
- Use early returns when the block lacks its meaningful primary content.

## Section shell

- Derive the optional anchor from `$block['anchor']`, sanitize it with `sanitize_title()`, and emit `id` only when non-empty.
- Build classes as an array, remove empty values, and escape the final attribute with `esc_attr()`.
- Use existing layout tokens such as `container`, the 12-column grid, `gap-builder`, and `p-custom` where the design calls for them.
- Prefer semantic project colors such as primary and secondary over raw palette values when they express the design intent.

## Shared content

- Use `parts/partials/title.php` for the standard title/subtitle/header pattern.
- Use `parts/partials/buttons.php` for standard ACF link repeater output.
- Pass explicit argument arrays to partials. Do not make a partial depend invisibly on the caller's local variables.
- Extract a new partial only when markup or behavior is truly repeated and has a clear input contract.

## Output safety

Use the narrowest correct escaping function:

| Output | Function or rule |
| --- | --- |
| Plain text | `esc_html()` |
| Attribute | `esc_attr()` |
| URL | `esc_url()` |
| Intended rich text | `wp_kses_post()` |
| Allowed heading tag | Validate against an explicit `h1`–`h6` allowlist |
| Link target | Allowlist `_self` and `_blank`; add `rel="noopener noreferrer"` for `_blank` |

Avoid copying raw `the_field()` output into templates.

## Images and embeds

- Prefer `wp_get_attachment_image()` so WordPress supplies responsive image attributes and attachment alt text.
- If rendering an image array manually, use its alt value rather than the attachment title. Use an empty alt for decorative images.
- Preserve lazy loading unless the image is known to be above the fold and intentionally prioritized.
- Sanitize trusted embed HTML with an appropriate allowlist; do not echo arbitrary field HTML.

## Interactive blocks

- IDs for accordion panels, tabs, sliders, controls, and ARIA relationships must be unique across multiple instances of the same block.
- Derive an instance prefix from the block ID when available and sanitize it before use.
- Include the relevant semantics: buttons for controls, `aria-expanded`, `aria-controls`, labelled panels, keyboard behavior, and visible focus styles.
- Scope JavaScript lookup and state to the nearest block root. Never let initializing one block mutate every matching element on the page.
- Keep PHP markup hooks and `assets/js/app.js` selectors aligned.

## Tailwind and dynamic styles

- Never construct Tailwind utilities with interpolated fragments such as `bg-<?php echo $color; ?>`.
- Map field choices to complete literal class strings through an explicit allowlist.
- Use existing semantic tokens before adding arbitrary values.
- Figma measurements are evidence, not mandatory one-off utilities; select the closest established token unless the exact value carries meaningful visual intent.
- For truly dynamic values such as focal position, prefer a block-scoped CSS custom property or a direct element style over a repeated global selector such as `.valign`.

## Queries

- Normalize query-related fields before building `WP_Query` arguments.
- Keep manual selections in their intended order when the UI promises ordering.
- Handle an empty result without leaving broken wrappers.
- Call `wp_reset_postdata()` after every custom loop.

## Review checklist

- Does every referenced ACF field exist with the expected return format?
- Can optional or malformed values trigger warnings?
- Are output contexts escaped correctly?
- Are IDs unique with two copies of the block on one page?
- Are Tailwind classes statically discoverable?
- Is JavaScript instance-scoped and reinitialization-safe in the editor?
- Are repeated query, header, or item patterns delegated appropriately?
- Are editor preview and frontend output both usable?

