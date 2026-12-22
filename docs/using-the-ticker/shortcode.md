# Shortcode

> [!TIP]
> **In short:** `[spt-posts-ticker]` shows a ticker with your saved settings.
> Add attributes to change that one ticker.

## Examples

```text
[spt-posts-ticker]
[spt-posts-ticker num_posts="3" label_text="News" ticker_direction="left"]
[spt-posts-ticker category_name="events" label_bg_colour="#0b4f6c" label_colour="#ffffff"]
[spt-posts-ticker post_type="spt_ticker" label_text="Notice"]
[spt-posts-ticker post_info="pub_date" post_info_start="(" post_info_end=")" post_info_sep=" "]
```

You can use several tickers on one page.

An attribute you leave out uses the saved setting. So does an attribute with a
value that is not valid, such as `num_posts="many"`.

## In a theme file

```php
<?php echo do_shortcode( '[spt-posts-ticker]' ); ?>
```

## Attributes

The setting with the same job is in the
[settings reference](../settings/reference.md), with its default.

### Posts

| Attribute | Values |
| --- | --- |
| `num_posts` | A number; `-1` shows all. |
| `post_type` | A post type, several separated by commas, or `any`. `spt_ticker` shows [your own messages](own-messages.md). |
| `order_by` | `date`, `modified`, `title`, `name`, `author`, `comment_count`, `menu_order`, `ID`, `random`, `none` or `post__in` (the order of the IDs in `include`). |
| `order` | `DESC` or `ASC`. |
| `category` | Category IDs separated by commas. `0` means all. A minus leaves a category out: `-4`. The categories saved on the settings screen count only for a ticker with posts alone. |
| `category_name` | Category slugs separated by commas. Used instead of `category`. |
| `include` | Post IDs. Only these are shown. They must be of the chosen post type. |
| `exclude` | Post IDs to leave out. |

### Links

| Attribute | Values |
| --- | --- |
| `hyperlink` | `yes` or `no`. |
| `target` | `_self` (same tab) or `_blank` (new tab). |
| `no_follow` | `yes` or `no`. |
| `link_class` | Extra CSS classes for the links. |

### Post info

| Attribute | Values |
| --- | --- |
| `post_info` | `none`, `pub_date`, `mod_date`, `pub_author`, `mod_author` or `excerpt`. |
| `post_info_position` | `left` (before the title) or `right`. |
| `post_info_sep` | Text between the title and the info. |
| `post_info_start` | Text right before the info. |
| `post_info_end` | Text right after the info. |
| `post_info_colour` | A color. |

### Label

| Attribute | Values |
| --- | --- |
| `show_label` | `yes` or `no`. |
| `label_text` | Text. |
| `label_position` | `left` or `right`. |
| `label_text_size` | A size. |
| `label_margin` | A size, or up to four sizes. |
| `label_padding` | A size, or up to four sizes. |
| `label_colour` | A color. |
| `label_bg_colour` | A color. |

### Style

| Attribute | Values |
| --- | --- |
| `content_size` | A size. |
| `content_margin` | A size, or up to four sizes. |
| `content_padding` | A size, or up to four sizes. |
| `content_link_padding` | A size, or up to four sizes. |
| `content_colour` | A color. |
| `content_bg_colour` | A color. |
| `ticker_border` | `none`, `solid`, `dotted`, `dashed`, `double`, `groove`, `ridge`, `inset` or `outset`. |
| `ticker_border_width` | A size. |
| `ticker_border_radius` | A size. |
| `ticker_border_colour` | A color. |
| `css_class` | Extra CSS classes for the moving area. |

### Motion

| Attribute | Values |
| --- | --- |
| `ticker_direction` | `left` (right to left) or `right` (left to right). |
| `ticker_cflow` | Continuous flow: `true` or `false`. |
| `ticker_loop` | Fewest copies with continuous flow, 1 to 50. |
| `ticker_pause` | Pause on hover: `true` or `false`. |
| `ticker_visible` | Start in view: `true` or `false`. |
| `ticker_duration` | Milliseconds. |
| `ticker_speed` | Pixels per second. `0` uses `ticker_duration`. |
| `ticker_delay` | Milliseconds. |

### When no posts match

| Attribute | Values |
| --- | --- |
| `no_content` | `none` (show nothing) or `text` (show a message). |
| `no_content_text` | The message. |

## Sizes and colors

- **Sizes:** `10px`, `1.2em`, `100%` or a list such as `0 10px`. A number
  without a unit is read as pixels. `calc()`, `min()`, `max()`, `clamp()` and
  `var()` work too.
- **Colors:** `#0b4f6c`, a name such as `navy`, `rgb()`, `hsl()` or a CSS
  variable such as `var(--wp--preset--color--accent-1)`.

---

**Related:** [Choose the posts](choose-posts.md) · [Styling](styling.md) ·
[Settings reference](../settings/reference.md)
