# Tag: else

Used inside a `<cms:if>` block to define the code that runs when the `if` condition evaluates to false. Always self-closing. Must appear after the `if` condition's content and before `</cms:if>`.

For multiple branches, prefer `<cms:else_if>` over nesting `<cms:if>` blocks inside `<cms:else>`.

## Syntax

``html
<cms:if condition>
  ...runs if true...
<cms:else />
  ...runs if false...
</cms:if>
``

## Example

``html
<cms:if my_var == 'hello'>
  <h3>Hello</h3>
<cms:else />
  <h3>Don't know what it is</h3>
</cms:if>
``

Nested (works but gets unwieldy — use `else_if` instead):
``html
<cms:if age lt '13'>
  Child
<cms:else />
  <cms:if age lt '20'>
    Teen
  <cms:else />
    Adult
  </cms:if>
</cms:if>
``

## Parameters
None.

## Variables Set
None.

## Related Tags
- `if`
- `else_if`
- `not`