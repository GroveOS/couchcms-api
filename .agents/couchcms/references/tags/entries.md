# Tag: entries

A specialised loop tag used within DataBound Forms to iterate over the entries (rows) of a bound database. Exposes each entry's field values as variables for use within the loop body. Used when building editable data grids or listing form-submitted data.

See also: [Core Concepts - DataBound Forms](https://simonwpt.github.io/CouchDocs/concepts/databound-forms.html)

## Syntax

``html
<cms:entries masterpage='my_form.php' limit='10' paginate='1'>
  <cms:show field_name />
  ...
  <cms:paginator />
</cms:entries>
``

## Parameters

| Parameter | Description |
|---|---|
| `masterpage` | The template whose form entries to list |
| `limit` | Number of entries per page |
| `paginate` | Set to `'1'` to enable pagination |
| `order` | Sort order: `asc` or `desc` |
| `orderby` | Field name to sort by |

## Variables Set

Exposes all field values of each entry as variables accessible via `<cms:show field_name />`, as well as standard pagination variables when `paginate='1'` is used.

## Related Tags
- `db_fields`
- `paginator`