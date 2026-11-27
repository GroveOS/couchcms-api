# `incr`

Increments a variable's numeric value in place. The first parameter is the variable to modify; the optional second parameter is the amount to add (defaults to `1`). The variable is updated directly — no output is produced.

The complement of [decr](decr.md).

---

## Syntax

``html
<cms:incr my_counter />         <!-- adds 1 -->
<cms:incr my_counter '5' />     <!-- adds 5 -->
``

Note: the first parameter is passed **without quotes** because it is the variable itself, not a string value.

---

## Parameters

| Position | Description |
|----------|-------------|
| 1st (required) | The variable to increment. Pass without quotes. |
| 2nd (optional) | Amount to add. Defaults to `1` if omitted. |

---

## Variables Set

This tag is self-closing and sets no variables of its own (it modifies the variable passed as the first parameter in place).

---

## Example — counter inside a loop

``html
<cms:set count='0' scope='global' />
<cms:pages masterpage='blog.php'>
    <cms:incr count />
</cms:pages>
Total posts: <cms:show count />
``

``html
<cms:set my_value='11' />
<cms:incr my_value '2' />
<cms:show my_value />   <!-- 13 -->
<cms:incr my_value />
<cms:show my_value />   <!-- 14 -->
``

---

## Related Tags

- [decr](decr.md) — decrement a variable
- [add](add.md) — add two values and output the result (non-mutating)
- [sub](sub.md) — subtract and output
- [mul](mul.md) — multiply and output
- [div](div.md) — divide and output
- [mod](mod.md) — modulo and output