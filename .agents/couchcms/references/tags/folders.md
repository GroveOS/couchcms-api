````markdown
# `folders`

Enumerates the virtual folders defined for a template, iterating over each one and exposing per-folder variables. Use it to build navigation menus, category lists, and grouped page listings. Nest a [pages](pages.md) tag inside `folders` to display pages grouped by category.

---

## Syntax

``html
<cms:folders masterpage='blog.php' hierarchical='1' orderby='weight'>
    <a href="<cms:show k_folder_link />"><cms:show k_folder_title /></a>
</cms:folders>
``

---

## Parameters

| Parameter | Default | Description |
|-----------|---------|-------------|
| `masterpage` | current template | Template whose folders are enumerated. |
| `root` | *(none)* | Start enumeration from this folder **and** all its children. |
| `childof` | *(none)* | Enumerate only the **children** of this folder (not the folder itself). |
| `hierarchical` | `0` | Set to `1` to traverse folders in tree order instead of alphabetical order. Enables hierarchy-change variables (`k_level_start` etc.). |
| `depth` | `0` (unlimited) | Maximum nesting depth to traverse. `1` = top-level only. |
| `orderby` | `name` | Sort key: `name`, `title`, `id`, `count`, or `weight`. |
| `order` | `asc` | Sort direction: `asc` or `desc`. |
| `exclude` | *(none)* | Comma-separated folder names to skip (children are also skipped). |
| `extended_info` | `0` | Set to `1` to also expose hierarchy-change variables (see below). |

---

## Variables Set Per Iteration

| Variable | Description |
|----------|-------------|
| `k_folder_id` | Internal database ID of the folder. |
| `k_folder_name` | URL slug of the folder. |
| `k_folder_title` | Display title of the folder. |
| `k_folder_desc` | Description (available with dynamic folders). |
| `k_folder_link` | Full URL to the folder view. |
| `k_folder_pagecount` | Pages directly in this folder. |
| `k_folder_totalpagecount` | Pages in this folder plus all descendants. |
| `k_level` | Nesting depth (0 = root level). |

### Additional variables when `hierarchical='1'`

| Variable | Description |
|----------|-------------|
| `k_level_start` | Set to `1` when the level increases (a new child group opens). |
| `k_element_start` | Set to `1` at the start of each folder element. |
| `k_element_end` | Set to `1` at the end of each folder element. |
| `k_level_end` | Set to `1` when the level decreases (a child group closes). |

Use these four variables to emit opening/closing `<ul>` tags for nested lists without recursion.

---

## Examples

### Flat folder list with page counts

``html
<cms:folders masterpage='blog.php' orderby='title'>
    <a href="<cms:show k_folder_link />">
        <cms:show k_folder_title /> (<cms:show k_folder_totalpagecount />)
    </a><br>
</cms:folders>
``

### Pages grouped by folder

``html
<cms:folders masterpage='portfolio.php'>
    <h2><cms:show k_folder_title /></h2>
    <cms:pages masterpage='portfolio.php' folder=k_folder_name>
        <a href="<cms:show k_page_link />"><cms:show k_page_title /></a>
    </cms:pages>
</cms:folders>
``

### Nested `<ul>` using hierarchical mode

``html
<cms:folders masterpage='blog.php' hierarchical='1'>
    <cms:if k_level_start><ul></cms:if>
    <cms:if k_element_start><li></cms:if>
    <a href="<cms:show k_folder_link />"><cms:show k_folder_title /></a>
    <cms:if k_element_end></li></cms:if>
    <cms:if k_level_end></ul></cms:if>
</cms:folders>
``

---

## Related Tags

- [folder](folder.md) — define folders in a template
- [pages](pages.md) — list pages, filterable by folder
- [dropdownfolders](dropdownfolders.md) — auto-generated `<select>` dropdown
- [listfolders](listfolders.md) — auto-generated `<ul>` list
- [parentfolders](parentfolders.md) — walk the ancestor chain
- [is_ancestor](is_ancestor.md) — test folder ancestry
- [breadcrumbs](breadcrumbs.md) — folder breadcrumb trail
- [archives](archives.md) — similar iterator for date-based archives
````