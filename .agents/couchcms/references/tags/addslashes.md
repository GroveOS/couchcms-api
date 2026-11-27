# Tag: addslashes

Escapes quotes in a string by adding backslashes before them. Useful when Couch-generated values containing quotes need to be embedded inside PHP strings or JSON output.

## Syntax

``html
<cms:addslashes>...content...</cms:addslashes>
``

## Parameters

**quote** (optional) — Which quote character to escape. Default: `double`. Alternative: `single`.

``html
<cms:addslashes quote='single'><cms:show test /></cms:addslashes>
``

## Examples

### Set a PHP variable safely
``html
<cms:set test="O'Reilly" />
<cms:php>
  $test = '<cms:addslashes quote='single'><cms:show test /></cms:addslashes>';
  echo '<h1>' . $test . '</h1>';
</cms:php>
``

### Build JSON output
``html
<cms:content_type "application/json"/>
[
  <cms:pages masterpage='products.php' skip_custom_fields='1'>
    {
      "name":"<cms:addslashes><cms:show k_page_title/></cms:addslashes>",
      "link":"<cms:addslashes><cms:show k_page_link/></cms:addslashes>"
    }<cms:if "<cms:not k_paginated_bottom/>)">,</cms:if>
  </cms:pages>
]
``

## Variables Set
None.

## Related Tags
- `php`