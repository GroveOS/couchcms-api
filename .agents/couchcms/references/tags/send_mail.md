# Tag: send_mail

Sends an email with the enclosed content as the message body.

## Syntax

```html
<cms:send_mail from="" to="" subject="" cc="" bcc="" debug="0" logfile="" html="0">
    Email body text goes here.
</cms:send_mail>
```

## Parameters

**from** — The sender's email address.

**to** — The recipient(s) of the email. Accepts a single address or a comma-separated list formatted per RFC 2822 (e.g. `User <user@example.com>, Another <other@example.com>`).

**cc** — Carbon copy recipients.

**bcc** — Blind carbon copy recipients.

**subject** — The subject line of the email.

**debug** — Set to `1` to log all sent emails to a file. Defaults to `0`.

**logfile** — Path (relative to site root) of the log file used when `debug='1'`. Defaults to `log.txt` in the site root.

**html** — Set to `1` to allow HTML markup in the message body. Defaults to `0`.

## Examples

### Basic contact form email
```html
<cms:send_mail from='admin@mysite.com' to='johndoe@gmail.com' subject='Feedback from your site'>
Anything here (between the opening and closing tags of send_mail)
will form the body of the email that will be sent.
</cms:send_mail>
```

## Variables Set

None.

## Related Tags
- `form`
- `input`
