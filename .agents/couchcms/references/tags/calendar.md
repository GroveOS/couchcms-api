# Tag: calendar

Renders an events calendar for a clonable template, iterating over weeks and days in a given month. Exposes variables about each day so you can build custom calendar HTML and highlight days that have published pages.

See also: [Core Concepts - Events Calendar](https://simonwpt.github.io/CouchDocs/concepts/events-calendar.html)

## Syntax

``html
<cms:calendar masterpage='events.php' year=k_curr_year month=k_curr_month week_starts_from='monday'>
  <cms:weeks>
    <tr>
      <cms:days>
        <td>
          <cms:if k_day_has_pages>
            <a href="<cms:show k_day_link />"><cms:show k_day /></a>
          <cms:else />
            <cms:show k_day />
          </cms:if>
        </td>
      </cms:days>
    </tr>
  </cms:weeks>
</cms:calendar>
``

## Parameters

| Parameter | Description | Default |
|---|---|---|
| `masterpage` | Template whose pages populate the calendar | Current template |
| `year` | Year to display (4-digit) | Current year |
| `month` | Month to display (1–12) | Current month |
| `week_starts_from` | First day of the week: `sunday` or `monday` | `sunday` |
| `show_future_entries` | Set to `'1'` to include pages with future publish dates | `0` |

## Variables Set

Set on the `<cms:calendar>` tag itself:

| Variable | Description |
|---|---|
| `k_prev_calendar_date` | Date of the previous month |
| `k_next_calendar_date` | Date of the next month |
| `k_calendar_date` | First date of the currently displayed month |

Set within `<cms:days>` (child tag):

| Variable | Description |
|---|---|
| `k_day` | Day number (1–31) |
| `k_day_date` | Full date of this day |
| `k_day_link` | Archive link for this day |
| `k_day_has_pages` | `1` if pages exist on this day, else `0` |
| `k_is_today` | `1` if this day is today |
| `k_is_current_month` | `1` if this day is in the displayed month |

## Related Tags
- `weeks`
- `days`
- `pages`