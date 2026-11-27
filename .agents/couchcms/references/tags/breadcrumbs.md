# Tag: breadcrumbs

Outputs a linked folder hierarchy trail leading up to the current page or folder. Used to render "you are here" navigation. Works in `folder_view` (shows hierarchy of the folder being browsed) and `page_view` (shows hierarchy of the folder the current page lives in).

See also: [Core Concepts - Folders](https://simonwpt.github.io/CouchDocs/concepts/using-folders.html)

## Syntax

``html
<cms:breadcrumbs />
``

## Parameters

**separator** — String displayed between each breadcrumb item. Default: `&nbsp;>&nbsp;`

**include_template** — Set to `'1'` to prepend the template name as the first item in the trail. Only use this in `page_view` or `folder_view`; in other views the folder hierarchy is empty and the template name alone may appear unexpectedly.

## Example

``html
<cms:if k_is_page || k_is_folder >
  <cms:breadcrumbs separator='&nbsp;>>&nbsp;' include_template='1' />
</cms:if>
``

## Variables Set
None (self-closing tag).

## Related Tags
- `folder`
- `folders`
- `listfolders`
- `dropdownfolders`
- `parentfolders`
- `is_ancestor`