# `gravatar`

Outputs an HTML `<img>` tag pointing to the Gravatar avatar registered for a given email address at gravatar.com. If no Gravatar exists for the email, a default image is shown instead. Commonly used in comment listings to display commenter avatars.

---

## Syntax

``html
<cms:gravatar email='johndoe@gmail.com' size='60' />
``

To get just the image URL (no `<img>` tag):

``html
<cms:gravatar email='johndoe@gmail.com' size='48' link_only='1' />
``

---

## Parameters

| Parameter | Default | Description |
|-----------|---------|-------------|
| `email` | *(required)* | The email address to look up on gravatar.com. |
| `size` | `48` | Width and height of the avatar in pixels. Valid range: 1–512. |
| `default` | Gravatar's unknown user image | URL of a fallback image to show when no Gravatar is registered for the email. |
| `link_only` | `0` | Set to `1` to output only the image URL, not the full `<img>` tag. |

---

## Variables Set

This tag is self-closing and sets no variables of its own.

---

## Example — commenter avatars in a comments loop

``html
<cms:comments masterpage='blog.php' page_name=k_page_name order='asc'>
    <div class='comment'>
        <cms:gravatar email=k_comment_author_email size='40' />
        <strong><cms:show k_comment_author /></strong>
        <p><cms:show k_comment_text /></p>
    </div>
</cms:comments>
``

---

## Related Tags

- [comments](comments.md) — iterate comments, providing `k_comment_author_email` for use with this tag