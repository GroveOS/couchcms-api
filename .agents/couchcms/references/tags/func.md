````markdown
# `func`

Defines a reusable block of Couch template code — similar to a function in a programming language — that is stored and executed later via [call](call.md). Unlike [capture](capture.md), the enclosed code is **not** executed when the tag is encountered; it is only executed when explicitly called.

Functions can be **named** (registered globally, cached to the database, callable anywhere) or **anonymous** (stored in a variable, scoped, used as helpers or callbacks).

See also [concepts/reusable-couch-functions.md](../concepts/reusable-couch-functions.md) for patterns.

---

## Syntax

### Named function (registered globally)

``html
<cms:func 'makecoffee' type='cappuccino' size='medium'>
    Making a <cms:show size /> cup of <cms:show type />.
</cms:func>
``

Parameters after the name are **named parameters with default values**. Call with:

``html
<cms:call 'makecoffee' />
<!-- => Making a medium cup of cappuccino. -->

<cms:call 'makecoffee' size='small' type='espresso' />
<!-- => Making a small cup of espresso. -->
``

### Anonymous function (stored in a variable)

``html
<cms:func _into='my_cond' previous_work_experience=''>
    <cms:if previous_work_experience='Yes'>show<cms:else />hide</cms:if>
</cms:func>

<cms:call my_cond previous_work_experience='Yes' />
<!-- => show -->
``

Note: anonymous functions are called by **passing the variable** (no quotes), not by name.

---

## Parameters

| Parameter | Description |
|-----------|-------------|
| *(first unnamed)* | **Name** of the function (named functions only). Must be first and unquoted in `call`. |
| `_into` | Variable name to store an anonymous function in. |
| `_scope` | Scope for the anonymous function's variable: `global`, `parent`, or `local` (default). |
| *(additional named params)* | User-defined parameters with default values, available as variables inside the function body. |

**Rules:**
- Named functions must have the name as their very first parameter.
- `_into` and `_scope` are exclusive to anonymous functions.
- Both types support unlimited additional named parameters.
- Named functions with duplicate names cause a fatal error. Anonymous functions with duplicate variable names overwrite the previous value.
- Functions can be nested and chained.

---

## Variables Set Inside a Function

| Variable | Description |
|----------|-------------|
| `k_func` | Name of the current function, or the string `anonymous`. |
| `k_args` | Array of all arguments passed by the caller (named and unnamed), as `[{"name":"…","val":"…"},…]`. Includes extra args not defined in the signature. |
| `k_named_args` | Object of only the **named** arguments passed by the caller, as `{"param":"value",…}`. Also captures extra named args. |

---

## Examples

### Callback pattern

Pass a function as a parameter value to another function:

``html
<cms:func 'purchase' product='' amount='' reason=''>
    I bought a <cms:show product /> for <cms:show amount />.
    I want to <cms:call reason />
</cms:func>

<cms:func 'gift'>send it as a gift.</cms:func>
<cms:func _into='donate'>donate it to charity.</cms:func>

<cms:call 'purchase' 'book' '$20' 'gift' />
<!-- => I bought a book for $20. I want to send it as a gift. -->

<cms:call 'purchase' 'toy' '$10' donate />
<!-- => I bought a toy for $10. I want to donate it to charity. -->
``

### Logging the function name with `k_func`

``html
<cms:func 'generate-sitemap'>
    <cms:log msg="Function [ <cms:show k_func /> ] called." />
    ...
</cms:func>
``

### Inspecting all passed arguments

``html
<cms:func 'makecoffee' type='cappuccino' size='medium'>
    <cms:show k_args as_json='1' />
</cms:func>

<cms:call 'makecoffee' size='small' type='espresso' />
<!-- => [{"name":"size","val":"small"},{"name":"type","val":"espresso"}] -->
``

---

## Related Tags

- [call](call.md) — invoke a `func`
- [func_exists](func_exists.md) — check if a named function is registered
- [capture](capture.md) — capture output immediately (contrast with `func`)
````