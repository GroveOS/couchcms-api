# Tag: dropdownfolders

Outputs a ready-made HTML `<select>` dropdown listing all folders belonging to a template. A convenience wrapper around `<cms:folders>` for quickly building folder navigation without manually iterating the loop.

## Syntax

``html
<cms:dropdownfolders masterpage='news.php' />
``

## Parameters

Accepts all the same parameters as `<cms:folders>`, plus one additional parameter:

**show_count** — Set to `'1'` to append the number of pages in each folder next to the folder name in the dropdown.

All other parameters (`masterpage`, `root`, `childof`, `hierarchical`, `depth`, `orderby`, `order`, `exclude`, `extended_info`) behave identically to `<cms:folders>`. See [folders](folders.md) for full parameter documentation.

## Example

``html
<cms:dropdownfolders masterpage='news.php' hierarchical='1' show_count='1' />
``

## Variables Set
None (self-closing tag).

## Related Tags
- `folders`
- `folder`
- `listfolders`
- `parentfolders`
- `breadcrumbs`
- `is_ancestor`