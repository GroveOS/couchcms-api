# Tag: set

Creates or updates a variable and assigns it a value, optionally within a specified scope.

## Syntax

```html
<cms:set var_name='value' scope='local' is_json='0' />
```

## Parameters

**var_name** — (First positional parameter, required.) The name of the variable to create or update, followed by `=` and its value. Variable names must start with a letter or underscore and cannot use the `k_` prefix (reserved for system variables).

**scope** — The scope in which the variable is set. Valid values: `local` (or `1`), `parent`, `global` (or `2`). Defaults to `local`.

**is_json** — Set to `1` to parse the value as JSON and store it as a multi-dimensional array. Defaults to `0`.

## Examples

### Set a simple string variable
```html
<cms:set greeting='Hello' />
```

### Set a variable using another variable's value
```html
<cms:set message=greeting />
```

### Interpolate a value using nested tags
```html
<cms:set message="<cms:show greeting /> World" />
```

### Set with explicit global scope
```html
<cms:set message='hello' scope='global' />
```

### Set a JSON array variable
```html
<cms:set cars='[ "Ford", "BMW", "Fiat" ]' is_json='1' />
```

### Set nested JSON data and access by dot notation
```html
<cms:set i18 = '
{
    "en" : { "app" : { "greet" : "Hello!" } },
    "es" : { "app" : { "greet" : "Hola!" } }
}
' is_json='1' />

<cms:set lang='es' />
<cms:get "i18.<cms:show lang />.app.greet" />
```

## Variables Set

None (self-closing tag).

## Related Tags
- `show`
- `get`
- `get_custom_field`
- `pages`
