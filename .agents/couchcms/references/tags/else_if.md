# Tag: else_if

A cleaner alternative to nesting `<cms:if>` blocks inside `<cms:else>`. Allows multiple conditions to be tested in sequence within a single `<cms:if>` block without increasing indentation depth. Must be self-closing.

## Syntax

``html
<cms:if condition1>
  ...
<cms:else_if condition2 />
  ...
<cms:else />
  ...
</cms:if>
``

## Example

### Without `else_if` (deeply nested)
``html
<cms:if k_is_page>
  Page
<cms:else />
  <cms:if k_is_home>
    Home
  <cms:else />
    <cms:if k_is_folder>
      Folder
    <cms:else />
      Archive
    </cms:if>
  </cms:if>
</cms:if>
``

### With `else_if` (flat and readable)
``html
<cms:if k_is_page>
  Page
<cms:else_if k_is_home />
  Home
<cms:else_if k_is_folder />
  Folder
<cms:else />
  Archive
</cms:if>
``

### Day-of-week example
``html
<cms:if day = 'Saturday' || day = 'Sunday'>
  Hooray, it's a weekend!
<cms:else_if day = 'Friday' />
  Uff, last day of work!
<cms:else />
  Keep going. Don't look back!
</cms:if>
``

## Parameters

Same as `<cms:if>` — a condition expression as the first (unnamed) parameter.

## Variables Set
None.

## Related Tags
- `if`
- `else`
- `not`