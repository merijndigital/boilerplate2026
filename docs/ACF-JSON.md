# ACF Local JSON workflow

## Established project decision

The theme's `wp-content/themes/devkit 2026/acf-json/` directory is the source of truth for ACF field groups. This is an intentional AI-first workflow discussed and tested in this project.

Codex and Claude may edit an existing field-group JSON file directly when asked to add or change fields. Do not convert field groups to `acf_add_local_field_group()` PHP registration: PHP-registered groups are not editable through the normal ACF field-group UI and do not fit this workflow.

Never define the same field group in both PHP and Local JSON.

## Before editing

1. Identify the correct field group by its title, key, location rules, and existing block fields; do not guess from the filename alone.
2. Check whether the ACF UI reports **Sync available**. If it does, the JSON version must be synchronized before someone edits and saves an older database version through the UI.
3. Read the complete JSON object and study nearby fields of the same type.
4. Preserve unrelated field settings and existing stable keys.

## Editing rules

- Make the smallest possible JSON change.
- Preserve the field group key and existing field keys.
- Give every new field a unique, stable `field_...` key. Never reuse another field's key.
- Use stable machine names; changing a field `name` can disconnect existing values stored under the old meta key.
- Preserve the JSON structure and setting types ACF already uses for that field type.
- Set `parent` references, conditional-logic field keys, clone references, and location-rule values to real existing keys.
- Do not reorder unrelated fields or reformat the entire JSON file.
- Update the top-level `modified` Unix timestamp when a direct JSON edit must become newer than the database copy and appear as pending synchronization.
- Do not alter content values in the WordPress database while editing a field definition unless the task explicitly includes a content migration.

## Validation and synchronization

After editing:

1. Validate the changed file as JSON.
2. Review the focused diff for unintended key, name, location, or structural changes.
3. If WP-CLI is available through Local's Site Shell, preview synchronization first:

   ```sh
   wp acf json sync --key=<acf-object-key> --dry-run
   ```

4. Only synchronize without `--dry-run` when the user asked the agent to update the database or has otherwise authorized that database change:

   ```sh
   wp acf json sync --key=<acf-object-key>
   ```

5. Otherwise, tell the user to use ACF's **Sync available** screen or run the command themselves.
6. After synchronization, inspect the group in ACF and save it only if an intentional UI adjustment is needed. Review the resulting JSON diff again because ACF may normalize settings.

Synchronization modifies the database. On production, preview first and ensure an appropriate backup exists.

## UI changes remain supported

The user may also create or adjust fields in the ACF UI. Saving the group writes the same Local JSON file. Review that generated file in Git and keep it as the committed source of truth.

If both JSON and the database changed independently, do not choose a winner silently. Compare them and ask which intended changes must be preserved.

## Post types and taxonomies

ACF Local JSON can also store post types and taxonomies. Choose one registration system for each object:

- Keep it in ACF UI + Local JSON when UI editability and the same AI-sync workflow are desired.
- Export it to native WordPress PHP when it should become code-owned and no longer editable in ACF.

Never register the same post type or taxonomy through both ACF and PHP. After a PHP export has been included and verified, the ACF-managed duplicate must be removed or deactivated to avoid duplicate registration.

### Exporting an ACF post type or taxonomy to PHP

1. In WordPress admin, open **ACF > Tools**.
2. In the **Export** section, select the relevant **Post Types** and/or **Taxonomies**.
3. Click **Generate PHP**.
4. Copy the generated native `register_post_type()` and/or `register_taxonomy()` code into the project file chosen for code-owned content types.
5. Load that file, run PHP checks, and verify permalinks, REST/editor support, archives, capabilities, and taxonomy relationships.
6. Remove or deactivate the original ACF-managed post type/taxonomy only after the PHP registration works. Do not leave both active.
7. Flush rewrite rules once by visiting **Settings > Permalinks** and saving, or by using an appropriate one-time WP-CLI command. Never flush rewrite rules on every request.

PHP export is a one-way ownership change: after inclusion in PHP, manage future settings in code rather than in the ACF UI.
