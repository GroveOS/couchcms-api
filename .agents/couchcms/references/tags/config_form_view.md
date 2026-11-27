# Tag: config_form_view

Customizes the admin-panel form screen for a template; must be placed within a `<cms:template>` tag-pair and works with child tags `<cms:field>`, `<cms:style>`, `<cms:script>`, and `<cms:html>`.

## Syntax

```html
<cms:config_form_view>
    <cms:field 'field_name' ... />
</cms:config_form_view>
```

## Parameters

This tag takes no parameters of its own — configuration is done via its child tags.

## Examples

### Add a custom HTML element to the form view
```html
<cms:config_form_view>
    <cms:field 'test'><h1>Hello</h1></cms:field>
</cms:config_form_view>
```

### Move the Title field into the Advanced Settings group
```html
<cms:config_form_view>
    <cms:field 'k_page_title' desc='hello!' label='Greetings!' order='100' group='_advanced_settings_' class='my_class' />
</cms:config_form_view>
```

Couch organizes form fields into three built-in groups:

- `_system_fields_` — system fields shown before custom fields
- `_advanced_settings_` — system fields inside the "Advanced settings" dropdown
- `_custom_fields_` — all custom fields defined by you (custom `type='group'` regions are children of this group)

## Variables Set

None (container tag; variables come from child tags).

## Related Tags

- `field`
- `config_list_view`
