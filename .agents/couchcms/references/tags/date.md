# Tag: date

Formats a date/time value into a human-readable string using PHP `date()`-style format characters. If no date is supplied, the current server time is used (adjusted by `K_GMT_OFFSET` in `config.php`).

## Syntax

``html
<cms:date />
<cms:date k_page_date />
<cms:date k_page_date format='jS M, Y' />
``

## Parameters

**date** — The date to format. Expected in `Y-m-d H:i:s` format (e.g. `2024-05-30 21:35:54`). All Couch date variables (`k_page_date`, `k_page_modification_date`, `k_archive_date`, etc.) are already in this format. If omitted, current date/time is used.

**format** — Format string controlling output. Default: `F d, Y` (e.g. `May 30, 2024`). Two modes are supported — non-locale-aware (PHP `date()` characters) and locale-aware (characters prefixed with `%`). The two modes cannot be mixed.

**gmt** — Set to `'1'` to output the date in GMT rather than local time.

**locale** — Locale string (e.g. `'fr_FR'`) for locale-aware format characters (those prefixed with `%`).

**charset** — Character set for locale-aware output. Default: `'UTF-8'`.

## Common Non-Locale-Aware Format Characters

| Character | Output |
|---|---|
| `d` | Day of month, 2 digits with leading zero (01–31) |
| `j` | Day of month, no leading zero (1–31) |
| `S` | Ordinal suffix for day (st, nd, rd, th) |
| `D` | Short day name (Mon–Sun) |
| `l` | Full day name (Monday–Sunday) |
| `m` | Month, 2 digits with leading zero (01–12) |
| `n` | Month, no leading zero (1–12) |
| `M` | Short month name (Jan–Dec) |
| `F` | Full month name (January–December) |
| `Y` | 4-digit year (e.g. 2024) |
| `y` | 2-digit year (e.g. 24) |
| `H` | Hour, 24h, leading zero (00–23) |
| `h` | Hour, 12h, leading zero (01–12) |
| `i` | Minutes, leading zero (00–59) |
| `s` | Seconds, leading zero (00–59) |
| `A` | AM or PM |
| `U` | Unix timestamp |

## Examples

``html
<cms:date k_page_date format='jS F, Y' />
<!-- 30th May, 2024 -->

<cms:date k_page_date format='Y-m-d' />
<!-- 2024-05-30 -->

<cms:date k_archive_date format='F Y' />
<!-- May 2024 -->

<!-- Locale-aware (French) -->
<cms:date k_page_date format='%A %d %B %Y' locale='fr_FR' />
<!-- jeudi 30 mai 2024 -->
``

## Variables Set
None (self-closing tag).

## Related Tags
- `archives`
- `pages`