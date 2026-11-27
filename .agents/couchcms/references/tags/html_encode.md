# `html_encode`

Converts characters that have special meaning in HTML into their safe entity equivalents. Use it whenever you need to output user-supplied or richtext content in a context where raw HTML would break the document — for example inside an RSS feed's `<description>` element, a JSON string, or an HTML attribute value.

The conversions performed are: `&` → `&amp;`, `"` → `&quot;`, `'` → `&#039;`, `<` → `&lt;`, `>` → `&gt;`.

---

## Syntax

``html
<cms:html_encode>
    ...content to encode...
</cms:html_encode>
``

Everything between the opening and closing tags is treated as input. Couch tags inside are executed first, then their combined output is encoded.

---

## Parameters

This tag takes no parameters. All enclosed content is its input.

---

## Variables Set

This tag sets no variables of its own.

---

## Examples

### Safe output in an RSS feed

``html
<description>
    <cms:html_encode>
        <cms:excerptHTML><cms:show my_news_text /></cms:excerptHTML>
    </cms:html_encode>
</description>
``

### Encoding user input before display

``html
<cms:html_encode><cms:show frm_comment /></cms:html_encode>
``

This prevents any HTML tags a user typed in a form field from being rendered as actual markup.

---

## Related Tags

- [excerptHTML](excerptHTML.md) — strip HTML tags from content (often combined with `html_encode` for RSS)
- [addslashes](addslashes.md) — escape for JavaScript string contexts instead