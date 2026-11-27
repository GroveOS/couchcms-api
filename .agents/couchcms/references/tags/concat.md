# Tag: concat

Joins multiple values into a single string. Accepts any number of parameters — literal strings or variables — and outputs their concatenation. Useful when building strings dynamically where embedding `<cms:show>` inside quotes would be cumbersome.

For large or complex string assembly, consider `<cms:capture>` instead.

## Syntax

``html
<cms:concat 'Hello ' first_name '!' />
``

## Parameters

Any number of unnamed positional parameters (literal strings or variables). Parameters can optionally be given arbitrary names for readability — the names are ignored, only the values matter.

``html
<!-- Positional (unnamed) -->
<cms:concat 'Hello ' first_name ' ' last_name '! We welcome you!' />

<!-- Named for readability (any names work) -->
<cms:concat p1='Hello ' p2=first_name p3=' ' p4=last_name p5='! We welcome you!' />
``

Both produce identical output. Named form is clearer when many values are concatenated.

## Examples

### Build a variable value

``html
<cms:set first_name='John' />
<cms:set last_name='Doe' />

<cms:set welcome_message="<cms:concat 'Hello ' first_name ' ' last_name '! We welcome you!' />" />
<cms:show welcome_message />
<!-- Hello John Doe! We welcome you! -->
``

### Insert newlines and tabs

`\n` and `\t` are supported inside `concat` for inserting literal newline and tab characters:

``html
<cms:set msg="<cms:concat
  'item_name: ' pp_item_name '\n'
  'quantity: '  pp_quantity  '\n'
/>" />
``

### Multiline named form

``html
<cms:concat
  p1='My '
  p2='name is '
  p3=k_user_title
/>
``

## Variables Set
None (self-closing tag).

## Related Tags
- `capture`
- `set`
- `show`