# Development conventions

## PHP organization

Keep `functions.php` as a loader. Put code in the existing module that owns the concern:

- ACF and Gutenberg block setup in `functions/function-acf.php`.
- Enqueued assets in `functions/function-scripts.php`.
- general theme and WordPress behavior in `functions/function-custom.php`.
- block presentation in `parts/blocks/` or `parts/banners/`.
- reusable markup in `parts/partials/` or `parts/items/`.

Follow WordPress PHP Coding Standards. Use strict comparisons, guard optional data, and avoid assuming an ACF value has the expected type. Prefer WordPress APIs over custom equivalents.

Escape by context:

- plain text: `esc_html()`
- attribute values: `esc_attr()`
- URLs: `esc_url()`
- trusted rich text: `wp_kses_post()`
- restricted embeds: `wp_kses()` with an explicit allowlist

Use `get_template_part()` with the `$args` parameter for reusable partials. Check existing partial APIs before adding another partial or duplicating markup.

## CSS organization

The editable entry point is `wp-content/themes/devkit 2026/assets/styling/input.css`. It imports:

- `base.css` and `typography.css` for foundations.
- `components.css` and `buttons.css` for reusable components.
- `utilities.css` for project utilities.
- `header.css` and `footer.css` for shell-specific styling.

Use existing Tailwind utilities and the tokens declared in the `@theme` section of `input.css`. Follow `docs/TAILWIND.md` for utility-first markup, semantic colors, Figma value mapping, arbitrary values, dynamic classes, and component CSS decisions.

Write Tailwind utilities directly in editable PHP/HTML markup by default. In this project, “inline Tailwind” means classes in `class=""`; it does not mean HTML `style=""` attributes. Add a reusable visual pattern to the appropriate source CSS file rather than repeatedly using long arbitrary-value utility strings.

Do not edit `style.css` or `style.css.map` directly; CodeKit generates them from `input.css`. The user handles compilation.

## JavaScript organization

The editable source is `wp-content/themes/devkit 2026/assets/js/app.js`. CodeKit minifies it to `assets/js/app-min.js`, which WordPress enqueues.

Current JavaScript is dependency-free browser code except for globally enqueued Swiper and GSAP libraries. Keep features scoped to their component selectors and safely do nothing when their markup is absent.

When adding behavior:

- group it under a clear feature comment.
- query all matching block instances when a page can contain a block more than once.
- scope controls to the nearest block instead of using a single global control.
- guard DOM nodes and optional third-party globals before using them.
- support keyboard use and reduced motion where applicable.
- avoid inline scripts in block templates unless an existing WordPress/admin integration requires them.

Do not edit `assets/js/app-min.js` directly. The user handles compilation.
