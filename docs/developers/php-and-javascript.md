# PHP and JavaScript

> [!TIP]
> **In short:** call `spt_render_posts_ticker()` in a template, and
> `simplePostsTicker.init()` after you add a ticker to the page with a script.

## PHP

```php
<?php
if ( function_exists( 'spt_render_posts_ticker' ) ) {
	echo spt_render_posts_ticker( [ 'num_posts' => 3 ] );
}
```

It takes the same [attributes](../using-the-ticker/shortcode.md#attributes) as
the shortcode and returns escaped HTML, or an empty string when there is
nothing to show. It also loads the script and stylesheet, so call it before
`wp_footer()`.

The script and the stylesheet both have the handle `simple-posts-ticker`.

## JavaScript

Tickers in the page start by themselves. For a ticker added later, for example
by AJAX, load the files on that page and call:

```js
window.simplePostsTicker.init( element );
```

`element` is any parent of the ticker. Without it, the whole page is searched.
Tickers that already run are skipped.

## Markup

```html
<div class="spt-container spt-border spt-label-left" role="group" aria-label="Latest Posts" style="--spt-…">
	<div class="spt-label">Latest Posts</div>
	<div class="spt-marquee" data-direction="left" data-duplicated="true" …>
		<div class="spt-track">
			<div class="spt-group">
				<span class="spt-item"><a class="spt-link" href="…"><span class="spt-title">…</span></a></span>
			</div>
			<!-- Copies for continuous flow are added here with aria-hidden="true". -->
		</div>
	</div>
</div>
```

---

**Related:** [Hooks](hooks.md) · [Styling](../using-the-ticker/styling.md)
