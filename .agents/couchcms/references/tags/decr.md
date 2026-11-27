# Tag: decr

Decrements a variable's value in place by a given amount. Modifies the variable directly — unlike `<cms:sub>` which returns a value without modifying either operand. If no decrement amount is provided, defaults to `1`.

## Syntax

``html
<cms:decr my_variable />
<cms:decr my_variable '5' />
``

## Parameters

Two positional parameters: the variable to decrement (required), and the amount to subtract (optional, default `1`).

## Example

``html
<cms:set my_value='11' />

<cms:decr my_value '2' />
<cms:show my_value />
<!-- 9 -->

<cms:decr my_value />
<cms:show my_value />
<!-- 8 -->
``

## Variables Set
Modifies the variable passed as the first parameter. Sets no new variables of its own.

## Related Tags
- `incr` — increment in place
- `add` — addition (returns value, no mutation)
- `sub` — subtraction (returns value, no mutation)
- `mul`
- `div`
- `mod`