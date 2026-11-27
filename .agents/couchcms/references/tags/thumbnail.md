# Tag: thumbnail

Generates a thumbnail image from a given source image path and outputs the thumbnail's URL, without requiring an admin-panel editable region.

## Syntax

```html
<cms:thumbnail src='image_path_or_var' width='150' height='150' enforce_max='1' />
```

## Parameters

**src** — Full URL or path of the source image, or a variable containing the image path (e.g. the value of an `image`-type editable region).

**width** — Desired width of the thumbnail in pixels.

**height** — Desired height of the thumbnail in pixels.

**enforce_max** — Set to `1` to treat `width` and `height` as maximum dimensions rather than exact dimensions, preserving the aspect ratio.

## Examples

### Thumbnail from a hardcoded path
```html
<img src="<cms:thumbnail src='https://www.mysite.com/couch/uploads/image/test.jpg' width='150' />" />
```

### Thumbnail from an image editable region variable
```html
<img src="<cms:thumbnail my_image width='150' height='150' enforce_max='1' />" />
```

## Variables Set

None (self-closing tag).

## Related Tags
- `editable` (type = 'thumbnail')
- `editable` (type = 'image')
