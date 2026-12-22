<?php
/**
 * List of settings.
 *
 * @package SimplePostsTicker
 */

declare( strict_types=1 );

namespace SimplePostsTicker\Settings;

defined( 'ABSPATH' ) || exit;

/**
 * Every setting: its type, default and matching shortcode attribute.
 *
 * Reading, saving, importing and the shortcode all use this list. The option
 * keys and attribute names are public; do not rename them. Labels are in
 * Admin\Layout, because translations are not ready this early.
 *
 * Types: integer, choice, switch (two strings, [ on, off ]), size, color,
 * line (trimmed text), phrase (text that keeps its outer spaces), post_types,
 * terms, css.
 */
final class Schema {

	public const FIELDS = [
		// Posts.
		'spt_num_posts'              => [
			'attribute' => 'num_posts',
			'type'      => 'integer',
			'default'   => 5,
			'min'       => -1,
			'not'       => 0,
		],
		'spt_post_type'              => [
			'attribute' => 'post_type',
			'type'      => 'post_types',
			'default'   => 'post',
		],
		'spt_show_orderby'           => [
			'attribute' => 'order_by',
			'type'      => 'choice',
			'default'   => 'date',
			'choices'   => [ 'date', 'modified', 'rand', 'title', 'menu_order', 'comment_count', 'author', 'name', 'ID', 'post__in', 'none' ],
			'aliases'   => [
				'random'        => 'rand',
				'post_date'     => 'date',
				'post_modified' => 'modified',
				'post_title'    => 'title',
				'post_author'   => 'author',
				'post_name'     => 'name',
			],
		],
		'spt_show_order'             => [
			'attribute' => 'order',
			'type'      => 'choice',
			'default'   => 'DESC',
			'choices'   => [ 'DESC', 'ASC' ],
		],
		'spt_post_cat'               => [
			'attribute' => 'category',
			'type'      => 'terms',
			'default'   => [],
		],

		// Label.
		'spt_show_label'             => [
			'attribute' => 'show_label',
			'type'      => 'switch',
			'default'   => 'yes',
			'choices'   => [ 'yes', 'no' ],
		],
		'spt_label_position'         => [
			'attribute' => 'label_position',
			'type'      => 'choice',
			'default'   => 'left',
			'choices'   => [ 'left', 'right' ],
		],
		'spt_label_text'             => [
			'attribute' => 'label_text',
			'type'      => 'line',
			'default'   => '',
		],
		'spt_label_font_size'        => [
			'attribute' => 'label_text_size',
			'type'      => 'size',
			'default'   => '100%',
		],
		'spt_margin'                 => [
			'attribute' => 'label_margin',
			'type'      => 'size',
			'default'   => '0',
		],
		'spt_padding'                => [
			'attribute' => 'label_padding',
			'type'      => 'size',
			'default'   => '0 10px',
		],
		'spt_label_text_colour'      => [
			'attribute' => 'label_colour',
			'type'      => 'color',
			'default'   => '',
		],
		'spt_label_bg_colour'        => [
			'attribute' => 'label_bg_colour',
			'type'      => 'color',
			'default'   => '',
		],

		// Border.
		'spt_border'                 => [
			'attribute' => 'ticker_border',
			'type'      => 'choice',
			'default'   => 'solid',
			'choices'   => [ 'none', 'solid', 'dotted', 'dashed', 'double', 'groove', 'ridge', 'inset', 'outset' ],
		],
		'spt_border_width'           => [
			'attribute' => 'ticker_border_width',
			'type'      => 'size',
			'default'   => '3px',
		],
		'spt_border_radius'          => [
			'attribute' => 'ticker_border_radius',
			'type'      => 'size',
			'default'   => '0px',
		],
		'spt_border_colour'          => [
			'attribute' => 'ticker_border_colour',
			'type'      => 'color',
			'default'   => '',
		],

		// Text.
		'spt_size'                   => [
			'attribute' => 'content_size',
			'type'      => 'size',
			'default'   => '100%',
		],
		'spt_ticker_margin'          => [
			'attribute' => 'content_margin',
			'type'      => 'size',
			'default'   => '0',
		],
		'spt_ticker_padding'         => [
			'attribute' => 'content_padding',
			'type'      => 'size',
			'default'   => '0',
		],
		'spt_ticker_colour'          => [
			'attribute' => 'content_colour',
			'type'      => 'color',
			'default'   => '',
		],
		'spt_ticker_bg_colour'       => [
			'attribute' => 'content_bg_colour',
			'type'      => 'color',
			'default'   => '',
		],
		'spt_ticker_link_padding'    => [
			'attribute' => 'content_link_padding',
			'type'      => 'size',
			'default'   => '0 10px',
		],

		// Motion.
		'spt_ticker_direction'       => [
			'attribute' => 'ticker_direction',
			'type'      => 'choice',
			'default'   => 'right',
			'choices'   => [ 'left', 'right' ],
		],
		'spt_ticker_continuous_flow' => [
			'attribute' => 'ticker_cflow',
			'type'      => 'switch',
			'default'   => 'false',
			'choices'   => [ 'true', 'false' ],
		],
		'spt_show_loop'              => [
			'attribute' => 'ticker_loop',
			'type'      => 'integer',
			'default'   => 1,
			'min'       => 1,
			'max'       => 50,
		],
		'spt_stop_on_hover'          => [
			'attribute' => 'ticker_pause',
			'type'      => 'switch',
			'default'   => 'false',
			'choices'   => [ 'true', 'false' ],
		],
		'spt_duration'               => [
			'attribute' => 'ticker_duration',
			'type'      => 'integer',
			'default'   => 5000,
			'min'       => 0,
			'not'       => 0,
		],
		'spt_speed'                  => [
			'attribute' => 'ticker_speed',
			'type'      => 'integer',
			'default'   => 0,
			'min'       => 0,
		],
		'spt_visible'                => [
			'attribute' => 'ticker_visible',
			'type'      => 'switch',
			'default'   => 'false',
			'choices'   => [ 'true', 'false' ],
		],
		'spt_delay_start'            => [
			'attribute' => 'ticker_delay',
			'type'      => 'integer',
			'default'   => 100,
			'min'       => 0,
		],

		// Links and post info.
		'spt_enable_link'            => [
			'attribute' => 'hyperlink',
			'type'      => 'switch',
			'default'   => 'yes',
			'choices'   => [ 'yes', 'no' ],
		],
		'spt_target'                 => [
			'attribute' => 'target',
			'type'      => 'choice',
			'default'   => '_self',
			'choices'   => [ '_self', '_blank' ],
		],
		'spt_no_follow'              => [
			'attribute' => 'no_follow',
			'type'      => 'switch',
			'default'   => 'no',
			'choices'   => [ 'yes', 'no' ],
		],
		'spt_show_info'              => [
			'attribute' => 'post_info',
			'type'      => 'choice',
			'default'   => 'none',
			'choices'   => [ 'none', 'pub_date', 'mod_date', 'pub_author', 'mod_author', 'excerpt' ],
		],
		'spt_show_info_position'     => [
			'attribute' => 'post_info_position',
			'type'      => 'choice',
			'default'   => 'right',
			'choices'   => [ 'left', 'right' ],
		],
		'spt_post_info_sep'          => [
			'attribute' => 'post_info_sep',
			'type'      => 'phrase',
			'default'   => ' - ',
		],
		'spt_post_info_colour'       => [
			'attribute' => 'post_info_colour',
			'type'      => 'color',
			'default'   => '',
		],

		// Empty ticker.
		'spt_no_content_type'        => [
			'attribute' => 'no_content',
			'type'      => 'choice',
			'default'   => 'none',
			'choices'   => [ 'none', 'text' ],
		],
		'spt_no_content_text'        => [
			'attribute' => 'no_content_text',
			'type'      => 'line',
			'default'   => '',
		],

		// Advanced (no shortcode attribute).
		'spt_custom_css'             => [
			'type'    => 'css',
			'default' => '',
		],
		'spt_delete_data'            => [
			'type'    => 'switch',
			'default' => '',
			'choices' => [ '1', '' ],
		],
	];
}
