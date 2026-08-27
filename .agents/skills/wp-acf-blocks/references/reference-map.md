# Existing block reference map

The files below are starting references. Copy a pattern only after checking it against the current ACF JSON and the block anatomy rules.

## Strong foundations

| Need | Starting reference | What to reuse | Caution |
| --- | --- | --- | --- |
| General block normalization | `parts/blocks/text.php` | `$block` normalization, defaults, anchor/class construction, rich-text escaping, shared partials | Adapt its content guard to the new block's actual primary content |
| Standard headings | `parts/partials/title.php` | Argument normalization, heading-tag allowlist, conditional output | Keep argument passing explicit |
| Standard buttons | `parts/partials/buttons.php` | Repeater validation, link validation, target allowlist, escaping | Confirm the field return format first |
| Item partial contract | `parts/items/card.php` | Defensive `$args` handling and conditional item content | Do not copy its dynamically constructed Tailwind background class |
| Related post query | `parts/items/related-news.php` | Query guard and post-data reset | Verify its query assumptions for the new use case |
| Image slider | `parts/blocks/image-slider.php` | Media loop and Swiper-oriented structure | Improve alt handling, IDs, and instance scoping |
| Video/embed | `parts/blocks/video.php` | Media presentation starting point | Review embed sanitization and accessibility before reuse |
| Split media layout | `parts/blocks/text-media.php` | Responsive content/media composition | Normalize fields and formatting consistently |
| Query variants | `parts/blocks/news.php` | Branching between selections and query criteria; reset behavior | Avoid duplicating its header markup and normalize all inputs |
| Banner routing | `parts/blocks/banner-index.php` | Small dispatcher selecting a banner variant | Keep allowed variants explicit and provide safe fallback behavior |
| Repeated items | `parts/blocks/usps.php` | Delegating each item to a partial | Consolidate duplicated branch markup when touching it |
| Paired sliders | `parts/blocks/nav-slider.php` | Coordinated Swiper markup | Add normal block shell, fallbacks, unique hooks, and scoped JS |

## Useful structures needing upgrades

- `parts/blocks/accordion.php`: useful content hierarchy, but add unique instance IDs, buttons, ARIA state, and scoped behavior.
- `parts/blocks/tabs.php`: useful tab/panel concept, but add unique IDs, tab semantics, keyboard behavior, and scoped behavior.
- `parts/banners/banner-home.php` and `banner-simple.php`: useful banner layouts, but do not repeat global `.valign` inline styles; scope dynamic focal positioning per instance.
- `parts/banners/banner-custom.php`: treat as an alias/dispatcher rather than a full implementation example.

## Legacy or unfinished references

Do not use these as implementation templates without a deliberate rewrite:

- `parts/blocks/cards.php`: placeholder.
- `parts/blocks/contact.php`: unfinished and contains hardcoded or fragile behavior.
- `parts/blocks/form.php`: raw field output and hardcoded form assumptions.
- `parts/banners/banner-single.php`: unfinished/broken assumptions and partial usage.
- `parts/banners/unused/`: historical files outside the active pattern set.

Across older templates, correct these recurring issues rather than reproducing them:

- Repeated `get_field()` calls for the same value.
- Empty or malformed multiline `id` attributes.
- IDs such as `accordion-item-0` that collide across block instances.
- Attachment titles used as image alt text.
- Raw WYSIWYG or shortcode/form output.
- Dynamic Tailwind class fragments.
- Hardcoded Gravity Forms IDs.
- Repeated header/query markup that should use a partial or helper.

