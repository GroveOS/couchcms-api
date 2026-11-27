# Tag: search

Searches across published pages for a given keyword string, iterating over each result and exposing page variables plus search-specific excerpt variables.

## Syntax

```html
<cms:search keywords='...' masterpage='...' limit='10'>
    ...
</cms:search>
```

## Parameters

**keywords** — The search terms to look for. If omitted, the tag reads from the `s` GET parameter in the query string (the default behavior when used with `search_form`).

**masterpage** — Restricts or excludes templates from the search. Accepts a single template name, a comma-separated list, or a `NOT`-prefixed name to exclude. If omitted, all templates are searched.

**limit** — Maximum number of result pages to display per page. Remaining results can be paginated with `paginator`.

## Examples

### Basic search results loop
```html
<cms:search>
    <a href="<cms:show k_page_link />"><cms:show k_search_title /></a>
    <p><cms:show k_search_excerpt /></p>
</cms:search>
```

### Search only within specific templates
```html
<cms:search masterpage='news.php, blog.php' limit='10'>
    <a href="<cms:show k_page_link />"><cms:show k_search_title /></a>
</cms:search>
```

### Exclude a template from search
```html
<cms:search masterpage='NOT news.php'>
    <a href="<cms:show k_page_link />"><cms:show k_search_title /></a>
</cms:search>
```

### Search with pagination
```html
<cms:search limit='10'>
    <a href="<cms:show k_page_link />"><cms:show k_search_title /></a>
    <p><cms:show k_search_excerpt /></p>
</cms:search>
<cms:paginator />
```

## Variables Set

For each result, all variables from the page's page-view are available, plus:

- `k_search_title` — The page title, with matching keywords highlighted.
- `k_search_content` — The full page content with keywords highlighted.
- `k_search_excerpt` — A short excerpt of the content surrounding the matched keywords.
- `k_search_query` — The search terms that were used.

## Related Tags
- `search_form`
- `paginator`
