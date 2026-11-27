# Tag: div

Accepts two parameters and outputs the result of dividing the first by the second. Parameters may be literal strings, variables, or the output of other tags. Returns a value without modifying either operand.

## Syntax

``html
<cms:div my_count '5' />
``

## Parameters

Two positional parameters: the dividend (first) and the divisor (second).

## Example

``html
<cms:set my_count='20' />
<cms:div my_count '5' />
<!-- 4 -->

<!-- Store the result -->
<cms:set result="<cms:div my_count '4' />" />
``

## Variables Set
None (self-closing tag).

## Related Tags
- `add`
- `sub`
- `mul`
- `mod`
- `incr`
- `decr`