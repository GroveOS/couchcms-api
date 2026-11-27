# Tag: reverse_related_pages

Iterates over pages that have linked to the current page via a `relation`-type editable region defined in another template, enabling reverse-relationship lookups.

## Syntax

```html
<cms:reverse_related_pages field='my_relation_field' masterpage='other_template.php'>
    ...
</cms:reverse_related_pages>
```

## Parameters

This tag supports all parameters accepted by the `pages` tag (see `pages` tag documentation for the full list). Additionally:

**field** — The name of the `relation`-type editable region (defined in the template specified by `masterpage`) that created the association. If omitted, the first `relation`-type region in that template is used.

**masterpage** — The template file that defines the `relation`-type editable region referenced by `field`. This parameter is mandatory.

## Examples

### Find all portfolio items that reference the current product page
```html
<cms:reverse_related_pages field='related_products' masterpage='portfolio.php'>
    <a href="<cms:show k_page_link />"><cms:show k_page_title /></a><br />
</cms:reverse_related_pages>
```

## Variables Set

Sets the same variables as the `pages` tag for each matched page (e.g. `k_page_title`, `k_page_link`, `k_page_date`, etc.). See the `pages` tag documentation for the complete list.

## Related Tags
- `related_pages`
- `pages`
- `editable` (type='relation')
