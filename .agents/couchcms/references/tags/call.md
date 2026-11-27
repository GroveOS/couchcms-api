# Tag: call

Invokes a function defined by `<cms:func>`, passing optional arguments. Self-closing — any content enclosed between opening and closing tags is ignored. Can invoke both named functions and anonymous functions stored in variables.

See also: [references/tags/func.md](func.md)

## Syntax

``html
<cms:call 'function_name' arg1 arg2 />
<cms:call 'function_name' param='value' />
``

## Parameters

The first parameter is always the function name (quoted string) or a variable holding an anonymous function (unquoted). All remaining parameters are passed to the function as arguments — either positional or named.

- **Positional arguments** must match the order defined in `<cms:func>`.
- **Named arguments** can appear in any order.

## Examples

``html
<cms:func 'makecoffee' type='cappuccino' size='medium'>
  Making a <cms:show size /> cup of <cms:show type />.<br />
</cms:func>

<cms:call 'makecoffee' />
<!-- Making a medium cup of cappuccino. -->

<cms:call 'makecoffee' 'espresso' 'large' />
<!-- Making a large cup of espresso. -->

<cms:call 'makecoffee' size='small' type='espresso' />
<!-- Making a small cup of espresso. -->
``

### Anonymous functions

When calling an anonymous function stored in a variable, pass the variable **without quotes** (by value, not by name):

``html
<cms:func _into='my_cond' previous_work_experience=''>
  <cms:if previous_work_experience='Yes'>show<cms:else />hide</cms:if>
</cms:func>

<cms:call my_cond previous_work_experience='Yes' />
<!-- show -->
``

## Variables Set
None (self-closing tag).

## Related Tags
- `func`
- `func_exists`