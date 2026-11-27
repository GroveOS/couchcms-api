# Tag: add

Accepts two parameters and outputs their sum. Parameters may be literal strings, variables, or the output of other tags.

## Syntax

``html
<cms:add value1 value2 />
``

## Example

``html
<cms:add my_count '1' />
``

Adds `1` to the value of `my_count` and outputs the result. To store the result, wrap with `<cms:set>`:
``html
<cms:set my_count="<cms:add my_count '1' />" />
``

## Parameters

Two positional parameters — the values to be added. No named parameters.

## Variables Set
None (self-closing tag).

## Related Tags
- `sub` — subtraction
- `mul` — multiplication
- `div` — division
- `mod` — modulo
- `incr` — increment a variable in place
- `decr` — decrement a variable in place