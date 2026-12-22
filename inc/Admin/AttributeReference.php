<?php
/**
 * Shortcode attribute list on the settings screen.
 *
 * @package SimplePostsTicker
 */

declare( strict_types=1 );

namespace SimplePostsTicker\Admin;

defined( 'ABSPATH' ) || exit;

/**
 * Describes every attribute of [spt-posts-ticker].
 */
final class AttributeReference {

	/**
	 * Descriptions by group and attribute.
	 *
	 * @return array<string, array<string, string>>
	 */
	public static function groups(): array {
		return [
			__( 'Posts', 'simple-posts-ticker' )        => [
				'num_posts'     => __( 'Number of posts; -1 shows all.', 'simple-posts-ticker' ),
				'post_type'     => __( 'Post type, or several separated by commas. "spt_ticker" shows your own messages.', 'simple-posts-ticker' ),
				'order_by'      => __( 'date, modified, title, comment_count, menu_order, random or post__in (the order of include).', 'simple-posts-ticker' ),
				'order'         => __( 'DESC or ASC.', 'simple-posts-ticker' ),
				'category'      => __( 'Category IDs separated by commas; 0 means all.', 'simple-posts-ticker' ),
				'category_name' => __( 'Category slugs separated by commas. Replaces category.', 'simple-posts-ticker' ),
				'include'       => __( 'Show only these post IDs.', 'simple-posts-ticker' ),
				'exclude'       => __( 'Leave out these post IDs.', 'simple-posts-ticker' ),
			],
			__( 'Links', 'simple-posts-ticker' )        => [
				'hyperlink'  => __( 'Link the titles: yes or no.', 'simple-posts-ticker' ),
				'target'     => __( '_self (same tab) or _blank (new tab).', 'simple-posts-ticker' ),
				'no_follow'  => __( 'Add nofollow: yes or no.', 'simple-posts-ticker' ),
				'link_class' => __( 'Extra CSS classes for the links.', 'simple-posts-ticker' ),
			],
			__( 'Post info', 'simple-posts-ticker' )    => [
				'post_info'          => __( 'none, pub_date, mod_date, pub_author, mod_author or excerpt.', 'simple-posts-ticker' ),
				'post_info_position' => __( 'left (before the title) or right.', 'simple-posts-ticker' ),
				'post_info_sep'      => __( 'Text between title and info.', 'simple-posts-ticker' ),
				'post_info_start'    => __( 'Text before the info, such as "(".', 'simple-posts-ticker' ),
				'post_info_end'      => __( 'Text after the info, such as ")".', 'simple-posts-ticker' ),
				'post_info_colour'   => __( 'Color of the info.', 'simple-posts-ticker' ),
			],
			__( 'Label', 'simple-posts-ticker' )        => [
				'show_label'      => __( 'Show the label: yes or no.', 'simple-posts-ticker' ),
				'label_text'      => __( 'Text of the label.', 'simple-posts-ticker' ),
				'label_position'  => __( 'left or right.', 'simple-posts-ticker' ),
				'label_text_size' => __( 'Font size.', 'simple-posts-ticker' ),
				'label_margin'    => __( 'Space around the label.', 'simple-posts-ticker' ),
				'label_padding'   => __( 'Space inside the label.', 'simple-posts-ticker' ),
				'label_colour'    => __( 'Text color.', 'simple-posts-ticker' ),
				'label_bg_colour' => __( 'Background color.', 'simple-posts-ticker' ),
			],
			__( 'Style', 'simple-posts-ticker' )        => [
				'content_size'         => __( 'Font size of the titles.', 'simple-posts-ticker' ),
				'content_margin'       => __( 'Space around the moving area.', 'simple-posts-ticker' ),
				'content_padding'      => __( 'Space inside the moving area.', 'simple-posts-ticker' ),
				'content_link_padding' => __( 'Space around each title.', 'simple-posts-ticker' ),
				'content_colour'       => __( 'Text color.', 'simple-posts-ticker' ),
				'content_bg_colour'    => __( 'Background color.', 'simple-posts-ticker' ),
				'ticker_border'        => __( 'none, solid, dotted, dashed, double, groove, ridge, inset or outset.', 'simple-posts-ticker' ),
				'ticker_border_width'  => __( 'Border width.', 'simple-posts-ticker' ),
				'ticker_border_radius' => __( 'Rounded corners.', 'simple-posts-ticker' ),
				'ticker_border_colour' => __( 'Border color.', 'simple-posts-ticker' ),
				'css_class'            => __( 'Extra CSS classes for the moving area.', 'simple-posts-ticker' ),
			],
			__( 'Motion', 'simple-posts-ticker' )       => [
				'ticker_direction' => __( 'left (right to left) or right (left to right).', 'simple-posts-ticker' ),
				'ticker_cflow'     => __( 'Continuous flow: true or false.', 'simple-posts-ticker' ),
				'ticker_loop'      => __( 'Fewest copies of the titles with continuous flow.', 'simple-posts-ticker' ),
				'ticker_pause'     => __( 'Pause on hover: true or false.', 'simple-posts-ticker' ),
				'ticker_visible'   => __( 'Start in view: true or false.', 'simple-posts-ticker' ),
				'ticker_duration'  => __( 'Milliseconds to cross the ticker.', 'simple-posts-ticker' ),
				'ticker_speed'     => __( 'Pixels per second. Replaces ticker_duration.', 'simple-posts-ticker' ),
				'ticker_delay'     => __( 'Milliseconds before the ticker starts.', 'simple-posts-ticker' ),
			],
			__( 'Empty ticker', 'simple-posts-ticker' ) => [
				'no_content'      => __( 'none (show nothing) or text (show a message).', 'simple-posts-ticker' ),
				'no_content_text' => __( 'The message.', 'simple-posts-ticker' ),
			],
		];
	}
}
