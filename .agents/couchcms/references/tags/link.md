# `link`

Generates the correct URL for any view of a clonable template — home/list view, page view, folder view, or archive view — respecting whether pretty URLs are enabled or not. Always use this tag instead of hard-coding URLs, as URL format changes between pretty-URL and non-pretty-URL configurations.

---

## Syntax

``html
<!-- Home/list view of a template -->
<cms:link masterpage='news.php' />

<!-- Page view (single page) -->
<cms:link masterpage='news.php' page='first-news-item' />

<!-- Folder view -->
<cms:link masterpage='news.php' folder='entertainment' />

<!-- Archive views -->
<cms:link masterpage='news.php' year='2010' />
<cms:link masterpage='news.php' year='2010' month='8' />
<cms:link masterpage='news.php' year='2010' month='8' day='17' />
``

**Priority when multiple parameters are supplied:** page view > folder view > archive view > home view.

---

## Parameters

| Parameter | Description |
|-----------|-------------|
| `masterpage` | **(Required)** The template to generate a link for. |
| `page` | Name (slug) of a cloned page — produces a page-view URL. |
| `folder` | Name of a folder — produces a folder-view URL. |
| `year` | Four-digit year — produces an archive-view URL. |
| `month` | Month number (1–12) — combined with `year` for monthly archive. |
| `day` | Day number — combined with `year` + `month` for daily archive. |

---

## Variables Set

This tag is self-closing and sets no variables of its own.

---

## Example — navigation links

``html
<a href="<cms:link masterpage='blog.php' />">All Posts</a>
<a href="<cms:link masterpage='blog.php' folder='travel' />">Travel</a>
<a href="<cms:link masterpage='blog.php' page='my-first-post' />">My First Post</a>
``

---

## Related Tags

- [pages](pages.md) — exposes `k_page_link` for each page automatically
- [folders](folders.md) — exposes `k_folder_link` for each folder automatically
- [archives](archives.md) — exposes `k_archive_link` for each archive period