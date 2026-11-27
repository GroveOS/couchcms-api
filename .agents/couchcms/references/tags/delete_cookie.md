# Tag: delete_cookie

Deletes a browser cookie that was previously set by `<cms:set_cookie>`.

## Syntax

``html
<cms:delete_cookie 'cookie_name' />
``

## Parameters

**name** — The name of the cookie to delete. First (unnamed) positional parameter.

## Example

``html
<cms:delete_cookie 'my_pref' />
``

## Variables Set
None (self-closing tag).

## Related Tags
- `set_cookie`
- `get_cookie`