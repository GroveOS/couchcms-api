# Tag: zebra

Cycles through a list of provided values on each iteration of a repeating tag, wrapping back to the first value when the list is exhausted — commonly used for alternating CSS classes.

## Syntax

```html
<cms:zebra 'value1' 'value2' 'value3' />
```

## Parameters

This tag accepts any number of unnamed positional parameters representing the values to cycle through.

## Examples

### Cycle through named values
```html
<cms:repeat count='5'>
    <cms:zebra 'one' 'two' 'three' /><br>
</cms:repeat>
```

Output:
```
one
two
three
one
two
```

### Alternate table row CSS classes
```html
<TABLE>
<cms:repeat count='4'>
    <TR class="<cms:zebra 'row' 'alternate_row' />">
        <cms:repeat count='6' startcount='1'>
            <TD><cms:show k_count /></TD>
        </cms:repeat>
    </TR>
</cms:repeat>
</TABLE>
```

## Variables Set

None (self-closing tag).

## Related Tags
- `repeat`
- `each`
