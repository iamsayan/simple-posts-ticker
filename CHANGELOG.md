# Changelog
All notable changes to this project will be documented in this file.

## 2.0.1
Release Date: Unreleased

**Improvements**

* Improved: The sidebar of the settings screen stays in view while you scroll.
* Improved: The shortcode moved from the sidebar to the header of the settings screen, so you can copy it from any tab.
* Improved: New buttons in the sidebar to rate the plugin or share it on X and Facebook.
* Improved: The donation box on the settings screen lets you choose an amount.
* Improved: The save bar says which keys save the settings: Press Ctrl+S (⌘S on a Mac) to save.
* Improved: The **Help** box in the sidebar is now called **Documentation** and links to the settings reference.

## 2.0.0
Release Date: December 22, 2026

**New**

* Added: A redesigned settings screen that matches WordPress, with the tabs **Content**, **Label**, **Style**, **Motion**, **Advanced**, **Shortcode** and **Tools**.
* Added: A live **Preview** that shows the ticker with your changes before you save them.
* Added: **Order by** title and number of comments; the shortcode also accepts `menu_order`, `author`, `name`, `ID`, `none` and `post__in`.
* Added: Visitors who turned off animations on their device get a strip they can scroll by hand.
* Added: The ticker stops while someone moves through the titles with the keyboard, and brings the chosen title into view.
* Added: Filter `spt_allowed_post_types`, and the post as second parameter of `spt_post_custom_redir_link`.
* Added: Documentation for every setting, attribute and hook.

**Improvements**

* Improved: The plugin is rewritten from scratch. Your settings, shortcodes, Tickers and custom CSS classes keep working.
* Improved: The ticker no longer needs jQuery or the jQuery Marquee library. Its script and stylesheet load only on pages that show a ticker.
* Improved: With **Continuous flow**, copies are added until the titles fill the width, and a resized or hidden ticker adjusts itself.
* Improved: Colors can be names, `rgb()`, `hsl()` and CSS variables, and sizes can use `calc()`.
* Improved: **Custom CSS** has a code editor and loads only on pages with a ticker.
* Improved: The requests for a review or donation show only on the Dashboard and Plugins screens.
* Changed: WordPress 5.6 and PHP 7.4 are now required.

**Bug fixes**

* Fixed: With several tickers on one page, all of them used the settings and titles of the first one.
* Fixed: A custom `css_class` stopped the ticker from moving.
* Fixed: `order_by="random"` did not work; only `rand` did.
* Fixed: **Reset Settings** also deleted all published Tickers for good, without saying so. They are now kept.
* Fixed: **Delete data on uninstall** left drafts and other unpublished Tickers behind.
* Fixed: Long titles and excerpts with accents or non-Latin letters could end in a broken character.
* Fixed: `post_info_start` and `post_info_end` were swapped when the info stood before the title.
* Fixed: A saved category hid all results when a shortcode asked for another post type.
* Fixed: Backslashes were removed from **Custom CSS**, so rules like `content: "\2014"` did not work.
* Fixed: **Fixed speed** was not the entered number of pixels per second with **Continuous flow**.
* Fixed: The request for a review was shown only to people who had already dismissed it.

**Security**

* Security: Authors could use the shortcode to list titles of post types that are not public, such as orders or form entries. Only public post types and Tickers are shown now.
* Security: Authors could add any CSS to the page through shortcode attributes. Colors, sizes and class names are now checked.
* Security: Settings were saved and imported without checks. Every value is now checked when it is saved, imported and read.
* Security: Custom CSS can no longer close its style tag.
* Security: Links that open in a new tab have `rel="noopener"`.

## 1.1.6
Release Date: September 2, 2023

* Added: Input Sanitization.
* Updated: JS Libraries.
* Tested upto WordPress v6.3.

## 1.1.5
Release Date: March 23, 2020

* Added: WPML Compatibility.
* Tested upto WordPress v5.4.

## 1.1.4
Release Date: December 21, 2019

* Added: It is now possible to use multiple posts type in a single ticker.
* Added: `Include` & `Exclude` shortcode parameters to include and exclude posts respectively.
* Improved: Query Input using sanitization.
* Improved: Handling of Post Loop.

## 1.1.3
Release Date: December 20, 2019

* Added: New shortcode parameters `css_class` & `ticker_loop`.
* Improved: The Marquee script loading mechanism.
* Improved: The Compatibility with RTL websites.
* Improved: Compatibility with WordPress jQuery.
* Fixed: Some duplicate CSS classes.
* Fixed: Plugin settings JS Warning in Browser Console.

## 1.1.2
Release Date: December 10, 2019

* Added: Option to set Post Info position.
* Improved: Marquee loading time.
* Improved: Post Query Mechanism.
* Improved: Admin UI.
* Improved: Custom CSS Output.
* Fixed: Wrong Tooltip text.
* Fixed: Minor Plugin settings JS problem.

## 1.1.1
Release Date: December 10, 2019

* NEW: `Ticker` Post Type.
* Improvement: Added option to enable/disable links.
* Improvement: Admin UI.
* Improvement: Uninstallation Process.

## 1.1.0
Release Date: December 10, 2019

* NEW: RTL Support.
* Improvement: This plugin will now use jQuery Marquee Plugin.
* Improvement: Admin Settings become more user friendly now.
* Improvement: It is now possible to Import or Export plugin settings.
* Fixed: Some minor CSS issues.
* Fixed: Some broken links.
* Fixed: Some untranslated strings.
* Removed: Some unnessary files.
* Compatibility with WordPress 5.3.
* Other minor improvements and fixes.

## 1.0.6

* Added: A filter to customize post links: `spt_post_custom_redir_link`.
* Added: Permanent dismiss link in admin notice.
* Fixed: Unclosed HTML Tags in Admin Notices.
* Removed: `esc_html` from css code output.
* Tested upto WordPress 5.2.

## 1.0.5

* Added: Shortcode attributes: `post_info_start` and `post_info_end`.
* Removed: Some unused CSS codes.

## 1.0.4

* Added: Option to hide posts ticker if there are no posts available to show.
* Fixed: A error notice.
* Fixed: Some untranslated strings.

## 1.0.3

* Added: A filter to run custom query.
* Fixed: Duplicate HTML Element warning in browser console on Admin Settings Page.
* Removed: Some unwanted code from plugin codebase.

## 1.0.2

* Fixed: Untranslated Strings.

## 1.0.1

* Added: Label Margin.
* Added: Label Border.
* Added: Post display order.
* Added: Link nofollow.
* Added: Ticker margin.
* Added: Ticker Padding.
* Added: Post Info after ticker.
* Improved: Admin UI.

## 1.0.0

* Initial release.
