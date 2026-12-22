# Settings reference

> [!TIP]
> **In short:** every setting under **Settings → Simple Posts Ticker**, with
> its default and the shortcode attribute that changes it for one ticker.

## The screen

- The **Preview** shows the ticker with your changes before you save. **Replay**
  starts it again.
- **Save Changes**, Ctrl+S or ⌘S saves all tabs at once. The bar at the bottom
  says when there are unsaved changes.
- A value that is not valid, such as the size `abc`, is replaced when you save.
  The bar at the bottom tells you.
- Some settings appear only when another setting needs them.
- Each tab has its own address, for example `#motion`.

## Content tab

| Setting | Default | Attribute |
| --- | --- | --- |
| **Post type** | Posts | `post_type` |
| **Categories** (for posts) | None: all categories | `category` |
| **Number of posts** | 5 | `num_posts` |
| **Order by** | Published date | `order_by` |
| **Order** | Descending (newest first) | `order` |
| **Link the titles** | On | `hyperlink` |
| **Open links in** | The same tab | `target` |
| **Add nofollow** | Off | `no_follow` |
| Post info: **Show** | Nothing | `post_info` |
| Post info: **Position** | After the title | `post_info_position` |
| Post info: **Separator** | ` - ` | `post_info_sep` |
| Post info: **Info color** | Color of the title | `post_info_colour` |
| When no posts match: **Show** | Nothing | `no_content` |
| When no posts match: **Message** | There are no matching posts to show | `no_content_text` |

More: [Choose the posts](../using-the-ticker/choose-posts.md).

## Label tab

| Setting | Default | Attribute |
| --- | --- | --- |
| **Show the label** | On | `show_label` |
| **Text** | Latest Posts | `label_text` |
| **Position** | Left | `label_position` |
| **Text color** | Theme color | `label_colour` |
| **Background color** | None | `label_bg_colour` |
| **Font size** | `100%` | `label_text_size` |
| **Padding** | `0 10px` | `label_padding` |
| **Margin** | `0` | `label_margin` |

## Style tab

| Setting | Default | Attribute |
| --- | --- | --- |
| **Text color** | `#333333` for links, theme color for other text | `content_colour` |
| **Background color** | None | `content_bg_colour` |
| **Font size** | `100%` | `content_size` |
| **Space around each title** | `0 10px` | `content_link_padding` |
| **Padding** | `0` | `content_padding` |
| **Margin** | `0` | `content_margin` |
| **Border style** | Solid | `ticker_border` |
| **Border width** | `3px` | `ticker_border_width` |
| **Border color** | Background color of the label | `ticker_border_colour` |
| **Rounded corners** | `0px` | `ticker_border_radius` |

More: [Styling](../using-the-ticker/styling.md).

## Motion tab

| Setting | Default | Attribute |
| --- | --- | --- |
| **Direction** | Left to right | `ticker_direction` |
| **Continuous flow** | Off | `ticker_cflow` |
| **Copies** | 1 | `ticker_loop` |
| **Pause on hover** | Off | `ticker_pause` |
| **Start in view** | Off | `ticker_visible` |
| **Duration** | 5000 ms | `ticker_duration` |
| **Fixed speed** | 0 (off) | `ticker_speed` |
| **Delay before start** | 100 ms | `ticker_delay` |

More: [Movement and speed](../using-the-ticker/movement.md).

## Advanced tab

| Setting | Default |
| --- | --- |
| **Custom CSS** | Empty |
| **Delete data on uninstall** | Off |

> [!CAUTION]
> With **Delete data on uninstall** on, deleting the plugin deletes the
> settings and all Tickers. This cannot be undone.

## Shortcode tab

Ready-to-copy shortcodes and a list of all attributes. See
[Shortcode](../using-the-ticker/shortcode.md).

## Tools tab

- **Export Settings** downloads the saved settings as a `.json` file.
- **Import Settings** replaces the settings with those of such a file. Files
  from version 1.x work too. Settings that are missing or not valid get their
  default.
- **Reset Settings** goes back to the defaults. Your Tickers are kept.

> [!CAUTION]
> Import and reset replace your settings at once. Export them first if you may
> need them again.

---

**Related:** [Quick start](../getting-started/quick-start.md) ·
[Data reference](../developers/data-reference.md)
