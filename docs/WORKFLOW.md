# Build and verification workflow

Run commands from `app/public` unless noted otherwise.

## PHP checks

The repository includes WordPress Coding Standards and PHPStan configuration:

```sh
vendor/bin/phpcs
vendor/bin/phpstan analyse
```

For focused work, pass the changed PHP path to PHPCS when useful. Do not claim a clean project-wide check if only a focused check was run.

## Asset builds are user-owned

The user performs all compilation with CodeKit. Codex and Claude must not run asset compilation commands.

The authoritative mappings in the theme's `config.codekit3` are:

- `assets/styling/input.css` -> `style.css` and `style.css.map`
- `assets/js/app.js` -> `assets/js/app-min.js`

The theme `package.json` currently has no build scripts. Do not invent an npm build command, run an alternative compiler, or modify generated assets to bypass CodeKit.

After changing source assets, tell the user exactly what CodeKit needs to rebuild:

- CSS source changes require `style.css` and its source map to be regenerated.
- JavaScript source changes require `assets/js/app-min.js` to be regenerated.

## Per-change checks

For PHP or ACF changes:

- run PHPCS on the changed PHP files.
- run PHPStan when the change affects runtime PHP behavior.
- confirm ACF Local JSON contains only intended changes.
- follow `docs/ACF-JSON.md` for direct field-definition edits and synchronization safety.
- inspect frontend and Gutenberg editor rendering.

For CSS or design changes:

- do not compile; tell the user to rebuild `style.css` through CodeKit.
- check the supplied Figma viewport sizes and at least one intermediate width.
- check content wrapping, focus styles, zoom, and overflow.

For JavaScript changes:

- do not compile; tell the user to rebuild `assets/js/app-min.js` through CodeKit.
- check pages with zero, one, and multiple instances of the component when applicable.
- check the browser console and keyboard interaction.
- confirm the feature fails safely when optional markup or a library is unavailable.

## Final report

State:

- what changed.
- which checks were run and their results.
- which browser/editor/visual checks were not possible.
- any assumptions or follow-up work that remains.
