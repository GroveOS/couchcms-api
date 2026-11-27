# `hide`

Executes all Couch tags within its body but discards the output — nothing is sent to the page. Use it when you need the side-effects of tags (setting variables, writing cookies, registering functions) without outputting any HTML.

Contrast with [ignore](ignore.md), which prevents enclosed content from being executed at all.

---

## Syntax

``html
<cms:hide>
    ...everything here executes but produces no output...
</cms:hide>
``

---

## Parameters

This tag takes no parameters.

---

## Variables Set

This tag sets no variables of its own.

---

## Examples

### Set variables silently

``html
<cms:hide>
    <cms:set greeting='Hello, world!' scope='global' />
    <cms:set_session name='visited' value='1' />
</cms:hide>

<!-- greeting and session are now set; no HTML was output above -->
<cms:show greeting />
``

### Execute logic without output

``html
<cms:hide>
    <cms:if k_is_page>
        <cms:set page_type='single' scope='global' />
    <cms:else />
        <cms:set page_type='list' scope='global' />
    </cms:if>
</cms:hide>

Current view: <cms:show page_type />
``

---

## Related Tags

- [ignore](ignore.md) — skip execution of enclosed content entirely (a comment-like block)
- [capture](capture.md) — execute and capture output into a variable instead of discarding it