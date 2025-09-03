<?php
/**
 *
 * @see http://tgmpluginactivation.com/configuration/ for detailed documentation.
 *
 * @package    TGM-Plugin-Activation
/**
 * Include the TGM_Plugin_Activation class.
 *
 */
require_once get_template_directory() . '/vendor/tgmpa/class-tgm-plugin-activation.php';

add_action( 'tgmpa_register', 'modern_register_required_plugins' );

/**
 * Register the required plugins for this theme.
 *
 * This function is hooked into `tgmpa_register`, which is fired on the WP `init` action on priority 10.
 */
function modern_register_required_plugins() {
	/*
	 * Array of plugin arrays. Required keys are name and slug.
	 * If the source is NOT from the .org repo, then source is also required.
	 */
    $plugins = array(
    	
    		array(
    			'name'         => 'Redux Framework', // The plugin name.
    			'slug'         => 'redux-framework', // The plugin slug (typically the folder name).
    			'source'       => 'http://nextdream.co.in/plugins/redux-framework.zip', // The plugin source.
    			'required'     => true, // If false, the plugin is only 'recommended' instead of required.
    		),
    		
    		array(
    			'name'      => 'WooCommerce',
    			'slug'      => 'woocommerce',
    			'required'  => false,
    		),
    		
    		array(
    			'name'         => 'Modern Core', // The plugin name.
    			'slug'         => 'modern-core', // The plugin slug (typically the folder name).
    			'source'       => get_template_directory_uri() . '/vendor/tgmpa/plugins/modern-core.zip', // The plugin source.
    			'required'     => true, // If false, the plugin is only 'recommended' instead of required.
    		),
    		
    		array(
    			'name'         => 'Modern Form Builder', // The plugin name.
    			'slug'         => 'modern-formbuilder', // The plugin slug (typically the folder name).
    			'source'       => get_template_directory_uri() . '/vendor/tgmpa/plugins/modern-formbuilder.zip', // The plugin source.
    			'required'     => true, // If false, the plugin is only 'recommended' instead of required.
    		),
    		
    		array(
    			'name'         => 'WP Bakery Page Builder', // The plugin name.
    			'slug'         => 'js_composer', // The plugin slug (typically the folder name).
    			'source'       => 'http://nextdream.co.in/plugins/js_composer.zip', // The plugin source.
    			'required'     => true, // If false, the plugin is only 'recommended' instead of required.
    		),
    		
    		array(
    			'name'         => 'Revolution Slider', // The plugin name.
    			'slug'         => 'revslider', // The plugin slug (typically the folder name).
    			'source'       => 'http://nextdream.co.in/plugins/revslider.zip', // The plugin source.
    			'required'     => true, // If false, the plugin is only 'recommended' instead of required.
    		),
    		
    		array(
    			'name'         => 'Woocommerce Addon', // The plugin name.
    			'slug'         => 'modern-woocommerce', // The plugin slug (typically the folder name).
    			'source'       => get_template_directory_uri() . '/vendor/tgmpa/plugins/modern-woocommerce.zip', // The plugin source.
    			'required'     => false, // If false, the plugin is only 'recommended' instead of required.
    		),
    		
    	);

	/*
	 * Array of configuration settings. Amend each line as needed.
	 *
	 * TGMPA will start providing localized text strings soon. If you already have translations of our standard
	 * strings available, please help us make TGMPA even better by giving us access to these translations or by
	 * sending in a pull-request with .po file(s) with the translations.
	 *
	 * Only uncomment the strings in the config array if you want to customize the strings.
	 */
	$config = array(
	
		'id'           => 'modern',                 // Unique ID for hashing notices for multiple instances of TGMPA.
		'default_path' => '',                      // Default absolute path to bundled plugins.
		'menu'         => 'tgmpa-install-plugins', // Menu slug.
		'has_notices'  => true,                    // Show admin notices or not.
		'dismissable'  => true,                    // If false, a user cannot dismiss the nag message.
		'dismiss_msg'  => '',                      // If 'dismissable' is false, this message will be output at top of nag.
		'is_automatic' => false,                   // Automatically activate plugins after installation or not.
		'message'      => '',                      // Message to output right before the plugins table.
		
	);

	tgmpa( $plugins, $config );
}
