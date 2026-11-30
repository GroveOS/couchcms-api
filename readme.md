# CouchCMS API v0.9-beta
A development API for CouchCMS. It accepts token-authenticated JSON POST requests and returns JSON responses; form-encoded POSTs are also supported. The API is under development and is not ready for untrusted users or production traffic.


- - -


## Setup
First, you'll need to create a random string to serve as your API token for your project and add it to your `couch/config.php` file. Many password managers and online services can do this for you, or you can use the following command in your terminal to generate one:
```sh
# generate a random string
openssl rand -base64 32
```

Then, add it to your `couch/config.php` file:
```php
// couch/config.php
define( 'K_API_TOKEN', 'replace-with-a-unique-random-secret' );
```

Finally, the API uses the CouchCMS Routes and Data-bound Forms addons, so make sure they are available and activated in the site's `kfunctions.php`.
```php
// couch/addons/kfunctions.php
require_once( K_COUCH_DIR.'addons/routes/routes.php' );
require_once( K_COUCH_DIR.'addons/data-bound-form/data-bound-form.php' );
```

Place `api.php` in the site root. To register or update its Couch route cache, request it with both an authenticated super-admin session and the `X-Couch-API-Token` header. Use the new `v0.9-beta/` paths; earlier `v0/` paths are not supported by this release.


- - -


## Usage
All API reads and writes require an API token in the `X-Couch-API-Token` header. A Couch admin session alone does not authenticate API requests.

**IMP.** The API token gives anyone who has it access to your CouchCMS project data. Do not expose your API token to the public (such as in client-facing javascript). Send it over HTTPS in the `X-Couch-API-Token` header and avoid logging that header. JSON bodies must be objects no larger than 1 MiB.

Writes currently accept text, textarea, richtext, radio, checkbox, dropdown, datetime, experimental relation and external image URL fields, and limited repeatable fields; other field types are rejected pending support. Image URLs are stored without fetching by default. An opt-in `image_imports` request can copy one image from an HTTPS host listed in pipe-separated `K_API_IMAGE_FETCH_HOSTS` into the local image uploads directory; see the demo docs for limits and failure handling. External URLs cannot produce Couch thumbnails. Direct local image assignment and replacing existing local uploads remain blocked. Relation values use page IDs as strings or arrays of strings (maximum 100), with empty string or array to clear; preflight and persistence are not atomic. Repeatables containing only text and textarea cells accept an ordered JSON array; each row must include every cell as a string. The array replaces the region, `[]` clears it, and omission leaves it unchanged. Limit: 100 rows and 64 KiB per region. The API is under security review; do not expose it to untrusted users or production traffic.

The intended authorization baseline is a Couch administrator. Template discovery excludes hidden templates and templates above administrator access level; ID requests and list candidates are checked against Couch's inherited page/folder access level. Each list request scans at most 1,000 candidate IDs. When `hasMore` is true, use `nextOffset` as the next offset, including after an empty page; a full scan can conservatively cause one extra request. Exact total counts are not returned. Stable ordering under ties and field/action permissions are not yet fully established. Token authentication does not create a Couch admin user. Do not rely on the API as a complete admin-permission boundary.

Deleting a page with drafts is rejected. Gallery record deletion is temporarily blocked because Couch can unlink associated files; shared-asset safety and concurrent draft creation still require review.

For reverse-relation fields, delete requests default to keeping related records. A caller can specify a JSON property such as `"reverse_relations":{"gallery":"keep"}`; Couch may remove the links to the deleted parent. The `delete` policy is recognized but rejected with HTTP 409 until safe cascading deletion is implemented. Invalid policies are rejected.


- - -


## API routes
- **v0.9-beta/index/** (API overview)
- **v0.9-beta/templates/** (discover templates)
- **v0.9-beta/{:template}/** (list)
- **v0.9-beta/{:template}/doc/** (template documentation)
- **v0.9-beta/{:template}/create/** (create)
- **v0.9-beta/{:template}/&id={:id}** (single record)
- **v0.9-beta/{:template}/edit/&id={:id}** (edit record)
- **v0.9-beta/{:template}/delete/&id={:id}** (delete record)


- - -


## Examples
See the demo documentation for a walkthrough. Reads and writes require the `X-Couch-API-Token` header.


### via Command Line
Set the token privately in your shell. `jq` formats the response.

```bash
API_URL="https://your-site.example/api.php"
# Set API_TOKEN privately before running this example.
curl -sS "$API_URL?q=v0.9-beta/templates/" \
  -H "X-Couch-API-Token: $API_TOKEN" \
  | jq
```


Never embed the API token in browser code; make authenticated requests from a trusted server-side client.

## Local development

See [AGENTS.md](AGENTS.md) for the local CouchCMS demo and template registration workflow. `dev/upload.sh` is an optional development helper for uploading a local image to DigitalOcean Spaces using credentials in an ignored `.env`. It creates public-readable objects; use unique paths and never commit credentials.
