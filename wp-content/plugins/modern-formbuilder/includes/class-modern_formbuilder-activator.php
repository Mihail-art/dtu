<?php

/**
 * Fired during plugin activation
 *
 * @link       #
 * @since      1.0.0
 *
 * @package    modern_formbuilder
 * @subpackage modern_formbuilder/includes
 */

/**
 * Fired during plugin activation.
 *
 * This class defines all code necessary to run during the plugin's activation.
 *
 * @since      1.0.0
 * @package    modern_formbuilder
 * @subpackage modern_formbuilder/includes
 * @author     Kamleshyadav <#>
 */
class modern_formbuilder_Activator {

	/**
	 * Short Description. (use period)
	 *
	 * Long Description.
	 *
	 * @since    1.0.0
	 */
	public static function activate() {
		
		//Create Table For form_builder
		global $wpdb;
		$charset_collate = $wpdb->get_charset_collate();
		$table_name1 = $wpdb->prefix . 'modern_form_builder';
		$table_name2 = $wpdb->prefix . 'modern_form_database';

		$table1 = "CREATE TABLE $table_name1 (
			ID mediumint(9) NOT NULL AUTO_INCREMENT,
			Name varchar(100) NOT NULL,
			Data varchar(8000) NOT NULL,
			Mail varchar(800) NOT NULL,
			Messages varchar(800) NOT NULL,
			Render_As varchar(20) NOT NULL,
			Responder varchar(160) NOT NULL,
			Additional_Settings varchar(800) NOT NULL,
			Date_Created date NOT NULL,
			PRIMARY KEY (ID)
		) $charset_collate;";
		
		$table2 = "CREATE TABLE $table_name2 (
			ID mediumint(9) NOT NULL AUTO_INCREMENT,
			Form_Name varchar(100) NOT NULL,
			User_Email varchar(40) NOT NULL,
			Form_Data varchar(8000) NOT NULL,
			Date_Created date NOT NULL,
			PRIMARY KEY (ID)
		) $charset_collate;";

		require_once( ABSPATH . 'wp-admin/includes/upgrade.php' );
		dbDelta( array($table1,$table2) );
	}

}