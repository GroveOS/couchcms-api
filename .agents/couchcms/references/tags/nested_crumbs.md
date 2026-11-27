# references/tags/nested_crumbs.md

# nested_crumbs

`nested_crumbs` creates breadcrumb navigation from CouchCMS nested pages. Use it when the current page belongs to a nested-pages tree and you need a breadcrumb trail for that hierarchy.

This is different from [breadcrumbs](breadcrumbs.md), which works with the folder hierarchy used by normal cloned pages. `nested_crumbs` is specifically for nested pages.

## Syntax

Self-closing:

``html
<cms:nested_crumbs masterpage='index.php' />
``

As a tag pair for custom breadcrumb markup:

``html
<cms:nested_crumbs masterpage='index.php' prepend='<ul class="breadcrumb">' append='</ul>'>
    <li>
        <a href="<cms:show k_crumb_link />"><cms:show k_crumb_text /></a>
        <cms:if k_crumb_is_last='0'> &raquo; </cms:if>
    </li>
</cms:nested_crumbs>
``

## Parameters

| Parameter | Description |
| --- | --- |
| `masterpage` | Template behind the nested-pages tree. If omitted, Couch assumes the currently executing page's template. |
| `ignore_show_in_menu` | If set to `1`, includes pages even when their Advanced Settings `Show in menu` checkbox is unchecked. |
| `prepend` | When used as a tag pair, outputs this before the first crumb. |
| `append` | When used as a tag pair, outputs this after the last crumb. |

## Variables set

When used as a self-closing tag, `nested_crumbs` sets no variables.

When used as a tag pair, these variables are available for each crumb:

| Variable | Description |
| --- | --- |
| `k_crumb_id` | ID of the crumb page. |
| `k_crumb_name` | Page name of the crumb. |
| `k_crumb_text` | Display text for the crumb. |
| `k_crumb_link` | Link URL for the crumb. |
| `k_crumb_is_nested_page` | Indicates whether the crumb represents a nested page. |
| `k_crumb_is_folder` | Indicates whether the crumb represents a folder. |
| `k_crumb_open_external` | Indicates whether the crumb should open externally. |
| `k_crumb_is_last` | `1` for the final crumb in the trail, otherwise `0`. |

## Example

``html
<nav aria-label="Breadcrumb">
    <cms:nested_crumbs masterpage='index.php' prepend='<ol>' append='</ol>'>
        <li>
            <cms:if k_crumb_is_last>
                <cms:show k_crumb_text />
            <cms:else />
                <a href="<cms:show k_crumb_link />"><cms:show k_crumb_text /></a>
            </cms:if>
        </li>
    </cms:nested_crumbs>
</nav>
``

## Related tags

- [menu](menu.md)
- [breadcrumbs](breadcrumbs.md)
- [nested_pages](nested_pages.md)