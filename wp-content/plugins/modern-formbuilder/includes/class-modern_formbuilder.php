<?php

/**
 * The file that defines the core plugin class
 *
 * A class definition that includes attributes and functions used across both the
 * public-facing side of the site and the admin area.
 *
 * @link       #
 * @since      1.0.0
 *
 * @package    modern_formbuilder
 * @subpackage modern_formbuilder/includes
 */

/**
 * The core plugin class.
 *
 * This is used to define internationalization, admin-specific hooks, and
 * public-facing site hooks.
 *
 * Also maintains the unique identifier of this plugin as well as the current
 * version of the plugin.
 *
 * @since      1.0.0
 * @package    modern_formbuilder
 * @subpackage modern_formbuilder/includes
 * @author     Kamleshyadav <#>
 */
class modern_formbuilder {

	/**
	 * The loader that's responsible for maintaining and registering all hooks that power
	 * the plugin.
	 *
	 * @since    1.0.0
	 * @access   protected
	 * @var      modern_formbuilder_Loader    $loader    Maintains and registers all hooks for the plugin.
	 */
	protected $loader;

	/**
	 * The unique identifier of this plugin.
	 *
	 * @since    1.0.0
	 * @access   protected
	 * @var      string    $plugin_name    The string used to uniquely identify this plugin.
	 */
	protected $plugin_name;

	/**
	 * The current version of the plugin.
	 *
	 * @since    1.0.0
	 * @access   protected
	 * @var      string    $version    The current version of the plugin.
	 */
	protected $version;

	/**
	 * Define the core functionality of the plugin.
	 *
	 * Set the plugin name and the plugin version that can be used throughout the plugin.
	 * Load the dependencies, define the locale, and set the hooks for the admin area and
	 * the public-facing side of the site.
	 *
	 * @since    1.0.0
	 */
	public function __construct() {
		if ( defined( 'modern_FORMBUILDER_VERSION' ) ) {
			$this->version = modern_FORMBUILDER_VERSION;
		} else {
			$this->version = '1.0.0';
		}
		$this->plugin_name = 'modern_formbuilder';

		$this->load_dependencies();
		$this->set_locale();
		$this->define_admin_hooks();
		$this->define_public_hooks();
		add_action('admin_menu', array($this, 'modern_formbuilder_menus') );
		add_action( 'admin_head', array($this, 'hide_add_new_form_page') );
	
	}
	/**
	 * Load the required dependencies for this plugin.
	 *
	 * Include the following files that make up the plugin:
	 *
	 * - modern_formbuilder_Loader. Orchestrates the hooks of the plugin.
	 * - modern_formbuilder_i18n. Defines internationalization functionality.
	 * - modern_formbuilder_Admin. Defines all hooks for the admin area.
	 * - modern_formbuilder_Public. Defines all hooks for the public side of the site.
	 *
	 * Create an instance of the loader which will be used to register the hooks
	 * with WordPress.
	 *
	 * @since    1.0.0
	 * @access   private
	 */
	private function load_dependencies() {

		/**
		 * The class responsible for orchestrating the actions and filters of the
		 * core plugin.
		 */
		require_once plugin_dir_path( dirname( __FILE__ ) ) . 'includes/class-modern_formbuilder-loader.php';

		/**
		 * The class responsible for defining internationalization functionality
		 * of the plugin.
		 */
		require_once plugin_dir_path( dirname( __FILE__ ) ) . 'includes/class-modern_formbuilder-i18n.php';

		/**
		 * The class responsible for defining all actions that occur in the admin area.
		 */
		require_once plugin_dir_path( dirname( __FILE__ ) ) . 'admin/class-modern_formbuilder-admin.php';

		/**
		 * The class responsible for defining all actions that occur in the public-facing
		 * side of the site.
		 */
		require_once plugin_dir_path( dirname( __FILE__ ) ) . 'public/class-modern_formbuilder-public.php';

		$this->loader = new modern_formbuilder_Loader();

	}

	/**
	 * Define the locale for this plugin for internationalization.
	 *
	 * Uses the modern_formbuilder_i18n class in order to set the domain and to register the hook
	 * with WordPress.
	 *
	 * @since    1.0.0
	 * @access   private
	 */
	private function set_locale() {

		$plugin_i18n = new modern_formbuilder_i18n();

		$this->loader->add_action( 'plugins_loaded', $plugin_i18n, 'load_plugin_textdomain' );

	}

	/**
	 * Register all of the hooks related to the admin area functionality
	 * of the plugin.
	 *
	 * @since    1.0.0
	 * @access   private
	 */
	private function define_admin_hooks() {

		$plugin_admin = new modern_formbuilder_Admin( $this->get_plugin_name(), $this->get_version() );

		$this->loader->add_action( 'admin_enqueue_scripts', $plugin_admin, 'enqueue_styles' );
		$this->loader->add_action( 'admin_enqueue_scripts', $plugin_admin, 'enqueue_scripts' );
		
	}

	/**
	 * Register all of the hooks related to the public-facing functionality
	 * of the plugin.
	 *
	 * @since    1.0.0
	 * @access   private
	 */
	private function define_public_hooks() {

		$plugin_public = new modern_formbuilder_Public( $this->get_plugin_name(), $this->get_version() );

		$this->loader->add_action( 'wp_enqueue_scripts', $plugin_public, 'enqueue_styles' );
		$this->loader->add_action( 'wp_enqueue_scripts', $plugin_public, 'enqueue_scripts' );

	}

	/**
	 * Run the loader to execute all of the hooks with WordPress.
	 *
	 * @since    1.0.0
	 */
	public function run() {
		$this->loader->run();
	}

	/**
	 * The name of the plugin used to uniquely identify it within the context of
	 * WordPress and to define internationalization functionality.
	 *
	 * @since     1.0.0
	 * @return    string    The name of the plugin.
	 */
	public function get_plugin_name() {
		return $this->plugin_name;
	}

	/**
	 * The reference to the class that orchestrates the hooks with the plugin.
	 *
	 * @since     1.0.0
	 * @return    modern_formbuilder_Loader    Orchestrates the hooks of the plugin.
	 */
	public function get_loader() {
		return $this->loader;
	}
	
	public function modern_formbuilder_menus(){
			$pageTitle = isset($_GET['action']) && $_GET['action'] == 'edit' ? 'Edit Form' : 'ALL Forms';
			
			add_menu_page('Form Builder', 'Form Builder', 'administrator', 'modern-form',  array($this,'modern_form_main_page'), 'dashicons-email' );
			
			add_submenu_page( 'modern-form', 'Form Builder', 'Form Builder', 'administrator', 'form-builder',  array($this,'modern_form_main_page') );
			
			add_submenu_page( 'modern-form', $pageTitle, 'Forms', 'administrator', 'modern-forms', array($this,
			'modern_form_main_all_forms') );
		
			
			add_submenu_page( 'modern-form', 'Form Data', 'Form Data', 'administrator', 'modern-form-data', array($this,'modern_form_database') );
			remove_submenu_page( 'modern-form', 'modern-form' );
			
			add_submenu_page( 'modern-form', 'Autoresponders', 'Autoresponders', 'manage_options', 'modern-autoresponder', array($this,'autoresponder') );
	}

	public function autoresponder(){
		$autoresponder = get_option('modern_autoresponder_settings');
		$CustomHtml = get_option('modern_custom_html_settings');
		require_once plugin_dir_path( dirname( __FILE__ ) ) . 'admin/autoresponder/autoresponder.php';
	}
	
	public function hide_add_new_form_page(){
		remove_submenu_page( 'modern-form', 'form-builder' );
		//remove_submenu_page( 'modern-lead', 'modern-new-form' );
	}
		
	public function modern_form_main_page(){
		require_once plugin_dir_path( dirname( __FILE__ ) ) . 'includes/modern_form_mainpage.php';
	}
	
	public function modern_form_main_all_forms(){
		require_once plugin_dir_path( dirname( __FILE__ ) ) . 'includes/modern_all_froms_render.php';
	}
	
	public function modern_form_main_addnew(){
		$this->modern_form_main_page();
	}
	
	/***** Form Database Tabel *****/
	public function modern_form_database(){
		require_once plugin_dir_path( dirname( __FILE__ ) ) . 'includes/modern_form_datatable.php';
	}

	/**
	 * Retrieve the version number of the plugin.
	 *
	 * @since     1.0.0
	 * @return    string    The version number of the plugin.
	 */
	public function get_version() {
		return $this->version;
	}

}