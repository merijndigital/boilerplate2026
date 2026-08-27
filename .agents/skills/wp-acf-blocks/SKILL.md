---
name: wp-acf-blocks
description: Create, update, refactor, or review PHP templates, partials, ACF JSON, styling, and JavaScript for this repository's WordPress ACF blocks. Use when work concerns files under parts/, an ACF block field group, block rendering, or block-specific frontend behavior. Do not use for unrelated WordPress administration or generic PHP work.
---

# WordPress ACF blocks

Use the existing blocks as evidence of project conventions, not as infallible templates. Preserve good established patterns while correcting legacy weaknesses in touched code.

## Start with project context

Read the relevant repository guidance before editing:

- `docs/ACF-BLOCKS.md`
- `docs/ACF-JSON.md` when fields change
- `docs/TAILWIND.md` when markup or classes change
- `docs/ACCESSIBILITY.md` for interactive or media blocks

Then inspect:

1. The block's PHP file under `wp-content/themes/devkit 2026/parts/`.
2. Its matching field group under `wp-content/themes/devkit 2026/acf-json/`.
3. Any partials, CSS, or JavaScript the block calls.
4. One strong reference selected from [reference-map.md](references/reference-map.md).

Do not assume a field name, return format, or nullable value from template usage alone. Confirm it in ACF JSON.

## Implement coherently

Use [block-anatomy.md](references/block-anatomy.md) as the implementation and review checklist.

- Normalize `$block` and field values before rendering.
- Render only when the block has meaningful primary content.
- Reuse shared title and button partials where their API fits.
- Escape at output according to context.
- Generate block-instance-safe IDs and scope interactive JavaScript to that instance.
- Keep Tailwind class names literal and discoverable. Map variants through explicit allowlists.
- Keep dynamic presentation values narrowly scoped; prefer a CSS custom property over a repeated global inline-style selector.
- Reset WordPress post data after custom queries.
- Treat placeholder, unused, and explicitly unfinished templates as historical context only.

When changing fields, edit ACF JSON as the source of truth. Preserve existing field and group keys unless a genuinely new object is required.

## Verify and hand off

- Run `php -l` on changed PHP files.
- Parse changed JSON files.
- Run focused linting or static checks already available in the repository.
- Run `git diff --check` and inspect the final diff.
- Do not run CodeKit or compile assets; the user owns compilation.
- Report any ACF sync action or CodeKit compilation the user must perform.

