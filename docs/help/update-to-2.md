# Update to 2.0

> [!TIP]
> **In short:** your settings, shortcodes and Tickers keep working. Read this
> page if you use custom code, or if a ticker looks different after the update.

## Before you update

Version 2.0 needs **WordPress 5.6** and **PHP 7.4** or newer.

## What moved on the settings screen

| 1.x tab | 2.0 tab |
| --- | --- |
| Post Type | **Content** |
| Label | **Label** |
| Ticker | **Motion** |
| Styles | **Style** |
| Others | **Content** (links, post info, no posts) and **Advanced** (CSS, uninstall) |

## What works differently

- **Several tickers on a page:** each now follows its own settings. In 1.x all
  of them followed the first one.
- **Fixed speed:** with continuous flow, the speed is now the number of pixels
  per second you enter. It was faster before, so you may want a higher number.
- **Copies:** more copies are added when the titles do not fill the width.
- **Custom CSS** loads only on pages with a ticker, not on the whole site. If
  you styled other things with it, move those rules to
  **Appearance → Customize → Additional CSS** or your theme.
- **Post types that are not public** are no longer shown, even when a shortcode
  asks for them. A developer can
  [allow them](../developers/hooks.md#spt_allowed_post_types).
- **Reset Settings** no longer deletes your Tickers.
- **Long titles** end with "…" when they are cut.
- Visitors who turned off animations see a strip that does not move.

## For developers

- The jQuery Marquee library is gone. Code that calls
  `jQuery( '.spt-marquee' ).marquee()` must be removed. See
  [PHP and JavaScript](../developers/php-and-javascript.md).
- The plugin no longer loads jQuery on the front end.
- Styles are CSS variables on `.spt-container` instead of `style` attributes on
  each element. All class names from 1.x are still there.
- `css_class` adds classes to `.spt-marquee`; it no longer replaces that class.
- All filters and `spt_render_posts_ticker()` still work. Other `spt_…`
  functions were internal and are gone.

---

**Related:** [Changelog](changelog.md) · [Troubleshooting](troubleshooting.md)
