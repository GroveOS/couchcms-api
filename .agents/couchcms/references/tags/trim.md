# Tag: trim

Strips leading and trailing whitespace characters (spaces, tabs, newlines, carriage returns, vertical tabs, and NUL bytes) from a string.

## Syntax

```html
<cms:trim some_var />
```

or as a tag-pair:

```html
<cms:trim><cms:call 'some_func' /></cms:trim>
```

## Parameters

No named parameters. Accepts the string to trim as the first unnamed parameter when used as a self-closing tag. When used as a tag-pair, trims the rendered output of its enclosed content.

## Examples

### Trim a variable's value
```html
<cms:trim some_var />
```

### Trim the output of a function call
```html
<cms:trim><cms:call 'some_func' /></cms:trim>
```

## Variables Set

None (self-closing tag).

## Related Tags

None.
