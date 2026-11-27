# `get_session`

Retrieves the value of a PHP session variable previously set with [set_session](set_session.md). Session variables persist across page requests for the duration of the user's browser session (until they close the browser or the session expires server-side), making them more persistent than flash messages but still tied to a single user's visit.

---

## Syntax

``html
<cms:get_session 'greeting' />
``

---

## Parameters

| Parameter | Description |
|-----------|-------------|
| `name` *(first unnamed)* | Name of the session variable to retrieve. |

---

## Variables Set

This tag is self-closing and sets no variables of its own.

---

## Example — persisting a user preference across pages

``html
<!-- On page A: save a preference -->
<cms:set_session name='view_mode' value='grid' />

<!-- On page B: read it back -->
<cms:set view_mode="<cms:get_session 'view_mode' />" />
<cms:if view_mode='grid'>
    <!-- show grid layout -->
<cms:else />
    <!-- show list layout -->
</cms:if>
``

---

## Related Tags

- [set_session](set_session.md) — write a session variable
- [delete_session](delete_session.md) — remove a session variable
- [get_flash](get_flash.md) — read a one-request flash message (survives only one redirect)
- [set_flash](set_flash.md) — write a flash message
- [get_cookie](get_cookie.md) — read a browser cookie (survives across sessions)
- [set_cookie](set_cookie.md) — write a browser cookie