# Tag: search_form

Renders a search input form that submits to a page using the `search` tag.

## Syntax

```html
<cms:search_form msg="Search.." processor="" />
```

## Parameters

**msg** — The placeholder text displayed inside the search text box. Defaults to `Search..`.

**processor** — The URL of the page that contains the `search` tag, used as the form's `action` attribute. If omitted, the `search` tag is expected on the same page.

## Examples

### Minimal usage
```html
<cms:search_form />
```

### Custom placeholder and target page
```html
<cms:search_form msg='Search' processor="<cms:show k_site_link/>search.php" />
```

## Variables Set

None (self-closing tag).

## Related Tags
- `search`
