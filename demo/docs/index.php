<!doctype html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>CouchCMS API documentation</title>
    <script src="../theme.js"></script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.7.2/css/all.min.css">
    <link rel="stylesheet" href="../theme.css">
    <style>
        body { max-width: 850px; margin: 3rem auto; padding: 0 1.25rem; font: 16px/1.6 system-ui, sans-serif; color: var(--page-text); background: var(--page-bg); }
        a { color: var(--link-color); } h1, h2 { line-height: 1.2; } h2 { margin-top: 2.5rem; }
        pre { padding: 1rem; overflow: auto; background: #18372e; color: #f5f6ef; border-radius: .5rem; }
        code { font-family: ui-monospace, monospace; } table { border-collapse: collapse; width: 100%; }
        th, td { text-align: left; vertical-align: top; padding: .5rem; border-bottom: 1px solid var(--border-color); }
        .warning { padding: 1rem; background: var(--warning-bg); border-left: 4px solid var(--warning-border); }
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
<p>A beta HTTP API for discovering CouchCMS templates and reading or modifying their pages. The examples below use the demo's <code>posts.php</code> template.</p>

<div class="warning"><strong>Development use only.</strong> This API is under review. Its delete route can be invoked with a GET request, response success flags are not reliable for every error, and its write handling can strip HTML or omit empty values. Do not expose it to untrusted users or production traffic without a security review.</div>

<h2>Setup and authentication</h2>
<p>Place <code>api.php</code> at the site root. Enable both the Routes and DataBound Forms addons in the site's <code>kfunctions.php</code>, and register the API template by visiting it as a super admin. The demo setup copies the repository's API file into the demo; recopy it when testing later changes.</p>
<p>A logged-in Couch user with access level 7 or higher can call the API using their session. Alternatively, configure <code>K_API_TOKEN</code> in Couch's private configuration and send its value as the <code>api_key</code> form parameter. Keep the token secret, use HTTPS, and avoid putting it in URLs or browser code.</p>
<pre><code>require_once( K_COUCH_DIR.'addons/routes/routes.php' );
require_once( K_COUCH_DIR.'addons/data-bound-form/data-bound-form.php' );

// In couch/config.php, set a unique secret:
define( 'K_API_TOKEN', 'your-secret-token' );</code></pre>

<h2>Routes</h2>
<p>Without pretty URLs, routes are passed in the <code>q</code> parameter. Template route names are derived from the PHP filename without its extension.</p>
<table>
    <thead><tr><th>Route</th><th>Purpose</th></tr></thead>
    <tbody>
        <tr><td><code>v0/index/</code></td><td>API overview and routes.</td></tr>
        <tr><td><code>v0/templates/</code></td><td>List templates and basic field metadata.</td></tr>
        <tr><td><code>v0/posts/doc/</code></td><td>Inspect the posts template's fields.</td></tr>
        <tr><td><code>v0/posts/</code></td><td>List posts; add <code>&amp;id=123</code> for one page.</td></tr>
        <tr><td><code>v0/posts/create/</code></td><td>Create a page from POSTed fields.</td></tr>
        <tr><td><code>v0/posts/edit/&amp;id=123</code></td><td>Edit a page using POSTed fields.</td></tr>
        <tr><td><code>v0/posts/delete/&amp;id=123</code></td><td>Delete a page. This is destructive and currently does not enforce POST.</td></tr>
    </tbody>
</table>

<h2>Examples</h2>
<p>Set <code>API_URL</code> to the site's full <code>api.php</code> URL and <code>API_TOKEN</code> to its configured token. Form data is sent via POST, including for authenticated reads.</p>
<pre><code># Inspect fields and list posts
curl -sS --data-urlencode "api_key=$API_TOKEN" "$API_URL?q=v0/posts/doc/"
curl -sS --data-urlencode "api_key=$API_TOKEN" "$API_URL?q=v0/posts/&amp;limit=10"

# Create a post
curl -sS --data-urlencode "api_key=$API_TOKEN" \
  --data-urlencode "k_page_title=Example post" \
  --data-urlencode "summary=An example summary." \
  "$API_URL?q=v0/posts/create/"

# Edit an existing post (replace 123 with its ID)
curl -sS --data-urlencode "api_key=$API_TOKEN" \
  --data-urlencode "summary=Updated summary." \
  "$API_URL?q=v0/posts/edit/&amp;id=123"</code></pre>

<h2>Current limitations</h2>
<ul>
    <li>List defaults to 10 items and rejects limits over 100. It accepts <code>offset</code>, <code>order</code>, <code>keywords</code>, <code>future_entries</code>, and custom-field filters such as <code>where=field.eq.value</code>; filter support is limited.</li>
    <li>Write fields are collected from form POST values. Empty or false-like values may be ignored, and HTML submitted in a richtext summary was stripped during a demo test.</li>
    <li>The implementation attempts create, edit, and delete, but support for individual field types and static templates has not been fully verified. Back up data and test against a disposable site.</li>
    <li>Errors do not consistently use HTTP error status codes. An unmatched route may return <code>success: true</code>; inspect the message and expected data.</li>
</ul>
<p>See the <a href="https://github.com/GroveOS/couchcms-api">repository</a> for source and updates.</p>
</body>
</html>
