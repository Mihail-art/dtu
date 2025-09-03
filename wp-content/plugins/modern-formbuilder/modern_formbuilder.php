<?php

/**
 * The plugin bootstrap file
 *
 * This file is read by WordPress to generate the plugin information in the plugin
 * admin area. This file also includes all of the dependencies used by the plugin,
 * registers the activation and deactivation functions, and defines a function
 * that starts the plugin.
 *
 * @link              https://nextdream.co.in/artfurniture/
 * @since             1.0.1
 * @package           modern_formbuilder
 *
 * @wordpress-plugin
 * Plugin Name:       Modern Form Builder
 * Plugin URI:        https://nextdream.co.in/artfurniture/
 * Description:       Build Contact Forms, Newsletters, using this plugin.
 * Version:           1.0.1
 * Author:            Next Dream
 * License:           GPL-2.0+
 * License URI:       http://www.gnu.org/licenses/gpl-2.0.txt
 * Text Domain:       modern_formbuilder
 * Domain Path:       /languages
 */

// If this file is called directly, abort.
if ( ! defined( 'WPINC' ) ) {
	die;
}

/**
 * Currently plugin version.
 * Start at version 1.0.0 and use SemVer - https://semver.org
 * Rename this for your plugin and update it as you release new versions.
 */
define( 'modern_FORMBUILDER_VERSION', '1.0.0' );
defined( 'modern_FORMBUILDER_PATH' ) OR define( 'modern_FORMBUILDER_PATH', plugin_dir_path(__FILE__) );
defined( 'modern_FORMBUILDER_URL' ) OR define( 'modern_FORMBUILDER_URL', plugin_dir_url(__FILE__) );

/**
 * The code that runs during plugin activation.
 * This action is documented in includes/class-modern_formbuilder-activator.php
 */
function activate_modern_formbuilder() {
	require_once plugin_dir_path( __FILE__ ) . 'includes/class-modern_formbuilder-activator.php';
	modern_formbuilder_Activator::activate();
}

/**
 * The code that runs during plugin deactivation.
 * This action is documented in includes/class-modern_formbuilder-deactivator.php
 */
function deactivate_modern_formbuilder() {
	require_once plugin_dir_path( __FILE__ ) . 'includes/class-modern_formbuilder-deactivator.php';
	modern_formbuilder_Deactivator::deactivate();
}

register_activation_hook( __FILE__, 'activate_modern_formbuilder' );
register_deactivation_hook( __FILE__, 'deactivate_modern_formbuilder' );

/**
 * The core plugin class that is used to define internationalization,
 * admin-specific hooks, and public-facing site hooks.
 */
require plugin_dir_path( __FILE__ ) . 'includes/class-modern_formbuilder.php';

/**
 * Begins execution of the plugin.
 *
 * Since everything within the plugin is registered via hooks,
 * then kicking off the plugin from this point in the file does
 * not affect the page life cycle.
 *
 * @since    1.0.0
 */
function run_modern_formbuilder() {

	$plugin = new modern_formbuilder();
	$plugin->run();

}
run_modern_formbuilder();