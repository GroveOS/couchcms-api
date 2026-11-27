# Tag: set_session

Stores a PHP session variable with a given name and value, available across all pages for the duration of the user's session.

## Syntax

```html
<cms:set_session name="" value="" />
```

## Parameters

**name** — The name of the PHP session variable.

**value** — The value to store in the session on the client's computer.

## Examples

### Store a greeting in the session
```html
<cms:set_session name='greeting' value='Hello world!' />
```

## Variables Set

None (self-closing tag).

## Related Tags
- `get_session`
- `delete_session`
- `set_flash`
- `get_flash`
- `set_cookie`
- `get_cookie`
- `delete_cookie`
