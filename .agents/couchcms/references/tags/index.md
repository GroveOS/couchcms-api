# CouchCMS Tag Index

This index lists all drafted tag references in this skill. Each row links to a dedicated tag page.

| Tag | Brief | Details |
|---|---|---|
| `<cms:abort>` | Halts execution immediately - similar to PHP `die()`. | [abort.md](abort.md) |
| `<cms:add>` | Accepts two parameters and outputs their sum. | [add.md](add.md) |
| `<cms:addslashes>` | Escapes quotes in a string by adding backslashes. | [addslashes.md](addslashes.md) |
| `<cms:archives>` | Enumerates archive periods for a clonable template. | [archives.md](archives.md) |
| `<cms:block>` | Defines a named placeholder used by snippet inheritance. | [block.md](block.md) |
| `<cms:block_parent>` | Injects parent block content while overriding in a child. | [block_parent.md](block_parent.md) |
| `<cms:breadcrumbs>` | Outputs linked folder hierarchy breadcrumbs. | [breadcrumbs.md](breadcrumbs.md) |
| `<cms:break>` | Aborts a `<cms:each>` loop early. | [break.md](break.md) |
| `<cms:calendar>` | Renders an events calendar for clonable templates. | [calendar.md](calendar.md) |
| `<cms:call>` | Invokes a function defined by `<cms:func>`. | [call.md](call.md) |
| `<cms:capture>` | Buffers enclosed output into a variable. | [capture.md](capture.md) |
| `<cms:cloak_email>` | Outputs JavaScript-obfuscated mailto links. | [cloak_email.md](cloak_email.md) |
| `<cms:cloak_url>` | Generates obfuscated proxy URLs with optional controls. | [cloak_url.md](cloak_url.md) |
| `<cms:comments>` | Iterates published comments for a page/template. | [comments.md](comments.md) |
| `<cms:concat>` | Joins multiple values into one string. | [concat.md](concat.md) |
| `<cms:config_form_view>` | Customizes template form view in admin. | [config_form_view.md](config_form_view.md) |
| `<cms:config_list_view>` | Customizes cloned-page list view in admin. | [config_list_view.md](config_list_view.md) |
| `<cms:content_type>` | Sets HTTP `Content-Type` for response output. | [content_type.md](content_type.md) |
| `<cms:date>` | Formats date/time values using PHP-style formats. | [date.md](date.md) |
| `<cms:decr>` | Decrements a variable in place. | [decr.md](decr.md) |
| `<cms:delete_cookie>` | Deletes a cookie set by `<cms:set_cookie>`. | [delete_cookie.md](delete_cookie.md) |
| `<cms:delete_session>` | Deletes a session variable set by `<cms:set_session>`. | [delete_session.md](delete_session.md) |
| `<cms:div>` | Divides first parameter by second and outputs result. | [div.md](div.md) |
| `<cms:dropdownfolders>` | Outputs a ready-made folder `<select>` dropdown. | [dropdownfolders.md](dropdownfolders.md) |
| `<cms:dump>` | Debug output for current variable scope. | [dump.md](dump.md) |
| `<cms:dump_all>` | Debug output for all nested scopes. | [dump_all.md](dump_all.md) |
| `<cms:each>` | Iterates over delimited strings or array-like values. | [each.md](each.md) |
| `<cms:else>` | False branch for `<cms:if>`. | [else.md](else.md) |
| `<cms:else_if>` | Additional branch condition within `<cms:if>`. | [else_if.md](else_if.md) |
| `<cms:embed>` | Includes and executes a snippet file. | [embed.md](embed.md) |
| `<cms:entries>` | Iterates DataBound Form entries (rows). | [entries.md](entries.md) |
| `<cms:excerpt>` | Truncates text content to word/char limits. | [excerpt.md](excerpt.md) |
| `<cms:excerpthtml>` | Truncates HTML while preserving valid markup. | [excerpthtml.md](excerpthtml.md) |
| `<cms:exists>` | Checks whether a snippet file/folder exists. | [exists.md](exists.md) |
| `<cms:extends>` | Declares snippet inheritance from a parent. | [extends.md](extends.md) |
| `<cms:field>` | Defines a field inside `<cms:form>`. | [field.md](field.md) |
| `<cms:fieldset>` | Groups form fields visually as a fieldset. | [fieldset.md](fieldset.md) |
| `<cms:folder>` | Defines a virtual folder for clonable templates. | [folder.md](folder.md) |
| `<cms:folders>` | Iterates folders for a template. | [folders.md](folders.md) |
| `<cms:form>` | Wraps Couch-managed forms with validation flow. | [form.md](form.md) |
| `<cms:func>` | Defines reusable Couch function blocks. | [func.md](func.md) |
| `<cms:func_exists>` | Checks whether a named function is registered. | [func_exists.md](func_exists.md) |
| `<cms:get>` | Resolves a variable by dynamic variable name. | [get.md](get.md) |
| `<cms:get_cookie>` | Gets a cookie value. | [get_cookie.md](get_cookie.md) |
| `<cms:get_custom_field>` | Deprecated; use `<cms:get_field>` instead. | [get_custom_field.md](get_custom_field.md) |
| `<cms:get_field>` | Fetches any field/system value by template/page. | [get_field.md](get_field.md) |
| `<cms:get_flash>` | Retrieves one-time flash values. | [get_flash.md](get_flash.md) |
| `<cms:get_session>` | Retrieves PHP session variables. | [get_session.md](get_session.md) |
| `<cms:google_map>` | Embeds a Google Map by address or coordinates. | [google_map.md](google_map.md) |
| `<cms:gpc>` | Safely reads GET/POST/COOKIE values. | [gpc.md](gpc.md) |
| `<cms:gravatar>` | Renders Gravatar image for an email address. | [gravatar.md](gravatar.md) |
| `<cms:hide>` | Executes enclosed tags but suppresses output. | [hide.md](hide.md) |
| `<cms:html_encode>` | Escapes HTML-sensitive characters to entities. | [html_encode.md](html_encode.md) |
| `<cms:if>` | Core conditional tag for truthy/falsy checks. | [if.md](if.md) |
| `<cms:ignore>` | Ignores enclosed code entirely. | [ignore.md](ignore.md) |
| `<cms:incr>` | Increments a variable in place. | [incr.md](incr.md) |
| `<cms:input>` | Field control tag used inside `<cms:form>`. | [input.md](input.md) |
| `<cms:is_ancestor>` | Tests folder ancestry relationships. | [is_ancestor.md](is_ancestor.md) |
| `<cms:link>` | Generates canonical URL for template/page/folder/archive. | [link.md](link.md) |
| `<cms:listfolders>` | Outputs a quick folder `<ul>` navigation list. | [listfolders.md](listfolders.md) |
| `<cms:log>` | Appends debug/application text to a log file. | [log.md](log.md) |
| `<cms:match_route>` | Matches URL against custom route definitions. | [match_route.md](match_route.md) |
| `<cms:menu>` | Renders nested-page tree navigation HTML. | [menu.md](menu.md) |
| `<cms:mod>` | Outputs remainder from division (modulo). | [mod.md](mod.md) |
| `<cms:mul>` | Multiplies two values. | [mul.md](mul.md) |
| `<cms:nested_crumbs>` | Breadcrumbs for nested page trees. | [nested_crumbs.md](nested_crumbs.md) |
| `<cms:nested_pages>` | Low-level nested-pages iteration/control. | [nested_pages.md](nested_pages.md) |
| `<cms:pages>` | Iterates pages from a clonable template query. | [pages.md](pages.md) |
| `<cms:process_comment>` | Persists submitted comments in form workflows. | [process_comment.md](process_comment.md) |
| `<cms:query>` | Executes raw SQL SELECT and iterates rows. | [query.md](query.md) |
| `<cms:querystring>` | Appends query parameters to URLs safely. | [querystring.md](querystring.md) |
| `<cms:redirect>` | Sends browser redirect (302/301). | [redirect.md](redirect.md) |
| `<cms:related_pages>` | Iterates pages linked by `relation` fields. | [related_pages.md](related_pages.md) |
| `<cms:repeat>` | Repeats enclosed block fixed number of times. | [repeat.md](repeat.md) |
| `<cms:repeatable>` | Defines repeatable row-like editable groups. | [repeatable.md](repeatable.md) |
| `<cms:reverse_related_pages>` | Reverse lookup for relation-linked pages. | [reverse_related_pages.md](reverse_related_pages.md) |
| `<cms:route>` | Defines custom route paths on routable templates. | [route.md](route.md) |
| `<cms:route_constraints>` | Regex constraints for route placeholders. | [route_constraints.md](route_constraints.md) |
| `<cms:route_link>` | Generates URL for named custom route. | [route_link.md](route_link.md) |
| `<cms:route_validators>` | Validator-based route placeholder constraints. | [route_validators.md](route_validators.md) |
| `<cms:search>` | Searches indexed page content. | [search.md](search.md) |
| `<cms:search_form>` | Renders a form for search submissions. | [search_form.md](search_form.md) |
| `<cms:send_mail>` | Sends email from template context. | [send_mail.md](send_mail.md) |
| `<cms:set>` | Creates or updates variables by scope. | [set.md](set.md) |
| `<cms:set_cookie>` | Sets browser cookies. | [set_cookie.md](set_cookie.md) |
| `<cms:set_flash>` | Sets one-request flash data. | [set_flash.md](set_flash.md) |
| `<cms:set_session>` | Sets PHP session variables. | [set_session.md](set_session.md) |
| `<cms:show>` | Outputs variable or literal values. | [show.md](show.md) |
| `<cms:show_repeatable>` | Iterates rows in repeatable regions. | [show_repeatable.md](show_repeatable.md) |
| `<cms:sub>` | Subtracts second parameter from first. | [sub.md](sub.md) |
| `<cms:tag_exists>` | Checks whether a Couch tag exists. | [tag_exists.md](tag_exists.md) |
| `<cms:template>` | Declares template configuration and behavior. | [template.md](template.md) |
| `<cms:templates>` | Iterates all templates and metadata. | [templates.md](templates.md) |
| `<cms:thumbnail>` | Generates thumbnail URL from source image. | [thumbnail.md](thumbnail.md) |
| `<cms:trim>` | Trims leading/trailing whitespace. | [trim.md](trim.md) |
| `<cms:validate>` | Validates values against named rules. | [validate.md](validate.md) |
| `<cms:weeks>` | Iterates weeks in parent calendar context. | [weeks.md](weeks.md) |
| `<cms:zebra>` | Cycles values for alternating output states. | [zebra.md](zebra.md) |
