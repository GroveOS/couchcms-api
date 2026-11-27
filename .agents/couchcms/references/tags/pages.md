# `pages`

Iterates over pages of a clonable template and exposes page variables (`k_page_*`) plus each editable field by name. This is the primary tag for list/detail queries.

## Syntax

```html
<cms:pages masterpage='blog.php' limit='10' paginate='1'>
    <h2><a href="<cms:show k_page_link />"><cms:show k_page_title /></a></h2>
</cms:pages>
```

## Common Parameters

- `masterpage`: template file to query.
- `limit`: max records.
- `paginate`: enable pagination.
- `orderby` / `order`: sort direction.
- `folder`, `page_name`, `id`: filter scopes.

## Related Tags

- `template`
- `folders`
- `archives`
