# Data reference

> [!TIP]
> **In short:** all settings are in one option. Messages are posts of the type
> `spt_ticker`.

## Settings

Option `spt_plugin_settings`, an array. The types, defaults and allowed values
are in `inc/Settings/Schema.php`. Every value is checked when it is saved,
imported and read.

| Key | Attribute | Key | Attribute |
| --- | --- | --- | --- |
| `spt_num_posts` | `num_posts` | `spt_ticker_padding` | `content_padding` |
| `spt_post_type` | `post_type` | `spt_ticker_colour` | `content_colour` |
| `spt_show_orderby` | `order_by` | `spt_ticker_bg_colour` | `content_bg_colour` |
| `spt_show_order` | `order` | `spt_ticker_link_padding` | `content_link_padding` |
| `spt_post_cat` | `category` | `spt_ticker_direction` | `ticker_direction` |
| `spt_show_label` | `show_label` | `spt_ticker_continuous_flow` | `ticker_cflow` |
| `spt_label_position` | `label_position` | `spt_show_loop` | `ticker_loop` |
| `spt_label_text` | `label_text` | `spt_stop_on_hover` | `ticker_pause` |
| `spt_label_font_size` | `label_text_size` | `spt_duration` | `ticker_duration` |
| `spt_margin` | `label_margin` | `spt_speed` | `ticker_speed` |
| `spt_padding` | `label_padding` | `spt_visible` | `ticker_visible` |
| `spt_label_text_colour` | `label_colour` | `spt_delay_start` | `ticker_delay` |
| `spt_label_bg_colour` | `label_bg_colour` | `spt_enable_link` | `hyperlink` |
| `spt_border` | `ticker_border` | `spt_target` | `target` |
| `spt_border_width` | `ticker_border_width` | `spt_no_follow` | `no_follow` |
| `spt_border_radius` | `ticker_border_radius` | `spt_show_info` | `post_info` |
| `spt_border_colour` | `ticker_border_colour` | `spt_show_info_position` | `post_info_position` |
| `spt_size` | `content_size` | `spt_post_info_sep` | `post_info_sep` |
| `spt_ticker_margin` | `content_margin` | `spt_post_info_colour` | `post_info_colour` |
| `spt_no_content_type` | `no_content` | `spt_no_content_text` | `no_content_text` |

`spt_custom_css` and `spt_delete_data` have no attribute.

## Messages

- Post type `spt_ticker`: not public, no address, not in the REST API.
- Post meta `_spt_ticker_custom_link`: the **Custom URL**.

## Notices

- Options `spt_plugin_installed_time`, `spt_plugin_dismiss_rating_notice`,
  `spt_plugin_no_thanks_rating_notice`, `spt_plugin_dismissed_time`, and the
  same for donations: `spt_plugin_installed_time_donate`,
  `spt_plugin_dismiss_donate_notice`, `spt_plugin_no_thanks_donate_notice`,
  `spt_plugin_dismissed_time_donate`.
- Transient `spt-admin-notice-on-activation`: one minute after activation.

## What is deleted

| Action | Settings | Tickers | Notice options |
| --- | --- | --- | --- |
| Deactivate | Kept | Kept | Deleted |
| **Reset Settings** | Deleted | Kept | Kept |
| Delete the plugin | Kept | Kept | Deleted |
| Delete the plugin with **Delete data on uninstall** on | Deleted | Deleted, in every status | Deleted |

On a multisite network this is decided for each site.

---

**Related:** [Hooks](hooks.md) ·
[Settings reference](../settings/reference.md)
