# Tag: each

Splits a delimited string into individual values and iterates over them, exposing each item via the `item` variable (or a custom variable name). Also iterates over array variables created by `<cms:capture is_json='1'>`. Supports `<cms:break>` and `<cms:continue>` for loop control.

## Syntax

``html
<cms:each 'value1|value2|value3' sep='|'>
  <cms:show item /><br>
</cms:each>
``

## Parameters

**var / first unnamed param** — The string or variable to iterate over.

**sep** — The separator character used to split the string. Default: `','`.

**as** — Name of the variable exposed per iteration. Default: `item`. Use this to avoid collisions when nesting `each` loops.

**startcount** — Starting value for the `k_count` counter. Default: `0`.

## Variables Set Per Iteration

| Variable | Description |
|---|---|
| `item` (or custom `as` name) | The current iteration's value |
| `k_count` | Iteration counter (starts at `startcount`) |

## Examples

### Comma-separated string

``html
<cms:set colors='red,green,blue' />
<cms:each colors>
  <cms:show item /><br>
</cms:each>
``

### Pipe-separated string

``html
<cms:set msg='hello|world|how|do|you|do' />
<cms:each msg sep='|'>
  <cms:show item /><br>
</cms:each>
``

### Custom iteration variable (nested loops)

``html
<cms:each outer_list as='outer_item'>
  <cms:each inner_list as='inner_item'>
    <cms:show outer_item /> - <cms:show inner_item /><br>
  </cms:each>
</cms:each>
``

### Iterating a JSON array (from `capture`)

``html
<cms:capture into='cars' is_json='1'>["Ford","BMW","Fiat"]</cms:capture>
<cms:each cars as='car'>
  <cms:show car /><br>
</cms:each>
``

### With startcount

``html
<cms:each '1,2,3,4,5' startcount='1' sep=','>
  Item <cms:show k_count />: <cms:show item /><br>
</cms:each>
``

## Related Tags
- `break`
- `continue`
- `capture`
- `set`