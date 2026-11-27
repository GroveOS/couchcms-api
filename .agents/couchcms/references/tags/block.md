# Tag: block

A named placeholder in a parent snippet. Child snippets that extend the parent can replace these blocks with their own content. Blocks can have default content, which renders if no child overrides them.

See also: [references/concepts/template-inheritance.md](../concepts/template-inheritance.md)

## Syntax

In a parent snippet:
``html
<cms:block 'name'>default content</cms:block>
``

In a child snippet (overriding):
``html
<cms:block 'name'>replacement content</cms:block>
``

## Parameters

One unnamed positional parameter — the block name (string).

## Rules

- Only `<cms:block>` tags are valid as **top-level tags** in a child snippet. Any other markup at the top level is silently ignored.
- Blocks can be nested — a block inside another block is valid.
- A child block with a matching name **fully replaces** the parent block's content, unless `<cms:block_parent />` is used inside it.

## Example

**`snippets/parent.html`**
``html
<!DOCTYPE html>
<html>
  <head>
    <cms:block 'head'>
      <link rel="stylesheet" href="style.css" />
      <title><cms:block 'title'></cms:block> - My Webpage</title>
    </cms:block>
  </head>
  <body>
    <div id="content"><cms:block 'content'></cms:block></div>
    <div id="footer">
      <cms:block 'footer'>&copy; Copyright 2011</cms:block>
    </div>
  </body>
</html>
``

**`snippets/child.html`**
``html
<cms:extends 'parent.html' />

<cms:block 'title'>Index</cms:block>

<cms:block 'head'>
  <cms:block_parent />
  <style>.important { color: #336699; }</style>
</cms:block>

<cms:block 'content'>
  <h1>Index</h1>
  <p class="important">Welcome!</p>
</cms:block>
``

## Variables Set
None.

## Related Tags
- `block_parent`
- `extends`