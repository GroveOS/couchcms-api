# CouchCMS Admin Panel Layout with Bootstrap Grid

A developer tutorial and reference for arranging CouchCMS admin form fields into responsive rows and columns using the **Bootstrap Grid in Admin Panel** add-on.

**Primary source:** [CouchCMS forum — ADDON: Bootstrap grid in admin panel](https://www.couchcms.com/forum/viewtopic.php?f=8&t=11023) (original post by KK, August 3, 2017).

> **Scope:** This add-on changes the **layout of editable fields in the CouchCMS admin interface**. It does not install a full Bootstrap-based admin theme, redesign navigation, or automatically style the public website. This guide documents the original add-on's behavior and includes suggested patterns, not a claim that every modern CouchCMS version has been tested.

## 1. What it does

Normally CouchCMS places each editable field on its own line. The add-on introduces a new editable region of `type='row'`, allowing you to nest other editable fields and lay them out in columns using Bootstrap-style grid classes.

Example use cases:

- Latitude and longitude side by side
- First name, last name, and phone number on one line
- Button text next to button URL
- Several related image fields alongside each other
- Rows organized inside a collapsible or labeled `group`

The implementation uses Bootstrap's **12-column grid conventions**, with classes such as `col-xs-2`, `col-xs-4`, and `col-md-6`. These are **Bootstrap 3-era names** used by the add-on, not the Bootstrap 5 class scheme.

## 2. Installation

1. Download the `addons.zip` attachment from the [first forum post](https://www.couchcms.com/forum/viewtopic.php?f=8&t=11023). It is the original add-on distribution.
2. Extract the archive and locate the `bootstrap-grid` directory.
3. Copy that entire directory into `couch/addons/`.
4. Open `couch/addons/kfunctions.php`. If it does not exist, copy or rename `couch/addons/kfunctions.example.php` to `kfunctions.php` (preserving any other existing customizations).
5. Add this PHP line to `kfunctions.php`:

```php
require_once( K_COUCH_DIR.'addons/bootstrap-grid/bootstrap-grid.php' );
```

Expected structure:

```text
couch/
└── addons/
    ├── kfunctions.php
    └── bootstrap-grid/
        ├── bootstrap-grid.php
        └── theme/
            ├── form_row_row.html
            └── grid12.css
```

The `bootstrap-grid` directory should come from the archive; don't assume the files have been installed merely because the `require_once` line exists.

**Important:** The add-on supplies its own grid stylesheet (`grid12.css`). Installing the entire Bootstrap CSS/JS framework separately is **not** part of the documented setup and could introduce unwanted admin styling conflicts.

## 3. Minimal example: two fields in one row

Place the following inside a CouchCMS template definition where you normally declare editable regions:

```html
<cms:editable name='coordinates_row' type='row' order='1'>
    <cms:editable name='longitude' label='Longitude' type='text' class='col-xs-2' />
    <cms:editable name='latitude' label='Latitude' type='text' class='col-xs-2' />
</cms:editable>
```

In the admin form, the child fields appear on the same row. Here:

- `type='row'` is the **new field type** supplied by the add-on.
- `name='coordinates_row'` is the unique name of this container.
- `order='1'` determines its position relative to other admin fields.
- `class='col-xs-2'` applies a grid width to each child field.

The example follows the original forum post. In a 12-column grid, `col-xs-2` means two grid columns (about 16.7% of the total width). It **does not** mean half-width. For two equal half-width fields, prefer `col-xs-6` on each, assuming the layout has adequate space.

## 4. Grid class reference

| Class | Nominal width | Intended use |
| --- | ---: | --- |
| `col-xs-12` | 12/12 (100%) | Full-width field |
| `col-xs-6` | 6/12 (50%) | Two equal fields in a row |
| `col-xs-4` | 4/12 (33.3%) | Three equal fields in a row |
| `col-xs-3` | 3/12 (25%) | Four equal fields in a row |
| `col-xs-2` | 2/12 (16.7%) | Compact field |
| `col-md-6` | 6/12 at medium sizes | Medium-screen half-width field |

Because the original implementation uses Bootstrap-style responsive classes, you may combine them, for example `class='col-xs-12 col-md-6'`, **provided the add-on's bundled stylesheet supports those class definitions**. Verify the actual available breakpoints and responsive behavior in `couch/addons/bootstrap-grid/theme/grid12.css` rather than assuming it is identical to a complete Bootstrap distribution.

**Guideline:** Child column widths should generally sum to **12 or fewer per row**. A total above 12 may wrap to a new line. A total below 12 leaves unused space.

## 5. Practical admin form examples

### Two evenly sized fields

```html
<cms:editable name='row_person' type='row' order='1'>
    <cms:editable name='first_name' label='First Name' type='text' class='col-xs-6' />
    <cms:editable name='last_name' label='Last Name' type='text' class='col-xs-6' />
</cms:editable>
```

### Three evenly sized fields

```html
<cms:editable name='row_contact' type='row' order='2'>
    <cms:editable name='contact_name' label='Name' type='text' class='col-xs-4' />
    <cms:editable name='contact_email' label='Email' type='text' class='col-xs-4' />
    <cms:editable name='contact_phone' label='Phone' type='text' class='col-xs-4' />
</cms:editable>
```

### Mixed widths: compact label and longer URL

```html
<cms:editable name='row_button' type='row' order='3'>
    <cms:editable name='button_text' label='Button Text' type='text' class='col-xs-4' />
    <cms:editable name='button_url' label='Button URL' type='text' class='col-xs-8' />
</cms:editable>
```

### Rows nested inside a group

The forum specifically demonstrates combining the new `row` region with an existing CouchCMS `group` region:

```html
<cms:editable name='group_location' label='Location' type='group'>
    <cms:editable name='row_coordinates' type='row' order='1'>
        <cms:editable name='longitude' label='Longitude' type='text' class='col-xs-6' />
        <cms:editable name='latitude' label='Latitude' type='text' class='col-xs-6' />
    </cms:editable>

    <cms:editable name='row_directions' type='row' order='2'>
        <cms:editable name='directions' label='Directions' type='text' class='col-xs-12' />
    </cms:editable>
</cms:editable>
```

This is a useful pattern for grouping logically related information without writing custom admin forms.

### A minimal complete CouchCMS template

For a site-root file such as `contact.php`:

```php
<?php require_once('couch/cms.php'); ?>

<cms:template title='Contact Details'>
    <cms:editable name='row_person' type='row' order='1'>
        <cms:editable name='first_name' label='First Name' type='text' class='col-xs-6' />
        <cms:editable name='last_name' label='Last Name' type='text' class='col-xs-6' />
    </cms:editable>

    <cms:editable name='row_reach' type='row' order='2'>
        <cms:editable name='contact_email' label='Email' type='text' class='col-xs-6' />
        <cms:editable name='contact_phone' label='Phone' type='text' class='col-xs-6' />
    </cms:editable>
</cms:template>

<h1><cms:show first_name /> <cms:show last_name /></h1>
<p><cms:show contact_email /></p>
<p><cms:show contact_phone /></p>

<?php COUCH::invoke(); ?>
```

This illustrates the distinction between **admin layout** and **frontend output**: the `row` containers organize the editing form; the child editable values remain accessible via normal CouchCMS tags.

After adding or modifying editable region definitions, visit the template page while logged in as a CouchCMS super-admin to register/update its definitions, then inspect the admin editing form.

## 6. How to show row labels and descriptions

You can pass the usual `label` and `desc` attributes to a `type='row'` region:

```html
<cms:editable
    name='row_emergency_contact'
    type='row'
    label='Emergency Contact'
    desc='Provide at least one contact method.'
>
    <cms:editable name='emergency_name' label='Name' type='text' class='col-xs-6' />
    <cms:editable name='emergency_phone' label='Phone' type='text' class='col-xs-6' />
</cms:editable>
```

However, **the add-on's default row-rendering snippet ignores the row's label and description**. This is deliberate default presentation behavior, not proof that the attributes are unsupported.

The forum author explains that the display can be customized by overriding the renderer:

1. Inspect `couch/addons/bootstrap-grid/theme/form_row_row.html`.
2. Copy that snippet into your active CouchCMS admin theme override directory (the forum example uses `couch/theme/sample/`).
3. Edit the copied snippet rather than directly changing the vendor/add-on file.
4. Render `k_field_label` and, if desired, `k_field_desc` above the child form fields.

**Illustrative renderer logic** (adapted from the forum explanation; verify the correct active theme and snippet context before replacing your file):

```html
<cms:if k_field_no_wrapper>
    <cms:show k_field_content />
<cms:else />
    <div id="<cms:show k_field_input_id />"
         class="row k_<cms:show k_field_type /> <cms:show k_field_class />"
         <cms:if k_field_hidden>style="display:none;"</cms:if>>

        <cms:if k_field_label != k_field_name>
            <h3><cms:show k_field_label /></h3>
        </cms:if>

        <cms:admin_form_fields childof=k_field_name depth='1'>
            <cms:render 'form_row' />
        </cms:admin_form_fields>
    </div>
</cms:if>

<cms:if k_add_js_for_field_row>
    <cms:admin_load_css "<cms:show k_admin_link />addons/bootstrap-grid/theme/grid12.css" />
</cms:if>
```

The label condition keeps the display cleaner if no custom label has been supplied. For a description, use `k_field_desc` in the same template context and test its display. The author suggests temporarily inserting `<cms:dump_all />` during local development to inspect available variables; remove diagnostic output afterward.

**Customization caution:** Preserve the existing CSS loader logic, field wrappers, nested field rendering, and any behavior in your installed version's original snippet. The example above is a reference, not a blanket instruction to replace newer code verbatim.

## 7. Troubleshooting

### Fields appear in the HTML but are not arranged in columns

**Likely cause:** The grid stylesheet did not load.

An early add-on release had a condition in `form_row_row.html` that mistakenly checked for `group` rather than `row`, preventing `grid12.css` from loading in some circumstances. The author acknowledged the bug, updated the original attachment, and a user confirmed the revised download worked.

**Fix:** Re-download the current attachment linked in the original forum post, reinstall/update the add-on, then reload the admin interface. Do **not** use the old workaround of moving the CSS-loading tag outside its conditional unless you are deliberately debugging a version-specific problem.

Check in browser developer tools that this URL resolves successfully (adjusting for the actual admin URL):

```text
/couch/addons/bootstrap-grid/theme/grid12.css
```

### A `row` exists, but its title or help text does not display

**Cause:** The default `form_row_row.html` template does not display `label` and `desc` for rows.

**Fix:** Use an admin-theme snippet override as described in Section 6.

### Rows overflow or wrap unexpectedly

- Review the sum of grid column widths (12-column system).
- Check whether narrow viewports make text fields unusably small.
- Prefer full-width fields for long textareas and rich-text inputs.
- Inspect which responsive classes actually exist in `grid12.css`.
- Avoid mixing incompatible Bootstrap versions or globally adding another Bootstrap stylesheet to the Couch admin.

### Error requiring `bootstrap-grid.php`

Confirm the file exists at `couch/addons/bootstrap-grid/bootstrap-grid.php` and that `kfunctions.php` contains the correct relative path, once only.

### Changes do not show in the admin

Ensure the editable definitions are in a valid CouchCMS template, visit the modified template as super-admin to register changes, then revisit the admin editing form.

## 8. Best practices for developers and coding agents

1. **Keep admin layout declarative.** Use CouchCMS `cms:editable` declarations and the `row` add-on before introducing custom admin JavaScript.
2. **Use semantic region names.** Prefer `row_contact_details` over generic names like `row1`.
3. **Keep a consistent field hierarchy.** Use `group` for conceptual sections, `row` for horizontal layout, and child editables for the actual values.
4. **Use sensible widths.** Make short values compact, while long URLs, textarea fields, and file selectors get more room.
5. **Treat the grid as an admin concern only.** Do not use row-container markup as a substitute for your public-facing page templates.
6. **Keep add-on changes upgradeable.** Preserve the source add-on and implement display customization through supported theme overrides wherever possible.
7. **Test nested editable features.** If combining rows with mosaics, repeatable fields, or specialized editable types, verify the admin rendering and save behavior in the installed CouchCMS version.
8. **Do not silently import modern Bootstrap assumptions.** The add-on was written in the Bootstrap 3 era; examine its actual bundled grid CSS.
9. **Test in a staging environment** before applying admin customization to an active client installation.

## 9. Quick-reference snippet

```html
<!-- Conceptual section -->
<cms:editable name='grp_profile' label='Profile' type='group'>

    <!-- Two columns -->
    <cms:editable name='row_names' type='row' order='1'>
        <cms:editable name='first_name' label='First Name' type='text' class='col-xs-6' />
        <cms:editable name='last_name' label='Last Name' type='text' class='col-xs-6' />
    </cms:editable>

    <!-- Three columns -->
    <cms:editable name='row_contacts' type='row' order='2'>
        <cms:editable name='email' label='Email' type='text' class='col-xs-4' />
        <cms:editable name='phone' label='Phone' type='text' class='col-xs-4' />
        <cms:editable name='city' label='City' type='text' class='col-xs-4' />
    </cms:editable>

</cms:editable>
```

## 10. Source notes and limitations

- **Primary forum thread:** [ADDON: Bootstrap grid in admin panel](https://www.couchcms.com/forum/viewtopic.php?f=8&t=11023). The first page contains the add-on download, installation, examples, confirmed early stylesheet bug, and guidance for rendering row labels.
- **Related demonstration:** [CouchCMS v2.3 PageBuilder tutorial](https://www.couchcms.com/forum/viewtopic.php?f=5&t=13148), which also uses the Bootstrap grid add-on to organize admin fields.
- **Related customization:** [CouchCMS v2 admin theming / form customization](https://www.couchcms.com/forum/viewtopic.php?f=5&t=10241).
- The original forum discussion spans **three pages**. This document is based on the accessible first page and corroborating example references; the remaining pages could not be retrieved during preparation. It does not claim to cover every later comment.
- The add-on's source archive was identified in the forum but **not downloaded or executed** for this guide. File paths and documented behavior were checked against the forum instructions; exact compatibility with your installed CouchCMS/PHP version should be tested locally.

---

**In one sentence:** Install the `bootstrap-grid` add-on, load it through `kfunctions.php`, then place related `<cms:editable>` fields inside `type='row'` containers and give the children `col-xs-*` (or supported responsive) classes.
