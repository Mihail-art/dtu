<?php

/**
 * Fired during plugin activation
 *
 * @link       http://kamleshyadav.com/
 * @since      1.0.0
 *
 * @package    modern_Core
 * @subpackage  modern_Core/includes
 */

/**
 * Fired during plugin activation.
 *
 * This class defines all code necessary to run during the plugin's activation.
 *
 * @since      1.0.0
 * @package   modern_Core
 * @subpackage modern_Core/includes
 * @author     Kamleshyadav <admin@himanshusofttech.com>
 */
class modern_Core_Activator {

	/**
	 * Short Description. (use period)
	 *
	 * Long Description.
	 *
	 * @since    1.0.0
	 */
	 
	public static function activate() {
		//Default Menu Creation, helpful for demo importer purpose
		$menu_names = array( 'Main Menu', 'Mega Menu', 'Left Menu', 'Right Menu' );
		foreach( $menu_names as $name ){
			$menu_exists = wp_get_nav_menu_object( $name ); //Return false on failure.		
			if(!$menu_exists){
				wp_create_nav_menu($name);
			}
		}	
	}
	
}
