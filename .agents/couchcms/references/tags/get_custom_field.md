# `get_custom_field` *(deprecated)*

> **Deprecated.** Use [get_field](get_field.md) instead. `get_custom_field` does not work with repeatable regions or system fields; `get_field` supersedes it entirely.

Fetches the value of an editable region from any template/page without needing to be inside a [pages](pages.md) loop. Useful for pulling a single field out of a non-clonable globals template or a specific named page.

---

## Syntax

``html
<!-- Non-clonable template (no page param needed) -->
<cms:get_custom_field 'site_name' masterpage='globals.php' />

<!-- Clonable template — specify page name -->
<cms:get_custom_field var='content' masterpage='blog.php' page='my-post' />
``

---

## Parameters

| Parameter | Required | Description |
|-----------|----------|-------------|
| `var` *(first unnamed)* | Yes | Name of the editable region to fetch. |
| `masterpage` | Yes | Template file that defines the editable region. |
| `page` | Clonable only | Name (slug) of the specific cloned page. Omit for non-clonable templates. |

---

## Variables Set

This tag is self-closing and sets no variables of its own.

---

## Related Tags

- [get_field](get_field.md) — modern replacement; supports all field types including repeatable regions
- [show](show.md) — output a variable
- [get](get.md) — fetch a variable by name
- [pages](pages.md) — loop through pages, exposing all their fields