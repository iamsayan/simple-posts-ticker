![Simple Posts Ticker](.github/banner.png "Plugin Banner")

# Simple Posts Ticker

Show your latest posts, or your own messages, in a scrolling news ticker for
WordPress.

![WordPress 5.6+](https://img.shields.io/badge/WordPress-5.6%2B-21759b)
![PHP 7.4+](https://img.shields.io/badge/PHP-7.4%2B-777bb4)
[![License: GPL v3](https://img.shields.io/badge/License-GPLv3-blue)](license.txt)

- Posts, pages, public post types or [your own messages](docs/using-the-ticker/own-messages.md)
- A settings screen with a live preview
- Several tickers on one page, each with its own attributes
- No jQuery; the files load only on pages that show a ticker
- Works with the keyboard, reduced motion and right-to-left languages

## Quick start

1. Install [Simple Posts Ticker](https://wordpress.org/plugins/simple-posts-ticker/)
   from **Plugins → Add New** and activate it.
2. Add a **Shortcode** block to a page with:

   ```text
   [spt-posts-ticker]
   ```

3. Change how it looks under **Settings → Simple Posts Ticker**.

Attributes change one ticker:

```text
[spt-posts-ticker num_posts="3" label_text="News" ticker_direction="left"]
[spt-posts-ticker post_type="spt_ticker" label_text="Notice"]
```

All attributes are in [Shortcode](docs/using-the-ticker/shortcode.md).

## Documentation

The [documentation](docs/README.md) explains every setting step by step:

- [Quick start](docs/getting-started/quick-start.md)
- [Settings reference](docs/settings/reference.md)
- [Styling](docs/using-the-ticker/styling.md)
- [FAQ](docs/help/faq.md) and [Troubleshooting](docs/help/troubleshooting.md)
- [Update to 2.0](docs/help/update-to-2.md)
- [Hooks](docs/developers/hooks.md) and
  [PHP and JavaScript](docs/developers/php-and-javascript.md)

## Development

```bash
composer tools           # once: install phpcs, phpcbf and PHPStan into tools/vendor
composer lint            # coding standards
composer fix             # fix what phpcbf can
composer analyze         # static analysis
npm ci && npm run build  # after editing assets/css or assets/js
```

[AGENTS.md](AGENTS.md) explains the code, the rules for changes and how to
release.

## Contributing

Bug reports and pull requests are welcome. Open an
[issue](https://github.com/iamsayan/simple-posts-ticker/issues), or create a
branch from `master` and follow [AGENTS.md](AGENTS.md).

## Support

- [Support forum](https://wordpress.org/support/plugin/simple-posts-ticker) on
  wordpress.org
- A [5-star review](https://wordpress.org/support/plugin/simple-posts-ticker/reviews/?rate=5#new-post)
  helps a lot

## Changelog

[CHANGELOG.md](CHANGELOG.md)

## License

Free software under the [GNU General Public License v3](license.txt).
