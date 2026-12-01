<!doctype html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>CouchCMS API documentation</title>
    <script src="../theme.js"></script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.7.2/css/all.min.css">
    <link rel="stylesheet" href="../theme.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/highlight.js/11.11.1/styles/github-dark.min.css">
    <script defer src="https://cdnjs.cloudflare.com/ajax/libs/highlight.js/11.11.1/highlight.min.js"></script>
    <script>
        document.addEventListener('DOMContentLoaded', function () {
            document.querySelectorAll('pre code.language-json').forEach(function (block) {
                try {
                    block.textContent = JSON.stringify(JSON.parse(block.textContent), null, 2);
                } catch (error) {
                    // Leave non-JSON examples readable as written.
                }
            });
            if (window.hljs) window.hljs.highlightAll();
        });
    </script>
    <style>
        body { max-width: 850px; margin: 3rem auto; padding: 0 1.25rem; font: 16px/1.6 system-ui, sans-serif; color: var(--page-text); background: var(--page-bg); }
        a { color: var(--link-color); } h1, h2 { line-height: 1.2; } h2 { margin-top: 2.5rem; }
        pre { padding: 1rem; overflow: auto; background: #18372e; color: #f5f6ef; border-radius: .5rem; }
        code { font-family: ui-monospace, monospace; } table { border-collapse: collapse; width: 100%; }
        :not(pre) > code { padding: .12em .32em; border-radius: .25em; background: #eee8fa; color: #49316f; }
        pre code.hljs { padding: 0; background: transparent; }
        pre:has(> code.language-json) { background: #102f32; border: 1px solid #2d6865; color: #d9f4ed; }
        code.language-json .hljs-attr { color: #8de1df; }
        code.language-json .hljs-string { color: #b3e89c; }
        code.language-json .hljs-number,
        code.language-json .hljs-literal { color: #8fdfad; }
        th, td { text-align: left; vertical-align: top; padding: .5rem; border-bottom: 1px solid var(--border-color); }
        .warning { padding: 1rem; background: var(--warning-bg); border-left: 4px solid var(--warning-border); }
        .example-output { margin-bottom: .25rem; font-weight: 600; }
        .example-output + pre { margin-top: .25rem; }
        .guide-intro { font-size: 1.1rem; }
        .quick-links { display: flex; flex-wrap: wrap; gap: .5rem 1.25rem; padding-left: 0; list-style: none; }
        .feature-highlight { margin: 2rem 0; padding: 1.25rem 1.5rem; border: 1px solid #dcd1f1; border-radius: .8rem; background: rgba(235, 226, 250, .18); }
        .feature-highlight h3 { margin-top: .35rem; }
        .feature-highlight > :last-child { margin-bottom: 0; }
        .feature-label { margin: 0; color: #765a9a; font-size: .8rem; font-weight: 700; letter-spacing: .04em; text-transform: uppercase; }
        @media (prefers-color-scheme: dark) {
            :root:not([data-theme="light"]) :not(pre) > code { background: #30283d; color: #dcccf0; }
            :root:not([data-theme="light"]) .feature-highlight { border-color: #64577a; background: rgba(163, 130, 205, .07); }
            :root:not([data-theme="light"]) .feature-label { color: #d4bdf0; }
        }
        :root[data-theme="dark"] :not(pre) > code { background: #30283d; color: #dcccf0; }
        :root[data-theme="dark"] .feature-highlight { border-color: #64577a; background: rgba(163, 130, 205, .07); }
        :root[data-theme="dark"] .feature-label { color: #d4bdf0; }
    </style>
</head>
<body>
<details class="theme-picker">
    <summary aria-label="Choose color theme" title="Choose color theme"><i class="fa-solid fa-circle-half-stroke" aria-hidden="true"></i></summary>
    <div class="theme-options" role="group" aria-label="Color theme">
        <button type="button" data-theme-option="light" aria-label="Light theme" title="Light"><i class="fa-solid fa-sun" aria-hidden="true"></i></button>
        <button type="button" data-theme-option="dark" aria-label="Dark theme" title="Dark"><i class="fa-solid fa-moon" aria-hidden="true"></i></button>
        <button type="button" data-theme-option="system" aria-label="System theme" title="System" aria-pressed="true"><i class="fa-solid fa-circle-half-stroke" aria-hidden="true"></i></button>
    </div>
</details>
<p><a href="../">&larr; Demo home</a></p>
<h1>CouchCMS API</h1>
<p class="guide-intro">Your CouchCMS content has places to go! An app, a script, another website&hellip; perhaps all three before lunch. This API helps you discover your content, fetch it as JSON, and try out a few ways to change it. Let's meet the demo's posts and images!</p>

<div class="warning"><strong>Development use only.</strong> Security, permissions, error handling, and field support are incomplete. Back up data, use disposable records, and do not expose this API to untrusted users or production traffic.</div>

<nav aria-label="Guide sections">
<ul class="quick-links">
    <li><a href="#try-it">Try it out</a></li>
    <li><a href="#discover">Discover your content</a></li>
    <li><a href="#first-posts">Read posts</a></li>
    <li><a href="#make-post">Create and edit</a></li>
    <li><a href="#structured-content">Explore structured content</a></li>
    <li><a href="#reference">Detailed reference</a></li>
</ul>
</nav>

<h2 id="try-it">Ready? Let's make a request!</h2>
<p>Gather your adventuring supplies: a development CouchCMS site with this API installed, its configured API token, and a terminal with <code>curl</code> and <a href="https://jqlang.org/download/">jq</a>. We'll use jq to prepare and pretty-print our JSON treasures.</p>
<p>First, replace the example URL below with <em>your</em> site's API URL. Then run the remaining lines and enter the value of your site's <code>K_API_TOKEN</code> when prompted. Your typing won't be displayed. Use HTTPS, and keep the token out of scripts, browser code, and repositories. Need help installing the API? Jump to <a href="#setup">setup and authentication</a>.</p>
<pre><code class="language-bash">API_URL="https://your-site.example/api.php"
printf 'API token: ' &gt;&amp;2
read -rs API_TOKEN
printf '\n' &gt;&amp;2</code></pre>
<p>Now include <code>-H "X-Couch-API-Token: $API_TOKEN"</code> in <strong>every</strong> request, including reads. That tells the API who is allowed in; the examples below already include it. Copy a command into the same terminal to try it. If the token is missing or incorrect, expect HTTP 401.</p>
<p>Compare your response with the abbreviated examples below. Your site's IDs, titles, URLs, and fields will be different. If a list is empty, try another registered template or add demo content first.</p>

<h2 id="discover">First, let's meet your content!</h2>
<p>A Couch <strong>template</strong> describes a kind of content; a <strong>page</strong> is a record of that kind. Let's ask the API to introduce its visible, registered templates:</p>
<pre><code class="language-bash">curl -sS "$API_URL?q=v1-alpha/templates/" \
  -H "X-Couch-API-Token: $API_TOKEN" \
  | jq '[.data[] | {name, title, is_clonable, is_gallery}]'</code></pre>
<p class="example-output">Example output (some templates omitted):</p>
<pre><code class="language-json">[
  {"name": "posts.php", "title": "Posts", "is_clonable": "1", "is_gallery": "0"},
  {"name": "images.php", "title": "Images", "is_clonable": "1", "is_gallery": "1"}
]</code></pre>
<p>There they are! Here, <code>posts.php</code> becomes the <code>posts</code> route. Curious what a post can contain? Let's peek at its field documentation:</p>
<pre><code class="language-bash">curl -sS "$API_URL?q=v1-alpha/posts/doc/" \
  -H "X-Couch-API-Token: $API_TOKEN" \
  | jq '[.data.fields[] | {name, type, capabilities}]'</code></pre>
<p class="example-output">Example output (one field shown):</p>
<pre><code class="language-json">[
  {"name": "summary", "type": "richtext",
   "capabilities": {"read": "experimental", "write": "experimental"}}
]</code></pre>
<p>Look at each field's <code>capabilities</code> before trying to write it. <code>experimental</code> means the API has an implementation to try; it doesn't guarantee permission or support on every Couch installation. Swap <code>posts</code> for another discovered route to inspect its fields, too!</p>

<h2 id="first-posts">Fetch! Good API.</h2>
<p>Run this request to bring back up to two posts. In the response, look inside <code>data</code> for the records, then inside each record's <code>fields</code> for its custom content.</p>
<pre><code class="language-bash">curl -sS "$API_URL?q=v1-alpha/posts/&amp;limit=2" \
  -H "X-Couch-API-Token: $API_TOKEN" \
  | jq '{data, hasMore, nextOffset}'</code></pre>
<p class="example-output">Example output (record fields shortened):</p>
<pre><code class="language-json">{
  "data": [
    {"id": "123", "k_page_name": "hello", "k_page_title": "Hello!",
     "fields": {"summary": "&lt;p&gt;Welcome to our site.&lt;/p&gt;"}}
  ],
  "hasMore": false,
  "nextOffset": null
}</code></pre>
<p>Ooh, see an interesting ID? Replace <code>123</code> below with that record's ID to fetch it. A single-ID read still returns an array, so <code>.data[0]</code> picks out its first item.</p>
<pre><code class="language-bash">POST_ID=123  # Replace with an ID from your own response.
curl -sS "$API_URL?q=v1-alpha/posts/&amp;id=$POST_ID" \
  -H "X-Couch-API-Token: $API_TOKEN" \
  | jq '.data[0]'</code></pre>
<p>If <code>hasMore</code> is true, pass the returned <code>nextOffset</code> as <code>offset</code> to continue; don't assume it equals the previous offset plus the limit. There's more on <a href="#get">pagination and filters below</a>.</p>

<h2 id="make-post">Let's make something!</h2>
<p>Ready to write? <strong>Use a disposable record on a development site.</strong> Choose a unique slug for <code>k_page_name</code>, put it in the JSON below, and run the command to create a post with a title and summary. The <code>Content-Type</code> header tells the API that <code>-d</code> contains JSON.</p>
<pre><code class="language-bash">curl -sS "$API_URL?q=v1-alpha/posts/create/" \
  -H "X-Couch-API-Token: $API_TOKEN" \
  -H 'Content-Type: application/json' \
  -d '{"k_page_title":"My API experiment","k_page_name":"my-api-experiment","summary":"&lt;p&gt;Hello from the API!&lt;/p&gt;"}' \
  | jq</code></pre>
<p class="example-output">Example output (shortened):</p>
<pre><code class="language-json">{
  "success": true,
  "data": {
    "id": "123",
    "k_page_name": "my-api-experiment",
    "k_page_title": "My API experiment",
    "fields": {"summary": "&lt;p&gt;Hello from the API!&lt;/p&gt;"}
  }
}</code></pre>
<p>Ta-da! Copy the <strong>returned</strong> <code>data.id</code> into <code>POST_ID</code>, then give the summary a little makeover. Other custom fields you omit are left unchanged.</p>
<pre><code class="language-bash">POST_ID=123  # Replace with the disposable post's actual data.id.
curl -sS "$API_URL?q=v1-alpha/posts/edit/&amp;id=$POST_ID" \
  -H "X-Couch-API-Token: $API_TOKEN" \
  -H 'Content-Type: application/json' \
  -d '{"summary":"&lt;p&gt;Now with an update.&lt;/p&gt;"}' \
  | jq '.data.fields.summary'</code></pre>
<p class="example-output">Example output:</p>
<pre><code class="language-json">"&lt;p&gt;Now with an update.&lt;/p&gt;"</code></pre>
<p>All done? You can <a href="#post">delete the disposable post below</a>. Double-check its ID first: deletion is permanent, and a kept related record can lose its link to the deleted post. Gallery deletion and cascading deletion are currently blocked.</p>

<h2 id="structured-content">There's more inside!</h2>
<p>A post can have ordered <strong>repeatable regions</strong> and <strong>content blocks</strong> (a mosaic). Our demo calls its repeatable region <code>highlights</code>. Set <code>POST_ID</code> to a post you'd like to inspect, then run this command to see its highlights:</p>
<pre><code class="language-bash">curl -sS "$API_URL?q=v1-alpha/posts/&amp;id=$POST_ID" \
  -H "X-Couch-API-Token: $API_TOKEN" \
  | jq '.data[0].fields.highlights'</code></pre>
<p class="example-output">Example output, if the post has highlights:</p>
<pre><code class="language-json">[
  {"heading": "Observe", "detail": "Take a closer look."},
  {"heading": "Record", "detail": "Write down what changed."}
]</code></pre>
<p>You can <a href="#repeatables">replace the whole highlights list</a> for supported text-only schemas, or <a href="#mosaics">read, reorder, append, edit, and remove supported mosaic blocks</a>. External image URL assignment and opt-in copying into uploads are experimental. Direct multipart upload is available for Couch <code>securefile</code> fields.</p>

<h2 id="reference">Ready for the grand tour?</h2>
<p>Come on in! The rest of this page has the routes, more examples, and the important details and limitations that keep our adventures grounded.</p>
<ul>
    <li><a href="#setup">Setup and authentication</a> · <a href="#models">Demo fields and support</a> · <a href="#routes">Routes and responses</a></li>
    <li><a href="#get">Reads and pagination</a> · <a href="#post">Writing and deletion</a></li>
    <li><a href="#repeatables">Repeatable regions</a> · <a href="#mosaics">Mosaics</a> · <a href="#errors">Errors and limitations</a></li>
</ul>

<h2 id="setup">Getting the gang together</h2>
<p>First, the introductions: place <code>api.php</code> at the site root and enable the Routes and Data-bound Forms addons. To register or update its cached routes, request the API as an authenticated super admin while also supplying the API token header. The demo setup copies the API file into the demo; recopy it when testing later changes and register the routes again.</p>
<pre><code class="language-php">// In the site's kfunctions.php:
require_once( K_COUCH_DIR.'addons/routes/routes.php' );
require_once( K_COUCH_DIR.'addons/data-bound-form/data-bound-form.php' );

// In couch/config.php, configure a unique random secret:
define( 'K_API_TOKEN', 'your-secret-token' );</code></pre>
<p>For every API request, send the configured token in the <code>X-Couch-API-Token</code> header, including when you're only reading. Don't rely on a Couch admin session to authenticate API requests. You may still need to log in as super admin to register the template during setup.</p>
<p>Use HTTPS, keep tokens secret, avoid logging authentication headers, and never embed a token in client-side JavaScript. Configure any proxy or web server to forward <code>X-Couch-API-Token</code> to PHP. The API does not copy token values into Couch's template context, but the header is still available to the server. JSON bodies must be objects no larger than 1 MiB; form-encoded content fields are also accepted.</p>
<p>If a request returns an authentication error, check the token header first. Authentication happens before route, ID, and other request validation, so you won't see those validation errors until authentication succeeds.</p>
<p>Before running the examples below, set your API URL and enter the configured token in a trusted shell. Replace <code>123</code> with a real post ID when an example needs one.</p>
<pre><code class="language-bash">API_URL="https://your-site.example/api.php"
printf 'API token: ' &gt;&amp;2
read -rs API_TOKEN
printf '\n' &gt;&amp;2
POST_ID=123  # Replace with an actual post ID before using ID examples.</code></pre>
<p>These examples use <code>jq</code> to prepare and format JSON. Treat sample create, edit, and delete commands as destructive: use disposable content and substitute real IDs.</p>

<h2 id="models">Meet the demo's cast of characters</h2>
<p>Start with the demo templates below, or call <code>v1-alpha/templates/</code> to discover your own. The API finds <em>registered</em> templates, not every PHP file on disk, and currently exposes only visible, ordinary templates at or below Couch's administrator access level. To build a route, use the PHP filename without <code>.php</code>; if two templates have the same basename, resolve the ambiguity before using that route.</p>
<table>
    <thead><tr><th>Template</th><th>Demo fields</th><th>Current notes</th></tr></thead>
    <tbody>
        <tr><td><code>posts.php</code></td><td><code>summary</code>, <code>image</code>, <code>gallery</code>, <code>highlights</code>, <code>content_blocks</code></td><td>Clonable posts. Summary, image writes, limited highlights writes, and mosaic writes for supported text and image tiles are experimental. A reverse relation is populated through related records rather than written directly.</td></tr>
        <tr><td><code>images.php</code></td><td><code>gg_image</code>, <code>gg_thumb</code>, <code>post</code></td><td>Gallery records. The <code>post</code> relation, local and external image URLs, and opt-in copying into uploads are experimental. Couch does not generate associated thumbnails from external image URLs in the installed version.</td></tr>
        <tr><td><code>settings.php</code></td><td><code>site_name</code>, <code>site_email</code>, <code>logo</code>, <code>favicon</code></td><td>Static template. Discovery and a local list read work; static-template writes have not been fully validated.</td></tr>
    </tbody>
</table>
<p>Current scalar write types are text, textarea, richtext, radio, checkbox, dropdown, and datetime. Repeatable writes are limited to supported text/textarea schemas. Template documentation marks reads and permitted writes as <code>experimental</code> and other writes as <code>unsupported</code>. These flags describe API handling, not permissions or a guarantee of compatibility across Couch versions.</p>
<h3>When records become friends</h3>
<p>A post's <code>gallery</code> is a reverse view of image records whose <code>post</code> relation points to it. Make the post, grab its returned <code>data.id</code>, then create or update records in <code>images.php</code> with that ID in their <code>post</code> field. Couch builds the reverse view from those links&mdash;no need to write the <code>gallery</code> field itself. Teamwork!</p>
<p>You can now write supported relation fields experimentally. Supply page IDs as strings, either one ID (for example <code>"123"</code>), a comma-separated string, or an array of ID strings; page names aren't accepted. The API checks target visibility, access, and the installed addon's relation constraints before saving, then checks the readback. Invalid targets and cardinality violations are rejected. Omit the field to leave it unchanged; use an empty array or empty string to clear it. Up to 100 IDs are accepted; a <code>has='one'</code> field accepts at most one.</p>
<p>Let's try a link! Set <code>POST_ID</code> to an existing post's ID and replace <code>gallery-example</code> with a unique slug. Then run this command to create an <strong>image-less</strong> gallery record linked to the post. Use a disposable development site: gallery deletion through the API is currently blocked, so cleaning up this empty example requires Couch admin.</p>
<pre><code class="language-bash">curl -sS "$API_URL?q=v1-alpha/images/create/" \
  -H "X-Couch-API-Token: $API_TOKEN" \
  -H 'Content-Type: application/json' \
  -d "$(jq -n --arg post "$POST_ID" '{k_page_title: "Gallery example", k_page_name: "gallery-example", post: $post}')" \
  | jq '.data.fields.post'</code></pre>
<p class="example-output">Example output when <code>POST_ID</code> is 123:</p>
<pre><code class="language-json">"123"</code></pre>
<p>The relation preflight and persistence are not atomic against concurrent changes. If the saved relation differs from the request, the API returns HTTP 409 and warns that changes may already have been applied; read the record before retrying. The demo's single-ID relation has been tested; other cardinalities, permissions, and addon versions need more validation.</p>
<h3>Pictures, please!</h3>
<p>To use an externally hosted image, set <code>POST_ID</code> to a disposable post and replace the URL below with an absolute HTTP or HTTPS URL. Then run the command to save it in the <code>image</code> field. This is experimental: by default the API stores the URL without fetching or validating the file. Send an empty string to clear the field.</p>
<p>You may also assign a readable image URL under this site's configured <code>uploads/image/</code> directory. The API checks the path and does not copy the file. <strong>Couch can resize the referenced local file in place</strong> when saving an image field. If multiple fields reference it, they may all be affected. Use a uniquely named file when independent images are needed; file cleanup is the caller's responsibility.</p>
<p>After the request, check <code>imageWarnings</code>. The installed Couch <code>thumbnail</code> tag and associated thumbnail generation require a file within the configured local image uploads directory, so an external URL alone will not generate a Couch thumbnail.</p>
<pre><code class="language-bash">curl -sS "$API_URL?q=v1-alpha/posts/edit/&amp;id=$POST_ID" \
  -H "X-Couch-API-Token: $API_TOKEN" \
  -H 'Content-Type: application/json' \
  -d '{"image":"https://example.com/photo.jpg"}' \
  | jq '{image: .data.fields.image, imageWarnings}'</code></pre>
<p class="example-output">Example output:</p>
<pre><code class="language-json">{
  "image": "https://example.com/photo.jpg",
  "imageWarnings": [{
    "field": "image",
    "message": "Couch thumbnail generation requires an image in the configured uploads image directory; it cannot process this external URL."
  }]
}</code></pre>
<section class="feature-highlight" aria-labelledby="image-import-heading">
<p class="feature-label">A little extra magic</p>
<h3 id="image-import-heading">Bring an image into Couch uploads</h3>
<p>Here's a fun one: give the API an image URL and it can bring a local copy into Couch's uploads directory for you. First, ask your site administrator to add the exact allowed source hostnames to <code>couch/config.php</code>. Replace these example hostnames with your own, separated by pipes, without schemes or paths:</p>
<pre><code class="language-php">define( 'K_API_IMAGE_FETCH_HOSTS', 'images.example.com|assets.example.org' );</code></pre>
<p>Next, set <code>POST_ID</code> to a disposable post. Replace the example URL with an HTTPS URL from an allowed host. In <code>image_imports</code>, use the image field name as the key and choose a directory relative to Couch's <code>uploads/image/</code> directory. Then run the request:</p>
<pre><code class="language-bash">curl -sS "$API_URL?q=v1-alpha/posts/edit/&amp;id=$POST_ID" \
  -H "X-Couch-API-Token: $API_TOKEN" \
  -H 'Content-Type: application/json' \
  -d '{"image":"https://images.example.com/photo.jpg","image_imports":{"image":"posts/2026"}}' \
  | jq '{image: .data.fields.image, imageImport}'</code></pre>
<p class="example-output">Example output (paths and filename vary):</p>
<pre><code class="language-json">{
  "image": "https://your-site.example/couch/uploads/image/posts/2026/api-example.jpg",
  "imageImport": {
    "field": "image",
    "url": "https://your-site.example/couch/uploads/image/posts/2026/api-example.jpg",
    "path": "image/posts/2026/api-example.jpg",
    "thumbnail": "Generation depends on Couch field configuration and image-processing support; verify the saved record."
  }
}</code></pre>
<p>Imports are experimental and limited to one image per request. The source must use HTTPS on port 443 and an exact allowlisted host resolving only to public IPv4 addresses; redirects are rejected. JPEG, PNG, GIF, and WebP images are accepted up to 10 MiB and 16 megapixels. The destination may be empty for the image uploads root, or up to eight slash-separated directory names using letters, numbers, underscores, and hyphens. Directories are created as needed; filenames are random and existing files are not overwritten. The site’s upload directory must be writable and protected from untrusted local filesystem changes.</p>
<p>Couch may resize the new local copy during saving. Thumbnail generation depends on the field configuration and installed image-processing support; inspect the saved record. If saving fails after persistence starts, the copied file may remain: an API error will report its <code>imageImport</code> details when possible. Inspect the record and file before cleanup.</p>
<h3>Import first, use later</h3>
<p>To fetch one image without saving a record, POST an allowlisted HTTPS URL and an upload-image-relative directory. The response's <code>data.url</code> can be assigned to local image fields or used in a later mosaic build:</p>
<pre><code class="language-bash">curl -sS "$API_URL?q=v1-alpha/import/image/" \
  -H "X-Couch-API-Token: $API_TOKEN" \
  -H 'Content-Type: application/json' \
  -d '{"url":"https://images.example.com/photo.jpg","directory":"posts/2026"}' \
  | jq '.data'</code></pre>
<p>Each request imports one image using the same hostname, HTTPS, network, size, and decoding restrictions as field imports. The file is saved without creating a content record; Couch may later resize it in place when it is assigned to a field. Files not used by records are not automatically cleaned up.</p>
<p>For ordinary files, configure a separate <code>K_API_FILE_FETCH_HOSTS</code> pipe-separated allowlist and use the distinct file endpoint:</p>
<pre><code class="language-bash">curl -sS "$API_URL?q=v1-alpha/import/file/" \
  -H "X-Couch-API-Token: $API_TOKEN" \
  -H 'Content-Type: application/json' \
  -d '{"url":"https://files.example.com/document.pdf","directory":"secure/documents"}' \
  | jq '.data'</code></pre>
<p>Your web server must enforce the <code>secure/</code> directory's access rules. The response gives the authenticated caller the physical URL, not a cloaked download link. Verify protection independently before relying on it.</p>
</section>

<h2 id="routes">Choose your own route</h2>
<p>Where shall we go? Pick a route from the table, then pass it in the <code>q</code> query parameter as shown in the examples. Include the token header every time. Use GET for reads and POST for writes.</p>
<table>
    <thead><tr><th>Route</th><th>Purpose</th></tr></thead>
    <tbody>
        <tr><td><code>v1-alpha/index/</code></td><td>API overview.</td></tr>
        <tr><td><code>v1-alpha/templates/</code></td><td>List registered templates and basic field metadata, including clonable and gallery flags.</td></tr>
        <tr><td><code>v1-alpha/import/image/</code></td><td>Import one allowlisted image without creating a content record.</td></tr>
        <tr><td><code>v1-alpha/import/file/</code></td><td>Import one allowlisted file without creating a content record.</td></tr>
        <tr><td><code>v1-alpha/posts/securefile/</code></td><td>Upload an attachment to a <code>securefile</code> field on an existing record, when enabled.</td></tr>
        <tr><td><code>v1-alpha/posts/doc/</code></td><td>Inspect post fields, tile schemas, and capabilities.</td></tr>
        <tr><td><code>v1-alpha/posts/</code></td><td>List posts; pass <code>id</code> in the query string to select one.</td></tr>
        <tr><td><code>v1-alpha/posts/create/</code></td><td>Create a post from a JSON POST body.</td></tr>
        <tr><td><code>v1-alpha/posts/edit/</code></td><td>Update a post; pass its <code>id</code> in the query string.</td></tr>
        <tr><td><code>v1-alpha/posts/delete/</code></td><td>Delete a post by query-string <code>id</code>. This is destructive and is rejected if drafts exist.</td></tr>
    </tbody>
</table>
<p>To work with another registered template, replace <code>posts</code> in a supported route with that template's route name. Look for the result in the JSON response's <code>data</code>: lists return an array, while create and edit return one record. Even when you select a single ID through the list route, look for it inside that array.</p>
<pre><code class="language-json">{
  "success": true,
  "message": "Listing 'Posts' records.",
  "data": [{
    "id": "123",
    "k_page_name": "a-sample-post",
    "k_page_title": "A sample post",
    "k_page_date": "2026-01-01 12:00:00",
    "fields": {
      "summary": "&lt;p&gt;A sample summary.&lt;/p&gt;",
      "highlights": [{"heading": "Look closer", "detail": "Notice the details."}],
      "content_blocks": {"rows": []}
    }
  }]
}</code></pre>
<p>This is an abbreviated illustration; actual records can contain additional fields and pagination metadata. IDs in examples are placeholders. Treat returned HTML as content, not as automatically safe markup; sanitize appropriately before rendering it.</p>

<h2 id="get">More ways to say “show me!”</h2>
<p>Ready for a few more peeks? Choose an example below, keep the token header in place, and replace <code>POST_ID</code> where needed. Put the route and filters in the URL, and URL-encode query values when necessary.</p>
<pre><code class="language-bash"># Discover routes and registered templates.
curl -sS "$API_URL?q=v1-alpha/index/" \
  -H "X-Couch-API-Token: $API_TOKEN" \
  | jq
curl -sS "$API_URL?q=v1-alpha/templates/" \
  -H "X-Couch-API-Token: $API_TOKEN" \
  | jq

# Inspect post fields, their capabilities, and repeatable/mosaic schemas.
curl -sS "$API_URL?q=v1-alpha/posts/doc/" \
  -H "X-Couch-API-Token: $API_TOKEN" \
  | jq '.data.fields'

# List posts, then fetch the post selected by POST_ID.
curl -sS "$API_URL?q=v1-alpha/posts/&amp;limit=2" \
  -H "X-Couch-API-Token: $API_TOKEN" \
  | jq
curl -sS "$API_URL?q=v1-alpha/posts/&amp;id=$POST_ID" \
  -H "X-Couch-API-Token: $API_TOKEN" \
  | jq '.data[0]'

# Discover gallery image fields and inspect existing image records.
curl -sS "$API_URL?q=v1-alpha/images/doc/" \
  -H "X-Couch-API-Token: $API_TOKEN" \
  | jq '.data.fields'
curl -sS "$API_URL?q=v1-alpha/images/&amp;limit=10" \
  -H "X-Couch-API-Token: $API_TOKEN" \
  | jq

# Inspect the static settings template and its current page.
curl -sS "$API_URL?q=v1-alpha/settings/doc/" \
  -H "X-Couch-API-Token: $API_TOKEN" \
  | jq '.data.fields'
curl -sS "$API_URL?q=v1-alpha/settings/" \
  -H "X-Couch-API-Token: $API_TOKEN" \
  | jq</code></pre>
<p>The local demo may have no gallery image records even though the template is registered. Ordinary lists exclude unpublished pages and, unless requested otherwise, future entries. An ID read includes future and unpublished pages available to the API. These access rules are still under review.</p>

<h3>One delightful page at a time</h3>
<pre><code class="language-bash"># Request the first page of two records.
curl -sS "$API_URL?q=v1-alpha/posts/&amp;limit=2&amp;offset=0" \
  -H "X-Couch-API-Token: $API_TOKEN" \
  | jq

# Use the first response's nextOffset when hasMore is true.
NEXT_OFFSET=2  # Replace with the returned nextOffset.
curl -sS "$API_URL?q=v1-alpha/posts/&amp;limit=2&amp;offset=$NEXT_OFFSET" \
  -H "X-Couch-API-Token: $API_TOKEN" \
  | jq

# Request future entries and ascending order.
curl -sS "$API_URL?q=v1-alpha/posts/&amp;future_entries=1&amp;order=asc" \
  -H "X-Couch-API-Token: $API_TOKEN" \
  | jq

# Experimental exact custom-field filter.
curl -sS "$API_URL?q=v1-alpha/posts/&amp;where=summary.eq.__not_present__" \
  -H "X-Couch-API-Token: $API_TOKEN" \
  | jq</code></pre>
<p>Choose a <code>limit</code> from 1 to 100 (the default is 10) and a non-negative <code>offset</code>. After each request, check <code>hasMore</code>. If it's true, copy the returned <code>nextOffset</code> into the next request's <code>offset</code>; don't simply add the limit, because inaccessible candidates can be skipped. Stop when <code>hasMore</code> is false and <code>nextOffset</code> is null. The API scans at most 1,000 matching candidate IDs per request, reports your requested page size as <code>paginateLimit</code>, and does not return exact total counts.</p>
<p><strong>Experimental continuation:</strong> when a full 1,000-candidate scan ends without another accessible result, <code>hasMore</code> is conservatively true and the next request may return an empty page. Continue using <code>nextOffset</code> even after an empty page if <code>hasMore</code> is true. Data and permissions may change between requests, stable ordering under ties is unverified, and field- and action-specific rules remain incomplete.</p>
<p>The <code>where</code> syntax is <code>field.operator.value</code> with <code>eq</code>, <code>gt</code>, or <code>lt</code>; multiple conditions use <code>|</code>. It is limited and values containing delimiters need further work. <code>keywords</code>, <code>page_name</code>, <code>page_title</code>, <code>starts_on</code>, and <code>stops_before</code> are not implemented and nonempty values are rejected with HTTP 400 rather than silently ignored.</p>

<h2 id="post">Let's make some changes</h2>
<p>Time to put those records to work! Send JSON directly with <code>-d</code>. For dynamic field values, use a JSON encoder such as <code>jq --arg</code> rather than interpolating raw strings.</p>
<pre><code class="language-bash"># Discover templates and read a post without an admin cookie.
curl -sS "$API_URL?q=v1-alpha/templates/" \
  -H "X-Couch-API-Token: $API_TOKEN" \
  | jq
curl -sS "$API_URL?q=v1-alpha/posts/&amp;id=$POST_ID" \
  -H "X-Couch-API-Token: $API_TOKEN" \
  | jq '.data[0]'

# Create a disposable post.
curl -sS "$API_URL?q=v1-alpha/posts/create/" \
  -H "X-Couch-API-Token: $API_TOKEN" \
  -H 'Content-Type: application/json' \
  -d '{"k_page_title":"My API experiment","k_page_name":"my-api-experiment","summary":"&lt;p&gt;Hello from the API!&lt;/p&gt;"}' \
  | jq

# Use the returned data.id as POST_ID. Update only the summary.
curl -sS "$API_URL?q=v1-alpha/posts/edit/&amp;id=$POST_ID" \
  -H "X-Couch-API-Token: $API_TOKEN" \
  -H 'Content-Type: application/json' \
  -d '{"summary":"&lt;p&gt;Now with an update.&lt;/p&gt;"}' \
  | jq

# Clear the summary with an explicit empty value.
curl -sS "$API_URL?q=v1-alpha/posts/edit/&amp;id=$POST_ID" \
  -H "X-Couch-API-Token: $API_TOKEN" \
  -H 'Content-Type: application/json' \
  -d '{"summary":""}' \
  | jq

# Delete ONLY a disposable post. This cannot be undone by the API.
curl -sS "$API_URL?q=v1-alpha/posts/delete/&amp;id=$POST_ID" \
  -H "X-Couch-API-Token: $API_TOKEN" \
  -H 'Content-Type: application/json' \
  -d '{}' \
  | jq</code></pre>
<p>When editing, include only the custom fields you want to change; leave the others out to keep their values. To clear a supported custom field, send an explicit empty value. Don't use that technique to clear system title, name, or date fields: empty values have fallback behavior. Unknown POST fields and unsupported types are rejected, and <code>api_token</code> is reserved rather than writable as content.</p>
<p>Couch sanitizes input. JSON record titles and related-record titles are returned as text with one layer of HTML entities decoded, so quotes and ampersands do not appear as HTML entities. JSON consumers must escape titles when inserting them into HTML. Couch can store a literal entity such as <code>&amp;quot;</code> indistinguishably from an encoded quote, so exact preservation of literal entity text is not guaranteed. Other fields are not decoded by this rule. A basic rich-text round trip was tested, but exact HTML preservation is not guaranteed.</p>

<h3>What about the friends we made?</h3>
<p>Before deleting a parent with a reverse-relation field such as <code>gallery</code>, decide what should happen to its related records. The default is <code>keep</code>: the API does not intentionally delete them. Couch can still remove their links to the deleted parent, so keeping a record does not preserve the association. To state the supported policy explicitly, set <code>POST_ID</code> to a disposable post and send:</p>
<pre><code class="language-bash"># Delete a disposable post while keeping its related gallery records.
curl -sS "$API_URL?q=v1-alpha/posts/delete/&amp;id=$POST_ID" \
  -H "X-Couch-API-Token: $API_TOKEN" \
  -H 'Content-Type: application/json' \
  -d '{"reverse_relations":{"gallery":"keep"}}' \
  | jq</code></pre>
<p class="example-output">Example output (shortened):</p>
<pre><code class="language-json">{
  "success": true,
  "reverseRelationPolicy": {"gallery": "keep"},
  "relatedRecords": {
    "records": [],
    "complete": false,
    "truncated": false,
    "candidateLimit": 1000,
    "scope": "Accessible records found through configured reverse-relation fields before deletion; not a complete file-reference search."
  }
}</code></pre>
<p>After deleting, inspect <code>reverseRelationPolicy</code> for the effective choice and <code>relatedRecords</code> for a pre-delete snapshot of accessible records reached through configured reverse-relation fields. Gallery entries include image and thumbnail URLs when available. Check <code>scope</code>, <code>candidateLimit</code>, and <code>truncated</code> too: reaching the 1,000-candidate limit conservatively sets <code>truncated</code> to true. The snapshot can omit inaccessible records, unsupported or invalid relations, direct file references, and concurrent changes. Treat it as a starting point for review, not proof that a file is safe to delete; <code>complete</code> is always false.</p>
<p>Omitted reverse-relation fields default to <code>keep</code>. Invalid JSON, unknown fields, and invalid actions are rejected. <code>delete</code> is recognized as a requested policy but currently returns HTTP 409 without deleting anything: safe cascading deletion and gallery-file preservation are not implemented yet. Default and explicit keep were tested with disposable posts; each was also tested with an image-less related gallery record, which survived while Couch removed its link to the deleted post.</p>

<h2 id="repeatables">Repeatable regions: again, again!</h2>
<p>Couch repeatable regions let editors add, remove, and reorder rows of fields. The demo post has a repeatable region that happens to be called <code>highlights</code>; yours could have any name defined in its template. Let's take a look at this one: each row has a text <code>heading</code> and a textarea <code>detail</code>. Use the template's <code>posts/doc/</code> endpoint to discover its fields.</p>
<p>To replace a supported repeatable, include its name in the JSON body with an array of complete row objects. Put the rows in the order you want and include every cell as a string, with no extra cells. The array replaces the entire region; omit the field to leave it unchanged. Keep each region to at most 100 rows and 64 KiB of JSON.</p>
<pre><code class="language-bash"># Replace highlights with two ordered rows.
curl -sS "$API_URL?q=v1-alpha/posts/edit/&amp;id=$POST_ID" \
  -H "X-Couch-API-Token: $API_TOKEN" \
  -H 'Content-Type: application/json' \
  -d '{"highlights":[{"heading":"Observe","detail":"Take a closer look."},{"heading":"Record","detail":"Write down what changed."}]}' \
  | jq '.data.fields.highlights'

# Reorder by sending the full replacement array in the desired order.
curl -sS "$API_URL?q=v1-alpha/posts/edit/&amp;id=$POST_ID" \
  -H "X-Couch-API-Token: $API_TOKEN" \
  -H 'Content-Type: application/json' \
  -d '{"highlights":[{"heading":"Record","detail":"Write down what changed."},{"heading":"Observe","detail":"Take a closer look."}]}' \
  | jq '.data.fields.highlights'

# Clear all highlights.
curl -sS "$API_URL?q=v1-alpha/posts/edit/&amp;id=$POST_ID" \
  -H "X-Couch-API-Token: $API_TOKEN" \
  -H 'Content-Type: application/json' \
  -d '{"highlights":[]}' \
  | jq '.data.fields.highlights'</code></pre>
<p class="example-output">For the first command, the selected part of the response might look like:</p>
<pre><code class="language-json">[
  {"heading": "Observe", "detail": "Take a closer look."},
  {"heading": "Record", "detail": "Write down what changed."}
]</code></pre>
<p>Use <code>posts/doc/</code> to inspect <code>repeatable_cells</code> and field capabilities. Only repeatables with text and textarea cells are currently writable; other schemas are rejected. Validation behavior with conditional or required cells, other Couch versions, and addon side effects needs further testing.</p>

<h2 id="mosaics">A peek at the mosaic</h2>
<p>Let's admire the tiles! Set <code>POST_ID</code> to a post with content blocks, then run the request below. Look at each row's <code>id</code>, <code>type</code>, <code>label</code>, and <code>fields</code>; rows appear in mosaic order. In the demo, <code>text_block</code> tiles have <code>heading</code> and rich-text <code>body</code>, while <code>image_block</code> tiles have <code>image</code> and <code>caption</code>.</p>
<pre><code class="language-bash"># Inspect the selected post's mosaic rows.
curl -sS "$API_URL?q=v1-alpha/posts/&amp;id=$POST_ID" \
  -H "X-Couch-API-Token: $API_TOKEN" \
  | jq '.data[0].fields.content_blocks.rows'</code></pre>
<p class="example-output">Example output for a post with a text block (values vary by content):</p>
<pre><code class="language-json">[
  {"id": "456", "type": "text_block", "label": "Text block",
   "fields": {"heading": "A closer look", "body": "&lt;p&gt;More detail.&lt;/p&gt;"}}
]</code></pre>
<h3>Give those tiles a shuffle</h3>
<p>To reorder existing tiles, first read the mosaic rows above and note every returned tile <code>id</code>. Then send the complete list of those IDs, as strings, in the order you want. Replace the example IDs with IDs belonging to the same record and mosaic:</p>
<pre><code class="language-bash">curl -sS "$API_URL?q=v1-alpha/posts/edit/&amp;id=$POST_ID" \
  -H "X-Couch-API-Token: $API_TOKEN" \
  -H 'Content-Type: application/json' \
  -d '{"content_blocks":["789","456"]}' \
  | jq '.data.fields.content_blocks.rows'</code></pre>
<p>That's a reorder, not a replacement: include every existing tile exactly once. The API rejects missing, duplicate, unknown, or extra IDs. You can reorder up to 100 tiles on an existing record. An empty array is accepted only for a mosaic that is already empty. Omit the mosaic field to leave it unchanged.</p>
<p>Tile IDs are Couch page IDs and tiles can be shared; don't directly edit their database records. The API verifies the saved order in the response, but a mismatch can be reported after changes have already been applied. Read the record before retrying. Reordering has been tested on disposable tiles in the local CouchCMS 2.4 setup.</p>
<h3>Add a text block</h3>
<p>To append one new tile, use its type name from the template documentation and supply every field. Tile types made of text, textarea, richtext, image, and file fields are supported; image and file values can be external HTTP(S) URLs, validated local upload URLs, or empty. This example uses the demo's <code>text_block</code>:</p>
<pre><code class="language-bash">curl -sS "$API_URL?q=v1-alpha/posts/edit/&amp;id=$POST_ID" \
  -H "X-Couch-API-Token: $API_TOKEN" \
  -H 'Content-Type: application/json' \
  -d '{"content_blocks":{"append":{"type":"text_block","fields":{"heading":"Hello!","body":"&lt;p&gt;A new block.&lt;/p&gt;"}}}}' \
  | jq '{mosaicAppend, blocks: .data.fields.content_blocks.rows}'</code></pre>
<p>The response includes the new tile ID in <code>mosaicAppend</code>. One append per request is supported, on existing records with fewer than 100 tiles. Text is sanitized like other API writes. Admin-form validation and every possible tile configuration are not guaranteed. Existing tiles cannot yet be attached or shared through the API.</p>
<p>Creating and attaching a tile are separate saves. If a handled error occurs after creation, the error response includes <code>mosaicAppend</code> with the tile ID. Changes may already have happened: inspect the parent and tile before retrying or cleaning up. Unexpected Couch failures can still interrupt the JSON response.</p>
<h3>Polish an existing block</h3>
<p>Read the mosaic first and replace <code>456</code> with the ID of a tile belonging to this record. Send only the fields you want to change:</p>
<pre><code class="language-bash">curl -sS "$API_URL?q=v1-alpha/posts/edit/&amp;id=$POST_ID" \
  -H "X-Couch-API-Token: $API_TOKEN" \
  -H 'Content-Type: application/json' \
  -d '{"content_blocks":{"edit":{"id":"456","fields":{"heading":"A fresh heading"}}}}' \
  | jq '{mosaicEdit, blocks: .data.fields.content_blocks.rows}'</code></pre>
<p>A tile edit must be the only posted content field (plus optional <code>image_imports</code>). It supports tile types containing text, image, and file fields and rejects tiles with more than one reference, so a shared tile is not deliberately changed for another record. Image and file writes accept external HTTP(S) URLs, validated local upload URLs, or an empty string; local image files can be changed in place by Couch. This check is not a concurrency guarantee. The response includes <code>mosaicEdit</code>; if a handled error occurs after the tile save starts, inspect the record before retrying because the tile may already have changed.</p>
<h3>Import a tile image</h3>
<p>To copy an image into uploads when appending or editing a tile, use the same allowlisted HTTPS import rules as ordinary image fields. Name the tile field using <code>mosaic_field.image_field</code> in <code>image_imports</code>:</p>
<pre><code class="language-bash">curl -sS "$API_URL?q=v1-alpha/posts/edit/&amp;id=$POST_ID" \
  -H "X-Couch-API-Token: $API_TOKEN" \
  -H 'Content-Type: application/json' \
  -d '{"content_blocks":{"append":{"type":"image_block","fields":{"image":"https://images.example.com/photo.jpg","caption":"A photo"}}},"image_imports":{"content_blocks.image":"posts/2026"}}' \
  | jq '{mosaicAppend, imageImport, blocks: .data.fields.content_blocks.rows}'</code></pre>
<p>Replace the URL with one from a configured <code>K_API_IMAGE_FETCH_HOSTS</code> hostname. One image import is supported per request. An edit uses the same <code>image_imports</code> key with the <code>edit</code> form above. If saving fails after persistence begins, a copied file or tile may remain; inspect <code>imageImport</code>, the tile and the parent before retrying.</p>
<h3>Remove a block</h3>
<p><strong>Removal can permanently delete tile content.</strong> Replace <code>456</code> with the ID of an existing supported tile in this mosaic, and send no other fields:</p>
<pre><code class="language-bash">curl -sS "$API_URL?q=v1-alpha/posts/edit/&amp;id=$POST_ID" \
  -H "X-Couch-API-Token: $API_TOKEN" \
  -H 'Content-Type: application/json' \
  -d '{"content_blocks":{"remove":"456"}}' \
  | jq '{mosaicRemove, blocks: .data.fields.content_blocks.rows}'</code></pre>
<p>Couch detaches the tile and updates its reference count. If it becomes unreferenced, Couch's mosaic garbage collector can delete the tile page later. Associated files may be affected or left behind; this API does not garbage-collect unused images. Do not use this as an archive or expect undo. Shared tiles may remain attached elsewhere. Tiles containing unsupported field types remain blocked. A handled failure after the parent save begins includes <code>mosaicRemove</code>; inspect the parent before retrying.</p>
<p>During template discovery, the API validates the mosaic schema format it understands. An invalid or unsupported schema returns HTTP 503 instead of proceeding with incomplete metadata; because discovery covers multiple visible templates, this can affect other routes too. Check the site's installed mosaic addon and template configuration before retrying. This validation does not replace a security review of Couch or its addons.</p>
<h3>Build several blocks at once</h3>
<p>A <code>build</code> array creates 1–50 new tiles in order. It works when creating a parent record or editing an existing one. Each tile supplies its type and all its supported text, textarea, richtext, or image fields; images use external URLs. For example, to create a new post with two blocks:</p>
<pre><code class="language-bash">curl -sS "$API_URL?q=v1-alpha/posts/create/" \
  -H "X-Couch-API-Token: $API_TOKEN" \
  -H 'Content-Type: application/json' \
  -d '{"k_page_title":"Built post","k_page_name":"built-post","content_blocks":{"build":[{"type":"text_block","fields":{"heading":"First","body":"&lt;p&gt;Hello&lt;/p&gt;"}},{"type":"image_block","fields":{"image":"https://example.com/photo.jpg","caption":"Second"}}]}}' \
  | jq '{mosaicBuild, data}'</code></pre>
<p>For an existing post, use the same <code>build</code> object on the edit route. It appends by default; add <code>"position": 0</code> to insert at the beginning, or another zero-based position up to the existing tile count. The resulting mosaic is limited to 100 tiles. Build supports one mosaic field per request and cannot be combined with <code>image_imports</code>; instead, import images beforehand and pass their returned local URLs. Nested mosaics within tiles are not supported.</p>
<p>The API creates the parent first, creates tile pages through nested Couch persistence, then attaches the successful tiles in order. <code>mosaicBuild</code> reports the parent ID, created tile IDs with their input indexes, failures, and whether the attachment save succeeded. A handled failure returns HTTP 409 and may leave a parent or tiles saved; successfully created tiles may still be attached. Inspect the result and parent before retrying. Unexpected Couch failures may bypass the JSON response.</p>

<h2 id="errors">A few important guardrails</h2>
<p>Even the best adventures have guardrails. Inspect the HTTP status as well as the JSON <code>success</code> and <code>message</code>. API-generated aborts default to 400, including a missing required ID; a missing or invalid token returns 401, unknown routes or nonexistent IDs can return 404, and wrong write methods 405. Couch or addon failures can still bypass the JSON error format.</p>
<pre><code class="language-bash"># Show response headers for a request without a token.
curl -i "$API_URL?q=v1-alpha/templates/"</code></pre>
<ul>
    <li>The intended access baseline is what a Couch administrator can access. Template discovery is capped at administrator level; ID reads and list candidates are checked against Couch's inherited page/folder access level. Field, action, and other permission rules are incomplete. Do not assume the API currently matches Couch admin permissions.</li>
    <li>A token does not create a Couch admin user. Couch persistence may still use the current session's actual access level, so token-only writes to restricted content can fail even when a Couch administrator could perform them. Other administrative action rules still need review.</li>
    <li>Deletion returns HTTP 409 if a page has drafts. Gallery record deletion is temporarily blocked with HTTP 409: the installed Couch version can unlink a gallery image and its thumbnails without checking for other references, and that file removal occurs after its database commit. The blocked response includes the still-existing record in <code>data</code>, including its image, thumbnail, and direct relation field values when available. It is not a reverse-reference report and does not prove an asset is unused. Draft checks and deletion are not currently guaranteed atomic against concurrent changes.</li>
    <li>Regular <code>file</code> fields accept external HTTP(S) URLs and readable local URLs under <code>uploads/file/</code>, including its <code>secure/</code> subdirectory. File fields inside mosaics are also supported experimentally. A URL in <code>secure/</code> is only protected if the web server enforces the directory's access rules; use Couch's cloaked-link mechanism as appropriate.</li>
    <li>Standalone <code>POST v1-alpha/import/file/</code> accepts the same <code>{"url":"…","directory":"…"}</code> shape as image imports, but uses a separate <code>K_API_FILE_FETCH_HOSTS</code> pipe-separated hostname allowlist. It accepts up to 10 MiB of PDF, TXT, CSV, JPEG, PNG, GIF, or WebP when the URL extension and detected MIME type match. These checks are not a comprehensive content-security guarantee. Use <code>secure/…</code> as the destination for a protected-directory file, and verify that the web server actually blocks direct access; the presence of an <code>.htaccess</code> file alone does not prove enforcement. The API returns the physical URL to the authenticated caller, not a cloaked download link.</li>
    <li>Couch <code>securefile</code> attachment uploads are experimental. The addon stores attachments separately from <code>uploads/file/secure/</code>; the local demo server served a physical attachment URL without authentication. Web-server configuration determines whether direct access is blocked, so verify it before treating attachments as confidential.</li>
    <li>To upload a <code>securefile</code> to an existing record, POST multipart data with one file named <code>file</code> to <code>v1-alpha/posts/securefile/&amp;id=123&amp;field=attachment</code>, replacing the template, ID, and field name. Couch's native attachment handler applies the field's extension and size restrictions. The response returns attachment metadata, not a public download URL. Replacing a field can orphan its previous attachment; this endpoint does not yet provide attachment download links or clearing. Couch's addon also performs a global cleanup of attachments orphaned for over six hours during a save. The API refuses to start if it detects such attachments, though that check is not atomic.</li>
    <li>File-byte uploads to ordinary <code>file</code> fields, direct reverse-relation writes, attaching existing mosaic tiles, sharing, and writes to tiles with unsupported field types are not supported. Mosaic writes with supported text, file, and image fields, allowlisted file and image imports, and ordinary relation writes are experimental.</li>
    <li>Response shapes and capability reporting are experimental. Mosaic creation and bulk placement support one level of new tiles, not nested mosaics or bulk image imports.</li>
    <li>Do not assume a failed Couch/addon operation is always atomic or returns JSON. Use backups and disposable test content.</li>
</ul>
</body>
</html>
