# Tag: abort

Halts execution immediately — similar to PHP's `die()`. Any code after the tag will not run. Particularly useful for XHR/AJAX handlers where a response must be sent without executing the surrounding template.

## Syntax

``html
<cms:abort />
``

## Parameters

**msg** — Text to display on the aborted page.
``html
<cms:abort msg="Not allowed." />
``
Can also be set as enclosed content:
``html
<cms:abort>Not allowed!</cms:abort>
``

**is_404** — Sends HTTP 404 headers. If no message or content is provided, Couch looks for `404.php` in the site root; falls back to "Page not found".
``html
<cms:abort is_404='1' />
``

**no_commit** — Prevents Couch from committing any database changes made before the abort.
``html
<cms:abort msg='Rollback.' no_commit='1' />
``

## Usage Examples

Wrapped in a condition:
``html
<cms:if something_drastically_not_ok>
  <cms:abort />
</cms:if>
``

JSON error response (respects Content-Type):
``html
<cms:content_type 'application/json' />
<cms:abort>{ "error" : "1" }</cms:abort>
``

## Notes

- If abort tags are nested, the **deepest** one's output is used.
- If multiple abort tags appear at the same level, the **first** one's output is used.
- Content is never cached.
- Without `no_commit='1'`, a database commit is **forced** on abort.

## Variables Set
None.

## Related Tags
None.