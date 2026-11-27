# Tag: route_validators

Constrains the allowed values of URL placeholders in a `<cms:route>`. Must be placed as a child tag inside a `<cms:route>` tag-pair. When a placeholder value fails its validator, the route is skipped and the next defined route is tried.

Use validators when built-in named rules (integer, email, etc.) cover your needs. For regex-based constraints, see `<cms:route_constraints>`.

## Syntax

```html
<cms:route name='edit_view' path='{:id}/edit'>
    <cms:route_validators
        id='non_zero_integer'
    />
</cms:route>
```

Each attribute name must match a placeholder name from the route's `path`.

## Multiple Validators per Placeholder

Separate multiple validators with `|`:

```html
<cms:route name='sample_view' path='{:folder_name}/read/{:page_id}'>
    <cms:route_validators
        folder_name='title_ready | min_len=3 | max_len=32'
        page_id='non_zero_integer'
    />
</cms:route>
```

## Available Validators

| Validator | Description |
|---|---|
| `min_len` | Minimum string length (e.g. `min_len=3`) |
| `max_len` | Maximum string length (e.g. `max_len=32`) |
| `exact_len` | Exact string length |
| `alpha` | Alphabetic characters only |
| `alpha_num` | Alphanumeric characters only |
| `integer` | Any integer (positive, negative, or zero) |
| `non_negative_integer` | Integer >= 0 |
| `non_zero_integer` | Integer > 0 |
| `decimal` | Any decimal number |
| `non_negative_decimal` | Decimal >= 0 |
| `non_zero_decimal` | Decimal > 0 |
| `email` | Valid email address format |
| `title_ready` | Valid page slug characters (letters, digits, hyphens, underscores) |

Custom PHP validator functions are also supported.

## Combining with Constraints

`<cms:route_validators>` and `<cms:route_constraints>` can both appear on the same route:

```html
<cms:route name='page_view' path='{:page_name}{:format}'>
    <cms:route_constraints format='(\.html)' />
    <cms:route_validators  page_name='title_ready' />
</cms:route>
```

## Notes

- A failed validator causes the route to be **skipped** (next route is tried) — it does not terminate the page.
- Validators run **before** the route is considered matched; filters run after.
- Validators are the same set accepted by `<cms:editable validator='...'>`.

## Related Tags

- `route`
- `route_constraints`
- `match_route`
