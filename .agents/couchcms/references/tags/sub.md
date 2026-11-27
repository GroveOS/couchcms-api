# Tag: sub

Subtracts the second parameter from the first and outputs the resulting value.

## Syntax

```html
<cms:sub param1 param2 />
```

## Parameters

**param1** — The value to subtract from (minuend). May be a literal string, variable, or output of another tag.

**param2** — The value to subtract (subtrahend). May be a literal string, variable, or output of another tag.

## Examples

### Decrement a counter by 1
```html
<cms:sub my_count '1' />
```

## Variables Set

None (self-closing tag).

## Related Tags
- `add`
- `mul`
- `div`
- `mod`
- `incr`
- `decr`
