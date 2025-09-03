<?php
/**
 * Add Custom Paremeters to the VC default colunms settings.	
*/
$col_attr = array(
	array(
		"type" => "textfield",
		"heading" => __("Border Radius",'modern'),
		"param_name" => "border_radius",
		"value" => __("0px 0px 0px 0px",'modern'),
		"description" => __("You can change each of the number individually like 5px 10px 5px 10px. Please don't add comma(,) between the values, always keep empty space in between them. This option will override design option's border radius.",'modern')
	),
	array(
	  'type' => 'checkbox',
	  'heading' => "Box Shadow",
	  'param_name' => 'box_shadow',
	  'description' => __( "Enable box shadow.", "modern" )
	),
	array(
	  "type" => "textfield",
	  "heading" => __("Shadow Options",'modern'),
	  "param_name" => "shadow_options",
	  "value" => __("0px 2px 21px 0px #d6d6d6ad",'modern'),
	  "description" => __("You can change default values according to your need.",'modern'),
	  "dependency" => array(
		 'element' => 'box_shadow',
		 'value' =>'true',
	 ),
	),
	array(
	  'type' => 'checkbox',
	  'heading' => "Manage Responsive",
	  'param_name' => 'modern_responsive',
	  'description' => __( "Enable Responsive Column", "modern" )
	)
);
vc_add_params( 'vc_column', $col_attr );
vc_add_params( 'vc_column_inner', $col_attr );

/**
 * Add Custom Paremeters to the VC default Row settings.	
 */
$row_attr = array(
	array(
	  'type' => 'checkbox',
	  'group' => 'Responsive',
	  'heading' => "Manage Responsive",
	  'param_name' => 'modern_responsive',
	  'description' => __( "If you are using custom padding for the row then you must have to check this responsive option. It will add a responsive class to the row that will manage padding automatically on small widths.", "modern" )
	),
	array(
	  'type' => 'colorpicker',
	  'group' => 'Responsive',
	  'heading' => "Background Color",
	  'param_name' => 'modern_row_back',
	  'description' => __( "Set background Color if you are using background image for the row and want to replace it on small widths with the color. Sometimes background image unresponsive on small widths so you can manage it by this option. This color will be applicable from width 991px to the smallest size. ", "modern" )
	)
);
vc_add_params( 'vc_row', $row_attr );
vc_add_params( 'vc_row_inner', $row_attr );

/**
 * Override Visual Composer Widgets To Add Custom CSS
*/
$widget_color_options = array(
	array(
		"type" => "colorpicker",
		"holder" => "div",
		"heading" => __("Default Color1",'modern'),
		"param_name" => "clr1"
	),
	array(
		"type" => "colorpicker",
		"holder" => "div",
		"heading" => __("Default Color2",'modern'),
		"param_name" => "clr2"
	),
);
vc_add_params( 'vc_wp_meta', $widget_color_options );
vc_add_params( 'vc_wp_archives', $widget_color_options );
vc_add_params( 'vc_wp_calendar', $widget_color_options );
vc_add_params( 'vc_wp_categories', $widget_color_options );
vc_add_params( 'vc_wp_pages', $widget_color_options );
vc_add_params( 'vc_wp_search', $widget_color_options );
vc_add_params( 'vc_wp_tagcloud', $widget_color_options );
vc_add_params( 'vc_wp_custommenu', $widget_color_options );
vc_add_params( 'vc_wp_posts', $widget_color_options );

/**
 *Add shortcode js_composer
 */
add_action( 'vc_before_init', 'modern_shortcodes_map' );
function modern_shortcodes_map(){
	
$icon_path = plugin_dir_url( __FILE__ ) . 'icons/';
$preview_path = plugin_dir_url( __FILE__ ) . 'images/previews/';
   
/** 
 * Modern Theme Features
*/  
   vc_map( array(
      "name" => __( "Features", "modern" ),
      "base" => "modern_features",
	  "as_parent" => array('only' => 'modern_feature'),
	  "category" => __('Modern Theme','modern'), 
	  "icon"	 => $icon_path . 'Features.png',
      "params" => array(
		   array(
            "type" => "dropdown",
            "holder" => "div",           
            "heading" => __( "Style", "modern" ),
            "param_name" => "style",
			"value" => array(
				'Icon With Square Border' => 'style1',
				'Icon With Circular Border' => 'style2',
				'Icon With Border Shadow' => 'style3',
				'Simple Border Box' => 'style4',
				'Border Box with Number' => 'style5',
				'Dashed Border Box' => 'style6'
			),
			"description" => __("","modern")
           ),
		   array(
            "type" => "textfield",        
            "heading" => __( "Border Thikness", "modern" ),
            "param_name" => "thikness",
			"description" => __("Please enter the value as number(2,3,4).","modern"),
			"dependency"  => array(
				"element" => "style",
				"value" => "style2",
			)
           ),
		   array(
            "type" => "dropdown",       
            "heading" => __( "Columns", "modern" ),
            "param_name" => "select_column",
			"value" => array( '1' => '1', '2' => '2', '3' => '3','4' => '4' ),
			"description" => __("","modern")
           ),
		   array(
            "type" => "textfield",   
            "heading" => __( "Box Radius", "modern" ),
            "param_name" => "radius",
			"description" => __("Please enter the value as number(10px 0px 10px 0px or 10px 0px as you like).","modern"),
			"dependency"  => array(
				"element" => "style",
				"value" => array("style1","style3","style4","style5","style6",),
			)
           ),
		   array(
			"type" => "mt4_preview",  
			"group" => "Preview",
			"heading" => __( "All these styles are arranged in the form as listed in the dropdown.", "modern" ),
			"param_name" => "preview",
			"url" => $preview_path . 'feature.jpg',
		  ),
      ),
	  "js_view" => 'VcColumnView'
   ) );
   
	vc_map( array(
		"name" => __("Feature", "modern"),
		"base" => "modern_feature",
		"content_element" => true,
		"as_child" => array('only' => 'modern_features'),
		"params" => array(
			array(
				"type" => "textfield",
				"heading" => __("Title", "modern"),
				"param_name" => "title"
			),
			array(
				"type" => "textarea",
				"heading" => __("Description", "modern"),
				"param_name" => "desc"
			),
			array(
				"type" => "dropdown",
				"heading" => __("Icon", "modern"),
				"param_name" => "icon",
				"value" => array( 'Fontawesome Icon' => 'font','Image' => 'image' )
			),
			array(
				"type" => "iconpicker",
				"heading" => __("Fontawesome Icon", "modern"),
				"param_name" => "font_icon",
				"dependency" => array(
					 'element' => 'icon',
					 'value' =>'font',
				 )
			),
			array(
				"type" => "attach_image",
				"heading" => __("Upload Image", "modern"),
				"param_name" => "image_icon",
				"dependency" => array(
					 'element' => 'icon',
					 'value' =>'image',
				 )
			),
			array(
				"type" => "colorpicker",
				"heading" => __("Icon Color", "modern"),
				"param_name" => "icon_color",
				"dependency" => array(
					 'element' => 'icon',
					 'value' =>'font',
				 ),
				"description" => __("This color will reflect both icon and border.", "modern")
			),
			array(
				"type" => "dropdown",        
				"group" => "Link",        
				"heading" => __( "Custom Link", "modern" ),
				"param_name" => "custom_link",
				"value"		  => array( "On" => 'on', "Off" => "off" ),
				"std"	=> 'off',
				"description" => __( "Using this you can add link button to the Feature that will redirect to other page.", "modern" )
			),
			array(
				"type" => "textfield",
				"group" => "Link",
				"heading" => __("Link Label",'modern'),
				"param_name" => "link_lbl",
				"dependency" => array(
					 'element' => 'custom_link',
					 'value' =>'on',
				 )
			),
			array(
				"type" => "textfield",
				"group" => "Link",
				"heading" => __("URL",'modern'),
				"param_name" => "url",
				"dependency" => array(
					 'element' => 'custom_link',
					 'value' =>'on',
				 ),
				"description" => __( "It will not work for Overlay Image style.", "modern" )
			),
			array(
            "type" => "colorpicker", 
			"group" => "Link",			
            "heading" => __( "Link Color", "modern" ),
            "param_name" => "link_color",
			"dependency" => array(
					 'element' => 'custom_link',
					 'value' =>'on',
				 ),
           ),
		   array(
            "type" => "colorpicker", 
			"group" => "Link",	
            "heading" => __( "Link Color On Hover", "modern" ),
            "param_name" => "link_hover_color",
			"dependency" => array(
					 'element' => 'custom_link',
					 'value' =>'on',
				 ),
           ),
		   array(
            "type" => "colorpicker",      
            "heading" => __( "Background Color", "modern" ),
            "param_name" => "back_color",
           ),
		   array(
            "type" => "colorpicker",     
            "heading" => __( "Heading Color", "modern" ),
            "param_name" => "heading_color"
           ),
		   array(
            "type" => "colorpicker",     
            "heading" => __( "Font Color", "modern" ),
            "param_name" => "font_color",
			'admin_label' => false,
			"description" => __("","modern")
           ),
		   array(
            "type" => "checkbox",     
            "heading" => __( "Bottom Border", "modern" ),
            "param_name" => "bottom_border",
			"description" => __("Enable Bottom Border","modern")
           ),
		   array(
            "type" => "colorpicker",     
            "heading" => __( "Border Color", "modern" ),
            "param_name" => "border_color",
			"dependency" => array(
				 'element' => 'bottom_border',
				 'value' =>'true',
			 ),
           ),
		)
	) );  
	if ( class_exists( 'WPBakeryShortCodesContainer' ) ) {
		class WPBakeryShortCode_modern_Features extends WPBakeryShortCodesContainer {
		}
	}
	if ( class_exists( 'WPBakeryShortCode' ) ) {
		class WPBakeryShortCode_modern_Feature extends WPBakeryShortCode {
		}
	}
	
/** 
 * Modern Theme Testimonial Sliders
*/  
	$the_query = new WP_Term_Query(array('taxonomy' => 'testi_cat'));
	$cats['All']	= 'all';
	foreach($the_query->get_terms() as $term){
		$cats[$term->name] = $term->slug;
	}
   vc_map( array(
      "name" => __( "Testimonial Slider", "modern" ),
      "base" => "modern_testimonials",
	  "category" => __('Modern Theme','modern'), 
	  "icon"	 => $icon_path . 'Testimonial_Slider.png',
      "params" => array(
		 array(
			"type" => "textfield",
			"heading" => __("Number", "modern"),
			"param_name" => "post_number",
			"description" => __("Please enter the number for testimonials to display.", "modern")
		 ),	
		 array(
				"type" => "dropdown",
				"heading" => __("Category", "modern"),
				"param_name" => "cat",
				"value" => $cats
		 ),
		 array(
				"type" => "dropdown",
				"heading" => __("Orderby", "modern"),
				"param_name" => "orderby",
				"value" => array( 'None' => 'none','ID' => 'id','Title' => 'title','Date' => 'date' ),
				"description" => __("Please select the orderby to arrange the display order of testimonials.", "modern"),
				"std"	=> "none"
		 ),
		 array(
				"type" => "dropdown",
				"heading" => __("Order", "modern"),
				"param_name" => "order",
				"value" => array( 'Descending' => 'DESC','Assending' => 'ASC' ),
				"description" => __("Please select the order to sort testimonials.", "modern"),
				"std"	=> "DESC"
		 ),
		 array(
				"type" => "dropdown",
				"heading" => __("Testimonial Style", "modern"),
				"param_name" => "testi_style",
				"value" => array( 'Style1' => 'style1','Style2' => 'style2','Style3' => 'style3','Style4' => 'style4','Style5' => 'style5','Style6' => 'style6','Style7' => 'style7','Style8' => 'style8','Style9' => 'style9','Style10' => 'style10','Style11' => 'style11','Style12' => 'style12','Style13' => 'style13','Style14' => 'style14','Style15' => 'style15','Style16' => 'style16','Style17' => 'style17','Style18' => 'style18', 'Style19' => 'style19' , 'Style20' => 'style20', 'Style21' => 'style21', 'Style22' => 'style22', 'Style23' => 'style23', 'Style24' => 'style24', 'Style25' => 'style25', 'Style26' => 'style26'  )
		 ),	
         array(
            "type" => "colorpicker",         
            "heading" => __( "Background Color", "modern" ),
            "param_name" => "back_color"
           ),
		   array(
            "type" => "colorpicker",      
            "heading" => __( "Heading Color", "modern" ),
            "param_name" => "name_color"
           ),
		   array(
            "type" => "colorpicker",      
            "heading" => __( "Simple Text Color", "modern" ),
            "param_name" => "font_color"
           ),
		   array(
            "type" => "colorpicker",     
            "heading" => __( "Border Color", "modern" ),
			"description" => __("Border color will be applicable only some sliders they have border.", "modern"),
            "param_name" => "border_color"
           ),
		  array(
				"type" => "dropdown",
				"heading" => __("Column", "modern"),
				"param_name" => "columns",
				"value" => array( '1 Column' => '1','2 Column' => '2' ),
				"std"	=> "1"
		  ),	
		 array(
			"type" => "textfield",
			"heading" => __("Slide To Scroll", "modern"),
			"param_name" => "slide_scroll",
			"description" => __("Please enter the number of slide to scroll on navigation.", "modern"),
			"std"		  => 1,
		 ),
		 array(
			"type" => "checkbox",
			"group" => "Navigation",
			"heading" => __("Dots", "modern"),
			"param_name" => "dots",
			"description" => __("Enable/Disable dots.", "modern")
		 ),
		 array(
            "type" => "colorpicker",  
			"group" => "Navigation",			
            "heading" => __( "Active Dots Color", "modern" ),
            "param_name" => "dots_color",
			"dependency" => array(
				 'element' => 'dots',
				 'value' =>'true',
			 )
          ),
		  array(
            "type" => "colorpicker",  
			"group" => "Navigation",			
            "heading" => __( "Inactive Dots Color", "modern" ),
            "param_name" => "inact_dots_color",
			"dependency" => array(
				 'element' => 'dots',
				 'value' =>'true',
			 )
          ),
		 array(
			"type" => "checkbox",
			"group" => "Navigation",
			"heading" => __("Arrows", "modern"),
			"param_name" => "arrows",
			"description" => __("Enable arrows.", "modern")
		 ),
		 array(
			"type" => "colorpicker",
			"group" => "Navigation",
			"heading" => __("Arrow Background Color", "modern"),
			"param_name" => "arrow_back",
			"dependency" => array(
				 'element' => 'arrows',
				 'value' => 'true',
			 )
		 ),
		 array(
			"type" => "colorpicker",
			"group" => "Navigation",
			"heading" => __("Arrow Icon Color", "modern"),
			"param_name" => "arrow_icon",
			"dependency" => array(
				 'element' => 'arrows',
				 'value' => 'true',
			 )
		 ),
		 array(
			"type" => "colorpicker",
			"group" => "Navigation",
			"heading" => __("Arrow Background Color On Hover", "modern"),
			"param_name" => "arrow_back_hover",
			"dependency" => array(
				 'element' => 'arrows',
				 'value' => 'true',
			 )
		 ),
		 array(
			"type" => "colorpicker",
			"group" => "Navigation",
			"heading" => __("Arrow Icon Color On Hover", "modern"),
			"param_name" => "arrow_icon_hover",
			"dependency" => array(
				 'element' => 'arrows',
				 'value' => 'true',
			 )
		 ),
		 array(
			"type" => "dropdown",
			"heading" => __("Autoplay", "modern"),
			"param_name" => "autoplay",
			"description" => __("Autoplay on or off.", "modern"),
			"value" => array( 'On' => 'on','Off' => 'off' ),
			"std"   => "off"
		 ),
		 array(
			"type" => "textfield",
			"heading" => __("Autoplay Speed", "modern"),
			"param_name" => "speed",
			"description" => __("Speed will be inb miliseconds like 1000 = 1s", "modern"),
			"std"		  => 2000,	
			"dependency" => array(
				 'element' => 'autoplay',
				 'value' =>'on',
			 )
		 ),
		 array(
			"type" => "mt4_preview",  
			"group" => "Preview",
			"heading" => __( "All these styles are arranged in the form as listed in the dropdown.", "modern" ),
			"param_name" => "preview",
			"url" => $preview_path . 'testimonial.jpg',
		  ),
      )
   ) );

/** 
 * Modern Theme Heading Styles
*/  
   vc_map( array(
      "name" => __( "Heading", "modern" ),
      "base" => "modern_heading",
	  "category" => __('Modern Theme','modern'), 
	  "icon"	 => $icon_path . 'Heading.png',
      "params" => array(
         array(
            "type" => "textfield",
            "holder" => "div",           
            "heading" => __( "Heading", "modern" ),
            "param_name" => "heading",
           ),
		   array(
            "type" => "textfield",
			"group" => "Subheading",
			"holder" => "div",	
            "heading" => __( "Subheading", "modern" ),
            "param_name" => "subheading",
           ),
		   array(
            "type" => "dropdown", 
			"group" => "Subheading",			
            "heading" => __( "Subheading Position", "modern" ),
            "param_name" => "position",
			"value"		  => array( 'After' => 'after','Before' => 'before' ),
			"description" => __("subheading Position.","modern")
           ),
		   array(
				"type" => "colorpicker", 
				"group" => "Subheading",	
				"heading" => __( "Subheading Color", "modern" ),
				"param_name" => "sub_color"
		  ),
		   array(
            "type" => "dropdown",       
            "heading" => __( "Heading Tag", "modern" ),
            "param_name" => "html_tag",
			"value"		  => array( 'H1' => 'h1','H2' => 'h2','H3' => 'h3','H4' => 'h4','H5' => 'h5','H6' => 'h6' ),
			"std"		  => "h2",
			"description" => __("Select tag for heading.","modern")
           ),
		    array(
				"type" => "dropdown", 
				"group" => "Design Options",	
				"heading" => __( "Heading Color Style", "modern" ),
				"param_name" => "color_style",
				"value"		  => array( "Solid" => 'solid', "Gradient" => "gradient" ),
				'std'         => 'solid',
				"description" => __("","modern")
			 ),
			 array(
				"type" => "colorpicker",
				"group" => "Design Options",	
				"heading" => __( "Font Color", "modern" ),
				"param_name" => "color",
				"dependency" => array(
					 'element' => 'color_style',
					 'value' =>'solid',
				 ),
			  ),
			  array(
				"type" => "colorpicker",   
				"group" => "Design Options",	
				"heading" => __( "Gradient Color 1", "modern" ),
				"param_name" => "grad_color1",
				"dependency" => array(
					 'element' => 'color_style',
					 'value' =>'gradient',
				 ),
				'admin_label' => false,
				"description" => __("","modern")
			  ),
			  array(
				"type" => "colorpicker",
				"group" => "Design Options",	
				"heading" => __( "Gradient Color 2", "modern" ),
				"param_name" => "grad_color2",
				"dependency" => array(
					 'element' => 'color_style',
					 'value' =>'gradient',
				 ),
				'admin_label' => false,
				"description" => __("","modern")
			  ),
			  array(
				"type" => "textfield",
				"group" => "Design Options",
				"class" => "",
				"heading" => __("Percent One",'modern'),
				"param_name" => "percent1",
				"dependency" => array(
					 'element' => 'color_style',
					 'value' =>'gradient',
				 ),
				"value" => __("",'modern'),
				"description" => __("Please enter percentage value here(Ex: 20,30,100,do not add % sign after the value).",'modern')
			 ),
			 array(
				"type" => "textfield",
				"group" => "Design Options",
				"class" => "",
				"heading" => __("Percent Two",'modern'),
				"param_name" => "percent2",
				"dependency" => array(
					 'element' => 'color_style',
					 'value' =>'gradient',
				 ),
				"value" => __("",'modern'),
				"description" => __("Please enter percentage value here(Ex: 20,30,100,do not add % sign after the value).",'modern')
			 ),
			 array(
				"type" => "dropdown",   
				"group" => "Design Options",				
				"heading" => __( "Gradient Type", "modern" ),
				"param_name" => "gradient_type",
				'admin_label' => false,
				"dependency" => array(
					 'element' => 'color_style',
					 'value' =>'gradient',
				 ),
				"value"		  => array( "Vertical" => 'vertical', "Horizontal" => "horizontal", "Diagonal Up/Diagonal Down" => "diago_up_down" ),
			 ),
			 array(
				"type" => "textfield",
				"group" => "Design Options",
				"class" => "",
				"heading" => __("Degree",'modern'),
				"param_name" => "degree",
				"dependency" => array(
					 'element' => 'gradient_type',
					 'value' =>'diago_up_down',
				 ),
				"value" => __("",'modern'),
				"description" => __("Please enter the degree of angle, Ex: 20,30,45(Do not add any suffix).Both +ve and -ve numbers are acceptable here.",'modern')
			 ),
			 
		   array(
            "type" => "dropdown",
			"group" => "Design Options",	
            "heading" => __( "Color Apply On", "modern" ),
            "param_name" => "apply_on",
			'admin_label' => false,
			"value"		  => array( "Full Heading" => 'full', "First Word" => "first", "Last Word" => "last" ),
			'std'         => 'bottom',
			"description" => __("","modern")
          ),
		  array(
				"type" => "colorpicker",
				"group" => "Design Options",	
				"heading" => __( "Font Base Color", "modern" ),
				"param_name" => "base_color",
				"dependency" => array(
					 'element' => 'apply_on',
					 'value' => array('first','last')
				 ),
				 "description" => __("It will be base color, if you are applying font color on first or last word.","modern")
			  ),
		  array(
            "type" => "checkbox",
			"group" => "Design Options",
            "heading" => __( "Vertically Center", "modern" ),
            "param_name" => "vert_center",
			"description" => __("Vertically center align your heading according to the section.","modern")
          ),
		   array(
            "type" => "textfield", 
			"group" => "Design Options",	
            "heading" => __( "Heading Font Size", "modern" ),
            "param_name" => "size",
			"description" => __("Please enter number if you need custom size (Ex: 20,30). This size will be in Modern automatically.","modern")
           ),
		   array(
            "type" => "dropdown", 
			"group" => "Design Options",
            "heading" => __( "Heading Font Weight", "modern" ),
            "param_name" => "weight",
			"value"		  => array( '100' => '100','200' => '200','300' => '300','400' => '400','500' => '500','600' => '600','700' => '700','800' => '800','900' => '900' ),
			"std"		  => "400",
			"description" => __("","modern")
           ),
		   array(
            "type" => "textfield",
			"group" => "Design Options",		
            "heading" => __( "Heading Line Height", "modern" ),
            "param_name" => "line_height",
			"description" => __("Please enter number if you need custom line height. ","modern")
           ),
		   array(
            "type" => "textfield",  
			"group" => "Design Options",
            "heading" => __( "Heading Letter Spacing", "modern" ),
            "param_name" => "spacing",
			'admin_label' => false,
			"description" => __("Please enter number if you need custom letter spacing(Ex: 2,5).This space will be in Modern automatically.","modern")
           ),
		   array(
            "type" => "dropdown",   
			"group" => "Design Options",			
            "heading" => __( "Heading Text Transformation", "modern" ),
            "param_name" => "transformation",
			"value"		  => array( 'None' => 'none', 'Uppercase' => 'uppercase', 'Lowercase' => 'lowercase', 'Capitalize' => 'capitalize'),
           ),
		   array(
            "type" => "dropdown",
			"group" => "Design Options",	
            "heading" => __( "Heading Alignment", "modern" ),
            "param_name" => "alignment",
			'admin_label' => false,
			"value"		  => array( 'Left' => 'left', 'Right' => 'right', 'Center' => 'center'),
           ),
		   array(
            "type" => "dropdown",
			"group" => "Design Options",	
            "heading" => __( "Heading Divider", "modern" ),
            "param_name" => "border",
			'admin_label' => false,
			"value"		  => array( 'None' => 'none', 'Left' => 'left', 'Right' => 'right', 'Bottom' => 'bottom', 'Horizontal Right' => 'h_right','Horizontal Left' => 'h_left','Horizontal Left Right' => 'h_left_right'),
			'std'         => 'bottom',
           ),
		   array(
            "type" => "textfield",
			"group" => "Design Options",	
            "heading" => __( "Divider Width", "modern" ),
            "param_name" => "border_length",
			"value"		 => 15,
			'admin_label' => false,
			"description" => __("Please enter length of Divider(Ex:5,10,15). Entered number will be in percentage(%) by default.This length will be applicable only for Divider bottom.","modern"),
			"dependency" => array(
				"element" => "border",
				"value" => array('left','right','bottom'),
			)
           ),
		   array(
            "type" => "textfield", 
			"group" => "Design Options",	
            "heading" => __( "Divider Height", "modern" ),
            "param_name" => "border_width",
			"value"		 => 1,
			"description" => __("Please enter number if you need custom width (Ex: 2,3). This size will be in Modern automatically.","modern"),
			"dependency" => array(
				"element" => "border",
				"value" => array('left','right','bottom','h_right','h_left','h_left_right'),
			)
           ),
		   array(
            "type" => "colorpicker",
			"group" => "Design Options",	
            "heading" => __( "Divider Color", "modern" ),
            "param_name" => "border_color",
			"dependency" => array(
				"element" => "border",
				"value" => array('left','right','bottom','h_right','h_left','h_left_right'),
			)
           ),
		array(
			"type" => "dropdown", 
			"group" => "Background",					
			"heading" => __( "Heading Background", "modern" ),
			"param_name" => "head_back",
			"value"		  => array( "Color" => 'color', "Image" => "image" ),
			"std"	=> 'color',
		 ), 
		  array(
            "type" => "attach_image", 
			"group" => "Background",	
            "heading" => __( "Backgrund Image", "modern" ),
            "param_name" => "back_img",
			"description" => __("It will show behind the heading but not cover whole heading. Whereas it will cover just small part.","modern"),
			"dependency" => array(
				 'element' => 'head_back',
				 'value' =>'image',
			 ),
         ),
		 array(
            "type" => "dropdown",    
			"group" => "Background",
            "heading" => __( "Image Alginment", "modern" ),
            "param_name" => "img_align",
			"value"		  => array( "Left" => 'left center', "Right" => "right center", "Center" => "center center" ),
			'std'         => 'center center',
			"dependency" => array(
				 'element' => 'head_back',
				 'value' =>'image',
			 ),
         ),
		 array(
			"type" => "dropdown", 
			"group" => "Border",					
			"heading" => __( "Heading Border", "modern" ),
			"param_name" => "head_border",
			"value"		  => array( "On" => 'on', "Off" => "off" ),
			"std"	=> 'off',
		 ), 
		 array(
			"type" => "dropdown", 
			"group" => "Border",					
			"heading" => __( "Border Style", "modern" ),
			"param_name" => "border_style",
			"value"		  => array( "Solid" => 'solid', "Dashed" => "dashed", "Dotted" => "dotted", "Double" => "double", "Groove" => "groove", "Inset" => "inset", "Outset" => "outset" ),
			"std"	=> 'solid',
			"dependency" => array(
				 'element' => 'head_border',
				 'value' =>'on',
			 ),
		 ),
		 array(
			"type" => "textfield",
			"group" => "Border",
			"heading" => __("Border Width",'modern'),
			"param_name" => "head_border_width",
			"dependency" => array(
				 'element' => 'head_border',
				 'value' =>'on',
			 ),
			"description" => __("Don't add suffix like px.",'modern')
		 ),
		 array(
			"type" => "colorpicker",
			"group" => "Border",
			"heading" => __("Border Color",'modern'),
			"param_name" => "head_border_color",
			"dependency" => array(
				 'element' => 'head_border',
				 'value' =>'on',
			 ),
		 ),
		 array(
			"type" => "textfield",
			"group" => "Border",
			"heading" => __("Border Radius",'modern'),
			"param_name" => "border_radius",
			"dependency" => array(
				 'element' => 'head_border',
				 'value' =>'on',
			 ),
			"value" => __("0px 0px 0px 0px",'modern'),
			"description" => __("You can change each of the number individually like 5px 10px 5px 10px. Please don't add comma(,) between the values, always keep empty space in between them.",'modern')
		 ),
		 array(
			"type" => "textfield",
			"group" => "Design Options",
			"heading" => __("Custom Padding",'modern'),
			"param_name" => "padding",
			"value" => __("0px 0px 0px 0px",'modern'),
			"description" => __("You can change each of the number individually like 5px 10px 5px 10px. Please don't add comma(,) between the values, always keep empty space in between them. Custom padding will only work when you use background color.",'modern'),
		 ),
		 array(
			"type" => "dropdown",  
			"group" => "Background",
			"heading" => __( "Background Color Style", "modern" ),
			"param_name" => "back_color_style",
			"value"		  => array( "None" => 'none', "Solid" => 'solid', "Gradient" => "gradient" ),
			'std'         => 'none',
			"dependency" => array(
				 'element' => 'head_back',
				 'value' =>'color',
			 ),
		 ),
		 array(
			"type" => "colorpicker",  
			"group" => "Background",		
			"heading" => __( "Background Color", "modern" ),
			"param_name" => "back_color",
			"dependency" => array(
				 'element' => 'back_color_style',
				 'value' =>'solid',
			 ),
		  ),
		  array(
			"type" => "colorpicker",
			"group" => "Background",	
			"heading" => __( "Gradient Color 1", "modern" ),
			"param_name" => "back_color1",
			"dependency" => array(
				 'element' => 'back_color_style',
				 'value' =>'gradient',
			 ),
		  ),
		  array(
			"type" => "colorpicker",
			"group" => "Background",	
			"heading" => __( "Gradient Color 2", "modern" ),
			"param_name" => "back_color2",
			"dependency" => array(
				 'element' => 'back_color_style',
				 'value' =>'gradient',
			 ),
		  ),
		  array(
			"type" => "textfield",
			"group" => "Background",	
			"heading" => __("Percent One",'modern'),
			"param_name" => "back_percent1",
			"dependency" => array(
				 'element' => 'back_color_style',
				 'value' =>'gradient',
			 ),
			"description" => __("Please enter percentage value here(Ex: 20,30,100,do not add % sign after the value).",'modern')
		 ),
		 array(
			"type" => "textfield",
			"group" => "Background",
			"heading" => __("Percent Two",'modern'),
			"param_name" => "back_percent2",
			"dependency" => array(
				 'element' => 'back_color_style',
				 'value' =>'gradient',
			 ),
			"description" => __("Please enter percentage value here(Ex: 20,30,100,do not add % sign after the value).",'modern')
		 ),
		 array(
			"type" => "dropdown",   
			"group" => "Background",					
			"heading" => __( "Gradient Type", "modern" ),
			"param_name" => "back_gradient_type",
			"dependency" => array(
				 'element' => 'back_color_style',
				 'value' =>'gradient',
			 ),
			"value"		  => array( "Vertical" => 'vertical', "Horizontal" => "horizontal", "Diagonal Up/Diagonal Down" => "diago_up_down" ),
		 ),
		 array(
			"type" => "textfield",
			"group" => "Background",
			"heading" => __("Degree",'modern'),
			"param_name" => "back_grad_degree",
			"dependency" => array(
				 'element' => 'back_gradient_type',
				 'value' =>'diago_up_down',
			 ),
			"description" => __("Please enter the degree of angle, Ex: 20,30,45(Do not add any suffix).Both +ve and -ve numbers are acceptable here.",'modern')
		 ),
		 array(
		  'type' => 'checkbox',
		  "group" => "Background",
		  'heading' => "Box Shadow",
		  'param_name' => 'heading_shadow',
		  'description' => __( "Enable box shadow.", "modern" )
		),
		array(
		  "type" => "textfield",
		  "group" => "Background",
		  "heading" => __("Shadow Options",'modern'),
		  "param_name" => "shadow_options",
		  "value" => __("0px 4px 27px 0px #1917177d",'modern'),
		  "description" => __("You can change default values according to your need.",'modern'),
		  "dependency" => array(
			 'element' => 'heading_shadow',
			 'value' => 'true',
		 ),
		),
		array(
			"type" => "mt4_preview",  
			"group" => "Preview",
			"heading" => __( "All these designs can be created using Heading shortcode.", "modern" ),
			"param_name" => "preview",
			"url" => $preview_path . 'heading.jpg',
		),
      )
   ) );

/** 
 * Modern Theme Buttons
*/
   	vc_map(
		array(
			"name" => __("Button",'modern'),
			"base" => "modern_buttons",
			"category" => __('Modern Theme','modern'), 
			"icon"	 => $icon_path . 'Button.png',
			"params" => array(
				array(
					"type" => "textfield",
					"holder" => "div",
					"class" => "",
					"heading" => __("Button Label",'modern'),
					"param_name" => "btn_label",
					"value" => __("Click Here",'modern'),
				),
				array(
					"type" => "textfield",
					"class" => "",
					"heading" => __("Button Link",'modern'),
					"param_name" => "btn_link",
					"value" => __("#",'modern'),
					"description" => __("Please enter link here.",'modern')
				),
				array(
					"type" => "dropdown",
					"class" => "",
					"heading" => __("New Tab",'modern'),
					"param_name" => "btn_new_tab",
					"value" => array( "On" => 'on', "Off" => "off" ),
					'std'         => 'off',
					"description" => __("Open link in new Tab",'modern')
				),
				
				//Design Tab Start
				array(
					"type" => "textfield",
					"group" => "Design Options",
					"heading" => __("Font Size",'modern'),
					"param_name" => "font_size",
				 	"description" => __("Don't add suffix like px.",'modern')
				 ),
				 array(
					"type" => "textfield",
					"group" => "Design Options",
					"heading" => __("Line Height",'modern'),
					"param_name" => "line_height",
				 	"description" => __("Don't add suffix like px.",'modern')
				 ),
				 array(
					"type" => "dropdown",        
					"group" => "Design Options",
					"heading" => __( "Font Weight", "modern" ),
					"param_name" => "weight",
					"value"		  => array( '100' => '100','200' => '200','300' => '300','400' => '400','500' => '500','600' => '600','700' => '700','800' => '800','900' => '900' ),
					"std"		  => "400"
				  ),
				array(
					"type" => "dropdown",
					"group" => "Design Options",					
					"heading" => __( "Font Style", "modern" ),
					"param_name" => "transformation",
					"value"		  => array( 'Uppercase' => 'uppercase', 'Lowercase' => 'lowercase', 'Capitalize' => 'capitalize'),
					"std" 		  => "capitalize",	
					"description" => __("","modern")
				 ),
				 array(
					"type" => "colorpicker",
					"group" => "Design Options",	
					"heading" => __( "Font Color", "modern" ),
					"param_name" => "text_color",
					"description" => __("Button text color.","modern")
				  ),
			    array(
					"type" => "textfield",   
					"group" => "Design Options",
					"heading" => __( "Padding", "modern" ),
					"param_name" => "padding",
					"value" => __("",'modern'),
				 	"description" => __("You can change each of the number individually like 5px 10px 5px 10px. Please don't add comma(,) between the values, always keep empty space in between them. Using this you can manage your button size.",'modern')
				 ),
				 array(
					"type" => "dropdown",  
					"group" => "Design Options",
					"heading" => __( "Color Style", "modern" ),
					"param_name" => "color_style",
					"value"		  => array( "Solid" => 'solid', "Gradient" => "gradient" ),
					'std'         => 'solid',
				 ),
				 array(
					"type" => "colorpicker",  
					"group" => "Design Options",		
					"heading" => __( "Background Color", "modern" ),
					"param_name" => "back_color",
					"dependency" => array(
						 'element' => 'color_style',
						 'value' =>'solid',
					 ),
					"description" => __("","modern")
				  ),
				  
				  array(
					"type" => "colorpicker",
					"group" => "Design Options",	
					"heading" => __( "Gradient Color 1", "modern" ),
					"param_name" => "grad_color1",
					"dependency" => array(
						 'element' => 'color_style',
						 'value' =>'gradient',
					 ),
					"description" => __("","modern")
				  ),
				  array(
					"type" => "colorpicker",
					"group" => "Design Options",	
					"heading" => __( "Gradient Color 2", "modern" ),
					"param_name" => "grad_color2",
					"dependency" => array(
						 'element' => 'color_style',
						 'value' =>'gradient',
					 ),
				  ),
				  array(
					"type" => "textfield",
					"group" => "Design Options",	
					"heading" => __("Percent One",'modern'),
					"param_name" => "percent1",
					"dependency" => array(
						 'element' => 'color_style',
						 'value' =>'gradient',
					 ),
					"description" => __("Please enter percentage value here(Ex: 20,30,100,do not add % sign after the value).",'modern')
				 ),
				 array(
					"type" => "textfield",
					"group" => "Design Options",
					"heading" => __("Percent Two",'modern'),
					"param_name" => "percent2",
					"dependency" => array(
						 'element' => 'color_style',
						 'value' =>'gradient',
					 ),
				 	"description" => __("Please enter percentage value here(Ex: 20,30,100,do not add % sign after the value).",'modern')
				 ),
				 array(
					"type" => "dropdown",   
					"group" => "Design Options",					
					"heading" => __( "Gradient Type", "modern" ),
					"param_name" => "gradient_type",
					"dependency" => array(
						 'element' => 'color_style',
						 'value' =>'gradient',
					 ),
					"value"		  => array( "Vertical" => 'vertical', "Horizontal" => "horizontal", "Diagonal Up/Diagonal Down" => "diago_up_down" ),
				 ),
				 array(
					"type" => "textfield",
					"group" => "Design Options",
					"heading" => __("Degree",'modern'),
					"param_name" => "degree",
					"dependency" => array(
						 'element' => 'gradient_type',
						 'value' =>'diago_up_down',
					 ),
				 	"description" => __("Please enter the degree of angle, Ex: 20,30,45(Do not add any suffix).Both +ve and -ve numbers are acceptable here.",'modern')
				 ),
				 array(
					"type" => "dropdown", 
					"group" => "Design Options",					
					"heading" => __( "Border", "modern" ),
					"param_name" => "border",
					"value"		  => array( "On" => 'on', "Off" => "off" ),
					"std"	=> 'off',
				 ), 
				 array(
					"type" => "dropdown", 
					"group" => "Design Options",					
					"heading" => __( "Border Style", "modern" ),
					"param_name" => "border_style",
					"value"		  => array( "Solid" => 'solid', "Dashed" => "dashed", "Dotted" => "dotted", "Double" => "double", "Groove" => "groove", "Inset" => "inset", "Outset" => "outset" ),
					"std"	=> 'solid',
					"dependency" => array(
						 'element' => 'border',
						 'value' =>'on',
					 ),
				 ),
				 array(
					"type" => "textfield",
					"group" => "Design Options",
					"heading" => __("Border Width",'modern'),
					"param_name" => "border_width",
					"dependency" => array(
						 'element' => 'border',
						 'value' =>'on',
					 ),
				 	"description" => __("Don't add suffix like px.",'modern')
				 ),
				 array(
					"type" => "colorpicker",
					"group" => "Design Options",
					"heading" => __("Border Color",'modern'),
					"param_name" => "border_color",
					"dependency" => array(
						 'element' => 'border',
						 'value' =>'on',
					 ),
				 ),
				array(
					"type" => "textfield",
					"group" => "Design Options",
					"heading" => __("Border Radius",'modern'),
					"param_name" => "border_radius",
					"dependency" => array(
						 'element' => 'border',
						 'value' =>'on',
					 ),
					"value" => __("0px 0px 0px 0px",'modern'),
				 	"description" => __("You can change each of the number individually like 5px 10px 5px 10px. Please don't add comma(,) between the values, always keep empty space in between them.",'modern')
				 ),
				 array(
					"type" => "dropdown",
					"group" => "Design Options",	
					"heading" => __( "Hover", "modern" ),
					"param_name" => "btn_hover",
					"value"		  => array( "On" => 'on', "Off" => "off" ),
					"std"	=> 'off',
				 ),
				 array(
					"type" => "colorpicker",
					"group" => "Design Options",
					"heading" => __("Hover Background",'modern'),
					"param_name" => "hb_color",
					"dependency" => array(
						 'element' => 'btn_hover',
						 'value' =>'on',
					 )
				 ),
				 array(
					"type" => "colorpicker",
					"group" => "Design Options",
					"heading" => __("Hover Text Color",'modern'),
					"param_name" => "ht_color",
					"dependency" => array(
						 'element' => 'btn_hover',
						 'value' =>'on',
					 )
				 ),
				 array(
					"type" => "colorpicker",
					"group" => "Design Options",
					"heading" => __("Hover Border Color",'modern'),
					"param_name" => "h_border_color",
					"dependency" => array(
						 'element' => 'btn_hover',
						 'value' =>'on',
					 )
				 ),
				 array(
					"type" => "checkbox", 
					"group" => "Design Options",	
					"heading" => __( "Shadow", "modern" ),
					"param_name" => "btn_shadow",
				 ),
				 array(
					"type" => "textfield", 
					"group" => "Design Options",	
					"heading" => __( "Shadow Options", "modern" ),
					"param_name" => "shadow_options",
					"value" => __("0px 4px 27px 0px #1917177d",'modern'),
					"description" => __("You can change default values according to your need.",'modern'),
					"dependency" => array(
						 'element' => 'btn_shadow',
						 'value' =>'true',
					 )
				 ),
				 array(
					"type" => "checkbox", 
					"group" => "Design Options",	
					"heading" => __( "Margin", "modern" ),
					"param_name" => "margin",
				 ),
				 array(
					"type" => "iconpicker", 
					"group" => "Icon",	
					"heading" => __( "Select Icon", "modern" ),
					"param_name" => "icon",
				 ),
				 array(
					"type" => "dropdown", 
					"group" => "Icon",	
					"heading" => __( "Icon Alginment", "modern" ),
					"param_name" => "icon_align",
					"value" => array("Left" => "left", "Right" => "right"),
				 ),
				 array(
					"type" => "colorpicker", 
					"group" => "Icon",	
					"heading" => __( "Icon Color", "modern" ),
					"param_name" => "icon_color",
				 ),
				 array(
					"type" => "colorpicker", 
					"group" => "Icon",	
					"heading" => __( "Icon Hover Color", "modern" ),
					"param_name" => "icon_hover_color",
				 ),
				 array(
					"type" => "checkbox", 
					"group" => "Scroll Down",	
					"heading" => __( "Enable", "modern" ),
					"param_name" => "scroll",
				 ),
				 array(
					"type" => "textfield", 
					"group" => "Scroll Down",	
					"heading" => __( "ID", "modern" ),
					"description" => __( "Enter the ID which you have entered for the Section where to scroll.", "modern" ),
					"param_name" => "scroll_id",
					"dependency" => array(
						 'element' => 'scroll',
						 'value' =>'true',
					 )
				 ),
				 array(
					"type" => "mt4_preview",  
					"group" => "Preview",
					"heading" => __( "All these designs can be created using Button shortcode.", "modern" ),
					"param_name" => "preview",
					"url" => $preview_path . 'button.jpg',
				),
			) 
		) 
	);

/** 
 * Modern Theme Services
*/
   	vc_map(
		array(
			"name" => __("Service",'modern'),
			"base" => "modern_service",
			"class" => "",
			"category" => __('Modern Theme','modern'), 
			"icon"	 => $icon_path . 'Service.png',
			"params" => array(
			    array(
					"type" => "textfield",
					"holder" => "div",
					"heading" => __("Service Name",'modern'),
					"param_name" => "name"
				),
				array(
					"type" => "textarea",
					"heading" => __("Description",'modern'),
					"param_name" => "desc"
				),
				array(
					"type" => "dropdown",       
					"heading" => __( "Picture", "modern" ),
					"param_name" => "picture",
					"value"		  => array( "Image" => 'image', "Icon" => "icon" ),
					"std"	=> 'icon'
				),
				array(
					"type" => "attach_image",      
					"heading" => __( "Image", "modern" ),
					"param_name" => "pic_image",
					"description" => __("Upload any valid image type."),
					"dependency" => array(
						 'element' => 'picture',
						 'value' =>'image',
					 )
				),
				array(
					"type" => "dropdown",
					"holder" => "div",					
					"heading" => __( "Image Style", "modern" ),
					"param_name" => "img_style",
					"value"		  => array( "None" => "none", "Rounded" => "rounded", "Circular" => "circular", "Overlay" => "overlay" ),
					"std"	=> 'none',
					"dependency" => array(
						 'element' => 'picture',
						 'value' =>'image',
					 )
				),
				array(
					"type" => "dropdown",      
					"heading" => __( "Overlay Style", "modern" ),
					"param_name" => "over_style",
					"value"		  => array( "Style1" => 'style1', "Style2" => "style2" ),
					"std"	=> 'style1',
					"dependency" => array(
						 'element' => 'img_style',
						 'value' =>'overlay',
					 )
				),
				array(
					"type" => "iconpicker",      
					"heading" => __( "Icon", "modern" ),
					"param_name" => "pic_icon",
					"description" => __('Please add Fontawesome icon class here(Ex:fa fa-car). <a href="https://fontawesome.com/v4.7.0/icons/">'.__('Get Icon','modern').'</a>'),
					"dependency" => array(
						 'element' => 'picture',
						 'value' =>'icon',
					 )
				),
				array(
					"type" => "colorpicker",   
					"heading" => __( "Icon Color", "modern" ),
					"param_name" => "icon_color",
					"dependency" => array(
						 'element' => 'picture',
						 'value'   => 'icon',
					 )
				),
				array(
					"type" => "dropdown",       
					"heading" => __( "Divider", "modern" ),
					"param_name" => "divider",
					"value"		  => array( "On" => 'on', "Off" => "off" ),
					"std"	=> 'off'
				),
				array(
					"type" => "dropdown",      
					"heading" => __( "Divider Style", "modern" ),
					"param_name" => "divider_style",
					"value"		  => array( "Style1" => 'style1', "Style2" => "style2" ),
					"dependency" => array(
						 'element' => 'divider',
						 'value' =>'on',
					 )
				),
				array(
					"type" => "dropdown",        
					"heading" => __( "Divider Place", "modern" ),
					"param_name" => "divider_place",
					"value"		  => array( "Above Heading" => 'above_head', "Below Heading" => "below_head" ),
					"dependency" => array(
						 'element' => 'divider',
						 'value' =>'on',
					 )
				),
				array(
					"type" => "textfield",       
					"heading" => __( "Divider Width", "modern" ),
					"param_name" => "divider_width",
					"value" => "10%",
					"dependency" => array(
						 'element' => 'divider',
						 'value'   => 'on',
					 )
				),
				array(
					"type" => "textfield",       
					"heading" => __( "Divider Height", "modern" ),
					"param_name" => "divider_height",
					"value" => "1px",
					"dependency" => array(
						 'element' => 'divider',
						 'value'   => 'on',
					 )
				),
				array(
					"type" => "colorpicker",   
					"heading" => __( "Divider Color", "modern" ),
					"param_name" => "divider_color",
					"dependency" => array(
						 'element' => 'divider',
						 'value'   => 'on',
					 )
				),
				array(
					"type" => "dropdown",        
					"heading" => __( "Custom Link", "modern" ),
					"param_name" => "custom_link",
					"value"		  => array( "On" => 'on', "Off" => "off" ),
					"std"	=> 'off',
					"description" => __( "Using this you can add link button to the service that will redirect to other page.", "modern" )
				),
				array(
					"type" => "textfield",
					"heading" => __("Link Label",'modern'),
					"param_name" => "link_lbl",
					"dependency" => array(
						 'element' => 'custom_link',
						 'value' =>'on',
					 )
				),
				array(
					"type" => "textfield",
					"heading" => __("URL",'modern'),
					"param_name" => "url",
					"dependency" => array(
						 'element' => 'custom_link',
						 'value' =>'on',
					 ),
					"description" => __( "It will not work for Overlay Image style.", "modern" )
				),
				array(
					"type" => "colorpicker",
					"heading" => __("Link Color",'modern'),
					"param_name" => "link_color",
					"dependency" => array(
						 'element' => 'custom_link',
						 'value' =>'on',
					 )
				),
				array(
					"type" => "colorpicker",
					"heading" => __("Link Color On Hover",'modern'),
					"param_name" => "link_hover_color",
					"dependency" => array(
						 'element' => 'custom_link',
						 'value' =>'on',
					 )
				),
				array(
					"type" => "checkbox",
					"group" => "Border",
					"heading" => __("Box Border",'modern'),
					"param_name" => "box_border"
				),
				array(
					"type" => "dropdown", 
					"group" => "Border",					
					"heading" => __( "Box Border Style", "modern" ),
					"param_name" => "box_border_style",
					"value"		  => array( "Solid" => 'solid', "Dashed" => "dashed", "Dotted" => "dotted", "Double" => "double", "Groove" => "groove", "Inset" => "inset", "Outset" => "outset" ),
					"std"	=> 'solid',
					"dependency" => array(
						 'element' => 'box_border',
						 'value' =>'true',
					 ),
				),
				array(
					"type" => "textfield",
					"group" => "Border",
					"heading" => __("Border Width",'modern'),
					"param_name" => "border_width",
					"value"		 => '1',
					"dependency" => array(
						 'element' => 'box_border',
						 'value' =>'true',
					 ),
					"description" => __("Please enter the value. Value must be in px but don't add px after the value.",'modern')
				),
				array(
					"type" => "textfield",
					"group" => "Border",
					"heading" => __("Border Radius",'modern'),
					"param_name" => "border_radius",
					"dependency" => array(
						 'element' => 'box_border',
						 'value' =>'true',
					 ),
					"value" => __("20px 20px 20px 20px",'modern'),
				 	"description" => __("You can change each of the number individually like 5px 10px 5px 10px. Please don't add comma(,) between the values, always keep empty space in between them.",'modern')
				),
				array(
					"type" => "colorpicker",
					"group" => "Border",
					"heading" => __("Border Color",'modern'),
					"param_name" => "border_color",
					"dependency" => array(
						 'element' => 'box_border',
						 'value' =>'true',
					 )
				),
				array(
				  "type" => "textfield",
				  "group" => "Border",
				  "heading" => __("Shadow Options",'modern'),
				  "param_name" => "shadow_options",
				  "value" => __("0px 4px 27px 0px #1917177d",'modern'),
				  "description" => __("You can change default values according to your need.",'modern'),
				),
				array(
					"type" => "checkbox",
					"group" => "Border",
					"heading" => __("Icon/Image Border",'modern'),
					"param_name" => "ici_border"
				),
				array(
					"type" => "dropdown", 
					"group" => "Border",					
					"heading" => __( "Icon/Image Border Style", "modern" ),
					"param_name" => "ici_border_style",
					"value"		  => array( "Solid" => 'solid', "Dashed" => "dashed", "Dotted" => "dotted", "Double" => "double", "Groove" => "groove", "Inset" => "inset", "Outset" => "outset" ),
					"std"	=> 'solid',
					"dependency" => array(
						 'element' => 'ici_border',
						 'value' =>'true',
					 ),
				),
				array(
					"type" => "textfield",
					"group" => "Border",
					"heading" => __("Border Width",'modern'),
					"param_name" => "ici_border_width",
					"value"		 => '1',
					"dependency" => array(
						 'element' => 'ici_border',
						 'value' =>'true',
					 ),
					"description" => __("Please enter the value. Your value will automatically calculated in modern so don't add px after the value.",'modern')
				),
				array(
					"type" => "textfield",
					"group" => "Border",
					"heading" => __("Border Radius",'modern'),
					"param_name" => "ici_border_radius",
					"dependency" => array(
						 'element' => 'ici_border',
						 'value' =>'true',
					 ),
					"value" => __("20px 20px 20px 20px",'modern'),
				 	"description" => __("You can change each of the number individually like 5px 10px 5px 10px. Please don't add comma(,) between the values, always keep empty space in between them.",'modern')
				),
				array(
					"type" => "colorpicker",
					"group" => "Border",
					"heading" => __("Border Color",'modern'),
					"param_name" => "ici_border_color",
					"dependency" => array(
						 'element' => 'ici_border',
						 'value' =>'true',
					 )
				),
				array(
					"type" => "colorpicker",
					"heading" => __("Box Background Color",'modern'),
					"param_name" => "box_color",
				),
				array(
					"type" => "colorpicker",
					"holder" => "div",
					"heading" => __("Heading Color",'modern'),
					"param_name" => "head_color",
				),
				array(
					"type" => "colorpicker",
					"heading" => __("Text Color",'modern'),
					"param_name" => "text_color",
				),
				array(
					"type" => "checkbox",
					"group" => "Hover Effect",
					"heading" => __("Enable",'modern'),
					"param_name" => "hover_switch",
				),
				array(
					"type" => "colorpicker",
					"group" => "Hover Effect",
					"heading" => __("Box Background Color",'modern'),
					"param_name" => "ho_bak_clr",
					"dependency" => array( 'element' => 'hover_switch', 'value' =>'true' )
				),
				array(
					"type" => "colorpicker",
					"group" => "Hover Effect",
					"heading" => __("Box Border Color",'modern'),
					"param_name" => "ho_bb_clr",
					"dependency" => array( 'element' => 'hover_switch', 'value' =>'true' )
				),
				array(
					"type" => "colorpicker",
					"group" => "Hover Effect",
					"heading" => __("Heading Color",'modern'),
					"param_name" => "ho_head_clr",
					"dependency" => array( 'element' => 'hover_switch', 'value' =>'true' )
				),
				array(
					"type" => "colorpicker",
					"group" => "Hover Effect",
					"heading" => __("Text Color",'modern'),
					"param_name" => "ho_txt_clr",
					"dependency" => array( 'element' => 'hover_switch', 'value' =>'true' )
				),
				array(
					"type" => "colorpicker",
					"group" => "Hover Effect",
					"heading" => __("Divider Color",'modern'),
					"param_name" => "ho_divider_clr",
					"dependency" => array( 'element' => 'hover_switch', 'value' =>'true' )
				),
				array(
					"type" => "colorpicker",
					"group" => "Hover Effect",
					"heading" => __("Icon Color",'modern'),
					"param_name" => "ho_icon_clr",
					"dependency" => array( 'element' => 'hover_switch', 'value' =>'true' )
				),
				array(
					"type" => "colorpicker",
					"group" => "Hover Effect",
					"heading" => __("Icon Border Color",'modern'),
					"param_name" => "ho_icb_clr",
					"dependency" => array( 'element' => 'hover_switch', 'value' =>'true' )
				),
				array(
					"type" => "dropdown",
					"group" => "Alginment",
					"heading" => __("Content Alginment",'modern'),
					"param_name" => "alignment",
					"value" => array( "Left" => "text-left", "Right" => "text-right", "Center" => "text-center" ),
					"std" => "text-center"
				),
				array(
					"type" => "mt4_preview",  
					"group" => "Preview",
					"heading" => __( "All these styles are created using service shortcode.", "modern" ),
					"param_name" => "preview",
					"url" => $preview_path . 'service.jpg',
				),
			)
		) 
	);
	
/** 
 * Modern Theme Boxed Style Services
*/
   vc_map( array(
      "name" => __( "Boxed Style Services", "modern" ),
      "base" => "modern_boxedservices",
	  "as_parent" => array('only' => 'modern_boxedservice'),
	  "category" => __('Modern Theme','modern'), 
	  "icon"	 => $icon_path . 'Boxed_Style_Services.png',
      "params" => array(
		array(
				"type" => "dropdown",
				"heading" => __("Service Style", "modern"),
				"param_name" => "service_style",
				"value" => array( 'Style1' => 'style1','Style2' => 'style2' ),
				"std" 	=> "style1",
		 ),
	 	 array(
				"type" => "dropdown",
				"heading" => __("Boxe Background", "modern"),
				"param_name" => "box_back",
				"value" => array( 'Color' => 'color','Image' => 'image' ),
				"std" 	=> "color",
				"dependency" => array(
					 'element' => 'service_style',
					 'value' =>'style1',
				)
		 ),
		 array(
				"type" => "dropdown",
				"heading" => __("Columns", "modern"),
				"param_name" => "box_col",
				"value" => array( '3_columns' => '3','4_columns' => '4','6_columns' => '6' ),
				"std" 	=> "6",
				"dependency" => array(
					 'element' => 'service_style',
					 'value' =>'style2',
				)
		 ),
         array(
            "type" => "attach_image",       
            "heading" => __( "Background Image", "modern" ),
            "param_name" => "back_img",
			"dependency" => array(
				 'element' => 'box_back',
				 'value' =>'image',
			 )
           ),
		   array(
            "type" => "checkbox",         
            "group" => "Design",         
            "heading" => __( "Enable/Disable Box Shadow", "modern" ),
            "param_name" => "box_shadow",
			"std" 	=> "true",
           ),
		   array(
            "type" => "colorpicker",         
            "group" => "Design",         
            "heading" => __( "Background Color", "modern" ),
            "param_name" => "back_color",
			"dependency" => array(
				 'element' => 'box_back',
				 'value' =>'color',
			 )
           ),
		   array(
            "type" => "colorpicker",
			"group" => "Design", 			
            "heading" => __( "Heading Color", "modern" ),
            "param_name" => "head_color"
           ),
		   array(
            "type" => "colorpicker",
			"group" => "Design", 			
            "heading" => __( "Text Color", "modern" ),
            "param_name" => "font_color",
           ),
		   array(
            "type" => "colorpicker",
			"group" => "Design",			
            "heading" => __( "Background Color", "modern" ),
            "param_name" => "style2_back_color",
			"dependency" => array(
					 'element' => 'service_style',
					 'value' =>'style2',
				)
			),
			array(
            "type" => "colorpicker",
			"group" => "Design",			
            "heading" => __( "Divider Color", "modern" ),
            "param_name" => "divider_color",
			"dependency" => array(
					 'element' => 'service_style',
					 'value' =>'style2',
				)
			),
			array(
            "type" => "textfield",
			"group" => "Design",			
            "heading" => __( "Divider Height", "modern" ),
            "param_name" => "divider_height",
            "value" => "1",
			"dependency" => array(
					 'element' => 'service_style',
					 'value' =>'style2',
				),
			"description" => __("Please enter the value. Value will be calculate in modern so you don't need to add px after the value.",'modern')	
			),
			array(
            "type" => "colorpicker",
			"group" => "Hover",			
            "heading" => __( "Background Color On Hover", "modern" ),
            "param_name" => "back_hover_color",
			"dependency" => array(
					 'element' => 'service_style',
					 'value' =>'style2',
				)
			),
			array(
            "type" => "colorpicker",
			"group" => "Hover",			
            "heading" => __( "Heading Color On Hover", "modern" ),
            "param_name" => "head_hover_color",
			"dependency" => array(
					 'element' => 'service_style',
					 'value' =>'style2',
				)
			),
			array(
            "type" => "colorpicker",
			"group" => "Hover",		
            "heading" => __( "Text Color On Hover", "modern" ),
            "param_name" => "txt_hover_color",
			"dependency" => array(
					 'element' => 'service_style',
					 'value' =>'style2',
				)
			),
			array(
            "type" => "colorpicker",
			"group" => "Hover",			
            "heading" => __( "Divider Color On Hover", "modern" ),
            "param_name" => "div_hover_color",
			"dependency" => array(
					 'element' => 'service_style',
					 'value' =>'style2',
				)
			),
			array(
				"type" => "mt4_preview",  
				"group" => "Preview",
				"heading" => __( "All these styles are arranged in the form as listed in the dropdown.", "modern" ),
				"param_name" => "preview",
				"url" => $preview_path . 'boxed_style_services.jpg',
			),
		),
	  "js_view" => 'VcColumnView'
   ) );
   
	vc_map( array(
		"name" => __("Boxed Service", "modern"),
		"base" => "modern_boxedservice",
		"content_element" => true,
		"as_child" => array('only' => 'modern_boxedservices'),
		"params" => array(
			array(
				"type" => "dropdown",         
				"heading" => __( "Picture", "modern" ),
				"param_name" => "picture",
				"value"		  => array( "Image" => 'image', "Icon" => "icon" ),
				"std"	=> 'icon'
			),
			array(
				"type" => "attach_image",       
				"heading" => __( "Image", "modern" ),
				"param_name" => "pic_image",
				"description" => __("Upload any valid image type."),
				"dependency" => array(
					 'element' => 'picture',
					 'value' =>'image',
				 )
			),
			array(
				"type" => "iconpicker",       
				"heading" => __( "Icon", "modern" ),
				"param_name" => "pic_icon",
				"description" => __('Please add Fontawesome icon class here(Ex:fa fa-car). <a href="https://fontawesome.com/v4.7.0/icons/">'.__('Get Icon','modern').'</a>'),
				"dependency" => array(
					 'element' => 'picture',
					 'value' =>'icon',
				 )
			),
			 array(
				"type" => "textfield",
				"heading" => __("Service Name",'modern'),
				"param_name" => "name"
			),
			array(
				"type" => "textarea",
				"heading" => __("Description",'modern'),
				"param_name" => "desc",
			),
			
		)
	) );  
	if ( class_exists( 'WPBakeryShortCodesContainer' ) ) {
		class WPBakeryShortCode_modern_Boxedservices extends WPBakeryShortCodesContainer {
		}
	}
	if ( class_exists( 'WPBakeryShortCode' ) ) {
		class WPBakeryShortCode_modern_Boxedservice extends WPBakeryShortCode {
		}
	}
	
/** 
 * Modern Theme Team Styles
*/
   vc_map( array(
      "name" => __( "Team", "modern" ),
      "base" => "modern_team",
	  "as_parent" => array('only' => 'modern_team_member'),
	  "category" => __('Modern Theme','modern'), 
	  "icon"	 => $icon_path . 'Team.png',
      "params" => array(
		array(
				"type" => "dropdown",
				"heading" => __("Team Style", "modern"),
				"param_name" => "team_style",
				"value" => array( 'Content On Strip' => 'style1','Content On Overlay' => 'style2','Content On Bottom Tab' => 'style3','Content On Footer' => 'style4','Content On Overlay With Small Social Icon' => 'style5' ),
				"std" 	=> "style1",
		 ),
	 	 array(
				"type" => "dropdown",
				"heading" => __("Columns", "modern"),
				"param_name" => "columns",
				"value" => array( '3 Columns' => '3','4 Columns' => '4' ),
				"std" 	=> "4"
				
		 ),	
		 array(
				"type" => "dropdown",
				"heading" => __("Slider", "modern"),
				"param_name" => "slider",
				"value" => array( 'On' => 'on','Off' => 'off' ),
				"std" 	=> "off"
		 ),
		 array(
				"type" => "textfield",
				"heading" => __("Slide To Scroll", "modern"),
				"param_name" => "slide_scroll",
				"description" => __("Please enter the number of slide to scroll on navigation.", "modern"),
				"std"		  => 1,
				"dependency" => array(
					 'element' => 'slider',
					 'value' =>'on',
				 )
		 ),
		 array(
				"type" => "checkbox",
				"heading" => __("Arrow", "modern"),
				"param_name" => "slide_arrow",
				"description" => __("Enable arrow", "modern"),
				 "dependency" => array(
					 'element' => 'slider',
					 'value' =>'on',
				 ),
		 ),
		 array(
				"type" => "checkbox",
				"heading" => __("Dots", "modern"),
				"param_name" => "dots",
				"description" => __("Enable dots.", "modern"),
				"dependency" => array(
					 'element' => 'slider',
					 'value' =>'on',
				 )
		 ),
		 array(
				"type" => "dropdown",
				"heading" => __("Autoplay", "modern"),
				"param_name" => "autoplay",
				"description" => __("Autoplay on or off.", "modern"),
				"value" => array( 'On' => 'on','Off' => 'off' ),
				"std"   => "off",
				"dependency" => array(
					 'element' => 'slider',
					 'value' =>'on',
				 )
		 ),
		 array(
			"type" => "textfield",
			"heading" => __("Autoplay Speed", "modern"),
			"param_name" => "speed",
			"description" => __("Speed will be inb miliseconds like 1000 = 1s", "modern"),
			"std"		  => 2000,	
			"dependency" => array(
				 'element' => 'autoplay',
				 'value' =>'on',
			 )
		 ),
		 array(
			"type" => "colorpicker",
			"group" => "Design Options",
			"heading" => __("Content Background Color", "modern"),
			"param_name" => "back_clr",
		 ),
		 array(
			"type" => "colorpicker",
			"group" => "Design Options",
			"heading" => __("Content Text Color", "modern"),
			"param_name" => "text_clr",
		 ),
		 array(
			"type" => "colorpicker",
			"group" => "Design Options",
			"heading" => __("Divider Color", "modern"),
			"param_name" => "div_color",
			"dependency" => array(
					 'element' => 'team_style',
					 'value' => array('style2','style5'),
			)
		),
		 array(
			"type" => "colorpicker",
			"group" => "Design Options",
			"heading" => __("Overlay Color", "modern"),
			"param_name" => "overlay_clr",
			"dependency" => array(
					 'element' => 'team_style',
					 'value' => array('style2','style5'),
			)
		 ),
		 array(
			"type" => "checkbox",
			"group" => "Design Options",
			"heading" => __("Hover", "modern"),
			"param_name" => "hover_color",
			"dependency" => array(
					 'element' => 'team_style',
					 'value' => array('style1','style2','style3'),
			)
		),
		array(
			"type" => "colorpicker",
			"group" => "Design Options",
			"heading" => __("Content Background Color On Hover", "modern"),
			"param_name" => "hb_color",
			"dependency" => array(
					 'element' => 'hover_color',
					 'value' =>'true',
			)
		),
		array(
			"type" => "colorpicker",
			"group" => "Design Options",
			"heading" => __("Content Text Color On Hover", "modern"),
			"param_name" => "ht_color",
			"dependency" => array(
					 'element' => 'hover_color',
					 'value' =>'true',
			)
		),
		array(
		"type" => "colorpicker",
		"group" => "Design Options",
		"heading" => __("Icon Color", "modern"),
		"param_name" => "icon_clr",
		 ),
		 array(
			"type" => "colorpicker",
			"group" => "Design Options",
			"heading" => __("Icon Color On Hover", "modern"),
			"param_name" => "icon_hover_clr",
		 ),
		 array(
			"type" => "colorpicker",
			"group" => "Design Options",
			"heading" => __("Arrow/Dots Color", "modern"),
			"param_name" => "ar_do_clr",
			"description" => __("Color for arrow and dots of slider if enabled them.", "modern"),
			"dependency" => array( 'element' => 'slider', 'value' =>'on' )
		 ),
		 array(
			"type" => "colorpicker",
			"group" => "Design Options",
			"heading" => __("Arrow/Dots Color On Hover", "modern"),
			"param_name" => "ar_do_ho_clr",
			"description" => __("Hover Color for arrow and dots of slider if enabled them.", "modern"),
			"dependency" => array( 'element' => 'slider', 'value' =>'on' )
		 ),
		 array(
				"type" => "mt4_preview",  
				"group" => "Preview",
				"heading" => __( "All these styles are arranged in the form as listed in the dropdown.", "modern" ),
				"param_name" => "preview",
				"url" => $preview_path . 'team.jpg',
			),
		),
	  "js_view" => 'VcColumnView'
   ) );
   
	vc_map( array(
		"name" => __("Team Member", "modern"),
		"base" => "modern_team_member",
		"content_element" => true,
		"as_child" => array('only' => 'modern_team'),
		"params" => array(
			array(
				"type" => "attach_image",
				"heading" => __("Image",'modern'),
				"param_name" => "image",
				"description" => __("Please upload photo for team member.", "modern")
			),
			 array(
				"type" => "textfield",
				"heading" => __("Name",'modern'),
				"param_name" => "name"
			),
			array(
				"type" => "textfield",
				"heading" => __("Designation",'modern'),
				"param_name" => "designation"
			),
			array(
				"type" => "dropdown",       
				"heading" => __( "Button", "modern" ),
				"param_name" => "custom_link",
				"value"		  => array( "On" => 'on', "Off" => "off" ),
				"std"	=> 'off',
				"description" => __( "Using this you can add Button to the member that will redirect to other page.", "modern" )
			),
			array(
				"type" => "textfield",
				"heading" => __("Button Label",'modern'),
				"param_name" => "link_lbl",
				"dependency" => array(
					 'element' => 'custom_link',
					 'value' =>'on',
				 )
			),
			array(
				"type" => "textfield",
				"heading" => __("URL",'modern'),
				"param_name" => "url",
				"dependency" => array(
					 'element' => 'custom_link',
					 'value' =>'on',
				 ),
				"description" => __( "It will not work for team style 3.", "modern" )
			),
			array(
				"type" => "colorpicker",
				"heading" => __("Button Background Color", "modern"),
				"param_name" => "btn_back_clr",
				"dependency" => array(
					 'element' => 'custom_link',
					 'value' =>'on',
				 ),
			),
			array(
				"type" => "colorpicker",
				"heading" => __("Button  Text Color", "modern"),
				"param_name" => "btn_txt_clr",
				"dependency" => array(
					 'element' => 'custom_link',
					 'value' =>'on',
				 ),
			),
			array(
				"type" => "textfield",
				"heading" => __("Facebook",'modern'),
				"param_name" => "facebook",
				"description" => __("Social site link here,It will not work for Content On Strip style.", "modern")
			),
			array(
				"type" => "textfield",
				"heading" => __("Twitter",'modern'),
				"param_name" => "twitter",
				"description" => __("Social site link here,It will not work for Content On Strip style.", "modern")
			),
			array(
				"type" => "textfield",
				"heading" => __("Instagram",'modern'),
				"param_name" => "instagram",
				"description" => __("Social site link here,It will not work for Content On Strip style.", "modern")
			),
			array(
				"type" => "textfield",
				"heading" => __("Linkedin",'modern'),
				"param_name" => "linkedin",
				"description" => __("Social site link here,It will not work for Content On Strip style.", "modern")
			),
			array(
				"type" => "textfield",
				"heading" => __("Flickr",'modern'),
				"param_name" => "flicker",
				"description" => __("Social site link here,It will not work for Content On Strip style.", "modern")
			),
			array(
				"type" => "textfield",
				"heading" => __("Youtube",'modern'),
				"param_name" => "youtube",
				"description" => __("Social site link here,It will not work for Content On Strip style.", "modern")
			),
			array(
				"type" => "textfield",
				"heading" => __("Skype",'modern'),
				"param_name" => "skype",
				"description" => __("Social site link here,It will not work for Content On Strip style.", "modern")
			),
			array(
				"type" => "textfield",
				"heading" => __("Pinterest",'modern'),
				"param_name" => "pinterest",
				"description" => __("Social site link here,It will not work for Content On Strip style.", "modern")
			),
			array(
				"type" => "textfield",
				"heading" => __("Vimeo",'modern'),
				"param_name" => "vimeo",
				"description" => __("Social site link here,It will not work for Content On Strip style.", "modern")
			),
		)
	) );  
	if ( class_exists( 'WPBakeryShortCodesContainer' ) ) {
		class WPBakeryShortCode_modern_Team extends WPBakeryShortCodesContainer {
		}
	}
	if ( class_exists( 'WPBakeryShortCode' ) ) {
		class WPBakeryShortCode_modern_Team_Member extends WPBakeryShortCode {
		}
	}
	
/** 
 * Modern Theme Countdown
*/
   vc_map( array(
      "name" => __( "Countdown Timer", "modern" ),
      "base" => "modern_countdown",
	  "category" => __('Modern Theme','modern'), 
	  "icon"	 => $icon_path . 'Countdown_Timer.png',
      "params" => array(
	    array(
			"type" => "dropdown",
			"holder" => "div",
			"heading" => __("Countdown Styles", "modern"),
			"param_name" => "styles",
			"value" => array( 'Style1' => 'style1','Style2' => 'style2','Style3' => 'style3','Style4' => 'style4','Style5' => 'style5' ),
			"std" 	=> "am",
		),
		array(
			"type" => "textfield",
			"heading" => __("Date", "modern"),
			"param_name" => "date",
			"description" => __("Please enter the targeted date here. Format of date will be dd/mm/yyyy.", "modern")
		 ),
	 	 array(
			"type" => "textfield",
			"heading" => __("Time", "modern"),
			"param_name" => "time",
			"description" => __("Please enter the targeted time here. Format of time will be hh:mm. ", "modern")
		 ),	
		 array(
			"type" => "dropdown",
			"heading" => __("Period", "modern"),
			"param_name" => "period",
			"value" => array( 'AM' => 'am','PM' => 'pm' ),
			"std" 	=> "am",
		 ),
		 array(
			"type" => "colorpicker",
			"heading" => __("Background Color", "modern"),
			"param_name" => "back_color"
		 ),
		 array(
			"type" => "colorpicker",
			"heading" => __("Text Color", "modern"),
			"param_name" => "text_color"
		 ),
		 array(
			"type" => "colorpicker",
			"heading" => __("Label Color", "modern"),
			"param_name" => "label_color"
		 ),
		 array(
			"type" => "colorpicker",
			"heading" => __("Border Color", "modern"),
			"param_name" => "border_color",
			"dependency" => array(
				"element" => "styles",
				"value" => array("style2","style3"),
			),
			"description" => __("It will only work for style2 and style3.",'modern')
		 ),
		 array(
			"type" => "mt4_preview",  
			"group" => "Preview",
			"heading" => __( "All these styles are arranged in the form as listed in the dropdown.", "modern" ),
			"param_name" => "preview",
			"url" => $preview_path . 'countdown.jpg',
		),
		)
   ) );	
   
/** 
 * Modern Theme Portfolio
*/
	$the_query = new WP_Term_Query(array('taxonomy' => 'port_cat'));
	$port_cat['All']	= 'all';
	foreach($the_query->get_terms() as $term){
		$port_cat[$term->name] = $term->slug;
	}
   	vc_map(
		array(
			"name"     => __("Portfolio",'modern'),
			"base" 	   => "modern_portfolio",
			"category" => __('Modern Theme','modern'), 
			"icon"	   => $icon_path . 'Portfolio.png',
			"params"   => array(
			    array(
					"type" => "textfield",
					"holder" => "div",
					"heading" => __("Number Of Items",'modern'),
					"param_name" => "post_number",
					"description" => __("Please enter the number of items here.",'modern')
				),
				array(
					"type" => "dropdown",
					"holder" => "div",
					"heading" => __("Category",'modern'),
					"param_name" => "category",
					"value" => $port_cat,
					"description" => __("category option will not work when you uses Category Filter.",'modern')
				),
				array(
					"type" => "dropdown",
					"heading" => __("Style",'modern'),
					"param_name" => "port_style",
					"value" => array( 'Boxed' => 'boxed','Masonry' => 'masonry','List View' => 'list_view' ),
					"description" => __("For the masonry style, please use two sizes for the images. The size should be 340X427 px and 340X276 px.",'modern')
				),
				array(
					"type" => "dropdown",
					"heading" => __("Overlay Style",'modern'),
					"param_name" => "overlay_style",
					"value" => array( 'Overlay With Icons' => 'with_icons','Overlay With Content' => 'with_content' ),
					"dependency"  => array(
						"element"	=> "port_style",
						"value"	=> array("boxed","masonry")
					)
				),
				array(
					"type" => "dropdown",
					"heading" => __("Columns",'modern'),
					"param_name" => "columns",
					"value" => array( '2 Columns' => '2','3 Columns' => '3','4 Columns' => '4' ),
					"std" => "4",
					"dependency"  => array(
						"element"	=> "port_style",
						"value"	=> "boxed"
					)
				),
				array(
					"type" => "checkbox",
					"heading" => __("Category Filter",'modern'),
					"param_name" => "filter",
					"description" => __("Enable Filter, It will only work if you have added portfolio in categories.",'modern')
				),
				array(
					"type" => "checkbox",
					"heading" => __("Disable Link",'modern'),
					"param_name" => "link",
				),
				array(
					"type" => "checkbox",
					"heading" => __("Disable Popup",'modern'),
					"param_name" => "popup",
					"description" => __("It will open a larger form of image.",'modern'),
					"dependency"  => array(
						"element"	=> "port_style",
						"value"	=> array("boxed","masonry")
					)
				),
				array(
					"type" => "checkbox",
					"heading" => __("Add Space",'modern'),
					"param_name" => "space",
					"description" => __("Add space between the Portfolio items.",'modern'),
					"dependency"  => array(
						"element"	=> "port_style",
						"value"	=> array("boxed","masonry")
					)
				),
				array(
					"type" => "colorpicker",
					"group" => "Design Options",
					"heading" => __("Overlay Color",'modern'),
					"param_name" => "overlay_color",
					"dependency"  => array(
						"element"	=> "port_style",
						"value"	=> array("boxed","masonry")
					)
				 ),
				array(
					"type" => "colorpicker",
					"group" => "Design Options",
					"heading" => __("Button Background Color",'modern'),
					"param_name" => "btn_back_color",
					"dependency" => array(
						 'element' => 'filter',
						 'value' =>'true',
					 )
				 ),
				 array(
					"type" => "colorpicker",
					"group" => "Design Options",
					"heading" => __("Button Text Color",'modern'),
					"param_name" => "btn_text_color",
					"dependency" => array(
						 'element' => 'filter',
						 'value' =>'true',
					 )
				 ),
				 array(
					"type" => "colorpicker",
					"group" => "Design Options",
					"heading" => __("Button Background Color On Hover",'modern'),
					"param_name" => "btn_back_hov_clr",
					"dependency" => array(
						 'element' => 'filter',
						 'value' =>'true',
					 )
				 ),
				 array(
					"type" => "colorpicker",
					"group" => "Design Options",
					"heading" => __("Button Text Color On Hover",'modern'),
					"param_name" => "btn_text_hov_clr",
					"dependency" => array(
						 'element' => 'filter',
						 'value' =>'true',
					 )
				 ),
				array(
					"type" => "dropdown", 
					"group" => "Design Options",					
					"heading" => __( "Button Border", "modern" ),
					"param_name" => "border",
					"value"		  => array( "On" => 'on', "Off" => "off" ),
					"std"	=> 'off',
					"dependency" => array(
						 'element' => 'filter',
						 'value' =>'true',
					 )
				 ), 
				 array(
					"type" => "colorpicker",
					"group" => "Design Options",
					"heading" => __("Border Color",'modern'),
					"param_name" => "border_color",
					"dependency" => array(
						 'element' => 'border',
						 'value' =>'on',
					 ),
				 ),
				 array(
					"type" => "colorpicker",
					"group" => "Design Options",
					"heading" => __("Border Color On Hover",'modern'),
					"param_name" => "border_color_hover",
					"dependency" => array(
						 'element' => 'border',
						 'value' =>'on',
					 ),
				 ),
				 array(
					"type" => "textfield",
					"group" => "Design Options",
					"heading" => __("Border Radius",'modern'),
					"param_name" => "border_radius",
					"dependency" => array(
						 'element' => 'border',
						 'value' =>'on',
					 ),
					"value" => __("0px 0px 0px 0px",'modern'),
				 	"description" => __("You can change each of the number individually like 5px 10px 5px 10px. Please don't add comma(,) between the values, always keep empty space in between them.",'modern')
				 ),
				 
				 array(
					"type" => "colorpicker",
					"group" => "Design Options",
					"heading" => __("Heading Background Color",'modern'),
					"param_name" => "head_back",
					"dependency" => array(
						 'element' => 'port_style',
						 'value' =>'list_view',
					 )
				 ),
				 array(
					"type" => "colorpicker",
					"group" => "Design Options",
					"heading" => __("Heading Color",'modern'),
					"param_name" => "head_clr",
					"dependency" => array(
						 'element' => 'port_style',
						 'value' =>'list_view',
					 )
				 ),
				 array(
					"type" => "colorpicker",
					"group" => "Design Options",
					"heading" => __("Image Border Color",'modern'),
					"param_name" => "img_brd_clr",
					"dependency" => array(
						 'element' => 'port_style',
						 'value' =>'list_view',
					 )
				 ),
				array(
					"type" => "mt4_preview",  
					"group" => "Preview",
					"heading" => __( "All these styles are arranged in the form as listed in the dropdown.", "modern" ),
					"param_name" => "preview",
					"url" => $preview_path . 'portfolio.jpg',
				),	
			) 
		) 
	);
	
/** 
 * Modern Theme Events
*/
   	vc_map(
		array(
			"name" => __("Events",'modern'),
			"base" => "modern_events",
			"category" => __('Modern Theme','modern'), 
			"icon"	 => $icon_path . 'Event.png',
			"params" => array(
				array(
					"type" => "checkbox",
					"holder" => "div",
					"heading" => __("Event Filter",'modern'),
					"param_name" => "filter",
				),
			    array(
					"type" => "textfield",
					"holder" => "div",
					"heading" => __("Number of events",'modern'),
					"param_name" => "post_number",
					"description" => __("Please make sure you have added events in Event post.",'modern')
				),
				array(
					"type" => "textfield",
					"holder" => "div",
					"heading" => __("Tab Subheading",'modern'),
					"param_name" => "subheading",
					"description" => __("",'modern')
				),
				array(
					"type" => "textfield",
					"group" => __("Button",'modern'),
					"heading" => __("Button Text",'modern'),
					"param_name" => "btn_txt",
					"description" => __("This button will automatically be connected with the event detailed page.",'modern')
				),
				array(
					"type" => "colorpicker",
					"group" => __("Button",'modern'),
					"heading" => __("Background Color",'modern'),
					"param_name" => "bb_color"
				),
				array(
					"type" => "colorpicker",
					"group" => __("Button",'modern'),
					"heading" => __("Text Color",'modern'),
					"param_name" => "bt_color"
				),
				array(
					"type" => "textfield",
					"group" => __("Button",'modern'),
					"heading" => __("Button Radius",'modern'),
					"param_name" => "btn_radius",
					"value" => __("0px 0px 0px 0px",'modern'),
					"description" => __("You can change each of the number individually like 5px 10px 5px 10px. Please don't add comma(,) between the values, always keep empty space in between them.",'modern')
				),
				array(
					"type" => "colorpicker",
					"group" => __("Color Settings",'modern'),
					"heading" => __("Tab, Border And Icons Color",'modern'),
					"param_name" => "tab_color"
				),
				array(
					"type" => "colorpicker",
					"group" => __("Color Settings",'modern'),
					"heading" => __("Tab Text Color",'modern'),
					"param_name" => "tab_txt"
				),
				array(
					"type" => "colorpicker",
					"group" => __("Color Settings",'modern'),
					"heading" => __("Title Color",'modern'),
					"param_name" => "title_clr"
				),
				array(
					"type" => "colorpicker",
					"group" => __("Color Settings",'modern'),
					"heading" => __("Text Color",'modern'),
					"param_name" => "txt_clr"
				),
				array(
					"type" => "mt4_preview",  
					"group" => "Preview",
					"param_name" => "preview",
					"url" => $preview_path . 'event.jpg',
				),
			) 
		) 
	);
	
	/** 
 * Modern Theme Image
*/
   	vc_map(
		array(
			"name" => __("Image",'modern'),
			"base" => "modern_image",
			"category" => __('Modern Theme','modern'), 
			"icon"	 => $icon_path . 'Image.png',
			"params" => array(
			    array(
					"type" => "attach_image",
					"holder" => "div",
					"heading" => __("Choose Image",'modern'),
					"param_name" => "image",
					"description" => __("Either upload a new, or choose an existing image from your media library",'modern')
				),
				array(
					"type" => "textfield",
					"heading" => __("Image Link",'modern'),
					"param_name" => "img_link",
					"description" => __("Where should your image link to?",'modern')
				),
				array(
					"type" => "checkbox",
					"heading" => __("Open Link in New Window",'modern'),
					"param_name" => "new_tab",
					"description" => __("Check if you want to open the Image in a new window",'modern')
				),
				array(
					"type" => "textfield",
					"group" => "Design Options",
					"heading" => __("Image Radius",'modern'),
					"param_name" => "image_radius",
					"value" => __("0px 0px 0px 0px",'modern'),
					"description" => __("You can change each of the number individually like 5px 10px 5px 10px. Please don't add comma(,) between the values, always keep empty space in between them.",'modern')
				),
				array(
					"type" => "dropdown",
					"group" => "Design Options",
					"heading" => __("Overlay",'modern'),
					"param_name" => "overlay",
					"value"	 => array( "On" => "on", "Off" => "off" ),
					"description" => __("Image overlay On/Off.",'modern'),
					"std"		  => "off"
				),
				array(
					"type" => "colorpicker",
					"group" => "Design Options",
					"heading" => __("Overlay Color",'modern'),
					"param_name" => "overlay_color",
					"description" => __("",'modern'),
					"std"		  => "#000000",
					"dependency" => array(
						 'element' => 'overlay',
						 'value' =>'on',
					 )
				),
				array(
					"type" => "textfield",
					"group" => "Design Options",
					"heading" => __("Opacity",'modern'),
					"param_name" => "opacity",
					"description" => __("Please enter the value between 0 to 1, Example: 0.5,0.6.",'modern'),
					"std"		  => "0.5"	,
					"dependency" => array(
						 'element' => 'overlay',
						 'value' =>'on',
					 )
				),
				array(
					"type" => "dropdown",
					"group" => "Design Options",
					"heading" => __("Background Color",'modern'),
					"param_name" => "background",
					"value"	 => array( "On" => "on", "Off" => "off" ),
					"description" => __("",'modern'),
					"std"		  => "off"
				),
				array(
					"type" => "colorpicker",
					"group" => "Design Options",
					"heading" => __("Color",'modern'),
					"param_name" => "back_color",
					"description" => __("",'modern'),
					"dependency" => array(
						 'element' => 'background',
						 'value' =>'on',
					 )
				),
				array(
					"type" => "textfield",
					"group" => "Design Options",
					"heading" => __("Background Opacity",'modern'),
					"param_name" => "backr_opacity",
					"description" => __("Please enter the value between 0 to 1, Example: 0.5,0.6.",'modern'),
					"std"		  => "0.5",
					"dependency" => array(
						 'element' => 'background',
						 'value' =>'on',
					 )
				),
				array(
					"type" => "dropdown",
					"group" => "Design Options",
					"heading" => __("Background Style",'modern'),
					"param_name" => "back_style",
					"value"	 => array( "Top Left" => "modern_top_left", "Top Right" => "modern_top_right", "Bottom Right" => "modern_bottom_right", "Bottom Left" => "modern_bottom_left" ),
					"description" => __("",'modern'),
					"std"		  => "off",
					"dependency" => array(
						 'element' => 'background',
						 'value' =>'on',
					 )
				),
				array(
					"type" => "dropdown",
					"group" => "Design Options",
					"heading" => __("Border",'modern'),
					"param_name" => "back_border",
					"value"	 => array( "On" => "on", "Off" => "off" ),
					"description" => __("",'modern'),
					"std"		  => "off",
					"dependency" => array(
						 'element' => 'background',
						 'value' =>'on',
					 )
				),
				array(
					"type" => "textfield",
					"group" => "Design Options",
					"heading" => __("Border Width",'modern'),
					"param_name" => "border_width",
					"std"		  => "1",
					"dependency" => array(
						 'element' => 'back_border',
						 'value' =>'on',
					 ),
					"description" => __("Please enter the value. Your value will automatically calculated in modern so don't add px after the value.",'modern') 
				),
				array(
					"type" => "colorpicker",
					"group" => "Design Options",
					"heading" => __("Border Color",'modern'),
					"param_name" => "border_color",
					"dependency" => array(
						 'element' => 'back_border',
						 'value' =>'on',
					 )
				),
				array(
					"type" => "mt4_preview",  
					"group" => "Preview",
					"heading" => __( "All these styles are arranged in the form as listed in the dropdown.", "modern" ),
					"param_name" => "preview",
					"url" => $preview_path . 'image.jpg',
				),
			) 
		) 
	);
	
/** 
 * Modern Theme Video With Image
*/
   	vc_map(
		array(
			"name" => __("Video With Image",'modern'), //Previous title was Shaped Image
			"base" => "modern_shaped_img",
			"category" => __('Modern Theme','modern'), 
			"icon"	 => $icon_path . 'Shaped_Image.png',
			"params" => array(
			    array(
					"type" => "attach_image",
					"holder" => "div",
					"heading" => __("Upload Image",'modern'),
					"param_name" => "image"
				),
				array(
					"type" => "dropdown",
					"holder" => "div",
					"class" => "",
					"heading" => __("Style",'modern'),
					"param_name" => "shape_style",
					"value"		=> array( "Simple" => "none", "2 Sided Curved" => "style1","4 Sided Curved" => "style2","3 Sided Curved" => "style3" )
				),
				array(
					"type" => "textfield",
					"heading" => __("Image Radius",'modern'),
					"param_name" => "image_radius",
					"value" => __("0px 0px 0px 0px",'modern'),
					"description" => __("You can change each of the number individually like 5px 10px 5px 10px. Please don't add comma(,) between the values, always keep empty space in between them.",'modern'),
					"dependency" => array(
						 'element' => 'shape_style',
						 'value' =>'none',
					 ),
				),
				array(
					"type" => "dropdown",
					"heading" => __("Overlay",'modern'),
					"param_name" => "overlay",
					"value"		=> array( "On" => "on","Off" => "off" ),
					"std"		=> "off",
					"description" => __("",'modern')
				),
				array(
					"type" => "colorpicker",
					"heading" => __("Overlay Color",'modern'),
					"param_name" => "overlay_color",
					"dependency" => array(
						 'element' => 'overlay',
						 'value' =>'on',
					 ),
				),
				array(
					"type" => "textfield",
					"heading" => __("Opacity",'modern'),
					"param_name" => "opacity",
					"description" => __("Please enter the value between 0 to 1, Example: 0.5,0.6.",'modern'),
					"std"		  => "0.5",
					"dependency" => array(
						 'element' => 'overlay',
						 'value' =>'on',
					 ),
				),
				array(
				  'type' => 'checkbox',
				  'heading' => "Box Shadow",
				  'param_name' => 'box_shadow',
				  'description' => __( "Enable box shadow.", "modern" )
				),
				array(
				  "type" => "textfield",
				  "heading" => __("Shadow Options",'modern'),
				  "param_name" => "shadow_options",
				  "value" => __("0px 4px 27px 0px #1917177d",'modern'),
				  "description" => __("You can change default values according to your need.",'modern'),
				  "dependency" => array(
					 'element' => 'box_shadow',
					 'value' =>'true',
				 ),
				),
				array(
					"type" => "dropdown",
					"group" => "Button Settings",
					"heading" => __("Play Button", "modern"),
					"param_name" => "play_btn",
					"value" => array( 'On' => 'on','Off' => 'off' ),
					"std"   => "on",
				),
				array(
					"type" => "dropdown",
					"group" => "Button Settings",
					"heading" => __("Button Size", "modern"),
					"param_name" => "btn_size",
					"value" => array( 'Small' => 'small','Medium' => 'medium','Large' => 'large' ),
					"std"   => "small",
					"dependency" => array(
							 'element' => 'play_btn',
							 'value' =>'on',
					)
				),
				array(
					"type" => "dropdown",
					"group" => "Button Settings",
					"heading" => __("Icon Button Style", "modern"),
					"param_name" => "btn_style",
					"value" => array( 'Style1' => 'style1','Style2' => 'style2','Style3' => 'style3' ),
					"std"   => "style1",
					"dependency" => array(
							 'element' => 'play_btn',
							 'value' =>'on',
					)
				),
				array(
					"type" => "dropdown",
					"group" => "Button Settings",
					"heading" => __("Icon Type", "modern"),
					"param_name" => "icon_type",
					"value" => array( 'Default' => 'default','Custom' => 'custom' ),
					"std"   => "default",
					"dependency" => array(
							 'element' => 'play_btn',
							 'value' =>'on',
					)
				),
				array(
					"type" => "iconpicker",
					"group" => "Button Settings",
					"heading" => __("Icon", "modern"),
					"param_name" => "icon",
					"dependency" => array(
							 'element' => 'icon_type',
							 'value' =>'custom',
					)
				),
				array(
					"type" => "dropdown",
					"group" => "Button Settings",
					"heading" => __("Icon Button Action", "modern"),
					"param_name" => "btn_actn",
					"value" => array( 'Play Video On Popup' => 'vid_pop', 'Play Video Inline' => 'inline', 'Custom Link' => 'custm_lnk' ),
					"std"   => "vid_pop",
					"dependency" => array(
							 'element' => 'play_btn',
							 'value' =>'on',
					)
				),
				array(
					"type" => "textfield",
					"group" => "Button Settings",
					"heading" => __("Video link", "modern"),
					"param_name" => "vid_link",
					"dependency" => array(
							 'element' => 'btn_actn',
							 'value' => array( 'vid_pop', 'inline' )
					),
					"description" => __("Put Youtube embed URL here.", "modern"),
				),
				array(
					"type" => "checkbox",
					"group" => "Button Settings",
					"heading" => __("Video Autoplay", "modern"),
					"param_name" => "autoplay",
					"dependency" => array(
							 'element' => 'btn_actn',
							 'value' => 'vid_pop'
					)
				),
				array(
					"type" => "textfield",
					"group" => "Button Settings",
					"heading" => __("Add Link", "modern"),
					"param_name" => "custom_link",
					"dependency" => array(
							 'element' => 'btn_actn',
							 'value' =>'custm_lnk',
					)
				),
				array(
					"type" => "colorpicker",
					"group" => "Button Colors",
					"heading" => __("Icon Button Background Color", "modern"),
					"param_name" => "btn_back_color",
					"dependency" => array(
							 'element' => 'play_btn',
							 'value' =>'on',
					)
				),
				array(
					"type" => "colorpicker",
					"group" => "Button Colors",
					"heading" => __("Icon Color", "modern"),
					"param_name" => "btn_icon_color",
					"dependency" => array(
							 'element' => 'play_btn',
							 'value' =>'on',
					)
				),
				array(
					"type" => "colorpicker",
					"group" => "Button Colors",
					"heading" => __("Icon Button Border Color", "modern"),
					"param_name" => "btn_border_color",
					"dependency" => array(
							 'element' => 'play_btn',
							 'value' =>'on',
					)
				),
				array(
					"type" => "checkbox",
					"group" => "Button Colors",
					"heading" => __("Hover", "modern"),
					"param_name" => "hover_color",
					"dependency" => array(
							 'element' => 'play_btn',
							 'value' =>'on',
					)
				),
				array(
					"type" => "colorpicker",
					"group" => "Button Colors",
					"heading" => __("Button Background On Hover", "modern"),
					"param_name" => "hb_color",
					"dependency" => array(
							 'element' => 'hover_color',
							 'value' =>'true',
					)
				),
				array(
					"type" => "colorpicker",
					"group" => "Button Colors",
					"heading" => __("Button Icon On Hover", "modern"),
					"param_name" => "hi_color",
					"dependency" => array(
							 'element' => 'hover_color',
							 'value' =>'true',
					)
				),
				array(
					"type" => "colorpicker",
					"group" => "Button Colors",
					"heading" => __("Button Border On Hover", "modern"),
					"param_name" => "hbord_color",
					"dependency" => array(
							 'element' => 'hover_color',
							 'value' =>'true',
					)
				),
				array(
					"type" => "mt4_preview",  
					"group" => "Preview",
					"heading" => __( "All these styles are arranged in the form as listed in the dropdown.", "modern" ),
					"param_name" => "preview",
					"url" => $preview_path . 'video_with_image.jpg',
				),
			) 
		) 
	);
	
/** 
 * Modern Theme Clients Logo
*/
   vc_map( array(
      "name" => __( "Clients Logo", "modern" ),
      "base" => "modern_client_logo",
	  "as_parent" => array('only' => 'modern_client_logo_child'),
	  "category" => __('Modern Theme','modern'), 
	  "icon"	 => $icon_path . 'Client_Logo.png',
      "params" => array(
		array(
				"type" => "dropdown",
				"heading" => __("Display As", "modern"),
				"param_name" => "display",
				"value" => array( 'Grid' => 'grid','Slider' => 'slider' ),
				"std" 	=> "slider"
		 ),
	 	 array(
				"type" => "dropdown",
				"heading" => __("Columns", "modern"),
				"param_name" => "grid_columns",
				"value" => array( '3 Columns' => '3','4 Columns' => '4' ),
				"std" 	=> "3",
				"dependency" => array(
						 'element' => 'display',
						 'value' =>'grid',
				),
		 ),
		 array(
				"type" => "dropdown",
				"heading" => __("Slider Style", "modern"),
				"param_name" => "slider_style",
				"value" => array( "Style1" => "style1","Style2" => "style2","Style3" => "style3","Style4" => "style4","Style5" => "style5","Style6" => "style6" ),
				"std"	=> "style1",
				"dependency" => array(
						 'element' => 'display',
						 'value' =>'slider',
				),
		 ),
		 array(
				"type" => "dropdown",
				"heading" => __("Column", "modern"),
				"param_name" => "slider_columns",
				"value" => array( '1' => '1','2' => '2','3' => '3','4' => '4','5' => '5','6' => '6','7' => '7','8' => '8','9' => '9','10' => '10' ),
				"std"	=> "5",
				"dependency" => array(
						 'element' => 'display',
						 'value' =>'slider',
				),
		 ),
		 array(
			"type" => "textfield",
			"heading" => __("Slide To Scroll", "modern"),
			"param_name" => "slide_scroll",
			"description" => __("Please enter the number of slide to scroll on navigation.", "modern"),
			"std"		  => "1",
			"dependency" => array(
						 'element' => 'display',
						 'value' =>'slider',
			),
		 ),
		 array(
			"type" => "checkbox",
			"heading" => __("Dots", "modern"),
			"param_name" => "dots",
			"std" => "off",
			"description" => __("Enable dots.", "modern"),
			"dependency" => array(
						 'element' => 'display',
						 'value' =>'slider',
			),
		 ),
		 array(
			"type" => "checkbox",
			"heading" => __("Arrows", "modern"),
			"param_name" => "arrows",
			"description" => __("Enable arrows.", "modern"),
			"dependency" => array(
						 'element' => 'display',
						 'value' =>'slider',
			),
		 ),
		 array(
			"type" => "dropdown",
			"heading" => __("Autoplay", "modern"),
			"param_name" => "autoplay",
			"description" => __("Autoplay on or off.", "modern"),
			"value" => array( 'On' => 'on','Off' => 'off' ),
			"std"   => "off",
			"dependency" => array(
						 'element' => 'display',
						 'value' =>'slider',
			),
		 ),
		 array(
			"type" => "textfield",
			"heading" => __("Autoplay Speed", "modern"),
			"param_name" => "speed",
			"description" => __("Speed will be inb miliseconds like 1000 = 1s", "modern"),
			"std"		  => 2000,	
			"dependency" => array(
				 'element' => 'autoplay',
				 'value' =>'on',
			 )
		 ),
		 array(
			"type" => "colorpicker",
			"group" => "Design Options",
			"heading" => __("Active Dot Color", "modern"),
			"param_name" => "active_dot",
			"dependency" => array(
					 'element' => 'dots',
					 'value' => 'true',
			)
		),
		array(
			"type" => "colorpicker",
			"group" => "Design Options",
			"heading" => __("Inactive Dots Color", "modern"),
			"param_name" => "inactive_dot",
			"dependency" => array(
					 'element' => 'dots',
					 'value' =>'true',
			)
		),
		array(
			"type" => "colorpicker",
			"group" => "Design Options",
			"heading" => __("Arrow Background Color", "modern"),
			"param_name" => "arrow_back_clr",
			"dependency" => array(
					 'element' => 'arrows',
					 'value' =>'true',
			)
		),
		array(
			"type" => "colorpicker",
			"group" => "Design Options",
			"heading" => __("Arrow Icon Color", "modern"),
			"param_name" => "arrow_icn_clr",
			"dependency" => array(
					 'element' => 'arrows',
					 'value' =>'true',
			)
		),
		array(
			"type" => "colorpicker",
			"group" => "Design Options",
			"heading" => __("Arrow Background Hover Color", "modern"),
			"param_name" => "arrow_back_hvr_clr",
			"dependency" => array(
					 'element' => 'arrows',
					 'value' =>'true',
			)
		),
		array(
			"type" => "colorpicker",
			"group" => "Design Options",
			"heading" => __("Arrow Icon Hover Color", "modern"),
			"param_name" => "arrow_icn_hvr_clr",
			"dependency" => array(
					 'element' => 'arrows',
					 'value' =>'true',
			)
		),
		array(
			"type" => "mt4_preview",  
			"group" => "Preview",
			"heading" => __( "All these styles are arranged in the form as listed in the dropdown.", "modern" ),
			"param_name" => "preview",
			"url" => $preview_path . 'clients_logo.jpg',
		),
		),
	  "js_view" => 'VcColumnView'
   ) );
   
	vc_map( array(
		"name" => __("Logo", "modern"),
		"base" => "modern_client_logo_child",
		"content_element" => true,
		"as_child" => array('only' => 'modern_client_logo'),
		"params" => array(
			array(
				"type" => "attach_image",
				"heading" => __("Logo Image",'modern'),
				"param_name" => "logo",
				"description" => __("Upload logo here.", "modern")
			),
			array(
				"type" => "textfield",
				"heading" => __("Link",'modern'),
				"param_name" => "link",
				"description" => __("Logo redirect link.", "modern")
			)
		)
	) );  
	if ( class_exists( 'WPBakeryShortCodesContainer' ) ) {
		class WPBakeryShortCode_modern_client_logo extends WPBakeryShortCodesContainer {
		}
	}
	if ( class_exists( 'WPBakeryShortCode' ) ) {
		class WPBakeryShortCode_modern_client_logo_child extends WPBakeryShortCode {
		}
	}
	
/** 
 * Modern Theme List
*/
   vc_map( array(
      "name" => __( "List", "modern" ),
      "base" => "modern_lists",
	  "as_parent" => array('only' => 'modern_list_child'),
	  "category" => __('Modern Theme','modern'), 
	  "icon"	 => $icon_path . 'List.png',
      "params" => array(
			array(
				"type" => "colorpicker",
				"group" => "Design Options",
				"heading" => __("List Item Background Color", "modern"),
				"param_name" => "list_back",
			),
			array(
				"type" => "colorpicker",
				"group" => "Design Options",
				"heading" => __("List text Color", "modern"),
				"param_name" => "list_text",
			),
			array(
				"type" => "textfield",
				"group" => "Design Options",
				"heading" => __("Space Between The List Items", "modern"),
				"param_name" => "margin",
				"value" => "15px",
			),
			array(
				"type" => "dropdown",
				"group" => "Design Options",
				"heading" => __("List Style", "modern"),
				"param_name" => "list_style",
				"value" => array( 'Simple' => 'simple','Larger' => 'larger' ),
				"std"   => "simple"
			 ),
			array(
				"type" => "colorpicker",
				"group" => "Icon",
				"heading" => __("Icon Color", "modern"),
				"param_name" => "icon_clr",
				"dependency" => array(
						 'element' => 'list_icon',
						 'value' =>'on',
				)
			),
			array(
				"type" => "colorpicker",
				"group" => "Icon",
				"heading" => __("Icon Background Color", "modern"),
				"param_name" => "back_clr",
				"dependency" => array(
						 'element' => 'border',
						 'value' =>'on',
				)
			),
			array(
				"type" => "dropdown",
				"group" => "Icon",
				"heading" => __("Hover", "modern"),
				"param_name" => "hover",
				"value" => array( 'On' => 'on','Off' => 'off' ),
				"std"   => "off",
				"dependency" => array(
						 'element' => 'list_icon',
						 'value' =>'on',
				)
			 ),
			 array(
				"type" => "colorpicker",
				"group" => "Icon",
				"heading" => __("Hover Background Color", "modern"),
				"param_name" => "hover_back_color",
				"dependency" => array(
						 'element' => 'hover',
						 'value' =>'on',
				)
			 ),
			 array(
				"type" => "colorpicker",
				"group" => "Icon",
				"heading" => __("Hover Icon Color", "modern"),
				"param_name" => "hover_icon_color",
				"dependency" => array(
						 'element' => 'hover',
						 'value' =>'on',
				)
			),
			array(
				"type" => "dropdown",
				"group" => "Icon",
				"heading" => __("Icon Alignment", "modern"),
				"param_name" => "icon_align",
				"value" => array( 'Left' => 'left','Right' => 'right' ),
				"std"   => "left",
				"dependency" => array(
						 'element' => 'list_icon',
						 'value' =>'on',
				)
			),
			array(
				"type" => "dropdown",
				"group" => "Icon",
				"heading" => __("Icon Border", "modern"),
				"param_name" => "border",
				"value" => array( 'On' => 'on','Off' => 'off' ),
				"std"   => "off",
				"dependency" => array(
						 'element' => 'list_icon',
						 'value' =>'on',
				)
			 ),
			 array(
				"type" => "dropdown", 
				"group" => "Icon",					
				"heading" => __( "Border Style", "modern" ),
				"param_name" => "border_style",
				"value"		  => array( "Solid" => 'solid', "Dashed" => "dashed", "Dotted" => "dotted", "Double" => "double", "Groove" => "groove", "Inset" => "inset", "Outset" => "outset" ),
				"std"	=> 'solid',
				"dependency" => array(
					 'element' => 'border',
					 'value' =>'on',
				 ),
			),
			 array(
				"type" => "textfield",
				"group" => "Icon",
				"heading" => __("Border Width",'modern'),
				"param_name" => "border_width",
				"value"		 => '1',
				"dependency" => array(
					 'element' => 'border',
					 'value' =>'on',
				 ),
				"description" => __("Please enter numeric value here.",'modern')
			),
			 array(
				"type" => "textfield",
				"group" => "Icon",
				"heading" => __("Icon Border Radius", "modern"),
				"param_name" => "icon_border",
				"dependency" => array(
						 'element' => 'border',
						 'value' =>'on',
				),
				"value" => __("0px 0px 0px 0px",'modern'),
				"description" => __("You can change each of the number individually like 5px 10px 5px 10px. Please don't add comma(,) between the values, always keep empty space in between them.",'modern')
			 ),
			 array(
				"type" => "colorpicker",
				"group" => "Icon",
				"heading" => __("Icon Border Color", "modern"),
				"param_name" => "border_color",
				"dependency" => array(
						 'element' => 'border',
						 'value' =>'on',
				)
			 ),
			 array(
				"type" => "mt4_preview",  
				"group" => "Preview",
				"heading" => __( "All these styles are arranged in the form as listed in the dropdown.", "modern" ),
				"param_name" => "preview",
				"url" => $preview_path . 'lists.jpg',
			),
		),
	  "js_view" => 'VcColumnView'
   ) );
	
   vc_map( array(
      "name" => __( "Add List", "modern" ),
      "base" => "modern_list_child",
	  "as_child" => array('only' => 'modern_lists'),
	  "category" => __('Modern Theme','modern'), 
	  "icon"	 => $icon_path . 'List.png',
      "params" => array(
			 array(
					"type" => "textfield",
					"holder" => "div",
					"heading" => __("List Title", "modern"),
					"param_name" => "title",
			 ),
			 array(
					"type" => "textfield",
					"heading" => __("Link", "modern"),
					"param_name" => "link",
					"description" => __("(Optional), Add link if you want to redirect the list item to perticular page.", "modern"),
			 ),
			 array(
				"type" => "dropdown",
				"group" => "Icon",
				"heading" => __("Enable Icon", "modern"),
				"param_name" => "list_icon",
				"value" => array( 'On' => 'on','Off' => 'off' ),
				"std"   => "off",
			 ),
			 array(
				"type" => "dropdown",
				"group" => "Icon",
				"heading" => __("Icon Type", "modern"),
				"param_name" => "icon_type",
				"value" => array( 'Integrated' => 'integrated','Image' => 'image' ),
				"std"   => "integrated",
				"dependency" => array( 'element' => 'list_icon', 'value' =>'on' )
			 ),
			 array(
				"type" => "iconpicker",
				"group" => "Icon",
				"heading" => __("Icon", "modern"),
				"param_name" => "icon",
				"dependency" => array( 'element' => 'icon_type', 'value' =>'integrated' )
			),
			array(
				"type" => "attach_image",
				"group" => "Icon",
				"heading" => __("Upload Image", "modern"),
				"param_name" => "image",
				"dependency" => array( 'element' => 'icon_type', 'value' =>'image' )
			),
			
		),
   ) );
	if ( class_exists( 'WPBakeryShortCodesContainer' ) ) {
		class WPBakeryShortCode_modern_lists extends WPBakeryShortCodesContainer {
		}
	}
	if ( class_exists( 'WPBakeryShortCode' ) ) {
		class WPBakeryShortCode_modern_list_child extends WPBakeryShortCode {
		}
	}
   
/** 
 * Modern Theme Call To Action
*/
   vc_map( array(
      "name" => __( "Call To Action", "modern" ),
      "base" => "modern_call_to_action",
	  "category" => __('Modern Theme','modern'), 
	  "icon"	 => $icon_path . 'Call_to_Action.png',
      "params" => array(
			 array(
				"type" => "textfield",
				"heading" => __("Heading", "modern"),
				"param_name" => "heading",
			),
			array(
				"type" => "textfield",
				"heading" => __("Sub Heading", "modern"),
				"param_name" => "subheading",
			),
			array(
				"type" => "textarea",
				"heading" => __("Desctription", "modern"),
				"param_name" => "description",
			),	
			 array(
				"type" => "dropdown",
				"group" => "Design Options",
				"heading" => __("Style", "modern"),
				"param_name" => "action_style",
				"value" => array( 'Style1' => 'style1','Style2' => 'style2' ),
				"std"   => "style1",
			 ),
			 array(
				"type" => "colorpicker",
				"group" => "Design Options",
				"heading" => __("Background Color", "modern"),
				"param_name" => "back_color",
				"dependency" => array(
						 'element' => 'action_style',
						 'value' =>'style1',
				)
			),
		  array(
            "type" => "textfield", 
			"group" => "Design Options",		
            "heading" => __( "Heading Font Size", "modern" ),
            "param_name" => "size",
			"description" => __("Please enter number if you need custom size (Ex: 20,30). This size will be in Modern automatically.","modern")
           ),
		   array(
            "type" => "textfield", 
			"group" => "Design Options",		
            "heading" => __( "Subheading Font Size", "modern" ),
            "param_name" => "subhead_size",
			"description" => __("Please enter number if you need custom size (Ex: 20,30). This size will be in Modern automatically.","modern")
           ),
		  array(
            "type" => "colorpicker", 
			"group" => "Design Options",		
            "heading" => __( "Heading Color", "modern" ),
            "param_name" => "font_color"
           ),
		   array(
            "type" => "colorpicker", 
			"group" => "Design Options",		
            "heading" => __( "Text Color", "modern" ),
            "param_name" => "txt_color"
           ),
		   array(
            "type" => "dropdown",        
			"group" => "Design Options",
            "heading" => __( "Heading Font Weight", "modern" ),
            "param_name" => "weight",
			"value"		  => array( '100' => '100','200' => '200','300' => '300','400' => '400','500' => '500','600' => '600','700' => '700','800' => '800','900' => '900' ),
			"std"		  => "400"
           ),
		   array(
            "type" => "textfield",    
			"group" => "Design Options",			
            "heading" => __( "Heading Letter Spacing", "modern" ),
            "param_name" => "spacing",
			"description" => __("Please enter number if you need custom letter spacing (Ex: 1,2). This space will be in Modern automatically, So do not add px after number.","modern")
           ),
		   array(
				"type" => "attach_image",
				"group" => "Design Options",
				"heading" => __("Background Image", "modern"),
				"param_name" => "back_img",
			),
			array(
				"type" => "dropdown",
				"group" => "Design Options",
				"heading" => __("Image Overlay", "modern"),
				"param_name" => "overlay",
				"value" => array( 'On' => 'on','Off' => 'off' )
			),
			array(
				"type" => "colorpicker",
				"group" => "Design Options",
				"heading" => __("Overlay Color", "modern"),
				"param_name" => "overlay_color",
				"dependency" => array(
						 'element' => 'overlay',
						 'value' =>'on',
				)
			),
			array(
				"type" => "dropdown",
				"group" => "Design Options",
				"heading" => __("Opacity", "modern"),
				"param_name" => "opacity",
				"value" => array( 'None' => 'none', '0.1' => '0.1','0.2' => '0.2','0.3' => '0.3','0.4' => '0.4','0.5' => '0.5','0.6' => '0.6','0.7' => '0.7','0.8' => '0.8','0.9' => '0.9' ),
				"dependency" => array(
						 'element' => 'overlay',
						 'value' =>'on',
				)
			),
			array(
				"type" => "dropdown",
				"group" => "Button Settings",
				"heading" => __("Default Button", "modern"),
				"param_name" => "button",
				"value" => array( 'On' => 'on','Off' => 'off' ),
				"std"   => "off",
			),
			array(
				"type" => "textfield",
				"group" => "Button Settings",
				"heading" => __("Button Text", "modern"),
				"param_name" => "btn_txt",
				"dependency" => array(
						 'element' => 'button',
						 'value' =>'on',
				)
			),
			array(
				"type" => "textfield",
				"group" => "Button Settings",
				"heading" => __("Button Link", "modern"),
				"param_name" => "btn_link",
				"dependency" => array(
						 'element' => 'button',
						 'value' =>'on',
				)
			),
			array(
				"type" => "colorpicker",
				"group" => "Button Settings",
				"heading" => __("Button Background Color", "modern"),
				"param_name" => "btn_back_clr",
				"dependency" => array(
						 'element' => 'button',
						 'value' =>'on',
				)
			),
			array(
				"type" => "colorpicker",
				"group" => "Button Settings",
				"heading" => __("Button  Text Color", "modern"),
				"param_name" => "btn_txt_clr",
				"dependency" => array(
						 'element' => 'button',
						 'value' =>'on',
				)
			),
			array(
				"type" => "colorpicker",
				"group" => "Button Settings",
				"heading" => __("Button  Border Color", "modern"),
				"param_name" => "btn_border_clr",
				"dependency" => array(
						 'element' => 'button',
						 'value' =>'on',
				)
			),
			array(
				"type" => "dropdown",
				"group" => "Button Settings",
				"heading" => __("Play Button", "modern"),
				"param_name" => "play_btn",
				"value" => array( 'On' => 'on','Off' => 'off' ),
				"std"   => "on",
			),
			array(
				"type" => "dropdown",
				"group" => "Button Settings",
				"heading" => __("Button Size", "modern"),
				"param_name" => "btn_size",
				"value" => array( 'Small' => 'small','Medium' => 'medium','Large' => 'large' ),
				"std"   => "small",
				"dependency" => array(
						 'element' => 'play_btn',
						 'value' =>'on',
				)
			),
			array(
				"type" => "dropdown",
				"group" => "Button Settings",
				"heading" => __("Icon Button Style", "modern"),
				"param_name" => "btn_style",
				"value" => array( 'Style1' => 'style1','Style2' => 'style2','Style3' => 'style3' ),
				"std"   => "style1",
				"dependency" => array(
						 'element' => 'play_btn',
						 'value' =>'on',
				)
			),
			array(
				"type" => "dropdown",
				"group" => "Button Settings",
				"heading" => __("Icon Type", "modern"),
				"param_name" => "icon_type",
				"value" => array( 'Default' => 'default','Custom' => 'custom' ),
				"std"   => "default",
				"dependency" => array(
						 'element' => 'play_btn',
						 'value' =>'on',
				)
			),
			array(
				"type" => "iconpicker",
				"group" => "Button Settings",
				"heading" => __("Icon", "modern"),
				"param_name" => "icon",
				"dependency" => array(
						 'element' => 'icon_type',
						 'value' =>'custom',
				)
			),
			array(
				"type" => "dropdown",
				"group" => "Button Settings",
				"heading" => __("Icon Button Action", "modern"),
				"param_name" => "btn_actn",
				"value" => array( 'Video Popup' => 'vid_pop','Custom Link' => 'custm_lnk' ),
				"std"   => "vid_pop",
				"dependency" => array(
						 'element' => 'play_btn',
						 'value' =>'on',
				)
			),
			array(
				"type" => "textfield",
				"group" => "Button Settings",
				"heading" => __("Video link", "modern"),
				"param_name" => "vid_link",
				"dependency" => array(
						 'element' => 'btn_actn',
						 'value' =>'vid_pop',
				),
				"description" => __("Put Youtube embed URL here.", "modern"),
			),
			array(
				"type" => "textfield",
				"group" => "Button Settings",
				"heading" => __("Add Link", "modern"),
				"param_name" => "custom_link",
				"dependency" => array(
						 'element' => 'btn_actn',
						 'value' =>'custm_lnk',
				)
			),
			array(
				"type" => "colorpicker",
				"group" => "Button Colors",
				"heading" => __("Icon Button Background Color", "modern"),
				"param_name" => "btn_back_color",
				"dependency" => array(
						 'element' => 'play_btn',
						 'value' =>'on',
				)
			),
			array(
				"type" => "colorpicker",
				"group" => "Button Colors",
				"heading" => __("Icon Color", "modern"),
				"param_name" => "btn_icon_color",
				"dependency" => array(
						 'element' => 'play_btn',
						 'value' =>'on',
				)
			),
			array(
				"type" => "colorpicker",
				"group" => "Button Colors",
				"heading" => __("Icon Button Border Color", "modern"),
				"param_name" => "btn_border_color",
				"dependency" => array(
						 'element' => 'play_btn',
						 'value' =>'on',
				)
			),
			array(
				"type" => "checkbox",
				"group" => "Button Colors",
				"heading" => __("Hover", "modern"),
				"param_name" => "hover_color",
				"dependency" => array(
						 'element' => 'play_btn',
						 'value' =>'on',
				)
			),
			array(
				"type" => "colorpicker",
				"group" => "Button Colors",
				"heading" => __("Button Background On Hover", "modern"),
				"param_name" => "hb_color",
				"dependency" => array(
						 'element' => 'hover_color',
						 'value' =>'true',
				)
			),
			array(
				"type" => "colorpicker",
				"group" => "Button Colors",
				"heading" => __("Button Icon On Hover", "modern"),
				"param_name" => "hi_color",
				"dependency" => array(
						 'element' => 'hover_color',
						 'value' =>'true',
				)
			),
			array(
				"type" => "colorpicker",
				"group" => "Button Colors",
				"heading" => __("Button Border On Hover", "modern"),
				"param_name" => "hbord_color",
				"dependency" => array(
						 'element' => 'hover_color',
						 'value' =>'true',
				)
			),
			array(
				"type" => "mt4_preview",  
				"group" => "Preview",
				"heading" => __( "All these styles are arranged in the form as listed in the dropdown.", "modern" ),
				"param_name" => "preview",
				"url" => $preview_path . 'call_to_action.jpg',
			),
		),
   ) );
   
/** 
 * Modern Theme Counters
*/  
   vc_map( array(
      "name" => __( "Counters", "modern" ),
      "base" => "modern_counters",
	  "as_parent" => array('only' => 'modern_counter_child'),
	  "category" => __('Modern Theme','modern'), 
	  "icon"	 => $icon_path . 'Counters.png',
      "params" => array(
		   array(
			"type" => "dropdown",
			"holder" => "div",           
			"heading" => __( "Counter Style", "modern" ),
			"param_name" => "counter_style",
			"value"		 => array( "Default" => "style1", "Number In Circle" => "style2", "Box Style" => "style3", "Bold Number Style" => "style4" )
           ),
		   array(
			"type" => "colorpicker",        
			"heading" => __( "Box Background", "modern" ),
			"param_name" => "box_back",
			"dependency"  => array(
				"element" => "counter_style",
				"value" => "style3",
			)
           ),
		   array(
            "type" => "dropdown",        
            "heading" => __( "Columns", "modern" ),
            "param_name" => "columns",
			"value"		 => array( "2 Columns" => "col2","3 Columns" => "col3","4 Columns" => "col4" ),
			"std"		 => "col4"
           ),
		   array(
            "type" => "textfield",      
            "heading" => __( "Speed", "modern" ),
            "param_name" => "speed",
			"std"		 => 4000
           ),
		   array(
            "type" => "colorpicker",
            "heading" => __( "Title Color", "modern" ),
            "param_name" => "title_color"
           ),
		   array(
            "type" => "colorpicker",
            "heading" => __( "Counter Number Color", "modern" ),
            "param_name" => "number_color"
           ),
		   array(
            "type" => "colorpicker",
            "heading" => __( "Circle Border Color", "modern" ),
            "param_name" => "crcl_brdr_color",
			"dependency"  => array(
				"element" => "counter_style",
				"value" => array("style2"),
			)
           ),
		   array(
            "type" => "colorpicker",
            "heading" => __( "Divider Color", "modern" ),
            "param_name" => "divider_color",
			"dependency"  => array(
				"element" => "counter_style",
				"value" => array("style2","style4"),
			)
           ),
		   array(
			"type" => "dropdown",     
			"heading" => __( "Background Style", "modern" ),
			"param_name" => "back_style",
			"value"		 => array( "Image" => "image", "Color" => "color" ),
			"description" => __("This option will not work for Style3.","modern"),
			"dependency"  => array(
				"element" => "counter_style",
				"value" => array("style1","style2","style4"),
			)
           ),
		   array(
            "type" => "attach_image",    
            "heading" => __( "Background Image", "modern" ),
            "param_name" => "back_img",
			"description" => __("Upload background image here.","modern"),
			"dependency"  => array(
				"element" => "back_style",
				"value" => "image",
			)
           ),
		   array(
            "type" => "dropdown",     
            "heading" => __( "Image Overlay", "modern" ),
            "param_name" => "overlay",
			"description" => __("Overlay on/off.","modern"),
			"value"		 => array( "On" => "on", "Off" => "off" ),
			"std"		 => "on",
			"dependency"  => array(
				"element" => "back_style",
				"value" => "image",
			)
           ),
		   array(
            "type" => "colorpicker",
            "heading" => __( "Overlay Color", "modern" ),
            "param_name" => "overlay_color",
			"dependency"  => array(
				"element" => "overlay",
				"value" => "on",
			)
           ),
		   array(
            "type" => "colorpicker",
            "heading" => __( "Background Color", "modern" ),
            "param_name" => "back_color",
			"dependency"  => array(
				"element" => "back_style",
				"value" => "color",
			)
           ),
		   array(
				"type" => "mt4_preview",  
				"group" => "Preview",
				"heading" => __( "All these styles are arranged in the form as listed in the dropdown.", "modern" ),
				"param_name" => "preview",
				"url" => $preview_path . 'counters.jpg',
			),
      ),
	  "js_view" => 'VcColumnView'
   ) );
   
	vc_map( array(
		"name" => __("Counter Child", "modern"),
		"base" => "modern_counter_child",
		"content_element" => true,
		"as_child" => array('only' => 'modern_counters'),
		"params" => array(
			array(
				"type" => "textfield",
				"heading" => __("Title", "modern"),
				"param_name" => "title"
			),
			array(
				"type" => "textfield",
				"heading" => __("Counter Number", "modern"),
				"param_name" => "number",
				"description" => __("Enter number here.", "modern")
			),
			array(
				"type" => "textfield",
				"heading" => __("Extra Symbol", "modern"),
				"param_name" => "sign",
				"description" => __("You can add some extra sign like +,% etc.", "modern")
			),
			array(
            "type" => "colorpicker",
            "heading" => __( "Extra Symbol Color", "modern" ),
            "param_name" => "sign_color",
           ),
		   array(
            "type" => "dropdown",     
            "heading" => __( "Icon", "modern" ),
            "param_name" => "icon_type",
			"value"		 => array( "Integrated" => "integrated", "Custom" => "custom" ),
			"std"		 => "integrated",
			"description" => __("Both icon styles will not work for counter Number In Circle style.", "modern")
           ),
		   array(
				"type" => "iconpicker",
				"heading" => __("Icon", "modern"),
				"param_name" => "icon",
				"dependency"  => array( "element" => "icon_type", "value" => "integrated" )
		  ),
		  array(
            "type" => "colorpicker",
            "heading" => __( "Icon Color", "modern" ),
            "param_name" => "icon_color",
			"dependency"  => array( "element" => "icon_type", "value" => "integrated" )
           ),
		  array(
				"type" => "attach_image",
				"heading" => __("Custom Icon", "modern"),
				"param_name" => "image",
				"description" => __("Upload image for icon.", "modern"),
				"dependency"  => array( "element" => "icon_type", "value" => "custom" )
		  ),
			
		)
	) );  
	if ( class_exists( 'WPBakeryShortCodesContainer' ) ) {
		class WPBakeryShortCode_modern_counters extends WPBakeryShortCodesContainer {
		}
	}
	if ( class_exists( 'WPBakeryShortCode' ) ) {
		class WPBakeryShortCode_modern_counter_child extends WPBakeryShortCode {
		}
	}
	
/** 
 * Modern Theme Image Slider
**/  
   vc_map( array(
      "name" => __( "Image Slider", "modern" ),
      "base" => "modern_img_slider",
	  "category" => __('Modern Theme','modern'), 
	  "icon"	 => $icon_path . 'Image_Slider.png',
      "params" => array(
		   array(
			"type" => "attach_images",
			"holder" => "div",           
			"heading" => __( "Upload Images", "modern" ),
			"param_name" => "images",
           ),
		   array(
			"type" => "checkbox",
			"holder" => "div",           
			"heading" => __( "Enable Arrow", "modern" ),
			"param_name" => "arrow_check",
			"std"		 => 'true'
           ),
		   array(
			"type" => "dropdown",
			"holder" => "div",           
			"heading" => __( "Arrow Style", "modern" ),
			"param_name" => "arrow_style",
			"value"		 => array( "Style1" => "style1", "Style2" => "style2", "Style3" => "style3",
									"Style4" => "style4", "Style5" => "style5", "Style6" => "style6" ),
			"dependency"  => array(
				"element" => "arrow_check",
				"value" => "true",
			)
           ),
		   array(
			"type" => "checkbox",
			"holder" => "div",           
			"heading" => __( "Autoplay", "modern" ),
			"param_name" => "autoplay",
           ),
		   array(
			"type" => "textfield",
			"heading" => __("Autoplay Speed", "modern"),
			"param_name" => "speed",
			"description" => __("Speed will be inb miliseconds like 1000 = 1s", "modern"),
			"std"		  => 2000,	
			"dependency" => array(
				 'element' => 'autoplay',
				 'value' => 'true',
			 )
		 ),
		 array(
			"type" => "mt4_preview",  
			"group" => "Preview",
			"heading" => __( "All these styles are arranged in the form as listed in the dropdown.", "modern" ),
			"param_name" => "preview",
			"url" => $preview_path . 'image_slider.jpg',
		),
      ),
   ) );
   
/** 
 * Modern Theme ZigZag Boxes
**/  
   vc_map( array(
      "name" => __( "Zigzag Boxes", "modern" ),
      "base" => "modern_zigzag_boxes",
	  "as_parent" => array('only' => 'modern_zigzag_box'),
	  "category" => __('Modern Theme','modern'), 
	  "icon"	 => $icon_path . 'Zig_Zag_Boxes.png',
      "params" => array(
		   array(
				"type" => "dropdown",
				"holder" => "div",           
				"heading" => __( "Style", "modern" ),
				"param_name" => "style",
				"value"		 => array( "Style1" => "style1", "Style2" => "style2" )
           ),
		   array(
				"type" => "colorpicker",
				"heading" => __("Odd Box Background Color", "modern"),
				"param_name" => "odd_back",
		   ),
		   array(
				"type" => "colorpicker",
				"heading" => __("Odd Box Text Color", "modern"),
				"param_name" => "odd_text",
		   ),
		   array(
				"type" => "colorpicker",
				"heading" => __("Even Box Background Color", "modern"),
				"param_name" => "even_back",
		   ),
		   array(
				"type" => "colorpicker",
				"heading" => __("Even Box Text Color", "modern"),
				"param_name" => "even_text",
		   ),
		   array(
				"type" => "mt4_preview",  
				"group" => "Preview",
				"heading" => __( "All these styles are arranged in the form as listed in the dropdown.", "modern" ),
				"param_name" => "preview",
				"url" => $preview_path . 'zigzag_box.jpg',
			),
      ),
	  "js_view" => 'VcColumnView'
   ) );
 
/** 
 * Modern Theme ZigZag Box
**/  
  vc_map( array(
		"name" => __("Box", "modern"),
		"base" => "modern_zigzag_box",
		"content_element" => true,
		"as_child" => array('only' => 'modern_zigzag_boxes'),
		"params" => array(
			array(
				"type" => "textfield",
				"heading" => __("Heading", "modern"),
				"param_name" => "head",
			),
			array(
				"type" => "textarea",
				"heading" => __("Description", "modern"),
				"param_name" => "desc",
			),
			array(
				"type" => "dropdown",
				"heading" => __("Box Icon", "modern"),
				"param_name" => "box_icon",
				"value"		=> array( "Integrated" => "integrated", "Custom" => "custom", ),
			),
			array(
				"type" => "iconpicker",
				"heading" => __("Icon", "modern"),
				"param_name" => "icon",
				"dependency" => array(
					 'element' => 'box_icon',
					 'value' =>'integrated',
				)
			),
			array(
				"type" => "attach_image",
				"heading" => __("Upload", "modern"),
				"param_name" => "image",
				"description" => __("You can upload custom image as icon.", "modern"),
				"dependency" => array(
					 'element' => 'box_icon',
					 'value' =>'custom',
				)
			),
			
		)
	) );  
	if ( class_exists( 'WPBakeryShortCodesContainer' ) ) {
		class WPBakeryShortCode_modern_zigzag_boxes extends WPBakeryShortCodesContainer {
		}
	}
	if ( class_exists( 'WPBakeryShortCode' ) ) {
		class WPBakeryShortCode_modern_zigzag_box extends WPBakeryShortCode {
		}
	} 
	
/** 
 * Modern Theme Process
**/  
   vc_map( array(
      "name" => __( "Process", "modern" ),
      "base" => "modern_process",
	  "as_parent" => array('only' => 'modern_process_child'),
	  "category" => __('Modern Theme','modern'), 
	  "icon"	 => $icon_path . 'Process.png',
      "params" => array(
		   array(
				"type" => "colorpicker",
				"heading" => __("Background Color First Section", "modern"),
				"param_name" => "first_back_clr",
			),
			array(
				"type" => "colorpicker",
				"heading" => __("Heading Color First Section", "modern"),
				"param_name" => "first_head_clr",
			),
			array(
				"type" => "colorpicker",
				"heading" => __("Text Color First Section", "modern"),
				"param_name" => "first_text_clr",
			),
			array(
				"type" => "colorpicker",
				"heading" => __("Background Color Second Section", "modern"),
				"param_name" => "second_back_clr",
			),
			array(
				"type" => "colorpicker",
				"heading" => __("Heading Color Second Section", "modern"),
				"param_name" => "second_head_clr",
			),
			array(
				"type" => "colorpicker",
				"heading" => __("Text Color Second Section", "modern"),
				"param_name" => "second_text_clr",
			),
			array(
				"type" => "textfield",
				"heading" => __("Heading", "modern"),
				"param_name" => "head"
			),
			array(
				"type" => "textarea",
				"heading" => __("Description", "modern"),
				"param_name" => "desc",
				"description" => __("Description about section", "modern")
			),
			array(
				"type" => "mt4_preview",  
				"group" => "Preview",
				"param_name" => "preview",
				"url" => $preview_path . 'process.jpg',
			),
      ),
	  "js_view" => 'VcColumnView'
   ) );
 
/** 
 * Modern Theme Process Child
**/  
  vc_map( array(
		"name" => __("Add", "modern"),
		"base" => "modern_process_child",
		"content_element" => true,
		"as_child" => array('only' => 'modern_process'),
		"description" => __("You can add only 4 elements.", "modern"),
		"params" => array(
			array(
				"type" => "dropdown",
				"heading" => __("Logo", "modern"),
				"param_name" => "logo",
				"description" => __("select logo type", "modern"),
				"value"		  => array( "Icon" => "icon_type", "Image" => "image_type")
			),
			array(
				"type" => "iconpicker",
				"heading" => __("Icon", "modern"),
				"param_name" => "icon",
				"dependency" => array(
					"element" => "logo",
					"value" => "icon_type",
				)
			),
			array(
				"type" => "attach_image",
				"heading" => __("Image", "modern"),
				"param_name" => "image",
				"dependency" => array(
					"element" => "logo",
					"value" => "image_type",
				)
			),
			array(
				"type" => "textfield",
				"heading" => __("Heading", "modern"),
				"param_name" => "head"
			),
			array(
				"type" => "textfield",
				"heading" => __("Heading Link", "modern"),
				"param_name" => "link",
				"description" => __("You can add link to the heading.", "modern")
			),
			array(
				"type" => "textarea",
				"heading" => __("Description", "modern"),
				"param_name" => "desc"
			),
		)
	) );  
	if ( class_exists( 'WPBakeryShortCodesContainer' ) ) {
		class WPBakeryShortCode_modern_process extends WPBakeryShortCodesContainer {
		}
	}
	if ( class_exists( 'WPBakeryShortCode' ) ) {
		class WPBakeryShortCode_modern_process_child extends WPBakeryShortCode {
		}
	}
		
/** 
 * Modern Theme Empty Spacer
**/  
   vc_map( array(
      "name" => __( "Empty Spacer", "modern" ),
      "base" => "modern_spacer",
	  "category" => __('Modern Theme','modern'),
	  "icon"	 => $icon_path . 'Empty_Spacer.png',
      "params" => array(
		   array(
				"type" => "textfield",
				"holder" => "div",
				"group" => "Desktop",
				"heading" => __("Height", "modern"),
				"param_name" => "desk_hegiht",
				"value" => "35px",
				"description" => __("Add height for empty space. Please don't add any css unit after the value because it will be automatically calculate in px.", "modern"),
			),
			array(
				"type" => "textfield",
				"group" => "Laptop",
				"heading" => __("Height", "modern"),
				"param_name" => "lap_hegiht",
				"description" => __("Add height for empty space. Please don't add any css unit after the value because it will be automatically calculate in px.", "modern"),
			),
			array(
				"type" => "textfield",
				"group" => "Tablet",
				"heading" => __("Height", "modern"),
				"param_name" => "tab_hegiht",
				"description" => __("Add height for empty space. Please don't add any css unit after the value because it will be automatically calculate in px.", "modern"),
			),
			array(
				"type" => "textfield",
				"group" => "Mobile",
				"heading" => __("Height", "modern"),
				"param_name" => "mob_hegiht",
				"description" => __("Add height for empty space. Please don't add any css unit after the value because it will be automatically calculate in px.", "modern"),
			),
      )
   ) );
   
/** 
 * Modern Theme Jumbotron
**/  
   vc_map( array(
      "name" => __( "Jumbotron", "modern" ),
      "base" => "modern_jumbotron",
	  "category" => __('Modern Theme','modern'),
	  "icon"	 => $icon_path . 'Jombotron.png',
      "params" => array(
		   array(
				"type" => "textfield",
				"heading" => __("Heading", "modern"),
				"param_name" => "heading"
		   ),
		   array(
				"type" => "textarea",
				"heading" => __("Description", "modern"),
				"param_name" => "desc"
		   ),
		   array(
				"type" => "textfield",
				"heading" => __("Bedge Text", "modern"),
				"param_name" => "bedge_text"
		   ),
		   array(
				"type" => "colorpicker",
				"group" => "Design Options",
				"heading" => __("Background Color", "modern"),
				"param_name" => "back_color",
			),
			array(
				"type" => "colorpicker",
				"group" => "Design Options",
				"heading" => __("Text Color", "modern"),
				"param_name" => "text_color",
			),
			array(
				"type" => "checkbox",
				"group" => "Design Options",
				"heading" => __("Box Border",'modern'),
				"param_name" => "box_border"
			),
			array(
				"type" => "dropdown", 
				"group" => "Design Options",					
				"heading" => __( "Box Border Style", "modern" ),
				"param_name" => "box_border_style",
				"value"		  => array( "Solid" => 'solid', "Dashed" => "dashed", "Dotted" => "dotted", "Double" => "double", "Groove" => "groove", "Inset" => "inset", "Outset" => "outset" ),
				"std"	=> 'solid',
				"dependency" => array(
					 'element' => 'box_border',
					 'value' =>'true',
				 ),
			),
			array(
				"type" => "textfield",
				"group" => "Design Options",
				"heading" => __("Border Width",'modern'),
				"param_name" => "border_width",
				"value"		 => '1',
				"dependency" => array(
					 'element' => 'box_border',
					 'value' =>'true',
				 ),
				"description" => __("Please enter numeric value here.",'modern')
			),
			array(
				"type" => "textfield",
				"group" => "Design Options",
				"heading" => __("Border Radius",'modern'),
				"param_name" => "border_radius",
				"dependency" => array(
					 'element' => 'box_border',
					 'value' =>'true',
				 ),
				"value" => __("20px 20px 20px 20px",'modern'),
				"description" => __("You can change each of the number individually like 5px 10px 5px 10px. Please don't add comma(,) between the values, always keep empty space in between them.",'modern')
			),
			array(
				"type" => "colorpicker",
				"group" => "Design Options",
				"heading" => __("Border Color",'modern'),
				"param_name" => "border_color",
				"dependency" => array(
					 'element' => 'box_border',
					 'value' =>'true',
				 )
			),
			array(
				  'type' => 'checkbox',
				  "group" => "Design Options",
				  'heading' => "Box Shadow",
				  'param_name' => 'box_shadow',
				  'description' => __( "Enable box shadow.", "modern" )
				),
				array(
				  "type" => "textfield",
				  "group" => "Design Options",
				  "heading" => __("Shadow Options",'modern'),
				  "param_name" => "shadow_options",
				  "value" => __("0px 4px 27px 0px #1917177d",'modern'),
				  "description" => __("You can change default values according to your need.",'modern'),
				  "dependency" => array(
					 'element' => 'box_shadow',
					 'value' =>'true',
				 ),
				),
			array(
				"type" => "dropdown",
				"group" => "Bedge Style",
				"heading" => __("Alginment", "modern"),
				"param_name" => "alignment",
				"value"		  => array( "Left" => "left", "Right" => "right", "Top" => "top", "Bottom" => "bottom")
			),
			array(
				"type" => "colorpicker",
				"group" => "Bedge Style",	
				"heading" => __( "Text Color", "modern" ),
				"param_name" => "badge_txt_clr",
			  ),
			array(
				"type" => "dropdown",  
				"group" => "Bedge Style",
				"heading" => __( "Background Color Style", "modern" ),
				"param_name" => "back_color_style",
				"value"		  => array( "Solid" => 'solid', "Gradient" => "gradient" ),
				'std'         => 'solid',
			 ),
			 array(
				"type" => "colorpicker",  
				"group" => "Bedge Style",		
				"heading" => __( "Background Color", "modern" ),
				"param_name" => "bedge_back_color",
				"dependency" => array(
					 'element' => 'back_color_style',
					 'value' =>'solid',
				 ),
			  ),
			  array(
				"type" => "colorpicker",
				"group" => "Bedge Style",	
				"heading" => __( "Gradient Color 1", "modern" ),
				"param_name" => "back_color1",
				"dependency" => array(
					 'element' => 'back_color_style',
					 'value' =>'gradient',
				 ),
			  ),
			  array(
				"type" => "colorpicker",
				"group" => "Bedge Style",	
				"heading" => __( "Gradient Color 2", "modern" ),
				"param_name" => "back_color2",
				"dependency" => array(
					 'element' => 'back_color_style',
					 'value' =>'gradient',
				 ),
			  ),
			  array(
				"type" => "textfield",
				"group" => "Bedge Style",	
				"heading" => __("Percent One",'modern'),
				"param_name" => "back_percent1",
				"dependency" => array(
					 'element' => 'back_color_style',
					 'value' =>'gradient',
				 ),
				"description" => __("Please enter percentage value here(Ex: 20,30,100,do not add % sign after the value).",'modern')
			 ),
			 array(
				"type" => "textfield",
				"group" => "Bedge Style",
				"heading" => __("Percent Two",'modern'),
				"param_name" => "back_percent2",
				"dependency" => array(
					 'element' => 'back_color_style',
					 'value' =>'gradient',
				 ),
				"description" => __("Please enter percentage value here(Ex: 20,30,100,do not add % sign after the value).",'modern')
			 ),
			 array(
				"type" => "dropdown",   
				"group" => "Bedge Style",					
				"heading" => __( "Gradient Type", "modern" ),
				"param_name" => "back_gradient_type",
				"dependency" => array(
					 'element' => 'back_color_style',
					 'value' =>'gradient',
				 ),
				"value"		  => array( "Vertical" => 'vertical', "Horizontal" => "horizontal", "Diagonal Up/Diagonal Down" => "diago_up_down" ),
			 ),
			 array(
				"type" => "textfield",
				"group" => "Bedge Style",
				"heading" => __("Degree",'modern'),
				"param_name" => "back_grad_degree",
				"dependency" => array(
					 'element' => 'back_gradient_type',
					 'value' =>'diago_up_down',
				 ),
				"description" => __("Please enter the degree of angle, Ex: 20,30,45(Do not add any suffix).Both +ve and -ve numbers are acceptable here.",'modern')
			 ),
			 array(
				"type" => "mt4_preview",  
				"group" => "Preview",
				"heading" => __( "All these styles are arranged in the form as listed in the dropdown.", "modern" ),
				"param_name" => "preview",
				"url" => $preview_path . 'jumbotron.jpg',
			),
		)
   ) );  

/** 
 * Modern Theme Notification Box
**/  
   vc_map( array(
      "name" => __( "Notification Box", "modern" ),
      "base" => "modern_notification",
	  "category" => __('Modern Theme','modern'),
	  "icon"	 => $icon_path . 'Notification_Box.png',
      "params" => array(
		  array(
				"type" => "dropdown",
				"holder" => "div",
				"heading" => __("Style", "modern"),
				"param_name" => "style",
				"value"		 => array( "Style1" => "style1", "Style2" => "style2", "Style3" => "style3" )
		  ),	
		  array(
				"type" => "textarea_html",
				"heading" => __("Description", "modern"),
				"param_name" => "content"
		   ),
		   array(
				"type" => "attach_image",
				"heading" => __("Upload Image", "modern"),
				"param_name" => "image"
		   ),
		   array(
				"type" => "checkbox",
				"heading" => __("Icon Postion Right", "modern"),
				"param_name" => "position_right"
		   ),
		   array(
				"type" => "colorpicker",
				"group" => "Design Options",
				"heading" => __("Background Color", "modern"),
				"param_name" => "back_color",
			),
			array(
				"type" => "colorpicker",
				"group" => "Design Options",
				"heading" => __("Text Color", "modern"),
				"param_name" => "text_color",
			),
			array(
			"type" => "dropdown", 
			"group" => "Border",					
			"heading" => __( "Box Border", "modern" ),
			"param_name" => "border",
			"value"		  => array( "On" => 'on', "Off" => "off" ),
			"std"	=> 'off',
			 ), 
			 array(
				"type" => "dropdown", 
				"group" => "Border",					
				"heading" => __( "Border Style", "modern" ),
				"param_name" => "border_style",
				"value"		  => array( "Solid" => 'solid', "Dashed" => "dashed", "Dotted" => "dotted", "Double" => "double", "Groove" => "groove", "Inset" => "inset", "Outset" => "outset" ),
				"std"	=> 'solid',
				"dependency" => array(
					 'element' => 'border',
					 'value' =>'on',
				 ),
			 ),
			 array(
				"type" => "textfield",
				"group" => "Border",
				"heading" => __("Border Width",'modern'),
				"param_name" => "border_width",
				"dependency" => array(
					 'element' => 'border',
					 'value' =>'on',
				 ),
				"description" => __("Don't add suffix like px.",'modern')
			 ),
			 array(
				"type" => "colorpicker",
				"group" => "Border",
				"heading" => __("Border Color",'modern'),
				"param_name" => "border_color",
				"dependency" => array(
					 'element' => 'border',
					 'value' =>'on',
				 ),
			 ),
			 array(
				"type" => "textfield",
				"group" => "Border",
				"heading" => __("Border Radius",'modern'),
				"param_name" => "border_radius",
				"dependency" => array(
					 'element' => 'border',
					 'value' =>'on',
				 ),
				"value" => __("0px 0px 0px 0px",'modern'),
				"description" => __("You can change each of the number individually like 5px 10px 5px 10px. Please don't add comma(,) between the values, always keep empty space in between them.",'modern')
			 ),
			 array(
					"type" => "mt4_preview",  
					"group" => "Preview",
					"heading" => __( "All these styles are arranged in the form as listed in the dropdown.", "modern" ),
					"param_name" => "preview",
					"url" => $preview_path . 'notifications.jpg',
				),
		)
   ) );

/** 
 * Modern Theme About Author
**/  
   vc_map( array(
      "name" => __( "About Author", "modern" ),
      "base" => "modern_about_author",
	  "category" => __('Modern Theme','modern'),
	  "icon"	 => $icon_path . 'About_Author.png',
      "params" => array(
		   array(
				"type" => "dropdown",
				"heading" => __("Style", "modern"),
				"param_name" => "style",
				"value" => array( 'Style1' => 'style1','Style2' => 'style2','Style3' => 'style3','Style4' => 'style4', 'Style5' => 'style5' ),
				"description" => __("Select Style", "modern"),
		   ),	
		   array(
				"type" => "attach_image",
				"heading" => __("Upload Image", "modern"),
				"param_name" => "image",
				"description" => __("Author Photo", "modern"),
		   ),
		   array(
				"type" => "textfield",
				"heading" => __("Name", "modern"),
				"param_name" => "name"
		   ),
		   array(
				"type" => "textfield",
				"heading" => __("Designation", "modern"),
				"param_name" => "desi"
		   ),
		   array(
				"type" => "textfield",
				"heading" => __("Facebook ID", "modern"),
				"param_name" => "fb_id"
		   ),
		   array(
				"type" => "textfield",
				"heading" => __("Skype ID", "modern"),
				"param_name" => "skype_id"
		   ),
		   array(
			"type" => "dropdown",  
			"group" => "Design Options",
			"heading" => __( "Color Style", "modern" ),
			"param_name" => "color_style",
			"value"		  => array( "Solid" => 'solid', "Gradient" => "gradient" ),
			'std'         => 'solid',
			"description" => __("","modern")
		 ),
		 array(
			"type" => "colorpicker",  
			"group" => "Design Options",		
			"heading" => __( "Background Color", "modern" ),
			"param_name" => "back_color",
			"dependency" => array(
				 'element' => 'color_style',
				 'value' =>'solid',
			 ),
			"description" => __("","modern")
		  ),
		  array(
			"type" => "colorpicker",
			"group" => "Design Options",	
			"heading" => __( "Gradient Color 1", "modern" ),
			"param_name" => "grad_color1",
			"dependency" => array(
				 'element' => 'color_style',
				 'value' =>'gradient',
			 ),
			"description" => __("","modern")
		  ),
		  array(
			"type" => "colorpicker",
			"group" => "Design Options",	
			"heading" => __( "Gradient Color 2", "modern" ),
			"param_name" => "grad_color2",
			"dependency" => array(
				 'element' => 'color_style',
				 'value' =>'gradient',
			 ),
		  ),
		  array(
			"type" => "textfield",
			"group" => "Design Options",	
			"heading" => __("Percent One",'modern'),
			"param_name" => "percent1",
			"dependency" => array(
				 'element' => 'color_style',
				 'value' =>'gradient',
			 ),
			"description" => __("Please enter percentage value here(Ex: 20,30,100,do not add % sign after the value).",'modern')
		 ),
		 array(
			"type" => "textfield",
			"group" => "Design Options",
			"heading" => __("Percent Two",'modern'),
			"param_name" => "percent2",
			"dependency" => array(
				 'element' => 'color_style',
				 'value' =>'gradient',
			 ),
			"description" => __("Please enter percentage value here(Ex: 20,30,100,do not add % sign after the value).",'modern')
		 ),
		 array(
			"type" => "dropdown",   
			"group" => "Design Options",					
			"heading" => __( "Gradient Type", "modern" ),
			"param_name" => "gradient_type",
			"dependency" => array(
				 'element' => 'color_style',
				 'value' =>'gradient',
			 ),
			"value"		  => array( "Vertical" => 'vertical', "Horizontal" => "horizontal", "Diagonal Up/Diagonal Down" => "diago_up_down" ),
		 ),
		 array(
			"type" => "textfield",
			"group" => "Design Options",
			"heading" => __("Degree",'modern'),
			"param_name" => "degree",
			"dependency" => array(
				 'element' => 'gradient_type',
				 'value' =>'diago_up_down',
			 ),
			"description" => __("Please enter the degree of angle, Ex: 20,30,45(Do not add any suffix).Both +ve and -ve numbers are acceptable here.",'modern')
		 ),
		   array(
				"type" => "colorpicker",
				"group" => "Design Options",
				"heading" => __("Box Border Color", "modern"),
				"param_name" => "border_color",
		  ),
		  array(
				"type" => "colorpicker",
				"group" => "Design Options",
				"heading" => __("Facbook Icon Background Color", "modern"),
				"param_name" => "fb_back_color",
		  ),
		  array(
				"type" => "colorpicker",
				"group" => "Design Options",
				"heading" => __("Skype Icon Background Color", "modern"),
				"param_name" => "sky_back_color",
		  ),
		  array(
				"type" => "colorpicker",
				"group" => "Design Options",
				"heading" => __("Heading Color", "modern"),
				"param_name" => "head_color",
		  ),
		  array(
				"type" => "colorpicker",
				"group" => "Design Options",
				"heading" => __("Text Color", "modern"),
				"param_name" => "text_color",
		  ),
		  array(
					"type" => "mt4_preview",  
					"group" => "Preview",
					"heading" => __( "All these styles are arranged in the form as listed in the dropdown.", "modern" ),
					"param_name" => "preview",
					"url" => $preview_path . 'author.jpg',
				),
		)
   ) );
   
/** 
 * Modern Theme Package
**/  
   vc_map( array(
      "name" => __( "Package", "modern" ),
      "base" => "modern_package",
	  "category" => __('Modern Theme','modern'),
	  "icon"	 => $icon_path . 'Package.png',
      "params" => array(
		   array(
				"type" => "textarea_html",
				"heading" => __("Package Description", "modern"),
				"param_name" => "content"
		   ),
		   array(
				"type" => "colorpicker",
				"heading" => __("Box Background Color", "modern"),
				"param_name" => "back_color",
		   ),
		   array(
				"type" => "colorpicker",
				"heading" => __("Box Text Color", "modern"),
				"param_name" => "text_color",
		   ),
		   array(
				"type" => "textfield",
				"heading" => __("Package Price", "modern"),
				"param_name" => "price"
		   ),
		   array(
				"type" => "textfield",
				"heading" => __("Package Sub Text", "modern"),
				"param_name" => "sub_text"
		   ),
		   array(
				"type" => "colorpicker",
				"heading" => __("Package Background Color", "modern"),
				"param_name" => "package_back_color",
		   ),
		   array(
				"type" => "colorpicker",
				"heading" => __("Package Text Color", "modern"),
				"param_name" => "package_text_color",
		   ),
		   array(
				"type" => "dropdown",
				"heading" => __("Price Box Position", "modern"),
				"param_name" => "position",
				"value" => array( 'Left' => 'left','Right' => 'right' ),
				"description" => __("Select Position", "modern"),
		   ),
		   array(
				"type" => "mt4_preview",  
				"group" => "Preview",
				"heading" => __( "All these styles are arranged in the form as listed in the dropdown.", "modern" ),
				"param_name" => "preview",
				"url" => $preview_path . 'package.jpg',
			),
		)
   ) );

/** 
 * Modern Theme Circular Boxes
**/  
   vc_map( array(
      "name" => __( "Circular Boxes", "modern" ),
      "base" => "modern_circular_boxes",
	  "as_parent" => array('only' => 'modern_circular_child'),
	  "category" => __('Modern Theme','modern'),
	  "icon"	 => $icon_path . 'Circular_Boxes.png',
      "params" => array(
		array(
				"type" => "colorpicker",
				"heading" => __("Background Color", "modern"),
				"param_name" => "back_color",
		   ),
		),
		array(
			"type" => "mt4_preview",  
			"group" => "Preview",
			"param_name" => "preview",
			"url" => $preview_path . 'circular_box_design.jpg',
		),
		"js_view" => 'VcColumnView'
   ) );   
   
   vc_map( array(
		"name" => __("Add Box", "modern"),
		"base" => "modern_circular_child",
		"content_element" => true,
		"as_child" => array('only' => 'modern_circular_boxes'),
		"params" => array(
			 array(
				"type" => "textfield",
				"heading" => __("Box Title",'modern'),
				"param_name" => "box_title"
			),
			array(
				"type" => "colorpicker",
				"heading" => __("Title Color", "modern"),
				"param_name" => "title_color",
		   ),
		   array(
				"type" => "colorpicker",
				"heading" => __("Number Color", "modern"),
				"param_name" => "num_color",
		   ),
		   array(
				"type" => "attach_image",
				"heading" => __("Background Image", "modern"),
				"param_name" => "back_image",
		   ),
		)
	) );  
	if ( class_exists( 'WPBakeryShortCodesContainer' ) ) {
		class WPBakeryShortCode_modern_circular_boxes extends WPBakeryShortCodesContainer {
		}
	}
	if ( class_exists( 'WPBakeryShortCode' ) ) {
		class WPBakeryShortCode_modern_circular_child extends WPBakeryShortCode {
		}
	}
	
/** 
 * Modern Theme Testimonial Box
**/  
   vc_map( array(
      "name" => __( "Testimonial Box", "modern" ),
      "base" => "modern_testimonial_box",
	  "category" => __('Modern Theme','modern'),
	  "icon"	 => $icon_path . 'Testimonial_Box.png',
      "params" => array(
		   array(
				"type" => "attach_image",
				"heading" => __("Client Photo", "modern"),
				"param_name" => "client_img"
		   ),
		   array(
				"type" => "textfield",
				"holder" => "div",
				"heading" => __("Client Name", "modern"),
				"param_name" => "name"
		   ),
		   array(
				"type" => "textfield",
				"heading" => __("Designation", "modern"),
				"param_name" => "desi"
		   ),
		   array(
				"type" => "textarea",
				"heading" => __("Description", "modern"),
				"param_name" => "desc"
		   ),
		   array(
				"type" => "dropdown",
				"heading" => __("Style", "modern"),
				"param_name" => "style",
				"value" => array( 'Simple Box' => 'style1','Box With Quote Icon Bottom' => 'style2','Box With Quote Icon Top' => 'style3','Box With Bottom Image' => 'style4' )
		   ),
		  array(
			"type" => "dropdown",  
			"group" => "Design Options",
			"heading" => __( "Color Style", "modern" ),
			"param_name" => "color_style",
			"value"		  => array( "Solid" => 'solid', "Gradient" => "gradient" ),
			'std'         => 'solid',
			"description" => __("","modern")
		 ),
		 array(
			"type" => "colorpicker",  
			"group" => "Design Options",		
			"heading" => __( "Background Color", "modern" ),
			"param_name" => "back_color",
			"dependency" => array(
				 'element' => 'color_style',
				 'value' =>'solid',
			 ),
			"description" => __("","modern")
		  ),
		  array(
			"type" => "colorpicker",
			"group" => "Design Options",	
			"heading" => __( "Gradient Color 1", "modern" ),
			"param_name" => "grad_color1",
			"dependency" => array(
				 'element' => 'color_style',
				 'value' =>'gradient',
			 ),
			"description" => __("","modern")
		  ),
		  array(
			"type" => "colorpicker",
			"group" => "Design Options",	
			"heading" => __( "Gradient Color 2", "modern" ),
			"param_name" => "grad_color2",
			"dependency" => array(
				 'element' => 'color_style',
				 'value' =>'gradient',
			 ),
		  ),
		  array(
			"type" => "textfield",
			"group" => "Design Options",	
			"heading" => __("Percent One",'modern'),
			"param_name" => "percent1",
			"dependency" => array(
				 'element' => 'color_style',
				 'value' =>'gradient',
			 ),
			"description" => __("Please enter percentage value here(Ex: 20,30,100,do not add % sign after the value).",'modern')
		 ),
		 array(
			"type" => "textfield",
			"group" => "Design Options",
			"heading" => __("Percent Two",'modern'),
			"param_name" => "percent2",
			"dependency" => array(
				 'element' => 'color_style',
				 'value' =>'gradient',
			 ),
			"description" => __("Please enter percentage value here(Ex: 20,30,100,do not add % sign after the value).",'modern')
		 ),
		 array(
			"type" => "dropdown",   
			"group" => "Design Options",					
			"heading" => __( "Gradient Type", "modern" ),
			"param_name" => "gradient_type",
			"dependency" => array(
				 'element' => 'color_style',
				 'value' =>'gradient',
			 ),
			"value"		  => array( "Vertical" => 'vertical', "Horizontal" => "horizontal", "Diagonal Up/Diagonal Down" => "diago_up_down" ),
		 ),
		 array(
			"type" => "textfield",
			"group" => "Design Options",
			"heading" => __("Degree",'modern'),
			"param_name" => "degree",
			"dependency" => array(
				 'element' => 'gradient_type',
				 'value' =>'diago_up_down',
			 ),
			"description" => __("Please enter the degree of angle, Ex: 20,30,45(Do not add any suffix).Both +ve and -ve numbers are acceptable here.",'modern')
		 ),
		 array(
			"type" => "colorpicker",  
			"group" => "Design Options",		
			"heading" => __( "Heading Color", "modern" ),
			"param_name" => "head_color",
		  ),
		  array(
			"type" => "colorpicker",  
			"group" => "Design Options",		
			"heading" => __( "Text Color", "modern" ),
			"param_name" => "text_color",
		  ),
		  array(
			"type" => "checkbox",  
			"group" => "Design Options",		
			"heading" => __( "Border", "modern" ),
			"param_name" => "border",
		  ),
		  array(
			"type" => "colorpicker",  
			"group" => "Design Options",		
			"heading" => __( "Border Color", "modern" ),
			"param_name" => "border_color",
			"dependency" => array(
				 'element' => 'border',
				 'value' =>'true',
			 ),
		  ),
		  array(
			"type" => "textfield",
			"group" => "Design Options",
			"heading" => __("Border Radius",'modern'),
			"param_name" => "border_radius",
			"dependency" => array(
				 'element' => 'border',
				 'value' =>'true',
			 ),
			"value" => __("0px 0px 0px 0px",'modern'),
			"description" => __("You can change each of the number individually like 5px 10px 5px 10px. Please don't add comma(,) between the values, always keep empty space in between them.",'modern')
		 ),
		 array(
			"type" => "checkbox",  
			"group" => "Design Options",		
			"heading" => __( "Shadow", "modern" ),
			"param_name" => "shadow",
		  ),
		  array(
			"type" => "colorpicker",  
			"group" => "Design Options",		
			"heading" => __( "Shadow Color", "modern" ),
			"param_name" => "shadow_color",
			"dependency" => array(
				 'element' => 'shadow',
				 'value' =>'true',
			 ),
		  ),
		  array(
				"type" => "mt4_preview",  
				"group" => "Preview",
				"heading" => __( "All these styles are arranged in the form as listed in the dropdown.", "modern" ),
				"param_name" => "preview",
				"url" => $preview_path . 'testimonial_box.jpg',
			),
		),
   ) );
   
/** 
 * Modern Theme Training Video
**/  
   vc_map( array(
      "name" => __( "Training Video", "modern" ),
      "base" => "modern_traning_video",
	  "category" => __('Modern Theme','modern'),
	  "icon"	 => $icon_path . 'Training_Videos.png',
      "params" => array(
		   array(
				"type" => "attach_image",
				"heading" => __("Preview Image", "modern"),
				"param_name" => "preview"
		   ),
		   array(
				"type" => "textarea",
				"heading" => __("Short Description", "modern"),
				"param_name" => "desc"
		   ),
		    array(
				"type" => "textfield",
				"holder" => "div",
				"heading" => __("Video Number", "modern"),
				"param_name" => "number",
				"description" => __("It will show as number of video.","modern")
		   ),
		   array(
			"type" => "dropdown",				
			"heading" => __( "Video Alignment", "modern" ),
			"param_name" => "alignment",
			"value"		 => array( "Left" => 'left', "Right" => "right" ),
		   ),
		   array(
			"type" => "dropdown",  
			"group" => "Box",
			"heading" => __( "Color Style", "modern" ),
			"param_name" => "color_style",
			"value"		  => array( "Solid" => 'solid', "Gradient" => "gradient" ),
			'std'         => 'solid',
		 ),
		 array(
			"type" => "colorpicker",  
			"group" => "Box",		
			"heading" => __( "Background Color", "modern" ),
			"param_name" => "back_color",
			"dependency" => array(
				 'element' => 'color_style',
				 'value' =>'solid',
			 ),
		  ),
		  array(
			"type" => "colorpicker",
			"group" => "Box",	
			"heading" => __( "Gradient Color 1", "modern" ),
			"param_name" => "grad_color1",
			"dependency" => array(
				 'element' => 'color_style',
				 'value' =>'gradient',
			 ),
		  ),
		  array(
			"type" => "colorpicker",
			"group" => "Box",	
			"heading" => __( "Gradient Color 2", "modern" ),
			"param_name" => "grad_color2",
			"dependency" => array(
				 'element' => 'color_style',
				 'value' =>'gradient',
			 ),
		  ),
		  array(
			"type" => "textfield",
			"group" => "Box",	
			"heading" => __("Percent One",'modern'),
			"param_name" => "percent1",
			"dependency" => array(
				 'element' => 'color_style',
				 'value' =>'gradient',
			 ),
			"description" => __("Please enter percentage value here(Ex: 20,30,100,do not add % sign after the value).",'modern')
		 ),
		 array(
			"type" => "textfield",
			"group" => "Box",
			"heading" => __("Percent Two",'modern'),
			"param_name" => "percent2",
			"dependency" => array(
				 'element' => 'color_style',
				 'value' =>'gradient',
			 ),
			"description" => __("Please enter percentage value here(Ex: 20,30,100,do not add % sign after the value).",'modern')
		 ),
		 array(
			"type" => "dropdown",   
			"group" => "Box",					
			"heading" => __( "Gradient Type", "modern" ),
			"param_name" => "gradient_type",
			"dependency" => array(
				 'element' => 'color_style',
				 'value' =>'gradient',
			 ),
			"value"		  => array( "Vertical" => 'vertical', "Horizontal" => "horizontal", "Diagonal Up/Diagonal Down" => "diago_up_down" ),
		 ),
		 array(
			"type" => "textfield",
			"group" => "Box",
			"heading" => __("Degree",'modern'),
			"param_name" => "degree",
			"dependency" => array(
				 'element' => 'gradient_type',
				 'value' =>'diago_up_down',
			 ),
			"description" => __("Please enter the degree of angle, Ex: 20,30,45(Do not add any suffix).Both +ve and -ve numbers are acceptable here.",'modern')
		  ),		 
		  array(
			"type" => "colorpicker",  
			"group" => "Box",		
			"heading" => __( "Box Text Color", "modern" ),
			"param_name" => "txt_color",
		  ),
		  array(
			"type" => "colorpicker",  
			"group" => "Box",		
			"heading" => __( "Arrow Color", "modern" ),
			"param_name" => "arrow_color",
		  ),
		array(
			"type" => "dropdown",
			"group" => "Button Settings",
			"heading" => __("Button Size", "modern"),
			"param_name" => "btn_size",
			"value" => array( 'Small' => 'small','Medium' => 'medium','Large' => 'large' ),
			"std"   => "small",
			"dependency" => array(
					 'element' => 'play_btn',
					 'value' =>'on',
			)
		),
		array(
			"type" => "dropdown",
			"group" => "Button Settings",
			"heading" => __("Icon Button Style", "modern"),
			"param_name" => "btn_style",
			"value" => array( 'Style1' => 'style1','Style2' => 'style2','Style3' => 'style3' ),
			"std"   => "style1",
			"dependency" => array(
					 'element' => 'play_btn',
					 'value' =>'on',
			)
		),
		array(
			"type" => "textfield",
			"group" => "Button Settings",
			"heading" => __("Video link", "modern"),
			"param_name" => "vid_link",
		),
		array(
			"type" => "colorpicker",
			"group" => "Button Colors",
			"heading" => __("Icon Button Background Color", "modern"),
			"param_name" => "btn_back_color",
			"dependency" => array(
					 'element' => 'play_btn',
					 'value' =>'on',
			)
		),
		array(
			"type" => "colorpicker",
			"group" => "Button Colors",
			"heading" => __("Icon Color", "modern"),
			"param_name" => "btn_icon_color",
			"dependency" => array(
					 'element' => 'play_btn',
					 'value' =>'on',
			)
		),
		array(
			"type" => "colorpicker",
			"group" => "Button Colors",
			"heading" => __("Icon Button Border Color", "modern"),
			"param_name" => "btn_border_color",
			"dependency" => array(
					 'element' => 'play_btn',
					 'value' =>'on',
			)
		),
		array(
			"type" => "checkbox",
			"group" => "Button Colors",
			"heading" => __("Hover", "modern"),
			"param_name" => "hover_color",
			"dependency" => array(
					 'element' => 'play_btn',
					 'value' =>'on',
			)
		),
		array(
			"type" => "colorpicker",
			"group" => "Button Colors",
			"heading" => __("Button Background On Hover", "modern"),
			"param_name" => "hb_color",
			"dependency" => array(
					 'element' => 'hover_color',
					 'value' =>'true',
			)
		),
		array(
			"type" => "colorpicker",
			"group" => "Button Colors",
			"heading" => __("Button Icon On Hover", "modern"),
			"param_name" => "hi_color",
			"dependency" => array(
					 'element' => 'hover_color',
					 'value' =>'true',
			)
		),
		array(
			"type" => "colorpicker",
			"group" => "Button Colors",
			"heading" => __("Button Border On Hover", "modern"),
			"param_name" => "hbord_color",
			"dependency" => array(
					 'element' => 'hover_color',
					 'value' =>'true',
			)
		),
		array(
			"type" => "mt4_preview",  
			"group" => "Preview",
			"param_name" => "preview",
			"url" => $preview_path . 'training_video.jpg',
		),
		),
   ) );
   
/** 
 * Modern Theme FAQ
**/  
   vc_map( array(
      "name" => __( "FAQ", "modern" ),
      "base" => "modern_faq",
	  "category" => __('Modern Theme','modern'),
	  "icon"	 => $icon_path . 'Faq.png',
      "params" => array(
		   array(
			"type" => "dropdown",				
			"heading" => __( "Style", "modern" ),
			"param_name" => "style",
			"value"		 => array( "Box With Header" => 'style1', "Box With Icon" => "style2" ),
		   ),
		   array(
				"type" => "textfield",
				"holder" => "div",
				"heading" => __("Heading", "modern"),
				"param_name" => "heading"
		   ),
		   array(
				"type" => "textarea_html",
				"heading" => __("Description", "modern"),
				"param_name" => "content"
		   ),
		   array(
			"type" => "colorpicker",  
			"group" => "Design Options",		
			"heading" => __( "Heading Background Color", "modern" ),
			"param_name" => "back_color",
			"dependency" => array(
					 'element' => 'style',
					 'value' =>'style1',
				 ),
		  ),
		  array(
			"type" => "colorpicker",  
			"group" => "Design Options",		
			"heading" => __( "Heading Text Color", "modern" ),
			"param_name" => "txt_color",
			"dependency" => array(
					 'element' => 'style',
					 'value' =>'style1',
				 ),
		  ),
		  array(
			"type" => "colorpicker",  
			"group" => "Design Options",		
			"heading" => __( "Heading Shadow Color", "modern" ),
			"param_name" => "shadow_color",
			"dependency" => array(
					 'element' => 'style',
					 'value' =>'style1',
				 ),
		  ),
		  array(
			"type" => "colorpicker",  
			"group" => "Design Options",		
			"heading" => __( "Icon Background Color", "modern" ),
			"param_name" => "icon_back",
			"dependency" => array(
					 'element' => 'style',
					 'value' =>'style2',
				 ),
		  ),
		  array(
			"type" => "colorpicker",  
			"group" => "Design Options",		
			"heading" => __( "Icon Color", "modern" ),
			"param_name" => "icon_color",
			"dependency" => array(
					 'element' => 'style',
					 'value' =>'style2',
				 ),
		  ),
		  array(
			"type" => "mt4_preview",  
			"group" => "Preview",
			"heading" => __( "All these styles are arranged in the form as listed in the dropdown.", "modern" ),
			"param_name" => "preview",
			"url" => $preview_path . 'faq.jpg',
		  ),
   ) )
   );

/** 
 * Modern Theme Accordion
**/  
   vc_map( array(
      "name" => __( "Accordion", "modern" ),
      "base" => "modern_accordion",
	  "as_parent" => array('only' => 'modern_accordion_child'),
	  "category" => __('Modern Theme','modern'),
	  "icon"	 => $icon_path . 'accordion.png',
      "params" => array(
		   	 array(
				"type"	 	 => "textfield",
				"heading" 	 => __( "Heading Font Size", "modern" ),
				"param_name" => "font_size",
				"description" => __("Please enter number if you need custom size (Ex: 20,30). This size will be in Modern automatically.",'modern')
			 ),
			 array(
				"type" => "dropdown",
				"heading" => __( "Icon Background", "modern" ),
				"param_name" => "color_style",
				"value"		  => array( "Solid" => 'solid', "Gradient" => "gradient" ),
				'std'         => 'solid',
			 ),
			 array(
				"type" => "colorpicker",		
				"heading" => __( "Background Color", "modern" ),
				"param_name" => "back_color",
				"dependency" => array(
					 'element' => 'color_style',
					 'value' =>'solid',
				 ),
			  ),
			  array(
				"type" => "colorpicker",
				"heading" => __( "Gradient Color 1", "modern" ),
				"param_name" => "grad_color1",
				"dependency" => array(
					 'element' => 'color_style',
					 'value' =>'gradient',
				 ),
			  ),
			  array(
				"type" => "colorpicker",
				"heading" => __( "Gradient Color 2", "modern" ),
				"param_name" => "grad_color2",
				"dependency" => array(
					 'element' => 'color_style',
					 'value' =>'gradient',
				 ),
			  ),
			  array(
				"type" => "textfield",	
				"heading" => __("Percent One",'modern'),
				"param_name" => "percent1",
				"dependency" => array(
					 'element' => 'color_style',
					 'value' =>'gradient',
				 ),
				"description" => __("Please enter percentage value here(Ex: 20,30,100,do not add % sign after the value).",'modern')
			 ),
			 array(
				"type" => "textfield",
				"heading" => __("Percent Two",'modern'),
				"param_name" => "percent2",
				"dependency" => array(
					 'element' => 'color_style',
					 'value' =>'gradient',
				 ),
				"description" => __("Please enter percentage value here(Ex: 20,30,100,do not add % sign after the value).",'modern')
			 ),
			 array(
				"type" => "dropdown",				
				"heading" => __( "Gradient Type", "modern" ),
				"param_name" => "gradient_type",
				"dependency" => array(
					 'element' => 'color_style',
					 'value' =>'gradient',
				 ),
				"value"		  => array( "Vertical" => 'vertical', "Horizontal" => "horizontal", "Diagonal Up/Diagonal Down" => "diago_up_down" ),
			 ),
			 array(
				"type" => "textfield",
				"heading" => __("Degree",'modern'),
				"param_name" => "degree",
				"dependency" => array(
					 'element' => 'gradient_type',
					 'value' =>'diago_up_down',
				 ),
				"description" => __("Please enter the degree of angle, Ex: 20,30,45(Do not add any suffix).Both +ve and -ve numbers are acceptable here.",'modern')
			 ),	
			 array(
				"type" => "colorpicker",
				"heading" => __( "Icon Color", "modern" ),
				"param_name" => "icon_color",
			  ),
			 array(
				"type" => "colorpicker",
				"heading" => __( "Heading Color", "modern" ),
				"param_name" => "head_color",
			 ),
			 array(
					"type" => "mt4_preview",  
					"group" => "Preview",
					"heading" => __( "All these styles are arranged in the form as listed in the dropdown.", "modern" ),
					"param_name" => "preview",
					"url" => $preview_path . 'accordion.jpg',
				),
		),
		"js_view" => 'VcColumnView'
   ) );   
   
   vc_map( array(
		"name" => __("Add Description", "modern"),
		"base" => "modern_accordion_child",
		"content_element" => true,
		"as_child" => array('only' => 'modern_accordion'),
		"params" => array(
			 array(
				"type" => "textfield",
				"heading" => __("Heading",'modern'),
				"param_name" => "heading"
			),
			array(
				"type" => "textarea_html",
				"heading" => __("Description", "modern"),
				"param_name" => "content",
		    ),
			array(
				"type" => "checkbox",
				"heading" => __("Default Show", "modern"),
				"param_name" => "default_show",
		    ),
		)
	) );  
	if ( class_exists( 'WPBakeryShortCodesContainer' ) ) {
		class WPBakeryShortCode_modern_accordion extends WPBakeryShortCodesContainer {
		}
	}
	if ( class_exists( 'WPBakeryShortCode' ) ) {
		class WPBakeryShortCode_modern_accordion_child extends WPBakeryShortCode {
		}
	}
	
/** 
 * Modern Theme About Us
**/  	
   vc_map( array(
		"name" => __("About Us", "modern"),
		"base" => "modern_about_us",
		"category" => __('Modern Theme','modern'),
		"icon"	 => $icon_path . 'about-us.png',
		"params" => array(
			array(
				"type" => "attach_image",
				"heading" => __("Upload Image",'modern'),
				"param_name" => "image"
			),
			array(
				"type" => "textfield",
				"holder" => "div",
				"heading" => __("Heading",'modern'),
				"param_name" => "head"
			),
			array(
				"type" => "textarea_html",
				"heading" => __("Description", "modern"),
				"param_name" => "content",
		    ),
			array(
				"type" => "textfield",
				"heading" => __("Button Text", "modern"),
				"param_name" => "btn_txt",
		    ),
			array(
				"type" => "textfield",
				"heading" => __("Button Link", "modern"),
				"param_name" => "btn_link",
		    ),
			//Design
			array(
				"type" => "colorpicker",
				"group" => "Design Options",
				"heading" => __( "Heading Color", "modern" ),
				"param_name" => "head_color",
			 ),
			 array(
				"type" => "colorpicker",
				"group" => "Design Options",
				"heading" => __( "Border Color", "modern" ),
				"param_name" => "border_color",
			 ),
			 array(
				"type" => "colorpicker",
				"group" => "Design Options",
				"heading" => __( "Link Color", "modern" ),
				"param_name" => "link_color",
			 ),
			 array(
				"type" => "colorpicker",
				"group" => "Design Options",
				"heading" => __( "Link hover Color", "modern" ),
				"param_name" => "link_hover_color",
			 ),
			 array(
				"type" => "mt4_preview",  
				"group" => "Preview",
				"param_name" => "preview",
				"url" => $preview_path . 'about_us.jpg',
			),
		)
	) ); 	
	
/** 
 * Modern Theme Contact Info
**/  	
   vc_map( array(
		"name" => __("Contact Info", "modern"),
		"base" => "modern_contact_info",
		"category" => __('Modern Theme','modern'),
		"icon"	 => $icon_path . 'Contact-information.png',
		"params" => array(
			array(
				"type" => "textfield",
				"holder" => "div",
				"heading" => __("Contact Number",'modern'),
				"param_name" => "number"
			),
			array(
				"type" => "textfield",
				"heading" => __("Email",'modern'),
				"param_name" => "email"
			),
			array(
				"type" => "textfield",
				"heading" => __("Address",'modern'),
				"param_name" => "address"
			),
			array(
				"type" => "colorpicker",
				"group" => "Design Options",
				"heading" => __( "Text Color", "modern" ),
				"param_name" => "text_color",
			 ),
			 array(
				"type" => "colorpicker",
				"group" => "Design Options",
				"heading" => __( "Text hover Color", "modern" ),
				"param_name" => "text_hover_color",
			 ),
			 array(
				"type" => "mt4_preview",  
				"group" => "Preview",
				"param_name" => "preview",
				"url" => $preview_path . 'contact_info.jpg',
			),
		)
	) );
	
/** 
 * Modern Theme Guarantee Box
**/  	
   vc_map( array(
		"name" => __("Guarantee Box", "modern"),
		"base" => "modern_guarantee_box",
		"category" => __('Modern Theme','modern'),
		"icon"	 => $icon_path . 'Guarantee-Box.png',
		"params" => array(
			array(
				"type" => "attach_image",
				"heading" => __("Guarantee Image",'modern'),
				"param_name" => "image"
			),
			array(
				"type" => "dropdown",					
				"heading" => __( "Image Alignment", "modern" ),
				"param_name" => "img_align",
				"value"		  => array( "Left Corner" => 'left_corner', "Top Left Corner" => "top_left_corner", "Top Right Corner" => "top_right_corner" ),
				"std"	=> 'left_corner',
			 ), 
			array(
				"type" => "textarea_html",
				"holder" => "div",
				"heading" => __("Description",'modern'),
				"param_name" => "content"
			),
			array(
				"type" => "colorpicker",
				"group" => "Design Options",
				"heading" => __("Box Color",'modern'),
				"param_name" => "box_color"
			),
			array(
				"type" => "dropdown", 
				"group" => "Design Options",					
				"heading" => __( "Border", "modern" ),
				"param_name" => "border",
				"value"		  => array( "On" => 'on', "Off" => "off" ),
				"std"	=> 'off',
			 ), 
			 array(
				"type" => "dropdown", 
				"group" => "Design Options",					
				"heading" => __( "Border Style", "modern" ),
				"param_name" => "border_style",
				"value"		  => array( "Solid" => 'solid', "Dashed" => "dashed", "Dotted" => "dotted", "Double" => "double", "Groove" => "groove", "Inset" => "inset", "Outset" => "outset" ),
				"std"	=> 'solid',
				"dependency" => array(
					 'element' => 'border',
					 'value' =>'on',
				 ),
			 ),
			 array(
				"type" => "textfield",
				"group" => "Design Options",
				"heading" => __("Border Width",'modern'),
				"param_name" => "border_width",
				"dependency" => array(
					 'element' => 'border',
					 'value' =>'on',
				 ),
				"description" => __("Don't add suffix like px.",'modern')
			 ),
			 array(
				"type" => "colorpicker",
				"group" => "Design Options",
				"heading" => __("Border Color",'modern'),
				"param_name" => "border_color",
				"dependency" => array(
					 'element' => 'border',
					 'value' =>'on',
				 ),
			 ),
			array(
				"type" => "textfield",
				"group" => "Design Options",
				"heading" => __("Border Radius",'modern'),
				"param_name" => "border_radius",
				"dependency" => array(
					 'element' => 'border',
					 'value' =>'on',
				 ),
				"value" => __("0px 0px 0px 0px",'modern'),
				"description" => __("You can change each of the number individually like 5px 10px 5px 10px. Please don't add comma(,) between the values, always keep empty space in between them.",'modern')
			 ),
			 array(
				"type" => "mt4_preview",  
				"group" => "Preview",				
				"param_name" => "preview",
				"url" => $preview_path . 'guarantee_box.jpg',
			),
		)
	) );
	
/** 
 * Modern Theme Poster
**/  	
   vc_map( array(
		"name" => __("Poster", "modern"),
		"base" => "modern_poster",
		"category" => __('Modern Theme','modern'),
		"icon"	 => $icon_path . 'poster.png',
		"params" => array(
			array(
				"type" => "attach_image",
				"heading" => __("Poster Image",'modern'),
				"param_name" => "image"
			),
			array(
				"type" => "textfield",
				"heading" => __("Heading",'modern'),
				"param_name" => "heading"
			),
			array(
				"type" => "textarea",
				"heading" => __("Description",'modern'),
				"param_name" => "desc"
			),
			array(
				"type" => "textfield",
				"heading" => __("Support Number",'modern'),
				"param_name" => "number"
			),
			array(
				"type" => "textfield",
				"heading" => __("Support Text",'modern'),
				"param_name" => "supp_text"
			),
			array(
				"type" => "textfield",
				"heading" => __("Button Text",'modern'),
				"param_name" => "btn_text"
			),
			array(
				"type" => "textfield",
				"heading" => __("Button Link",'modern'),
				"param_name" => "btn_link"
			),
			array(
				"type" => "colorpicker",
				"group" => "Design Options",
				"heading" => __("Box Color",'modern'),
				"param_name" => "box_color"
			),
			array(
				"type" => "colorpicker",
				"group" => "Design Options",
				"heading" => __("Support Background Color",'modern'),
				"param_name" => "supp_back_color"
			),
			array(
				"type" => "colorpicker",
				"group" => "Design Options",
				"heading" => __("Text Color",'modern'),
				"param_name" => "txt_color"
			),
			array(
				"type" => "colorpicker",
				"group" => "Button Color",
				"heading" => __("Button Background",'modern'),
				"param_name" => "btn_back_clr"
			),
			array(
				"type" => "colorpicker",
				"group" => "Button Color",
				"heading" => __("Button Text Color",'modern'),
				"param_name" => "btn_txt_color"
			),
			array(
				"type" => "colorpicker",
				"group" => "Button Color",
				"heading" => __("Button Border Color",'modern'),
				"param_name" => "bbo_color"
			),
			array(
				"type" => "colorpicker",
				"group" => "Button Color",
				"heading" => __("Button Background Color On Hover",'modern'),
				"param_name" => "bbh_color"
			),
			array(
				"type" => "colorpicker",
				"group" => "Button Color",
				"heading" => __("Button Text Color On Hover",'modern'),
				"param_name" => "bth_color"
			),
			array(
				"type" => "colorpicker",
				"group" => "Button Color",
				"heading" => __("Button Border Color On Hover",'modern'),
				"param_name" => "bboh_color"
			),
			array(
				"type" => "mt4_preview",  
				"group" => "Preview",
				"param_name" => "preview",
				"url" => $preview_path . 'poster.jpg',
			),
		)
	) );
	
/** 
 * Modern Theme Key Heading
**/  	
   vc_map( array(
		"name" => __("Key Heading", "modern"),
		"base" => "modern_key_heading",
		"category" => __('Modern Theme','modern'),
		"icon"	 => $icon_path . 'key-heading.png',
		"params" => array(
			array(
				"type" => "textfield",
				"heading" => __("Main Heading",'modern'),
				"param_name" => "main_head"
			),
			array(
				"type" => "textfield",
				"heading" => __("Box Number",'modern'),
				"param_name" => "box_number"
			),
			array(
				"type" => "textfield",
				"heading" => __("Box Heading",'modern'),
				"param_name" => "box_head"
			),
			array(
				"type" => "dropdown",
				"heading" => __( "Box Alignment", "modern" ),
				"param_name" => "alignment",
				"value"		  => array( "Left" => 'left', "Right" => "right" ),
				'std'         => 'left',
			 ),
			array(
				"type" => "colorpicker",  
				"group" => "Design Options",		
				"heading" => __( "Main Heading Background Color", "modern" ),
				"param_name" => "main_head_back_color",
			),
			array(
				"type" => "colorpicker",  
				"group" => "Design Options",		
				"heading" => __( "Main Heading Text Color", "modern" ),
				"param_name" => "main_head_txt_color",
			),
			array(
				"type" => "dropdown",  
				"group" => "Design Options",
				"heading" => __( "Background Color Style", "modern" ),
				"param_name" => "box_color_style",
				"value"		  => array( "Solid" => 'solid', "Gradient" => "gradient" ),
				'std'         => 'solid',
			 ),
			 array(
				"type" => "colorpicker",  
				"group" => "Design Options",		
				"heading" => __( "Background Color", "modern" ),
				"param_name" => "box_back_color",
				"dependency" => array(
					 'element' => 'box_color_style',
					 'value' =>'solid',
				 ),
			  ),
			  array(
				"type" => "colorpicker",
				"group" => "Design Options",	
				"heading" => __( "Gradient Color 1", "modern" ),
				"param_name" => "back_color1",
				"dependency" => array(
					 'element' => 'box_color_style',
					 'value' =>'gradient',
				 ),
			  ),
			  array(
				"type" => "colorpicker",
				"group" => "Design Options",	
				"heading" => __( "Gradient Color 2", "modern" ),
				"param_name" => "back_color2",
				"dependency" => array(
					 'element' => 'box_color_style',
					 'value' =>'gradient',
				 ),
			  ),
			  array(
				"type" => "textfield",
				"group" => "Design Options",	
				"heading" => __("Percent One",'modern'),
				"param_name" => "back_percent1",
				"dependency" => array(
					 'element' => 'box_color_style',
					 'value' =>'gradient',
				 ),
				"description" => __("Please enter percentage value here(Ex: 20,30,100,do not add % sign after the value).",'modern')
			 ),
			 array(
				"type" => "textfield",
				"group" => "Design Options",
				"heading" => __("Percent Two",'modern'),
				"param_name" => "back_percent2",
				"dependency" => array(
					 'element' => 'box_color_style',
					 'value' =>'gradient',
				 ),
				"description" => __("Please enter percentage value here(Ex: 20,30,100,do not add % sign after the value).",'modern')
			 ),
			 array(
				"type" => "dropdown",   
				"group" => "Design Options",					
				"heading" => __( "Gradient Type", "modern" ),
				"param_name" => "back_gradient_type",
				"dependency" => array(
					 'element' => 'box_color_style',
					 'value' =>'gradient',
				 ),
				"value"		  => array( "Vertical" => 'vertical', "Horizontal" => "horizontal", "Diagonal Up/Diagonal Down" => "diago_up_down" ),
			 ),
			 array(
				"type" => "textfield",
				"group" => "Design Options",
				"heading" => __("Degree",'modern'),
				"param_name" => "back_grad_degree",
				"dependency" => array(
					 'element' => 'back_gradient_type',
					 'value' =>'diago_up_down',
				 ),
				"description" => __("Please enter the degree of angle, Ex: 20,30,45(Do not add any suffix).Both +ve and -ve numbers are acceptable here.",'modern')
			 ),
			 array(
				"type" => "colorpicker",
				"group" => "Design Options",	
				"heading" => __( "Box Text Color", "modern" ),
				"param_name" => "box_txt_color",
			  ),
			  array(
				"type" => "checkbox", 
				"group" => "Shadow",	
				"heading" => __( "Enable Shadow", "modern" ),
				"param_name" => "box_shadow",
			 ),
			 array(
				"type" => "textfield", 
				"group" => "Shadow",	
				"heading" => __( "Shadow Options", "modern" ),
				"param_name" => "shadow_options",
				"value" => __("0px 4px 27px 0px #1917177d",'modern'),
				"description" => __("You can change default values according to your need.",'modern'),
				"dependency" => array(
					 'element' => 'box_shadow',
					 'value' =>'true',
				 )
			 ),
			 array(
				"type" => "mt4_preview",  
				"group" => "Preview",
				"param_name" => "preview",
				"url" => $preview_path . 'key_headings.jpg',
			),
		 )
	) );
	
/** 
 * Modern Theme Social Icons
**/  	
   vc_map( array(
		"name" => __("Social Icons", "modern"),
		"base" => "modern_social_icons",
		"category" => __('Modern Theme','modern'),
		"icon"	 => $icon_path . 'social-icon.png',
		"params" => array(
			array(
				"type" => "textfield",
				"heading" => __("Facebook",'modern'),
				"param_name" => "facebook",
				"description" => "https://www.facebook.com/",
			),
			array(
				"type" => "textfield",
				"heading" => __("Twitter",'modern'),
				"param_name" => "twitter",
				"description" => "https://twitter.com/",
			),
			array(
				"type" => "textfield",
				"heading" => __("Google Plus",'modern'),
				"param_name" => "google_plus",
				"description" => "https://plus.google.com",
			),
			array(
				"type" => "textfield",
				"heading" => __("Youtube",'modern'),
				"param_name" => "youtube",
				"description" => "https://www.youtube.com/",
			),
			array(
				"type" => "textfield",
				"heading" => __("Linkedin",'modern'),
				"param_name" => "linkedin",
				"description" => "https://in.linkedin.com/",
			),
			array(
				"type" => "textfield",
				"heading" => __("Pinterest",'modern'),
				"param_name" => "pinterest",
				"description" => "https://www.pinterest.co.uk/",
			),
			array(
				"type" => "textfield",
				"heading" => __("Vine",'modern'),
				"param_name" => "vine",
				"description" => "https://vine.co/",
			),
			array(
				"type" => "textfield",
				"heading" => __("Instagram",'modern'),
				"param_name" => "instagram",
				"description" => "https://www.instagram.com/",
			),
			array(
				"type" => "textfield",
				"heading" => __("Tumblr",'modern'),
				"param_name" => "tumblr",
				"description" => "https://www.tumblr.com/",
			),
			array(
				"type" => "textfield",
				"heading" => __("Flickr",'modern'),
				"param_name" => "flickr",
				"description" => "https://www.flickr.com/",
			),
			array(
				"type" => "textfield",
				"heading" => __("Vimeo",'modern'),
				"param_name" => "vimeo",
				"description" => "https://vimeo.com/",
			),
			array(
				"type" => "textfield",
				"heading" => __("Dribbble",'modern'),
				"param_name" => "dribbble",
				"description" => "https://dribbble.com/",
			),
			
			array(
				"type" => "colorpicker",
				"group" => "Icon Color",
				"heading" => __("Background Color", "modern"),
				"param_name" => "back_color",
			),
			array(
				"type" => "colorpicker",
				"group" => "Icon Color",
				"heading" => __("Icon Color", "modern"),
				"param_name" => "icon_color"
			),
			array(
				"type" => "checkbox",
				"group" => "Icon Color",
				"heading" => __("Hover", "modern"),
				"param_name" => "hover_color"
			),
			array(
				"type" => "colorpicker",
				"group" => "Icon Color",
				"heading" => __("Background On Hover", "modern"),
				"param_name" => "back_ho_color",
				"dependency" => array(
					 'element' => 'hover_color',
					 'value' =>'true',
				)
			),
			array(
				"type" => "colorpicker",
				"group" => "Icon Color",
				"heading" => __("Icon On Hover", "modern"),
				"param_name" => "icon_ho_color",
				"dependency" => array(
					 'element' => 'hover_color',
					 'value' =>'true',
				)
			),
			array(
			"type" => "dropdown", 
			"group" => "Border",					
			"heading" => __( "Icon Border", "modern" ),
			"param_name" => "border",
			"value"		  => array( "On" => 'on', "Off" => "off" ),
			"std"	=> 'off',
		 ), 
		 array(
			"type" => "dropdown", 
			"group" => "Border",					
			"heading" => __( "Border Style", "modern" ),
			"param_name" => "border_style",
			"value"		  => array( "Solid" => 'solid', "Dashed" => "dashed", "Dotted" => "dotted", "Double" => "double", "Groove" => "groove", "Inset" => "inset", "Outset" => "outset" ),
			"std"	=> 'solid',
			"dependency" => array(
				 'element' => 'border',
				 'value' =>'on',
			 ),
		 ),
		 array(
			"type" => "textfield",
			"group" => "Border",
			"heading" => __("Border Width",'modern'),
			"param_name" => "border_width",
			"dependency" => array(
				 'element' => 'border',
				 'value' =>'on',
			 ),
			"description" => __("Don't add suffix like px.",'modern')
		 ),
		 array(
			"type" => "colorpicker",
			"group" => "Border",
			"heading" => __("Border Color",'modern'),
			"param_name" => "border_color",
			"dependency" => array(
				 'element' => 'border',
				 'value' =>'on',
			 ),
		 ),
		 array(
			"type" => "colorpicker",
			"group" => "Border",
			"heading" => __("Border Color On Hover",'modern'),
			"param_name" => "boh_color",
			"dependency" => array(
				 'element' => 'border',
				 'value' =>'on',
			 ),
		 ),
		 array(
			"type" => "textfield",
			"group" => "Border",
			"heading" => __("Border Radius",'modern'),
			"param_name" => "border_radius",
			"dependency" => array(
				 'element' => 'border',
				 'value' =>'on',
			 ),
			"value" => __("0px 0px 0px 0px",'modern'),
			"description" => __("You can change each of the number individually like 5px 10px 5px 10px. Please don't add comma(,) between the values, always keep empty space in between them.",'modern')
		 ),
		 array(
				"type" => "mt4_preview",  
				"group" => "Preview",
				"param_name" => "preview",
				"url" => $preview_path . 'social_icons.jpg',
			),
		 )
	) );
	
/** 
 * Modern Theme Google Map
**/  	
   vc_map( array(
		"name" => __("Google Map", "modern"),
		"base" => "modern_google_map",
		"category" => __('Modern Theme','modern'),
		"icon"	 => $icon_path . 'Google-map.png',
		"params" => array(
			array(
				"type" => "textfield",
				"heading" => __("Google Map API",'modern'),
				"param_name" => "api_key",
				"description" => __('<a href="https://developers.google.com/maps/documentation/javascript/get-api-key">Get Your API Key.</a>')
		    ),
			array(
				"type" => "dropdown",
				"heading" => __("Map Style",'modern'),
				"param_name" => "map_style",
				"value" => array("Simple" => "simple","Cluster" => "cluster"),
				"std"	=> 'simple',
			),
			array(
				"type" => "textfield",
				"heading" => __("Latitude And Longitude Of Location",'modern'),
				"param_name" => "simple_lat_long",
				"dependency" => array(
					 'element' => 'map_style',
					 'value' =>'simple',
				),
				"description" => __("Please enter Latitude and Longitude here. Format must be 51.508742,-0.120850",'modern')
		    ),
			array(
				"type" => "textfield",
				"heading" => __("Latitude and Longitude Of Center Location",'modern'),
				"param_name" => "cluster_center_ll",
				"dependency" => array(
					 'element' => 'map_style',
					 'value' =>'cluster',
				),
				"description" => __("Please enter Latitude and Longitude of the locatoin where you need cluster marker. Format must be 51.508742,-0.120850",'modern')
		    ),
			array(
				"type" => "textarea",
				"heading" => __("Latitude and Longitude",'modern'),
				"param_name" => "cluster_lat_long",
				"dependency" => array(
					 'element' => 'map_style',
					 'value' =>'cluster',
				),
				"description" => __("You can add multiple Latitude and Longitude here. Format must be {51.508742,-0.120850},{-33.718234,150.363181},{-33.727111,150.371124}",'modern')
		    ),
			array(
				"type" => "dropdown",
				"heading" => __("Map Type",'modern'),
				"param_name" => "map_type",
				"value" => array(
					"ROADMAP (normal, default 2D map)" => "ROADMAP",
					"SATELLITE (photographic map)" => "SATELLITE",
					"HYBRID (photographic map + roads and city names)" => "HYBRID",
					"TERRAIN (map with mountains, rivers, etc.)" => "TERRAIN",
				),
			),
			array(
				"type" => "textfield",
				"heading" => __("Map Zoom Level",'modern'),
				"param_name" => "map_zoom",
				"value" => "7",
				"description" => __("Please enter the number here. A bigger number will zoom out the map accordingly. Ex. 6,7,8 etc.",'modern')
			),
			array(
				"type" => "textfield",
				"heading" => __("Map Height",'modern'),
				"param_name" => "map_height",
				"value" => "500px",
				"description" => __("You can change the entered value as your need.",'modern')
			),
			array(
				"type" => "checkbox",
				"group" => __("Design Options",'modern'),
				"heading" => __("Labels Icon",'modern'),
				"param_name" => "labels_icon",				
			),
			array(
				"type" => "colorpicker",
				"group" => __("Design Options",'modern'),
				"heading" => __("Labels Color",'modern'),
				"param_name" => "labels_color",
				"value" => "#333333",
			),
			array(
				"type" => "colorpicker",
				"group" => __("Design Options",'modern'),
				"heading" => __("Label Stroke Color",'modern'),
				"param_name" => "strock_color",
				"value" => "",
				"description" => __("Always use matching color. If you are using dark color then use a dark color and if you are using light color then light.",'modern')
			),
			array(
				"type" => "colorpicker",
				"group" => __("Design Options",'modern'),
				"heading" => __("Water Color",'modern'),
				"param_name" => "water_color",
				"value" => "#e9e9e9",
			),
			array(
				"type" => "colorpicker",
				"group" => __("Design Options",'modern'),
				"heading" => __("Landscape Color",'modern'),
				"param_name" => "land_color",
				"value" => "#f5f5f5",
			),
			array(
				"type" => "colorpicker",
				"group" => __("Design Options",'modern'),
				"heading" => __("Road Color",'modern'),
				"param_name" => "road_color",
				"value" => "#ffffff",
			),
			array(
				"type" => "colorpicker",
				"group" => __("Design Options",'modern'),
				"heading" => __("Parks Color",'modern'),
				"param_name" => "park_color",
				"value" => "#dedede",
			),
			array(
				"type" => "colorpicker",
				"group" => __("Design Options",'modern'),
				"heading" => __("Administrative Area Color",'modern'),
				"param_name" => "adminis_color",
				"value" => "#fefefe",
			),
			// array(
				// "type" => "mt4_preview",  
				// "group" => "Preview",
				// "param_name" => "preview",
				// "url" => $preview_path . 'preview.jpg',
			// ),
		 )
	) );
	
/** 
 * Modern Theme Blog Posts
**/ 
$post_cats = get_categories();
$terms['All'] = 'all';
foreach( $post_cats as $cat ){
	$terms[$cat->name] = $cat->slug;
}
	vc_map( array(
		"name" => __("Blog Posts", "modern"),
		"base" => "modern_blog_posts",
		"category" => __('Modern Theme','modern'),
		"icon"	 => $icon_path . 'Blog.png',
		"params" => array(
			array(
				"type" => "dropdown",
				"holder" => "div",
				"heading" => __("Style",'modern'),
				"param_name" => "style",
				"value" => array( "Grid" => "grid", "Slider" => "slider" ),
			),
			array(
				"type" => "dropdown",
				"heading" => __("Columns",'modern'),
				"param_name" => "columns",
				"value" => array( "Column1" => "1", "Column2" => "2", "Column3" => "3", "Column4" => "4", "Column5" => "5" ),
				"std" => "3",
			),
			array(
				"type" => "textfield",
				"heading" => __("Number",'modern'),
				"param_name" => "number",
				"description" => __("Enter number of posts.",'modern'),
			),
			array(
				"type" => "dropdown",
				"holder" => "div",
				"heading" => __("Categories",'modern'),
				"param_name" => "post_cat",
				"value" => $terms
			),
			array(
				"type" => "dropdown",
				"heading" => __("Order by",'modern'),
				"param_name" => "order_by",
				"value" => array( "None" => "none", "ID" => "ID", "Title" => "title", "Date" => "date" ),
			),
			array(
				"type" => "dropdown",
				"heading" => __("Sort order",'modern'),
				"param_name" => "sorting",
				"value" => array( "Ascending" => "ASC", "Descending" => "DESC" ),
			),
			array(
				"type" => "checkbox",
				"heading" => __("Read More Link",'modern'),
				"param_name" => "read_more",
				"description" => __("Enable Read More Link.",'modern'),
			),
			array(
				"type" => "colorpicker",
				"heading" => __("Read More Color", "modern"),
				"param_name" => "read_clr",
				"dependency" => array(
					 'element' => 'read_more',
					 'value'   => 'true',
				 )
			 ),
			array(
				"type" => "colorpicker",
				"heading" => __("Read More Hover Color", "modern"),
				"param_name" => "read_ho_clr",
				"dependency" => array(
					 'element' => 'read_more',
					 'value'   => 'true',
				 )
			 ),
			array(
				"type" => "colorpicker",
				"group" => "Design",
				"heading" => __("Post Title Color", "modern"),
				"param_name" => "title_color"
			 ),
			 array(
				"type" => "colorpicker",
				"group" => "Design",
				"heading" => __("Post Title Hover Color", "modern"),
				"param_name" => "title_ho_color"
			 ),
			array(
				"type" => "dropdown",
				"group" => "Design",
				"heading" => __("Post Design",'modern'),
				"param_name" => "post_design",
				"value" => array( 
					"Post With Author Image" => "with_author_img",
					"Post With Highlighted Date" => "with_highlighted_date",
					"Post With View All Button" => "with_view_all"
				),
				"description" => __('If you are using Slider with the "Post With View All Button" then you have to select column5 for proper rendering.Also, View All button will not show with slider.','modern'),
			),
			array(
				"type" => "colorpicker",
				"group" => "Design",
				"heading" => __("Date Background Color", "modern"),
				"param_name" => "date_bak_clr",
				"dependency" => array(
					 'element' => 'post_design',
					 'value' => 'with_highlighted_date',
				 )
			 ),
			 array(
				"type" => "colorpicker",
				"group" => "Design",
				"heading" => __("Date Color", "modern"),
				"param_name" => "date_clr",
				"dependency" => array(
					 'element' => 'post_design',
					 'value' => 'with_highlighted_date',
				 )
			 ),
			array(
				"type" => "textfield",
				"group" => "Design",
				"heading" => __("Heading", "modern"),
				"param_name" => "heading",
				"dependency" => array(
					 'element' => 'post_design',
					 'value' => 'with_view_all',
				 )
			 ),
			array(
				"type" => "colorpicker",
				"group" => "Design",
				"heading" => __("Heading Background Color", "modern"),
				"param_name" => "head_back",
				"dependency" => array(
					 'element' => 'post_design',
					 'value' => 'with_view_all',
				 )
			 ),
			 array(
				"type" => "colorpicker",
				"group" => "Design",
				"heading" => __("Heading Text Color", "modern"),
				"param_name" => "txt_clr",
				"dependency" => array(
					 'element' => 'post_design',
					 'value' => 'with_view_all',
				 )
			 ),
			array(
				"type" => "textfield",
				"group" => "Slider Settings",
				"heading" => __("Slide To Scroll", "modern"),
				"param_name" => "slide_scroll",
				"description" => __("Please enter the number of slide to scroll on navigation.", "modern"),
				"std"		  => 1,
				"dependency" => array(
					 'element' => 'style',
					 'value' => 'slider',
				 )
			 ),
			array(
				"type" => "dropdown",
				"group" => "Slider Settings",
				"heading" => __("Dots", "modern"),
				"param_name" => "dots",
				"value" => array( 'On' => 'on','Off' => 'off' ),
				"std" => "on",
				"dependency" => array(
					 'element' => 'style',
					 'value' => 'slider',
				 ),
				"description" => __("On/Off dots.", "modern")
			),
			array(
				"type" => "colorpicker",
				"group" => "Slider Settings",	
				"heading" => __( "Dots Color", "modern" ),
				"param_name" => "dots_color",
				"dependency" => array(
					 'element' => 'dots',
					 'value' =>'on',
				 )
			),
			array(
				"type" => "dropdown",
				"group" => "Slider Settings",
				"heading" => __("Arrows", "modern"),
				"param_name" => "arrows",
				"value" => array( 'On' => 'on','Off' => 'off' ),
				"std" => "off",
				"dependency" => array(
					 'element' => 'style',
					 'value' => 'slider',
				 ),
				"description" => __("On/Off arrows.", "modern")
			),
			array(
				"type" => "colorpicker",
				"group" => "Slider Settings",
				"heading" => __("Arrow Background Color", "modern"),
				"param_name" => "arrow_back",
				"dependency" => array(
					 'element' => 'arrows',
					 'value' => 'on',
				 )
			),
			array(
				"type" => "colorpicker",
				"group" => "Slider Settings",
				"heading" => __("Arrow Icon Color", "modern"),
				"param_name" => "arrow_icon_clr",
				"description" => __("ArrowIcon color will not work with 'Post Style Highlighted Date' style.", "modern"),
				"dependency" => array(
					 'element' => 'arrows',
					 'value' => 'on',
				 )
			),
			array(
				"type" => "colorpicker",
				"group" => "Slider Settings",
				"heading" => __("Arrow Background Color On Hover", "modern"),
				"param_name" => "arrow_back_ho",
				"dependency" => array(
					 'element' => 'arrows',
					 'value' => 'on',
				 )
			),
			array(
				"type" => "colorpicker",
				"group" => "Slider Settings",
				"heading" => __("Arrow Icon Color On Hover", "modern"),
				"param_name" => "arrow_icon_clr_ho",
				"description" => __("ArrowIcon color will not work with 'Post Style Highlighted Date' style.", "modern"),
				"dependency" => array(
					 'element' => 'arrows',
					 'value' => 'on',
				 )
			),
			array(
				"type" => "dropdown",
				"group" => "Slider Settings",
				"heading" => __("Autoplay", "modern"),
				"param_name" => "autoplay",
				"description" => __("Autoplay on or off.", "modern"),
				"value" => array( 'On' => 'on','Off' => 'off' ),
				"std"   => "off",
				"dependency" => array(
					 'element' => 'style',
					 'value' => 'slider',
				 ),
			),
			array(
				"type" => "textfield",
				"group" => "Slider Settings",
				"heading" => __("Autoplay Speed", "modern"),
				"param_name" => "speed",
				"description" => __("Speed will be inb miliseconds like 1000 = 1s", "modern"),
				"std"		  => 2000,	
				"dependency" => array(
					 'element' => 'autoplay',
					 'value' =>'on',
				 )
			),
			array(
				"type" => "checkbox",
				"group" => "Post Data",
				"heading" => __("Enable/Disable Description", "modern"),
				"param_name" => "enable_desc",
				"std" => "true"
			),
			array(
				"type" => "checkbox",
				"group" => "Post Data",
				"heading" => __("Enable/Disable Date", "modern"),
				"param_name" => "enable_date"
			),
			
			array(
				"type" => "checkbox",
				"group" => "Post Data",
				"heading" => __("Enable/Disable Author Name", "modern"),
				"param_name" => "enable_author"
			),
			
			array(
				"type" => "checkbox",
				"group" => "Post Data",
				"heading" => __("Enable/Disable Comment Number", "modern"),
				"param_name" => "enable_comment"
			),
			array(
				"type" => "colorpicker",
				"group" => "Post Data",
				"heading" => __("Post Data Color", "modern"),
				"param_name" => "post_data_clr",
			),
			array(
				"type" => "colorpicker",
				"group" => "Post Data",
				"heading" => __("Post Data Hover Color", "modern"),
				"param_name" => "post_data_ho_clr",
			),
			array(
				"type" => "mt4_preview",  
				"group" => "Preview",
				"heading" => __( "All these styles are arranged in the form as listed in the dropdown.", "modern" ),
				"param_name" => "preview",
				"url" => $preview_path . 'blog.jpg',
			),
		)
	) );
	
/** 
 * Modern Theme Pricing
**/  
   vc_map( array(
      "name" => __( "Pricing List", "modern" ),
      "base" => "modern_pricing",
	  "as_parent" => array('only' => 'modern_pricing_list'),
	  "category" => __('Modern Theme','modern'),
	  "icon"	 => $icon_path . 'Pricing-table.png',
      "params" => array(
			array(
				"type" => "textfield",	
				"heading" => __("Plan Name",'modern'),
				"param_name" => "plan_name",
			 ),
			 array(
				"type" => "textarea",	
				"heading" => __("Short Description",'modern'),
				"param_name" => "desc",
			 ),
			 array(
				"type" => "textfield",	
				"heading" => __("Package Price",'modern'),
				"param_name" => "price",
			 ),
			 array(
				"type" => "textfield",	
				"heading" => __("Currency Symbol",'modern'),
				"param_name" => "currency",
			 ),
			 array(
				"type" => "textfield",	
				"heading" => __("Time Duration",'modern'),
				"param_name" => "duration",
				"description" => __("Example: month, year etc.",'modern'),
			 ),
			 array(
				"type" => "textfield",	
				"heading" => __("Button Text",'modern'),
				"param_name" => "btn_txt",
			 ),
			 array(
				"type" => "textfield",	
				"heading" => __("Button Link",'modern'),
				"param_name" => "btn_link",
			 ),
			 array(
				"type" => "dropdown",	
				"group" => __("Design Options",'modern'),
				"heading" => __("Background Type",'modern'),
				"param_name" => "back_type",
				"value" => array( "Color" => "color", "Image" => "image" ),
				"std" => "image",
			 ),
			 array(
				"type" => "colorpicker",	
				"group" => __("Design Options",'modern'),
				"heading" => __("Background Color",'modern'),
				"param_name" => "box_bak_color",
				"dependency" => array( 'element' => 'back_type', 'value' => 'color' )
			 ),
			 array(
				"type" => "attach_image",	
				"group" => __("Design Options",'modern'),
				"heading" => __("Background Image",'modern'),
				"param_name" => "back_img",
				"dependency" => array( 'element' => 'back_type', 'value' => 'image' )
			 ),
			 array(
				"type" => "colorpicker",	
				"group" => __("Design Options",'modern'),
				"heading" => __("Image Overlay Color",'modern'),
				"param_name" => "overlay",
				"dependency" => array( 'element' => 'back_type', 'value' => 'image' )
			 ),
			 array(
				"type" => "colorpicker",	
				"group" => __("Design Options",'modern'),
				"heading" => __("Heading Color",'modern'),
				"param_name" => "head_color"
			 ),
			 array(
				"type" => "colorpicker",	
				"group" => __("Design Options",'modern'),
				"heading" => __("Text Color",'modern'),
				"param_name" => "box_text_color"
			 ),		
			 array(
				"type" => "colorpicker",	
				"group" => __("Design Options",'modern'),
				"heading" => __("Divider Color",'modern'),
				"param_name" => "div_color"
			 ),
			 array(
				"type" => "colorpicker",  
				"group" => __("Button",'modern'),
				"heading" => __( "Button Background Color", "modern" ),
				"param_name" => "back_color",
			),
			array(
				"type" => "colorpicker",  
				"group" => __("Button",'modern'),		
				"heading" => __( "Button Text Color", "modern" ),
				"param_name" => "text_color",
			),
			array(
				"type" => "colorpicker",
				"group" => __("Button",'modern'),
				"heading" => __("Button Background Color On Hover",'modern'),
				"param_name" => "hb_color",
				"dependency" => array( 'element' => 'btn_hover', 'value' =>'on' ),
			),
			array(
				"type" => "colorpicker",
				"group" => __("Button",'modern'),
				"heading" => __("Button Text Color On Hover",'modern'),
				"param_name" => "ht_color",
				"dependency" => array( 'element' => 'btn_hover', 'value' =>'on' ),
			),
			array(
				"type" => "checkbox", 
				"group" => __("Button",'modern'),				
				"heading" => __( "Border", "modern" ),
				"param_name" => "border",
			 ), 
			array(
				"type" => "dropdown", 
				"group" => __("Button",'modern'),			
				"heading" => __( "Border Style", "modern" ),
				"param_name" => "border_style",
				"value"		  => array( "Solid" => 'solid', "Dashed" => "dashed", "Dotted" => "dotted", "Double" => "double", "Groove" => "groove", "Inset" => "inset", "Outset" => "outset" ),
				"std"	=> 'solid',
				"dependency" => array( 'element' => 'border', 'value' =>'true' ),
			),
			array(
				"type" => "textfield",
				"group" => __("Button",'modern'),
				"heading" => __("Border Width",'modern'),
				"param_name" => "border_width",
				"dependency" => array( 'element' => 'border', 'value' =>'true' ),
				"description" => __("Don't add suffix like px.",'modern')
			),
			array(
				"type" => "colorpicker",
				"group" => __("Button",'modern'),
				"heading" => __("Border Color",'modern'),
				"param_name" => "border_color",
				"dependency" => array( 'element' => 'border', 'value' =>'true' ),
			),
			array(
				"type" => "textfield",
				"group" => __("Button",'modern'),
				"heading" => __("Border Radius",'modern'),
				"param_name" => "border_radius",
				"dependency" => array( 'element' => 'border', 'value' =>'true' ),
				"value" => __("0px 0px 0px 0px",'modern'),
				"description" => __("You can change each of the number individually like 5px 10px 5px 10px. Please don't add comma(,) between the values, always keep empty space in between them.",'modern')
			),
			array(
				"type" => "colorpicker",
				"group" => __("Button",'modern'),
				"heading" => __("Hover Border Color",'modern'),
				"param_name" => "h_border_color",
				"dependency" => array( 'element' => 'border', 'value' =>'true' ),
			),
			array(
				"type" => "mt4_preview",  
				"group" => "Preview",
				"param_name" => "preview",
				"url" => $preview_path . 'pricing_list.jpg',
			),
		),
		"js_view" => 'VcColumnView'
   ) );
   
   vc_map( array(
		"name" => __("Add List", "modern"),
		"base" => "modern_pricing_list",
		"content_element" => true,
		"as_child" => array('only' => 'modern_pricing'),
		"params" => array(
			 array(
				"type" => "textfield",
				"heading" => __("Heading",'modern'),
				"param_name" => "heading"
			)
		)
	) );  
	if ( class_exists( 'WPBakeryShortCodesContainer' ) ) {
		class WPBakeryShortCode_modern_pricing extends WPBakeryShortCodesContainer {
		}
	}
	if ( class_exists( 'WPBakeryShortCode' ) ) {
		class WPBakeryShortCode_modern_pricing_list extends WPBakeryShortCode {
		}
	}

/** 
 * Modern Theme Instagram
**/  	
   vc_map( array(
		"name" => __("Instagram", "modern"),
		"base" => "modern_instagram",
		"category" => __('Modern Theme','modern'),
		"icon"	 => $icon_path . 'Instagram.png',
		"params" => array(
			array(
				"type" => "textfield",
				"heading" => __("Username",'modern'),
				"param_name" => "username"
		    ),
			array(
				"type" => "textfield",
				"heading" => __("Number of posts.",'modern'),
				"param_name" => "number"
		    ),
			array(
				"type" => "mt4_preview",  
				"group" => "Preview",				
				"param_name" => "preview",
				"url" => $preview_path . 'instagram_feed.jpg',
			),
		 )
	) );


/** 
 * Modern Theme Pricing Compare Table
**/  		
   vc_map( array(
      "name" => __( "Pricing Compare Table", "modern" ),
      "base" => "modern_pricing_compare",
	  "category" => __('Modern Theme','modern'), 
	   "as_parent" => array('only' => 'modern_compare_list'),
	  "icon"	 => $icon_path . 'Countdown_Timer.png',
      "params" => array(
		array(
			"type" => "textfield",
			"heading" => __("Product/Feature Heading", "modern"),
			"param_name" => "pro_fea_head",
		 ),
		 array(
			"type" => "textfield",
			"heading" => __("Pricing Heading1", "modern"),
			"param_name" => "heading1",
		 ),
		 array(
			"type" => "textfield",
			"heading" => __("Pricing Heading2", "modern"),
			"param_name" => "heading2",
		 ),
		 array(
			"type" => "colorpicker",
			"group" => __("Design Options",'modern'),
			"heading" => __("Header Background Color", "modern"),
			"param_name" => "back_clr",
		 ),
		 array(
			"type" => "colorpicker",
			"group" => __("Design Options",'modern'),
			"heading" => __("Header Text Color", "modern"),
			"param_name" => "txt_clr",
		 ),
		 array(
			"type" => "iconpicker",
			"group" => __("Design Options",'modern'),
			"heading" => __("List Icon", "modern"),
			"param_name" => "icon",
		 ),
		 array(
			"type" => "colorpicker",
			"group" => __("Design Options",'modern'),
			"heading" => __("List Icon Color", "modern"),
			"param_name" => "icon_clr",
		 ),
		 array(
			"type" => "mt4_preview",  
			"group" => "Preview",
			"param_name" => "preview",
			"url" => $preview_path . 'pricing_compare_table.jpg',
		),
		),
		"js_view" => 'VcColumnView'
   ) );
   
  vc_map( array(
		"name" => __("Add List", "modern"),
		"base" => "modern_compare_list",
		"content_element" => true,
		"as_child" => array('only' => 'modern_pricing_compare'),
		"params" => array(
			 array(
				"type" => "textarea",
				"heading" => __("Coloumn1 Value",'modern'),
				"param_name" => "colm1"
			),
			array(
				"type" => "textfield",
				"heading" => __("Coloumn2 Value",'modern'),
				"param_name" => "colm2"
			),
			array(
				"type" => "textfield",
				"heading" => __("Coloumn3 Value",'modern'),
				"param_name" => "colm3"
			)
		)
	) );  
	if ( class_exists( 'WPBakeryShortCodesContainer' ) ) {
		class WPBakeryShortCode_modern_pricing_compare extends WPBakeryShortCodesContainer {
		}
	}
	if ( class_exists( 'WPBakeryShortCode' ) ) {
		class WPBakeryShortCode_modern_compare_list extends WPBakeryShortCode {
		}
	}
	
/** 
 * Modern Theme Blog Post Slider
**/  		
   vc_map( array(
      "name" => __( "Blog Post Slider", "modern" ),
      "base" => "modern_blog_slider",
	  "category" => __('Modern Theme','modern'),
	 "icon"	 => $icon_path . 'Image_Slider.png',
      "params" => array(
		array(
			"type" => "textfield",
			"heading" => __("Left Heading", "modern"),
			"param_name" => "left_head",
		 ),
		 array(
			"type" => "textfield",
			"heading" => __("Right Heading", "modern"),
			"param_name" => "right_head",
		 ),
		 array(
			"type" => "textfield",
			"heading" => __("Number of posts", "modern"),
			"param_name" => "number",
		 ),
		 array(
			"type" => "dropdown",
			"heading" => __("Category", "modern"),
			"param_name" => "cat",
			"value" => $terms,
		 ),
		 array(
			"type" => "dropdown",
			"heading" => __("Order by",'modern'),
			"param_name" => "order_by",
			"value" => array( "None" => "none", "ID" => "ID", "Title" => "title", "Date" => "date" ),
		 ),
		 array(
			"type" => "dropdown",
			"heading" => __("Sort order",'modern'),
			"param_name" => "sorting",
			"value" => array( "Ascending" => "ASC", "Descending" => "DESC" ),
		 ),
		 array(
			"type" => "colorpicker",
			"group" => __("Design Option",'modern'),
			"heading" => __("Default Color",'modern'),
			"param_name" => "color"
		 ),
		 array(
			"type" => "checkbox",
			"group" => __("Design Option",'modern'),
			"heading" => __("Slider Autoplay",'modern'),
			"param_name" => "auto",
		 ),
		 array(
			"type" => "textfield",
			"group" => __("Design Option",'modern'),
			"heading" => __("Autoplay Speed", "modern"),
			"param_name" => "auto_speed",
			"description" => __("Speed will be inb miliseconds like 1000 = 1s", "modern"),
			"std"		  => 4000,	
			"dependency" => array( 'element' => 'auto', 'value' => 'true' )
		 ),
		 array(
			"type" => "mt4_preview",  
			"group" => "Preview",
			"param_name" => "preview",
			"url" => $preview_path . 'blog_banner_slider.jpg',
		),
		)
   ) );	
   
/** Modern Theme Custom Navigation **/
	$menus = get_terms('nav_menu');
	$menuName = array( "0" => "Select" );
	foreach($menus as $menu){
	  $menuName[$menu->term_id] = $menu->name;
	}
   vc_map( array(
		"name" => __("Navigation Menu", "modern"),
		"base" => "modern_navi_menu",
		"category" => __('Modern Theme','modern'),
		//"icon"	 => $icon_path . 'Blog.png',
		"params" => array(
			array(
				"type" => "dropdown",
				"heading" => __("Select Menu", "modern"),
				"param_name" => "header_menu",
				"value" => $menuName
		   )
		 )
	) );
	
/** 
 * Modern Theme Widget Shortcode Start
**/

/** Instagram Widget **/
   vc_map( array(
		"name" => __("Instagram Widget", "modern"),
		"base" => "modern_instagram_widget",
		"category" => __('WordPress Widgets','modern'),
		"icon"	 => $icon_path . 'Instagram.png',
		"params" => array(
			array(
				"type" => "textfield",
				"heading" => __("Title:",'modern'),
				"param_name" => "title"
		    ),
			array(
				"type" => "textfield",
				"heading" => __("Username",'modern'),
				"param_name" => "username"
		    ),
			array(
				"type" => "textfield",
				"heading" => __("Number of posts:",'modern'),
				"param_name" => "number"
		    ),
			array(
				"type" => "dropdown",
				"heading" => __("Open links in:",'modern'),
				"param_name" => "target",
				"value" => array("Current window (_self)" => "_self","New window (_blank)" => "_blank"),
		    ),
			array(
				"type" => "textfield",
				"heading" => __("Link text:",'modern'),
				"param_name" => "link",
				"value" => "Follow Me"
		    ),
		 )
	) );
	
/** Blog Posts Widget **/
   vc_map( array(
		"name" => __("Blog Posts Widget", "modern"),
		"base" => "modern_blog_posts_widget",
		"category" => __('WordPress Widgets','modern'),
		"icon"	 => $icon_path . 'Blog.png',
		"params" => array(
			array(
				"type" => "textfield",
				"heading" => __("Title:",'modern'),
				"param_name" => "title"
		    ),
			array(
				"type" => "textfield",
				"heading" => __("Number of posts:",'modern'),
				"param_name" => "number"
		    ),
			array(
				"type" => "dropdown",
				"heading" => __("Post Style:",'modern'),
				"param_name" => "post_style",
				"value" => array("Small Image" => "with_small_image","Large Image" => "with_large_image"),
		    ),
			array(
				"type" => "dropdown",
				"heading" => __("Post Image:",'modern'),
				"param_name" => "post_image",
				"value" => array("On" => "on","Off" => "off"),
		    ),
			array(
				"type" => "dropdown",
				"holder" => "div",
				"heading" => __("Categories",'modern'),
				"param_name" => "post_cat",
				"value" => $terms
			),
			array(
				"type" => "colorpicker",
				"holder" => "div",
				"heading" => __("Default Color1",'modern'),
				"param_name" => "clr1"
			),
			array(
				"type" => "colorpicker",
				"holder" => "div",
				"heading" => __("Default Color2",'modern'),
				"param_name" => "clr2"
			),
		 )
	) );
	
/** Contact Information Widget **/
   vc_map( array(
		"name" => __("Contact Information Widget", "modern"),
		"base" => "modern_contact_info_widget",
		"category" => __('WordPress Widgets','modern'),
		//"icon"	 => $icon_path . 'Blog.png',
		"params" => array(
			array(
				"type" => "textfield",
				"heading" => __("Title:",'modern'),
				"param_name" => "title"
		    ),
			array(
				"type" => "textfield",
				"heading" => __("Address:",'modern'),
				"param_name" => "address"
		    ),
			array(
				"type" => "textfield",
				"heading" => __("Website Link Text:",'modern'),
				"param_name" => "website_txt",
		    ),
			array(
				"type" => "textfield",
				"heading" => __("Website Link:",'modern'),
				"param_name" => "website_link",
		    ),
			array(
				"type" => "textfield",
				"heading" => __("Email:",'modern'),
				"param_name" => "email",
				"value" => array("On" => "on","Off" => "off"),
		    ),
			array(
				"type" => "textfield",
				"holder" => "div",
				"heading" => __("Phone:",'modern'),
				"param_name" => "phone"
			),
			array(
				"type" => "colorpicker",
				"holder" => "div",
				"heading" => __("Default Color1",'modern'),
				"param_name" => "clr1"
			),
			array(
				"type" => "colorpicker",
				"holder" => "div",
				"heading" => __("Default Color2",'modern'),
				"param_name" => "clr2"
			),
		 )
	) );	
	
/** Twitter Feed Widget **/
   vc_map( array(
		"name" => __("Twitter Feed Widget", "modern"),
		"base" => "modern_twitter_feed_widget",
		"category" => __('WordPress Widgets','modern'),
		//"icon"	 => $icon_path . 'Blog.png',
		"params" => array(
			array(
				"type" => "textfield",
				"heading" => __("Title:",'modern'),
				"param_name" => "title"
		    ),
			array(
				"type" => "textfield",
				"heading" => __("Show No Of Feed:",'modern'),
				"param_name" => "count_feed"
		    ),
			array(
				"type" => "textfield",
				"heading" => __("Consumer Key:",'modern'),
				"param_name" => "consumer_key"
		    ),
			array(
				"type" => "textfield",
				"heading" => __("Consumer Secret:",'modern'),
				"param_name" => "consumer_secret",
		    ),
			array(
				"type" => "textfield",
				"heading" => __("Access Token:",'modern'),
				"param_name" => "oauth_access_token",
		    ),
			array(
				"type" => "textfield",
				"heading" => __("Access Token Secret:",'modern'),
				"param_name" => "oauth_access_token_secret",
		    ),
			array(
				"type" => "colorpicker",
				"holder" => "div",
				"heading" => __("Default Color1",'modern'),
				"param_name" => "clr1"
			),
			array(
				"type" => "colorpicker",
				"holder" => "div",
				"heading" => __("Default Color2",'modern'),
				"param_name" => "clr2"
			),
		 )
	) );

/** Get Followers Widget **/
   vc_map( array(
		"name" => __("Get Followers Widget", "modern"),
		"base" => "modern_get_followers_widget",
		"category" => __('WordPress Widgets','modern'),
		//"icon"	 => $icon_path . 'Blog.png',
		"params" => array(
			array(
				"type" => "textfield",
				"heading" => __("Title:",'modern'),
				"param_name" => "title"
		    ),
			array(
				"type" => "textfield",
				"heading" => __("Short Description:",'modern'),
				"param_name" => "widget_text"
		    ),
			array(
				"type" => "textfield",
				"heading" => __("Facebook:",'modern'),
				"param_name" => "facebook_link"
		    ),
			array(
				"type" => "textfield",
				"heading" => __("Twitter:",'modern'),
				"param_name" => "twitter_link",
		    ),
			array(
				"type" => "textfield",
				"heading" => __("Youtube:",'modern'),
				"param_name" => "youtube_link",
		    ),
			array(
				"type" => "textfield",
				"heading" => __("Instagram:",'modern'),
				"param_name" => "instagram_link",
		    ),
			array(
				"type" => "textfield",
				"heading" => __("Pinterest:",'modern'),
				"param_name" => "pinterest_link",
		    ),
			array(
				"type" => "textfield",
				"heading" => __("RSS:",'modern'),
				"param_name" => "rss_link",
		    ),
			array(
				"type" => "colorpicker",
				"holder" => "div",
				"heading" => __("Default Color1",'modern'),
				"param_name" => "clr1"
			),
			array(
				"type" => "colorpicker",
				"holder" => "div",
				"heading" => __("Default Color2",'modern'),
				"param_name" => "clr2"
			),
		 )
	) );
}
?>