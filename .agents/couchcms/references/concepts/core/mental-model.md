# CouchCMS Mental Model

CouchCMS works best when you keep three rules in mind:

1. Templates are PHP files that include `couch/cms.php` and end with `COUCH::invoke()`.
2. Templates are either non-clonable (single page) or clonable (many pages from one template).
3. Couch tags run server-side before HTML reaches the browser.

## What CouchCMS Really Does

CouchCMS is often introduced as "add tags to static HTML to get a CMS," but it is more than that. It gives you a content model (via editable regions), query and rendering primitives (via tags), and an admin interface generated from your template definitions.

## Data Model Note (EAV)

Under the hood, Couch stores editable region data in an Entity Attribute Value (EAV) style structure. You do not manage this directly. You define fields with tags such as `<cms:editable>`, and Couch handles all the complex SQL queries for persistence and retrieval under the hood, and all the developer has to do is remember what tags to invoke, such as `<cms:pages>`, `<cms:show>`, etc.

## Core Runtime Ideas

- `<cms:template>` defines template-level behavior.
- `<cms:editable>` defines content fields that appear in admin.
- Tags such as `<cms:pages>`, `<cms:folders>`, and `<cms:archives>` retrieve content.
- Tags such as `<cms:show>`, `<cms:if>`, and `<cms:set>` handle output and control flow.

For a minimal end-to-end file, see [bootstrapping-templates.md](bootstrapping-templates.md).
