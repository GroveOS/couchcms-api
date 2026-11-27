# Tag: show

Outputs the value of a variable or a literal string to the page.

## Syntax

```html
<cms:show var_name scope="" as_json="0" />
```

## Parameters

**var** — The variable name or literal string to display. Usually provided as the first positional parameter.

**scope** — Restricts retrieval to a specific scope. Valid values: `global` (or `2`), `local` (or `1`).

**as_json** — Set to `1` to output an array variable encoded as a JSON string. Without this, printing an array variable outputs the word `Array`.

## Examples

### Display a literal string
```html
<cms:show 'Hello World' />
```

### Display a system or editable-region variable
```html
<cms:show k_page_title />
<cms:show my_intro />
```

### Display from a specific scope
```html
<cms:show var=k_page_title scope='local' />
```

### Work with JSON arrays
```html
<cms:set cars='[ "Ford", "BMW", "Fiat" ]' is_json='1' />

<cms:show cars as_json='1' />
{{! => ["Ford","BMW","Fiat"] }}

<cms:show cars.0 />
{{! => Ford }}
```

### Access nested associative array values
```html
<cms:set rec='{"name":"John", "age":30, "cars":[ "Ford", "BMW", "Fiat" ]}' is_json='1' />

<cms:show rec.name />
{{! => John }}

<cms:show rec.cars.1 />
{{! => BMW }}
```

## Variables Set

None (self-closing tag).

## Related Tags
- `set`
- `get`
- `get_custom_field`
- `pages`
