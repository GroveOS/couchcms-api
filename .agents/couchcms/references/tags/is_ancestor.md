# `is_ancestor`

Tests whether one folder is an ancestor (parent, grandparent, or higher) of another folder within the same template. Returns `'1'` if true, `'0'` if false. Used with [if](if.md) to highlight active menu sections or conditionally display content based on the folder hierarchy.

---

## Syntax

``html
<cms:if "<cms:is_ancestor parent='asia' child='china' />">
    china is inside asia
</cms:if>
``

Because this tag outputs a string (`'1'` or `'0'`), wrap it in quotes inside `cms:if` so the result is evaluated as the condition.

---

## Parameters

| Parameter | Description |
|-----------|-------------|
| `parent` | The folder to test as the supposed ancestor. |
| `child` | The folder to test as the supposed descendant. |
| `masterpage` | Template both folders belong to. Defaults to the current template. |

---

## Variables Set

This tag is self-closing and sets no variables of its own.

---

## Example — highlight active folder section in a nav

``html
<cms:folders masterpage='blog.php' hierarchical='1'>
    <cms:set is_active="<cms:is_ancestor parent=k_folder_name child=k_folder_name />" />
    <cms:if k_folder_name = k_folder_name || is_active>
        <a class='active' href="<cms:show k_folder_link />"><cms:show k_folder_title /></a>
    <cms:else />
        <a href="<cms:show k_folder_link />"><cms:show k_folder_title /></a>
    </cms:if>
</cms:folders>
``

---

## Related Tags

- [folder](folder.md) — define folders
- [folders](folders.md) — iterate folders
- [parentfolders](parentfolders.md) — walk the ancestor chain of the current folder
- [breadcrumbs](breadcrumbs.md) — output the folder trail
- [listfolders](listfolders.md) — quick `<ul>` of folders
- [dropdownfolders](dropdownfolders.md) — quick `<select>` of folders