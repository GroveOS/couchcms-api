# Tag: set_cookie

Sets a browser cookie with a given name, value, and optional expiry duration.

## Syntax

```html
<cms:set_cookie name="" value="" expire="" />
```

## Parameters

**name** — The name of the cookie.

**value** — The value to store in the cookie on the client's computer.

**expire** — The lifetime of the cookie in seconds. Set to `0` or omit to make the cookie expire at the end of the browser session (session cookie).

## Examples

### Session cookie (expires when browser closes)
```html
<cms:set_cookie 'my_test_cookie' 'hello world' />
```

### Named parameters
```html
<cms:set_cookie name='my_test_cookie' value='hello world' />
```

### Cookie that expires in 1 day
```html
<cms:set_cookie 'my_test_cookie' value='hello world' expire='86400' />
```

## Variables Set

None (self-closing tag).

## Related Tags
- `get_cookie`
- `delete_cookie`
- `set_flash`
- `get_flash`
- `set_session`
- `get_session`
- `delete_session`
