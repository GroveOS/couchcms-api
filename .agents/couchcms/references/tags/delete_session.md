# Tag: delete_session

Deletes a server-side session variable that was previously set by `<cms:set_session>`.

## Syntax

``html
<cms:delete_session 'session_name' />
``

## Parameters

**name** — The name of the session variable to delete. First (unnamed) positional parameter.

## Example

``html
<cms:delete_session 'cart_items' />
``

## Variables Set
None (self-closing tag).

## Related Tags
- `set_session`
- `get_session`