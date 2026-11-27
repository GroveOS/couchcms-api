````markdown
# `form`

Wraps a Couch-managed HTML form. Handles POST/GET submission, automatic field validation, and exposes success/error state to the enclosed template code. Use it with [input](input.md) tags in place of raw HTML `<form>` and `<input>` elements.

When submitted, Couch validates all child `input` fields and makes submitted values available as `frm_<fieldname>` variables. On success `k_success` is set; on validation failure `k_error` is set.

See [Core Concepts — Forms](https://simonwpt.github.io/CouchDocs/concepts/forms.html) for a full walkthrough.

---

## Syntax

``html
<cms:form method='post' name='contact'>
    <cms:if k_success>
        <!-- handle valid submission here -->
    </cms:if>
    <cms:if k_error>
        <p>Errors: <cms:show k_error /></p>
    </cms:if>

    <cms:input type='text' name='email' required='1' validator='email' />
    <cms:input type='submit' name='submit' value='Send' />
</cms:form>
``

---

## Parameters

| Parameter | Default | Description |
|-----------|---------|-------------|
| `name` | *(none)* | Name attribute of the generated `<form>` element. |
| `method` | `get` | Submission method: `get` or `post`. |
| `action` | *(current page)* | URL to post to. Usually left unset — Couch posts back to the same page. |
| `separator` | `\n` | String used to join field names and error messages in `k_error`. |
| `anchor` | `1` | Set to `0` to prevent Couch from appending a `#` anchor to the redirect URL after submission. |

> Any **other** attributes passed (e.g. `class`, `style`, `enctype`, `id`) are passed through verbatim to the generated HTML `<form>` tag.

---

## Variables Set

Variables are available **inside** the `form` tag-pair after submission:

| Variable | Description |
|----------|-------------|
| `k_success` | Set on successful validation. Contains a newline-separated string of `fieldname=value` pairs for all submitted fields. |
| `k_error` | Set when validation fails. Contains a concatenated string of field names and their error messages (separated by `separator`). |
| `frm_<fieldname>` | One variable per input field, holding the submitted value (e.g. `frm_email`). |

---

## Examples

### Contact form with email and validation

``html
<cms:form method='post' anchor='0'>
    <cms:if k_success>
        <cms:send_mail from='site@example.com' to='admin@example.com' subject='Contact'>
            From: <cms:show frm_name />
            Email: <cms:show frm_email />
            Message: <cms:show frm_message />
        </cms:send_mail>
        <p>Thank you! Your message was sent.</p>
    </cms:if>

    <cms:if k_error>
        <p class='error'><cms:show k_error /></p>
    </cms:if>

    Name: <cms:input type='text' name='name' required='1' /><br>
    Email: <cms:input type='text' name='email' required='1' validator='email' /><br>
    Message: <cms:input type='textarea' name='message' required='1' /><br>
    <cms:input type='submit' name='submit' value='Send' />
</cms:form>
``

### Iterating over submitted values on success

``html
<cms:if k_success>
    <cms:each k_success sep='\n'>
        <cms:show item /><br>
    </cms:each>
</cms:if>
``

---

## Related Tags

- [input](input.md) — child fields placed inside `form`
- [fieldset](fieldset.md) — group inputs visually inside a form
- [validate](validate.md) — manually trigger validation
- [send_mail](send_mail.md) — send email on success
- [redirect](redirect.md) — redirect after successful submission
````