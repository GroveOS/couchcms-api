# Tag: route_link

Generates a URL for a named custom route. This is the replacement for `k_page_link` and `<cms:link>` when a template uses custom routes (`routable='1'`). Supply `rt_<placeholder>` parameters matching the placeholders defined in the target route's `path`.

## Syntax

```html
<cms:route_link 'route_name' rt_placeholder='value' />
```

## Parameters

**unnamed** *(first parameter, required)* — The `name` of the target `<cms:route>`.

**masterpage** *(optional)* — Filename of the template that defines the route. Required when generating a route URL from a different template. Omit when generating from within the same template.

**rt_*** *(required for each placeholder)* — Values for each `{:placeholder}` in the route's `path`. Prefix the placeholder name with `rt_`.

## Examples

### Within the same template

```html
<!-- Route: <cms:route name='edit_view' path='{:id}/edit' /> -->
<cms:route_link 'edit_view' rt_id='41' />
```

### From a different template

```html
<cms:route_link 'edit_view' masterpage='invoices.php' rt_id='41' />
```

### Multiple placeholders

```html
<!-- Route: <cms:route name='page_view' path='{:page_name}{:format}' /> -->
<cms:route_link 'page_view' rt_page_name=k_page_name rt_format='.html' />
```

### Inside a pages loop

```html
<cms:pages masterpage='test.php'>
    <a href="<cms:route_link 'page_view' rt_page_name=k_page_name rt_format='.html' />">
        <cms:show k_page_title />
    </a>
    <a href="<cms:route_link 'edit_view' masterpage=k_template_name rt_id=k_page_id />">
        [EDIT]
    </a>
</cms:pages>
```

## Notes

- `<cms:route_link>` replaces `k_page_link` and `<cms:link>` for routable templates. Using those on a routable template will not produce correct custom route URLs.
- Supply values for **all** placeholders in the target route's `path` — missing placeholder values will produce a malformed URL.
- With pretty URLs enabled, the output is a clean path (e.g. `/test/41/edit`). Without pretty URLs, it uses the querystring form (e.g. `test.php?q=41/edit`).

## Related Tags

- `route`
- `match_route`
