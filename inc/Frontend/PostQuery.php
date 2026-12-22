<?php
/**
 * Posts of a ticker.
 *
 * @package SimplePostsTicker
 */

declare( strict_types=1 );

namespace SimplePostsTicker\Frontend;

use SimplePostsTicker\Content\TickerPostType;
use WP_Post;

defined( 'ABSPATH' ) || exit;

/**
 * Finds the posts to show.
 */
final class PostQuery {

	/**
	 * Get the posts.
	 *
	 * @param array<string, mixed> $options Clean shortcode options.
	 * @return WP_Post[]
	 */
	public function get( array $options ): array {
		$types = $this->post_types( explode( ',', $options['post_type'] ) );

		if ( ! $types ) {
			return [];
		}

		$args = [
			'numberposts' => $options['num_posts'],
			'category'    => '0',
			// One type is a string, as in 1.x: query filters may compare it.
			'post_type'   => 1 === count( $types ) ? $types[0] : $types,
			'post_status' => 'publish',
			'orderby'     => $options['order_by'],
			'order'       => $options['order'],
			'include'     => $options['include'],
			'exclude'     => $options['exclude'],
		];

		if ( '' !== $options['category_name'] ) {
			$args['category_name'] = $options['category_name'];
		} elseif ( $options['category'] ) {
			$args['category'] = implode( ',', $options['category'] );
		}

		/**
		 * Filters the query of the ticker.
		 *
		 * @param array<string, mixed> $args Arguments for get_posts().
		 */
		$args = (array) apply_filters( 'spt_ticker_custom_query', $args );

		return array_values( array_filter( array_map( 'get_post', get_posts( $args ) ) ) );
	}

	/**
	 * Keep only post types whose posts visitors may see. Any author can type a
	 * shortcode, and it must not list orders, form entries and the like.
	 *
	 * @param string[] $types Requested post types; "any" means all.
	 * @return string[]
	 */
	private function post_types( array $types ): array {
		$allowed   = array_values( array_filter( get_post_types(), 'is_post_type_viewable' ) );
		$allowed   = array_unique( array_merge( $allowed, array_values( get_post_types( [ 'public' => true ] ) ) ) );
		$allowed[] = TickerPostType::NAME;

		/**
		 * Filters the post types a ticker may show.
		 *
		 * @since 2.0.0
		 *
		 * @param string[] $allowed Post type names. Default: the public ones and "spt_ticker".
		 */
		$allowed = (array) apply_filters( 'spt_allowed_post_types', $allowed );

		return in_array( 'any', $types, true )
			? array_values( array_diff( $allowed, [ TickerPostType::NAME ] ) )
			: array_values( array_intersect( $types, $allowed ) );
	}
}
