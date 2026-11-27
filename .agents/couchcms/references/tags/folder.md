````markdown
# `folder`

Defines a virtual folder for a clonable template. Folders create URL-based categories (e.g. `/blog/travel/`) that pages can be assigned to. Nest `folder` tags inside one another to build a folder hierarchy. Folders are registered with Couch when the template is visited as super-admin.

> **Note:** If `dynamic_folders='1'` is set on the template, Couch ignores all `folder` tags and uses the admin-panel folder manager instead. See [Dynamic Folders](https://simonwpt.github.io/CouchDocs/miscellaneous/dynamic-folders.html).

---

## Syntax

``html
<cms:folder name='asia' title='Asian News' desc='Coverage from Asia' weight='10'>
    <cms:folder name='china' title='China News' />
    <cms:folder name='japan' title='Japan News' />
</cms:folder>
``

Folders can be self-closing (leaf nodes) or wrapping (parent nodes).

---

## Parameters

| Parameter | Required | Description |
|-----------|----------|-------------|
| `name` | Yes | Internal slug. Must be unique per template. Only lowercase `a–z`, digits `0–9`, hyphens, and underscores allowed. |
| `title` | No | Human-readable label shown in the admin panel. Duplicates are allowed. |
| `desc` | No | Optional description of the folder. |
| `weight` | No | Integer controlling sort order in [folders](folders.md) enumeration. Heavier (larger) numbers sink lower. Default `0`; negative values float higher. |

---

## Variables

This tag sets no variables of its own.

---

## Example — nested category hierarchy

``html
<cms:template clonable='1' title='Blog'>
    <cms:folder name='tech' title='Technology'>
        <cms:folder name='ai' title='Artificial Intelligence' />
        <cms:folder name='hardware' title='Hardware' />
    </cms:folder>
    <cms:folder name='travel' title='Travel' weight='5' />
</cms:template>
``

Pages in the blog can then be assigned to `tech`, `ai`, `hardware`, or `travel` via the admin panel.

---

## Related Tags

- [folders](folders.md) — enumerate defined folders at runtime
- [dropdownfolders](dropdownfolders.md) — quick HTML `<select>` of folders
- [listfolders](listfolders.md) — quick HTML `<ul>` of folders
- [parentfolders](parentfolders.md) — walk the ancestor chain of the current folder
- [is_ancestor](is_ancestor.md) — test if one folder is an ancestor of another
- [breadcrumbs](breadcrumbs.md) — output the folder trail to the current page
````