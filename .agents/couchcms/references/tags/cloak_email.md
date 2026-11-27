# Tag: cloak_email

Outputs a JavaScript-encrypted mailto link to protect email addresses from spam harvesters. The actual email address is never present in plain HTML — it is only assembled client-side via JavaScript. When JavaScript is disabled, a fallback message is shown instead.

## Syntax

``html
<cms:cloak_email 'johndoe@gmail.com' />
``

Renders (JavaScript-only):
``html
<a href="mailto:johndoe@gmail.com">johndoe@gmail.com</a>
``

## Parameters

**email** — The email address to cloak (first positional parameter or named).
``html
<cms:cloak_email email='johndoe@gmail.com' />
``

**title** — Visible link text. If omitted, the email address itself is used as the label.
``html
<cms:cloak_email email='johndoe@gmail.com' title='Contact Me!' />
``

**msg** — Message shown when JavaScript is disabled. Default: `(Please enable JavaScript to view this email address)`
``html
<cms:cloak_email email='johndoe@gmail.com' title='Contact Me!' msg='No JavaScript ?!!' />
``

## Variables Set
None (self-closing tag).

## Related Tags
- `cloak_url`