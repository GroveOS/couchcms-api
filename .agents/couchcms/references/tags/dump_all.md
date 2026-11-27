# Tag: dump_all

Debugging tool. Outputs all variables from **every context in the hierarchy** leading to the current location — root globals plus each enclosing tag's variables, stacked up. Use this to confirm that a variable is actually available at a given point, regardless of which tag in the ancestry set it.

For contrast, `<cms:dump>` shows only variables set by the immediately enclosing tag.

## Syntax

``html
<cms:dump_all />
``

## Parameters
None.

## Example

``html
<cms:folders masterpage='news.php'>
    <cms:pages masterpage='news.php' folder=k_folder_name>
        <cms:dump_all />
        <!-- Outputs: root globals → folders variables → pages variables -->
    </cms:pages>
</cms:folders>
``

This is particularly useful when a `<cms:show>` isn't finding a variable and you need to verify the full scope chain.

## Variables Set
None (self-closing tag).

## Related Tags
- `dump`