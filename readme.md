# CouchCMS API · v1-alpha

Your CouchCMS content has places to go! This repository provides a reusable PHP API template for discovering registered CouchCMS templates and reading or managing their records over HTTP. It uses Couch's Routes and Data-bound Forms addons, accepts JSON for writes, and returns JSON responses.

The API is designed to work across templates rather than requiring a custom endpoint for each content type. The included [`demo/`](demo/) supplies example posts, gallery records, settings, and a [full walkthrough](demo/docs/index.php).

> **Experimental development software:** Authentication, permissions, error handling, addon compatibility, and file safety are still under review. Back up your data, use a disposable development site, and do **not** expose this API to untrusted users or production traffic.

## Get your API ready

1. Place [`api.php`](api.php) in your CouchCMS site's root.
2. Enable the Routes and Data-bound Forms addons in the site's `kfunctions.php`:

   ```php
   require_once( K_COUCH_DIR.'addons/routes/routes.php' );
   require_once( K_COUCH_DIR.'addons/data-bound-form/data-bound-form.php' );
   ```

3. Generate a unique secret (for example, with `openssl rand -base64 32`) and set it in `couch/config.php`:

   ```php
   define( 'K_API_TOKEN', 'replace-with-your-unique-random-secret' );
   ```

4. Register the API template and its cached routes by requesting `api.php` with **both** an authenticated Couch super-admin session and the `X-Couch-API-Token` header. Repeat this route-cache refresh after changing the API template.

For the local demo setup and admin registration workflow, see [AGENTS.md](AGENTS.md). Enable the addons needed by the site's fields, too—for example, the demo uses relation, repeatable, and mosaic fields.

## Let's make a request!

In a trusted terminal, set your site's API URL and enter its token when prompted. Your typing won't be displayed. The examples use `curl` and [`jq`](https://jqlang.org/download/) for readable JSON.

```bash
API_URL="https://your-site.example/api.php"
printf 'API token: ' >&2
read -rs API_TOKEN
printf '\n' >&2
```

Send the token in the `X-Couch-API-Token` header on **every** request, including reads. Use HTTPS, avoid logging the header, and never embed the token in browser code or commit it. A Couch admin session alone does not authenticate API requests.

### Meet your templates

A Couch *template* describes a kind of content; a *page* is a record of that kind. Ask the API what registered templates it can see:

```bash
curl -sS "$API_URL?q=v1-alpha/templates/" \
  -H "X-Couch-API-Token: $API_TOKEN" \
  | jq '[.data[] | {name, title, is_clonable, is_gallery}]'
```

Example output, shortened for the demo:

```json
[
  {"name": "posts.php", "title": "Posts", "is_clonable": "1", "is_gallery": "0"},
  {"name": "images.php", "title": "Images", "is_clonable": "1", "is_gallery": "1"}
]
```

There they are! Use the filename without `.php` as the route name. To see a template's fields and experimental capabilities, request `v1-alpha/posts/doc/`, replacing `posts` with your template's route.

### Fetch! Good API.

Let's bring back up to two posts:

```bash
curl -sS "$API_URL?q=v1-alpha/posts/&limit=2" \
  -H "X-Couch-API-Token: $API_TOKEN" \
  | jq '{data, hasMore, nextOffset}'
```

Example output (record fields shortened):

```json
{
  "data": [
    {
      "id": "123",
      "k_page_title": "Hello!",
      "fields": {"summary": "<p>Welcome to our site.</p>"}
    }
  ],
  "hasMore": false,
  "nextOffset": null
}
```

If `hasMore` is true, pass the returned `nextOffset` as the next request's `offset`. Don't simply add the limit: inaccessible candidates can be skipped. Results and examples vary by site.

### Make something!

On a **disposable development site**, choose a unique slug and create a post:

```bash
curl -sS "$API_URL?q=v1-alpha/posts/create/" \
  -H "X-Couch-API-Token: $API_TOKEN" \
  -H 'Content-Type: application/json' \
  -d '{"k_page_title":"My API experiment","k_page_name":"my-api-experiment","summary":"<p>Hello from the API!</p>"}' \
  | jq
```

Copy the returned `data.id` into `POST_ID`, then give the summary a little makeover:

```bash
POST_ID=123  # Replace with the disposable post's actual data.id.
curl -sS "$API_URL?q=v1-alpha/posts/edit/&id=$POST_ID" \
  -H "X-Couch-API-Token: $API_TOKEN" \
  -H 'Content-Type: application/json' \
  -d '{"summary":"<p>Now with an update.</p>"}' \
  | jq '.data.fields.summary'
```

Omitted custom fields stay unchanged. To delete the disposable post afterward, double-check its ID and POST `{}` to `v1-alpha/posts/delete/&id=...`. **Deletion is permanent.** Related records default to `keep`, but Couch can remove their links to the deleted parent.

### A little extra magic: image imports

By default, an image field stores an external HTTP(S) URL without fetching it. Couch cannot generate its local thumbnails from that external URL. To try copying an image into Couch uploads instead, first have a site administrator configure exact allowed HTTPS hostnames in `couch/config.php`:

```php
define( 'K_API_IMAGE_FETCH_HOSTS', 'images.example.com|assets.example.org' );
```

Set `POST_ID` to a disposable post. Replace the example URL with an HTTPS URL from an allowed host, then run:

```bash
curl -sS "$API_URL?q=v1-alpha/posts/edit/&id=$POST_ID" \
  -H "X-Couch-API-Token: $API_TOKEN" \
  -H 'Content-Type: application/json' \
  -d '{"image":"https://images.example.com/photo.jpg","image_imports":{"image":"posts/2026"}}' \
  | jq '{image: .data.fields.image, imageImport}'
```

The `image_imports` directory is relative to `uploads/image/`; the API creates directories as needed and chooses a unique filename. Imports are experimental: one image per request, HTTPS on port 443, an exact allowlisted host resolving to public IPv4 addresses, no redirects, and supported JPEG/PNG/GIF/WebP files within the documented size limits. Couch may resize the copy. If saving fails after persistence starts, a copied file may remain; inspect the response, record, and file before cleanup.

To import without saving a record, POST `{"url":"https://images.example.com/photo.jpg","directory":"posts/2026"}` to `v1-alpha/import/image/`. Save the returned `data.url` and use it in a later image field or mosaic build. Local image URLs must point to readable images under the site's uploads directory. The API does not copy a local file when assigning it: **Couch may resize it in place**, affecting other fields that reference it.

## Important guardrails

- The token does **not** create a Couch admin identity, and the API's intended administrator-level permission boundary is incomplete. Do not assume it enforces every Couch permission.
- Regular `file` fields have experimental URL assignment, including in mosaics. `POST v1-alpha/import/file/` uses a separate `K_API_FILE_FETCH_HOSTS` allowlist and a limited set of extensions and MIME types. Referencing or importing into `uploads/file/secure/` does not itself guarantee protection; the web server must enforce the directory's access rules.
- Multipart uploads to Couch `securefile` fields are experimental. The addon stores attachments separately from `uploads/file/secure/`; the local demo server served a test attachment's physical URL without authentication. Verify your web-server configuration before treating attachments as confidential. Attachment clearing and download links are not yet provided.
- Relation writes, limited text/textarea repeatable writes, and mosaic writes for supported text and image tiles are experimental. A mosaic `build` can create and position multiple tiles when creating or editing a parent; nested mosaics and imports within the build are not supported. Import images one at a time beforehand and use their local URLs in the build. Removing a tile can lead Couch to delete its content; unused image cleanup is not handled. Repeatable arrays replace the entire region; `[]` clears it. Attaching existing mosaic tiles, sharing, and file-byte uploads are unsupported.
- Pages with drafts cannot be deleted through the API. Gallery record deletion and cascading reverse-relation deletion are blocked. A related-record snapshot is incomplete and cannot prove that a file is safe to delete.
- JSON request bodies must be objects no larger than 1 MiB. Couch or addon failures can still bypass the JSON error format or leave partial effects.

For the full set of routes, examples, limits, and safety notes, visit the [demo documentation](demo/docs/index.php). To explore the demo locally, follow [AGENTS.md](AGENTS.md). The optional [`dev/upload.sh`](dev/upload.sh) helper uploads local images to DigitalOcean Spaces using ignored `.env` credentials; its objects are public-readable, so use unique paths and never commit credentials.
