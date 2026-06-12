<?php

/**
 * WP Pure
 *
 * @package           WPPure
 * @author            Patrick McCann, Mary Woodcock Kroble
 * @copyright         2026 University of St Andrews
 * @license           MIT
 *
 * @wordpress-plugin
 * Plugin Name: WP Pure
 * Plugin URI: https://github.com/pgmccann/wp-pure
 * Description: Displays data from an instance of Elsevier's Pure platform
 * Author: Patrick McCann, Mary Woodcock Kroble
 * License: MIT
 * License URI: https://opensource.org/license/mit
 */

/**
 * Activate the plugin.
 */
function pluginprefix_activate() {
  // ...
}
register_activation_hook( __FILE__, 'pluginprefix_activate' );

/**
 * Deactivate the plugin.
 */
function pluginprefix_deactivate() {
	// ...
}
register_deactivation_hook( __FILE__, 'pluginprefix_deactivate' );
?>
