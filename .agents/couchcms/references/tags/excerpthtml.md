# Tag: excerptHTML

Truncates enclosed HTML content to a specified word count while **preserving HTML formatting** of the retained content. Unlike `<cms:excerpt>`, it does not strip tags — it closes any open tags cleanly at the cut point. Specific tags can be excluded via the `ignore` parameter.

## Syntax

``html
<cms:excerptHTML count='50'>
  <cms:show content />
</cms:excerptHTML>
``

## Parameters

**count** — Maximum number of words the excerpt can contain. Default: `50`.

**ignore** — Comma-separated list of HTML tags to remove from the excerpt entirely. Useful for stripping images or tables from summaries.
``html
<cms:excerptHTML count='130' ignore='img, table'>
  <cms:show content />
</cms:excerptHTML>
``

**trail** — String appended when content is truncated. Default: `…`. Can include HTML — useful for appending a "read more" link.
``html
<cms:excerptHTML trail="&nbsp;(<a href='<cms:show k_page_link />'>read more</a>)">
  <cms:show blog_content />
</cms:excerptHTML>
``

## Comparison with `excerpt`

| Feature | `excerpt` | `excerptHTML` |
|---|---|---|
| Truncates by words | Yes (default) | Yes |
| Truncates by characters