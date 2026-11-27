# Tag: route

Defines a custom URL route for a routable template. Must be placed inside the `<cms:template>` block. Works in tandem with `<cms:match_route>`, which does the actual URL comparison at runtime.

Part of the **Routes addon** — requires `require_once( K_COUCH_DIR.'addons/routes/routes.php' );` in `couch/addons/kfunctions.php`.

## Syntax

Self-closing (no validators or constraints):
```html
<cms:route name='list_view' path='' />
<cms:route name='create_view' path='create' />
```

Tag-pair (with validators and/or constraints as child tags):
```html
<cms:route name='edit_view' path='{:id}/edit' filters='page_exists'>
    <cms:route_validators id='non_zero_integer' />
</cms:route>
```

## Parameters

**name** *(required)* — Unique identifier for this route within the template. The value of `k_matched_route` is set to this name when the route matches.

**path** *(required)* — The URL pattern to match against. May contain literal segments and/or placeholder segments wrapped in `{: }`.

```html
<cms:route name='list_view'   path='' />              <!-- bare template URL -->
<cms:route name='create_view' path='create' />         <!-- .../test/create -->
<cms:route name='edit_view'   path='{:id}/edit' />     <!-- .../test/41/edit -->
<cms:route name='multi_view'  path='{:a}/foo/{:b}' />  <!-- .../test/x/foo/y -->
```

**filters** *(optional)* — One or more filter snippet names (without extension), pipe-separated. Filters run after the route is matched and can abort the page if checks fail.

```html
<cms:route name='edit_view' path='{:id}/edit' filters='authenticated | page_exists | is_owner' />
```

Arguments can be passed to a filter with `=`:
```html
<cms:route name='page_view' path='{:page_name}{:format}' filters='page_exists=name' />
```

## Path Placeholder Rules

- Placeholders are written as `{:placeholder_name}`.
- Each matched placeholder value is exposed as `rt_<placeholder_name>` (e.g. `{:id}` → `rt_id`).
- Without extra validators/constraints, a placeholder matches any non-slash string.
- The `.` character in a path is treated as "any character" by the generated regex — use `<cms:route_constraints>` to match a literal `.` (e.g. `.html`).

## Child Tags

| Tag | Purpose |
|---|---|
| `<cms:route_validators>` | Constrain placeholder values using named validators (e.g. `non_zero_integer`) |
| `<cms:route_constraints>` | Constrain placeholder values using raw regex patterns |

## Variables Set

None directly. After `<cms:match_route>` runs, a matching route causes:

| Variable | Value |
|---|---|
| `k_matched_route` | The `name` of this route |
| `rt_<placeholder>` | The URL value for each placeholder in `path` |

## Notes

- Routes are tested **in order of definition**. The first match wins.
- A failed `<cms:route_validators>` or `<cms:route_constraints>` check skips this route and tries the next one.
- A failed filter **terminates the page** — it does not fall through to the next route.

## Related Tags

- `match_route`
- `route_validators`
- `route_constraints`
- `route_link`
