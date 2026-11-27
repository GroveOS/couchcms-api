# `google_map`

Embeds an interactive Google Map on the page. Can be positioned by street address or by latitude/longitude coordinates. Outputs a `<div>` containing the map along with the necessary JavaScript. Any extra parameters passed to the tag are forwarded directly to the generated `<div>`.

> **Note:** Google Maps requires an API key configured in Couch's settings. See [Core Concepts — Google Maps](https://simonwpt.github.io/CouchDocs/concepts/google-maps.html) for setup details.

---

## Syntax

``html
<!-- By address -->
<cms:google_map
    name='my_map'
    address='1600 Amphitheatre Parkway, Mountain View, CA'
/>

<!-- By coordinates -->
<cms:google_map
    name='my_map'
    latitude='37.423021'
    longitude='-122.083739'
/>
``

---

## Parameters

| Parameter | Default | Description |
|-----------|---------|-------------|
| `name` | *(required)* | Unique name for this map instance. |
| `id` | same as `name` | HTML `id` attribute for the map `<div>`. |
| `address` | *(none)* | Street address to centre the map on. Use either this or `latitude`/`longitude`. |
| `latitude` | *(none)* | Decimal latitude coordinate. |
| `longitude` | *(none)* | Decimal longitude coordinate. |
| `zoom` | `14` | Map zoom level (higher = closer). |
| `message` | *(none)* | Text shown in the marker info balloon when clicked. |
| `width` | `400` | Width of the map in pixels. |
| `height` | `300` | Height of the map in pixels. |
| `style` | *(none)* | Inline CSS applied to the map `<div>`. |

Any other attributes (e.g. `class`) are passed through to the `<div>`.

---

## Variables Set

This tag is self-closing and sets no variables of its own.

---

## Example — full office map

``html
<cms:google_map
    name='our_office'
    latitude='37.423021'
    longitude='-122.083739'
    zoom='14'
    message='We are located here'
    width='640'
    height='480'
    style='margin-bottom:10px;'
    class='map-embed'
/>
``

---

## Related Tags

- [editable type='image'](editable/image.md) — store map images