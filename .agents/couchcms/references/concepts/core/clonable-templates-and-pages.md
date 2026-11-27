# Clonable Template & Pages

Clonable templates let one template file manage many content entries (or pages) in the admin panel or via tags. Each cloned page has its own unique `k_page_id`, `k_page_name`, an editable `k_page_title`, `k_page_date`.

## Quick Definition

- Non-clonable template: one page per template.
- Clonable template: many pages (clones) from one template.

## Example

```html
<cms:template title='Blog' clonable='1' commentable='1' executable='0'>
    <cms:editable name='excerpt' label='Excerpt' type='textarea' />
    <cms:editable name='body' label='Body' type='richtext' />
</cms:template>
```

With `clonable='1'`, the admin UI adds clone/create actions. Each clone has its own slug and metadata, while sharing the same template definition.

## List + Detail Pattern

A common pattern is one clonable template serving both list and detail views:

```html
<cms:if k_is_page>
    <!-- detail view -->
    <h1><cms:show k_page_title /></h1>
    <cms:show body />
<cms:else />
    <!-- list view -->
    <cms:pages masterpage='blog.php' paginate='1' limit='10'>
        <h2><a href="<cms:show k_page_link />"><cms:show k_page_title /></a></h2>
        <p><cms:show excerpt /></p>
    </cms:pages>
</cms:if>
```

## Related Tags

- `<cms:template>`: [template.md](../../tags/template.md)
- `<cms:pages>`: [pages.md](../../tags/pages.md)
- `<cms:if>`: [if.md](../../tags/if.md)
