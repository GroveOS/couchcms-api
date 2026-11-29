# Demo sample data

The tracked templates in `demo/` define the editables. These JSON files supply values; they are not CouchCMS database exports and cannot be imported directly by CouchCMS.

| Template | Fixture | Editable or page fields |
|---|---|---|
| `index.php` | `index.json` | `welcome` (text) |
| `settings.php` | `settings.json` | `site_name` and `site_email` (text), `logo` (image), `favicon` (file) |
| `posts.php` | `posts.json` | `title` → `k_page_title`, `slug` → `k_page_name`, `summary` (basic richtext), `image` (image); `gallery` is a reverse-relation link, not a stored list |
| `images.php` | `images.json` | `title` → `k_page_title`, `slug` → `k_page_name`, `gg_image` (image), `gg_thumb` (associated thumbnail), `post` (relation to one post) |

Register all four templates as super admin before entering content. Populate the static pages first, then posts, and finally images so each image's `post_slug` can be resolved to an existing post in the relation selector. `gg_thumb` is generated from `gg_image` by CouchCMS; do not invent a thumbnail URL. Gallery upload behavior and thumbnail generation should be confirmed in the installed version.

Image values in the fixtures, including the settings logo and favicon, are filenames in `images/`. The setup script copies these to `demo/couch/uploads/image/`; use `<COUCH_URL>/couch/uploads/image/<filename>` when submitting the logo, favicon, or an image field. Fixtures do not include credentials, Couch page IDs, or absolute local URLs.

For a clean rebuild, use the authenticated CouchCMS admin forms. Before changing an existing site, inspect each record, skip posts and images with matching slugs, and avoid overwriting existing static values without approval. Confirm that saves, image previews, thumbnails, and gallery relationships work in the admin panel. Once the API supports reliable reads and writes, it can replace this manual form-based seeding process.
