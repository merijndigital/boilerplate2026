# Devkit 2026 project instructions

## Project

This repository contains a local WordPress installation. The active custom theme is:

`wp-content/themes/devkit 2026`

Start every task by reading `docs/PROJECT.md`. Also read the relevant focused guide:

- PHP, CSS, JavaScript, or general theme work: `docs/DEVELOPMENT.md`
- Tailwind utility and token decisions: `docs/TAILWIND.md`
- ACF block work: `docs/ACF-BLOCKS.md`
- ACF field groups and Local JSON changes: `docs/ACF-JSON.md`
- Figma or visual implementation: `docs/DESIGN-SYSTEM.md`
- Markup and interaction work: `docs/ACCESSIBILITY.md`
- Building and validation: `docs/WORKFLOW.md`

Repository skill for ACF block creation, updates, refactoring, and review:

- `.agents/skills/wp-acf-blocks/SKILL.md`

## Working rules

- Study adjacent code before changing an established pattern.
- Preserve the current PHP-rendered ACF block architecture unless the task explicitly changes it.
- Treat the theme's `acf-json/` directory as the source of truth for ACF field groups. Agents may edit those JSON definitions directly by following `docs/ACF-JSON.md`.
- Reuse existing partials, helpers, CSS tokens, and JavaScript conventions before adding new abstractions.
- Treat Figma as the visual specification, but adapt it to semantic HTML, responsive behavior, WordPress editing, and the existing theme system.
- Do not hardcode content that editors should control through ACF.
- Sanitize values used in logic and attributes, escape output at the point of rendering, and use the narrowest suitable WordPress escaping function.
- Do not edit generated `style.css`, `style.css.map`, or `assets/js/app-min.js` directly. Edit only their source files. The user runs CodeKit compilation; agents must not compile these assets.
- Do not add plugins, Composer packages, npm packages, remote scripts, or new build tools unless the user explicitly approves it.
- Never overwrite unrelated local changes. This repository may already have user edits in progress.
- Do not modify WordPress core or third-party plugin files for theme features.

## Completion standard

A change is complete only when the agent-run checks in `docs/WORKFLOW.md` have been run, or when the final report clearly says which checks could not be run and why. CodeKit compilation is not an agent responsibility; report which generated assets the user should rebuild.
