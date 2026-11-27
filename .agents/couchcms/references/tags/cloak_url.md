# Tag: cloak_url

Generates an obfuscated internal URL that proxies to the real destination, hiding the actual link target from visitors. Supports access control, link expiry, and forced file downloads.

See also: [Core Concepts - Cloaked Links](https://simonwpt.github.io/CouchDocs/concepts/cloaked-links.html)

## Syntax

``html
<cms:cloak_url link='https://example.com/file.pdf' />
``

## Parameters

**link** — The actual URL to cloak.

**expiry** — Time in seconds after which the cloaked link becomes invalid.

**access_level** — Minimum user privilege level required to follow the link. Users below this level are blocked.

**prompt_login** — Set to `'1'` to show a login box to unauthorized users instead of a blank page. Works together with `access_level`. Default: `'0'`.

**redirect** — Set to `'1'` to redirect the user to the real URL via HTTP 302 instead of proxying the content.

**force_download** — Set to `'1'` to always prompt a file download dialog, regardless of the file type. By default, Couch sends the appropriate Content-Type and lets the browser decide (e.g. images display inline, zips prompt download).

## Variables Set
None (self-closing tag).

## Related Tags
- `cloak_email`