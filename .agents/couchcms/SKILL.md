---
name: couchcms
description: CouchCMS is a free, open-source PHP CMS that turns any HTML/CSS template into a manageable site by adding XML-style `<cms:*>` tags. Use when working with PHP templates that include `couch/cms.php`, when defining editable regions, when looping over cloned pages, when building blog/listing/detail pages, when wiring up forms, comments, search, navigation, repeatable fields, or template inheritance with `<cms:extends>`, `<cms:block>`, and `<cms:block_parent>` (the CouchCMS equivalent of Twig/Symfony/Laravel-style block inheritance). Also use when troubleshooting `<cms:template>`, `<cms:editable>`, `<cms:pages>`, `<cms:if>`, `<cms:show>`, etc.
license: CPAL 1.0 (CouchCMS Public License) / commercial license available
metadata:
	author: CouchCMS
	version: "2.4"
	homepage: https://www.couchcms.com
	docs: https://docs.couchcms.com
compatibility: PHP 5.3+ (works on PHP 7.x and 8.x with the maintained 2.x branch). Requires MySQL/MariaDB. Apache with mod_rewrite recommended for pretty URLs; works on nginx with equivalent rewrites.
allowed-tools: Read
---

# CouchCMS

CouchCMS is a tag-driven CMS for PHP templates. This file is now an index into focused reference pages under `references/`.

## GroveOS Development Policy

- Build CouchCMS behavior with clear, human-readable `<cms:*>` tags. Prefer the native CouchCMS vocabulary over raw PHP implementation.
- Use raw PHP only when it is essential and cannot be expressed clearly with CouchCMS tags. Keep any such code minimal, readable, and isolated in `public/couch/addons/kfunctions.php`; do not embed application logic in templates. Owner-approved exception: the OpenAI and Jev reusable function snippets may use `<cms:php>` for their server-side API calls, and the Super Admin-only debug route may use it for request metadata and response headers.
- Do not create or run automated, integration, end-to-end, or other agent-run tests for CouchCMS work. Developers perform any manual human testing; report work as awaiting that validation unless they explicitly confirm it.

## Start Here

- [Core mental model](references/concepts/core/mental-model.md)
- [Bootstrapping templates](references/concepts/core/bootstrapping-templates.md)
- [Clonable templates and pages](references/concepts/core/clonable-templates-and-pages.md)
- [GroveOS conventions](references/concepts/core/groveos-conventions.md)
- [Local admin and template registration](references/concepts/core/local-admin-and-template-registration.md)
- [Inspecting Couch context safely](references/concepts/core/context-inspection.md)

## Advanced Concepts

- [Template inheritance](references/concepts/advanced/template-inheritance.md)
- [Custom routes](references/concepts/advanced/custom-routes.md)
- [Reusable functions](references/concepts/advanced/reusable-functions.md)
- [API and addon patterns observed in this repository](references/concepts/advanced/api-and-addon-patterns.md)

## Tag References

- [All tags index (brief + deep links)](references/tags/index.md)

## External Resources

- Official site: <https://www.couchcms.com>
- Docs: <https://docs.couchcms.com>
- Community-driven CouchDocs, covering advanced topics discussed in the forum: <https://simonwpt.github.io/CouchDocs/>
- Forum (primary support channel): <https://www.couchcms.com/forum/>
- GitHub mirror: <https://github.com/CouchCMS/CouchCMS>
