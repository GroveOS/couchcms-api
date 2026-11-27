# Tag: archives

Enumerates archive periods (yearly, monthly, or daily) for a clonable template, exposing date and link variables for each period. Used to build archive navigation (e.g. "Posts from January 2024").

See also: [Core Concepts - Archives](https://simonwpt.github.io/CouchDocs/concepts/using-archives.html)

## Syntax

``html
<cms:archives masterpage='blog.php' type='monthly' order='desc'>
  <a href="<cms:show k_archive_link />">
    <cms:date k_archive_date format='F Y' /> (<cms:show k_archive_count />)
  </a>
</cms:archives>
``

## Parameters

| Parameter | Description | Default |
|---|---|---|
| `masterpage` | Template to build archives for | Current template |
| `order` | Sort order: `asc` or `desc` | — |
| `limit` | Max number of archive periods to list | — |
| `start_on` | Only list archives from this date onward | — |
| `stop_before` | Only list archives before this date | — |
| `show_future_entries` | Set to `1` to include pages with future publish dates | `0` |
| `type` | Archive granularity: `yearly`, `monthly`, or `daily` | `daily` |
| `startcount` | Starting value for the `k_count` counter variable | `0` |

## Variables Set

| Variable | Description |
|---|---|
| `k_archive_date` | Start date of the current archive period |
| `k_next_archive_date` | Start date of the next archive period |
| `k_archive_link` | URL to the archive view for this period |
| `k_archive_count` | Number of pages published in this period |
| `k_count` | Iteration counter (starts at `startcount`) |

## Related Tags
- `pages`
- `folders`
- `templates`
- `comments`