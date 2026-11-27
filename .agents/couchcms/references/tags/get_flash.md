# `get_flash`

Retrieves a "flash" message previously stored with [set_flash](set_flash.md). Flash data is a special type of session variable that survives exactly **one** redirect and is then automatically deleted — ideal for post-form success/error messages displayed after a `redirect`.

---

## Syntax

``html
<cms:get_flash 'flash_msg' />
``

Place this **before** the form on the page that the user is redirected to after submission.

---

## Parameters

| Parameter | Description |
|-----------|-------------|
| `name` *(first unnamed)* | Name of the flash variable to retrieve. |

---

## Variables Set

This tag is self-closing and sets no variables of its own.

---

## Example — post-submission success message

``html
<!-- Display flash message if present (on redirect back to this page) -->
<cms:if "<cms:get_flash 'flash_msg' />">
    <p class='success'><cms:get_flash 'flash_msg' /></p>
</cms:if>

<cms:form method='post' anchor='0'>
    <cms:if k_success>
        <cms:set_flash name='flash_msg' value='Your message was sent!' />
        <cms:redirect k_page_link />
    </cms:if>
    <cms:input type='text' name='email' required='1' validator='email' />
    <cms:input type='submit' name='submit' value='Send' />
</cms:form>
``

---

## Important caveats

- Flash messages survive **only one** server request. If there are **two redirects** (e.g. a pretty-URL redirect followed by your own redirect), the message is lost on the second hop.
- If the destination page is **cached** by Couch, the cached version may be served and the flash message will not appear.

---

## Related Tags

- [set_flash](set_flash.md) — write a flash message before redirecting
- [get_session](get_session.md) — read a persistent session variable
- [set_session](set_session.md) — write a persistent session variable
- [delete_session](delete_session.md) — remove a session variable
- [get_cookie](get_cookie.md) — read a browser cookie
- [set_cookie](set_cookie.md) — write a browser cookie
- [redirect](redirect.md) — redirect the browser (commonly used with flash)