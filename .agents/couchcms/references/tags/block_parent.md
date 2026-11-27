# Tag: block_parent

Used inside a child's `<cms:block>` override to inject the parent block's original content at that position. Enables a child to **extend** rather than fully replace a parent block — prepending or appending content around the inherited output.

## Syntax

``html
<cms:block 'name'>
  <cms:block_parent />
  <!-- child additions here -->
</cms:block>
``

## Parameters
None.

## Example

**Parent block:**
``html
<head>
  <cms:block 'head'>
    <link rel="stylesheet" href="style.css" />
    <title><cms:block 'title'></cms:block> - My Webpage</title>
  </cms:block>
</head>
``

**Child override:**
``html
<cms:block 'head'>
  <cms:block_parent />
  <style>.important { color: #336699; }</style>
</cms:block>
``

**Combined output:**
``html
<head>
  <link rel="stylesheet" href="style.css" />
  <title> - My Webpage</title>
  <style>.important { color: #336699; }</style>
</head>
``

## Variables Set
None.

## Related Tags
- `block`
- `extends`