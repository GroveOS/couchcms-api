# references/tags/mod.md

# mod

`mod` returns the remainder after dividing the first operand by the second. Use it when you need modulo arithmetic in templates, such as cycling layout logic, checking every nth record, or calculating leftovers.

## Syntax

``html
<cms:mod value divisor />
``

Operands may be literal values, variables, or the output of other tags.

## Parameters

| Parameter | Description |
| --- | --- |
| `value` | The number to divide. |
| `divisor` | The number to divide by. The output is the remainder. |

## Variables set

None. `mod` is self-closing and only outputs the computed value.

## Example

``html
<cms:set my_count='23' />
<cms:mod my_count '5' />
``

Outputs:

`3`

## Related tags

- [add](add.md)
- [sub](sub.md)
- [mul](mul.md)
- [div](div.md)
- [incr](incr.md)
- [decr](decr.md)