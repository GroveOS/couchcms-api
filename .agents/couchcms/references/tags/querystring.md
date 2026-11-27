# Tag: add_querystring

Appends query string parameters to a URL, automatically prefixing with `?` if no existing query string is present, or `&` if one already exists. Eliminates the need to manually detect which prefix to use — especially useful when the base URL is stored in a variable.

## Syntax

``html
<cms:add_querystring link querystring />
``

## Parameters

**link** — The base URL to append to.

**querystring** — The parameters to append. Separate multiple parameters with `&`.

## Examples

Single parameter:
``html
<a href="<cms:add_querystring k_page_link 'param1=some_value' />">Some link</a>
``

Multiple parameters:
``html
<a href="<cms:add_querystring k_page_link 'param1=some_value&param2=other_value' />">Some link</a>
``

Redirect with appended parameter:
``html
<cms:redirect "<cms:add_querystring my_redirect_link 'close=1' />" />
``

## Variables Set
None (self-closing tag).

## Related Tags
None listed.