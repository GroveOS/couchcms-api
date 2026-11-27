# Tag: query

Executes a raw SQL SELECT statement against the Couch database, iterating over each result row and supporting pagination.

## Syntax

```html
<cms:query sql="SELECT ..." limit='10' paginate='1'>
    ...
</cms:query>
```

## Parameters

**sql** — The raw SQL SELECT statement to execute. Do not include LIMIT/OFFSET clauses — use the `limit` and `offset` parameters instead. ORDER BY on calculated fields may interfere with pagination; use the `orderby` parameter for those cases.

**limit** — Number of rows to return per page.

**offset** — Number of rows to skip before returning results.

**paginate** — Set to `1` to enable pagination support.

**orderby** — Raw ORDER BY clause (can include asc/desc) applied after stripping it from the SQL, useful when ORDER BY contains calculated fields.

**parameters** *(optional)* — Additional parameters.

> **Important constraints:**
> 1. Only SELECT statements are permitted.
> 2. Do not use LIMIT/OFFSET in the raw SQL — use the tag's parameters.
> 3. ORDER BY on calculated fields in raw SQL can break the internal count query used for pagination; use the `orderby` parameter instead.

## Examples

### Listing pages from multiple templates
```html
<cms:query
    sql="SELECT p.id pid, t.name tname
        FROM <cms:php>echo K_TBL_PAGES;</cms:php> p
        inner join <cms:php>echo K_TBL_TEMPLATES;</cms:php> t
        on p.template_id = t.id
        WHERE (t.name='actors.php' or t.name='movies.php')
        AND publish_date < '<cms:date format='Y-m-d H:i:s' />'
        AND NOT publish_date = '0000-00-00 00:00:00'
        ORDER BY publish_date desc;"
    limit='10'
    paginate='1'>

    <cms:show pid />-<cms:show tname /><br/>

    <cms:pages masterpage=tname id=pid>
       <a href="<cms:show k_page_link />"><cms:show k_page_title /></a><br />
    </cms:pages>

    <br />
    <cms:paginator />
</cms:query>
```

### Writing query results to a log file
```html
<cms:query sql="SELECT email FROM customer">
    <cms:php>
        file_put_contents(".query.log", "- Email: <cms:show email />".PHP_EOL , FILE_APPEND | LOCK_EX);
    </cms:php>
</cms:query>
```

## Variables Set

Each column selected in the SQL query is made available as a variable within the tag's body, named after the column (or its alias).

## Related Tags
- `pages`
- `paginator`
- `php`
