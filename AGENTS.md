# CouchCMS API

This project aims to provide a reusable HTTP API for CouchCMS sites, giving administrators, super administrators, or holders of a configured API token access to application resources across templates.

Treat authentication, authorization, and safe handling of site data as core requirements. Verify CouchCMS and addon behavior against the installed version before relying on undocumented internals. The configured API token is `K_API_TOKEN`.

## Local development access

During development, agents may access the configured CouchCMS site and use developer-provided super-admin credentials to perform necessary administrative tasks, including registering or updating templates by requesting their PHP files while authenticated. Source the local `.env` for `COUCH_URL`, `COUCH_USER`, `COUCH_PASS`, and `COUCH_EMAIL`, and use `curl` with a cookie jar under `.cookies/` to maintain the session. Both paths are Git-ignored and must remain local.

Source only a trusted `.env`; do not print, commit, or disclose credentials, tokens, or cookies. Confirm the target is the intended development site before performing administrative actions. Template registration does not replace manual validation.

## Local CouchCMS demo

`demo/` is reserved for a local development site. To install CouchCMS there, clone the [upstream repository](https://github.com/CouchCMS/CouchCMS) into a new temporary directory and copy its `couch/` directory into `demo/couch/`. Do not overwrite an existing installation or its configuration:

```sh
test ! -e demo/couch || { echo "demo/couch already exists; stop and inspect it"; exit 1; }
clone_dir="$(mktemp -d)"
git clone https://github.com/CouchCMS/CouchCMS.git "$clone_dir/CouchCMS"
cp -R "$clone_dir/CouchCMS/couch" demo/couch
rm -rf "$clone_dir"
```

Run these commands from the repository root, and remove only the temporary directory created for this clone. Create a local `demo/index.php` that requires `couch/cms.php` and ends with `COUCH::invoke()`, then follow the upstream installation instructions to configure the database and run the site with a PHP-capable web server. Use a development database and super-admin credentials supplied through `.env`. `demo/couch/`, including its `config.php`, is Git-ignored; never commit its secrets. The existing `*.php` ignore rule also keeps the local demo template out of Git.

## References
- Local CouchCMS reference: [`.agents/couchcms`](.agents/couchcms/SKILL.md)
- Official documentation: <https://docs.couchcms.com/>
- Community-driven documentation, including advanced topics from forum discussions: <https://simonwpt.github.io/CouchDocs/>
- Community discussions and advanced use cases: <https://www.couchcms.com/forum/>
