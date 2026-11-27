# Tag: dump

Debugging tool. Outputs all variables set in the **immediate context** of where it is placed — i.e. only the variables belonging to the innermost enclosing tag's scope. Use this to inspect exactly which variables a specific tag sets during its iteration.

For contrast, `<cms:dump_all>` outputs variables from **all** contexts in the hierarchy up to the current location.

## Syntax

``html
<cms:dump />
``

## Parameters
None.

## Example

``html
<cms:dump />                        <!-- root context variables -->
<cms:folders masterpage='news.php'>
    <cms:dump />                    <!-- folders tag variables only -->
    <cms:pages masterpage='news.php' folder=k_folder_name>
        <cms:dump />                <!-- pages tag variables only -->
    </cms:pages>
</cms:folders>
``

Each `<cms:dump />` shows only the variables introduced at that nesting level. To see the full inherited chain at any point, use `<cms:dump_all />` instead.

## Variables Set
None (self-closing tag).

## Related Tags
- `dump_all`