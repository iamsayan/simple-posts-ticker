<?php
/**
 * Runs when the plugin is deleted.
 *
 * Settings and tickers are deleted only on sites where "Delete data on
 * uninstall" is on. Notice flags are always removed.
 *
 * @package SimplePostsTicker
 */

defined( 'WP_UNINSTALL_PLUGIN' ) || exit;

if ( PHP_VERSION_ID < 70400 ) {
	return;
}

require_once __DIR__ . '/vendor/autoload.php';

SimplePostsTicker\Lifecycle::uninstall();
