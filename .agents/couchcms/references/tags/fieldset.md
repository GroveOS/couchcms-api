# Tag: fieldset

Groups related `<cms:field>` tags within a `<cms:form>`, rendering an HTML `<fieldset>` element. Purely a visual/structural grouping mechanism — does not affect form submission or validation logic.

## Syntax

``html
<cms:form>
  <cms:fieldset label='Personal Information'>
    <cms:field name='first_name' type='text' label='First Name' />
    <cms:field name='last_name' type='text' label='Last Name' />
  </cms:fieldset>

  <cms:fieldset label='Contact Details'>
    <cms:field name='email' type='text' label='Email' validator='email' />
    <cms:field name='phone' type='text' label='Phone' />
  </cms:fieldset>
</cms:form>
``

## Parameters

**label** — The legend text displayed at the top of the fieldset group.

## Variables Set
None.

## Related Tags
- `form`
- `field`