# Tag: comments

Iterates over published comments for the current page or a specified template, exposing variables about each comment. Used to build comment listing markup.

See also: [Core Concepts - Comments](https://simonwpt.github.io/CouchDocs/concepts/using-comments.html)

## Syntax

``html
<cms:comments masterpage='blog.php' paginate='1' limit='10'>
  <div class="comment">
    <strong><cms:show k_comment_author /></strong>
    <p><cms:show k_comment /></p>
    <span><cms:show k_comment_date /></span>
  </div>
  <cms:paginator />
</cms:comments>
``

## Parameters

| Parameter | Description | Default |
|---|---|---|
| `masterpage` | Template whose comments to list | Current template |
| `page_id` | ID of a specific page to fetch comments for | — |
| `page_name` | Name (slug) of a specific page to fetch comments for | — |
| `limit` | Number of comments per page | `10` |
| `paginate` | Set to `'1'` to enable pagination | `'0'` |
| `order` | Sort order: `asc` or `desc` | `asc` |
| `startcount` | Starting value for `k_count` counter | `0` |

## Variables Set

| Variable | Description |
|---|---|
| `k_comment_id` | ID of the comment |
| `k_comment` | The comment text |
| `k_comment_author` | Name of the commenter |
| `k_comment_author_email` | Email of the commenter |
| `k_comment_author_website` | Website URL of the commenter |
| `k_comment_date` | Date the comment was posted |
| `k_comment_page_id` | ID of the page the comment belongs to |
| `k_comment_page_title` | Title of the page the comment belongs to |
| `k_comment_page_name` | Name (slug) of the page the comment belongs to |
| `k_count` | Iteration counter |
| `k_total_records` | Total number of comments matched |

Pagination variables (`k_paginated_top`, `k_paginated_bottom`, etc.) are also available when `paginate='1'`.

## Related Tags
- `process_comment`
- `pages`
- `archives`