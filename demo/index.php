<?php require_once('couch/cms.php'); ?>
<cms:template title='CouchCMS Demo' icon='home'>
    <cms:editable name='welcome' label='Welcome message' type='text'>CouchCMS demo is ready.</cms:editable>
</cms:template>
<!doctype html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>CouchCMS API Demo</title>
    <script src="theme.js"></script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.7.2/css/all.min.css">
    <link rel="stylesheet" href="theme.css">
    <style>
        body { margin: 0; min-height: 100vh; display: grid; place-items: center; padding: 2rem; box-sizing: border-box; font-family: system-ui, sans-serif; text-align: center; color: var(--page-text); background: var(--page-bg); }
        main { max-width: 36rem; }
        img { max-width: min(100%, 240px); max-height: 150px; object-fit: contain; }
        h1 { margin: 1.5rem 0 .75rem; font-size: clamp(2rem, 6vw, 3rem); letter-spacing: -.04em; }
        p { max-width: 480px; margin-left: auto; margin-right: auto; color: var(--muted-text); line-height: 1.6; }
        nav { display: flex; flex-wrap: wrap; justify-content: center; gap: 1.25rem; margin-top: 1.5rem; }
        a { color: var(--link-color); font-weight: 600; }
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
    <main>
        <cms:set site_logo="<cms:get_field 'logo' masterpage='settings.php' />" />
        <cms:if site_logo>
            <img src="<cms:html_encode><cms:show site_logo /></cms:html_encode>" alt="CouchCMS API logo">
        </cms:if>
        <h1>CouchCMS API</h1>
        <p>CouchCMS API provides a reusable HTTP interface for discovering templates and reading or managing content across a CouchCMS site.</p>
        <nav aria-label="Documentation">
            <a href="docs/">How the API works</a>
        </nav>
    </main>
</body>
</html>
<?php COUCH::invoke(); ?>
