# `get_cookie`

Retrieves the value of a browser cookie previously set with [set_cookie](set_cookie.md). Returns an empty string if the cookie does not exist or has expired.

---

## Syntax

``html
<cms:get_cookie 'my_test_cookie' />
``

---

## Parameters

| Parameter | Description |
|-----------|-------------|
| `name` *(first unnamed)* | Name of the cookie to read. |

---

## Variables Set

This tag is self-closing and sets no variables of its own.

---

## Example — personalised greeting

``html
<cms:set username="<cms:get_cookie 'username' />" />
<cms:if username>
    Welcome back, <cms:show username />!
<cms:else />
    <cms:set_cookie name='username' value='Guest' duration='30' />
    Hello, new visitor!
</cms:if>
``

---

## Related Tags

- [set_cookie](set_cookie.md) — write a cookie
- [delete_cookie](delete_cookie.md) — remove a cookie
- [get_session](get_session.md) — read a server-side session variable
- [set_session](set_session.md) — write a session variable
- [get_flash](get_flash.md) — read a one-request flash message
- [set_flash](set_flash.md) — write a flash message