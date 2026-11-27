# Tag: validate

Validates a named variable's value against a specified rule, returning truthy/falsy for use in conditionals — useful for verifying user-supplied GET/POST parameters.

## Syntax

```html
<cms:validate var='variable_name' validator='rule' />
```

## Parameters

**var** — The name of the variable whose value should be validated.

**validator** — The validation rule to apply. Accepted values:
- `min_len`
- `max_len`
- `exact_len`
- `alpha`
- `alpha_num`
- `integer`
- `non_negative_integer`
- `non_zero_integer`
- `decimal`
- `non_negative_decimal`
- `non_zero_decimal`
- `email`
- `matches_field`
- `regex`

## Examples

### Validate a GET parameter as a non-zero integer
```html
<cms:set get_id="<cms:gpc method='get' var='id' />"/>

<cms:if "<cms:validate get_id validator='non_zero_integer' />">
    ...
</cms:if>
```

## Variables Set

None (self-closing tag).

## Related Tags
- `gpc`
