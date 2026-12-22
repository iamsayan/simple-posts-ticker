<?php
/**
 * The "Tickers" post type.
 *
 * @package SimplePostsTicker
 */

declare( strict_types=1 );

namespace SimplePostsTicker\Content;

use SimplePostsTicker\Service;

defined( 'ABSPATH' ) || exit;

/**
 * Messages written only for the ticker. They have no page of their own.
 */
final class TickerPostType implements Service {

	public const NAME = 'spt_ticker';

	/**
	 * Add the hooks.
	 */
	public function register(): void {
		add_action( 'init', [ $this, 'register_post_type' ], 0 );
	}

	/**
	 * Register the post type.
	 */
	public function register_post_type(): void {
		register_post_type(
			self::NAME,
			[
				'labels'              => [
					'name'                  => _x( 'Tickers', 'Post Type General Name', 'simple-posts-ticker' ),
					'singular_name'         => _x( 'Ticker', 'Post Type Singular Name', 'simple-posts-ticker' ),
					'all_items'             => __( 'All Tickers', 'simple-posts-ticker' ),
					'add_new'               => __( 'Add New', 'simple-posts-ticker' ),
					'add_new_item'          => __( 'Add New Ticker', 'simple-posts-ticker' ),
					'new_item'              => __( 'New Ticker', 'simple-posts-ticker' ),
					'edit_item'             => __( 'Edit Ticker', 'simple-posts-ticker' ),
					'search_items'          => __( 'Search Tickers', 'simple-posts-ticker' ),
					'not_found'             => __( 'No tickers found.', 'simple-posts-ticker' ),
					'not_found_in_trash'    => __( 'No tickers found in Trash.', 'simple-posts-ticker' ),
					'filter_items_list'     => __( 'Filter tickers list', 'simple-posts-ticker' ),
					'items_list_navigation' => __( 'Tickers list navigation', 'simple-posts-ticker' ),
					'items_list'            => __( 'Tickers list', 'simple-posts-ticker' ),
				],
				'description'         => __( 'Messages for the posts ticker.', 'simple-posts-ticker' ),
				'supports'            => [ 'title', 'excerpt', 'author' ],
				'public'              => false,
				'show_ui'             => true,
				'show_in_admin_bar'   => false,
				'show_in_nav_menus'   => false,
				'show_in_rest'        => false,
				'exclude_from_search' => true,
				'has_archive'         => false,
				'rewrite'             => false,
				'query_var'           => false,
				'menu_position'       => 10,
				'menu_icon'           => 'dashicons-megaphone',
				'capability_type'     => 'post',
			]
		);
	}
}
