# Troubleshooting

> [!TIP]
> **In short:** find your problem below. After each change, clear the cache of
> your caching plugin and reload the page.

## The page shows the text [spt-posts-ticker]

- Check that the plugin is active under **Plugins**.
- In the block editor, use a **Shortcode** block. A Code block shows the text
  as it is.

## Nothing appears

The ticker is hidden when no posts match. On the **Content** tab:

- The chosen **Post type** needs published posts.
- Clear the **Categories**.
- Set **Show** under **When no posts match** to **A message**. If the message
  appears, the ticker works and the filters match nothing.

With `include`, the posts must be of the chosen post type. For a page, add
`post_type="page"`.

A post type that is not public is never shown. A developer can
[allow it](../developers/hooks.md#spt_allowed_post_types).

## The titles do not move

- **Your device may ask for less motion.** Check "Reduce motion" (macOS, iOS),
  "Animation effects" (Windows) or "Remove animations" (Android). The ticker
  follows that setting on purpose.
- An optimization plugin may delay or combine scripts. Exclude `ticker.min.js`.
- Another script may stop with an error. Look at the browser console.

## The ticker is empty at first

The titles come in from the edge. Turn on **Start in view** on the **Motion**
tab.

## It is too fast or too slow

Set **Fixed speed** to about `60`. See
[Movement and speed](../using-the-ticker/movement.md#speed).

## My colors do not show

Your theme may have stronger CSS rules. Add a rule with `!important` to
**Custom CSS**. See [Styling](../using-the-ticker/styling.md#custom-css).

## Old posts are still shown

A caching plugin keeps a copy of the page. Clear its cache after you publish,
or shorten the time it keeps pages.

## Still stuck?

Ask in the [support forum](https://wordpress.org/support/plugin/simple-posts-ticker/).
Tell us your WordPress version, theme and the shortcode you use.

---

**Related:** [FAQ](faq.md) · [Update to 2.0](update-to-2.md)
