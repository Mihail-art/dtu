<?php

/**
 * The admin-specific functionality of the plugin.
 *
 * @link       https://modernnx.com/
 * @since      1.0.0
 *
 * @package    modern_Core
 * @subpackage modern_Core/admin
 */

/**
 * The admin-specific functionality of the plugin.
 *
 * Defines the plugin name, version, and two examples hooks for how to
 * enqueue the admin-specific stylesheet and JavaScript.
 *
 * @package    modern_Core
 * @subpackage modern_Core/admin
 * @author     Kamleshyadav <admin@himanshusofttech.com>
 */
class modern_Core_Admin {

	/**
	 * The ID of this plugin.
	 *
	 * @since    1.0.0
	 * @access   private
	 * @var      string    $plugin_name    The ID of this plugin.
	 */
	private $plugin_name;

	/**
	 * The version of this plugin.
	 *
	 * @since    1.0.0
	 * @access   private
	 * @var      string    $version    The current version of this plugin.
	 */
	private $version;

	/**
	 * Initialize the class and set its properties.
	 *
	 * @since    1.0.0
	 * @param      string    $plugin_name       The name of this plugin.
	 * @param      string    $version    The version of this plugin.
	 */
	public function __construct( $plugin_name, $version ) {

		$this->plugin_name = $plugin_name;
		$this->version = $version;
		
		if ( class_exists( "WPBakeryShortCode" ) ){
			require_once plugin_dir_path( dirname( __FILE__ ) ) . 'admin/shortcodes/modern-shortcodes-map.php';
			require_once plugin_dir_path( dirname( __FILE__ ) ) . 'admin/shortcodes/modern-shortcodes-view.php';
		}
		
			require_once plugin_dir_path( dirname( __FILE__ ) ) . 'admin/modern-customposts.php';
			require_once plugin_dir_path( dirname( __FILE__ ) ) . 'admin/modern-widgets.php';
			require_once plugin_dir_path( dirname( __FILE__ ) ) . 'admin/modern-core-functions.php';
			require_once plugin_dir_path( dirname( __FILE__ ) ) . 'includes/aq_resizer.php';
			require_once plugin_dir_path( dirname( __FILE__ ) ) . 'admin/wordpress-reset.php';
		
		//Load Redux Framework Option And Extension
		if( class_exists( 'ReduxFramework' ) ){	
			require_once plugin_dir_path( dirname( __FILE__ ) ) . 'admin/options/modern-config.php';
			require_once plugin_dir_path( dirname( __FILE__ ) ) . 'admin/options/custom-extensions/loader.php';
			require_once plugin_dir_path( dirname( __FILE__ ) ) . 'admin/modern-demo-importer.php';
		}
		
		add_action( 'wp_ajax_modern_reset_main_menu', array($this,'modern_reset_main_menu') );
		
	}

	/**
	 * Register the stylesheets for the admin area.
	 *
	 * @since    1.0.0
	 */
	public function enqueue_styles() {

		/**
		 * This function is provided for demonstration purposes only.
		 *
		 * An instance of this class should be passed to the run() function
		 * defined in modern_Core_Loader as all of the hooks are defined
		 * in that particular class.
		 *
		 * The modern_Core_Loader will then create the relationship
		 * between the defined hooks and the functions defined in this
		 * class.
		 */

		wp_enqueue_style( $this->plugin_name, plugin_dir_url( __FILE__ ) . 'css/modern-core-admin.css', array(), $this->version, 'all' );

	}

	/**
	 * Register the JavaScript for the admin area.
	 *
	 * @since    1.0.0
	 */
	public function enqueue_scripts() {

		/**
		 * This function is provided for demonstration purposes only.
		 *
		 * An instance of this class should be passed to the run() function
		 * defined in modern_Core_Loader as all of the hooks are defined
		 * in that particular class.
		 *
		 * The modern_Core_Loader will then create the relationship
		 * between the defined hooks and the functions defined in this
		 * class.
		 */

		wp_enqueue_script( $this->plugin_name, plugin_dir_url( __FILE__ ) . 'js/modern-core-admin.js', array( 'jquery' ), $this->version, false );
		
	}
	
		/****** Reset Main Menu, Required For Demo Importer ******/
	
	public function modern_reset_main_menu(){
		if(isset($_POST['action']) && $_POST['action'] == 'modern_reset_main_menu'){
			$term = get_term_by('slug', 'main-menu', 'nav_menu');
			$object_ids = get_objects_in_term( $term->term_id, 'nav_menu' );
			foreach( $object_ids as $id ){
				$ff = wp_delete_object_term_relationships( $id, 'nav_menu' );
				print_r($ff);
			}
			wp_die();
		}
	}
}
