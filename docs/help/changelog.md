# Changelog

> [!TIP]
> **In short:** the changes in each version. Updating from 1.x? Read
> [Update to 2.0](update-to-2.md) first.

## 2.0.1

Not released yet.

### Improvements

- The sidebar of the settings screen stays in view while you scroll.
- The shortcode moved from the sidebar to the header of the settings screen, so you can copy it from any tab.
- New buttons in the sidebar to rate the plugin or share it on X and Facebook.
- The donation box on the settings screen lets you choose an amount.
- The save bar says which keys save the settings: Press Ctrl+S (⌘S on a Mac) to save.
- The **Help** box in the sidebar is now called **Documentation** and links to the settings reference.

## 2.0.0

December 22, 2026.

### New

- A redesigned settings screen that matches WordPress, with the tabs **Content**, **Label**, **Style**, **Motion**, **Advanced**, **Shortcode** and **Tools**.
- A live **Preview** that shows the ticker with your changes before you save them.
- **Order by** title and number of comments; the shortcode also accepts `menu_order`, `author`, `name`, `ID`, `none` and `post__in`.
- Visitors who turned off animations on their device get a strip they can scroll by hand.
- The ticker stops while someone moves through the titles with the keyboard, and brings the chosen title into view.
- Filter `spt_allowed_post_types`, and the post as second parameter of `spt_post_custom_redir_link`.
- Documentation for every setting, attribute and hook.

### Improvements

- The plugin is rewritten from scratch. Your settings, shortcodes, Tickers and custom CSS classes keep working.
- The ticker no longer needs jQuery or the jQuery Marquee library. Its script and stylesheet load only on pages that show a ticker.
- With **Continuous flow**, copies are added until the titles fill the width, and a resized or hidden ticker adjusts itself.
- Colors can be names, `rgb()`, `hsl()` and CSS variables, and sizes can use `calc()`.
- **Custom CSS** has a code editor and loads only on pages with a ticker.
- The requests for a review or donation show only on the Dashboard and Plugins screens.
- WordPress 5.6 and PHP 7.4 are now required.

### Bug fixes

- With several tickers on one page, all of them used the settings and titles of the first one.
- A custom `css_class` stopped the ticker from moving.
- `order_by="random"` did not work; only `rand` did.
- **Reset Settings** also deleted all published Tickers for good, without saying so. They are now kept.
- **Delete data on uninstall** left drafts and other unpublished Tickers behind.
- Long titles and excerpts with accents or non-Latin letters could end in a broken character.
- `post_info_start` and `post_info_end` were swapped when the info stood before the title.
- A saved category hid all results when a shortcode asked for another post type.
- Backslashes were removed from **Custom CSS**, so rules like `content: "\2014"` did not work.
- **Fixed speed** was not the entered number of pixels per second with **Continuous flow**.
- The request for a review was shown only to people who had already dismissed it.

### Security

- Authors could use the shortcode to list titles of post types that are not public, such as orders or form entries. Only public post types and Tickers are shown now.
- Authors could add any CSS to the page through shortcode attributes. Colors, sizes and class names are now checked.
- Settings were saved and imported without checks. Every value is now checked when it is saved, imported and read.
- Custom CSS can no longer close its style tag.
- Links that open in a new tab have `rel="noopener"`.

## 1.1.6

September 2, 2023. Settings are cleaned before use, updated script libraries.

## 1.1.5

March 23, 2020. WPML compatibility.

## Older versions

See [`CHANGELOG.md`](https://github.com/iamsayan/simple-posts-ticker/blob/master/CHANGELOG.md).

---

**Related:** [Update to 2.0](update-to-2.md) · [FAQ](faq.md)
