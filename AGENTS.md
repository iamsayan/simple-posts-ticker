# AGENTS.md

Guide for people and AI coding agents who work on **Simple Posts Ticker**, a
WordPress plugin that shows posts or messages in a scrolling ticker.

- Slug and text domain: `simple-posts-ticker`
- PHP namespace: `SimplePostsTicker\` (PSR-4, in `inc/`)
- Prefix of hooks, options and CSS classes: `spt_` / `spt-`
- Requirements: WordPress 5.6+, PHP 7.4+

## Project layout

```
simple-posts-ticker.php   Bootstrap: constants, PHP check, autoloader. Must parse on old PHP.
functions.php             Public function spt_render_posts_ticker(). Not in Composer's autoloader: its ABSPATH exit
                          would silently stop tools such as PHPStan.
uninstall.php             Calls Lifecycle::uninstall()
inc/
  Plugin.php              List of services, URLs and paths
  Service.php             Interface: register() adds the hooks
  Lifecycle.php           Activation, deactivation, uninstall
  Settings/Schema.php     Every setting: type, default, choices, shortcode attribute
  Settings/Sanitizer.php  Cleans any value by its type in the schema
  Settings/Settings.php   Reads the option spt_plugin_settings
  Support/                Css (checks CSS values), Text (one-line texts)
  Content/                The spt_ticker post type and its Custom URL box
  Frontend/               Shortcode → PostQuery → Renderer; Assets loads the files when needed
  Admin/                  SettingsPage, Layout (labels), FieldRenderer, Preview (AJAX), Tools,
                          Notices, PluginLinks, AttributeReference
templates/settings.php    Markup of the settings screen
assets/                   Sources and committed *.min.* files (npm run build)
docs/                     User documentation, not shipped
tools/                    phpcs, phpcbf and PHPStan with their own composer.json, not shipped
vendor/                   Committed Composer autoloader, no packages
```

## Commands

```bash
composer tools           # once: install the PHP tools
composer lint            # phpcs, must be clean
composer fix             # phpcbf
composer analyze         # PHPStan level 8, no baseline: must be clean
composer dump-autoload   # after adding or renaming a class
composer pot             # translation template (needs WP-CLI)
npm ci && npm run build  # minified CSS and JS
python3 .github/scripts/check-docs-links.py
```

WordPress loads the `.min` files. Set `SCRIPT_DEBUG` to `true` to load the sources.

## How it works

- **One list of settings.** `Schema::FIELDS` drives reading, saving, importing
  and the shortcode. To add a setting: add it there, add its label to
  `Admin\Layout`, use it in `Renderer` or `PostQuery`, describe the attribute in
  `AttributeReference`, and update the docs.
- **Values are cleaned on read as well as on save**, because 1.x saved them
  unchecked. An attribute that is not valid falls back to the setting.
- **Switches** store two strings, `yes`/`no` or `true`/`false`, as in 1.x.
- **The look** is a set of CSS variables on `.spt-container`. `Css::variables()`
  leaves out `inherit`, which would apply to the variable itself.
- **Assets** are registered on `init`, since block themes render content before
  `wp_enqueue_scripts`, and enqueued when a ticker is rendered.
- **ticker.js** measures the titles and moves `.spt-track` with the Web
  Animations API. A `ResizeObserver` starts and adjusts it. The duration formula
  for continuous flow is the one of the old jQuery library, so that sites keep
  their speed.
- **admin.js:** the form has a field named `action`, so `form.action` is not
  its URL; use `getAttribute()`.

## Rules for changes

- **Security.** Any author can type a shortcode: attributes must not show
  content that is not public or print unchecked CSS or HTML. Every admin action
  needs a nonce **and** a capability check. Escape at output.
- **Back compatibility.** Option keys, attributes, CSS classes, the filters in
  `docs/developers/hooks.md`, `spt_render_posts_ticker()` and
  `simplePostsTicker.init()` are public. Do not rename or remove them.
- **PHP 7.4 syntax** and WordPress 5.6 functions only. PHPCompatibility checks
  the syntax.
- **Accessibility.** Keep the keyboard, reduced motion and screen reader
  behavior of `ticker.js`.
- **No stale files.** After editing CSS or JS, run `npm run build` and commit
  both. The release stops when they differ.

There is no automated test suite. Check changes on a local site: several
tickers on a page, both directions, a narrow screen, and the settings screen.

## Keep in sync

| When you change… | Also update |
| --- | --- |
| Anything users or developers notice | `CHANGELOG.md`, `== Changelog ==` in `readme.txt`, `docs/help/changelog.md` |
| A setting or attribute | `docs/settings/reference.md`, `docs/using-the-ticker/shortcode.md`, `docs/developers/data-reference.md` |
| Markup, classes or CSS variables | `docs/using-the-ticker/styling.md`, `docs/developers/php-and-javascript.md` |
| A hook | `docs/developers/hooks.md` |
| Requirements | Plugin header, PHP check, `readme.txt`, `README.md`, `phpcs.xml`, `phpstan.neon.dist`, `composer.json`, `docs/getting-started/installation.md` |
| The settings screen | Screenshots in `.wordpress-org/` |

Docs follow [docs/WRITING.md](docs/WRITING.md).

## Images on wordpress.org

`.wordpress-org/` holds the banners, icons and screenshots. The SVN `assets/` folder is made identical to it, so **a file removed there is deleted on wordpress.org**. Keep the captions under `== Screenshots ==` in `readme.txt` in the same order.

`.github/workflows/assets.yml` publishes the images and `readme.txt` without a release when an image changes on `master`, or by hand (**Actions → Update images on WordPress.org → Run workflow**). It stops when other shipped files differ from the released version; the images then go out with the next release.

## Release

1. Set the version in `simple-posts-ticker.php` (header and
   `SPT_PLUGIN_VERSION`), `readme.txt` (**Stable tag**), `package.json` and
   `docs/README.md`.
2. Replace "Unreleased" with the date in `CHANGELOG.md`, `readme.txt` and
   `docs/help/changelog.md`.
3. Run `composer pot`, `composer lint`, `composer analyze` and `npm run build`.
4. Merge to `master` and publish a GitHub release with the version as tag.
   `.github/workflows/deploy.yml` checks the versions, code and minified files,
   then deploys to wordpress.org. Pre-releases are not deployed.
