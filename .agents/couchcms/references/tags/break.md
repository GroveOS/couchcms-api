# Tag: break

Aborts a `<cms:each>` loop early. Equivalent to `break` in PHP/JavaScript. Execution of the loop stops at the point where `<cms:break />` is encountered, but note that the output of the **current iteration's wrapping condition** is still flushed before the break takes effect — code in subsequent conditions within the same iteration will not execute.

## Syntax

``html
<cms:break />
``

## Parameters
None.

## Example

``html
<cms:each '1,2,3,4,5' startcount='1' sep=','>
  <p>Chapter <cms:show k_count /></p>
  <cms:if k_count = '3'>
    <cms:break />
    <p>End of story.</p>
  </cms:if>
  <cms:if k_count = '3'>
    <p>New beginning? Hardly so.</p>
  </cms:if>
</cms:each>
``

**Output:**
``
Chapter 1
Chapter 2
Chapter 3
End of story.
``

**Note:** `<cms:break />` fires after the HTML of the wrapping condition is output. The next condition at `k_count = '3'` never executes, so "New beginning? Hardly so." never appears.

## Typical Pattern

``html
<cms:each myvar>
  ...
  <cms:if mycond>
    <cms:break />
  </cms:if>
</cms:each>
``

## Variables Set
None (self-closing tag).

## Related Tags
- `each`
- `continue`