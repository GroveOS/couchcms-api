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

The API recognizes a `db_fields` type of `__mosaic`. It decodes the field's PHP-serialized schema with object instantiation disabled, validates the supported scalar/base64 tile format, uses each decoded tile's `tpl_name` to query tile field definitions, and renders page values with `<cms:show_mosaic field.name>`. Invalid or unsupported schemas fail discovery with HTTP 503. Within that loop it reads `k_tile_name`, `k_tile_label`, and tile field values.

This describes what this file assumes about a Mosaic addon and its stored schema, not a documented stable storage format or a portable write interface. Check the installed addon/version and prefer its public interfaces. The API's safe decoder only protects its own schema decoding; Couch and addons can deserialize their own stored data elsewhere. Never treat database-stored serialized data as automatically safe. The API no longer selectively HTML-encodes richtext inside mosaic rows, but consumers should still validate content representation and sanitize HTML at the rendering boundary.

### Tile creation and attachment on the local CouchCMS 2.4 installation

The mosaic admin creates a tile as a page of its tile template, with `ref_count` set to zero and `status` set to `K_MOSAIC_STATUS_ORPHAN` through the `alter_create_insert` event (`addons/mosaic/edit-mosaic.php`). A parent mosaic accepts ordered rows of `pid` values through `KMosaic::store_posted_changes`; saving the parent inserts the relationship, sets the weight, increments the tile's reference count, and changes its status. The handler also consults `$_POST['_f_<field>_sortorder']`, so callers must explicitly account for that input.

These are separate saves. Creating a tile can succeed while attaching it fails; errors must not claim that nothing changed. The experimental API appends one tile with supported text or image fields per request, returns the created tile's ID in `mosaicAppend`, and checks the saved parent order and submitted values. Handled errors after creation include that ID and a warning to inspect the parent and tile. Do not delete an orphan automatically unless its identity and references have been checked. Tile fields may have required, inactive, or other definitions; passing strings directly to `KWebpage::save()` is not by itself evidence that the admin form's validation was performed.

The API also supports partial edits of tiles with supported text or image fields belonging to a parent's mosaic. It requires one incoming relation and `ref_count` of one before saving, to avoid deliberately editing shared tiles. This check is not atomic against concurrent sharing. Readback checks submitted values; handled errors after the tile save starts include `mosaicEdit` and warn that the tile may have changed. Image URL restrictions and the allowlisted importer are shared with top-level image fields; a tile import uses `image_imports` keyed by `mosaic_field.image_field`.

The API can remove one supported text or image tile from a mosaic through `KMosaic`'s native parent save. The handler removes the relation, decreases the reference count and marks mosaic garbage collection dirty. The installed collector can subsequently delete a formerly attached tile page when its reference count reaches zero; this operation is not an archive, and files may be affected or left behind. Other field types remain blocked. A handled error after parent persistence starts reports `mosaicRemove`; unexpected failures can still prevent a JSON response.

For a mosaic `build`, the API validates the planned tile array, creates or saves the parent, then iterates nested `db_persist` calls to create each tile using its internal template. An `alter_create_insert` listener marks each new tile as an orphan until a final `db_persist` on the parent attaches the successfully created IDs in order. `mosaicBuild` reports the parent ID, input indexes and IDs of created tiles, failures, and attachment status. This is a one-level build, not arbitrary nested mosaic recursion or an atomic transaction. Bulk image imports are not implemented.

The standalone `v1-alpha/import/image/` POST uses the same allowlisted image importer as field imports and returns a local URL without creating a record. Local image assignment accepts existing readable images under the configured image uploads root after path and symlink checks; the API does not make per-field copies. Couch can resize a local file in place, affecting every reference to it. The developer is responsible for choosing unique files where that matters and for cleanup of unused imports.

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
