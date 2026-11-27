# CouchCMS Template Inheritance (block/extends)

## Overview
CouchCMS v2.0+ supports **snippet inheritance** via `<cms:extends>`, `<cms:block>`, and `<cms:block_parent>`. If you know Twig, Symfony, or Laravel blocks, this is the same mental model: a child snippet extends a parent snippet, replaces named blocks, and can still pull in the parent's original block content when needed.

In CouchCMS terms, this is **snippet inheritance**, not template inheritance. The actual `.php` template embeds the child snippet, and the child snippet extends the parent snippet.

---

## Core Tags

| Tag | Role |
|-----|------|
| `<cms:block 'name'>...</cms:block>` | Defines a named placeholder in a parent snippet (or overrides one in a child) |
| `<cms:extends 'parent.html' />` | Declares a snippet as a child that inherits from the named parent snippet |
| `<cms:block_parent />` | Inside a child block — injects the parent block's original content |

---

## Rules

1. **`<cms:extends>` must be the very first line** in the child snippet.
2. **Only `<cms:block>` tags are valid at the top level** of a child snippet. Other top-level markup is ignored.
3. Both parent and child must be **snippets** (files in the snippets folder), not directly-invoked `.php` templates.
4. **The template embeds the child snippet**, and the child snippet extends the parent automatically.
5. Child blocks **replace** matching parent blocks; unmatched parent blocks keep their own content.
6. Use `<cms:block_parent />` to keep the parent block's original markup and augment it.
7. Inheritance chains can continue indefinitely: `child -> section -> base`.

---

## Minimal Two-Level Example

**`snippets/base.html`** (parent)
``html
<!DOCTYPE html>
<html>
  <head>
    <cms:block 'head'>
      <link rel="stylesheet" href="style.css" />
      <title><cms:block 'title'></cms:block> - My Site</title>
    </cms:block>
  </head>
  <body>
    <div id="content"><cms:block 'content'></cms:block></div>
    <div id="footer">
      <cms:block 'footer'>&copy; 2024</cms:block>
    </div>
  </body>
</html>
``

**`snippets/child.html`** (child)
``html
<cms:extends 'base.html' />

<cms:block 'title'>Index</cms:block>

<cms:block 'head'>
  <cms:block_parent />
  <style>.important { color: #336699; }</style>
</cms:block>

<cms:block 'content'>
  <h1>Index</h1>
  <p class="important">Welcome!</p>
</cms:block>
``

**`page.php`** (Couch template — embeds the child)
``php
<?php require_once('couch/cms.php'); ?>
<cms:template></cms:template>
<cms:embed 'child.html' />
<?php COUCH::invoke(); ?>
``

---

## Three-Level Inheritance (Recommended for Complex Sites)

``
base.html                  ← site-wide layout (title, stylesheets, body, javascripts blocks)
  └── blog/base.html       ← section layout (extends base, adds section chrome + content block)
        ├── blog/list.html ← list view (extends blog/base, fills content block)
        └── blog/page.html ← page view (extends blog/base, fills content block)
``

**`snippets/base.html`**
``html
<!DOCTYPE html>
<html>
  <head>
    <meta charset="UTF-8" />
    <title><cms:block 'title'>Welcome!</cms:block></title>
    <cms:block 'stylesheets'></cms:block>
  </head>
  <body>
    <cms:block 'body'></cms:block>
    <cms:block 'javascripts'></cms:block>
  </body>
</html>
``

**`snippets/blog/base.html`**
``html
<cms:extends 'base.html' />

<cms:block 'body'>
  <h1>Blog</h1>
  <cms:block 'content'></cms:block>
</cms:block>
``

**`snippets/blog/list.html`**
``html
<cms:extends 'blog/base.html' />

<cms:block 'content'>
  <cms:pages paginate='1' limit='10'>
    <h2><a href="<cms:show k_page_link />"><cms:show k_page_title /></a></h2>
    <p><cms:show content /></p>
    <cms:paginator />
  </cms:pages>
</cms:block>
``

**`snippets/blog/page.html`**
``html
<cms:extends 'blog/base.html' />

<cms:block 'content'>
  <h2><cms:show k_page_title /></h2>
  <p><cms:show content /></p>
  <a href="<cms:show k_template_link />">Back to listing</a>
</cms:block>
``

**`blog.php`** (template — picks the right view)
``php
<?php require_once('couch/cms.php'); ?>
<cms:template title='Blog' clonable='1'>
  <cms:editable name='content' label='Contents' type='richtext' />
</cms:template>
<cms:if k_is_page>
  <cms:embed 'blog/page.html' />
<cms:else />
  <cms:embed 'blog/list.html' />
</cms:if>
<?php COUCH::invoke(); ?>
``

---

## Recommended Folder Structure

``
couch/snippets/
  base.html
  blog/
    base.html
    list.html
    page.html
    archive.html
  products/
    base.html
    list.html
    page.html
  contact.html
``

---

## `<cms:block_parent />` — Extending Rather Than Replacing

Use inside a child block to **inherit + augment** the parent's block content:

``html
<cms:block 'head'>
  <cms:block_parent />             <!-- outputs parent's head content first -->
  <style>.extra { ... }</style>    <!-- then appends child-specific styles -->
</cms:block>
``

---

## When to Use

- Sites with multiple sections sharing a common chrome (header/footer/nav)
- Section-specific layouts that share a section wrapper but vary per view
- Any project where copy-pasting layout markup across snippets becomes painful
- Any place you'd normally reach for Twig-style `{% extends %}` / `{% block %}` inheritance

For simple sites, plain `<cms:embed>` chunking (header/footer snippets) is often sufficient. Reach for inheritance when layout complexity grows.
