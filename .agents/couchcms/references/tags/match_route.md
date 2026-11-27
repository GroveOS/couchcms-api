# Tag: match_route

Examines the incoming URL and matches it against the routes defined by `<cms:route>` tags in the current template's `<cms:template>` block. Sets `k_matched_route` and any `rt_*` placeholder variables when a match is found. Place this tag in the template body, immediately after the `<cms:template>` block.

Part of the **Routes addon** — requires `require_once( K_COUCH_DIR.'addons/routes/routes.php' );` in `couch/addons/kfunctions.php`.

## Syntax

```html
<cms:match_route debug='0' is_404='1' />
```

## Parameters

**debug** *(optional, default `0`)* — When `1`, outputs a detailed report of every match attempt (patterns tried, variables that would be set, filters to be called). Set to `1` during development; remove or set to `0` for production.

```html
<cms:match_route debug='1' />
```

**is_404** *(optional, default `0`)* — When `1`, responds with HTTP 404 if no route matches. Only honoured when `debug='0'`. When `0`, the page continues rendering and `k_matched_route` is simply blank on a non-match.

```html
<cms:match_route debug='0' is_404='1' />
```

## Variables Set

| Variable | Value |
|---|---|
| `k_matched_route` | Name of the matched `<cms:route>` (blank if no match) |
| `rt_<placeholder>` | Value from the URL for each placeholder in the matched route's `path` |

## Placement

Always place `<cms:match_route>` **outside and after** the `<cms:template>` block, and **before** any view-dispatch logic:

```php
<?php require_once( 'couch/cms.php' ); ?>
<cms:template clonable='1' routable='1'>
    <cms:route name='list_view' path='' />
    <cms:route name='edit_view' path='{:id}/edit'>
        <cms:route_validators id='non_zero_integer' />
    </cms:route>
</cms:template>

<cms:match_route debug='0' is_404='1' />

<cms:if k_matched_route='list_view'>
    ...
<cms:else_if k_matched_route='edit_view' />
    Editing page <cms:show rt_id />
</cms:if>

<?php COUCH::invoke( K_IGNORE_CONTEXT ); ?>
```

## Handling No-Match Without 404

If you want custom logic instead of a 404, check `k_matched_route` for blank:

```html
<cms:match_route debug='0' />

<cms:if k_matched_route != ''>
    <cms:if k_matched_route='list_view'>
        ...
    <cms:else_if k_matched_route='edit_view' />
        ...
    </cms:if>
<cms:else />
    <!-- No route matched — show a custom message, redirect, etc. -->
</cms:if>
```

## Notes

- `<cms:match_route>` processes filters after a route is selected. If a filter fails, the page is terminated (regardless of `is_404`).
- `debug='1'` and `is_404='1'` are mutually exclusive in effect — `is_404` is ignored while debug is active.
- Only one `<cms:match_route>` tag should appear per template.

## Related Tags

- `route`
- `route_validators`
- `route_constraints`
- `route_link`
