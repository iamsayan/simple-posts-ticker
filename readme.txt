=== Simple Posts Ticker - Easy, Lightweight & Flexible ===
Contributors: infosatech
Tags: news ticker, posts ticker, marquee, headlines, scrolling text
Requires at least: 5.6
Tested up to: 7.2
Stable tag: 2.0.0
Requires PHP: 7.4
Donate link: https://www.paypal.me/iamsayan/
License: GPLv3
License URI: https://www.gnu.org/licenses/gpl-3.0.html

Show your latest posts, or your own messages, in a scrolling news ticker. Lightweight, no jQuery, with a live preview.

== Description ==

**Simple Posts Ticker** adds a moving strip of post titles to your site, like the news line on television. Visitors click a title to read the post. Put it in a page, header, sidebar or footer with one shortcode: `[spt-posts-ticker]`.

📖 **[Read the documentation](https://github.com/iamsayan/simple-posts-ticker/blob/master/docs/README.md)**: every setting and attribute, step by step.

= Choose what it shows =

* Your latest posts, pages or any public post type.
* **Your own messages**, such as an announcement, with or without a link.
* Posts from chosen categories, ordered by published date, modified date, title, number of comments or at random.
* The date, author or excerpt next to each title.

= Make it yours =

* A **live preview** on the settings screen, so you see each change before you save it.
* A label such as "Latest Posts", on the left or right.
* Colors, font sizes, spacing, borders and rounded corners, plus custom CSS.
* Direction, speed, continuous flow, delay and pause on hover.
* Several tickers on one page, each with its own look, through shortcode attributes.

= Good for every visitor =

* **No jQuery.** One small script and stylesheet, loaded only on pages that show a ticker.
* Works with the keyboard and screen readers.
* Respects visitors who turned off animations on their device.
* Supports right-to-left languages.

= More =

* Export, import and reset the settings.
* Filters for developers.
* WPML configuration for the label and messages.

= Support and development =

* Questions and bug reports: the [support forum](https://wordpress.org/support/plugin/simple-posts-ticker).
* Development happens [on GitHub](https://github.com/iamsayan/simple-posts-ticker). Pull requests are welcome.
* Like the plugin? Please leave a [review](https://wordpress.org/support/plugin/simple-posts-ticker/reviews/#new-post).

== Installation ==

1. Go to **Plugins → Add New** and search for "Simple Posts Ticker". Or upload the `simple-posts-ticker` folder to `/wp-content/plugins/`.
2. Activate the plugin from the **Plugins** screen.
3. Go to **Settings → Simple Posts Ticker**, set up your ticker and click **Save Changes**.
4. Add `[spt-posts-ticker]` to a page, post or widget with a **Shortcode** block.

== Frequently Asked Questions ==

= How do I add the ticker to my header, footer or sidebar? =

Add a **Shortcode** block with `[spt-posts-ticker]` under **Appearance → Editor** (block themes) or **Appearance → Widgets** (classic themes). In a theme file, use `<?php echo do_shortcode( '[spt-posts-ticker]' ); ?>`.

= Does it support custom post types? =

Yes. Every public post type is in the **Post type** list on the **Content** tab.

= Can I show text that is not a post? =

Yes. Write messages under **Tickers** in the admin menu, then set **Post type** to **Tickers (your own messages)**, or use `[spt-posts-ticker post_type="spt_ticker"]`.

= Can I use several tickers with different settings? =

Yes. Add attributes to the shortcode, for example `[spt-posts-ticker num_posts="3" label_text="News" ticker_direction="left"]`. The **Shortcode** tab lists all of them.

= The ticker does not move. =

Your device may ask websites for less motion ("Reduce motion" on macOS and iOS, "Animation effects" on Windows). The ticker follows that setting. For other causes, see [Troubleshooting](https://github.com/iamsayan/simple-posts-ticker/blob/master/docs/help/troubleshooting.md).

= Will my ticker still work after updating from 1.x? =

Yes. Settings, shortcodes and Tickers are kept. If you use custom code, read [Update to 2.0](https://github.com/iamsayan/simple-posts-ticker/blob/master/docs/help/update-to-2.md).

== Screenshots ==

1. Two tickers on a page
2. Content tab with the live preview
3. Label tab
4. Style tab
5. Motion tab
6. Advanced tab
7. Shortcode tab
8. Tools tab

== Changelog ==

If you like Simple Posts Ticker, please take a moment to [write a review](https://wordpress.org/support/plugin/simple-posts-ticker/reviews/#new-post). It helps to keep development and support going strong. Thank you!

= 2.0.1 =
Release Date: Unreleased

**Improvements**

* Improved: The sidebar of the settings screen stays in view while you scroll.
* Improved: The shortcode moved from the sidebar to the header of the settings screen, so you can copy it from any tab.
* Improved: New buttons in the sidebar to rate the plugin or share it on X and Facebook.
* Improved: The donation box on the settings screen lets you choose an amount.
* Improved: The save bar says which keys save the settings: Press Ctrl+S (⌘S on a Mac) to save.
* Improved: The **Help** box in the sidebar is now called **Documentation** and links to the settings reference.

= 2.0.0 =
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

= 1.1.6 =
Release Date: September 2, 2023

* Added: Input Sanitization.
* Updated: JS Libraries.
* Tested upto WordPress v6.3.

= 1.1.5 =
Release Date: March 23, 2020

* Added: WPML Compatibility.
* Tested upto WordPress v5.4.

= 1.1.4 =
Release Date: December 21, 2019

* Added: It is now possible to use multiple posts type in a single ticker.
* Added: `Include` & `Exclude` shortcode parameters to include and exclude posts respectively.
* Improved: Query Input using sanitization.

= Other Versions =

* View the <a href="https://plugins.svn.wordpress.org/simple-posts-ticker/trunk/changelog.txt" target="_blank">Changelog</a> file.

== Upgrade Notice ==

= 2.0.0 =
Rewritten, with security fixes, a new settings screen and no jQuery. Settings and shortcodes are kept. Needs WordPress 5.6 and PHP 7.4.
