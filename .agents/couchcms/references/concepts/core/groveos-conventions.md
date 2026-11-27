# GroveOS Conventions

These are current GroveOS conventions when building with CouchCMS.

## Template Structure

- Use one routable `index.php` at document root (`routable='1'`).
- Define named routes in `public/index.php`. Match the route once with `<cms:match_route>`, then embed the view in `public/embed/routes/` whose filename matches the route name (for example, the `index` route embeds `routes/index.html`).
- Keep clonable CouchCMS templates and content models in `public/templates/`. The router queries these templates; it does not contain their content-model definitions.
- Prefer template inheritance (`<cms:extends>`, `<cms:block>`, `<cms:block_parent>`).

## Snippet Location

- `K_SNIPPETS_DIR` is typically set to `embed` in `couch/config.php`.
- Reusable snippets therefore live in `public/embed/`.
- Keep direct web access to snippet files blocked (`.htaccess` deny rule or nginx equivalent).

## Function Snippets

- Reusable Couch function snippets use `.func` extension.

## Project Shape (typical)

```text
public/
  couch/
  embed/
    routes/
      index.html
  templates/
  index.php
```
