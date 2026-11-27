# `input`

Defines a form field inside a [form](form.md) tag-pair. The Couch equivalent of HTML `<input>`, `<textarea>`, and `<select>` elements, with built-in validation support. On form submission, Couch validates all `input` fields and makes submitted values available as `frm_<name>` variables in the parent form's scope.

Any parameters not listed below are passed through verbatim to the generated HTML element.

See [Core Concepts — Forms](https://simonwpt.github.io/CouchDocs/concepts/forms.html) for full examples of each type.

---

## Syntax

``html
<cms:input type='text' name='email' required='1' validator='email' />
``

Textarea (one of the few types that is a tag-pair, not self-closing):

``html
<cms:input type='textarea' name='message' rows='5' cols='40'>
    Default text here
</cms:input>
``

---

## Parameters

| Parameter | Description |
|-----------|-------------|
| `name` | **(Required)** Name of the field. Submitted value becomes `frm_<name>`. |
| `type` | Input type (see below). |
| `id` | HTML `id` attribute. |
| `required` | Set to `1` to make the field mandatory. |
| `validator` | Validation rule(s). Shares validators with `editable` — e.g. `email`, `url`, `number`, `min_len=5`, `max_len=200`, `regex=…`. Multiple validators separated by `|`. |
| `validator_msg` | Custom error message(s) matching validators, separated by `|`. |
| `opt_values` | Options for `radio`, `checkbox`, `dropdown` types. Format: `Label=value | Label2=value2`. |
| `opt_selected` | Pre-selected value(s). |
| `separator` | Separator between options in output (radio/checkbox). |
| `val_separator` | Separator between stored values for multi-select types. |
| `width` | Width in pixels (for applicable types). |
| `height` | Height in pixels. |
| `style` | Inline CSS. |
| `format` | Captcha layout string using `t` (textbox), `i` (image), `r` (reload link), `-` (break). |
| `reload_text` | Custom text for the captcha reload link. |

### Input types

`text`, `password`, `submit`, `hidden`, `textarea`, `radio`, `checkbox`, `dropdown`, `captcha`

---

## Variables Set

This tag sets no variables of its own. On form submission, the parent [form](form.md) tag exposes `frm_<name>` for each field.

---

## Examples

``html
<cms:form method='post'>
    <cms:if k_success>
        Name submitted: <cms:show frm_name />
    </cms:if>

    <cms:input type='text' name='name' required='1' maxlength='40' />
    <cms:input type='text' name='email' required='1' validator='email' />
    <cms:input type='textarea' name='message' rows='5' cols='30' />
    <cms:input type='dropdown' name='country'
        opt_values='Choose | United Kingdom=uk | United States=us | Canada=ca' />
    <cms:input type='checkbox' name='terms' opt_values='I agree=1' required='1' />
    <cms:input type='submit' name='submit' value='Send' />
</cms:form>
``

### Captcha

``html
<cms:input type='captcha' name='my-captcha' format='i-r-t' reload_text='Try another' />
``

---

## Related Tags

- [form](form.md) — the parent tag that handles submission and validation
- [fieldset](fieldset.md) — groups inputs visually with a label
- [validate](validate.md) — manually trigger validation outside a form