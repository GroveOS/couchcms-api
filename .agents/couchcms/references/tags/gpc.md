# `gpc`

Stands for **G**ET-**P**OST-**C**OOKIE. Safely retrieves a value from the URL query string (`$_GET`), a form POST body (`$_POST`), or a browser cookie (`$_COOKIE`). Always use this tag instead of raw PHP superglobals — it sanitizes input and guards against XSS attacks.

---

## Syntax

``html
<!-- Search all three sources -->
<cms:gpc 'my_parameter' />

<!-- Search only POST -->
<cms:gpc 'my_parameter' method='post' />

<!-- Search only GET -->
<cms:gpc 'search_term' method='get' />
``

---

## Parameters

| Parameter | Description |
|-----------|-------------|
| `var` *(first unnamed)* | Name of the GET/POST/cookie variable to fetch. |
| `method` | Where to look: `get`, `post`, or `cookie`. If omitted, all three sources are searched in that order. |

---

## Variables Set

This tag is self-closing and sets no variables of its own.

---

## Examples

### Read a query string parameter

``html
<!-- URL: /search/?q=couch -->
<cms:set query="<cms:gpc 'q' method='get' />" />
Results for: <cms:show query />
``

### Read a hidden form field after POST

``html
<cms:form method='post'>
    <cms:if k_success>
        <cms:set ref="<cms:gpc 'ref' method='post' />" />
        Referred by: <cms:show ref />
    </cms:if>
    <cms:input type='hidden' name='ref' value='homepage' />
    <cms:input type='submit' name='go' value='Submit' />
</cms:form>
``

> **Security note:** Never access `$_GET`, `$_POST`, or `$_COOKIE` directly in PHP snippets embedded in Couch templates. `gpc` sanitizes all values to prevent XSS.

---

## Related Tags

- [form](form.md) — Couch form handling (submitted values available as `frm_*` variables)
- [get_cookie](get_cookie.md) — read a cookie set via Couch's `set_cookie`