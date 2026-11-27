# CouchCMS Custom Routes

> Source: https://www.couchcms.com/docs/custom-routes/

## Overview

CouchCMS ships with built-in views (`page-view`, `list-view`, `home-view`, `folder-view`, `archive-view`) triggered by fixed URL patterns. For application-type sites (user-generated content, edit/delete flows, etc.) these fixed patterns are not enough.

The **Routes addon** lets you define your own URL patterns ("routes") for any routable template, replacing Couch's default URL-matching logic with your own.

---

## Activation

Add the following line to `couch/addons/kfunctions.php` (rename from `kfunctions.example.php` if needed):

```php
require_once( K_COUCH_DIR.'addons/routes/routes.php' );
```

---

## Making a Template Routable

Two changes to the standard template boilerplate:

```php
<?php require_once( 'couch/cms.php' ); ?>
<cms:template clonable='1' routable='1'>
    <!-- route definitions go here -->
</cms:template>

<cms:match_route debug='1' is_404='1' />

<!-- view implementation -->
<cms:if k_matched_route='list_view'>
    ...
<cms:else_if k_matched_route='create_view' />
    ...
</cms:if>

<?php COUCH::invoke( K_IGNORE_CONTEXT ); ?>
```

| Change | Effect |
|---|---|
| `routable='1'` on `<cms:template>` | Attaches the routes addon to this template |
| `K_IGNORE_CONTEXT` in `COUCH::invoke()` | Disables Couch's default URL-to-view matching; all URLs will report as `home-view` internally (which is fine — you're not using that) |

---

## Defining Routes

Routes are defined with `<cms:route>` tags inside the `<cms:template>` block.

```php
<cms:template clonable='1' routable='1'>
    <cms:route name='list_view'   path='' />
    <cms:route name='create_view' path='create' />
    <cms:route name='edit_view'   path='{:id}/edit' />
</cms:template>
```

### Path Patterns

- **Literal segments**: `path='create'` matches `.../test/create`
- **Placeholder segments**: `path='{:id}/edit'` matches `.../test/41/edit`, `.../test/22/edit`, etc.
- **Multiple placeholders**: `path='{:name}/edit/{:type}.html'`
- **Empty path**: `path=''` matches the bare template URL (`.../test/` or `.../test.php`)

### Without prettyURLs

The `path` value maps to the `q` querystring parameter:
- `path='create'` → `test.php?q=create`
- `path='{:id}/edit'` → `test.php?q=41/edit`

---

## Matching Routes

The `<cms:match_route>` tag (placed in the template body, after `<cms:template>`) examines the incoming URL and sets variables:

| Variable | Value |
|---|---|
| `k_matched_route` | Name of the matched route, or blank if none matched |
| `rt_<placeholder>` | Value of each URL placeholder (e.g. `rt_id`, `rt_page_name`) |

```php
<cms:match_route debug='1' is_404='1' />
```

| Attribute | Purpose |
|---|---|
| `debug='1'` | Outputs match processing steps — useful during development |
| `is_404='1'` | Returns HTTP 404 if no route matches (honoured only when `debug='0'`) |

---

## Validators

Validators constrain what values a placeholder may hold **before** the route is considered matched. A failed validator causes the route to be skipped (the next defined route is then tried).

```php
<cms:route name='edit_view' path='{:id}/edit'>
    <cms:route_validators
        id='non_zero_integer'
    />
</cms:route>
```

Multiple validators on one placeholder use `|`:

```php
<cms:route_validators
    folder_name='title_ready | min_len=3 | max_len=32'
    page_id='non_zero_integer'
/>
```

### Available Validators

| Validator | Description |
|---|---|
| `min_len` | Minimum string length |
| `max_len` | Maximum string length |
| `exact_len` | Exact string length |
| `alpha` | Alphabetic characters only |
| `alpha_num` | Alphanumeric only |
| `integer` | Any integer |
| `non_negative_integer` | Integer >= 0 |
| `non_zero_integer` | Integer > 0 |
| `decimal` | Any decimal number |
| `non_negative_decimal` | Decimal >= 0 |
| `non_zero_decimal` | Decimal > 0 |
| `email` | Valid email address |
| `title_ready` | Valid page slug/name characters |

Custom PHP validators are also supported.

---

## Constraints

Constraints let you directly specify a **regex pattern** for a placeholder, which is merged into the internally generated route regex. Use when built-in validators are insufficient.

```php
<cms:route name='edit_view' path='{:id}/edit'>
    <cms:route_constraints
        id='(\d+)'
    />
</cms:route>
```

You can use validators and constraints together on the same route:

```php
<cms:route name='page_view' path='{:page_name}{:format}'>
    <cms:route_constraints
        format='(\.html)'
    />
    <cms:route_validators
        page_name='title_ready'
    />
</cms:route>
```

> The `.html` suffix cannot be placed literally in `path` because `.` in a generated regex means "any character" — use `<cms:route_constraints>` instead.

---

## Filters

Validators and constraints can't check database state (e.g. "does this page actually exist?"). **Filters** are Couch snippets that run **after** a route is matched and can perform arbitrary checks, terminate the page, or redirect.

### Setup

1. Create `couch/snippets/filters/` (the `filters` subfolder name is required).
2. Create a filter snippet, e.g. `filters/page_exists.html`.
3. Reference the filter on a route:

```php
<cms:route name='edit_view' path='{:id}/edit' filters='page_exists'>
    <cms:route_validators id='non_zero_integer' />
</cms:route>
```

### Filter Behaviour

- Filters run **after** the route is selected (validators already passed).
- If a filter outputs **anything** (non-whitespace), `<cms:match_route>` treats it as an error, shows that output, and terminates the page.
- If a filter remains **silent**, execution continues normally ("no news is good news").
- Unlike validators, a failed filter does **not** cause the next route to be tried — the page is terminated immediately.

### Filter Examples

Check page exists by ID:
```html
<cms:if "<cms:not "<cms:page_exists id=rt_id masterpage=k_template_name />" />" >
    <cms:abort is_404='1' />
</cms:if>
```

Enforce authenticated access (redirect to login if not logged in):
```html
<cms:if k_logged_out >
    <cms:redirect k_login_link />
</cms:if>
```

### Chaining Filters

Use `|` to apply multiple filters in sequence:

```php
<cms:route name='edit_view' path='{:id}/edit'
    filters='authenticated | page_exists | is_owner'>
    <cms:route_validators id='non_zero_integer' />
</cms:route>
```

- Filters are called **in order**. If one fails, subsequent filters are not called.
- Each filter can assume all prior filters in the chain have already passed.

### Passing Arguments to Filters

```php
filters='page_exists=foo, bar'
```

Inside the filter snippet, arguments are available as `arg_1`, `arg_2`, etc. `arg_count` holds the total count:

```html
<!-- filters/page_exists.html -->
<cms:if arg_1='name'>
    <cms:if "<cms:not "<cms:page_exists name=rt_page_name masterpage=k_template_name />" />" >
        <cms:abort is_404='1' />
    </cms:if>
<cms:else />
    <cms:if "<cms:not "<cms:page_exists id=rt_id masterpage=k_template_name />" />" >
        <cms:abort is_404='1' />
    </cms:if>
</cms:if>
```

---

## Generating Route URLs

With custom routes active, `k_page_link` and `<cms:link>` no longer apply. Use `<cms:route_link>` instead:

```php
<!-- From within the same template -->
<cms:route_link 'edit_view' rt_id='41' />

<!-- From a different template -->
<cms:route_link 'edit_view' masterpage='test.php' rt_id='41' />
```

Supply `rt_<placeholder>` parameters matching the placeholders in the route's `path`:

```php
<!-- path='{:page_name}{:format}' -->
<cms:route_link 'page_view' rt_page_name=k_page_name rt_format='.html' />
```

---

## Full Example

```php
<?php require_once( 'couch/cms.php' ); ?>
<cms:template clonable='1' routable='1'>

    <cms:route name='list_view' path='' />

    <cms:route name='create_view' path='create' />

    <cms:route name='edit_view' path='{:id}/edit' filters='page_exists'>
        <cms:route_validators id='non_zero_integer' />
    </cms:route>

    <cms:route name='page_view' path='{:page_name}{:format}' filters='page_exists=name'>
        <cms:route_constraints format='(\.html)' />
        <cms:route_validators  page_name='title_ready' />
    </cms:route>

</cms:template>

<cms:match_route debug='0' is_404='1' />

<cms:if k_matched_route='list_view'>
    <cms:pages>
        <a href="<cms:route_link 'page_view' rt_page_name=k_page_name rt_format='.html' />">
            <cms:show k_page_title />
        </a>
        <a href="<cms:route_link 'edit_view' masterpage=k_template_name rt_id=k_page_id />">
            [EDIT]
        </a>
    </cms:pages>

<cms:else_if k_matched_route='create_view' />
    <!-- create view content -->

<cms:else_if k_matched_route='edit_view' />
    Page ID to edit: <cms:show rt_id />

<cms:else_if k_matched_route='page_view' />
    Page name: <cms:show rt_page_name />

</cms:if>

<?php COUCH::invoke( K_IGNORE_CONTEXT ); ?>
```

---

## Key Differences: Validators vs Constraints vs Filters

| Mechanism | When it runs | On failure |
|---|---|---|
| `<cms:route_validators>` | Before route is matched | Route is skipped; next route is tried |
| `<cms:route_constraints>` | Before route is matched (regex level) | Route is skipped; next route is tried |
| Filters (`filters=`) | After route is matched | Page is terminated immediately |

---

## Related Tags

- [`<cms:route>`](../../tags/route.md)
- [`<cms:match_route>`](../../tags/match_route.md)
- [`<cms:route_validators>`](../../tags/route_validators.md)
- [`<cms:route_constraints>`](../../tags/route_constraints.md)
- [`<cms:route_link>`](../../tags/route_link.md)
