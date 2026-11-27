# Tag: exists

Checks whether a file or folder exists on the server, relative to the `couch/snippets/` folder. Returns `'1'` if found, `'0'` if not. Combines powerfully with `<cms:if>` and `<cms:embed>` to build dynamic per-page snippet dispatch without hardcoding page name checks.

Path resolution follows the same rules as `<cms:embed>`: paths are relative to `couch/snippets/`, `../` traversal is supported, and the base path can be changed via `K_SNIPPETS_DIR` in `config.php`.

## Syntax

``html
<cms:exists 'filename.inc' />
``

Returns `1` or `0`.

## Parameters

One unnamed positional parameter — the path to the file or folder, relative to `couch/snippets/`.

## Examples

### Basic check
``html
<cms:if "<cms:exists 'contact.inc' />">
  <cms:embed 'contact.inc' />
</cms:if>
``

### Dynamic per-page snippet dispatch

Instead of a growing chain of `if/else_if` blocks for each special page, name snippets after pages and let `exists` decide:

``html
<cms:if k_is_page>
  <cms:if "<cms:exists "<cms:show k_page_name />.inc" />">
    <cms:embed "<cms:show k_page_name />.inc" />
  <cms:else />
    <cms:show my_content />
  </cms:if>
</cms:if>
``

If a page named `contact-us` exists and `contact-us.inc` is in the snippets folder, it gets embedded. Any other page falls back to showing `my_content`. Adding a new custom page now only requires dropping a new `.inc` file — no template code changes needed.

### Subdirectory and traversal
``html
<cms:exists 'common/header.inc' />      <!-- couch/snippets/common/header.inc -->
<cms:exists '../common/header.inc' />   <!-- couch/common/header.inc -->
``

## Variables Set
None (self-closing tag).

## Related Tags
- `embed`
- `page_exists`
- `if`