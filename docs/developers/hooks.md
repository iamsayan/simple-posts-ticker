# Hooks

> [!TIP]
> **In short:** filters to change the query, titles, links and post types. Add
> them to a small plugin or your child theme's `functions.php`.

## Query

### spt_ticker_custom_query

Changes the arguments for
[`get_posts()`](https://developer.wordpress.org/reference/functions/get_posts/).
Runs for every ticker.

```php
// Only sticky posts.
add_filter( 'spt_ticker_custom_query', function ( $args ) {
	$args['include'] = get_option( 'sticky_posts' );

	return $args;
} );
```

### spt_allowed_post_types

The post types a ticker may show. Default: all public ones and `spt_ticker`.
Since 2.0.0.

> [!CAUTION]
> Anyone who can write posts can use the shortcode. Do not allow post types
> with private content.

```php
add_filter( 'spt_allowed_post_types', function ( $types ) {
	$types[] = 'my_notice';

	return $types;
} );
```

### spt_post_type_exclude_list

Post types left out of **Post type** on the settings screen. Default:
`[ 'attachment' ]`. It does not change what the shortcode accepts.

## Items

### spt_post_custom_redir_link

The link of an item. Parameters: `$url` and `$post` (since 2.0.0). Not called
for items without a link.

```php
add_filter( 'spt_post_custom_redir_link', function ( $url, $post ) {
	return add_query_arg( 'from', 'ticker', $url );
}, 10, 2 );
```

### spt_post_title_length

Most characters shown of a title. Default: `120`. `0` means no limit.

### spt_post_excerpt_length

Most characters shown of an excerpt. Default: `250`. `0` means no limit.

### spt_post_title_prefix

HTML before each title. Default: empty. Printed as it is, so escape it.

```php
add_filter( 'spt_post_title_prefix', function () {
	return '<span aria-hidden="true">• </span>';
} );
```

### spt_post_title_postfix

HTML after each title. Default: empty. Printed as it is, so escape it.

## Shortcode

### shortcode_atts_spt-posts-ticker

WordPress's own filter for the shortcode's attributes. The result is still
checked, so values that are not valid are ignored.

## Admin notices

### spt_plugin_hide_sticky_notice

Return `true` to hide the request for a review.

### spt_plugin_hide_sticky_donate_notice

Return `true` to hide the request for a donation.

---

**Related:** [PHP and JavaScript](php-and-javascript.md) ·
[Data reference](data-reference.md)
