````markdown
# `func_exists`

Checks whether a named [func](func.md) function has been registered with Couch. Returns `1` if the function exists, `0` otherwise. Use it to guard a [call](call.md) invocation or to provide a fallback when a function may not be present (e.g. in modular/plugin architectures).

Only works with **named** functions (those registered globally). Anonymous functions stored in variables should be checked with [exists](exists.md) instead.

---

## Syntax

``html
<cms:func_exists 'functionname' />
``

This is a self-closing inline tag that outputs `1` or `0`. Wrap it in quotes inside `cms:if` because the output is a string:

``html
<cms:if "<cms:func_exists 'makecoffee' />">
    <cms:call 'makecoffee' />
</cms:if>
``

---

## Parameters

| Parameter | Description |
|-----------|-------------|
| *(first unnamed)* | The name of the function to check. |

---

## Variables Set

This tag is self-closing and sets no variables of its own.

---

## Examples

### Guard a call

``html
<cms:if "<cms:func_exists 'render-header' />">
    <cms:call 'render-header' />
<cms:else />
    <h1>Default Header</h1>
</cms:if>
``

### Debug: list which optional functions are loaded

``html
Available: <cms:show "<cms:func_exists 'plugin-a' />" /> (plugin-a)<br>
Available: <cms:show "<cms:func_exists 'plugin-b' />" /> (plugin-b)<br>
``

---

## Related Tags

- [func](func.md) — define a named or anonymous function
- [call](call.md) — invoke a function
- [tag_exists](tag_exists.md) — analogous check for built-in Couch tags
- [exists](exists.md) — check if a variable exists (use for anonymous functions)
````