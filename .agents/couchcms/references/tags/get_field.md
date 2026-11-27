# `get_field`

Fetches the value of any editable region (or system field) from any template or page, without needing to be inside a [pages](pages.md) loop. Replaces the deprecated [get_custom_field](get_custom_field.md) and extends it with support for repeatable regions, system fields, and tag-pair usage.

Use it to pull isolated fields from a globals/settings template, or a single field from a named page in a clonable template.

---

## Syntax

### Self-closing (simple fields)

``html
<!-- Non-clonable template -->
<cms:get_field 'address' masterpage='contact.php' />

<!-- Clonable template — specify page by name -->
<cms:get_field 'content' masterpage='news.php' page='some-news' />
``

### Tag-pair (repeatable regions)

``html
<cms:get_field 'images' masterpage='news.php' page='some-news'>
    <cms:show_repeatable k_field_name>
        <img src="<cms:show image />" alt="<cms:show caption />">
    </cms:show_repeatable>
</cms:get_field>
``

> This tag-pair usage for repeatable regions was **not** possible with the older `get_custom_field`.

---

## Parameters

| Parameter | Required | Description |
|-----------|----------|-------------|
| `var` *(first unnamed)* | Yes | Name of the editable region or system field (e.g. `k_page_title`). |
| `masterpage` | Yes | Template file that defines the field. |
| `page` | Clonable only | Name (slug) of the specific cloned page. Omit for non-clonable templates. |

---

## Variables Set

This tag sets no variables of its own when used in self-closing mode. When used as a tag-pair wrapping `show_repeatable`, the repeatable tag's own variables are set within the inner scope.

---

## Examples

``html
<!-- Fetch a setting from a globals template -->
Site name: <cms:get_field 'site_name' masterpage='globals.php' />

<!-- Fetch the title of a specific blog post -->
<cms:get_field 'k_page_title' masterpage='blog.php' page='my-first-post' />

<!-- Iterate a repeatable region from outside the page context -->
<cms:get_field 'gallery' masterpage='portfolio.php' page='project-alpha'>
    <cms:show_repeatable k_field_name>
        <img src="<cms:show photo />" />
    </cms:show_repeatable>
</cms:get_field>
``

---

## Related Tags

- [get_custom_field](get_custom_field.md) — deprecated predecessor
- [show](show.md) — output a variable value
- [get](get.md) — fetch a variable by name dynamically
- [pages](pages.md) — iterate pages and access all their fields at once
- [show_repeatable](show_repeatable.md) — iterate repeatable region rows