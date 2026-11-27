# Tag: repeatable

Defines a repeatable region block in a template, grouping multiple editable sub-regions into rows that editors can add, remove, and reorder in the admin panel.

## Syntax

```html
<cms:repeatable name='my_block' label='My Block' limit='5' stacked_layout='0'>
    <cms:editable name='field_one' type='text' />
    <cms:editable name='field_two' type='image' />
</cms:repeatable>
```

## Parameters

**name** — A unique identifier for this repeatable block. Required.

**label** — A human-friendly display name shown in the admin panel. Defaults to the value of `name`.

**order** — Sort order for rows when displayed via `show_repeatable`. Accepts `asc`, `desc`, or `random`.

**limit** — Maximum number of rows to display when iterating with `show_repeatable`.

**offset** — Number of rows to skip before displaying when iterating with `show_repeatable`.

**stacked_layout** — Set to `1` to display the enclosed editable regions stacked vertically (one per row) instead of horizontally. Default is `0`.

**startcount** — Starting value for the row counter. Defaults to `0`.

## Examples

### Define a repeatable contacts block
```html
<cms:repeatable name='contacts' label='Contacts' stacked_layout='1'>
    <cms:editable name='contact_name' label='Name' type='text' />
    <cms:editable name='contact_email' label='Email' type='text' />
</cms:repeatable>
```

### Show a random banner (limit to 1, random order)
```html
<cms:show_repeatable 'banners' limit='1' order='random'>
    <cms:show banner />
</cms:show_repeatable>
```

### Check for first and last rows while iterating
```html
<cms:show_repeatable 'contacts'>
    <cms:if k_first_row >
        <ul>
    </cms:if>

    <li><cms:show contact_name /></li>

    <cms:if k_last_row >
        </ul>
    </cms:if>
</cms:show_repeatable>
```

## Variables Set

Available within `show_repeatable` iterations:

- `k_first_row` — Set to `1` on the first iteration.
- `k_last_row` — Set to `1` on the last iteration.

## Related Tags
- `show_repeatable`
- `editable`
