# CouchCMS API

This project aims to provide a reusable HTTP API for CouchCMS sites, giving administrators, super administrators, or holders of a configured API token access to application resources across templates.

Treat authentication, authorization, and safe handling of site data as core requirements. Verify CouchCMS and addon behavior against the installed version before relying on undocumented internals. The configured API token is `K_API_TOKEN`.

## Local development access

During development, agents may access the configured CouchCMS site and use developer-provided super-admin credentials to perform necessary administrative tasks, including registering or updating templates by requesting their PHP files while authenticated. Source the local `.env` for `COUCH_URL`, `COUCH_USER`, `COUCH_PASS`, and `COUCH_EMAIL`, and use `curl` with a cookie jar under `.cookies/` to maintain the session. Both paths are Git-ignored and must remain local.

Source only a trusted `.env`; do not print, commit, or disclose credentials, tokens, or cookies. Confirm the target is the intended development site before performing administrative actions. Template registration does not replace manual validation.

## Local CouchCMS demo

`demo/` is reserved for a local development site. Run `bash demo/setup.sh` from the repository root to clone the [upstream repository](https://github.com/CouchCMS/CouchCMS), copy CouchCMS into `demo/couch/`, and copy sample images into its uploads directory without overwriting existing files. CouchCMS loads the tracked `demo/kfunctions.php` from the site root. The script refuses to run if CouchCMS is already installed there; it does not configure the database or import sample records.

To set up from scratch:

1. Run `bash demo/setup.sh` from the repository root. The demo templates, sample data, and `demo/kfunctions.php` are provided by this repository; the CouchCMS distribution and everything under `demo/couch/` are not.
2. Copy `demo/couch/config.example.php` to `demo/couch/config.php` if no configuration exists. Configure an approved development MySQL/MariaDB database and serve `demo/` with PHP. Never overwrite existing configuration or database contents.
3. Set `COUCH_URL`, `COUCH_USER`, `COUCH_PASS`, and `COUCH_EMAIL` in the ignored `.env`. Confirm the URL targets the intended development site. If CouchCMS is not installed, use its installer and those credentials to create the initial super admin; do not reinstall an existing site.
4. Log in as super admin using `curl` and an ignored `.cookies/` cookie jar. Request `index.php`, `posts.php`, `images.php`, and `settings.php` to register their templates. See [local admin and template registration](.agents/couchcms/references/concepts/core/local-admin-and-template-registration.md).
5. For a requested demo seed, follow [`demo/sample-data/README.md`](demo/sample-data/README.md): populate `index.json` and `settings.json`, then create posts from `posts.json` and gallery images from `images.json` using the authenticated admin forms. The tracked PHP templates define the editable fields; do not recreate or alter those definitions based on fixture data. Inspect actual forms, resolve image relationships by post slug, preserve existing content, and avoid duplicates. Fixtures are not imported automatically.

The settings logo and favicon are filenames in `demo/sample-data/images/`, copied by the setup script into `demo/couch/uploads/image/`. When seeding their fields, construct their URLs from `COUCH_URL` and that uploads path rather than using machine-specific fixture URLs.

After copying or changing `demo/api.php`, refresh its cached routes by requesting the API with the super-admin session and the configured `K_API_TOKEN` in the `X-Couch-API-Token` header. Keep the token and cookie jar local. The experimental API routes use the `v0.9-beta/` prefix.

This admin-form approach is temporary: once the API supports reliable reads and writes, prefer the API for seeding. Never put credentials, tokens, cookies, or `demo/couch/config.php` in tracked files. Human validation remains necessary.

For demo clonable templates, include `<cms:config_list_view exclude='default' searchable='1' />` and a `<cms:config_form_view>` containing `<cms:field 'k_page_name' label='Slug' group='_advanced_settings_' order='99' />`. After registering a new clonable template, inspect its automatically created page and, if it is still a disposable default page, set its slug to `default` and its status to unpublished. The list exclusion only hides that slug in the admin list; unpublishing is needed to keep it out of normal published results. Do not rename or unpublish an existing page containing user content.

## References
- Local CouchCMS reference: [`.agents/couchcms`](.agents/couchcms/SKILL.md)
- Official documentation: <https://docs.couchcms.com/>
- Community-driven documentation, including advanced topics from forum discussions: <https://simonwpt.github.io/CouchDocs/>
- Community discussions and advanced use cases: <https://www.couchcms.com/forum/>
