# Tag: set_flash

Stores a flash data variable that persists for exactly one subsequent server request, then is automatically deleted.

## Syntax

```html
<cms:set_flash name="" value="" />
```

## Parameters

**name** — The name of the flash data variable.

**value** — The value to store.

## Examples

### Store a success message and redirect
```html
<cms:form method="post" anchor='0'>
   <cms:if k_success >
       <cms:set_flash name='flash_msg' value="Your transaction is complete!" />
       <cms:redirect k_page_link />
   </cms:if>
   <cms:input name="submit" type="submit" value="Submit" />
</cms:form>

<h3>Flash Message: <cms:get_flash 'flash_msg' /></h3>
```

## Notes

Flash messages can fail to appear in two situations:
1. **Multiple redirects** — if pretty URLs cause a second redirect, the flash value is consumed and lost before the target page renders it.
2. **Cached pages** — if the destination page is served from Couch's cache, the flash variable will not be visible.

## Variables Set

None (self-closing tag).

## Related Tags
- `get_flash`
- `set_session`
- `get_session`
- `delete_session`
- `set_cookie`
- `get_cookie`
- `delete_cookie`
