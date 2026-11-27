# `if`

The core conditional tag. Evaluates a condition and executes enclosed content only when the result is neither empty (`''`) nor `'0'`. Pairs with [else](else.md) and [else_if](else_if.md) for branching logic.

---

## Syntax

``html
<cms:if condition>
    ...content shown when condition is true...
<cms:else />
    ...content shown when condition is false...
</cms:if>
``

---

## Operators

### Comparison

| Operator | Aliases | Meaning |
|----------|---------|---------|
| `=` | `eq`, `==` | Equal to |
| `!=` | `ne` | Not equal to |
| `gt` | | Greater than |
| `ge` | | Greater than or equal to |
| `lt` | | Less than |
| `le` | | Less than or equal to |

### Logical

| Operator | Meaning |
|----------|---------|
| `&&` | AND — all conditions must be true |
| `\|\|` | OR — at least one condition must be true |

Use parentheses to group sub-conditions clearly:

``html
<cms:if (age gt '18') && (age lt '40')>
    Adult but not middle-aged
</cms:if>
``

---

## Truthiness rules

`if` executes its body when the condition evaluates to anything **other than** `''` (blank) or `'0'`. This means:

- A variable that exists and has a non-zero, non-empty value is truthy.
- The number `0` or an empty string is falsy.
- Comparison results produce `'1'` (true) or `'0'` (false).

---

## Parameters

The first (unnamed) parameter is the condition expression. No other named parameters.

---

## Variables Set

This tag sets no variables of its own.

---

## Examples

### Presence check

``html
<cms:if my_var>
    my_var has a value
</cms:if>
``

### Equality check

``html
<cms:if my_var = 'hello'>
    It's hello!
<cms:else_if my_var = 'bye' />
    It's bye.
<cms:else />
    Something else entirely.
</cms:if>
``

### Numeric comparison

``html
<cms:if score ge '90'>
    Grade A
<cms:else_if score ge '70' />
    Grade B
<cms:else />
    Below B
</cms:if>
``

### View-type branching (common pattern)

``html
<cms:if k_is_page>
    <!-- single page view -->
<cms:else />
    <!-- list view -->
</cms:if>
``

### Wrapping a tag output as a condition

``html
<cms:if "<cms:func_exists 'my-func' />">
    <cms:call 'my-func' />
</cms:if>
``

When the condition itself contains a tag, wrap it in quotes so it is evaluated first and its output used as the condition value.

---

## Related Tags

- [else](else.md) — fallback branch inside `if`
- [else_if](else_if.md) — additional condition branch
- [not](not.md) — negate a condition
- [exists](exists.md) — test whether a variable exists