# `get`

Outputs the value of a variable whose **name** is supplied as a string parameter. This is the dynamic counterpart of [show](show.md): where `show` takes a value, `get` takes a variable name — making it essential when variable names are constructed dynamically at runtime.

---

## Syntax

``html
<cms:set my_var='10' />
<cms:get 'my_var' />
<!-- outputs: 10 -->
``

Compare with `show`:

``html
<cms:show 'my_var' />   <!-- outputs literal string: my_var -->
<cms:show my_var />     <!-- outputs value: 10 -->
<cms:get 'my_var' />    <!-- outputs value: 10 (name passed as string) -->
``

The key use case is when the variable name itself is dynamic:

``html
<cms:set prefix='color' />
<cms:set color_1='red' />
<cms:get "<cms:concat prefix '_1' />" />
<!-- outputs: red -->
``

---

## Parameters

| Parameter | Description |
|-----------|-------------|
| `var` *(first unnamed)* | Name of the variable to retrieve. Must be passed as a **quoted string**. |
| `local_only` | Set to `1` to restrict lookup to the local scope only (skip parent/global scopes). |
| `default` | Value to return if the variable does not exist or is empty. |
| `scope` | Scope to search in: `local`, `parent`, or `global`. |
| `as_json` | Set to `1` to output an array variable as a JSON string. |
| `into` | Store the retrieved value into this variable instead of outputting it. |
| `into_scope` | Scope for the `into` variable: `local`, `parent`, or `global`. |

---

## Variables Set

This tag is self-closing and sets no variables of its own.

---

## Example — dynamic field lookup

``html
<cms:set fields='title, author, date' />
<cms:each fields>
    <b><cms:show item />:</b> <cms:get item /><br>
</cms:each>
``

---

## Related Tags

- [show](show.md) — output a value directly (not by name)
- [set](set.md) — set a variable
- [get_custom_field](get_custom_field.md) — fetch an editable region value by name from any page