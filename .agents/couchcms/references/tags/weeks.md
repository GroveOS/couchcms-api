# Tag: weeks

Enumerates all the weeks within the month being handled by a parent `calendar` tag, used to build event calendar layouts.

## Syntax

```html
<cms:weeks>
    ...
</cms:weeks>
```

## Parameters

This tag takes no parameters.

## Examples

### Iterate weeks inside a calendar
```html
<cms:calendar >
    <cms:weeks>
        Week <cms:show k_week_num /><br>
    </cms:weeks>
</cms:calendar>
```

## Variables Set

- `k_week_num` — The number of the week currently being enumerated (ranges from 4 to 6).

## Related Tags
- `calendar`
- `days`
- `entries`
