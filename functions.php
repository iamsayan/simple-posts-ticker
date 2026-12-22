<?php
/**
 * Public functions for themes and other plugins.
 *
 * @package SimplePostsTicker
 */

declare( strict_types=1 );

defined( 'ABSPATH' ) || exit;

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
