# Tag: embed

Includes a snippet file into the current template, executing any Couch tags within it. The primary mechanism for code reuse in CouchCMS — shared headers, footers, navigation, function libraries, and child snippets used with template inheritance all rely on `embed`.

Snippet files are searched for relative to the `couch/snippets/` folder by default. This base path can be changed via `K_SNIPPETS_DIR` in `config.php`.

## Syntax

``html
<cms:embed 'filename.html' />
``

## Parameters

**unnamed** (path) — Path to a snippet file, relative to `couch/snippets/`. Supports subdirectories and `../` traversal.

``html
<cms:embed 'header.html' />
<cms:embed 'blog/list.html' />
<cms:embed '../common/nav.html' />
``

**code** — Instead of a file path, execute a string of Couch markup directly. Useful for running template code stored in variables or editable regions.

``html
<cms:embed code=my_var />
<cms:embed code="<b class='title'><cms:show 'Hello' /></b>" />
``

## Key Rules

- Snippet files must be in the snippets folder (or configured `K_SNIPPETS_DIR`). Files outside are not directly browser-accessible, which keeps snippets secure.
- Embedded snippets can embed other snippets (nesting is fine), but **never create circular embeds** — A embedding B embedding A will cause an infinite loop.
- Never split a Couch tag pair across two different snippet files. Opening and closing tags must both reside in the same file.
- To store editable code in a `code=` embed, use a `textarea` editable region with `no_xss_check='1'` to prevent `<` and `>` from being mangled.

## Examples

### Header/footer chunking
``html
<cms:embed 'header.html' />
<!-- page content -->
<cms:embed 'footer.html' />
``

### Function library
``html
<cms:embed 'funcs.html' />
<cms:call 'my_function' />
``

### Template inheritance (embedding a child snippet)
``html
<cms:if k_is_page>
  <cms:embed 'blog/page.html' />
<cms:else />
  <cms:embed 'blog/list.html' />
</cms:if>
``

### Execute code from a variable
``html
<cms:set my_code="<cms:show greeting />" />
<cms:embed code=my_code />
``

## Variables Set
None (self-closing tag).

## Related Tags
- `extends`
- `block`
- `func`