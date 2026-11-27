# Tag: repeat

Repeats all enclosed content a fixed number of times, exposing an incrementing counter variable on each iteration.

## Syntax

```html
<cms:repeat count='4' startcount='0'>
    ...
</cms:repeat>
```

## Parameters

**count** — The number of times to repeat the enclosed content. Required.

**startcount** — The starting value for the `k_count` counter variable. Defaults to `0`.

## Examples

### Build an HTML table with 4 rows and 6 columns
```html
<TABLE>
<cms:repeat count='4' >
    <TR>
        <cms:repeat count='6' startcount='1' >
            <TD>
                <cms:show k_count />
            </TD>
        </cms:repeat>
    </TR>
</cms:repeat>
</TABLE>
```

## Variables Set

- `k_count` — The iteration counter, starting at `startcount` (default `0`) and incrementing by 1 on each repeat.

## Related Tags
- `each`
- `zebra`
