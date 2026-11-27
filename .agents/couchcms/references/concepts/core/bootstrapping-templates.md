# Bootstrapping Templates

Every Couch template starts the same way: load Couch at the top, invoke Couch at the bottom.

```php
<?php require_once('couch/cms.php'); ?>
<cms:template title='My Page'>
    <cms:editable name='my_title' label='My Title' type='text' />
</cms:template>

<!doctype html>
<html>
<head>
    <title><cms:show my_title /></title>
</head>
<body>
    <h1><cms:show my_title /></h1>
</body>
</html>
<?php COUCH::invoke(); ?>
```

## Registration

A template becomes registered when a logged in super admin visits that PHP file while logged in. After that, its editable regions appear in the admin panel. Upon changes within the `<cms:template>` tag, the template must be re-registered for the admin panel and underlying database to update.

## Required Rules

- `require_once('couch/cms.php')` must be at the top of the template.
- `COUCH::invoke()` must be the last executable statement in the file.

## Common Gotchas

- `<cms:show>` is self-closing (`/>`).
- Variable names are unquoted (`<cms:show my_earlier_number />`, `<cms:set increment=my_earlier_number />`), string literals are quoted (`<cms:show '7' />`, `<cms:set increment='7' />`).
