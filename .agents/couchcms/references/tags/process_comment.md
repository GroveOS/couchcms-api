# Tag: process_comment

Inserts a submitted comment into the database when called on successful form submission, setting a success or error variable in the calling tag's context.

## Syntax

```html
<cms:process_comment />
```

## Parameters

None — this tag does not accept any parameters.

## Examples

### Handling comment form submission
```html
<cms:form method='post' anchor='0'>
    <cms:if k_process_comment_success >
        <p>Your comment has been submitted.</p>
    </cms:if>
    <cms:if k_process_comment_error >
        <p>There was an error submitting your comment.</p>
    </cms:if>

    <cms:process_comment />

    <!-- form fields here -->
</cms:form>
```

## Variables Set

This tag is self-closing and sets the following variables in the context of its calling (parent) tag:

- `k_process_comment_success` — Set if the comment was successfully inserted into the database.
- `k_process_comment_error` — Set if the comment insertion failed.

## Related Tags
- `comments`
