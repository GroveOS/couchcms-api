# CouchCMS Reusable Functions (func/call)

## Overview
CouchCMS offers `<cms:func />` and `<cms:call />` tags for defining and invoking reusable, parameterized blocks of template logic — analogous to functions in programming languages. Supports default parameters, named arguments, and recursion.

> **Requires:** CouchCMS v2.0+ (GitHub build)

---

## Core Tags

| Tag | Role |
|-----|------|
| `<cms:func 'name' param='default'>...</cms:func>` | Defines a named reusable function with optional parameters |
| `<cms:call 'name' value ... />` | Invokes a defined function, passing positional or named arguments |

---

## Rules

1. **Every parameter must have a default value** — it may be blank, but it must be present.
   ``html
   <!-- WRONG -->
   <cms:func 'makecoffee' type >

   <!-- CORRECT -->
   <cms:func 'makecoffee' type='' >
   ``
2. **Positional arguments** must be passed in the exact order parameters were defined.
3. **Named arguments** can be passed in any order by explicitly using the parameter name.
4. Functions can **call themselves recursively** via `<cms:call>`.
5. Functions are best defined inside a **snippet** (e.g. `funcs.html`) embedded once near the top of the template, rather than inline.
6. Wrap snippet function definitions in `<cms:hide>` to allow free-form comments without outputting markup.

## PHP and Couch Context

CouchCMS supports `<cms:php>` blocks and makes PHP constants defined in `config.php` available there. The global context object in this CouchCMS version is **`$CTX`** (PHP variable names are case-sensitive):

```html
<cms:php>
    global $CTX;
    $value = $CTX->get('varxxx');
    $CTX->set('varxxx', $value, 'global');
</cms:php>
```

Use `$CTX->get()` for dynamic values rather than interpolating user input into PHP source, and never render or log secret configuration constants. This describes CouchCMS capability; the GroveOS Development Policy in `SKILL.md` still governs where application PHP belongs.

---

## Single Parameter

``html
<cms:func 'makecoffee' type='cappuccino'>
  Making a cup of <cms:show type />.<br />
</cms:func>

<cms:call 'makecoffee' />              <!-- uses default: cappuccino -->
<cms:call 'makecoffee' '' />           <!-- empty string: prints nothing -->
<cms:call 'makecoffee' 'espresso' />   <!-- overrides default -->
``

**Output:**
``
Making a cup of cappuccino.
Making a cup of .
Making a cup of espresso.
``

---

## Multiple Parameters

``html
<cms:func 'makecoffee2' type='cappuccino' size='medium'>
  Making a <cms:show size /> cup of <cms:show type />.<br />
</cms:func>

<cms:call 'makecoffee2' />                               <!-- all defaults -->
<cms:call 'makecoffee2' 'espresso' 'large' />            <!-- positional -->
<cms:call 'makecoffee2' size='small' type='espresso' />  <!-- named, any order -->
``

**Output:**
``
Making a medium cup of cappuccino.
Making a large cup of espresso.
Making a small cup of espresso.
``

---

## Recursion

``html
<cms:func 'recursion' count='0'>
  <cms:if count lt '20'>
    count: <cms:show count /><br>
    <cms:call 'recursion' "<cms:add count '1' />" />
  </cms:if>
</cms:func>

<cms:call 'recursion' />
``

**Output:**
``
count: 0
count: 1
count: 2
...
count: 19
``

---

## Recommended Pattern: Function Library Snippet

Define all related functions once in a dedicated snippet, then embed it at the top of any template that needs them.

**`snippets/funcs.html`**
``html
<cms:hide>
  <!-- makes coffee (what else did you expect?) -->
  <cms:func 'makecoffee' type='cappuccino'>
    Making a cup of <cms:show type />.<br />
  </cms:func>

  <!-- make coffee version 2 -->
  <cms:func 'makecoffee2' type='cappuccino' size='medium'>
    Making a <cms:show size /> cup of <cms:show type />.<br />
  </cms:func>

  <!-- recursive counter -->
  <cms:func 'recursion' count='0'>
    <cms:if count lt '20'>
      count: <cms:show count /><br>
      <cms:call 'recursion' "<cms:add count '1' />" />
    </cms:if>
  </cms:func>
</cms:hide>
``

**`page.php`** (or any template)
``php
<?php require_once('couch/cms.php'); ?>
<cms:template></cms:template>

<cms:embed 'funcs.html' />   <!-- load all functions once -->

<cms:call 'makecoffee' />
<cms:call 'makecoffee2' size='small' type='espresso' />
<cms:call 'recursion' />

<?php COUCH::invoke(); ?>
``

---

## Argument Passing Quick Reference

| Call style | Syntax | Requirement |
|---|---|---|
| No args (use all defaults) | `<cms:call 'fn' />` | — |
| Positional | `<cms:call 'fn' 'val1' 'val2' />` | Must match definition order |
| Named | `<cms:call 'fn' param2='val2' param1='val1' />` | Any order |
| Mixed | Avoid — use all-positional or all-named | — |

---

## When to Use

- Repeating markup patterns that vary by a few parameters (cards, badges, icons)
- Recursive structures (nested menus, trees)
- Centralizing logic shared across multiple templates or views
- Anywhere an `<cms:embed>` would need dynamic inputs but snippets alone can't accept parameters
