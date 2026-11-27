# Tag: extends

Declares a snippet as a child that inherits from a named parent snippet. When Couch processes a snippet containing `<cms:extends>`, it fetches the parent, substitutes any matching `<cms:block>` definitions from the child into the parent, then executes the combined result.

**Must be the very first line** of the child snippet — no other content may precede it.

See also: [references/concepts/template-inheritance.md](../concepts/template-inheritance.md)

## Syntax

``html
<cms:extends 'parent.html' />
``

## Parameters

One unnamed positional parameter — the filename of the parent snippet, relative to `couch/snippets/`.

## Rules

- `<cms:extends>` must be the **absolute first statement** in the file. Anything before it is ignored or causes errors.
- Only `<cms:block>` tags are valid as top-level items in a child snippet. Any other top-level markup is silently discarded.
- The parent snippet is found relative to `couch/snippets/` (same path rules as `<cms:embed>`).
- Inheritance chains are unlimited: a child can extend a parent that itself extends a grandparent.
- Templates (`.php` files) cannot use `<cms:extends>` directly. Only snippets can. A template must `<cms:embed>` the child snippet to trigger the chain.

## Example

``html
<cms:extends 'base.html' />

<cms:block 'title'>My Page Title</cms:block>

<cms:block 'content'>
  <h1>Hello World</h1>
  <p>Page-specific content goes here.</p>
</cms:block>
``

## Variables Set
None (self-closing tag).

## Related Tags
- `block`
- `block_parent`
- `embed`