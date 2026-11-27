# `ignore`

Comments out a block of template code entirely — enclosed content is **not executed** and produces no output. Use it to temporarily disable sections during development, or to leave explanatory notes in the template that should never render.

Contrast with [hide](hide.md), which **executes** enclosed tags but suppresses their output.

---

## Syntax

``html
<cms:ignore>
    Anything here — Couch tags, HTML, notes — is completely skipped.
    <cms:show 'this will never run' />
</cms:ignore>
``

---

## Parameters

This tag takes no parameters.

---

## Variables Set

This tag sets no variables of its own.

---

## Example

``html
<cms:show 'Hello ' />
<cms:ignore>
    <cms:show 'world' />
</cms:ignore>
<!-- outputs: Hello  -->
``

Useful for disabling a block while debugging without deleting it:

``html
<cms:ignore>
    <cms:pages masterpage='news.php' limit='5'>
        ... old listing code being replaced ...
    </cms:pages>
</cms:ignore>
``

---

## Related Tags

- [hide](hide.md) — executes content but suppresses output (side-effects still happen)