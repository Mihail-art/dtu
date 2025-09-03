<?php

    /**
     * ReduxFramework Barebones Sample Config File
     * For full documentation, please visit: http://docs.reduxframework.com/
     */

    if ( ! class_exists( 'Redux' ) ) {
        return;
    }
	
	$tutorialHTML = $topHeaderPreview = $footerPreview = $faqHTML = '';
    Redux_Functions::initWpFilesystem();
	global $wp_filesystem,$wpdb;
	$topHeaderPreview = $wp_filesystem->get_contents( dirname( __FILE__ ) . '/topheader-preview.html' );
	$footerPreview = $wp_filesystem->get_contents( dirname( __FILE__ ) . '/footer-preview.html' );
	$faqHTML = $wp_filesystem->get_contents( dirname( __FILE__ ) . '/faq.html' );
		
	$mt_forms = array( '0' => 'Select' );
	$table_name = $wpdb->prefix . 'modern_form_builder';
	
	if($wpdb->get_var("SHOW TABLES LIKE '$table_name'") == $table_name) {
		$data = $wpdb->get_results ( "SELECT * FROM $table_name" );
		foreach( $data as $form ){
			$mt_forms[$form->ID] = $form->Name;
		}
	}

    // This is your option name where all the Redux data is stored.
    $opt_name = "modern_options";

    /**
     * ---> SET ARGUMENTS
     * All the possible arguments for Redux.
     * For full documentation on arguments, please refer to: https://github.com/ReduxFramework/ReduxFramework/wiki/Arguments
     * */

    $theme = wp_get_theme(); // For use with some settings. Not necessary.

    $args = array(
        // TYPICAL -> Change these values as you need/desire
        'opt_name'             => $opt_name,
        // This is where your data is stored in the database and also becomes your global variable name.
        'display_name'         => $theme->get( 'Name' ),
        // Name that appears at the top of your panel
        'display_version'      => $theme->get( 'Version' ),
        // Version that appears at the top of your panel
        'menu_type'            => 'menu',
        //Specify if the admin menu should appear or not. Options: menu or submenu (Under appearance only)
        'allow_sub_menu'       => true,
        // Show the sections below the admin menu item or not
        'menu_title'           => __( 'Theme Options', 'modern' ),
        'page_title'           => __( 'Theme Options', 'modern' ),
        // You will need to generate a Google API key to use this feature.
        // Please visit: https://developers.google.com/fonts/docs/developer_api#Auth
        'google_api_key'       => '',
        // Set it you want google fonts to update weekly. A google_api_key value is required.
        'google_update_weekly' => false,
        // Must be defined to add google fonts to the typography module
        'async_typography'     => true,
        // Use a asynchronous font on the front end or font string
        //'disable_google_fonts_link' => true,                    // Disable this in case you want to create your own google fonts loader
        'admin_bar'            => true,
        // Show the panel pages on the admin bar
        'admin_bar_icon'       => 'dashicons-art',
        // Choose an icon for the admin bar menu
        'admin_bar_priority'   => 50,
        // Choose an priority for the admin bar menu
        'global_variable'      => '',
        // Set a different name for your global variable other than the opt_name
        'dev_mode'             => false,
        // Show the time the page took to load, etc
        'update_notice'        => false,
        // If dev_mode is enabled, will notify developer of updated versions available in the GitHub Repo
        'customizer'           => true,
        // Enable basic customizer support
        //'open_expanded'     => true,                    // Allow you to start the panel in an expanded way initially.
        //'disable_save_warn' => true,                    // Disable the save warning when a user changes a field

        // OPTIONAL -> Give you extra features
        'page_priority'        => 99,
        // Order where the menu appears in the admin area. If there is any conflict, something will not show. Warning.
        'page_parent'          => 'themes.php',
        // For a full list of options, visit: http://codex.wordpress.org/Function_Reference/add_submenu_page#Parameters
        'page_permissions'     => 'manage_options',
        // Permissions needed to access the options panel.
        'menu_icon'            => 'dashicons-screenoptions',
        // Specify a custom URL to an icon
        'last_tab'             => '',
        // Force your panel to always open to a specific tab (by id)
        'page_icon'            => 'icon-themes',
        // Icon displayed in the admin panel next to your menu_title
        'page_slug'            => '_options',
        // Page slug used to denote the panel
        'save_defaults'        => false,
        // On load save the defaults to DB before user clicks save or not
        'default_show'         => false,
        // If true, shows the default value next to each field that is not the default value.
        'default_mark'         => '',
        // What to print by the field's title if the value shown is default. Suggested: *
        'show_import_export'   => true,
        // Shows the Import/Export panel when not used as a field.

        // CAREFUL -> These options are for advanced use only
        'transient_time'       => 60 * MINUTE_IN_SECONDS,
        'output'               => true,
        // Global shut-off for dynamic CSS output by the framework. Will also disable google fonts output
        'output_tag'           => true,
        // Allows dynamic CSS to be generated for customizer and google fonts, but stops the dynamic CSS from going to the head
        // 'footer_credit'     => '',                   // Disable the footer credit of Redux. Please leave if you can help it.

        // FUTURE -> Not in use yet, but reserved or partially implemented. Use at your own risk.
        'database'             => '',
        // possible: options, theme_mods, theme_mods_expanded, transient. Not fully functional, warning!

        'use_cdn'              => true,
        // If you prefer not to use the CDN for Select2, Ace Editor, and others, you may download the Redux Vendor Support plugin yourself and run locally or embed it in your code.

        //'compiler'             => true,
		
		'show_options_object' => false,

        // HINTS
        'hints'                => array(
            'icon'          => 'el el-question-sign',
            'icon_position' => 'right',
            'icon_color'    => '#7791ea',
            'icon_size'     => 'large',
            'tip_style'     => array(
                'color'   => 'dark',
                'shadow'  => true,
                'rounded' => true,
                'style'   => 'bootstrap',
            ),
            'tip_position'  => array(
                'my' => 'top right',
                'at' => 'bottom right',
            ),
            'tip_effect'    => array(
                'show' => array(
                    'effect'   => 'slide',
                    'duration' => '500',
                    'event'    => 'mouseover',
                ),
                'hide' => array(
                    'effect'   => 'slide',
                    'duration' => '500',
                    'event'    => 'click mouseleave',
                ),
            ),
        )
    );

    Redux::setArgs( $opt_name, $args );

    /*
     * ---> END ARGUMENTS
     */

    /*
     * ---> START HELP TABS
     */

    $tabs = array(
        array(
            'id'      => 'redux-help-tab-1',
            'title'   => __( 'Theme Information 1', 'modern' ),
            'content' => __( '<p>This is the tab content, HTML is allowed.</p>', 'modern' )
        ),
        array(
            'id'      => 'redux-help-tab-2',
            'title'   => __( 'Theme Information 2', 'modern' ),
            'content' => __( '<p>This is the tab content, HTML is allowed.</p>', 'modern' )
        )
    );
    //Redux::setHelpTab( $opt_name, $tabs );

    // Set the help sidebar
    $content = __( '<p>This is the sidebar content, HTML is allowed.</p>', 'modern' );
    Redux::setHelpSidebar( $opt_name, $content );


// -> START Basic Fields

Redux::setSection( $opt_name, array(
    'id' => 'wbc_importer_section',
    'title'  => esc_html__( 'Demo Importer', 'modern' ),
    'icon'   => 'el el-download-alt',
	'desc'  => __( 'Make sure, you have installed <strong>Demo Importer Plugin</strong>, For full documentation on this setting, visit: #Theme Documentation.<br>Works best to import on a new install of WordPress.<br><span style="color:red;">WARNING! </span>This will overwrite all existing option and forms values, please proceed with caution!', 'modern' ),
    'fields' => array(
            array(
                'id'   => 'wbc_demo_importer',
                'type' => 'wbc_importer'
                )
        )
    )
);

Redux::setSection( $opt_name, array(
	'title'      => __( 'Under Construction', 'modern' ),
	'id'         => 'under-construction',
	'desc'  => __( 'For full documentation on this setting, visit: #Theme Documentation', 'modern' ),
	'icon'  => 'el el-wrench',
	'fields'     => array(
		array(
		   'id' => 'section-uc-main-start',
		   'type' => 'section',
		   'title' => __('Main Settings', 'modern'),
		   'indent' => true 
	    ),
		array(
			'id'       => 'uc_style',
            'type'     => 'image_select',
            'title'    => __( 'Style', 'modern' ),
            'options'  => array(
                'template1' => array(
                    'img' => plugin_dir_url( __FILE__ ) . 'images/uc_template1.jpg'
                ),
                'template2' => array(
                    'img' => plugin_dir_url( __FILE__ ) . 'images/uc_template2.jpg'
                ),
                'template3' => array(
                    'img' => plugin_dir_url( __FILE__ ) . 'images/uc_template3.jpg'
                ),
				'template4' => array(
                    'img' => plugin_dir_url( __FILE__ ) . 'images/uc_template4.jpg'
                ),
				'template5' => array(                    
                    'img' => plugin_dir_url( __FILE__ ) . 'images/uc_template5.jpg'
                ),
            ),
            'default'  => 'template1',
			'desc'	=> __('After choose the style, you have to set color combination and background according your needs.', 'modern')
		),
        array(
			'id'       => 'uc_head',
			'type'     => 'text',
			'title'    => __('Heading', 'modern'),
		),
		array(
			'id'=>'uc_desc',
			'type' => 'textarea',
			'title' => __('Description', 'modern'),
			'allowed_html' => array(
				'br' => array()
			)
		),
		array(
			'id'       => 'uc_back_type',
			'type'     => 'select',
			'title'    => __( 'Background', 'modern' ),
			'options'  => array( 'color' => 'Color','image' => 'Image' ),
			'default'  => 'color'
		),
		array(
			'id'       => 'uc_back_color',
			'type'     => 'color',
			'title'    => __( 'Background Color', 'modern' ),
			'default'  => '#5575e3',
			'required' => array( array( 'uc_back_type', '=', 'color' ) )
		),
		array(
			'id'       => 'uc_back_image',
			'type'     => 'media',
			'title'    => __( 'Background Image', 'modern' ),
			 'default'  => array(
				'url'=> ''
			),
			'required' => array( array( 'uc_back_type', '=', 'image' ) )
		),
		array(
			'id'       => 'uc_head_color',
			'type'     => 'color',
			'title'    => __( 'Heading Color', 'modern' ),
			'default'  => '#ffffff',
		),
		array(
			'id'       => 'uc_text_color',
			'type'     => 'color',
			'title'    => __( 'Text Color', 'modern' ),
			'default'  => '#222',
		),
		array(
		   'id' => 'section-uc-timer-start',
		   'type' => 'section',
		   'title' => __('Timer Settings', 'modern'),
		   'indent' => true 
	   ),
		array(
			'id'       => 'uc_tilmer',
			'type'     => 'switch',
			'title'    => 'Timer',
			'default'  => false
		),
		array(
			'id'       => 'uc_timer_style',
            'type'     => 'image_select',
            'title'    => __( 'Timer Style', 'modern' ),
            'options'  => array(
                'style1' => array(
                    'img' => plugin_dir_url( __FILE__ ) . 'images/timer1.jpg'
                ),
                'style2' => array(
                    'img' => plugin_dir_url( __FILE__ ) . 'images/timer2.jpg'
                ),
                'style3' => array(
                    'img' => plugin_dir_url( __FILE__ ) . 'images/timer3.jpg'
                ),
				'style4' => array(
                    'img' => plugin_dir_url( __FILE__ ) . 'images/timer4.jpg'
                ),
				'style5' => array(                    
                    'img' => plugin_dir_url( __FILE__ ) . 'images/timer5.jpg'
                ),
            ),
            'default'  => 'style1',
			'required' => array( 'uc_tilmer', '=', true ),
			'desc'	=> __('After choose the style, you have to set color combination and background according your needs.', 'modern')
		),
		array(
			'id'       => 'uc_timer_head',
			'type'     => 'text',
			'title'    => __('Timer Heading', 'modern'),
			'required' => array( array( 'uc_tilmer', '=', true ) )
		),
		array(
			'id'          => 'uc_date',
			'type'        => 'date',
			'title'       => __('Date', 'modern'),
			'required' => array( array( 'uc_tilmer', '=', true ) )
		),
		array(
			'id'       => 'uc_time',
			'type'     => 'text',
			'title'    => 'Time',
			'desc'  => __('Please enter the targeted time here. Format of time will be hh:mm.', 'modern'),
			'required' => array( 'uc_tilmer', '=', true )
		),
		array(
			'id'       => 'uc_period',
			'type'     => 'switch', 
			'title'    => __('Time Period', 'modern'),
			'on' 	   => 'AM',
			'off' 	   => 'PM',
			'required' => array( 'uc_tilmer', '=', true )
		),
		array(
			'id'       => 'uc_timezone',
			'type'     => 'text',
			'title'    => __('UTC Timezone', 'modern'),
			'required' => array( array( 'uc_tilmer', '=', true ) )
		),
		array(
			'id'       => 'uc_box_back_clr',
			'type'     => 'color',
			'title'    => __( 'Timer Box Color', 'modern' ),
			'default'  => '#5575e3',
			'required' => array( 'uc_tilmer', '=', true )
		),
		array(
			'id'       => 'uc_timer_number_color',
			'type'     => 'color',
			'title'    => __( 'Number Color', 'modern' ),
			'default'  => '#ffffff',
			'required' => array( 'uc_tilmer', '=', true )
		),
		array(
			'id'       => 'uc_timer_label_color',
			'type'     => 'color',
			'title'    => __( 'Timer Label Color', 'modern' ),
			'default'  => '#5575e3',
			'required' => array( 'uc_tilmer', '=', true )
		),
		array(
			'id'       => 'uc_timer_border_color',
			'type'     => 'color',
			'title'    => __( 'Timer Border Color', 'modern' ),
			'desc'    => __( 'The border color will be applicable only for those styles which have border.', 'modern' ),
			'default'  => '#5575e3',
			'required' => array( 'uc_tilmer', '=', true )
		),
		array(
		   'id' => 'section-uc-main-start',
		   'type' => 'section',
		   'title' => __('Additional Settings', 'modern'),
		   'indent' => true
	    ),
		array(
			'id'       => 'uc_social',
			'type'     => 'switch',
			'title'    => 'Social Icons',
			'default'  => false,
			'desc'  => __( 'Add <a href="'.esc_url(admin_url()).'admin.php?page=_options&tab=19">links</a> for social Icons.', 'modern' ),
			
		),
		array(
			'id'       => 'uc_form',
			'type'     => 'select',
			'title'    => __( 'Contact Form/Newsletter', 'modern' ),
			'options'  => $mt_forms,
			'default'  => '0'
		),
		
	)
) );

Redux::setSection( $opt_name, array(
	'title' => __( 'Theme Layout', 'modern' ),
	'id'    => 'theme_layout',
	'desc'  => __( 'General settings of the site', 'modern' ),
	'icon'  => 'el el-brush'
) );

Redux::setSection( $opt_name, array(
	'title'      => __( 'Boxed Layout', 'modern' ),
	'id'         => 'theme-layout',
	'subsection' => true,
	'desc'  => __( 'For full documentation on this setting, visit: #Theme Documentation', 'modern' ),
	'fields'     => array(
        array(
			'id'       => 'boxed_layout',
			'type'     => 'switch',
			'title'    => 'Enable/Disable',
			'default'  => false
		),
		array(
			'id'       => 'boxed_color',
			'type'     => 'color',
			'title'    => __( 'Box Color', 'modern' ),
			'default'  => '#f2f2f2',
			'required' => array( array( 'boxed_layout', '=', true ) )
		),
	)
) );

Redux::setSection( $opt_name, array( 
		'title' => __( 'Single Page Website', 'modern' ),
		'id'    => 'modern-single-page',
		'subsection' => true,
		//'icon'  => 'el el-arrow-down',
		'desc'  => __( 'Using this you can build one page website. For full documentation on this setting, visit: #Theme Documentation', 'modern' ),
		'fields'     => array(
			array(      
				'id'       => 'signle_page_enable',
				'type'     => 'switch',
				'title'    => __('Enable/Disable', 'modern'),
				'default'  => false
			),
			array(
				'id'   => 'info_normal',
				'type' => 'info',
				'style' => 'info',
				'desc' => __('If you enable it then you have to set Single Page Website template from the page settings and make it front page by navigating Settings >> Reading. For full documentation on this setting, visit: #Theme Documentation', 'modern')
			)
		)
) );

Redux::setSection( $opt_name, array(
	'title' => __( 'Header', 'modern' ),
	'id'    => 'general',
	'desc'  => __( 'General settings of the site', 'modern' ),
	'icon'  => 'el el-credit-card'
) );

/* Top Header Setting start */
Redux::setSection( $opt_name, array(
	'title'      => __( 'Top Header', 'modern' ),
	'desc'       => __( 'Top Header global settings. For full documentation on this setting, visit: #Theme Documentation', 'modern' ),
	'id'         => 'top-header',
	'subsection' => true,
	'fields'     => array(
			array(
			   'id' => 'section-topheader-example-start',
			   'type' => 'section',
			   'title' => __('Example', 'modern'),
			   'subtitle' => __('Top header will be visible before the main header. You can add here some general info like Email, Phone, Social Icons etc. We have attached some screenshots of basic headers but you can create more according to your needs.', 'modern'),
			   'indent' => true 
			),
			array(
                'id'       => 'mt4_top_header_preview',
                'type'     => 'raw',
                'content'  => $topHeaderPreview,
            ),
			array(
			   'id' => 'section-topheader-start',
			   'type' => 'section',
			   'title' => __('Main Settings', 'modern'),
			   'indent' => true 
		   ),
			array(
				'id'       => 'top_header',
				'type'     => 'switch',
				'title'    => 'Top Header',
				'desc' => __( 'Top header will not work with transparent and toggle header.', 'modern' ),
				'default'  => false
			),
			array(
				'id'      => 'preheader-sorter',
				'type'    => 'sorter',
				'title'   => 'Top Header Manager',
				'desc'    => 'Drag and Drop elements.Top three elements will work at a time. You can set social icons from <a href="'.esc_url(admin_url('admin.php?page=_options&tab=19')).'">here</a> if you enable social icons.',
				'options' => array(
					'enabled'  => array(
						'button'   => 'Button',
						'info' => 'General Info',
						'social' => 'Social Icons'
					),
					'disabled' => array(
						'news_slider'     => 'News Slider',
						'links'   => 'Page Links',
						'basic_icons'   => 'Basic Icons'
					)
				),
				'required' => array( 'top_header', '=', true )
			),
			array(
                'id'             => 'topbar_padding',
                'type'           => 'spacing',
                'mode'           => 'padding',
                'units'          => array( 'em', 'px', '%' ), 
                'units_extended' => 'true', 
				'right'           => false,
				'left'          => false,
                'title'          => __( 'Padding', 'modern' ),
				'required' => array( array( 'top_header', '=', true ) )
            ),
			array(
				'id'       => 'header_topbar_bg',
				'type'     => 'color',
				'title'    => __( 'Topbar Background Color', 'modern' ),
				'desc' => __( 'Change topbar header background color', 'modern' ),
				'default'  => '#232323',
				'mode'     => 'background',
				'required' => array( array( 'top_header', '=', true ) )
			),
			array(
				'id'       => 'header_topbar_color',
				'type'     => 'color',
				'title'    => __( 'Topbar Text Color', 'modern' ),
				'desc' => __( 'Change topbar header color', 'modern' ),
				'default'  => '#ffffff',
				'required' => array( array( 'top_header', '=', true ) )
			),
			array(
				'id'       => 'preheader_layout',
				'type'     => 'select',
				'title'    => __( 'Width', 'modern' ),
				'options'  => array(
					'wide' => 'Wide',
					'narrow' => 'Narrow'
				),
				'default'  => 'wide',
				'required' => array( array( 'top_header', '=', true ) )
			),
			array(
			   'id' => 'section-button-start',
			   'type' => 'section',
			   'title' => __('Button Settings', 'modern'),
			   'required' => array( 'top_header', '=', true ),
			   'indent' => true 
		   ),
			array(
				'id'       => 'pre_button_text',
				'type'     => 'text',
				'title'    => __( 'Button Text', 'modern' ),
				'desc'	   => __('Enter button text.','modern'),
				'default'  => __('Get A Quote','modern'),
				'required' => array( 'top_header', '=', true ),
			),
			array(
				'id'       => 'pre_button_link',
				'type'     => 'text',
				'title'    => __( 'Button Link', 'modern' ),
				'desc'	   => __('Enter button link.','modern'),
				'default'  => __('#','modern'),
				'required' => array( 'top_header', '=', true ),
			),
			array(
				'id'             => 'pre_btn_brdr_radi',
				'type'           => 'text',
				'title'          => __('Border Radius', 'modern'),
				'desc'          => __('Example: 10px 10px 10px 10px OR 10px 20px, Enter the value in the given format, you can change the numeric values.Please don\'t add comma(,) between the values.', 'modern'),
				'required' => array( 'top_header', '=', true )
			),
			
			array(
				"type" => "select",
				"title" => __( "Color Style", "modern" ),
				"id" => "pre_header_btn_color_style",
				'options'  => array( 'solid' => 'Solid', 'gradient' => 'Gradient' ),
				'default' => 'solid',
			 ),
			 array(
				"type"  => "color",		
				"title" => __( "Background Color", "modern" ),
				"id" 	=> "pre_header_btn_back_color",
				'default' => '#5575e3',
				'required'    => array('pre_header_btn_color_style','equals','solid')
			  ),
			  array(
				"type" => "color",	
				"title" => __( "Gradient Color 1", "modern" ),
				"id" => "pre_header_btn_grad_color1",
				'required'    => array('pre_header_btn_color_style','equals','gradient')
			  ),
			  array(
				"type" => "color",	
				"title" => __( "Gradient Color 2", "modern" ),
				"id" => "pre_header_btn_grad_color2",
				'required'    => array('pre_header_btn_color_style','equals','gradient')
			  ),
			  array(
				"type" => "text",	
				"title" => __("Percent One",'modern'),
				"id" => "pre_header_btn_gra_per1",
				'required'    => array('pre_header_btn_color_style','equals','gradient'),
				"desc" => __("Please enter percentage value here(Ex: 20,30,100,do not add % sign after the value).",'modern')
			 ),
			 array(
				"type" => "text",
				"title" => __("Percent Two",'modern'),
				"id" => "pre_header_btn_gra_per2",
				'required'    => array('pre_header_btn_color_style','equals','gradient'),
				"desc" => __("Please enter percentage value here(Ex: 20,30,100,do not add % sign after the value).",'modern')
			 ),
			 array(
				"type" => "select",					
				"title" => __( "Gradient Type", "modern" ),
				"id" => "pre_header_btn_gra_type",
				'required'    => array('pre_header_btn_color_style','equals','gradient'),
				"options"		  => array( "select" => 'Select',"vertical" => 'Vertical', "horizontal" => "Horizontal", "diago_up_down" => "Diagonal Up/Diagonal Down" ),
			 ),
			 array(
				"type" => "text",
				"title" => __("Degree",'modern'),
				"id" => "pre_header_btn_gra_degree",
				'required'    => array('pre_header_btn_gra_type','equals','diago_up_down'),
				"desc" => __("Please enter the degree of angle, Ex: 20,30,45(Do not add any suffix).Both +ve and -ve numbers are acceptable here.",'modern')
			 ),
			 array(
				"type" => "color",		
				"title" => __( "Text Color", "modern" ),
				"id" => "pre_header_btn_text_color",
				'default' => '#ffffff',
			  ),
			array(
				"type" => "checkbox",
				"title" => __("Hover", "modern"),
				"id"   => "pre_header_btn_hover_chk",
			 ),
			 array(
				"type" => "select",
				"title" => __( "Color Style", "modern" ),
				"id" => "pre_header_btn_hov_color_style",
				'options'  => array( 'solid' => 'Solid', 'gradient' => 'Gradient' ),
				'default' => 'solid',
				'required'    => array('pre_header_btn_hover_chk','equals',true)
			 ),
			 array(
				"type"  => "color",		
				"title" => __( "Background Color", "modern" ),
				"id" 	=> "pre_header_btn_hov_back_color",
				'default' => '#ffffff',
				'required'    => array('pre_header_btn_hov_color_style','equals','solid')
			  ),
			  array(
				"type" => "color",	
				"title" => __( "Gradient Color 1", "modern" ),
				"id" => "pre_header_btn_hov_grad_color1",
				'required'    => array('pre_header_btn_hov_color_style','equals','gradient')
			  ),
			  array(
				"type" => "color",	
				"title" => __( "Gradient Color 2", "modern" ),
				"id" => "pre_header_btn_hov_grad_color2",
				'required'    => array('pre_header_btn_hov_color_style','equals','gradient')
			  ),
			  array(
				"type" => "text",	
				"title" => __("Percent One",'modern'),
				"id" => "pre_header_btn_hov_gra_per1",
				'required'    => array('pre_header_btn_hov_color_style','equals','gradient'),
				"desc" => __("Please enter percentage value here(Ex: 20,30,100,do not add % sign after the value).",'modern')
			 ),
			 array(
				"type" => "text",
				"title" => __("Percent Two",'modern'),
				"id" => "pre_header_btn_hov_gra_per2",
				'required'    => array('pre_header_btn_hov_color_style','equals','gradient'),
				"desc" => __("Please enter percentage value here(Ex: 20,30,100,do not add % sign after the value).",'modern')
			 ),
			 array(
				"type" => "select",					
				"title" => __( "Gradient Type", "modern" ),
				"id" => "pre_header_btn_hov_gra_type",
				'required'    => array('pre_header_btn_hov_color_style','equals','gradient'),
				"options"		  => array( "select" => 'Select',"vertical" => 'Vertical', "horizontal" => "Horizontal", "diago_up_down" => "Diagonal Up/Diagonal Down" ),
			 ),
			 array(
				"type" => "text",
				"title" => __("Degree",'modern'),
				"id" => "pre_header_btn_hov_gra_degree",
				'required'    => array('pre_header_btn_hov_gra_type','equals','diago_up_down'),
				"desc" => __("Please enter the degree of angle, Ex: 20,30,45(Do not add any suffix).Both +ve and -ve numbers are acceptable here.",'modern')
			 ),
			 array(
				"type" => "color",		
				"title" => __( "Text Color", "modern" ),
				"id" => "pre_header_btn_hov_text_color",
				'default' => '#5575e3',
				'required'    => array('pre_header_btn_hover_chk','equals',true)
			  ),		
			array(
			   'id' => 'section-info-start',
			   'type' => 'section',
			   'title' => __('General Info Settings', 'modern'),
			   'required' => array( 'top_header', '=', true ),
			   'indent' => true 
		   ),
			array(
				'id'       => 'top_notice1',
				'type'     => 'text',
				'title'    => __( 'First Notice', 'modern' ),
				'default'    => '62 Yukon Street Neenah, WI 54956',
				'required' => array( 'top_header', '=', true )
			),
			array(
				'id'=>'top_icon1',
				'type' => 'text',
				'title' => __('Icon For First Noticce', 'modern'),
				'default'    => __('fas fa-map-marker-alt', 'modern'),
				'desc'    => __('Click <a href="https://fontawesome.com/v5.15/icons?d=gallery&p=2">here</a> to get your custom icon.', 'modern'),
				'required' => array( 'top_header', '=', true )
		    ),
			array(
				'id'       => 'top_notice2',
				'type'     => 'text',
				'title'    => __( 'Second Notice', 'modern' ),
				'default'    => '+65987412323',
				'required' => array( 'top_header', '=', true )
			),
			array(
				'id'=>'top_icon2',
				'type' => 'text',
				'title' => __('Icon For Second Noticce', 'modern'),
				'default'    => __('fas fa-phone-square-alt', 'modern'),
				'desc'    => __('Click <a href="https://fontawesome.com/v5.15/icons?d=gallery&p=2>here</a> to get your custom icon.', 'modern'),
				'required' => array( 'top_header', '=', true )
		    ),
			array(
				'id'       => 'top_icon_clr',
				'type'     => 'color',
				'title'    => __( 'Both Icon Color', 'modern' ),
				'default' => '#5575e3',
				'required' => array( 'top_header', '=', true ),
			),
		
			array(
			   'id' => 'section-slider-start',
			   'type' => 'section',
			   'title' => __('News Slider Settings', 'modern'),
			   'required' => array( 'top_header', '=', true ),
			   'indent' => true 
		   ),
			array(
				'id'       => 'slider_heading',
				'type'     => 'text',
				'title'    => __( 'Slider Heading', 'modern' ),
				'desc'	   => __('Enter heading for slider.','modern'),
				'indent'   => true,
				'required' => array( 'top_header', '=', true ),
			),
			array(
				'id'       => 'news_posts',
				'type'     => 'select',
				'data'     => 'posts',
				'multi'    => true,
				'title'    => __( 'Slider Posts', 'modern' ),
				'required' => array( array( 'top_header', '=', true ) )
			),
			array(
				'id'       => 'slider_headbackclr',
				'type'     => 'color',
				'title'    => __( 'Slider Heading Background Color', 'modern' ),
				'default' => '#5575e3',
				'required' => array( 'top_header', '=', true )
			),
			array(
				'id'       => 'slider_headtxtclr',
				'type'     => 'color',
				'title'    => __( 'Slider Heading Text Color', 'modern' ),
				'default' => '#ffffff',
				'required' => array( 'top_header', '=', true )
			),
			array(
			   'id' => 'section-pages-start',
			   'type' => 'section',
			   'title' => __('Page Links Settings', 'modern'),
			   'required' => array( 'top_header', '=', true ),
			   'indent' => true 
		   ),
			array(
				'id'       => 'topbar_pages',
				'type'     => 'select',
				'data'     => 'pages',
				'multi'    => true,
				'title'    => __( 'Topbar Page Links', 'modern' ),
				'required' => array( array( 'top_header', '=', true ) )
			),
			array(
				'id'       => 'topbar_page_link_color_Text',
				'type'     => 'color',
				'title'    => __( 'Topbar Page Link Text Color', 'modern' ),
				'desc' => __( 'Change page link text color', 'modern' ),
				'default'  => '#e0e0e0',
				'required' => array( array( 'top_header', '=', true ) )
			),
			array(
				'id'       => 'topbar_page_link_bg_color_Text',
				'type'     => 'color',
				'title'    => __( 'Topbar Page Link Text Hover Color', 'modern' ),
				'desc' => __( 'Change page link text hover color', 'modern' ),
				'default'  => '#0eb2ff',
				'required' => array( array( 'top_header', '=', true ) )
			),
			
	)
		
		/* Topbar Setting ends */
) );

Redux::setSection( $opt_name, array(
	'title'      => __( 'Main Menu', 'modern' ),
	'desc'       => __( 'Main Menu global settings. For full documentation on this setting, visit: #Theme Documentation', 'modern' ),
	'id'         => 'general-header',
	'subsection' => true,
	'fields'     => array(
		array(
		   'id' => 'section-navigatoin-start',
		   'type' => 'section',
		   'title' => __('Main Settings', 'modern'),
		   'indent' => true 
	   ),
		array(
			'id'       => 'header_switch',
			'type'     => 'switch',
			'title'    => 'Menu',
			'default'  => true,
		),
		array(
			'id'       => 'site_logo',
			'type'     => 'media',
			'url'      => true,
			'title'    => __( 'Site Logo', 'modern' ),
			'compiler' => 'true',
			'default'  => array( 'url' => get_template_directory_uri() . '/assets/images/modern-logo.png' ),
			'required' => array( 'header_switch', '=', true )
		),
		array(
			'id'       => 'header',
			'type'     => 'image_select',
			'title'    => __('Main Menu Style', 'modern'),
			'desc'     => __('Set Main Menu from here <a href="'.esc_url(admin_url()).'nav-menus.php">Nav Menu</a>', 'modern'),
			'options'  => array(
				'default' => array(
					'alt'   => 'Default', 
					'img'   => plugin_dir_url( __FILE__ ) . 'images/default_header.jpg'
				),
				'transparent' => array(
					'alt'   => 'Transparent', 
					'img'   => plugin_dir_url( __FILE__ ) . 'images/transparent_header.jpg'
				),
				'multi-color' => array(
					'alt'   => 'Multi Color', 
					'img'   => plugin_dir_url( __FILE__ ) . 'images/multi-color-header.jpg'
				),
				'toggle-header' => array(
					'alt'   => 'Toggle', 
					'img'   => plugin_dir_url( __FILE__ ) . 'images/toggle_header.jpg'
				),
				'capsule-header' => array(
					'alt'   => 'Capsule Header', 
					'img'   => plugin_dir_url( __FILE__ ) . 'images/capsule_header.jpg'
				),
				'center-logo' => array(
					'alt'   => 'Centered Logo', 
					'img'   => plugin_dir_url( __FILE__ ) . 'images/center_logo_header.jpg'
				),
				'center-large-logo' => array(
					'alt'   => 'Centered Large Logo', 
					'img'   => plugin_dir_url( __FILE__ ) . 'images/center_large_logo.jpg'
				),
				'left-large-logo' => array(
					'alt'   => 'Left Large Logo', 
					'img'   => plugin_dir_url( __FILE__ ) . 'images/left_larger_logo.jpg'
				),
				'skew-header' => array(
					'alt'   => 'Skew Header', 
					'img'   => plugin_dir_url( __FILE__ ) . 'images/skew_header.jpg'
				),
			),
			'default' => 'default',
			'required' => array( 'header_switch', '=', true )
		),
		array(
			'id'       => 'toggle_header_position',
			'type'     => 'select',
			'title'    => __( 'Toggle Menu Position', 'modern' ),
			'desc'     => __('Select position where you want to show the Main Menu.', 'modern'),
			'options'  => array(
				'header-left' => 'Left',
				'header-right' => 'Right',
				'header-top' => 'Top',
				'header-bottom' => 'Bottom',
				'header-center' => 'Center'
			),
			'default'  => 'header-top',
			'required' => array( 'header', '=', array('toggle-header') )
		),
		array(
			'id'       => 'social_box',
			'type'     => 'color',
			'title'    => __( 'Social Box Color', 'modern' ),
			'desc'     => __('Change social box background color.', 'modern'),
			'required' => array( 'toggle_header_position', '=', array('header-top','header-bottom') )
		),
		array(
			'id'       => 'header_layout',
			'type'     => 'select',
			'title'    => __( 'Width', 'modern' ),
			'options'  => array(
				'wide' => 'Wide',
				'narrow' => 'Narrow'
			),
			'default'  => 'narrow',
			'required' => array( 'header', '!=', array('toggle-header') )
		),
		array(
			'id'       => 'fixed_header',
			'type'     => 'switch',
			'title'    => 'Sticky Main Menu',
			'default'  => true,
			'required' => array( 'header_switch', '=', true )
		),
		array(
			'id'       => 'fix_header_bg',
			'type'     => 'color_rgba',
			'title'    => __( 'Sticky Bar Background Color', 'modern' ),
			'default'   => array(
				'color'     => '#222',
				'alpha'     => 0.5
			),
			'required' => array( 'fixed_header', '=', true )
		),
		array(
			'id'       => 'fix_header_txt_clr',
			'type'     => 'color',
			'title'    => __( 'Sticky Bar Text Color', 'modern' ),
			'default'   => '#fff',
			'required' => array( 'fixed_header', '=', true )
		),
		array(
			'id'       => 'fix_header_current_page_clr',
			'type'     => 'color',
			'title'    => __( 'Current Page Menu Color', 'modern' ),
			'default' => '#5575e3',
			'required' => array( 'fixed_header', '=', true )
		),
		
		/* Main Header Setting start */
		array(
			'id'       => 'section-header-start',
			'type'     => 'section',
			'title'    => __( 'Additional Settings', 'modern' ),
			'subtitle' => __( 'Here you can set more settings', 'modern' ),
			'indent'   => true, // Indent all options below until the next 'section' option is set.
			'required' => array( 'header_switch', '=', true )
		),
			array(
				'id'       => 'header_bg',
				'type'     => 'color',
				'title'    => __( 'Background Color', 'modern' ),
				'default'  => '#313131',
				'mode'     => 'background',
			),
			array(
				'id'       => 'logo_back',
				'type'     => 'color',
				'title'    => __( 'Logo Background Color', 'modern' ),
				'desc' => __( 'This setting will be applicable for multi color style.', 'modern' ),
				'default'  => '#ff5150',
				'mode'     => 'background',
				'required' => array( 'header', '=', array('multi-color','center-large-logo','left-large-logo')  )
			),
			array(
                'id'             => 'header_padding',
                'type'           => 'spacing',
                'mode'           => 'padding',
                'units'          => array( 'em', 'px', '%' ), 
                'units_extended' => 'true', 
				'right'           => false,
				'left'            => false,
                'title'           => __( 'Padding', 'modern' ),
            ),
			array(
                'id'       => 'header_main_menu',
                'type'     => 'select',
                'title'    => __( 'Select Menu', 'modern' ),
				'desc' => __( 'This setting will not work with Centered Logo style.', 'modern' ),
                'data'     => 'menu',
            ),
			array(
				'id'       => 'navigation_txt_color',
				'type'     => 'color',
				'title'    => __( 'Menu Text Color', 'modern' ),
				'desc' => __( 'Change menu text color', 'modern' ),
				'default'  => '#ffffff',
			),
			array(
				'id'       => 'navigation_hovr_txt_color',
				'type'     => 'color',
				'title'    => __( 'Menu Text Hover Color', 'modern' ),
				'desc' => __( 'Change menu text hover color', 'modern' ),
				'default'  => '#ffd049',
			),
			array(
				'id'       => 'submenu_bg_color',
				'type'     => 'color',
				'title'    => __( 'Dropdown Background Color', 'modern' ),
				'desc' => __( 'This settings will be applicable for Submenu and Mega Menu background color.', 'modern' ),
				'default'  => '#ffd049',
			),
			array(
				'id'       => 'submenu_txt_color',
				'type'     => 'color',
				'title'    => __( 'Dropdown Links Color', 'modern' ),
				'desc' => __( 'Change submenu and megamenu links color', 'modern' ),
				'default'  => '#ffffff',
			),
			array(
				'id'       => 'submenu_hovr_txt_color',
				'type'     => 'color',
				'title'    => __( 'Dropdown Links Color On Hover', 'modern' ),
				'desc' => __( 'Change submenu and megamenu links color on hover.', 'modern' ),
				'default'  => '#ffd049',
			),
			array(
				'id'       => 'submenu_bg_hvr_color',
				'type'     => 'color',
				'title'    => __( 'Dropdown Links Background Color On Hover', 'modern' ),
				'desc' => __( 'Change submenu background color on hover.', 'modern' ),
				'default'  => '#313131',
			),
			array(
				'id'       => 'mega_widg_head_clr',
				'type'     => 'color',
				'title'    => __( 'Mega Menu Headings Color', 'modern' ),
				'default' => '#5575e3',
				'desc' => __( 'Change megamenu widgets heading color.Make sure you have set <a href="'.esc_url(admin_url()).'nav-menus.php">Menu</a> as Mega Menu.', 'modern' ),
			),
			array(
					'id'       => 'mega_widg_txt_clr',
					'type'     => 'color',
					'title'    => __( 'Mega Menu Text Color', 'modern' ),
					'default' => '#222222',
					'desc' => __( 'Change megamenu widgets text color.', 'modern' ),
				),
			array(
				'id'       => 'user_icon',
				'type'     => 'switch',
				'title'    => 'User Icon',
				'default'  => true,
			),
			array(
				'id'       => 'search_icon',
				'type'     => 'switch',
				'title'    => 'Search Icon',
				'default'  => true,
			),
			array(
				'id'       => 'header_icon_color',
				'type'     => 'color',
				'title'    => __( 'Icon Color', 'modern' ),
				'default'  => '#ffffff',
				'desc' => __( 'Change icon color', 'modern' )
			),
		/* Main Header Setting ends */
		array(
			'id'       => 'section-header-button-start',
			'type'     => 'section',
			'title'    => __( 'Custom Button', 'modern' ),
			'indent'   => true, // Indent all options below until the next 'section' option is set.
			'required' => array( 'header_switch', '=', true )
		),
			array(
				'id'       => 'header_btn_switch',
				'type'     => 'switch',
				'title'    => 'Header Button',
				'default'  => false,
				'desc'    => __( 'You can desing this button by navigating Button Settings under Appearance.', 'modern' ),
			),
			array(
				'id'       => 'header_btn_text',
				'type'     => 'text',
				'title'    => 'Button Text',
				'required' => array( 'header_btn_switch', '=', true )
			),
			array(
				'id'       => 'header_btn_link',
				'type'     => 'text',
				'title'    => 'Button Link',
				'required' => array( 'header_btn_switch', '=', true )
			),
			array(
				'id'       => 'section-custom-header-start',
				'type'     => 'section',
				'title'    => __( 'Custom Header', 'modern' ),
				'indent'   => true, // Indent all options below until the next 'section' option is set.
				'required' => array( 'header_switch', '=', true )
			),
			array(
				'id'       => 'header_page',
				'type'     => 'select',
				'data'     => 'pages',
				'title'    => __( 'Select Header Page', 'modern' ),
				'desc'    => __( 'Create a <a href="'.admin_url().'post-new.php?post_type=page">Page</a> and select for the header from here.', 'modern' )
			),
			array(
				'id'       => 'menu_alginment',
				'type'     => 'select',
				'title'    => __( 'Select Alignment', 'modern' ),
				 'options'  => array(
                    'text-left' => 'Left',
                    'text-right' => 'Right'
                ),
                'default'  => 'text-right',
			)
	)
) );

Redux::setSection( $opt_name, array(
    'title'     => __( 'Page Title', 'modern' ),
    'id'        => 'general-page-title',
    'subsection' => true,
	'desc'  => __( 'For full documentation on this setting, visit: #Theme Documentation', 'modern' ),
    'fields'    => array(
			array(
			   'id' => 'section-pagetitle-start',
			   'type' => 'section',
			   'title' => __('Main Settings', 'modern'),
			   'indent' => true 
		   ),
			array(
    			'id'       => 'page_title_switch',
    			'type'     => 'switch',
    			'title'    => 'Page Title',
    			'default'  => true,
    		),
            array(
                'id'       => 'page_title',
                'type'     => 'select',
                'title'    => __( 'Page Title Style', 'modern' ),
                'options'  => array(
                    'title_center' => 'Title Center',
                    'title_left' => 'Title Left',
                    'title_right' => 'Title Right',
                    'title_paralax' => 'Title Paralax',
                    'title_video' => 'Title Video'
                ),
                'default'  => 'title_center',
				'required' => array( 'page_title_switch', '=', true )
            ),
			array(
				'id'       => 'page_title_color',
				'type'     => 'color',
				'title'    => __( 'Title Color', 'modern' ),
				'default'  => '#ffffff',
				'required' => array( 'page_title_switch', '=', true )
			),
			array(
                'id'       => 'title_transformation',
                'type'     => 'select',
                'title'    => __( 'Text Transformation', 'modern' ),
                'options'  => array(
                    'capitalize' => 'Capitalize',
                    'uppercase' => 'Uppercase',
                    'lowercase' => 'Lowercase',
                ),
                'default'  => 'uppercase',
				'required' => array( 'page_title_switch', '=', true )
            ),
            array(
                'id'             => 'page_title_padding',
                'type'           => 'spacing',
                'mode'           => 'padding',
                'units'          => array( 'px' ), 
                'units_extended' => 'true',
                'title'          => __( 'Padding', 'modern' ),
                'default'        => array(
                    'padding-top'    => '60px',
                    'padding-right'    => '45px',
                    'padding-bottom'    => '60px',
                    'padding-left'    => '45px'
                ),
				'required' => array( 'page_title_switch', '=', true )
            ),
			array(
                'id'       => 'title_backType',
                'type'     => 'select',
                'title'    => __( 'Background Type', 'modern' ),
                'options'  => array(
                    'color' => 'Color',
                    'image' => 'Image'
                ),
                'default'  => 'color',
				'required' => array( array( 'page_title', '=', array('title_center', 'title_left', 'title_right', 'title_paralax') ) )
            ),
            array(
                'id'       => 'page_title_bg_color',
                'type'     => 'color_gradient',
                'title'    => __( 'Background Color', 'modern' ),
                'desc' => __( 'Change background color', 'modern' ),
                'default'  => array(
                	'from' => '#5575e3',
                    'to'   => '#5575e3'
                ),
                'mode'     => 'background',
                'required' => array( array( 'title_backType', '=', array('color') ) )
            ),
            array(
    			'id'       => 'page_title_bg_image',
    			'type'     => 'media',
    			'url'      => true,
    			'title'    => __( 'Background Image', 'modern' ),
    			'compiler' => 'true',
    			//'default'  => array( 'url' => get_template_directory_uri() . '/assets/images/TitleBg.jpg' ),
                'mode'       => false,
    			'required' => array( array( 'title_backType', '=', array('image') ) )
    		),
			array(
    			'id'       => 'page_title_bg_video',
    			'type'     => 'media',
				'url'      => true,
				'mode' => false,
    			'title'    => __( 'Upload Video', 'modern' ),
    			'required' => array( array( 'page_title', '=', array('title_video') ) )
    		),
			array(
    			'id'       => 'bg_video_muted',
    			'type'     => 'checkbox',
    			'title'    => __( 'Muted Video', 'modern' ),
    			'required' => array( array( 'page_title', '=', array('title_video') ) )
    		),
    		array(
    			'id'       => 'page_title_overlay_switch',
    			'type'     => 'switch',
    			'title'    => 'Image Overlay',
    			'default'  => false,
				'required' => array( array( 'title_backType', '=', array('image') ) )
    		),
    		array(
    			'id'       => 'page_title_overlay_color',
    			'type'     => 'color_rgba',
    			'title'    => __( 'Overlay Color', 'modern' ),
    			'desc' => __( 'Change text color', 'modern' ),
				'default'   => array(
					'color'     => '#222222',
					'alpha'     => 0.5
				),
    			'required' => array( array( 'page_title_overlay_switch', '=', true ) )
    		),
			array(
    			'id'       => 'breadcrumb_switch',
    			'type'     => 'switch',
    			'title'    => 'Breadcrumb',
    			'default'  => true,
				'required' => array( array( 'page_title_switch', '=', true ) )
    		),
			array(
				'id'       => 'breadcrumb_color',
				'type'     => 'color',
				'title'    => __( 'Breadcrumb Color', 'modern' ),
				'default'  => '#ffffff',
				'required' => array( 'breadcrumb_switch', '=', true )
			),
        )
    ) );

Redux::setSection( $opt_name, array(
	'title' => __( 'Sidebar', 'modern' ),
	'id'    => 'general-sidebar',
	/*'subsection' => true,*/
	'desc'  => __( 'For full documentation on this setting, visit: #Theme Documentation', 'modern' ),
	'icon'          => 'dashicons dashicons-align-left',
	'fields'     => array(
		array(
		   'id' => 'section-sidebar-start',
		   'type' => 'section',
		   'title' => __('Main Settings', 'modern'),
		   'indent' => true 
	   ),
		array(
			'id'       => 'sidebar_postion',
            'type'     => 'image_select',
            'title'    => __( 'Sidebar Position', 'modern' ),
            'desc'     => __( 'Select sidebar position as you want to show on page.', 'modern' ),
            //Must provide key => value(array:title|img) pairs for radio options
            'options'  => array(
                'full' => array(
                    'alt' => 'No sidebar',
                    'img' => ReduxFramework::$_url . 'assets/img/1col.png'
                ),
                'left' => array(
                    'alt' => 'Left Sidebar',
                    'img' => ReduxFramework::$_url . 'assets/img/2cl.png'
                ),
                'right' => array(
                    'alt' => 'Right Sidebar',
                    'img' => ReduxFramework::$_url . 'assets/img/2cr.png'
                ),
				'both' => array(
                    'alt' => 'Both Side Sidebars',
                    'img' => ReduxFramework::$_url . 'assets/img/3cm.png'
                ),
            ),
            'default'  => 'right'
		),
		array(
			"type" => "select",					
			"title" => __( "Width", "modern" ),
			"id" => "container_width",
			"options"	 => array( "container" => 'Container', "container-fluid" => "Full Width" ),
			"default"	=> 'container',
			'required' => array( 'sidebar_postion', '=', 'both' )
		 ),
		array(
			'id'       => 'sidebar_style',
			'type'     => 'select',
			'title'    => __('Sidebar Style', 'modern'),
			'options'  => array(
				'sidebar_default' => 'Default',
				'sidebar_blog' => 'Square',
				'sidebar_corporate' => 'Curve',
				'sidebar_dark' => 'Dark',
			),
			'default'  => 'sidebar_default',
			'required' => array( 'sidebar_postion', '!=', 'full' )
		),
		array(
			'id'       => 'section-sidebar-title-start',
			'type'     => 'section',
			'title'    => __( 'Widget Title Settings', 'modern' ),
			'indent'   => true, // Indent all options below until the next 'section' option is set.
			'required' => array( 'sidebar_postion', '!=', 'full' )
		),
		array(
			'id'       => 'modern_sidebar_hea_bak',
			'type'     => 'color',
			'title'    => __( 'Background Color', 'modern' ),
		),
		array(
			'id'       => 'modern_sidebar_heads_color',
			'type'     => 'color',
			'title'    => __( 'Text Color', 'modern' ),
		),
		array(
			'id'       => 'modern_side_hed_font_size',
			'type'     => 'text',
			'title'    => __( 'Font Size', 'modern' ),
			'desc'    => __( 'Enter numeric value here, value will be calculated in modern automatically.', 'modern' ),
		),
		array(
			'id'       => 'modern_side_hed_line_hight',
			'type'     => 'text',
			'title'    => __( 'Line Height', 'modern' ),
			'desc'    => __( 'Enter numeric value here, value will be calculated in modern automatically.', 'modern' ),
		),
		array(
			'id'       => 'modern_side_hed_ltr_spc',
			'type'     => 'text',
			'title'    => __( 'Letter Spacing', 'modern' ),
			'desc'    => __( 'Enter numeric value here, value will be calculated in modern automatically.', 'modern' ),
		),
		array(
			'id'       => 'modern_side_dvdr',
			'type'     => 'select',
			'title'    => __( 'Divider', 'modern' ),
			'options'	   => array( 
				'none'	 => 'None',
				'left'	 => 'Left',
				'right'	 => 'Right',
				'bottom' => 'Bottom',
				'horizontal_right'	 => 'Horizontal Right'
			),
			'default' => 'bottom',
			'desc'    => __( 'Divider will not work if you set background color in heading.', 'modern' ),
		),
		array(
            "type" => "text",	
            "title" => __( "Divider Width", "modern" ),
            "id" => "modern_side_brdr_length",
			"default"		 => 0,
			"desc" => __("Please enter length of Divider(Ex:5,10,15). Entered number will be in modern(px) by default.This length will be applicable only for Divider Bottom and Horizontal Right.","modern"),
			'required' => array( 'modern_side_dvdr', '=', array('bottom','horizontal_right') )
        ),
		array(
            "type" => "text",	
            "title" => __( "Divider Height", "modern" ),
            "id" => "modern_side_brdr_width",
			"default"		 => 1,
			"desc" => __("Please enter number if you need custom width (Ex: 2,3). This size will be in Modern automatically.","modern"),
			'required' => array( 'modern_side_dvdr', '!=', 'none' )
         ),
		 array(
            "type" => "color",	
            "title" => __( "Divider Color", "modern" ),
            "id" => "modern_side_dvdr_clr",
			'default' => '#5575e3',
			'required' => array( 'modern_side_dvdr', '!=', 'none' )
         ),
		 array(
			"type" => "select",					
			"title" => __( "Border", "modern" ),
			"id" => "modern_side_head_brdr",
			"options"	 => array( "on" => 'On', "off" => "Off" ),
			"default"	=> 'off',
		 ),
		array(
			"type" => "select", 					
			"title" => __( "Border Style", "modern" ),
			"id" => "modern_side_head_border_style",
			"options"		  => array( "solid" => 'Solid', "dashed" => "Dashed", "dotted" => "Dotted", "double" => "Double", "groove" => "Groove", "inset" => "Inset", "outset" => "Outset" ),
			"default"	=> 'solid',
			'required' => array( 'modern_side_head_brdr', '=', 'on' )
		 ),
		array(
			"type" => "text",
			"title" => __("Border Width",'modern'),
			"id" => "modern_side_head_brdr_width",
			'required' => array( 'modern_side_head_brdr', '=', 'on' ),
			"desc" => __("Don't add suffix like px.",'modern')
		 ),	
		array(
			"type" => "color",
			"title" => __("Border Color",'modern'),
			"id" => "modern_side_head_brdr_clr",
			'required' => array( 'modern_side_head_brdr', '=', 'on' ),
		 ),	
		array(
			"type" => "text",
			"title" => __("Border Radius",'modern'),
			"id" => "modern_side_head_brdr_radius",
			'required' => array( 'modern_side_head_brdr', '=', 'on' ),
			"default" => __("0px 0px 0px 0px",'modern'),
			"desc" => __("You can change each of the number individually like 5px 10px 5px 10px. Please don't add comma(,) between the values, always keep empty space in between them.",'modern')
		 ),		 
		array(
		   'id' => 'section-additional-start',
		   'type' => 'section',
		   'title' => __('Additional Settings', 'modern'),
		   'indent' => true,
		   'required' => array( 'sidebar_postion', '!=', 'full' )
	    ),
		array(
			'id'       => 'modern_sidebar_links_color',
			'type'     => 'color',
			'title'    => __( 'Link Color', 'modern' ),
		),
		array(
			'id'       => 'modern_sidebar_texts_color',
			'type'     => 'color',
			'title'    => __( 'Text Color', 'modern' ),
		),
		array(
			'id'       => 'modern_sidebar_hover_color',
			'type'     => 'color',
			'title'    => __( 'Hover Color', 'modern' ),
		),
	)
) );

Redux::setSection( $opt_name, array(
	'title'      => __( 'Footer', 'modern' ),
	'id'         => 'general-footer',
	'icon'  => 'el el-credit-card',
	'desc'  => __( 'For full documentation on this setting, visit: #Theme Documentation', 'modern' ),
	'fields'     => array(
	  array(
		   'id' => 'section-footer-example-start',
		   'type' => 'section',
		   'title' => __('Example', 'modern'),
		   'subtitle' => __('You can create these types of Footers. All these are just examples, you can create different types of Footers according to your need.', 'modern'),
		   'indent' => true 
	 ),
	 array(
			'id'       => 'mt4_footer_preview',
			'type'     => 'raw',
		    'content'  => $footerPreview,
	  ),	
	  array(
		   'id' => 'section-footer-start',
		   'type' => 'section',
		   'title' => __('Main Settings', 'modern'),
		   'indent' => true 
	   ),
		array(
			'id'       => 'footer_switch',
			'type'     => 'switch',
			'title'    => 'Footer',
			'default'  => true,
		),
		array(
			'id'       => 'footer_page',
			'type'     => 'select',
			'data'     => 'pages',
			'title'    => __( 'Select Footer Page', 'modern' ),
			'desc'    => __( 'Create a <a href="'.admin_url().'post-new.php?post_type=page">Page</a> and select for the footer from here.', 'modern' ),
			'required' => array( 'footer_switch', '=', true )
		),
		array(
			'id'       => 'footer_background',
			'type'     => 'select',
			'title'    => 'Footer Background',
			'options'  => array(
				'color' => 'Color',
				'image' => 'Image'
			),
			'default'  => 'color',
			'desc'    => __( 'These settings will be applicable only for the page which is selected for the footer.', 'modern' ),
			'required' => array( 'footer_switch', '=', true )
		),
	    array(
            'id'       => 'footer_bg_color',
            'type'     => 'color',
            'title'    => __( 'Background Color', 'modern' ),
            'desc' => __( 'Change footer background color', 'modern' ),
            'default'  => '#131313',
            'mode'     => 'background',
			'required' => array( 'footer_background', '=', array('color') )
        ),
		array(
			'id'       => 'footer_back_img',
			'type'     => 'media',
			'url'      => true,
			'title'    => __( 'Background Image', 'modern' ),
			'required' => array( 'footer_background', '=', 'image' )
		),
		array(
			   'id' => 'section-copyright-start',
			   'type' => 'section',
			   'title' => __('Copyright Settings', 'modern'),
			   'indent' => true,
			   'required' => array( 'footer_switch', '=', true )
		   ),
		array(
			'id'       => 'footer_style',
			'type'     => 'image_select',
			'title'    => __('Copyright Style', 'modern'),
			'options'  => array(
				'default'   => array(
					'alt'   => 'Default', 
					'img'   => plugin_dir_url( __FILE__ ) . 'images/default_copyright.jpg'
				),
				'style1'   => array(
					'alt'   => 'Style 1', 
					'img'   => plugin_dir_url( __FILE__ ) . 'images/copyright_style1.jpg'
				),
				'style2' => array(
					'alt'   => 'Style 2', 
					'img'   => plugin_dir_url( __FILE__ ) . 'images/copyright_style2.jpg'
				),
			),
			'default' => 'default'
		),
		array(
			'id'       => 'footer_text',
			'type'     => 'text',
			'title'    => __( 'Copyright Text', 'modern' ),
			'default'  => 'Copyright &copy; '.date("Y").' Modern. All rights reserved',
		),
		array(
            'id'       => 'footer_bar_pages',
            'type'     => 'select',
            'data'     => 'pages',
            'multi'    => true,
            'title'    => __( 'Copyright Bar Page Links', 'modern' ),
            'required' => array( 'footer_style', '=', array('style1') )
        ),
		array(
			'id'       => 'copy_back_color',
			'type'     => 'color',
			'title'    => __( 'Copyright Background Color', 'modern' ),
			'default'  => '#131313',
		),
		array(
			'id'       => 'copy_txt_color',
			'type'     => 'color',
			'title'    => __( 'Copyright Text Color', 'modern' ),
			'desc' => __( 'Change text color', 'modern' ),
			'default'  => '#ffffff',
		),
		array(
			'id'       => 'copy_links_color',
			'type'     => 'color',
			'title'    => __( 'Copyright Link Color', 'modern' ),
			'desc' => __( 'Change link text color', 'modern' ),
			'default'  => '#ffd049',
		),
		array(
			'id'       => 'copy_linkhover_color',
			'type'     => 'color',
			'title'    => __( 'Copyright Link hover Color', 'modern' ),
			'desc' => __( 'Change link hover color', 'modern' ),
			'default'  => '#0eb2ff'
		),
        array(
			'id'       => 'footerbar_social',
			'type'     => 'switch',
			'title'    => 'Copyright Section Social Icon',
			'default'  => true,
			'required' => array( array( 'footer_style', '=', array('style2') ) )
		)
	)
) );

Redux::setSection( $opt_name, array(
	'title' => __( 'Appearance', 'modern' ),
	'id'    => 'modern-appearance',
	'desc'  => __( 'For full documentation on this setting, visit: #Theme Documentation', 'modern' ),
	'icon'  => 'dashicons dashicons-welcome-view-site'
) );

Redux::setSection( $opt_name, array( 
		'title' => __( 'General Settings', 'modern' ),
		'id'    => 'modern-general-appearance',
		'subsection' => true,
		//'icon'  => 'dashicons dashicons-welcome-view-site',
		'desc'  => __( 'For full documentation on this setting, visit: #Theme Documentation', 'modern' ),
		'fields'     => array(
			array(
				'id'       => 'section-theme-buttons-start',
				'type'     => 'section',
				'title'    => __( 'Button Settings', 'modern' ),
				'subtitle' => __( 'Button settings will be applicable for all theme buttons except shortcode related buttons.', 'modern' ),
				'indent'   => true, // Indent all options below until the next 'section' option is set.
			),
			array(
				"type" => "select",
				"title" => __( "Color Style", "modern" ),
				"id" => "btn_color_style",
				'options'  => array( 'solid' => 'Solid', 'gradient' => 'Gradient' ),
				'default' => 'solid',
			 ),
			 array(
				"type"  => "color",		
				"title" => __( "Background Color", "modern" ),
				"id" 	=> "btn_back_color",
				'default' => '#5575e3',
				'required'    => array('btn_color_style','equals','solid')
			  ),
			  array(
				"type" => "color",	
				"title" => __( "Gradient Color 1", "modern" ),
				"id" => "btn_grad_color1",
				'required'    => array('btn_color_style','equals','gradient')
			  ),
			  array(
				"type" => "color",	
				"title" => __( "Gradient Color 2", "modern" ),
				"id" => "btn_grad_color2",
				'required'    => array('btn_color_style','equals','gradient')
			  ),
			  array(
				"type" => "text",	
				"title" => __("Percent One",'modern'),
				"id" => "btn_gra_per1",
				'required'    => array('btn_color_style','equals','gradient'),
				"desc" => __("Please enter percentage value here(Ex: 20,30,100,do not add % sign after the value).",'modern')
			 ),
			 array(
				"type" => "text",
				"title" => __("Percent Two",'modern'),
				"id" => "btn_gra_per2",
				'required'    => array('btn_color_style','equals','gradient'),
				"desc" => __("Please enter percentage value here(Ex: 20,30,100,do not add % sign after the value).",'modern')
			 ),
			 array(
				"type" => "select",					
				"title" => __( "Gradient Type", "modern" ),
				"id" => "btn_gra_type",
				'required'    => array('btn_color_style','equals','gradient'),
				"options"		  => array( "select" => 'Select',"vertical" => 'Vertical', "horizontal" => "Horizontal", "diago_up_down" => "Diagonal Up/Diagonal Down" ),
			 ),
			 array(
				"type" => "text",
				"title" => __("Degree",'modern'),
				"id" => "btn_gra_degree",
				'required'    => array('btn_gra_type','equals','diago_up_down'),
				"desc" => __("Please enter the degree of angle, Ex: 20,30,45(Do not add any suffix).Both +ve and -ve numbers are acceptable here.",'modern')
			 ),
			 array(
				"type" => "color",		
				"title" => __( "Text Color", "modern" ),
				"id" => "btn_text_color",
				'default' => '#ffffff',
			  ),
			 
			array(
				"type" => "checkbox",
				"title" => __("Hover", "modern"),
				"id"   => "btn_hover_chk",
			 ),
			 array(
				"type" => "select",
				"title" => __( "Color Style", "modern" ),
				"id" => "btn_hov_color_style",
				'options'  => array( 'solid' => 'Solid', 'gradient' => 'Gradient' ),
				'default' => 'solid',
				'required'    => array('btn_hover_chk','equals',true)
			 ),
			 array(
				"type"  => "color",		
				"title" => __( "Background Color", "modern" ),
				"id" 	=> "btn_hov_back_color",
				'default' => '#EDEEF5',
				'required'    => array('btn_hov_color_style','equals','solid')
			  ),
			  array(
				"type" => "color",	
				"title" => __( "Gradient Color 1", "modern" ),
				"id" => "btn_hov_grad_color1",
				'required'    => array('btn_hov_color_style','equals','gradient')
			  ),
			  array(
				"type" => "color",	
				"title" => __( "Gradient Color 2", "modern" ),
				"id" => "btn_hov_grad_color2",
				'required'    => array('btn_hov_color_style','equals','gradient')
			  ),
			  array(
				"type" => "text",	
				"title" => __("Percent One",'modern'),
				"id" => "btn_hov_gra_per1",
				'required'    => array('btn_hov_color_style','equals','gradient'),
				"desc" => __("Please enter percentage value here(Ex: 20,30,100,do not add % sign after the value).",'modern')
			 ),
			 array(
				"type" => "text",
				"title" => __("Percent Two",'modern'),
				"id" => "btn_hov_gra_per2",
				'required'    => array('btn_hov_color_style','equals','gradient'),
				"desc" => __("Please enter percentage value here(Ex: 20,30,100,do not add % sign after the value).",'modern')
			 ),
			 array(
				"type" => "select",					
				"title" => __( "Gradient Type", "modern" ),
				"id" => "btn_hov_gra_type",
				'required'    => array('btn_hov_color_style','equals','gradient'),
				"options"		  => array( "select" => 'Select',"vertical" => 'Vertical', "horizontal" => "Horizontal", "diago_up_down" => "Diagonal Up/Diagonal Down" ),
			 ),
			 array(
				"type" => "text",
				"title" => __("Degree",'modern'),
				"id" => "btn_hov_gra_degree",
				'required'    => array('btn_hov_gra_type','equals','diago_up_down'),
				"desc" => __("Please enter the degree of angle, Ex: 20,30,45(Do not add any suffix).Both +ve and -ve numbers are acceptable here.",'modern')
			 ),
			 array(
				"type" => "color",		
				"title" => __( "Text Color", "modern" ),
				"id" => "btn_hov_text_color",
				'default' => '#5575e3',
				'required'    => array('btn_hover_chk','equals',true)
			  ),
			 array(
				"type" => "checkbox",
				"title" => __("Border", "modern"),
				"id"   => "btn_border_chk",
			 ),
			 array(
				'id'             => 'btn_brdr_radi',
				'type'           => 'text',
				'title'          => __('Border Radius', 'modern'),
				'desc'          => __('Example: 10px 10px 10px 10px OR 10px 20px, Enter the value in the given format, you can change the numeric values.Please don\'t add comma(,) between the values.', 'modern'),
				'required'    => array('btn_border_chk','equals',true)
			),
			array(
				"type" => "color",		
				"title" => __( "Border Color", "modern" ),
				"id" => "btn_brdr_color",
				'required'    => array('btn_border_chk','equals',true)
			),
			array(
				"type" => "color",		
				"title" => __( "Border Color On Hover", "modern" ),
				"id" => "btn_brdr_hvr_color",
				'required'    => array('btn_border_chk','equals',true)
			),
			
			array(
				'id'       => 'section-theme-loader-start',
				'type'     => 'section',
				'title'    => __( 'Page Loader', 'modern' ),
				'indent'   => true,
			),
			array(
				'id'       => 'page_loader',
				'type'     => 'media', 
				'url'      => true,
				'title'    => __('Upload Loader Image', 'redux-framework-demo'),
				'desc'     => __('Loader will work on front page of the site.', 'modern'),
			),
			array(
				"type" => "color",		
				"title" => __( "Loader Background Color", "modern" ),
				"id" => "loader_bak_clr",
				'default'  => "#ffffff"
			),
			
			array(
				'id'       => 'section-theme-backtotop-start',
				'type'     => 'section',
				'title'    => __( 'Back To Top Button', 'modern' ),
				'indent'   => true,
			),
			array(
				'id'       => 'backtotop',
				'type'     => 'switch',
				'title'    => 'Button',
				'default'  => false
			),
			array(
				'id'       => 'bakToTop_align',
				'type'     => 'select',
				'title'    => __('Alignment', 'modern'),
				'options'  => array(
					'left' => 'Left',
					'right' => 'Right',
					'center' => 'Center'
				),
				'default'  => 'right',
				'required' => array( array( 'backtotop', '=', true ) )
			),
			array(
				'id'       => 'backtotop_color',
				'type'     => 'color',
				'title'    => __( 'Button Color', 'modern' ),
				'default' => '#5575e3',
				'required' => array( array( 'backtotop', '=', true ) )
			),
			array(
				'id'       => 'backtotop_custom',
				'type'     => 'media', 
				'url'      => true,
				'title'    => __('Upload Custom Image', 'redux-framework-demo'),
				'desc'     => __('You can custom image for back to top button.', 'modern'),
				'required' => array( array( 'backtotop', '=', true ) )
			),
		)
) );

Redux::setSection( $opt_name, array( 
		'title' => __( 'Page Typography', 'modern' ),
		'id'    => 'modern-page-appearance',
		'subsection' => true,
		//'icon'  => 'dashicons dashicons-welcome-view-site',
		'desc'  => __( 'For full documentation on this setting, visit: #Theme Documentation', 'modern' ),
		'fields'     => array(
			array(
			   'id' => 'section-body-start',
			   'type' => 'section',
			   'title' => __('Body Settings', 'modern'),
			   'indent' => true 
		    ),
			array(       
				'id'       => 'modern-body-background',
				'type'     => 'background',
				'title'    => __('Body Background', 'modern'),
				'subtitle' => __('Body background with image, color, etc.', 'modern'),
			),
			array(
			   'id' => 'section-page-typo-start',
			   'type' => 'section',
			   'title' => __('Typography Settings', 'modern'),
			   'indent' => true 
		    ),
			array(
				'id'       => 'modern-page-typography-body',
				'type'     => 'typography',
				'title'    => __( 'Body Font', 'modern' ),
				'subtitle' => __( 'Specify the body font properties.', 'modern' ),
				'google'   => true,
			),
			array(
				'id'          => 'h1_typo',
				'type'        => 'typography',
				'title'       => __('H1', 'modern'),
				'google'      => true, 
				'font-backup' => true,
				'output'      => array('h1'),
				'units'       =>'px',
			),
			array(
				'id'          => 'h2_typo',
				'type'        => 'typography', 
				'title'       => __('H2', 'modern'),
				'google'      => true, 
				'font-backup' => true,
				'output'      => array('h2'),
				'units'       =>'px',
			),
			array(
				'id'          => 'h3_typo',
				'type'        => 'typography', 
				'title'       => __('H3', 'modern'),
				'google'      => true, 
				'font-backup' => true,
				'output'      => array('h3'),
				'units'       =>'px',
			),
			array(
				'id'          => 'h4_typo',
				'type'        => 'typography',
				'title'       => __('H4', 'modern'),
				'google'      => true, 
				'font-backup' => true,
				'output'      => array('h4'),
				'units'       =>'px',
			),
			array(
				'id'          => 'h5_typo',
				'type'        => 'typography',
				'title'       => __('H5', 'modern'),
				'google'      => true, 
				'font-backup' => true,
				'output'      => array('h5'),
				'units'       =>'px',
			),
			array(
				'id'          => 'h6_typo',
				'type'        => 'typography',
				'title'       => __('H6', 'modern'),
				'google'      => true, 
				'font-backup' => true,
				'output'      => array('h6'),
				'units'       =>'px',
			)
		)
) );

Redux::setSection( $opt_name, array( 
		'title' => __( 'Post Typography', 'modern' ),
		'id'    => 'modern-post-appearance',
		'subsection' => true,
		//'icon'  => 'dashicons dashicons-welcome-view-site',
		'desc'  => __( 'For full documentation on this setting, visit: #Theme Documentation', 'modern' ),
		'fields'     => array(
			array(
			   'id' => 'section-postbody-start',
			   'type' => 'section',
			   'title' => __('Body Settings', 'modern'),
			   'indent' => true 
		    ),
			array(       
				'id'       => 'modern-post-body-background',
				'type'     => 'background',
				'title'    => __('Body Background', 'modern'),
				'subtitle' => __('Body background with image, color, etc.', 'modern'),
			),
			array(
			   'id' => 'section-post-typo-start',
			   'type' => 'section',
			   'title' => __('Typography Settings', 'modern'),
			   'indent' => true 
		    ),
			array(
				'id'       => 'modern-post-typography-body',
				'type'     => 'typography',
				'title'    => __( 'Body Font', 'modern' ),
				'subtitle' => __( 'Specify the body font properties.', 'modern' ),
				'google'   => true,
			),
			array(
				'id'          => 'post_h1_typo',
				'type'        => 'typography',
				'title'       => __('H1', 'modern'),
				'google'      => true, 
				'font-backup' => true,
				'output'      => array('h1'),
				'units'       =>'px',
			),
			array(
				'id'          => 'post_h2_typo',
				'type'        => 'typography', 
				'title'       => __('H2', 'modern'),
				'google'      => true, 
				'font-backup' => true,
				'output'      => array('h2'),
				'units'       =>'px',
			),
			array(
				'id'          => 'post_h3_typo',
				'type'        => 'typography', 
				'title'       => __('H3', 'modern'),
				'google'      => true, 
				'font-backup' => true,
				'output'      => array('h3'),
				'units'       =>'px',
			),
			array(
				'id'          => 'post_h4_typo',
				'type'        => 'typography',
				'title'       => __('H4', 'modern'),
				'google'      => true, 
				'font-backup' => true,
				'output'      => array('h4'),
				'units'       =>'px',
			),
			array(
				'id'          => 'post_h5_typo',
				'type'        => 'typography',
				'title'       => __('H5', 'modern'),
				'google'      => true, 
				'font-backup' => true,
				'output'      => array('h5'),
				'units'       =>'px',
			),
			array(
				'id'          => 'post_h6_typo',
				'type'        => 'typography',
				'title'       => __('H6', 'modern'),
				'google'      => true, 
				'font-backup' => true,
				'output'      => array('h6'),
				'units'       =>'px',
			)
		)
) );

Redux::setSection( $opt_name, array(
	'title' => __( 'Default Templates', 'modern' ),
	'id'    => 'default_template_colors',
	'subsection' => true,
	'desc'  => __( 'These settings will be applicable for default templates like 404, Search, Archive, Blog etc. For full documentation on this setting, visit: #Theme Documentation', 'modern' ),
	//'icon'  => 'el el-cog',
	'fields'     => array(
		array(
		   'id' => 'section-defaultTemplate-start',
		   'type' => 'section',
		   'title' => __('Main Settings', 'modern'),
		   'indent' => true 
	   ),
		array(
			'id'       => 'modern_default_temp_style',
			'type'     => 'select',
			'title'    => __('Default Templates Style', 'modern'),
			'options'  => array(
				'modern_single_default' => 'Default',
				'modern_single_square' => 'Square',
				'modern_single_curve' => 'Curve',
				'modern_single_dark' => 'Dark',
			),
			'default'  => 'modern_single_default'
		),
		array(
			'id'       => 'modern_anchor_clr',
			'type'     => 'color',
			'title'    => __( 'Anchor Tag Color', 'modern' ),
			'default' => '#222222',
			'desc'     => __('This color will not apply on post headings.', 'modern'),
		),
		array(
			'id'       => 'modern_anchor_hor_clr',
			'type'     => 'color',
			'default' => '#5575e3',
			'title'    => __( 'Anchor Tag Hover Color', 'modern' )
		),
		array(
			'id'       => 'modern_icons_clr',
			'type'     => 'color',
			'default' => '#5575e3',
			'title'    => __( 'Icons Color', 'modern' )
		)
	)
) );

Redux::setSection( $opt_name, array(
		'title' => __( 'Single Post Page', 'modern' ),
		'id'    => 'modern-single-post',
		'icon'  => 'dashicons dashicons-align-left',
		'desc'  => __( 'For full documentation on this setting, visit: #Theme Documentation', 'modern' ),
		'fields'     => array(
			array(
			   'id' => 'section-singlePost-start',
			   'type' => 'section',
			   'title' => __('Main Settings', 'modern'),
			   'indent' => true 
		   ),
			array(
				'id'       => 'modern_post_style',
				'type'     => 'select',
				'title'    => __('Select Style', 'modern'),
				'options'  => array(
					'modern_single_default' => 'Default',
					'modern_single_square' => 'Square',
					'modern_single_curve' => 'Curve',
					'modern_single_dark' => 'Dark',
				),
				'default'  => 'modern_single_default'
			),
			array(
				"type" => "checkbox",
				"title" => __("Enable Date", "modern"),
				"id" => "modern_enable_date",
				'default'  => true,
			),
			
			array(
				"type" => "checkbox",
				"title" => __("Enable Author Name", "modern"),
				"id" => "modern_enable_author",
				'default'  => true,
			),
			
			array(
				"type" => "checkbox",
				"title" => __("Enable Author Image", "modern"),
				"id" => "modern_enable_author_img",
				'default'  => false,
			),
			
			array(
				"type" => "checkbox",
				"title" => __("Enable Comment Number", "modern"),
				"id" => "modern_enable_comment"
			),
			
			array(
				"type" => "checkbox",
				"title" => __("Enable Tags", "modern"),
				"id" => "modern_enable_tags"
			),
			
			array(
				"type" => "checkbox",
				"title" => __("Enable Categories", "modern"),
				"id" => "modern_enable_cats"
			),
			array(
				"type" => "color",
				"title" => __("Categories Color", "modern"),
				"id" => "modern_cats_clr",
				'default' => '#222',
				'required'    => array('enable_cats','equals',true),
			),
			array(
				"type" => "color",
				"title" => __("Categories Hover Color", "modern"),
				"id" => "modern_cats_ho_clr",
				'default' => '#5575e3',
				'required'    => array('enable_cats','equals',true),
			),
			array(
				"type" => "checkbox",
				"title" => __("Enable Social Share Button", "modern"),
				"id" => "modern_enable_social"
			),
			array(
				'id'       => 'modern_social_style',
				'type'     => 'select',
				'title'    => __('Select Style', 'modern'),
				'options'  => array(
					'with_back' => 'With Background',
					'without_back' => 'Without Background',
				),
				'required'    => array('modern_enable_social','equals',true),
			),
			array(
				"type" => "checkbox",
				"title" => __("Enable Sharing", "modern"),
				"id" => "modern_sharing_buttons",
				'options'  => array(
                    'twitter' => 'Twitter',
                    'facebook' => 'Facebook',
                    'whatsapp' => 'WhatsApp',
                    'linkedin' => 'Linkedin',
                    'pinterest' => 'Pinterest',
                ),
				'required'    => array('modern_enable_social','equals',true),
			),
			array(
				"type" => "checkbox",
				"title" => __("About Author", "modern"),
				"id" => "modern_about_author",
			),
			array(
				"type" => "color",
				"title" => __("Author Section Background Color", "modern"),
				"id" => "modern_auth_back_clr",
				'default' => '#5575e3',
				'required'    => array('modern_about_author','equals',true),
			),
			array(
				"type" => "color",
				"title" => __("Author Section Text Color", "modern"),
				"id" => "modern_auth_txt_clr",
				'default' => '#ffffff',
				'required'    => array('modern_about_author','equals',true),
			),
			array(
				"type" => "checkbox",
				"title" => __("Related Posts", "modern"),
				"id" => "modern_realted_post",
			),
			array(
				"type" => "color",
				"title" => __("Post Default Color", "modern"),
				"id" => "modern_default_clr",
				'default' => '#5575e3',
			),
		)
) );

Redux::setSection( $opt_name, array(
	'title' => __( 'WooCommerce Styles', 'modern' ),
	'id'    => 'woo_colors',
	'desc'  => __( 'These settings will be applicable for Woocommerce templates. For full documentation on this setting, visit: #Theme Documentation', 'modern' ),
	'icon'  => 'el el-shopping-cart',
	'fields'     => array(
		array(
		   'id' => 'section-woo-start',
		   'type' => 'section',
		   'title' => __('Main Settings', 'modern'),
		   'indent' => true 
	   ),
		array(
			'id'       => 'woo_sidebar_postion',
            'type'     => 'image_select',
            'title'    => __( 'Woocommerce Sidebar Position', 'modern' ),
            'desc'     => __( 'Select sidebar position as you want to show on products realted page.', 'modern' ),
            'options'  => array(
                'full' => array(
                    'alt' => 'No sidebar',
                    'img' => ReduxFramework::$_url . 'assets/img/1col.png'
                ),
                'left' => array(
                    'alt' => 'Left Sidebar',
                    'img' => ReduxFramework::$_url . 'assets/img/2cl.png'
                ),
                'right' => array(
                    'alt' => 'Right Sidebar',
                    'img' => ReduxFramework::$_url . 'assets/img/2cr.png'
                ),
				'both' => array(
                    'alt' => 'Both Side Sidebars',
                    'img' => ReduxFramework::$_url . 'assets/img/3cm.png'
                ),
            ),
            'default'  => 'right'
		),
		array(
			'id'       => 'woo_style',
			'type'     => 'select',
			'title'    => __('WooCommerce Pages Style', 'modern'),
			'options'  => array(
				'woo_default' => 'Default',
				'woo_square' => 'Square',
				'woo_curve' => 'Curve',
				'woo_dark' => 'Dark',
			),
			'default'  => 'woo_default'
		),
		array(
			"type"    => "select",					
			"title"   => __( "Product Columns", "modern" ),
			"id" 	  => "pro_columns",
			"options" => array( "2" => 'Two Columns',"3" => 'Three Columns', "4" => "Four Columns" ),
			"default" => "3",
		 ),
		 array(
			'id'       => 'woo_txt_clr',
			'type'     => 'color',
			'title'    => __( 'Default Text Color', 'modern' ),
			'default' => ''
		),
		array(
			'id'       => 'woo_btn_back',
			'type'     => 'color',
			'title'    => __( 'Button Background Color', 'modern' ),
			'default' => '#5575e3'
		),
		array(
			'id'       => 'woo_btn_back_hovr',
			'type'     => 'color',
			'title'    => __( 'Button Background Color On Hover', 'modern' ),
			'default' => ''
		),
		array(
			'id'       => 'woo_btn_txt',
			'type'     => 'color',
			'title'    => __( 'Button Text Color', 'modern' ),
			'default' => '#ffffff'
		),
		array(
			'id'       => 'woo_btn_txt_hovr',
			'type'     => 'color',
			'title'    => __( 'Button Text Color On Hover', 'modern' ),
			'default' => ''
		),
		array(
			'id'       => 'woo_btn_border_clr',
			'type'     => 'color',
			'title'    => __( 'Button Border Color', 'modern' ),
			'default' => ''
		),
		array(
			'id'       => 'woo_btn_border_clr_hvr',
			'type'     => 'color',
			'title'    => __( 'Button Border Color On Hover', 'modern' ),
			'default' => ''
		),
		array(
			'id'       => 'woo_btn_txt_hovr',
			'type'     => 'color',
			'title'    => __( 'Button Text Color On Hover', 'modern' ),
			'default' => ''
		),
		array(
			'id'             => 'woo_btn_radius',
			'type'           => 'text',
			'title'          => __('Button Border Radius', 'modern'),
			'desc'          => __('Example: 10px 10px 10px 10px OR 10px 20px, Enter the value in the given format, you can change the numeric values.Please don\'t add comma(,) between the values.', 'modern')
		),
		array(
			'id'       => 'woo_link_clr',
			'type'     => 'color',
			'title'    => __( 'Link Color', 'modern' ),
			'default' => '#222'
		),
		array(
		   'id' => 'section-wooPagination-start',
		   'type' => 'section',
		   'title' => __('Pagination Settings', 'modern'),
		   'indent' => true 
	   ),
		array(
			'id'       => 'woo_pagi_back',
			'type'     => 'color',
			'title'    => __( 'Pagination Background Color', 'modern' ),
			'default' => '#5575e3',
		),
		array(
			'id'       => 'woo_pagi_txt',
			'type'     => 'color',
			'title'    => __( 'Pagination Text Color', 'modern' ),
			'default' => '#ffffff',
		),
		array(
			'id'       => 'woo_pagi_hov_back',
			'type'     => 'color',
			'title'    => __( 'Pagination Background Color On Hover', 'modern' ),
			'default' => '#EDEEF5',
		),
		array(
			'id'       => 'woo_pagi_hov_txt',
			'type'     => 'color',
			'title'    => __( 'Pagination Text Color On Hover', 'modern' ),
			'default' => '#5575e3',
		),
		array(
			'id'             => 'woo_pagi_radius',
			'type'           => 'text',
			'title'          => __('Pagination Border Radius', 'modern'),
			'desc'          => __('Example: 10px 10px 10px 10px OR 10px 20px, Enter the value in the given format, you can change the numeric values.Please don\'t add comma(,) between the values.', 'modern')
		),
		array(
		   'id' => 'section-wooAdditional-start',
		   'type' => 'section',
		   'title' => __('Additional Settings', 'modern'),
		   'indent' => true 
	   ),
		array(
			'id'       => 'cart_icon',
			'type'     => 'switch',
			'title'    => 'Cart Icon',
			'desc' => __( 'This icon will be visible on navigation bar.', 'modern' ),
		),
		array(
			'id'       => 'cart_icon_cls',
            'type'     => 'image_select',
            'title'    => __( 'Cart Style', 'modern' ),
            'options'  => array(
                'fa-shopping-cart' => array(
                    'alt' => 'Cart',
                    'img' => plugin_dir_url( __FILE__ ) . 'images/cart.jpg'
                ),
                'fa-cart-arrow-down' => array(
                    'alt' => 'Cart Arrow Down',
                    'img' => plugin_dir_url( __FILE__ ) . 'images/cart_arrow.jpg'
                ),
                'fa-cart-plus' => array(
                    'alt' => 'Cart Plus',
                    'img' => plugin_dir_url( __FILE__ ) . 'images/cart_plus.jpg'
                ),
				'fa-opencart' => array(
                    'alt' => 'Opencart',
                    'img' => plugin_dir_url( __FILE__ ) . 'images/opencart.jpg'
                ),
            ),
            'default'  => 'fa-shopping-cart',
			'required' => array( 'cart_icon', '=', true )
		),
	)
) );

Redux::setSection( $opt_name, array(
	'title'      => __( 'Social', 'modern' ),
	'desc'       => __( 'You can set social url. For full documentation on this setting, visit: #Theme Documentation', 'modern' ),
	'id'         => 'general-social',
	'icon'  => 'dashicons dashicons-twitter',
	/*'subsection' => true,*/
	'fields'     => array(
		array(
		   'id' => 'section-socials-start',
		   'type' => 'section',
		   'title' => __('Add Social Page URL', 'modern'),
		   'indent' => true 
		),
		array(
			'id'       => 'modern_facebook',
			'type'     => 'text',
			'title'    => __( 'Facebook', 'modern' ),
			'default'    => 'https://www.facebook.com/',
			// 'hint'     => array(
                     // 'title'   => 'Test',
                    // 'content' => 'This is a <b>hint</b> tool-tip for the webFonts field.<br/><br/>Add any HTML based text you like here.',
                // )
		),
		array(
			'id'       => 'modern_twitter',
			'type'     => 'text',
			'title'    => __( 'Twitter', 'modern' ),
			'default'    => 'https://twitter.com/',
		),
		array(
			'id'       => 'modern_dribble',
			'type'     => 'text',
			'title'    => __( 'Dribbble', 'modern' ),
		),
		array(
			'id'       => 'modern_instagram',
			'type'     => 'text',
			'title'    => __( 'Instagram', 'modern' ),
			'default'    => 'https://www.instagram.com/',
		),
		array(
			'id'       => 'modern_linkedIn',
			'type'     => 'text',
			'title'    => __( 'LinkedIn', 'modern' ),
		),
		array(
			'id'       => 'modern_flickr',
			'type'     => 'text',
			'title'    => __( 'Flickr', 'modern' )
		),
		array(
			'id'       => 'modern_rss',
			'type'     => 'text',
			'title'    => __( 'RSS', 'modern' )
		),
		array(
			'id'       => 'modern_skype',
			'type'     => 'text',
			'title'    => __( 'Skype', 'modern' )
		),
		array(
			'id'       => 'modern_youtube',
			'type'     => 'text',
			'title'    => __( 'Youtube', 'modern' )
		),
		array(
			'id'       => 'modern_yahoo',
			'type'     => 'text',
			'title'    => __( 'Yahoo', 'modern' )
		),
		array(
			'id'       => 'modern_soundcloud',
			'type'     => 'text',
			'title'    => __( 'SoundCloud', 'modern' )
		),
		array(
			'id'       => 'modern_tumblr',
			'type'     => 'text',
			'title'    => __( 'Tumblr', 'modern' )
		),
		array(
			'id'       => 'modern_pinterst',
			'type'     => 'text',
			'title'    => __( 'Pinterst', 'modern' ),
			'subtitle' => __( '', 'modern' ),
			'desc' => __( '', 'modern' ),
		),
		array(
			'id'       => 'modern_vimeo',
			'type'     => 'text',
			'title'    => __( 'Vimeo', 'modern' )
		),
		array(
		   'id' => 'section-socials-design-start',
		   'type' => 'section',
		   'title' => __('Social Icons Design Settings', 'modern'),
		   'indent' => true
		),
		array(
			'id'       => 'si_color',
			'type'     => 'color',
			'title'    => 'Icons Color',
			'default' => '#ffffff',
		),
		array(
			'id'       => 'si_back_color',
			'type'     => 'color',
			'title'    => 'Icons Background Color',
			'default' => 'transparent',
		),
		array(
			'id'       => 'si_border_switch',
			'type'     => 'switch', 
			'title'    => __('Icons Border', 'modern')
		),
		 array(
			'id'       => 'si_border_Style',
			'type'     => 'border',
			'title'    => __( 'Border Option', 'modern' ),
			'output'   => array( '.site-header' ),
			'default'  => array(
				'border-color'  => '#1e73be',
				'border-style'  => 'solid',
				'border-top'    => '1px',
				'border-right'  => '1px',
				'border-bottom' => '1px',
				'border-left'   => '1px'
			),
			'required' => array( 'si_border_switch', '=', true )
		),
		array(
			'id'            => 'si_border_radius',
			'type'          => 'slider',
			'title'         => __( 'Border Radius', 'modern' ),
			'default'       => 0,
			'min'           => 0,
			'step'          => 1,
			'max'           => 100,
			'display_value' => 'label',
			'required' => array( 'si_border_switch', '=', true )
		),
		array(
			'id'       => 'si_hover_switch',
			'type'     => 'switch', 
			'title'    => __('Hover', 'modern')
		),
		array(
			'id'       => 'si_color_hover',
			'type'     => 'color',
			'title'    => 'Icons Color On Hover',
			'default' => '#5575e3',
			'required' => array( 'si_hover_switch', '=', true )
		),
		array(
			'id'       => 'si_back_color_hover',
			'type'     => 'color',
			'title'    => 'Icons Background Color On Hover',
			'default' => 'transparent',
			'required' => array( 'si_hover_switch', '=', true )
		),
		array(
			'id'       => 'si_bordr_color_hover',
			'type'     => 'color',
			'title'    => 'Border Color On Hover',
			'default' => '#222',
			'required' => array( 'si_hover_switch', '=', true )
		),
	)
) );



Redux::setSection( $opt_name, array(
		'title' => __( 'Sticky Bar', 'modern' ),
		'id'    => 'modern-sticky-bar',
		'icon'  => 'dashicons dashicons-backup',
		'desc'  => __( 'For full documentation on this setting, visit: #Theme Documentation', 'modern' ),
		'fields'     => array(
			array(
			   'id' => 'section-stickybar-start',
			   'type' => 'section',
			   'title' => __('Main Settings', 'modern'),
			   'indent' => true 
			),
			array(
				'id'       => 'bar-switch',
				'type'     => 'switch', 
				'title'    => __('Sticky Bar', 'modern')
			),
			array(
				'id'       => 'timerPosition',
				'type'     => 'select', 
				'title'    => __('Position', 'modern'),
				"options" => array( "top" => 'Top',"bottom" => 'Bottom' ),
				'default' 	   => 'bottom',
				'required' => array( 'bar-switch', '=', true )
			),
			array(
				'id'       => 'timer_head',
				'type'     => 'text',
				'title'    => 'Heading',
				'required' => array( 'bar-switch', '=', true )
			),
			array(
				'id'       => 'timer_date',
				'type'     => 'date',
				'title'    => 'Date',
				'required' => array( 'bar-switch', '=', true )
			),
			array(
				'id'       => 'timer_time',
				'type'     => 'text',
				'title'    => 'Time',
				'desc'  => __('Please enter the targeted time here. Format of time will be hh:mm.', 'modern'),
				'required' => array( 'bar-switch', '=', true )
			),
			array(
				'id'       => 'period',
				'type'     => 'switch', 
				'title'    => __('Time Period', 'modern'),
				'on' 	   => 'AM',
				'off' 	   => 'PM',
				'required' => array( 'bar-switch', '=', true )
			),
			array(
				'id'       => 'timeZone',
				'type'     => 'text', 
				'title'    => __('Time Zone', 'modern'),
				'desc'  => __('Set a value from -12 to 14. Decimal values, e.g. 3.5 are also allowed. Get your time <a href="https://en.wikipedia.org/wiki/List_of_time_zone_abbreviations">zone</a>', 'modern'),
				'default' => '-4',
				'required' => array( 'bar-switch', '=', true )
			),
			array(
				'id'       => 'timer_tag',
				'type'     => 'text', 
				'title'    => __('Tag Line', 'modern'),
				'required' => array( 'bar-switch', '=', true )
			),
			array(
				'id'       => 'short_desc',
				'type'     => 'text', 
				'title'    => __('Short Description', 'modern'),
				'required' => array( 'bar-switch', '=', true )
			),
			array(
				'id'       => 'btn1_text',
				'type'     => 'text',
				'title'    => 'Lable For Button1',
				'required' => array( 'bar-switch', '=', true )
			),
			array(
				'id'       => 'btn1_link',
				'type'     => 'text',
				'title'    => 'Link For Button1',
				'required' => array( 'bar-switch', '=', true )
			),
			array(
				'id'       => 'btn2_text',
				'type'     => 'text',
				'title'    => 'Lable For Button2',
				'required' => array( 'bar-switch', '=', true )
			),
			array(
				'id'       => 'btn2_link',
				'type'     => 'text',
				'title'    => 'Link For Button2',
				'required' => array( 'bar-switch', '=', true )
			),
			array(
				'id'      => 'sticky-timer-sorter',
				'type'    => 'sorter',
				'title'   => 'Re-arrange Elements',
				'desc'    => 'Organize how you want the layout to appear on the Bar.',
				'options' => array(
					'Enable'  => array(
						'timer'=> 'Timer',
						'desc' => 'Short Description',
						'btn1' => 'Button One',
						'btn2' => 'Button Two'
					),
					'Disabled' => array(
					)
				),
				'required' => array( 'bar-switch', '=', true )
			),
			array(
			   'id' => 'section-autoUpdate-start',
			   'type' => 'section',
			   'title' => __('Timer Auto Update', 'modern'),
			   'indent' => true,
			   'required' => array( 'bar-switch', '=', true )
			),
			array(
				"type"    => "select",					
				"title"   => __( "Update In", "modern" ),
				"id" 	  => "updateIn",
				"options" => array( "0" => 'Select',"hour" => 'Hour',"minute" => 'Minute', "second" => "Second" ),
				'desc'     => __('Auto Updates system works for the current day.','modern'),
				"default" => "0",
			 ),
			 array(
				'id'       => 'autoUpdateTime',
				'type'     => 'text',
				'title'    => 'Add Time',
				'desc'     => __('This is the common field to enter time for all Hour, Minute and Second.So,please enter the value according to the selection.','modern'),
				'required' => array( 'updateIn', '!=', '0' )
			),
			array(
			   'id' => 'section-stickybar-add-start',
			   'type' => 'section',
			   'title' => __('Additional Settings', 'modern'),
			   'indent' => true,
			   'required' => array( 'bar-switch', '=', true )
			),
			array(
				'id'       => 'bar_back_color',
				'type'     => 'color',
				'title'    => 'Sticky Bar Background Color',
				'default' => '#5575e3',
			),	
			array(
				'id'       => 'bar_text_color',
				'type'     => 'color',
				'title'    => 'Default Font Color',
				'default' => '#ffffff',
			),	
			array(
				"type" => "color",
				"title" => __("Timer Button Color", "modern"),
				"id" => "timer_btn_bak_color",
				'default' => '#EDEEF5',
			 ),
			 array(
				"type" => "color",
				"title" => __("Timer Button Text Color", "modern"),
				"id" => "timer_btn_txt_color",
				'default' => '#5575e3',
			 )
		)
) );

Redux::setSection( $opt_name, array(
		'title' => __( 'Google Analytics/AdSense', 'modern' ),
		'id'    => 'modern-google_analytics',
		'icon'  => 'dashicons dashicons-chart-area',
		'desc'  => __( 'For full documentation on this setting, visit: #Theme Documentation', 'modern' ),
		'fields'     => array(
			array(
				'id'       => 'analytics_script',
				'type'     => 'textarea',
				'title'    => 'Add Script',
				'desc'  => __('Enter Google Analytics/AdSense script here.After adding it, you can add your add script on any place of the page using WP editor or Text Widget.', 'modern'),
			)
		)
) );

Redux::setSection( $opt_name, array(
		'title' => __( 'Custom Code', 'modern' ),
		'id'    => 'modern-custom-code',
		'icon'  => 'dashicons dashicons-editor-code',
		'desc'  => __( 'For full documentation on this setting, visit: #Theme Documentation', 'modern' ),
		'fields'     => array(
			array(
                'id'       => 'modern_custom_css',
                'type'     => 'ace_editor',
                'title'    => __( 'CSS Code', 'modern' ),
                'subtitle' => __( 'Paste your CSS code here.', 'modern' ),
                'mode'     => 'css',
                'theme'    => 'monokai',
                'default'  => "#yourIdORClass{\n   margin: 0 auto;\n}"
            ),
            array(
                'id'       => 'modern_custom_js',
                'type'     => 'ace_editor',
                'title'    => __( 'JS Code', 'modern' ),
                'subtitle' => __( 'Paste your JS code here.', 'modern' ),
                'mode'     => 'javascript',
                'theme'    => 'chrome',
                'default'  => "jQuery(document).ready(function(){\n\n});"
            ),
		)
) );
	
/*
 * <--- END SECTIONS
 */