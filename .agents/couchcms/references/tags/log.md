# `log`

Appends a text message to a log file on disk. Useful for debugging template logic, tracing function calls, or recording events server-side without outputting anything to the page.

---

## Syntax

``html
<!-- Log a literal string -->
<cms:log 'Just a test message' />

<!-- Log the value of a variable -->
<cms:log some_variable />

<!-- Log to a custom file -->
<cms:log some_variable file='mylog.txt' />
``

---

## Parameters

| Parameter | Description |
|-----------|-------------|
| `msg` *(first unnamed)* | The string or variable value to write to the log. |
| `file` | Path to the log file, relative to the site root. Defaults to `log.txt` in the site root (created if absent). |

---

## Variables Set

This tag is self-closing and sets no variables of its own.

---

## Examples

### Debug a variable during a loop

``html
<cms:pages masterpage='blog.php'>
    <cms:log k_page_title />
</cms:pages>
``

### Log to a protected directory

``html
<cms:log k_page_title file='couch/uploads/file/secure/mylog.txt' />
``

Storing logs under `couch/uploads/file/secure/` keeps them protected from direct browser access via the `.htaccess` file that directory contains.

### Log from inside a func

``html
<cms:func 'generate-sitemap'>
    <cms:log msg="Function [ <cms:show k_func /> ] called." file='sitemap-log.txt' />
    ...
</cms:func>
``

---

## Related Tags

- [dump](dump.md) — print all variables in current scope to the page (for interactive debugging)
- [dump_all](dump_all.md) — print all variables across all scopes