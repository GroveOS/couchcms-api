# Tag: show_repeatable

Iterates over the rows of a repeatable region, exposing each row's field values as variables within its tag body.

## Syntax

```html
<cms:show_repeatable 'repeatable_region_name' startcount='1'>
    ...
</cms:show_repeatable>
```

## Parameters

**var** — (Default/first positional parameter.) The name of the `repeatable` tag that defines the repeatable region group.

**startcount** — The starting number for the `k_count` iteration counter. Defaults to `1`.

## Examples

### Loop through a repeatable image region
```html
<cms:show_repeatable 'my_multiple_images' >
   <b>Image:</b> <img src="<cms:show my_image />" /><br/>
   <b>Desc:</b> <cms:show my_desc />
   <hr>
</cms:show_repeatable>
```

### Use startcount to begin numbering from 0
```html
<cms:show_repeatable 'my_items' startcount='0'>
    Row <cms:show k_count />: <cms:show item_title />
</cms:show_repeatable>
```

## Variables Set

**k_count** — The current iteration number. Starts at `1` by default (or the value of `startcount`), incrementing by 1 each row.

**k_total_records** — The total number of rows in the repeatable region.

## Related Tags
- `repeatable`
- `editable`
