<?php
/**
 * Layout of the settings screen.
 *
 * @package SimplePostsTicker
 */

declare( strict_types=1 );

namespace SimplePostsTicker\Admin;

use SimplePostsTicker\Content\TickerPostType;

defined( 'ABSPATH' ) || exit;

/**
 * The tabs, their sections and the texts of each field. Types and defaults are
 * in Settings\Schema.
 *
 * Field keys: label, help, choices (labels by value), unit, placeholder and
 * show_if ([ setting key, values that show the field ]).
 */
final class Layout {

	/**
	 * Tabs with settings, by key. The key is also the address: #content.
	 *
	 * @return array<string, array<string, mixed>>
	 */
	public static function tabs(): array {
		return [
			'content'  => [
				'label'    => __( 'Content', 'simple-posts-ticker' ),
				'icon'     => 'admin-post',
				'sections' => self::content(),
			],
			'label'    => [
				'label'    => __( 'Label', 'simple-posts-ticker' ),
				'icon'     => 'tag',
				'sections' => self::label(),
			],
			'style'    => [
				'label'    => __( 'Style', 'simple-posts-ticker' ),
				'icon'     => 'admin-appearance',
				'sections' => self::style(),
			],
			'motion'   => [
				'label'    => __( 'Motion', 'simple-posts-ticker' ),
				'icon'     => 'controls-play',
				'sections' => self::motion(),
			],
			'advanced' => [
				'label'    => __( 'Advanced', 'simple-posts-ticker' ),
				'icon'     => 'admin-generic',
				'sections' => self::advanced(),
			],
		];
	}

	/**
	 * Sections of the Content tab.
	 *
	 * @return array<int, array<string, mixed>>
	 */
	private static function content(): array {
		$has_link = [ 'spt_enable_link', [ 'yes' ] ];
		$has_info = [ 'spt_show_info', [ 'pub_date', 'mod_date', 'pub_author', 'mod_author', 'excerpt' ] ];

		return [
			[
				'title'  => __( 'Posts', 'simple-posts-ticker' ),
				'help'   => __( 'Which posts the ticker shows, and in what order.', 'simple-posts-ticker' ),
				'fields' => [
					'spt_post_type'    => [
						'label'   => __( 'Post type', 'simple-posts-ticker' ),
						'help'    => __( 'Choose Tickers to show your own messages, written under Tickers in the admin menu.', 'simple-posts-ticker' ),
						'choices' => self::post_types(),
					],
					'spt_post_cat'     => [
						'label'   => __( 'Categories', 'simple-posts-ticker' ),
						'help'    => __( 'Show only posts from these categories. Choose none to show all.', 'simple-posts-ticker' ),
						'show_if' => [ 'spt_post_type', [ 'post' ] ],
					],
					'spt_num_posts'    => [
						'label' => __( 'Number of posts', 'simple-posts-ticker' ),
						'help'  => __( 'Enter -1 to show every matching post.', 'simple-posts-ticker' ),
					],
					'spt_show_orderby' => [
						'label'   => __( 'Order by', 'simple-posts-ticker' ),
						'choices' => [
							'date'          => __( 'Published date', 'simple-posts-ticker' ),
							'modified'      => __( 'Modified date', 'simple-posts-ticker' ),
							'title'         => __( 'Title', 'simple-posts-ticker' ),
							'comment_count' => __( 'Number of comments', 'simple-posts-ticker' ),
							'rand'          => __( 'Random', 'simple-posts-ticker' ),
						],
					],
					'spt_show_order'   => [
						'label'   => __( 'Order', 'simple-posts-ticker' ),
						'choices' => [
							'DESC' => __( 'Descending (newest first)', 'simple-posts-ticker' ),
							'ASC'  => __( 'Ascending (oldest first)', 'simple-posts-ticker' ),
						],
						'show_if' => [ 'spt_show_orderby', [ 'date', 'modified', 'title', 'comment_count' ] ],
					],
				],
			],
			[
				'title'  => __( 'Links', 'simple-posts-ticker' ),
				'help'   => __( 'What happens when a visitor clicks a title.', 'simple-posts-ticker' ),
				'fields' => [
					'spt_enable_link' => [
						'label' => __( 'Link the titles', 'simple-posts-ticker' ),
					],
					'spt_target'      => [
						'label'   => __( 'Open links in', 'simple-posts-ticker' ),
						'choices' => [
							'_self'  => __( 'The same tab', 'simple-posts-ticker' ),
							'_blank' => __( 'A new tab', 'simple-posts-ticker' ),
						],
						'show_if' => $has_link,
					],
					'spt_no_follow'   => [
						'label'   => __( 'Add nofollow', 'simple-posts-ticker' ),
						'help'    => __( 'Ask search engines not to follow these links.', 'simple-posts-ticker' ),
						'show_if' => $has_link,
					],
				],
			],
			[
				'title'  => __( 'Post info', 'simple-posts-ticker' ),
				'help'   => __( 'A detail shown next to each title.', 'simple-posts-ticker' ),
				'fields' => [
					'spt_show_info'          => [
						'label'   => __( 'Show', 'simple-posts-ticker' ),
						'choices' => [
							'none'       => __( 'Nothing', 'simple-posts-ticker' ),
							'pub_date'   => __( 'Published date', 'simple-posts-ticker' ),
							'mod_date'   => __( 'Modified date', 'simple-posts-ticker' ),
							'pub_author' => __( 'Author', 'simple-posts-ticker' ),
							'mod_author' => __( 'Last modified by', 'simple-posts-ticker' ),
							'excerpt'    => __( 'Excerpt', 'simple-posts-ticker' ),
						],
					],
					'spt_show_info_position' => [
						'label'   => __( 'Position', 'simple-posts-ticker' ),
						'choices' => [
							'left'  => __( 'Before the title', 'simple-posts-ticker' ),
							'right' => __( 'After the title', 'simple-posts-ticker' ),
						],
						'show_if' => $has_info,
					],
					'spt_post_info_sep'      => [
						'label'   => __( 'Separator', 'simple-posts-ticker' ),
						'help'    => __( 'Text between the title and the info. Spaces count.', 'simple-posts-ticker' ),
						'show_if' => $has_info,
					],
					'spt_post_info_colour'   => [
						'label'   => __( 'Info color', 'simple-posts-ticker' ),
						'show_if' => $has_info,
					],
				],
			],
			[
				'title'  => __( 'When no posts match', 'simple-posts-ticker' ),
				'help'   => '',
				'fields' => [
					'spt_no_content_type' => [
						'label'   => __( 'Show', 'simple-posts-ticker' ),
						'choices' => [
							'none' => __( 'Nothing', 'simple-posts-ticker' ),
							'text' => __( 'A message', 'simple-posts-ticker' ),
						],
					],
					'spt_no_content_text' => [
						'label'       => __( 'Message', 'simple-posts-ticker' ),
						'placeholder' => __( 'There are no matching posts to show', 'simple-posts-ticker' ),
						'show_if'     => [ 'spt_no_content_type', [ 'text' ] ],
					],
				],
			],
		];
	}

	/**
	 * Sections of the Label tab.
	 *
	 * @return array<int, array<string, mixed>>
	 */
	private static function label(): array {
		$shown = [ 'spt_show_label', [ 'yes' ] ];

		return [
			[
				'title'  => __( 'Label', 'simple-posts-ticker' ),
				'help'   => __( 'The fixed text beside the moving titles.', 'simple-posts-ticker' ),
				'fields' => [
					'spt_show_label'     => [
						'label' => __( 'Show the label', 'simple-posts-ticker' ),
					],
					'spt_label_text'     => [
						'label'       => __( 'Text', 'simple-posts-ticker' ),
						'placeholder' => __( 'Latest Posts', 'simple-posts-ticker' ),
						'show_if'     => $shown,
					],
					'spt_label_position' => [
						'label'   => __( 'Position', 'simple-posts-ticker' ),
						'choices' => [
							'left'  => __( 'Left', 'simple-posts-ticker' ),
							'right' => __( 'Right', 'simple-posts-ticker' ),
						],
						'show_if' => $shown,
					],
				],
			],
			[
				'title'  => __( 'Label look', 'simple-posts-ticker' ),
				'help'   => __( 'Leave a color empty to use the color of your theme.', 'simple-posts-ticker' ),
				'fields' => [
					'spt_label_text_colour' => [
						'label'   => __( 'Text color', 'simple-posts-ticker' ),
						'show_if' => $shown,
					],
					'spt_label_bg_colour'   => [
						'label'   => __( 'Background color', 'simple-posts-ticker' ),
						'show_if' => $shown,
					],
					'spt_label_font_size'   => [
						'label'   => __( 'Font size', 'simple-posts-ticker' ),
						'help'    => __( 'For example 100%, 16px or 1.2em.', 'simple-posts-ticker' ),
						'show_if' => $shown,
					],
					'spt_padding'           => [
						'label'   => __( 'Padding', 'simple-posts-ticker' ),
						'help'    => __( 'Space inside the label. "0 10px" adds 10 pixels left and right.', 'simple-posts-ticker' ),
						'show_if' => $shown,
					],
					'spt_margin'            => [
						'label'   => __( 'Margin', 'simple-posts-ticker' ),
						'help'    => __( 'Space around the label.', 'simple-posts-ticker' ),
						'show_if' => $shown,
					],
				],
			],
		];
	}

	/**
	 * Sections of the Style tab.
	 *
	 * @return array<int, array<string, mixed>>
	 */
	private static function style(): array {
		$has_border = [ 'spt_border', [ 'solid', 'dotted', 'dashed', 'double', 'groove', 'ridge', 'inset', 'outset' ] ];

		return [
			[
				'title'  => __( 'Titles', 'simple-posts-ticker' ),
				'help'   => __( 'The moving part of the ticker.', 'simple-posts-ticker' ),
				'fields' => [
					'spt_ticker_colour'       => [
						'label' => __( 'Text color', 'simple-posts-ticker' ),
					],
					'spt_ticker_bg_colour'    => [
						'label' => __( 'Background color', 'simple-posts-ticker' ),
					],
					'spt_size'                => [
						'label' => __( 'Font size', 'simple-posts-ticker' ),
						'help'  => __( 'For example 100%, 16px or 1.2em.', 'simple-posts-ticker' ),
					],
					'spt_ticker_link_padding' => [
						'label' => __( 'Space around each title', 'simple-posts-ticker' ),
						'help'  => __( '"0 10px" adds 10 pixels left and right of every title.', 'simple-posts-ticker' ),
					],
					'spt_ticker_padding'      => [
						'label' => __( 'Padding', 'simple-posts-ticker' ),
						'help'  => __( 'Space inside the moving area. "8px 0" makes the ticker taller.', 'simple-posts-ticker' ),
					],
					'spt_ticker_margin'       => [
						'label' => __( 'Margin', 'simple-posts-ticker' ),
						'help'  => __( 'Space around the moving area.', 'simple-posts-ticker' ),
					],
				],
			],
			[
				'title'  => __( 'Border', 'simple-posts-ticker' ),
				'help'   => '',
				'fields' => [
					'spt_border'        => [
						'label'   => __( 'Border style', 'simple-posts-ticker' ),
						'choices' => [
							'none'   => __( 'None', 'simple-posts-ticker' ),
							'solid'  => __( 'Solid', 'simple-posts-ticker' ),
							'dotted' => __( 'Dotted', 'simple-posts-ticker' ),
							'dashed' => __( 'Dashed', 'simple-posts-ticker' ),
							'double' => __( 'Double', 'simple-posts-ticker' ),
						],
					],
					'spt_border_width'  => [
						'label'   => __( 'Border width', 'simple-posts-ticker' ),
						'show_if' => $has_border,
					],
					'spt_border_colour' => [
						'label'   => __( 'Border color', 'simple-posts-ticker' ),
						'help'    => __( 'Leave empty to use the background color of the label.', 'simple-posts-ticker' ),
						'show_if' => $has_border,
					],
					'spt_border_radius' => [
						'label' => __( 'Rounded corners', 'simple-posts-ticker' ),
						'help'  => __( 'For example 4px. 0px gives square corners.', 'simple-posts-ticker' ),
					],
				],
			],
		];
	}

	/**
	 * Sections of the Motion tab.
	 *
	 * @return array<int, array<string, mixed>>
	 */
	private static function motion(): array {
		return [
			[
				'title'  => __( 'Movement', 'simple-posts-ticker' ),
				'help'   => __( 'Visitors who turned off animations on their device see a strip they can scroll by hand.', 'simple-posts-ticker' ),
				'fields' => [
					'spt_ticker_direction'       => [
						'label'   => __( 'Direction', 'simple-posts-ticker' ),
						'choices' => [
							'left'  => __( 'Right to left', 'simple-posts-ticker' ),
							'right' => __( 'Left to right', 'simple-posts-ticker' ),
						],
					],
					'spt_ticker_continuous_flow' => [
						'label' => __( 'Continuous flow', 'simple-posts-ticker' ),
						'help'  => __( 'Repeat the titles without a gap, instead of waiting until the last one has left.', 'simple-posts-ticker' ),
					],
					'spt_show_loop'              => [
						'label'   => __( 'Copies', 'simple-posts-ticker' ),
						'help'    => __( 'The fewest times the titles are repeated. More are added when needed to fill the width.', 'simple-posts-ticker' ),
						'show_if' => [ 'spt_ticker_continuous_flow', [ 'true' ] ],
					],
					'spt_stop_on_hover'          => [
						'label' => __( 'Pause on hover', 'simple-posts-ticker' ),
						'help'  => __( 'Makes the titles easier to read and click.', 'simple-posts-ticker' ),
					],
					'spt_visible'                => [
						'label' => __( 'Start in view', 'simple-posts-ticker' ),
						'help'  => __( 'Show the titles at once, instead of moving them in from the edge.', 'simple-posts-ticker' ),
					],
				],
			],
			[
				'title'  => __( 'Timing', 'simple-posts-ticker' ),
				'help'   => '',
				'fields' => [
					'spt_duration'    => [
						'label' => __( 'Duration', 'simple-posts-ticker' ),
						'unit'  => __( 'ms', 'simple-posts-ticker' ),
						'help'  => __( 'Time a title needs to cross the ticker. A higher number is slower; wide screens move faster.', 'simple-posts-ticker' ),
					],
					'spt_speed'       => [
						'label' => __( 'Fixed speed', 'simple-posts-ticker' ),
						'unit'  => __( 'px per second', 'simple-posts-ticker' ),
						'help'  => __( 'The same speed on every screen. Replaces Duration; 0 turns it off.', 'simple-posts-ticker' ),
					],
					'spt_delay_start' => [
						'label' => __( 'Delay before start', 'simple-posts-ticker' ),
						'unit'  => __( 'ms', 'simple-posts-ticker' ),
					],
				],
			],
		];
	}

	/**
	 * Sections of the Advanced tab.
	 *
	 * @return array<int, array<string, mixed>>
	 */
	private static function advanced(): array {
		return [
			[
				'title'  => __( 'Custom CSS', 'simple-posts-ticker' ),
				'help'   => __( 'Loaded on pages that show a ticker. Enter only the rules, without a style tag. The preview does not use it.', 'simple-posts-ticker' ),
				'fields' => [
					'spt_custom_css' => [
						'label'       => __( 'CSS', 'simple-posts-ticker' ),
						'placeholder' => '.spt-container .spt-item .spt-link:hover { text-decoration: underline; }',
					],
				],
			],
			[
				'title'  => __( 'Uninstall', 'simple-posts-ticker' ),
				'help'   => '',
				'fields' => [
					'spt_delete_data' => [
						'label' => __( 'Delete data on uninstall', 'simple-posts-ticker' ),
						'help'  => __( 'When you delete the plugin, also delete these settings and all Tickers. This cannot be undone.', 'simple-posts-ticker' ),
					],
				],
			],
		];
	}

	/**
	 * Post types to choose from.
	 *
	 * @return array<string, string> Labels by name.
	 */
	private static function post_types(): array {
		/**
		 * Filters the post types left out of the list on the settings screen.
		 *
		 * @param string[] $exclude Post type names. Default: attachment.
		 */
		$exclude = (array) apply_filters( 'spt_post_type_exclude_list', [ 'attachment' ] );
		$types   = [];

		foreach ( get_post_types( [ 'public' => true ], 'objects' ) as $type ) {
			if ( ! in_array( $type->name, $exclude, true ) ) {
				$types[ $type->name ] = $type->labels->name;
			}
		}

		$types[ TickerPostType::NAME ] = __( 'Tickers (your own messages)', 'simple-posts-ticker' );

		return $types;
	}
}
