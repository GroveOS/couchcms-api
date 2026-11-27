# Tag: templates

Enumerates all templates managed by CouchCMS, exposing metadata about each as variables within the tag's body.

## Syntax

```html
<cms:templates show_hidden='1' orderby='name' order='desc'>
    ...
</cms:templates>
```

## Parameters

**show_hidden** — Set to `1` to include hidden templates in the enumeration. Defaults to `0` (hidden templates excluded).

**orderby** — The attribute to sort templates by. Accepted values: `name`, `title`, `order`. Defaults to `order`.

**order** — Sort direction: `asc` or `desc`.

## Examples

### Dump all template data including hidden
```html
<cms:templates show_hidden='1' order='desc'>
    <cms:dump />
</cms:templates>
```

### List all template titles
```html
<cms:templates>
    <cms:show k_template_title /><br>
</cms:templates>
```

## Variables Set

- `k_total` — Total number of templates enumerated.
- `k_template_id` — ID of the current template.
- `k_template_name` — Filename of the current template.
- `k_template_title` — Display title of the current template.
- `k_template_desc` — Description of the current template.
- `k_template_access_level` — Access level of the current template.
- `k_template_is_clonable` — `1` if the template is clonable.
- `k_template_is_commentable` — `1` if comments are enabled.
- `k_template_is_executable` — `1` if the template is executable.
- `k_template_is_hidden` — `1` if the template is hidden.
- `k_template_order` — The display order value.
- `k_template_link` — URL to the template.

## Related Tags
- `pages`
- `folders`
- `archives`
- `comments`
