# references/tags/mul.md

# mul

`mul` multiplies two values and outputs the result. Use it for simple arithmetic inside templates, especially when calculating totals, scaling values, or deriving display numbers from stored values.

## Syntax

``html
<cms:mul value multiplier />
``

Operands may be literal values, variables, or the output of other tags.

## Parameters

| Parameter | Description |
| --- | --- |
| `value` | The first number to multiply. |
| `multiplier` | The second number to multiply. |

## Variables set

None. `mul` is self-closing and only outputs the computed value.

## Example

``html
<cms:set my_count='7' />
<cms:mul my_count '5' />
``

Outputs:

`35`

## Related tags

- [add](add.md)
- [sub](sub.md)
- [div](div.md)
- [mod](mod.md)
- [incr](incr.md)
- [decr](decr.md)