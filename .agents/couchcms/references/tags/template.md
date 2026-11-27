# Tag: template

Declares and configures a CouchCMS template's attributes such as its display name, clonability, access level, and admin panel visibility.

## Syntax

```html
<cms:template
    title="My Template"
    clonable='1'
    access_level='2'
    executable='1'
    commentable='0'
    hidden='0'
    order='5'
/>
```

## Parameters

**title** — Sets the display name of the template in the Couch admin panel. Defaults to the filename (with `.php` extension) if omitted.

**clonable** — Set to `1` to allow multiple pages to be cloned from this template.

**access_level** — Restricts access to the template and all its cloned pages to users of a specified access level.

**executable** — Set to `0` to prevent non-super-admin users from accessing the template and its cloned pages via URLs. Useful for data-capture-only templates.

**commentable** — Set to `1` to allow users to post comments on pages of this template.

**hidden** — Set to `1` to hide this template from non-super-admins in the admin panel. Useful for RSS feed or custom 404 templates with no editable regions.

**order** — Controls the display order of templates in the admin panel. Lower numbers appear higher in the list.

## Examples

### Clonable blog template
```html
<cms:template title='Blog' clonable='1' commentable='1' order='2' />
```

### Hidden, non-executable utility template
```html
<cms:template title='RSS Feed' hidden='1' executable='1' />
```

## Variables Set

None (self-closing tag).

## Related Tags
- `templates`
