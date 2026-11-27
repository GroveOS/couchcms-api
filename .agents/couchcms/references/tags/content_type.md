# Tag: content_type

Sets the HTTP `Content-Type` response header for the current page. By default Couch sends `text/html` — use this tag to override that when serving RSS feeds, JSON endpoints, plain text, CSS, or any other non-HTML content type.

Must be called **before any output is sent** (place it near the top of the template).

## Syntax

``html
<cms:content_type 'text/xml' />
``

## Parameters

**value** — The MIME type string to send. First (unnamed) positional parameter.

Common values: `text/xml`, `text/plain`, `text/css`, `application/json`, `application/pdf`, `application/zip`, `image/gif`.

## Examples

RSS feed:
``html
<cms:content_type 'text/xml' />
<?xml version="1.0" encoding="UTF-8"?>
<rss version="2.0">
  ...
</rss>
``

JSON endpoint:
``html
<cms:content_type 'application/json' />
<cms:abort>{ "error": "1" }</cms:abort>
``

## Variables Set
None (self-closing tag).

## Related Tags
- `abort`