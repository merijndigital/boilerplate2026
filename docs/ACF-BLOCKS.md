# ACF block conventions

## Existing block lifecycle

1. Define or update the field group through the Local JSON workflow in `docs/ACF-JSON.md`. AI agents may edit the appropriate JSON file directly.
2. Synchronize the Local JSON definition to ACF after validating it.
3. Add the block definition to the `$blocks` array in `functions/function-acf.php`.
4. Add the resulting `acf/<slug>` name to the appropriate allowed-block list in the same file.
5. Create its PHP render template under `parts/blocks/`, or under `parts/banners/` for a banner variant.
6. Reuse partials from `parts/partials/` and repeated item templates from `parts/items/`.
7. Add source CSS and component-scoped JavaScript only when the block needs them.
8. Tell the user which generated assets need a CodeKit rebuild, then validate all output that can be checked without compiling.

## Registration

Regular blocks use the central `register_acf_block_types()` registry. The registry supplies these defaults:

- category: `blocks`
- mode: `edit`
- ACF block version: `3`
- empty supports array unless overridden

Use a clear editor-facing title, an appropriate Dashicon, and a stable template path. Enable supports such as anchors explicitly when required. Do not introduce a separate registration system for one block.

## Template structure

At the start of a block template:

- normalize `$block` to an array.
- fetch fields once into clearly named variables.
- validate optional and polymorphic field values before using them.
- provide intentional defaults where a missing value still has a sensible presentation.

For the outer element:

- normally use a semantic `<section>`.
- use `block_title_sanitized( $block )` and `block_bg_classes()` where the shared section styling applies.
- escape the combined class with `esc_attr()`.
- read the optional block anchor safely and escape it with `esc_attr()`.
- omit the `id` attribute when there is no anchor rather than emitting malformed or multiline values.

Render nothing when a component has no meaningful content. Do not output empty headings, links, images, or interactive controls.

## Fields and editor experience

The theme's Local JSON files—not PHP field registration—are the source of truth for field groups. Follow `docs/ACF-JSON.md` whenever fields are added, removed, renamed, reordered, or reconfigured.

- Use descriptive field names that remain stable after release.
- Use repeaters for genuinely repeatable content and groups for cohesive structured values.
- Give editors field instructions where format or consequences are not obvious.
- Use conditional logic to hide irrelevant fields.
- Prefer attachment IDs for images so WordPress can create responsive image markup.
- Keep presentation choices constrained to intentional options rather than free-form classes.
- Treat existing Local JSON as user data: do not rewrite unrelated field groups.

## Shared patterns already present

- Titles and subtitles: `parts/partials/title.php`.
- ACF button repeater: `parts/partials/buttons.php`.
- Section class helpers: `block_title_sanitized()` and `block_bg_classes()` in `functions/function-custom.php`.
- Repeated cards, news entries, and USP entries: templates under `parts/items/`.

Study at least two relevant existing blocks before implementing a new one. Use `parts/blocks/text.php` as the cleaner baseline for field normalization and section attributes, while recognizing that older templates may contain legacy formatting that should not be copied blindly.
