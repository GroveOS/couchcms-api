# API and Addon Patterns Observed in `api.php`

This is a source-reading note, not a specification of every CouchCMS version or addon. The examples are observed in this repository's `api.php`; confirm addon availability, signatures, permissions, and behavior against the installed code before relying on them. Some patterns are useful discoveries, not recommendations to copy the current implementation.

## Discovering templates and fields

- `<cms:templates skip_system='0'>` enumerates templates, exposing values such as `k_template_id`, `k_template_name`, and `k_template_title` inside the loop. The API derives a route identifier with PHP `basename(..., '.php')`; that is an API convention, not a unique Couch template identifier. Templates in different directories can have the same basename.
- The API uses `<cms:db_fields masterpage=k_template_name skip_system='1' skip_deleted='1' names="NOT k_comments_open, k_access_level, k_page_folder_id" types="NOT group">` to enumerate field definitions. It reads properties including `name`, `label`, `type`, `required`, `validator`, `opt_values`, and `group`. This tag is not documented in the local tag reference; check the installed implementation and its addon requirements before depending on the exact properties or filters.
- A template's editable field metadata is not the same thing as a page's values. The API uses `<cms:get field.name />` inside `<cms:pages>` to read the value for each discovered field. It separately adds `k_page_title`, `k_page_name`, and `k_page_date` to its write allowlist; that list is an API choice, not a complete inventory of Couch system fields.

## Creating, editing, and deleting

The existing code calls `<cms:db_persist>` with `_masterpage`, `_mode='create'` or `'edit'`, `_fields` containing a constructed array, and for edits `_page_id`. It examines `k_success`, `k_last_insert_id`, and `k_error` in the tag body. It also calls `<cms:db_delete masterpage=... page_id=... />`. These are not described by the local tag reference; verify their source, installation, validation, access-control behavior, and supported field types before generalizing this usage. Do not assume a successful read or a metadata entry implies that a field can safely be written this way.

For an edit, the code first enters a `<cms:pages>` loop to obtain existing system values. Page queries can exclude future-dated entries unless `show_future_entries` is enabled; this matters both for existence checks and for reading back a newly created or edited page. The API uses that option in some readbacks but not consistently in its initial checks. See [`pages`](../../tags/pages.md) for query options.

## Mosaic fields

The API recognizes a `db_fields` type of `__mosaic`. It treats the field's `schema` as PHP-serialized data, base64-decodes values within it, uses each decoded tile's `tpl_name` to query tile field definitions, and renders page values with `<cms:show_mosaic field.name>`. Within that loop it reads `k_tile_name`, `k_tile_label`, and tile field values.

This describes what this file assumes about a Mosaic addon and its stored schema, not a documented stable storage format or a portable write interface. Check the installed addon/version and prefer its public interfaces. Never unserialize untrusted input; even database-stored serialized data needs an appropriate trust boundary. The API no longer selectively HTML-encodes richtext inside mosaic rows, but consumers should still validate content representation and sanitize HTML at the rendering boundary.

## Relations and shared assets

`cms:related_pages` traverses a relation field on the current page; `cms:reverse_related_pages` finds pages in a specified source template and relation field that point at the current page. For the demo, `images.php` has a `post` relation pointing to `posts.php`, while the post's `gallery` reverse relation exposes those image records. Relation traversal does not discover every use of an image file: direct image URLs, rich text, repeatables, mosaics, addon data, and external systems may refer to the same file without a Couch relation. Permission-filter and bound any reference report; do not present it as proof that an asset is unused.

In the locally installed Couch version, deleting a gallery page can unlink local `gg_image` and associated thumbnail files after the database commit without checking for other file references. The installed `db_delete` has no keep-files option. Verify the actual version and addon behavior before designing record-only gallery deletion; do not casually use the draft-delete flag or bypass Couch lifecycle hooks.

## JSON, context, and loop boundaries

- `<cms:capture is_json='1'>` parses its rendered body as JSON; `<cms:show response as_json='1' />` is used here to serialize the resulting structure. Interpolating arbitrary titles, request parameters, or rich text into quoted JSON text is unsafe unless correctly JSON-escaped: quotes, backslashes, and newlines can break parsing. Prefer constructing values as array members and serializing them rather than assembling JSON from unescaped strings.
- The API initializes arrays with `[]` and objects with `{}`, appends via a trailing dot in a `capture` or `put` destination, and uses dotted paths to assign nested values. It often uses `scope='global'` to retain assignments made inside loops or functions. See [`capture`](../../tags/capture.md), [`set`](../../tags/set.md), and [`each`](../../tags/each.md).
- This file uses `k_count` directly for some array indexes, but subtracts one when indexing `response.data` inside `<cms:pages>`. Do not assume counters from different loop tags share an index base; check each tag's documented variables.
- The write collector uses `<cms:if matched_posting>` rather than checking whether a POST key exists. Consequently empty or false-like values can be omitted, making clearing fields or setting zero unreliable. Presence and value are separate concerns.

## Routes and authorization boundaries

The Routes addon is used with `routable='1'`, `<cms:match_route>`, and `COUCH::invoke(K_IGNORE_CONTEXT)`; see [custom routes](custom-routes.md). The API also parses the human-readable output of `<cms:dump_routes />` back into an array. That is an observed workaround, not a documented structured routes API: formatting changes or missing route data could break it. Check addon source for a supported structured interface before relying on the dump.

The current authentication filter compares the `X-Couch-API-Token` header with `K_API_TOKEN` for reads and writes. This is not proof that all operations enforce Couch's normal per-template or per-page permissions. Keep tokens out of URLs and logs.
