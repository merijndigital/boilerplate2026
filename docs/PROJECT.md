# Project map

## Repository layout

- `wp-content/themes/devkit 2026/`: active custom theme.
- `wp-content/themes/devkit 2026/functions.php`: small loader for the theme function modules.
- `wp-content/themes/devkit 2026/functions/function-acf.php`: ACF Local JSON paths, block categories, block registration, allowed blocks, and editor styling.
- `wp-content/themes/devkit 2026/functions/function-scripts.php`: frontend styles and scripts.
- `wp-content/themes/devkit 2026/functions/function-custom.php`: theme support, menus, WordPress admin changes, and shared PHP helpers.
- `wp-content/themes/devkit 2026/parts/blocks/`: PHP render templates for regular ACF blocks.
- `wp-content/themes/devkit 2026/parts/banners/`: banner variants and banner routing.
- `wp-content/themes/devkit 2026/parts/partials/`: reusable presentation partials such as titles and buttons.
- `wp-content/themes/devkit 2026/parts/items/`: repeated item/card templates.
- `wp-content/themes/devkit 2026/acf-json/`: version-controlled ACF field groups and related ACF definitions.
- `wp-content/themes/devkit 2026/assets/styling/`: source CSS.
- `wp-content/themes/devkit 2026/assets/js/app.js`: source JavaScript.
- `wp-content/themes/devkit 2026/style.css`: generated frontend stylesheet and WordPress theme header.
- `wp-content/themes/devkit 2026/assets/js/app-min.js`: generated frontend JavaScript loaded by WordPress.

## Current architecture

The theme uses classic PHP templates with Gutenberg content built from ACF Pro blocks. Blocks are registered centrally with `acf_register_block_type()` in `functions/function-acf.php` and rendered by PHP templates. ACF definitions are stored as Local JSON in `acf-json/`.

Styling uses Tailwind CSS v4 through PostCSS together with source CSS split by responsibility. JavaScript is currently one browser script containing feature sections for video, Swiper sliders, GSAP animation, tabs, accordions, mobile navigation, and sticky navigation.

The current asset pipeline is configured in CodeKit and is run by the user, not by Codex or Claude. There are no working npm scripts in the theme package at present.

## Source of truth

- Figma: intended visual result and design values.
- ACF Local JSON: authoritative field-group definitions and any other ACF-managed objects intentionally kept in JSON.
- PHP templates: frontend markup and rendering behavior.
- Source CSS and `assets/js/app.js`: editable frontend assets.
- Generated CSS and minified JavaScript: build output, not editing targets.

Field groups use an established AI-first Local JSON workflow. Do not replace it with PHP field registration. See `docs/ACF-JSON.md`.
