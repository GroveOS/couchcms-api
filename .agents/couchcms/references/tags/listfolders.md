# `listfolders`

A convenience tag that outputs a ready-made HTML `<ul>` unordered list of the folders belonging to a template, with each item linked to its folder view. Suitable for quick prototyping or simple sidebars. For full control over markup, use [folders](folders.md) instead.

Accepts all the same parameters as [folders](folders.md), plus one additional parameter: `show_count`.

---

## Syntax

``html
<cms:listfolders masterpage='news.php' />
``

---

## Parameters

All [folders](folders.md) parameters are supported: `masterpage`, `root`, `childof`, `hierarchical`, `depth`, `orderby`, `order`, `exclude`, `extended_info`.

| Additional Parameter | Description |
|---------------------|-------------|
| `show_count` | Set to `1` to append the total page count for each folder after the folder title. |

See [folders → Parameters](folders.md) for full descriptions of the shared parameters.

---

## Variables Set

This tag is self-closing and sets no variables of its own.

---

## Example

``html
<!-- Simple flat list of folders with counts -->
<cms:listfolders masterpage='blog.php' orderby='title' show_count='1' />

<!-- Only children of a specific folder, hierarchically -->
<cms:listfolders masterpage='blog.php' childof='asia' hierarchical='1' />
``

---

## Related Tags

- [folders](folders.md) — full iterator for custom folder markup
- [dropdownfolders](dropdownfolders.md) — quick `<select>` dropdown equivalent
- [folder](folder.md) — define folders in a template
- [parentfolders](parentfolders.md) — walk ancestor folders
- [is_ancestor](is_ancestor.md) — test folder ancestry
- [breadcrumbs](breadcrumbs.md) — folder trail breadcrumbs