# references/tags/nested_pages.md

# nested_pages

`nested_pages` lists pages from a CouchCMS nested-pages tree. Use it when [menu](menu.md) is not flexible enough and you need lower-level control over how nested pages are output.

`menu` uses `nested_pages` internally, so `nested_pages` is the more manual option for building custom navigation, custom lists, or paginated nested-page listings.

## Syntax

Basic listing:

``html
<cms:nested_pages masterpage='index.php'>
    <a href="<cms:show k_nestedpage_link />"><cms:show k_nestedpage_title /></a><br />
</cms:nested_pages>
``

Nested menu markup using `extended_info`:

``html
<cms:nested_pages masterpage='index.php' extended_info='1'>
    <cms:if k_level_start><ul></cms:if>

    <cms:if k_element_start>
        <li>
            <a href="<cms:show k_menu_link />"><cms:show k_menu_title /></a>
    </cms:if>

    <cms:if k_element_end></li></cms:if>
    <cms:if k_level_end></ul></cms:if>
</cms:nested_pages>
``

Paginated listing:

``html
<cms:nested_pages masterpage='index.php' paginate='1' limit='5'>
    <cms:if k_paginated_top>
        <cms:if k_paginator_required>
            Page <cms:show k_current_page /> of <cms:show k_total_pages /><br />
        </cms:if>

        <cms:show k_total_records /> records found.
        Displaying: <cms:show k_record_from />-<cms:show k_record_to />
        <hr />
    </cms:if>

    <a href="<cms:show k_nestedpage_link />"><cms:show k_nestedpage_title /></a><br />

    <cms:paginator />
</cms:nested_pages>
``

## Parameters

| Parameter | Description |
| --- | --- |
| `masterpage` | Template behind the nested-pages tree. If omitted, Couch assumes the currently executing page's template. |
| `depth` | Maximum hierarchy depth to list. `1` lists only top-level pages. `0` means unlimited depth. |
| `orderby` | Changes listing order. Valid values: `name`, `title`, `id`. By default, pages are listed in admin-panel order. |
| `order` | Sort direction. Valid values: `asc`, `desc`. Default is `asc`. |
| `exclude` | Comma-separated page names to exclude. Excluding a page also excludes its children. |
| `ignore_show_in_menu` | If set to `1`, includes pages even when their Advanced Settings `Show in menu` checkbox is unchecked. |
| `root` | Lists only a subsection of the tree, starting with the named page and including its children. |
| `childof` | Lists only the children of the named page. If both `root` and `childof` are set, `root` takes precedence. |
| `extended_info` | If set to `1`, exposes hierarchy-boundary variables useful for building nested `<ul>` / `<li>` markup. |
| `include_custom_fields` | If set to `1`, makes editable-region values for each nested page available as variables. Off by default for performance. |
| `paginate` | If set to `1`, lists nested pages like [pages](pages.md), with pagination variables available. This automatically turns off `extended_info`. |
| `limit` | With `paginate='1'`, limits the number of listed pages per page. |
| `offset` | With `paginate='1'`, skips the specified number of pages before listing. |
| `startcount` | With `paginate='1'`, changes the starting value for count-related pagination variables. |

## Variables set

For each nested page, `nested_pages` exposes page and menu information:

| Variable | Description |
| --- | --- |
| `k_nestedpage_id` | Nested page ID. |
| `k_nestedpage_name` | Nested page name. |
| `k_nestedpage_title` | Nested page title. |
| `k_nestedpage_is_active` | Whether the nested page is active. |
| `k_nestedpage_comments_count` | Comment count for the nested page. |
| `k_nestedpage_parent_id` | Parent page ID. |
| `k_nestedpage_weight` | Sort weight/order value. |
| `k_show_in_menu` | Whether the page is marked to show in menu. |
| `k_menu_text` | Custom menu text, if set. |
| `k_menu_link` | Menu URL for the page. |
| `k_menu_title` | Menu title for the page. |
| `k_is_pointer` | Whether the page is a pointer. |
| `k_pointer_link` | Pointer URL, if applicable. |
| `k_open_external` | Whether the link should open externally. |
| `k_masquerades` | Whether the page masquerades as another link/page. |
| `k_is_active` | Whether the page is in the active trail. |
| `k_is_current` | Whether this is the current page. |
| `k_immediate_children` | Count of immediate children. |
| `k_total_children` | Count of all descendant children. |
| `k_first_child` | Whether this page is the first child in its group. |
| `k_last_child` | Whether this page is the last child in its group. |
| `k_nestedpage_link` | Direct link to the nested page. |

When `extended_info='1'`, these hierarchy variables are also available:

| Variable | Description |
| --- | --- |
| `k_level_start` | True when a new hierarchy level starts. |
| `k_element_start` | True when a page/list element starts. |
| `k_element_end` | True when a page/list element ends. |
| `k_level_end` | True when a hierarchy level ends. |

When `include_custom_fields='1'`, editable-region values are also available as variables named after those regions.

When `paginate='1'`, pagination variables become available; see [paginator](paginator.md).

## Examples

Top-level pages only:

``html
<cms:nested_pages masterpage='index.php' depth='1'>
    <a href="<cms:show k_nestedpage_link />"><cms:show k_nestedpage_title /></a>
</cms:nested_pages>
``

Subtree only:

``html
<cms:nested_pages masterpage='index.php' childof='about-us'>
    <a href="<cms:show k_menu_link />"><cms:show k_menu_title /></a><br />
</cms:nested_pages>
``

## Notes

Nested pages are intended for site/menu-style page hierarchies and loose standalone pages. They can handle hundreds of pages, but for thousands of records CouchCMS recommends regular cloned pages, which are optimized for larger collections.

## Related tags

- [pages](pages.md)
- [folders](folders.md)
- [menu](menu.md)
- [nested_crumbs](nested_crumbs.md)
- [paginator](paginator.md)