# Tag: tag_exists

Checks whether a particular CouchCMS tag is registered and available at runtime.

## Syntax

```html
<cms:tag_exists 'tagname' />
```

## Parameters

**tagname** — (unnamed) The name of the tag to check for existence.

## Examples

### Guard against a missing addon tag
```html
<cms:if "<cms:tag_exists 'process_login' />">
    ...
    processing ok
    ...
    <cms:else />
    <cms:abort><h1>Tag 'process_login' requires 'Extended Users' addon! Please re-enable it in 'kfunctions.php'.</h1></cms:abort>
</cms:if>
```

## Variables Set

None (self-closing tag).

## Related Tags
- `func_exists`
