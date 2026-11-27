# Tag: route_constraints

Constrains URL placeholder values in a `<cms:route>` using raw **regex patterns**. Must be placed as a child tag inside a `<cms:route>` tag-pair. The provided regex is merged directly into the route's internally generated regex pattern.

Use constraints when built-in validators don't cover your case — particularly when you need to match literal characters that have special meaning in regex (e.g. `.` for `.html`).

## Syntax

```html
<cms:route name='edit_view' path='{:id}/edit'>
    <cms:route_constraints
        id='(\d+)'
    />
</cms:route>
```

Each attribute name must match a placeholder name from the route's `path`.

## Common Use Cases

### Match a literal `.html` suffix

The `.` character in a path string is interpreted as "any character" by the generated regex. Use a constraint to match it literally:

```html
<cms:route name='page_view' path='{:page_name}{:format}'>
    <cms:route_constraints format='(\.html)' />
    <cms:route_validators  page_name='title_ready' />
</cms:route>
```

This matches URLs like `.../test/some-page-name.html` only — not `.../test/some-page-nameXhtml`.

### Digits only

```html
<cms:route name='edit_view' path='{:id}/edit'>
    <cms:route_constraints id='(\d+)' />
</cms:route>
```

### Slug-like strings

```html
<cms:route name='detail_view' path='{:slug}'>
    <cms:route_constraints slug='([a-z0-9\-]+)' />
</cms:route>
```

## Combining with Validators

Both `<cms:route_constraints>` and `<cms:route_validators>` may be used on the same route:

```html
<cms:route name='page_view' path='{:page_name}{:format}'>
    <cms:route_constraints format='(\.html)' />
    <cms:route_validators  page_name='title_ready' />
</cms:route>
```

## Notes

- A failed constraint causes the route to be **skipped** (next route is tried) — it does not terminate the page.
- Constraints run at the regex-matching level, before validators.
- When in doubt between constraints and validators, prefer validators — they don't require regex knowledge and cover most common cases.

## Related Tags

- `route`
- `route_validators`
- `match_route`
