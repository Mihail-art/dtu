<?php

/**
 * This file is read by WordPress to generate the plugin information in the plugin
 * admin area. This file also includes all of the dependencies used by the plugin,
 * registers the activation and deactivation functions, and defines a function
 * that starts the plugin.
 *
 * @link              https://modernnx.com/
 * @since             1.0.1
 * @package           moderncore_Core
 *
 * @wordpress-plugin
 * Plugin Name:       Modern Core
 * Plugin URI:        https://kamleshyadav.com/templatemonster/pets-food/
 * Description:       This is a required plugin for the Modern theme, It will enable all the core features for the theme.
 * Version:           1.0.0
 * Author:            Modern Themes
 * Author URI:        https://modernnx.com/
 * License:           GPL-2.0+
 * License URI:       http://www.gnu.org/licenses/gpl-2.0.txt
 * Text Domain:       modern-core
 * Domain Path:       /languages
 */

// If this file is called directly, abort.
if ( ! defined( 'WPINC' ) ) {
	die;
}

define( 'modern_Core_VERSION', '1.0.1' );

/**
 * The code that runs during plugin activation.
 * This action is documented in includes/class-modern-core-activator.php
 */
function activate_modern_core() {
	require_once plugin_dir_path( __FILE__ ) . 'includes/class-modern-core-activator.php';
	modern_Core_Activator::activate();
}

/**
 * The code that runs during plugin deactivation.
 * This action is documented in includes/class-modern-core-deactivator.php
 */
function deactivate_modern_core() {
	require_once plugin_dir_path( __FILE__ ) . 'includes/class-modern-core-deactivator.php';
	modern_Core_Deactivator::deactivate();
}

register_activation_hook( __FILE__, 'activate_modern_core' );
register_deactivation_hook( __FILE__, 'deactivate_modern_core' );

/**
 * The core plugin class that is used to define internationalization,
 * admin-specific hooks, and public-facing site hooks.
 */
require plugin_dir_path( __FILE__ ) . 'includes/class-modern-core.php';

/**
 * Begins execution of the plugin.
 *
 * Since everything within the plugin is registered via hooks,
 * then kicking off the plugin from this point in the file does
 * not affect the page life cycle.
 *
 * @since    1.0.0
 */
function run_modern_core() {

	$plugin = new modern_Core();
	$plugin->run();

}
run_modern_core();

//Load Visual Composer Default Templates
if(function_exists('vc_set_shortcodes_templates_dir')){
	$dir = plugin_dir_path( __FILE__ ) . '/vc_templates';
	vc_set_shortcodes_templates_dir( $dir );
}

//Custom Param: Preview for the shortocdes
if(function_exists('vc_add_shortcode_param')){ vc_add_shortcode_param( 'mt4_preview', 'mt4_preview_settings_field' ); }
function mt4_preview_settings_field( $settings, $value ) {
	
 return '<div class="mt4_preview_block"><img src="'.esc_attr($settings['url']).'" class="'.esc_attr( $settings['type'] ).'"></div>';
}

//Custom Css for the redux panel
function modern_addPanelCSS() {
    wp_register_style(
        'modern-redux-custom-css',
        plugins_url( 'admin/css/modern-redux-custom.css',__FILE__ ),
        array( 'redux-admin-css' ), // Be sure to include redux-admin-css so it's appended after the core css is applied
        time(),
        'all'
    );  
    wp_enqueue_style('modern-redux-custom-css');
	wp_enqueue_script( 'admin_isotop', get_template_directory_uri() . '/assets/js/plugins/isotop/isotop.min.js' );
}
add_action( 'redux/page/modern_options/enqueue', 'modern_addPanelCSS' );