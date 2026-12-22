# Choose the posts

> [!TIP]
> **In short:** the **Content** tab decides which posts the ticker shows, in
> what order, and which detail stands next to each title.

## Post type and categories

1. Go to **Settings → Simple Posts Ticker** and open the **Content** tab.
2. Choose a **Post type**.
3. For posts, check one or more **Categories**. Check none to show all.
4. Set the **Number of posts**. `-1` shows every matching post.

Only published posts of public post types are shown. Drafts, private posts and
internal content such as orders never appear.

To mix post types in one ticker, use the shortcode:

```text
[spt-posts-ticker post_type="post,page"]
```

## Order

**Order by** has published date, modified date, title, number of comments and
random. **Order** turns the list around.

If your site uses a caching plugin, a random order changes only when the cache
is renewed.

## Show a detail with each title

Under **Post info**, set **Show** to the published date, modified date, author,
last editor or excerpt. Then choose its **Position**, **Separator** and
**Info color**.

- Dates use the format under **Settings → General**.
- Long titles are cut at 120 characters and excerpts at 250. Developers can
  [change both](../developers/hooks.md).
- Excerpts of posts with a password are not shown.

## When no posts match

The ticker is hidden. To show a message instead, set **Show** under **When no
posts match** to **A message**.

---

**Related:** [Your own messages](own-messages.md) · [Shortcode](shortcode.md) ·
[Settings reference](../settings/reference.md#content-tab)
