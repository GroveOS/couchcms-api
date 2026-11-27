# `menu`

Generates a complete, ready-to-style HTML nested list (`<ul>`/`<li>`) representing the nested-pages tree of a template — the standard way to build site navigation in CouchCMS. Automatically marks the current page with a `current` class and its ancestors with an `active` class, enabling CSS dropdown menus with no extra scripting.

For full low-level control over the generated markup, use [nested_pages](nested_pages.md) instead (which `menu` uses internally).

See [Core Concepts — Nested Pages](https://simonwpt.github.io/CouchDocs/concepts/nested-pages-aka-menu-maker.html) for setup.

---

## Syntax

``html
<cms:menu masterpage='menu.php' />
``

---

## Parameters

### Content / filtering

| Parameter | Default | Description |
|-----------|---------|-------------|
| `masterpage` | current template | Template whose nested-pages tree forms the menu. Almost always set explicitly. |
| `depth` | `0` (unlimited) | Maximum nesting depth to render. `1` = top-level only. |
| `orderby` | admin panel order | Sort key: `name`, `title`, or `id`. |
| `order` | `asc` | Sort direction: `asc` or `desc`. |
| `exclude` | *(none)* | Comma-separated page names to hide (children excluded too). |
| `ignore_show_in_menu` | `0` | Set to `1` to include pages whose "Show in menu" checkbox is unchecked. |
| `root` | *(none)* | Show only this page and its descendants. |
| `childof` | *(none)* | Show only the children of this page (not the page itself). If both `root` and `childof` set, `root` wins. |

**Dynamic root/childof keywords** — pass special values to `root` or `childof` to create context-sensitive menus:

| Keyword | Meaning |
|---------|---------|
| `@1`, `@2`, … | The 1st, 2nd, … top-most ancestor of the current page. |
| `@current` | The current page itself. |
| `@current-1`, `@current-2`, … | The parent 1, 2, … levels above the current page. |

### HTML / styling

| Parameter | Default | Description |
|-----------|---------|-------------|
| `list_type` | `ul` | List element type: `ul` or `ol`. |
| `menu_id` | *(none)* | `id` attribute on the outermost list. |
| `menu_class` | *(none)* | Space-separated class(es) on the outermost list. |
| `first_class` | `first` | Class applied to the first `<li>` at each level. |
| `last_class` | `last` | Class applied to the last `<li>` at each level. |
| `selected_class` | `current` | Class applied to the `<li>` matching the current page. |
| `no_selected` | `0` | Set to `1` to disable the selected class entirely. |
| `active_trail_class` | `active` | Class applied to all ancestor `<li>` items of the current page. |
| `no_active_trail` | `0` | Set to `1` to disable active-trail marking. |

---

## Variables Set

This tag is self-closing and sets no variables of its own.

---

## Examples

### Basic site nav

``html
<cms:menu masterpage='menu.php' menu_id='nav' menu_class='sf-menu' />
``

### Top-level only

``html
<cms:menu masterpage='menu.php' depth='1' />
``

### Context-sensitive sidebar (children of the current top-level section)

``html
<cms:menu masterpage='menu.php' childof='@1' />
``

### Custom CSS classes

``html
<cms:menu masterpage='menu.php'
    menu_class='main-nav'
    selected_class='is-active'
    active_trail_class='is-open'
    first_class='nav-first'
    last_class='nav-last'
/>
``

---

## Related Tags

- [nested_pages](nested_pages.md) — low-level iterator used by `menu` internally; use when you need full markup control
- [nested_crumbs](nested_crumbs.md) — breadcrumb trail for nested-pages