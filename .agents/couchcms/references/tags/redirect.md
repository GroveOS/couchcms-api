# Tag: redirect

Redirects the user's browser to a specified URL, optionally sending a permanent (301) redirect instead of the default temporary (302).

## Syntax

```html
<cms:redirect url='...' permanently='0' />
```

## Parameters

**url** — The destination URL to redirect to. Required.

**permanently** — Set to `1` to issue an HTTP 301 (Moved Permanently) response instead of the default HTTP 302 (Found/Temporary). Default is `0`.

## Examples

### Simple redirect to an external URL
```html
<cms:redirect url='http://www.google.com/' />
```

### Redirect to a cloned page of the current template
```html
<cms:redirect url="<cms:link masterpage=k_template_name page='test' />" />
```

### Permanent redirect
```html
<cms:redirect url="<cms:link masterpage=k_template_name page='test' />" permanently='1' />
```

## Variables Set

None (self-closing tag).

## Related Tags
- `link`
