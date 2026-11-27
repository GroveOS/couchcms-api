# Tag: excerpt

Truncates enclosed content to a specified word or character count, stripping HTML tags in the process (except those explicitly allowed). Appends a trailing ellipsis by default. Useful for generating text summaries in listing views.

For an HTML-preserving alternative, use `<cms:excerptHTML>`.

## Syntax

``html
<cms:excerpt count='50'>
  ...content to truncate...
</cms:excerpt>
``

## Parameters

**count** — Maximum number of words (default) or characters the excerpt can contain. Default: `50`.

**allow** — Comma-separated list of HTML tags to preserve in the output. All other tags are stripped. Example: `allow='i, b'`. Ignored when `truncate_chars='1'`.

**trail** — The string appended when content is truncated. Default: `…` (three ellipses). Set to `''` to suppress.

**truncate_chars** — Set to `'1'` to make `count` apply to characters instead of words. When active, **all** HTML tags are stripped regardless of `allow`.

## Examples

### Word-based excerpt (default)
``html
<cms:pages masterpage='blog.php'>
  <cms:excerpt count='30'>
    <cms:show content />
  </cms:excerpt>
</cms:pages>
``

### Character-based excerpt
``html
<cms:excerpt count='150' truncate_chars='1'>
  <cms:show content />
</cms:excerpt>
``

### Allow some HTML tags
``html
<cms:excerpt count='40' allow='strong, em'>
  <cms:show content />
</cms:excerpt>
``

### Custom trailing string
``html
<cms:excerpt count='25' trail=' [read more]'>
  <cms:show content />
</cms:excerpt>
``

## Variables Set
None.

## Related Tags
- `excerptHTML`