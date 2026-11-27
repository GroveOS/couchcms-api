# Tag: config_list_view

Customizes the admin-panel list view for cloned pages or mosaic templates, controlling pagination, exclusions, and search.

## Syntax

```html
<cms:config_list_view limit='20' exclude='page-name' searchable='1'>
    <cms:field 'k_selector_checkbox' />
    <cms:field 'k_page_title' />
    <cms:field 'k_page_date' />
    <cms:field 'k_actions' />
</cms:config_list_view>
```

## Parameters

**limit** — Sets the number of pages shown per screen when pagination is required. e.g. `limit='20'`.

**exclude** — Comma-separated name(s) of pages to exclude from the listing. Useful for hiding the auto-created default page (e.g. `exclude='default-page'`).

**searchable** — If set to `'1'`, displays a search box above the page listing. Uses the same MySQL fulltext search as the front-end, so words shorter than 4 characters are not searchable.

## Examples

### Full list view configuration
```html
<cms:config_list_view searchable='1' exclude='default-page' limit='50'>
    <cms:field 'k_selector_checkbox' />
    <cms:field 'k_page_title' />
    <cms:field 'k_page_date' />
    <cms:field 'k_actions' />
</cms:config_list_view>
```

### Hide the default page only
```html
<cms:config_list_view exclude='default-page' />
```

## Variables Set

None (container tag; variables come from child tags).

## Related Tags

- `field`
- `config_form_view`
