# Tag: field

Defines an input field within a `<cms:form>` tag pair. Used to build custom front-end forms. Each `field` tag renders an HTML input and participates in form validation and submission handling.

See also: [Core Concepts - Forms](https://simonwpt.github.io/CouchDocs/concepts/forms.html)

## Syntax

``html
<cms:form>
  <cms:field name='email' type='text' label='Email' required='1' validator='email' />
  ...
</cms:form>
``

## Key Parameters

| Parameter | Description |
|---|---|
| `name` | Field name — used to reference the submitted value |
| `type` | Input type: `text`, `password`, `textarea`, `checkbox`, `radio`, `dropdown`, `file`, `hidden` |
| `label` | Human-readable label displayed with the field |
| `required` | Set to `'1'` to make the field mandatory |
| `validator` | Validation rule(s) to apply (e.g. `email`, `number`, `min_len=5`) |
| `validator_msg` | Custom error message shown when validation fails |
| `value` | Default value pre-populated in the field |

## Variables Set

Within a `<cms:form>` block, after submission, each field's submitted value is accessible as a variable named after the field's `name` parameter. Validation state variables are also set (e.g. `k_field_err_*`).

## Related Tags
- `form`
- `fieldset`
- `validate`