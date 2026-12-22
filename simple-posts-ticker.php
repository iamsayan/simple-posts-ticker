<?php
/**
 * Plugin Name:       Simple Posts Ticker
 * Plugin URI:        https://wordpress.org/plugins/simple-posts-ticker/
 * Description:       Shows your latest posts, or your own messages, in a scrolling news ticker. Add it anywhere with a shortcode.
 * Version:           2.0.0
 * Requires at least: 5.6
 * Requires PHP:      7.4
 * Author:            Sayan Datta
 * Author URI:        https://www.sayandatta.co.in
 * License:           GPLv3
 * License URI:       https://www.gnu.org/licenses/gpl-3.0.html
 * Text Domain:       simple-posts-ticker
 * Domain Path:       /languages
 *
 * Simple Posts Ticker is free software: you can redistribute it and/or modify
 * it under the terms of the GNU General Public License as published by
 * the Free Software Foundation, either version 3 of the License, or
 * any later version.
 *
 * Simple Posts Ticker is distributed in the hope that it will be useful,
 * but WITHOUT ANY WARRANTY; without even the implied warranty of
 * MERCHANTABILITY or FITNESS FOR A PARTICULAR PURPOSE. See the
 * GNU General Public License for more details.
 *
 * You should have received a copy of the GNU General Public License
 * along with Simple Posts Ticker. If not, see <http://www.gnu.org/licenses/>.
 *
 * @package SimplePostsTicker
 */

defined( 'ABSPATH' ) || exit;

define( 'SPT_PLUGIN_VERSION', '2.0.0' );
define( 'SPT_PLUGIN_FILE', __FILE__ );

// Keep this file free of newer syntax: it must load on old PHP to show the notice.
if ( PHP_VERSION_ID < 70400 ) {
	add_action(
		'admin_notices',
		function () {
			echo '<div class="notice notice-error"><p>' . esc_html__( 'Simple Posts Ticker needs PHP 7.4 or newer. Please ask your host to update PHP.', 'simple-posts-ticker' ) . '</p></div>';
		}
	);
	return;
}

require_once __DIR__ . '/vendor/autoload.php';
require_once __DIR__ . '/functions.php';

register_activation_hook( __FILE__, array( SimplePostsTicker\Lifecycle::class, 'activate' ) );
register_deactivation_hook( __FILE__, array( SimplePostsTicker\Lifecycle::class, 'deactivate' ) );

SimplePostsTicker\Plugin::boot();
