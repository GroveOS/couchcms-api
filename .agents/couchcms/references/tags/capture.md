# Tag: capture

Executes its enclosed content but stores the output in a variable instead of rendering it immediately. Useful for buffering markup that should only be displayed if a condition met later in the page is true. Also used to parse JSON strings into accessible array variables.

## Syntax

``html
<cms:capture into='my_variable' scope='global'>
  ...content and tags...
</cms:capture>
``

## Parameters

**into** — Name of the variable to store output in. Must not begin with `k_` (reserved for system variables).

**scope** — Variable scope: `global` (available anywhere on the page) or `parent` (only within the enclosing parent tag). Defaults to `global`.

**trim** — Set to `'1'` to strip leading and trailing whitespace (spaces, tabs, newlines, carriage returns, vertical tabs, NUL bytes) from the captured output. Default: `'0'`.

**is_json** — Set to `'1'` to parse the enclosed content as JSON and store it as a navigable array variable.

## Examples

### Buffer output for conditional display

``html
<cms:capture into='my_buffer'>
  <h1>Reviews</h1>
  <cms:show_repeatable 'reviews'>
    ... markup ...
    <cms:set has_reviews='1' scope='global' />
  </cms:show_repeatable>
</cms:capture>

<cms:if has_reviews><cms:show my_buffer /></cms:if>
``

The `<h1>` heading only appears if reviews exist — the capture executes the repeatable loop to detect content, but suppresses output until the condition is confirmed.

### Parse JSON into an array

``html
<cms:capture into='identity' is_json='1'>
{
  "name": "John",
  "age": 30,
  "cars": ["Ford", "BMW", "Fiat"]
}
</cms:capture>

<cms:show identity.name />
<!-- John -->
``

### Nested JSON access

``html
<cms:capture into='climate' is_json='1'>
{
  "Russia": { "Moscow": "cold", "Sochi": "warm" }
}
</cms:capture>

<cms:show climate.Russia.Moscow />
<!-- cold -->
``

## Variables Set
Sets only the variable named by the `into` parameter. Sets no variables of its own accessible within the tag pair.

## Related Tags
- `set`
- `show`
- `trim`