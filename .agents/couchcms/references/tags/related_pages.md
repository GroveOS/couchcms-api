# Tag: related_pages

Iterates over pages that are associated with the current page via a `relation`-type editable region, exposing the same variables as the `pages` tag.

## Syntax

```html
<cms:related_pages field='my_relation_field' masterpage='...' limit='10'>
    ...
</cms:related_pages>
```

## Parameters

This tag supports all parameters accepted by the `pages` tag (see `pages` tag documentation for the full list). Additionally:

**field** — The name of the `relation`-type editable region that defines the associations between pages. If omitted, the first `relation`-type region defined in the template is used.

## Examples

### Display related pages using a named relation field
```html
<cms:related_pages field='my_related_articles'>
    <a href="<cms:show k_page_link />"><cms:show k_page_title /></a><br />
</cms:related_pages>
```

## Variables Set

Sets the same variables as the `pages` tag for each matched page (e.g. `k_page_title`, `k_page_link`, `k_page_date`, etc.). See the `pages` tag documentation for the complete list.

## Related Tags
- `pages`
- `reverse_related_pages`
- `editable` (type='relation')
