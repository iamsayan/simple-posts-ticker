<?php
/**
 * Public functions for themes and other plugins.
 *
 * No ABSPATH check here: Composer loads this file outside WordPress too, and
 * exiting would silently stop tools such as PHPStan.
 *
 * @package SimplePostsTicker
 */

declare( strict_types=1 );

if ( ! function_exists( 'spt_render_posts_ticker' ) ) {
	/**
	 * Get the HTML of a posts ticker.
	 *
	 * @param array<string, mixed>|string $atts Shortcode attributes. Anything left out comes from the plugin settings.
	 */
	function spt_render_posts_ticker( $atts = [] ): string {
		return ( new SimplePostsTicker\Frontend\Shortcode() )->render( $atts );
	}
}
