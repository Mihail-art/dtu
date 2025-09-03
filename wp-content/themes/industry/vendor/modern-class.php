<?php
class modern_Main_Class{
	function __construct(){
		add_action( 'wp_head', array( $this, 'modern_setGlobaloption' ), 10 );
		add_action( 'wp_head', array( $this, 'modern_custom_style' ), 100 );
		
		add_action( 'wp_enqueue_scripts', array( $this, 'modern_scripts' ) );
		add_action( 'wp_enqueue_scripts', array( $this, 'modern_style' ) );
		
	}
	
	/**
	 * Enqueue scripts
	 */
	public function modern_scripts() {
			wp_enqueue_script( 'modern-navigation-skiplink-js', get_template_directory_uri() . '/assets/js/modern_default.js', array(), '20151215', true );			
			if ( is_singular() && comments_open() && get_option( 'thread_comments' ) ) {
				wp_enqueue_script( 'comment-reply' );
			}
			wp_enqueue_script( 'bootstrap', get_template_directory_uri() . '/assets/js/bootstrap.min.js', array('jquery'), '1.0.0', true );
			/**** modern_assets ****/
			wp_enqueue_script( 'popper', get_template_directory_uri() . '/assets/js/popper.js', array(), time(), true );
			wp_enqueue_script( 'slick', get_template_directory_uri() . '/assets/js/plugins/slick/slick.min.js', array(), time(), true );
			wp_register_script( 'counter', get_template_directory_uri() . '/assets/js/counter.js', array(), time(), true );
			wp_register_script( 'isotop', get_template_directory_uri() . '/assets/js/plugins/isotop/isotop.min.js', array(), time(), true );
			wp_register_script( 'magnific-popup', get_template_directory_uri() . '/assets/js/plugins/magnific/jquery.magnific-popup.min.js', array(), time(), true );
			wp_register_script( 'counto', get_template_directory_uri() . '/assets/js/jquery.countTo.js', array(), time(), true );
			wp_enqueue_script( 'modern-custom', get_template_directory_uri() . '/assets/js/custom.js', array('counto','counter','magnific-popup','isotop'), time(), true );
			wp_localize_script( 'modern-custom', 'ajax_object', array( 'ajax_url' => admin_url( 'admin-ajax.php' ) ) );
	}
	
	/**
	 * Enqueue style
	 */
	public function modern_style(){
			
			wp_enqueue_style( 'bootstrap', get_template_directory_uri() . "/assets/css/bootstrap.min.css" );
			wp_enqueue_style( 'modern-style', get_stylesheet_uri(), array(), time() );
			
			/**** modern_assets ****/
			wp_enqueue_style( 'modern-font', get_template_directory_uri() . '/assets/css/fonts.css', array(), time(), 'all' );
			wp_enqueue_style( 'font-awesome', get_template_directory_uri() . '/assets/css/font-awesome.min.css', array(), time(), 'all' );
			wp_enqueue_style( 'all-min', get_template_directory_uri() . '/assets/css/all.min.css', array(), time(), 'all' );
			wp_enqueue_style( 'slick-theme', get_template_directory_uri() . '/assets/js/plugins/slick/slick-theme.css', array(), time(), 'all' );
			wp_enqueue_style( 'modern-main', get_template_directory_uri() . '/assets/css/modern-style.css', array(), time(), 'all' );
			wp_register_style( 'magnific-css', get_template_directory_uri() . '/assets/js/plugins/magnific/magnific-popup.css', array(), time(), 'all' );
			wp_enqueue_style( 'modern-responsive', get_template_directory_uri() . '/assets/css/responsive.css', array(), time(), 'all' );
	}
	
	// Note: We have loaded admin css from modern-functions.php
	
	public function modern_custom_style(){
		$modern_redux = modern_global_redux();
		$custom_css = '';
		extract( $modern_redux );
			
		//Body background
		$back = $body_background;
		$custom_css .= 'body{';
			$custom_css .= !empty($back['background-color']) ? 'background: '.esc_attr($back['background-color']).';' : '';
			$custom_css .= !empty($back['background-image']) ? 'background: url('.esc_url($back['background-image']).');' : '';
			$custom_css .= !empty($back['background-repeat']) ? 'background-repeat: '.esc_html($back['background-repeat']).';' : '';
			$custom_css .= !empty($back['background-size']) ? 'background-size: '.esc_html($back['background-size']).';' : ';';
			$custom_css .= !empty($back['background-attachment']) ? 'background-attachment: '.esc_html($back['background-attachment']).';' : '';
			$custom_css .= !empty($back['background-position']) ? 'background-position: '.esc_html($back['background-position']).';' : '';
			$custom_css .= '}';
			
			//body
			$body_meta = $body_typography;
			if(isset($body_meta['font-family'])){
				$custom_css .= "body,body p{ font-family: {$body_meta['font-family']}, sans-serif;font-weight: {$body_meta['font-weight']};font-style: {$body_meta['font-style']};text-align: {$body_meta['text-align']};font-size: {$body_meta['font-size']};line-height: {$body_meta['line-height']};color: {$body_meta['color']};}";
			}
			//h1
			$h1_meta = $h1_typo;
			if( isset($h1_meta) && !empty($h1_meta)){
				$font_style = !empty($h1_meta['font-style']) ? $h1_meta['font-style'] : 'normal';
				$custom_css .= "h1{ font-family: {$h1_meta['font-family']}, sans-serif;font-weight: {$h1_meta['font-weight']};font-style: {$font_style};text-align: {$h1_meta['text-align']};font-size: {$h1_meta['font-size']};line-height: {$h1_meta['line-height']};color: {$h1_meta['color']};}";
			}
			//h2
			$h2_meta = $h2_typo;
			if(!empty($h2_meta)){
				$font_style = !empty($h2_meta['font-style']) ? $h2_meta['font-style'] : 'normal';
				$custom_css .= "h2{ font-family: {$h2_meta['font-family']}, sans-serif;font-weight: {$h2_meta['font-weight']};font-style: {$font_style};text-align: {$h2_meta['text-align']};font-size: {$h2_meta['font-size']};line-height: {$h2_meta['line-height']};color: {$h2_meta['color']};}";
			}
			//h3
			$h3_meta = $h3_typo;
			if(!empty($h3_meta)){
				$font_style = !empty($h3_meta['font-style']) ? $h3_meta['font-style'] : 'normal';
				$custom_css .= "h3{ font-family: {$h3_meta['font-family']}, sans-serif;font-weight: {$h3_meta['font-weight']};font-style: {$font_style};text-align: {$h3_meta['text-align']};font-size: {$h3_meta['font-size']};line-height: {$h3_meta['line-height']};color: {$h3_meta['color']};}";
			}
			//h4
			$h4_meta = $h4_typo;
			if(!empty($h4_meta)){
				$font_style = !empty($h4_meta['font-style']) ? $h4_meta['font-style'] : 'normal';
				$custom_css .= "h4{ font-family: {$h4_meta['font-family']}, sans-serif;font-weight: {$h4_meta['font-weight']};font-style: {$font_style};text-align: {$h4_meta['text-align']};font-size: {$h4_meta['font-size']};line-height: {$h4_meta['line-height']};color: {$h4_meta['color']};}";
			}
			//h5
			$h5_meta = $h5_typo;
			if(!empty($h5_meta)){
				$font_style = !empty($h5_meta['font-style']) ? $h5_meta['font-style'] : 'normal';
				$custom_css .= "h5{ font-family: {$h5_meta['font-family']}, sans-serif;font-weight: {$h5_meta['font-weight']};font-style: {$font_style};text-align: {$h5_meta['text-align']};font-size: {$h5_meta['font-size']};line-height: {$h5_meta['line-height']};color: {$h5_meta['color']};}";
			}
			//h6
			$h6_meta = $h6_typo;
			if(!empty($h6_meta)){
				$font_style = !empty($h6_meta['font-style']) ? $h6_meta['font-style'] : 'normal';
				$custom_css .= "h6{ font-family: {$h6_meta['font-family']}, sans-serif;font-weight: {$h6_meta['font-weight']};font-style: {$font_style};text-align: {$h6_meta['text-align']};font-size: {$h6_meta['font-size']};line-height: {$h6_meta['line-height']};color: {$h6_meta['color']};}";
			}
		
		if($page_title_switch != 1 && !is_front_page()){
			$custom_css .= '.page .modern_page_content_wrapper{ margin-top: 80px; }';
		}
			
		if($page_title != 'title_video'){
			if(!empty($page_title_bg_image['url']) ){
				$custom_css .= ".modern_custom_pagetitle_wrapper{ background-image:url({$page_title_bg_image['url']}); }";
			}else{
				$custom_css .= ".modern_custom_pagetitle_wrapper{ 
					background-image: -moz-linear-gradient(-115deg, {$page_title_bg_color_from} 0%, {$page_title_bg_color_to} 100%);
					background-image: -webkit-linear-gradient(-115deg, {$page_title_bg_color_from} 0%, {$page_title_bg_color_to} 100%);
					background-image: -ms-linear-gradient(-115deg, {$page_title_bg_color_from} 0%, {$page_title_bg_color_to} 100%);
				}";
			}
		}
		
		$custom_css .= !empty($page_title_color) ? ".modern_pagetitle_wrapper .modern_pagetitle_inner .modern_pagetitle_heading h3{ color: {$page_title_color}; }" : '';
		$custom_css .= !empty($breadcrumb_color) ? ".modern_pagetitle_wrapper .modern_pagetitle_inner .modern_pagetitle_breadcrumb ul li a,.modern_pagetitle_wrapper .modern_pagetitle_inner .modern_pagetitle_breadcrumb ul li{ color: {$breadcrumb_color}; }" : '';

		$custom_css .= ".modern_news_heading{ background: {$slider_head_backclr}; }";
		$custom_css .= ".modern_news_heading h2{ color: {$slider_head_txtclr}; }";
		$custom_css .= ".modern_co_header{ background: {$h_t_bg_color}; color: {$t_color} }";
		$custom_css .= !empty($icon_clr) ? ".modern_tp_head p i{ color: {$icon_clr} }" : '';
		
		$custom_css .= '.modern_header_btn_div .modern_header_btn{';
				if($pre_btn_color_style == 'solid'){
					$custom_css .= 'background:'.$pre_btn_back_color.';';
				}else{
					$grad_values = array();
					$grad_values['type']     = $pre_btn_gra_type;
					$grad_values['degree']   = $pre_btn_gra_degree;
					$grad_values['color1']   = $pre_btn_grad_color1;
					$grad_values['color2']   = $pre_btn_grad_color2;
					$grad_values['percent1'] = $pre_btn_gra_per1;
					$grad_values['percent2'] = $pre_btn_gra_per2;
					$custom_css .= modern_set_gradient_color($grad_values);
				}
				
				$custom_css .= 'color:'.esc_attr($pre_btn_text_color).';';
				$custom_css .= !empty($pre_btn_brdr_radi) ? "border-radius: {$pre_btn_brdr_radi};" : '';
		$custom_css .= '}';
		
		if($pre_btn_hover_chk == 1){
			$custom_css .= '.modern_header_btn_div .modern_header_btn:hover{';
				
				if($pre_btn_hov_color_style == 'solid'){
						$custom_css .= 'background:'.$pre_btn_hov_back_color.';';
					}else{
						$grad_values = array();
						$grad_values['type']     = $pre_btn_hov_gra_type;
						$grad_values['degree']   = $pre_btn_hov_gra_degree;
						$grad_values['color1']   = $pre_btn_hov_grad_color1;
						$grad_values['color2']   = $pre_btn_hov_grad_color2;
						$grad_values['percent1'] = $pre_btn_hov_gra_per1;
						$grad_values['percent2'] = $pre_btn_hov_gra_per2;
						$custom_css .= modern_set_gradient_color($grad_values);
					}
					
					$custom_css .= 'color:'.esc_attr($pre_btn_hov_text_color).';';
					
					$custom_css .= '}';
		}
		
		if( $page_title_bottom_space == false ){
			$custom_css .= '.modern_pagetitle_wrapper{ margin-bottom: 0px; }';
		}
		
		$custom_css .= '.modern_pagetitle_wrapper .modern_pagetitle_inner .modern_pagetitle_heading h3{ text-transform: '.esc_attr($title_transformation).'; }';
		
		$custom_css .= ".modern_custom_pagetitle_wrapper{ padding: {$page_title_padding['padding-top']} {$page_title_padding['padding-right']} {$page_title_padding['padding-bottom']} {$page_title_padding['padding-left']}; }";
		if($page_title_overlay == true && !empty($page_title_overlay_color)){
			$custom_css .= ".modern_pagetitle_wrapper:before{ background-color: {$page_title_overlay_color['color']}; opacity: {$page_title_overlay_color['alpha']};}";
		}
		$custom_css .= ".modern_custom_header .modern_header_main,.modern_centerlogo,.modern_multicolor,.trans_right_menu .modern_menu_wrapper, .trans_left_menu .modern_menu_wrapper,.trans_bottom_menu .modern_menu_wrapper,.modern_toggle_header .modern_menu_overlay,.modern_custom_header.header_style8 .modern_header_main:before, .modern_custom_header.header_style8 .modern_header_main:after,.mt4_custom_header_wraper{ background-color: {$h_bg_color};";
		$custom_css .= isset($h_padding['padding-top']) && isset($h_padding['padding-bottom']) ? "padding:{$h_padding['padding-top']} {$h_padding['padding-bottom']};" : '';
		$custom_css .= "}";
		
		if(!empty($h_n_txt_color)){
		$custom_css .= ".modern_custom_header .modern_nav > ul > li > a,.modern_toggle_header .modern_menu > ul > li > a,.modern_centerlogo .modern_menu .modern_nav ul li a{ color: {$h_n_txt_color}; }";
		$custom_css .= ".modern_header_icon > ul > li.modern_nav_toggle > span{ background: {$h_n_txt_color}; }";
		}
		
		if(!empty($h_n_htxt_color)){
		$custom_css .= ".modern_custom_header .modern_nav > ul > li > a:hover,.modern_toggle_header .modern_menu > ul > li > a:hover,.modern_centerlogo .modern_menu .modern_nav ul li a:hover,.modern_multicolor .modern_menu > .modern_nav > ul > li:hover > a,.modern_nav > ul > li.current_page_item > a,.modern_menu > ul > li.current_page_item > a,.modern_centerlogo .modern_menu ul li.current_page_item a{ color: {$h_n_htxt_color}; }";
		$custom_css .= ".modern_multicolor .modern_menu .modern_nav ul li a:after,.modern_multicolor .modern_menu .modern_nav ul li.current_page_item a:after{ background: {$h_n_htxt_color}; }";
		}
		
		if(!empty($submenu_bg_color)){
		$custom_css .= ".modern_custom_header .modern_nav > ul > li ul.sub-menu,.trans_top_menu .modern_menu ul li .sub-menu,.trans_bottom_menu .modern_menu ul li .sub-menu,.modern_centerlogo .modern_menu .modern_nav ul li ul.sub-menu,.modern_multicolor .modern_menu .modern_nav ul li ul.sub-menu,.modern_nav > ul > li > .modern-mega-menu-ul,.modern_menu > ul > li > .modern-mega-menu-ul,.modern_cart_main .modern_mini_cart{ background-color: {$submenu_bg_color}; }";
		$custom_css .= '.modern_header_icon ul li.modern_cart_main a span{ background: '.$submenu_bg_color.';color: '.$submenu_txt_color.'; }';
		}
		
		if(!empty($submenu_txt_color)){
		$custom_css .= ".modern_custom_header .modern_nav > ul > li ul.sub-menu,.trans_top_menu .modern_menu ul li .sub-menu li a,.trans_bottom_menu .modern_menu ul li .sub-menu li a,.modern_centerlogo .modern_menu .modern_nav ul li ul.sub-menu li a,.modern_multicolor .modern_menu .modern_nav ul li ul.sub-menu li a,.modern_nav > ul > li > .modern-mega-menu-ul >li ul li a,.modern-mega-menu-ul .widget.woocommerce ul.product-categories li a,.modern-mega-menu-ul .calendar_wrap a,.modern_toggle_header .modern_menu .modern-mega-menu-ul li a,.modern_mini_cart .modern_cart_box .mini_cart_item .quantity,.modern_mini_cart .modern_cart_box .total strong,.modern_mini_cart .modern_cart_box .total span,.modern_mini_cart .modern_cart_box .mini_cart_item > a{ color: {$submenu_txt_color}; }";
		}
		
		if(!empty($submenu_hovr_txt_color)){
		$custom_css .= ".modern_custom_header .modern_nav > ul > li ul.sub-menu a:hover,.trans_top_menu .modern_menu ul li .sub-menu li a:hover,.trans_bottom_menu .modern_menu ul li .sub-menu li a:hover,.modern_multicolor .modern_menu .modern_nav ul li ul.sub-menu li a:hover,.modern_nav > ul > li > ul > li > ul > li > a:hover,.modern-mega-menu-ul .widget.woocommerce ul.product-categories li a:hover,.modern_toggle_header .modern_menu .modern-mega-menu-ul li a:hover,.modern_centerlogo .modern_menu .modern_nav ul li ul.sub-menu li a:hover{ color: {$submenu_hovr_txt_color}; }";
		$custom_css .= ".modern-mega-menu-ul .widget > ul > li a:before{ border-color: {$submenu_hovr_txt_color}; }";
		}
		
		if(!empty($submenu_bg_hvr_color)){
		$custom_css .= ".modern_custom_header .modern_nav > ul > li ul.sub-menu a:hover,.trans_top_menu .modern_menu ul li .sub-menu li a:hover,.trans_bottom_menu .modern_menu ul li .sub-menu li a:hover, .modern_nav > ul > li > ul > li > ul > li > a:hover { background-color: {$submenu_bg_hvr_color}; }";
		}
		
		$custom_css .= ".modern_header.modern_custom_header .modern_header_top{ background-color: {$h_t_bg_color};";
		$custom_css .= isset($h_tb_padding['padding-top']) && isset($h_tb_padding['padding-bottom']) ? "padding:{$h_tb_padding['padding-top']} {$h_tb_padding['padding-bottom']};" : "";
		$custom_css .= "}";
		$custom_css .= ".modern_custom_header .modern_topheader_links > ul > li > a{ color: {$link_txt_color}; }";
		$custom_css .= ".modern_custom_header .modern_topheader_links > ul > li > a:hover{ color: {$link_txt_hvr_color}; }";
		if(!empty($t_color)){
		$custom_css .= ".modern_header_top p.modern_welcome_msg,.modern_header > .modern_header_top,.modern_news_slider a,.modern_header > .modern_header_top .modern_tp_head p{ color: {$t_color}; }";
		}
		
		$custom_css .= '.modern_header_social > ul > li > a,.modern_footer_social > ul > li > a,.mt4_construction_data .mt4_uc_social ul li a{ 
		background: '.$si_back_clr.';color:'.$si_clr.';';
		$custom_css .= $si_border_switch == true ? 'border:'.$si_border['border-top'].' '.$si_border['border-style'].' '.$si_border['border-color'].';border-radius:'.$si_border_radius.'px;' : '';
		$custom_css .= '}';
		
		if($si_hover_switch == true){
			$custom_css .= ".modern_header_social > ul > li > a:hover,.modern_footer_social > ul > li > a:hover,.mt4_construction_data .mt4_uc_social ul li a:hover{ 
			background: {$si_bak_clr_hovr};color:{$si_clr_hovr};border-color: {$si_brder_clr_hovr};
			}";
		}
		
		$custom_css .= ".modern-mega-menu-ul .widgettitle,.modern-mega-menu-ul .widget.widget_calendar .calendar_wrap > table > thead > tr > th,.modern_toggle_header .modern-mega-menu-ul li .widgettitle{ color:{$mega_widg_head_clr};	}";
		$custom_css .= ".modern_nav > ul > li > .modern-mega-menu-ul >li,.modern-mega-menu-ul .widget.widget_calendar .calendar_wrap > table > tbody > tr > td,.modern-mega-menu-ul .widget.widget_calendar .calendar_wrap > table > caption,.modern_menu > ul > li > .modern-mega-menu-ul > li{ color:{$mega_widg_txt_clr}; }";
				
		if( $header == 'toggle-header' ){
			$custom_css .= !empty($scl_bx_clr) ? '.trans_top_menu .modern_header_social, .trans_bottom_menu .modern_header_social{ background: '.esc_attr($scl_bx_clr).';}' : '';
		}
		
		if( $footer_background == 'color' ){
			$custom_css .= !empty($footer_bg_color) ? ".modern_footer{ background-color: {$footer_bg_color} }" : '';
		}else{
			$custom_css .= !empty($footer_back_img) ? ".modern_footer{ background-image: url({$footer_back_img['url']}) }" : '';
		}
		
		$custom_css .= !empty($copy_back_color) ? ".modern_copyright{ background-color: {$copy_back_color} }" : '';
		$custom_css .= '.modern_copyright p,.modern_copyright.modern_copyright_style1 p,.modern_copyright.modern_copyright_style2 p{';
			$custom_css .= !empty($copy_txt_color) ? 'color: '.esc_attr($copy_txt_color).'' : '';
		$custom_css .= '}';
		$custom_css .= '.modern_copyright.modern_copyright_style1 ul.modern_copyright_terms li a:after{';
			$custom_css .= !empty($copy_txt_color) ? 'background-color: '.esc_attr($copy_txt_color).'' : '';
		$custom_css .= '}';
		$custom_css .= '.modern_copyright a,.modern_copyright.modern_copyright_style1 ul.modern_copyright_terms li a{';
			$custom_css .= !empty($copy_links_color) ? 'color: '.esc_attr($copy_links_color).'' : '';
		$custom_css .= '}';
		$custom_css .= '.modern_copyright a:hover,.modern_copyright.modern_copyright_style1 ul.modern_copyright_terms li a:hover{';
			$custom_css .= !empty($copy_linkhover_color) ? 'color: '.esc_attr($copy_linkhover_color).'' : '';
		$custom_css .= '}';
		
		if(!empty($logo_back)){
			$custom_css .= '.modern_multicolor .modern_left_section,.header_style7 .modern_centerlogo .modern_logo a,.header_style9 .modern_logo{ background: '.esc_attr($logo_back).'; }';
			$custom_css .= '.header_style9 .modern_logo:after{ border-left-color: '.esc_attr($logo_back).'; }';
			$custom_css .= '.header_style9 .modern_logo:before{ border-right-color: '.esc_attr($logo_back).'; }';
		}
		
		//Fix Header
		if($header_fix == true){
			$custom_css .= '.sticky_header_class .modern_header_main,.sticky_header_class .modern_custom_header.modern_transparent_header .modern_header_main,.sticky_header_class .modern_multicolor,.sticky_header_class .modern_centerlogo,.sticky_header_class .mt4_custom_header_wraper,.sticky_header_class .modern_toggle_header{';
			$custom_css .= isset($fix_header_bg['rgba']) ? 'background: '.esc_attr($fix_header_bg['rgba']).';' : '';
			$custom_css .= '}';
			
			$custom_css .= '.sticky_header_class .modern_custom_header .modern_nav > ul > li > a,.sticky_header_class .modern_header_icon a .fa{';
			$custom_css .= 'color: '.esc_attr($fix_header_txt_clr).';';
			$custom_css .= '}';
			
			$custom_css .= '.sticky_header_class .modern_toggle_header .modern_toggle_box span{';
			$custom_css .= 'background: '.esc_attr($fix_header_txt_clr).';';
			$custom_css .= '}';
			
			$custom_css .= '.sticky_header_class .modern_custom_header .modern_nav > ul > li.current_page_item > a,.modern_nav > ul > li > .modern-mega-menu-ul li.current_page_item a,.modern_toggle_header.trans_top_menu .modern_menu > ul > li.current_page_item a{';
			$custom_css .= 'color: '.esc_attr($current_menu_clr).';';
			$custom_css .= '}';
		}
			
		//Single Blog Post Page
		$body_cls = $post_style;
		if( is_single() ){
			if($about_author == 1){
				$custom_css .= '.modern_blog_author{ background: '.esc_attr($auth_back_clr).'; color: '.esc_attr($auth_txt_clr).'; }';
				$custom_css .= '.modern_blog_author h5,.modern_blog_author h5 a{ color: '.esc_attr($auth_txt_clr).'; }';
			}
				$custom_css .= '.'.$body_cls.' .modern_blog_tags h6 span,.'.$body_cls.' .modern_blog_cmnt h6 span,.'.$body_cls.' .meta_date span,.'.$body_cls.' a,.'.$body_cls.' .modern_blog_related .modern_blog_meta ul li span,.'.$body_cls.' .modern_blog .modern_blog_detail > .modern_blog_meta > ul > li > i,.modern_blog .modern_blog_detail .entry-footer > span > i,.modern_blog_tags a:hover, .modern_blog .modern_blog_detail .entry-footer > .cat-links > a:hover,.modern_blog .modern_blog_detail > .modern_blog_meta > ul > li > i,.modern_blog_detail .modern_blog_meta > ul > li a:hover,.modern_blog_share h6{ color: '.esc_attr($default_clr).'; }';
				
				$custom_css .= '.'.$body_cls.' .modern_blog_tags a:hover,.'.$body_cls.' .modern_blog_related .post_title a:hover,.'.$body_cls.' .modern_blog_related .modern_blog_meta ul li a:hover,.modern_blog .modern_blog_detail > h3 > a:hover,.post-navigation > .nav-links > div[class*="nav-"] > a:hover{ color: '.esc_attr($default_clr).'; }';
				
			$custom_css .= !empty($arrow_icn_clr) ? '.modern_blog_related .slick-arrow:before{ color: '.esc_attr($arrow_icn_clr).' }' : '';
		}
		
		
			//Theme Button Settings
			$custom_css .= 'button,input[type="button"],input[type="reset"],.form-submit input[type="submit"],.modern_btn, .wp-block-button__link,.'.$body_cls.' .modern_blog_related .slick-arrow,.post-navigation > .nav-links > div[class*="nav-"] > a:before,.modern_comment > .modern_avatar > .initials,.widget_tag_cloud .tagcloud a,.sidebar_corporate .widget_tag_cloud .tagcloud a,.sidebar_blog .widget_tag_cloud .tagcloud a,.modern_single_dark a.modern_btn,.search-submit,.modern_search_pagination li.active a,.sticky-post,.modern_sidebar_wrapper button,.sidebar_blog .widget_newsletter_widget .modern_newsletter_box .newsletter_form .newsletter_widget_submit,.sidebar_dark .modern_sidebar_wrapper .widget-title:after,.page.sidebar_dark .modern_sidebar_wrapper .widget-title:after,.woocommerce .widget_price_filter .ui-slider .ui-slider-range,.woocommerce .widget_price_filter .ui-slider .ui-slider-handle, .woocommerce .widget_price_filter .ui-slider .ui-slider-handle,.widget.woocommerce.widget_product_search button,.widget.woocommerce.widget_product_tag_cloud .tagcloud a,.sidebar_blog .widget_search form .search-submit,.sidebar_dark .widget_tag_cloud .tagcloud a,.'.$body_cls.' .modern_blog_share a:hover,.modern_single_curve .comment-respond input[type="submit"],.modern_single_square .comment-respond input[type="submit"],.woocommerce #respond input#submit,.entry-content .page-links a,.archive a.modern_btn, .category a.modern_btn, .search a.modern_btn,.modern_mini_cart .modern_cart_box .woocommerce-mini-cart__buttons a,.mv4_header_btn .modern_btn,.modern_single_dark .modern_blog_share a:hover
			{';
			
				if($btn_color_style == 'solid'){
					$custom_css .= 'background:'.$btn_back_color.';';
				}else{
					$grad_values = array();
					$grad_values['type']     = $btn_gra_type;
					$grad_values['degree']   = $btn_gra_degree;
					$grad_values['color1']   = $btn_grad_color1;
					$grad_values['color2']   = $btn_grad_color2;
					$grad_values['percent1'] = $btn_gra_per1;
					$grad_values['percent2'] = $btn_gra_per2;
					$custom_css .= modern_set_gradient_color($grad_values);
				}
				
				$custom_css .= 'color:'.esc_attr($btn_text_color).';';
				if( $btn_border_chk == 1 ){
					$custom_css .= !empty($btn_brdr_color) ? 'border-color:'.esc_attr($btn_brdr_color).';' : '';
					//Radius
					$custom_css .= !empty($btn_brdr_radi) ? 'border-radius:'.esc_attr($btn_brdr_radi).';' : '';
				}
			$custom_css .= '}';
			
			$custom_css .= '.sidebar_corporate .widget_search form .search-submit{ color: '.esc_attr($btn_text_color).' }';
			$custom_css .= '.sidebar_corporate .widget_search form .search-submit:hover{ color: '.esc_attr($btn_hov_text_color).' }';
			
			if($btn_hover_chk == 1){
				$custom_css .= '.form-submit input[type="submit"]:hover,.widget_tag_cloud .tagcloud a:hover,.sidebar_corporate .widget_tag_cloud .tagcloud a:hover,.sidebar_blog .widget_tag_cloud .tagcloud a:hover,.modern_btn:hover,.post-navigation > .nav-links > div[class*="nav-"] > a:hover:before,.search-submit:hover,.modern_search_pagination li:hover a:hover,.modern_search_pagination li.active a:hover,.modern_sidebar_wrapper button:hover,.sidebar_blog .widget_newsletter_widget .modern_newsletter_box .newsletter_form .newsletter_widget_submit:hover,.widget .widget-title:hover:after,.sidebar_dark .modern_sidebar_wrapper .widget-title:hover:after, .page.sidebar_dark .modern_sidebar_wrapper .widget-title:hover:after,.woocommerce .widget_price_filter .ui-slider .ui-slider-range:hover,.woocommerce .widget_price_filter .ui-slider .ui-slider-handle:hover, .woocommerce .widget_price_filter .ui-slider .ui-slider-handle:hover,.widget.woocommerce.widget_product_search button:hover,.widget.woocommerce.widget_product_tag_cloud .tagcloud a:hover,.sidebar_blog .widget_search form .search-submit:hover,.sidebar_dark .widget_tag_cloud .tagcloud a:hover,.modern_single_default .modern_blog_related .slick-arrow:hover,.modern_single_dark a.modern_btn:hover,.woocommerce #respond input#submit:hover,.entry-content .page-links a:hover,.archive a.modern_btn:hover, .category a.modern_btn:hover, .search a.modern_btn:hover
				{';
		
				if($btn_hov_color_style == 'solid'){
					$custom_css .= 'background:'.$btn_hov_back_color.';';
				}else{
					$grad_values = array();
					$grad_values['type']     = $btn_hov_gra_type;
					$grad_values['degree']   = $btn_hov_gra_degree;
					$grad_values['color1']   = $btn_hov_grad_color1;
					$grad_values['color2']   = $btn_hov_grad_color2;
					$grad_values['percent1'] = $btn_hov_gra_per1;
					$grad_values['percent2'] = $btn_hov_gra_per2;
					$custom_css .= modern_set_gradient_color($grad_values);
				}
				
				$custom_css .= 'color:'.esc_attr($btn_hov_text_color).';';
				if( $btn_border_chk == 1 ){
					$custom_css .= !empty($btn_brdr_hvr_color) ? 'border-color:'.esc_attr($btn_brdr_hvr_color).';' : '';
				}
				$custom_css .= '}';
			}
		
		
		//Sidebar Settings
		$custom_css .= '.widget .widget-title,.sidebar_dark .modern_sidebar_wrapper .widget-title, .page.sidebar_dark .modern_sidebar_wrapper .widget-title,.woocommerce h2.widget-title{';
		$custom_css .= !empty($sid_hbc) ? 'background:'.$sid_hbc.'; padding: 14px 18px; display: inline-block;' : '';
		$custom_css .= 'color:'.$sid_hc.';'; 
		$custom_css .= 'font-size:'.rtrim($sid_hfs,'px').'px;';
		$custom_css .= 'line-height:'.rtrim($sid_lh,'px').'px;';
		$custom_css .= 'letter-spacing:'.rtrim($side_hed_ltr_spc,'px').'px;';
		
		if($side_dvdr!='none'){
			if( $side_dvdr == 'left'){
				$custom_css .= 'border-left: '.rtrim($side_brdr_width,'px').'px solid '.esc_html($side_dvdr_clr).';';
				$custom_css .= 'padding-left: 10px;padding-bottom: 0px;';
			}
			if( $side_dvdr == 'right'){
				$custom_css .= 'border-right: '.rtrim($side_brdr_width,'px').'px solid '.esc_html($side_dvdr_clr).';';
				$custom_css .= 'padding-right: 10px;padding-bottom: 0px;';
			}
		}
		//Heading Border
		if($side_head_border=='on'){
			$custom_css .= 'border: '.rtrim($side_head_brdr_width,'px').'px '.$side_head_border_style.' '.$side_head_brdr_clr.';';
			$custom_css .= 'border-radius: '.$side_head_brdr_radius.';';
			$custom_css .= 'padding: 14px 18px;;';
		}
		$custom_css .= '}';
		
		//Divider
		if($side_dvdr=='bottom' || $side_dvdr=='horizontal_right'){
			$custom_css .= '.widget .widget-title:after{';
			$custom_css .= (!empty($side_brdr_length)) ? 'width: '.esc_html(rtrim($side_brdr_length,'px')).'px;' : '';
			$custom_css .= (!empty($side_dvdr_clr)) ? 'border-color: '.esc_html($side_dvdr_clr).';' : '';
			$custom_css .= (!empty($side_brdr_width)) ? 'border-width: '.esc_html(rtrim($side_brdr_width,'px')).'px;' : '';
			$custom_css .= ($side_dvdr == 'horizontal_right') ? 'top: 50%; margin: 0 10px; left: 100%;' : '';
			$custom_css .= '}';
			$custom_css .= $side_dvdr=='horizontal_right' ? '.woocommerce h2.widget-title{ padding-bottom:0px; }' : '';
		}
		
		$custom_css .= 'a,.modern_sidebar_wrapper .modern_blog_posts .post_title a,.widget ul li a,.sidebar_dark .widget_search form .search-submit,.sidebar_dark .modern_blog_posts .modern_blog_data .post_title > a,.sidebar_dark .widget.widget_calendar .calendar_wrap > table > tbody > tr > td a, .sidebar_dark .widget.widget_calendar .calendar_wrap > table > tfoot > tr > td a,.sidebar_dark .widget_newsletter_widget .modern_newsletter_box .newsletter_form .newsletter_widget_submit,.widget.woocommerce ul.product-categories li a,.modern_single_square a{ color:'.$sid_link_clr.'; }';
		
		$custom_css .= '.sidebar_blog .widget ul li:before,.sidebar_dark .widget ul li a:before,.widget.widget_calendar .calendar_wrap > table > tbody > tr > td#today > a{ background:'.esc_attr($sid_hov_clr).'; }';
		
		$custom_css .= 'a:hover,.widget ul li a:hover,.widget ul li a:hover,.sidebar_blog .widget ul li a:hover,.sidebar_dark .widget ul li a:hover,.widget_contact ul li p span,.widget_contact ul li a span,.widget_contact ul li > span,.widget_contact ul li a:hover,.modern_sidebar_wrapper .modern_blog_posts .post_title a:hover,.widget.woocommerce ul.product-categories li a:hover,.widget ul li a:hover,.sidebar_corporate .widget_newsletter_widget .modern_newsletter_box .newsletter_form .newsletter_widget_submit:hover,.sidebar_dark .widget_search form .search-submit:hover,.sidebar_dark .modern_blog_posts .modern_blog_data .post_title > a:hover,.sidebar_dark .widget.widget_calendar .calendar_wrap > table > tbody > tr > td a:hover, .sidebar_dark .widget.widget_calendar .calendar_wrap > table > tfoot > tr > td a:hover,.sidebar_dark .widget_newsletter_widget .modern_newsletter_box .newsletter_form .newsletter_widget_submit:hover,.sidebar_corporate .widget_categories ul li,.modern_sidebar_wrapper #wp-calendar tr td a,.widget_twitter_feed .twitter_feeds ul li span{ color:'.esc_attr($sid_hov_clr).'; }';
		
		$custom_css .= '.widget.widget_categories > ul > li > a:before, .widget.widget_archive > ul > li > a:before, .widget.widget_recent_entries > ul > li > a:before,.sidebar_corporate .widget_recent_comments ul li.recentcomments:before, .sidebar_corporate .widget ul li a:before,.widget.widget_nav_menu ul > li a:before,.widget.woocommerce ul.product-categories li a:before,.woocommerce h2.widget-title:after{ border-color:'.$sid_hov_clr.'; }';
		
		//Defualt Templates
		if(is_search() || is_archive() || is_404() || is_home()){
			if(!empty($dic)){
			$custom_css .= '.entry-content a,.edit-link a,.meta_date span,.modern_blog .modern_blog_detail .entry-footer > span > i,.modern_blog_tags a:hover,.modern_blog .modern_blog_detail > .modern_blog_meta > ul > li > i{ color:'.esc_attr($dic).'; }';
			}
			
			if(!empty($dbbc)){
			$custom_css .= '.modern_blog_share a:hover{ background:'.esc_attr($dbbc).'; color:'.esc_attr($dbtc).'; }';
			$custom_css .= '.blog_error_data h2{ color:'.esc_attr($dbbc).'; }';
			}
			
			if(!empty($dac)){
			//$custom_css .= $default_post_style == 'modern_single_dark' ? 'body{ background:#080f1e; }' : '';
			$custom_css .= !empty($dac) ? '.edit-link a,.modern_blog .modern_blog_detail > h3 > a,.modern_blog .modern_blog_detail .entry-footer > span > a,.modern_single_dark .modern_blog_wrapper .modern_blog_detail .entry-title a,.modern_single_dark .modern_blog_detail .entry-footer > .cat-links > a,.modern_blog_share h6{ color:'.esc_attr($dac).'; }' : '';
			}
			
			if(!empty($dahc)){
			$custom_css .= '.entry-content a:hover,.modern_blog .modern_blog_detail .entry-footer > span > a:hover,.modern_blog .modern_blog_detail > h3 > a:hover,.modern_blog_detail > .modern_blog_meta > ul > li > span a:hover,.modern_single_default .modern_blog_detail .modern_blog_meta > ul > li a:hover,.modern_blog .modern_blog_detail .entry-footer > .cat-links > a:hover,.modern_single_dark .modern_blog_wrapper .modern_blog_detail .entry-title a:hover{ color:'.esc_attr($dahc).'; }';
			}
		}
	
		//Woocommerce
		if(class_exists("Woocommerce")){
			$custom_css .= '.woocommerce span.onsale,.woocommerce a.button:hover,.woocommerce div.product .woocommerce-tabs ul.tabs li,.woocommerce div.product form.cart button.single_add_to_cart_button,.woocommerce button.button:hover,.woocommerce-checkout .wpb_wrapper table.shop_table thead tr th,.woocommerce h2.widget-title:after,.woocommerce #respond input#submit, .woocommerce a.button, .woocommerce button.button, .woocommerce input.button, .modern_mini_cart .modern_cart_box .woocommerce-mini-cart__buttons a{ background-color:'.$wbc.'; color: '.$wtc.'; }';
			
			$custom_css .= '.woocommerce a.button:hover,.woocommerce button.button:hover,.modern_mini_cart .modern_cart_box .woocommerce-mini-cart__buttons a:hover,.woocommerce div.product form.cart button.single_add_to_cart_button:hover,.woocommerce-cart .cart_totals .wc-proceed-to-checkout .checkout-button:hover,.woocommerce-checkout .wpb_wrapper .woocommerce-checkout-payment .button:hover{ background-color:'.$wbch.'; color: '.$wtch.'; }';
			
			$custom_css .= '.woocommerce #respond input#submit, .woocommerce a.button, .woocommerce button.button, .woocommerce input.button, .modern_mini_cart .modern_cart_box .woocommerce-mini-cart__buttons a,.woocommerce div.product form.cart button.single_add_to_cart_button,.woocommerce div.product .woocommerce-tabs ul.tabs li,.modern_mini_cart .modern_cart_box .woocommerce-mini-cart__buttons a{ border-color:'.$wbbc.'; border-radius: '.$wbr.'; }';
			
			$custom_css .= '.woocommerce a.button:hover,.woocommerce button.button:hover,.woocommerce #respond input#submit.alt:hover, .woocommerce a.button.alt:hover, .woocommerce button.button.alt:hover, .woocommerce input.button.alt:hover,.woocommerce div.product form.cart button.single_add_to_cart_button:hover,.modern_mini_cart .modern_cart_box .woocommerce-mini-cart__buttons a:hover{ border-color:'.$wbbch.'; }';
			
			$custom_css .= '.woocommerce div.product .woocommerce-tabs ul.tabs li.active{ border-bottom-color:'.$wbbc.'; }';
			$custom_css .= '.woocommerce ul.products li.product .price,.modern_single_default a,.woocommerce div.product p.price{ color:'.$wlc.'; }';
			
			$custom_css .= '.woocommerce-message:before, .woocommerce-info:before{ color:'.$wbc.'; }';
			
			$custom_css .= '.woocommerce nav.woocommerce-pagination ul li span.current{ background:'.$wpb.'; color:'.$wpt.' }';
			$custom_css .= '.woocommerce nav.woocommerce-pagination ul li a:hover{ background:'.$wpbh.'; color:'.$wpth.' }';
			
			$custom_css .= '.modern_mini_cart .modern_cart_box .woocommerce-mini-cart__buttons a,.woocommerce-cart .cart_totals .wc-proceed-to-checkout .checkout-button,.woocommerce-checkout .wpb_wrapper .woocommerce-checkout-payment .button{ background-color:'.$wbc.';border-color: '.$wbbc.';color: '.$wtc.' }';
			$custom_css .= '.woocommerce-message, .woocommerce-info{ border-top-color:'.$wbbc.'; }';
			$custom_css .= '.woocommerce nav.woocommerce-pagination ul.page-numbers{ border-radius:'.$wpr.'; }';
			$custom_css .= '.woocommerce ul.products li.product .woocommerce-loop-product__title,span.woocommerce-Price-amount.amount{ color:'.$woo_txt_clr.'; }';
		}
		
		//Sticky Bar
		if($bar_switch == 1){
			$custom_css .= '.hs_stickybar_wrapper > .hs_stickybar_inner{ background-color:'.esc_attr($bar_back_color).';}';
			$custom_css .= '.hs_stickybar_toggle{ border-bottom: 30px solid '.esc_attr($bar_back_color).'; }';
			$custom_css .= '.all4_countdown,h1,.all4_countdown:after{ color: '.esc_attr($bar_text_color).'; }';
			$custom_css .= '.hs_stick_btn{ background-color:'.esc_attr($timer_btn_bak_color).'; color: '.esc_attr($timer_btn_txt_color).'; }';
		}
		
		//Header Defautl Icons Color
		$custom_css .= '.modern_header_icon .fa{ color:'.esc_attr($hd_icolor).';}';
		$custom_css .= '.modern_header_icon > ul > li.modern_nav_toggle > span{ background:'.esc_attr($hd_icolor).';}';
		
		if($header == 'toggle-header'){
			$custom_css .= '.modern_toggle_header .modern_toggle_box span{ background:'.esc_attr($hd_icolor).';}';
		}
		
		//Heading Tags and Page
		$custom_css .= 'h1,h2,h3,h4,h5,h6,.h1,.h2,.h3,.h4,.h5,.h6,p{ margin:0px; }';
		$custom_css .= '.modern_copyright{ margin:0px; }';
		
		//Boxed Layout
		$custom_css .= '.modern_boxed_wrapper{ background:'.esc_attr($boxed_color).'; }';
		
		//Loader Background
		$custom_css .= !empty($loader_bak_clr) ? '.modern_preloader.modern_custom_loader{ background:'.esc_attr($loader_bak_clr).'; }' : '';
		
		//Back Top Button Color
		if( $backtotop == true ){
			$custom_css .= '.modern_gotop .modern_go_top{ background:'.esc_attr($backtotop_color).'; }';
			$custom_css .= '.modern_gotop:before{ background:'.esc_attr($backtotop_color).'; }';
		}
		
		
		
		//Under Construction
		if( is_page_template('template-parts/modern-underconstruction.php') ){
			$custom_css .= '.mt4_construction_data h1{ color:'.esc_attr($uc_head_color).'; }';
			$custom_css .= '.mt4_construction_data p{ color:'.esc_attr($uc_text_color).'; }';
			
			$custom_css .= '.modern_countdown_wrapper .all4_countdown{';
				$custom_css .= !empty($uc_box_back_clr) ? 'background: '.$uc_box_back_clr.';' : '';
				$custom_css .= !empty($uc_timer_number_color) ? 'color: '.$uc_timer_number_color.';' : '';
				$custom_css .= !empty($uc_timer_border_color) ? 'border-color: '.$uc_timer_border_color.';' : '';
			$custom_css .= '}';
			
			$custom_css .= '.modern_countdown_wrapper .style5_countdown span{';
				$custom_css .= !empty($uc_box_back_clr) ? 'background: '.$uc_box_back_clr.';' : '';
				$custom_css .= !empty($uc_timer_number_color) ? 'color: '.$uc_timer_number_color.';' : '';
				$custom_css .= !empty($uc_timer_border_color) ? 'border-color: '.$uc_timer_border_color.';' : '';
			$custom_css .= '}';
			$custom_css .= !empty($uc_timer_border_color) ? '.modern_countdown_style2 .all4_countdown:before {border-color: '.$uc_timer_border_color.'; opacity:0.5;}' : '';
			$custom_css .= !empty($uc_timer_label_color) ? '.modern_countdown_wrapper .countdown_label {color: '.$uc_timer_label_color.';}' : '';
			
		}
		
		echo '<style type="text/css">'.$custom_css.'</style>';
	}
	
	public function modern_setGlobaloption(){
		 global $modern_redux,$post; 
		 $local = array();
		 $array = array();
		 $array = modern_global_options();
		 $local['site_logo'] = !empty($array['site_logo']['url']) ? $array['site_logo']['url'] : get_template_directory_uri() . '/assets/images/modern-logo.png';
		 $ID = isset($post->ID) ? $post->ID : 0;
		 
		 $meta_opt = function_exists('redux_post_meta') ? redux_post_meta('modern_options',$ID) : array();
		 
		/* Header */
		if( isset($meta_opt['modern_override_header']) && $meta_opt['modern_override_header'] == 1 ){
			$local['header_overide'] = "1";
			$local['header_switch'] = $meta_opt['modern_header_switch'];
			$local['site_logo'] = isset($meta_opt['modern_site_logo']['url']) ? $meta_opt['modern_site_logo']['url'] : '';
			$local['header'] = $meta_opt['modern_header']; 
			$local['header_position'] = $meta_opt['modern_toggle_header_position']; 
			$local['header_fix'] = $meta_opt['modern_fixed_header'];
			$local['fix_header_bg'] = $meta_opt['modern_fix_header_bg'];
			$local['fix_header_txt_clr'] = $meta_opt['modern_fix_header_txt_clr'];
			$local['current_menu_clr'] = $meta_opt['modern_fix_header_current_page_clr'];
			$local['header_main_menu'] = $meta_opt['modern_header_main_menu']; 
			$local['user_icon'] = $meta_opt['modern_user_icon']; 
			$local['search_icon'] = $meta_opt['modern_search_icon']; 
			$local['h_bg_color'] = $meta_opt['modern_header_bg']; 
			$local['logo_back'] = $meta_opt['modern_logo_back']; 
			$local['h_padding'] = $meta_opt['modern_header_padding']; 
			$local['h_n_txt_color'] = $meta_opt['modern_navigation_txt_color']; 
			$local['h_n_htxt_color'] = $meta_opt['modern_navigation_hovr_txt_color']; 
			$local['submenu_bg_color'] = $meta_opt['modern_submenu_bg_color']; 
			$local['submenu_txt_color'] = $meta_opt['modern_submenu_txt_color']; 
			$local['submenu_hovr_txt_color'] = $meta_opt['modern_submenu_hovr_txt_color']; 
			$local['submenu_bg_hvr_color'] = $meta_opt['modern_submenu_bg_hvr_color'];
			$local['mega_widg_head_clr'] = $meta_opt['modern_mega_widg_head_clr'];
			$local['mega_widg_txt_clr'] = $meta_opt['modern_mega_widg_txt_clr'];
			$local['hd_icolor'] = $meta_opt['modern_header_icon_color'];
			$local['scl_bx_clr'] = $meta_opt['modern_social_box'];
			
			$local['header_btn_switch'] = $meta_opt['modern_header_btn_switch'];
			$local['header_btn_text'] = $meta_opt['modern_header_btn_text'];
			$local['header_btn_link'] = $meta_opt['modern_header_btn_link'];
			$local['header_page'] = ''; // User can create custom header on a single page.
			$local['menu_alginment'] = '';
		}else{
			$local['header_overide'] = "0";
			if(!empty($array)){
				$local['header_switch'] = ( isset($array['header_switch']) && $array['header_switch'] == 0 ) ? "0" : "1";
			}else{
				$local['header_switch'] = '1';
			}
			$local['header'] = isset($array['header']) ? $array['header'] : 'default';
			$local['header_position'] = isset($array['toggle_header_position']) ? $array['toggle_header_position'] : 'header-top';
			$local['header_fix'] = isset($array['fixed_header']) ? $array['fixed_header'] : '';
			$local['fix_header_bg'] = isset($array['fix_header_bg']) ? $array['fix_header_bg'] : '';
			$local['fix_header_txt_clr'] = isset($array['fix_header_txt_clr']) ? $array['fix_header_txt_clr'] : '';
			$local['current_menu_clr'] = isset($array['fix_header_current_page_clr']) ? $array['fix_header_current_page_clr'] : '';
			$local['header_main_menu'] = isset($array['header_main_menu']) ? $array['header_main_menu'] : '';
			$local['user_icon'] = (isset($array['user_icon']) && $array['user_icon']) ? $array['user_icon'] : '';
			$local['search_icon'] = (isset($array['search_icon']) && $array['search_icon']) ? $array['search_icon'] : '';
			$local['h_bg_color'] = !empty($array['header_bg']) ? $array['header_bg'] : '#313131';
			$local['logo_back'] = !empty($array['logo_back']) ? $array['logo_back'] : '#313131';
			$local['h_padding'] = !empty($array['header_padding']) && is_array($array['header_padding']) ? $array['header_padding'] : array('padding-top'=>'19px','padding-bottom'=>'45px');
			$local['h_n_txt_color'] = !empty($array['navigation_txt_color']) ? $array['navigation_txt_color'] : '#ffffff';
			$local['h_n_htxt_color'] = !empty($array['navigation_hovr_txt_color']) ? $array['navigation_hovr_txt_color'] : '#0eb2ff';
			$local['submenu_bg_color'] = !empty($array['submenu_bg_color']) ? $array['submenu_bg_color'] : '#ffffff';
			$local['submenu_txt_color'] = !empty($array['submenu_txt_color']) ? $array['submenu_txt_color'] : '#676767';
			$local['submenu_hovr_txt_color'] = !empty($array['submenu_hovr_txt_color']) ? $array['submenu_hovr_txt_color'] : '#0eb2ff';
			$local['submenu_bg_hvr_color'] = !empty($array['submenu_bg_hvr_color']) ? $array['submenu_bg_hvr_color'] : '';
			$local['hd_icolor'] = !empty($array['header_icon_color']) ? $array['header_icon_color'] : '#222';
			$local['mega_widg_head_clr'] = !empty($array['mega_widg_head_clr']) ? $array['mega_widg_head_clr'] : '';
			$local['mega_widg_txt_clr'] = !empty($array['mega_widg_txt_clr']) ? $array['mega_widg_txt_clr'] : '';
			$local['scl_bx_clr'] = !empty($array['social_box']) ? $array['social_box'] : '';
			
			$local['header_btn_switch'] = !empty($array['header_btn_switch']) ? $array['header_btn_switch'] : '';
			$local['header_btn_text'] = !empty($array['header_btn_text']) ? $array['header_btn_text'] : '';
			$local['header_btn_link'] = !empty($array['header_btn_link']) ? $array['header_btn_link'] : '';
			$local['header_page'] = !empty($array['header_page']) ? $array['header_page'] : '';
			$local['menu_alginment'] = !empty($array['menu_alginment']) ? $array['menu_alginment'] : '';
		}
		/* Header */
		
		/* Pre Header */
		if( isset($meta_opt['modern_override_preheader']) && $meta_opt['modern_override_preheader'] == 1 ){
			$local['top_header'] = $meta_opt['modern_top_header'] == 1 ? 1 : '';
			$local['header_layout'] = $meta_opt['modern_header_layout'];
			$local['preheader_sorter'] = $meta_opt['modern-preheader-sorter']['enabled'];
			
			$local['pre_btn_txt']  = $meta_opt['modern_pre_button_text'];
			$local['pre_btn_link']  = $meta_opt['modern_pre_button_link'];
			$local['pre_btn_brdr_radi']  = $meta_opt['modern_pre_btn_brdr_radi'];
			
			//PreHeader Button Settings
			$local['pre_btn_color_style'] = $meta_opt['mv4_pre_header_btn_color_style'];
			$local['pre_btn_back_color'] = $meta_opt['mv4_pre_header_btn_back_color'];
			$local['pre_btn_grad_color1'] = $meta_opt['mv4_pre_header_btn_grad_color1'];
			$local['pre_btn_grad_color2'] = $meta_opt['mv4_pre_header_btn_grad_color2'];
			$local['pre_btn_gra_per1'] = $meta_opt['mv4_pre_header_btn_gra_per1'];
			$local['pre_btn_gra_per2'] = $meta_opt['mv4_pre_header_btn_gra_per2'];
			$local['pre_btn_gra_type'] = $meta_opt['mv4_pre_header_btn_gra_type'];
			$local['pre_btn_gra_degree'] = $meta_opt['mv4_pre_header_btn_gra_degree'];
			$local['pre_btn_text_color'] = $meta_opt['mv4_pre_header_btn_text_color'];
			
			//PreHeader Button Hover Settings
			$local['pre_btn_hover_chk'] = $meta_opt['mv4_pre_header_btn_hover_chk'];
			$local['pre_btn_hov_color_style'] = $meta_opt['mv4_pre_header_btn_hov_color_style'];
			$local['pre_btn_hov_back_color'] = $meta_opt['mv4_pre_header_btn_hov_back_color'];
			$local['pre_btn_hov_grad_color1'] =$meta_opt['mv4_pre_header_btn_hov_grad_color1'];
			$local['pre_btn_hov_grad_color2'] = $meta_opt['mv4_pre_header_btn_hov_grad_color2'];
			$local['pre_btn_hov_gra_per1'] = $meta_opt['mv4_pre_header_btn_hov_gra_per1'];
			$local['pre_btn_hov_gra_per2'] = $meta_opt['mv4_pre_header_btn_hov_gra_per2'];
			$local['pre_btn_hov_gra_type'] = $meta_opt['mv4_pre_header_btn_hov_gra_type'];
			$local['pre_btn_hov_gra_degree'] = $meta_opt['mv4_pre_header_btn_hov_gra_degree'];
			$local['pre_btn_hov_text_color'] = $meta_opt['mv4_pre_header_btn_hov_text_color'];
						
			$local['topbar_pages'] = $meta_opt['modern_topbar_pages'];
			$local['link_txt_color'] = $meta_opt['modern_topbar_page_link_color_Text']; 
			$local['link_txt_hvr_color'] = $meta_opt['modern_topbar_page_link_bg_color_Text'];
			
			$local['slider_heading'] = $meta_opt['modern_slider_heading']; 
			$local['news_posts'] = $meta_opt['modern_news_posts']; 
			$local['slider_head_backclr'] = $meta_opt['modern_slider_headbackclr']; 
			$local['slider_head_txtclr'] = $meta_opt['modern_slider_headtxtclr']; 
			
			$local['notice1'] = $meta_opt['modern_top_notice1']; 
			$local['notice2'] = $meta_opt['modern_top_notice2']; 
			$local['icon1'] = $meta_opt['modern_top_icon1']; 
			$local['icon2'] = $meta_opt['modern_top_icon2']; 
			$local['icon_clr'] = $meta_opt['modern_top_icon_clr'];
			
			$local['h_tb_padding'] = $meta_opt['modern_topbar_padding']; 
			$local['h_t_bg_color'] = $meta_opt['modern_header_topbar_bg']; 
			$local['t_color'] = $meta_opt['modern_header_topbar_color'];
			$local['preheader_layout'] = $meta_opt['modern_preheader_layout'];
		}else{
			$local['top_header'] = (isset($array['top_header']) && $array['top_header']) ? $array['top_header'] : '';
			$local['header_layout'] = isset($array['header_layout']) ? $array['header_layout'] : '';
			$local['preheader_sorter'] = isset($array['preheader-sorter']) ? $array['preheader-sorter']['enabled'] : array();
			
			$local['pre_btn_txt']  = isset($array['pre_button_text']) ? $array['pre_button_text'] : '';
			$local['pre_btn_link'] = isset($array['pre_button_link']) ? $array['pre_button_link'] : '';			
			$local['pre_btn_brdr_radi'] = isset($array['pre_btn_brdr_radi']) ? $array['pre_btn_brdr_radi'] : '';			
			
			//PreHeader Button Settings
			$local['pre_btn_color_style'] = isset($array['pre_header_btn_color_style']) ? $array['pre_header_btn_color_style'] : 'solid';
			$local['pre_btn_back_color'] = isset($array['pre_header_btn_back_color']) ? $array['pre_header_btn_back_color'] : '';
			$local['pre_btn_grad_color1'] = isset($array['pre_header_btn_grad_color1']) ? $array['pre_header_btn_grad_color1'] : '';
			$local['pre_btn_grad_color2'] = isset($array['pre_header_btn_grad_color2']) ? $array['pre_header_btn_grad_color2'] : '';
			$local['pre_btn_gra_per1'] = isset($array['pre_header_btn_gra_per1']) ? $array['pre_header_btn_gra_per1'] : '';
			$local['pre_btn_gra_per2'] = isset($array['pre_header_btn_gra_per2']) ? $array['pre_header_btn_gra_per2'] : '';
			$local['pre_btn_gra_type'] = isset($array['pre_header_btn_gra_type']) ? $array['pre_header_btn_gra_type'] : '';
			$local['pre_btn_gra_degree'] = isset($array['pre_header_btn_gra_degree']) ? $array['pre_header_btn_gra_degree'] : '';
			$local['pre_btn_text_color'] = isset($array['pre_header_btn_text_color']) ? $array['pre_header_btn_text_color'] : '';
			
			//PreHeader Button Hover Settings
			$local['pre_btn_hover_chk'] = isset($array['pre_header_btn_hover_chk']) ? $array['pre_header_btn_hover_chk'] : '';
			$local['pre_btn_hov_color_style'] = isset($array['pre_header_btn_hov_color_style']) ? $array['pre_header_btn_hov_color_style'] : 'solid';
			$local['pre_btn_hov_back_color'] = isset($array['pre_header_btn_hov_back_color']) ? $array['pre_header_btn_hov_back_color'] : '';
			$local['pre_btn_hov_grad_color1'] = isset($array['pre_header_btn_hov_grad_color1']) ? $array['pre_header_btn_hov_grad_color1'] : '';
			$local['pre_btn_hov_grad_color2'] = isset($array['pre_header_btn_hov_grad_color2']) ? $array['pre_header_btn_hov_grad_color2'] : '';
			$local['pre_btn_hov_gra_per1'] = isset($array['pre_header_btn_hov_gra_per1']) ? $array['pre_header_btn_hov_gra_per1'] : '';
			$local['pre_btn_hov_gra_per2'] = isset($array['pre_header_btn_hov_gra_per2']) ? $array['pre_header_btn_hov_gra_per2'] : '';
			$local['pre_btn_hov_gra_type'] = isset($array['pre_header_btn_hov_gra_type']) ? $array['pre_header_btn_hov_gra_type'] : '';
			$local['pre_btn_hov_gra_degree'] = isset($array['pre_header_btn_hov_gra_degree']) ? $array['pre_header_btn_hov_gra_degree'] : '';
			$local['pre_btn_hov_text_color'] = isset($array['pre_header_btn_hov_text_color']) ? $array['pre_header_btn_hov_text_color'] : '';
			
			$local['topbar_pages'] = isset($array['topbar_pages']) ? $array['topbar_pages'] : '';
			$local['link_txt_color'] = !empty($array['topbar_page_link_color_Text']) ? $array['topbar_page_link_color_Text'] : '#ffffff';
			$local['link_txt_hvr_color'] = !empty($array['topbar_page_link_bg_color_Text']) ? $array['topbar_page_link_bg_color_Text'] : '#0eb2ff';
			
			$local['h_tb_padding'] = !empty($array['topbar_padding']) && is_array($array['topbar_padding']) ? $array['topbar_padding'] : array('padding-top'=>'19px','padding-bottom'=>'45px');
			$local['h_t_bg_color'] = !empty($array['header_topbar_bg']) ? $array['header_topbar_bg'] : '#232323';
			$local['t_color'] = !empty($array['header_topbar_color']) ? $array['header_topbar_color'] : '#ffffff';		
						
			$local['slider_heading'] = !empty($array['slider_heading']) ? $array['slider_heading'] : 'Recent News';
			$local['news_posts'] = !empty($array['news_posts']) ? $array['news_posts'] : array();
			$local['slider_head_backclr'] = !empty($array['slider_headbackclr']) ? $array['slider_headbackclr'] : '#ff8a00';
			$local['slider_head_txtclr'] = !empty($array['slider_headtxtclr']) ? $array['slider_headtxtclr'] : '#ffffff';
			
			$local['notice1'] = !empty($array['top_notice1']) ? $array['top_notice1'] : '';
			$local['notice2'] = !empty($array['top_notice2']) ? $array['top_notice2'] : '';
			$local['icon1'] = !empty($array['top_icon1']) ? $array['top_icon1'] : '';
			$local['icon2'] = !empty($array['top_icon2']) ? $array['top_icon2'] : '';
			$local['icon_clr'] = !empty($array['top_icon_clr']) ? $array['top_icon_clr'] : '';
			$local['preheader_layout'] = !empty($array['preheader_layout']) ? $array['preheader_layout'] : '';
		}
		/* Pre Header */
		
		/* Page Title */
		if(isset($meta_opt['modern_override_page_title']) && $meta_opt['modern_override_page_title'] == 1){
			$local['post_title_overide'] = "1";
			$local['page_title_switch'] = $meta_opt['modern_page_title_switch'];
			$local['page_title_color'] = $meta_opt['modern_page_title_color'];
			$local['page_title_padding'] = $meta_opt['modern_page_title_padding']; 
			$local['page_title_bg_color_from'] = $meta_opt['modern_page_title_bg_color']['from'];
			$local['page_title_bg_color_to'] = $meta_opt['modern_page_title_bg_color']['to']; 
			$local['page_title_bg_image'] = $meta_opt['modern_page_title_bg_image'];
			$local['page_title_bg_video'] = $meta_opt['modern_page_title_bg_video'];
			$local['bg_video_muted'] = $meta_opt['modern_bg_video_muted'];
			$local['page_title'] = $meta_opt['modern_page_title']; 
			$local['title_transformation'] = $meta_opt['modern_title_transformation']; 
			$local['page_title_overlay'] = $meta_opt['modern_page_title_overlay_switch']; 
			$local['page_title_overlay_color'] = $meta_opt['modern_page_title_overlay_color'];
			$local['page_title_bottom_space'] = $meta_opt['page_title_bottom_space'];
			$local['breadcrumb_switch'] = $meta_opt['modern_breadcrumb_switch'];
			$local['breadcrumb_color'] = $meta_opt['modern_breadcrumb_color'];
		}else{			
			$local['post_title_overide'] = "0";
			$local['page_title_switch'] = ( isset($array['page_title_switch']) && $array['page_title_switch'] == false ) ? false : true;
			$local['page_title_color'] = !empty($array['page_title_color']) ? $array['page_title_color'] : '';
			$local['page_title_overlay_color'] = !empty($array['page_title_overlay_color']) ? $array['page_title_overlay_color'] : '#3891ff';
			$local['page_title_padding'] = !empty($array['page_title_padding']) && is_array($array['page_title_padding']) ? $array['page_title_padding'] : array('padding-top'=>'60px','padding-right'=>'45px','padding-bottom'=>'60px','padding-left'=>'45px');
			$local['page_title_bg_color_from'] = !empty($array['page_title_bg_color']['from']) ? $array['page_title_bg_color']['from'] : '#5575e3';
			$local['page_title_bg_color_to'] = !empty($array['page_title_bg_color']['to']) ? $array['page_title_bg_color']['to'] : '#5575e3';
			$local['page_title_bg_image'] = !empty($array['page_title_bg_image']) ? $array['page_title_bg_image'] : '';
			$local['page_title_bg_video'] = !empty($array['page_title_bg_video']) ? $array['page_title_bg_video'] : '';
			$local['bg_video_muted'] = !empty($array['bg_video_muted']) ? $array['bg_video_muted'] : '';
			$local['page_title'] = isset($array['page_title']) ? $array['page_title'] : 'title_center';
			$local['title_transformation'] = isset($array['title_transformation']) ? $array['title_transformation'] : 'uppercase';
			$local['page_title_overlay'] = ( isset($array['page_title_overlay_switch']) && $array['page_title_overlay_switch'] ) ? 'modern_pagetitle_overlay' : false;
			$local['page_title_bottom_space'] = true;
			$local['breadcrumb_switch'] = ( isset($array['breadcrumb_switch']) && $array['breadcrumb_switch'] == '0' ) ? false : true;
			$local['breadcrumb_color'] = !empty($array['breadcrumb_color']) ? $array['breadcrumb_color'] : '';
		}
		/* Page Title */
		/* Footer */
		
		if(isset($meta_opt['modern_override_footer']) && $meta_opt['modern_override_footer'] == 1){
			$local['footer_overide'] = "1";
			$local['footer_switch'] = $meta_opt['modern_footer_switch'];
			$local['footer_page'] = $meta_opt['modern_footer_page'];
			
			$local['footer_background'] = $meta_opt['modern_footer_background'];
			$local['footer_bg_color'] = $meta_opt['modern_footer_bg_color'];
			$local['footer_back_img'] = $meta_opt['modern_footer_back_img'];
			$local['footer_style'] = $meta_opt['modern_footer_style'];
			$local['footer_text'] = $meta_opt['modern_footer_text']; 
			$local['footer_bar_pages'] = $meta_opt['modern_footer_bar_pages']; 
			$local['footerbar_social'] = $meta_opt['modern_footerbar_social'];
			$local['copy_back_color'] = $meta_opt['modern_copy_back_color']; 
			$local['copy_links_color'] = $meta_opt['modern_copy_links_color']; 
			$local['copy_linkhover_color'] = $meta_opt['modern_copy_linkhover_color'];
			$local['copy_txt_color'] = $meta_opt['modern_copy_txt_color'];
		}else{
			$local['footer_overide'] = "0";
			if(!empty($array)){
				$local['footer_switch'] = ( isset($array['footer_switch']) && !$array['footer_switch'] ) ? false : true;
			}else{
				$local['footer_switch'] = true;
			}
			$local['footer_page'] = (isset($array['footer_page']) && !empty($array['footer_page'])) ? $array['footer_page'] : false;
			
			$local['footer_background'] = isset($array['footer_background']) ? $array['footer_background'] : '';
			$local['footer_bg_color'] = isset($array['footer_bg_color']) ? $array['footer_bg_color'] : '';
			$local['footer_back_img'] = isset($array['footer_back_img']) ? $array['footer_back_img'] : '';
			$local['footer_style'] = isset($array['footer_style']) ? $array['footer_style'] : 'default';
			$local['footer_text'] = isset($array['footer_text']) ? $array['footer_text'] : '&copy; 2021 <a>Modern</a>. All right reserved';
			$local['footer_bar_pages'] = (isset($array['footer_bar_pages']) && !empty($array['footer_bar_pages'])) ? $array['footer_bar_pages'] : '';
			$local['footerbar_social'] = (isset($array['footerbar_social']) && $array['footerbar_social']) ? $array['footerbar_social'] : true;
			$local['copy_back_color'] = !empty($array['copy_back_color']) ? $array['copy_back_color'] : '#131313';
			$local['copy_links_color'] = !empty($array['copy_links_color']) ? $array['copy_links_color'] : '#0eb2ff';
			$local['copy_linkhover_color'] = !empty($array['copy_linkhover_color']) ? $array['copy_linkhover_color'] : '#0eb2ff';
			$local['copy_txt_color'] = !empty($array['copy_txt_color']) ? $array['copy_txt_color'] : '#ffffff';
		}
		/* Footer */
		
		/* Theme Layout */
		$local['boxed_layout'] = isset($array['boxed_layout']) && $array['boxed_layout'] == 1 ? true : false;
		$local['boxed_color'] = isset($array['boxed_color']) ? $array['boxed_color'] : '';
		/* Theme Layout */
		
		/* Sidebar */
		if(is_search() || is_archive() || is_404() || is_home()){ $post_override_sidebar = 0; }
		else{ $post_override_sidebar = isset($meta_opt['modern_override_sidebar']) ? $meta_opt['modern_override_sidebar'] : ''; }
		if($post_override_sidebar == 1){
			$local['sidebar_overide'] = "1";
			$local['sidebar_postion'] = $meta_opt['modern_sidebar_postion'];
			$local['sidebar_style']   = $meta_opt['modern_sidebar_style'];
			
			$local['sid_hbc']  = $meta_opt['sidebar_hea_bak'];
			$local['sid_hc']  = $meta_opt['sidebar_heads_color'];
			$local['sid_hfs']  = $meta_opt['side_hed_font_size'];
			$local['sid_lh']  = $meta_opt['side_hed_line_hight'];
			$local['side_hed_ltr_spc']  = $meta_opt['side_hed_ltr_spc'];
			$local['side_dvdr']  = $meta_opt['side_dvdr'];
			$local['side_brdr_length']  = $meta_opt['side_brdr_length'];
			$local['side_brdr_width']  = $meta_opt['side_brdr_width'];
			$local['side_dvdr_clr']  = $meta_opt['side_dvdr_clr'];
			$local['side_head_border']  = $meta_opt['side_head_border'];
			$local['side_head_border_style']  = $meta_opt['side_head_border_style'];
			$local['side_head_brdr_width']  = $meta_opt['side_head_brdr_width'];
			$local['side_head_brdr_clr']  = $meta_opt['side_head_brdr_clr'];
			$local['side_head_brdr_radius']  = $meta_opt['side_head_brdr_radius'];
			
			$local['sid_tc']  = $meta_opt['sidebar_texts_color'];
			$local['sid_hov_clr'] = $meta_opt['sidebar_hover_color'];
			$local['sid_link_clr'] = $meta_opt['sidebar_links_color'];
			
		}else{
			$local['sidebar_overide'] = "0";
			$local['sidebar_postion'] = isset($array['sidebar_postion']) ? $array['sidebar_postion'] : (get_post_type() == 'page' ? 'full' : 'right');
			$local['sidebar_style'] = isset($array['sidebar_style']) ? $array['sidebar_style'] : 'sidebar_default';
			$local['sid_hbc']  = isset($array['modern_sidebar_hea_bak']) ? $array['modern_sidebar_hea_bak'] : '';
			$local['sid_hc']  = isset($array['modern_sidebar_heads_color']) ? $array['modern_sidebar_heads_color'] : '';
			$local['sid_hfs']  = isset($array['modern_side_hed_font_size']) ? $array['modern_side_hed_font_size'] : '';
			$local['sid_lh']  = isset($array['modern_side_hed_line_hight']) ? $array['modern_side_hed_line_hight'] : '';
			$local['side_hed_ltr_spc']  = isset($array['modern_side_hed_ltr_spc']) ? $array['modern_side_hed_ltr_spc'] : '';
			$local['side_dvdr']  = isset($array['modern_side_dvdr']) ? $array['modern_side_dvdr'] : '';
			$local['side_brdr_length']  = isset($array['modern_side_brdr_length']) ? $array['modern_side_brdr_length'] : '';
			$local['side_brdr_width']  = isset($array['modern_side_brdr_width']) ? $array['modern_side_brdr_width'] : '';
			$local['side_dvdr_clr']  = isset($array['modern_side_dvdr_clr']) ? $array['modern_side_dvdr_clr'] : '';
			$local['side_head_border']  = isset($array['modern_side_head_brdr']) ? $array['modern_side_head_brdr'] : '';
			$local['side_head_border_style']  = isset($array['modern_side_head_border_style']) ? $array['modern_side_head_border_style'] : '';
			$local['side_head_brdr_width']  = isset($array['modern_side_head_brdr_width']) ? $array['modern_side_head_brdr_width'] : '';
			$local['side_head_brdr_clr']  = isset($array['modern_side_head_brdr_clr']) ? $array['modern_side_head_brdr_clr'] : '';
			$local['side_head_brdr_radius'] = isset($array['modern_side_head_brdr_radius']) ? $array['modern_side_head_brdr_radius'] : '';
			$local['sid_tc'] = isset($array['modern_sidebar_texts_color']) ? $array['modern_sidebar_texts_color'] : '';
			$local['sid_hov_clr'] = isset($array['modern_sidebar_hover_color']) ? $array['modern_sidebar_hover_color'] : '';
			$local['sid_link_clr'] = isset($array['modern_sidebar_links_color']) ? $array['modern_sidebar_links_color'] : '';
		}
		/* Sidebar */
		
		/* Social Settings */
		if(isset($meta_opt['modern_override_si_settings']) && $meta_opt['modern_override_si_settings'] == 1){
			$local['si_overide'] = "1";
			$local['si_clr'] = $meta_opt['modern_si_color'];
			$local['si_back_clr'] = $meta_opt['modern_si_back_clr'];
			$local['si_border_switch'] = $meta_opt['si_border_switch'];
			$local['si_border'] = $meta_opt['modern_si_border'];
			$local['si_border_radius'] = $meta_opt['modern_si_border_radius'];
			$local['si_hover_switch'] = $meta_opt['si_hover_switch'];
			$local['si_clr_hovr'] = $meta_opt['modern_si_clr_hovr'];
			$local['si_bak_clr_hovr'] = $meta_opt['modern_si_bak_clr_hovr'];
			$local['si_brder_clr_hovr'] = $meta_opt['modern_si_brder_clr_hovr'];
		}else{
			$local['si_overide'] = "0";
			$local['si_clr'] = !empty($array['si_color']) ? $array['si_color'] : '';
			$local['si_back_clr'] = !empty($array['si_back_color']) ? $array['si_back_color'] : '';
			$local['si_border_switch'] = !empty($array['si_border_switch']) ? $array['si_border_switch'] : '';
			$local['si_border'] = !empty($array['si_border_Style']) ? $array['si_border_Style'] : '';
			$local['si_border_radius'] = !empty($array['si_border_radius']) ? $array['si_border_radius'] : '';
			$local['si_hover_switch'] = !empty($array['si_hover_switch']) ? $array['si_hover_switch'] : '';
			$local['si_clr_hovr'] = !empty($array['si_color_hover']) ? $array['si_color_hover'] : '';
			$local['si_bak_clr_hovr'] = !empty($array['si_back_color_hover']) ? $array['si_back_color_hover'] : '';
			$local['si_brder_clr_hovr'] = !empty($array['si_bordr_color_hover']) ? $array['si_bordr_color_hover'] : '';
		}
		
		//Woocommerce
		//if(class_exists("Woocommerce")){
			$local['wbc'] = isset($array['woo_btn_back']) ? $array['woo_btn_back'] : '';
			$local['wbch'] = isset($array['woo_btn_back_hovr']) ? $array['woo_btn_back_hovr'] : '';
			$local['wtc'] = isset($array['woo_btn_txt']) ? $array['woo_btn_txt'] : '';
			$local['wtch'] = isset($array['woo_btn_txt_hovr']) ? $array['woo_btn_txt_hovr'] : '';
			$local['wbbc'] = isset($array['woo_btn_border_clr']) ? $array['woo_btn_border_clr'] : '';
			$local['wbbch'] = isset($array['woo_btn_border_clr_hvr']) ? $array['woo_btn_border_clr_hvr'] : '';
			$local['wbr'] = isset($array['woo_btn_radius']) ? $array['woo_btn_radius'] : '';
			$local['wlc'] = isset($array['woo_link_clr']) ? $array['woo_link_clr'] : '';
			$local['wpb'] = isset($array['woo_pagi_back']) ? $array['woo_pagi_back'] : '';
			$local['wpt'] = isset($array['woo_pagi_txt']) ? $array['woo_pagi_txt'] : '';
			$local['wpbh'] = isset($array['woo_pagi_hov_back']) ? $array['woo_pagi_hov_back'] : '';
			$local['wpth'] = isset($array['woo_pagi_hov_txt']) ? $array['woo_pagi_hov_txt'] : '';
			$local['wpr'] = isset($array['woo_pagi_radius']) ? $array['woo_pagi_radius'] : '';
			$local['cart_icon'] = isset($array['cart_icon']) ? $array['cart_icon'] : '';
			$local['cart_icon_cls'] = isset($array['cart_icon_cls']) ? $array['cart_icon_cls'] : '';
			$local['woo_style'] = isset($array['woo_style']) ? $array['woo_style'] : '';
			$local['woo_txt_clr'] = isset($array['woo_txt_clr']) ? $array['woo_txt_clr'] : '';
		//}
		
		/* Default Template Colors */
		$local['default_post_style'] = isset($array['modern_default_temp_style']) ? $array['modern_default_temp_style'] : 'modern_single_default';
		$local['dac']  = isset($array['modern_anchor_clr'])         ? $array['modern_anchor_clr'] : '';
		$local['dahc'] = isset($array['modern_anchor_hor_clr'])     ? $array['modern_anchor_hor_clr'] : '';
		$local['dic'] =  isset($array['modern_icons_clr'])     		? $array['modern_icons_clr'] : '';
		/* Default Template Colors */
				
		/* Appearance */
		if(isset($meta_opt['modern_override_appearance']) && $meta_opt['modern_override_appearance'] == 1){
			$local['appearance_overide'] = "1";
			$local['body_background'] = $meta_opt['body-background'];
			$local['body_typography'] = $meta_opt['page-typography-body'];
			$local['h1_typo'] = $meta_opt['modern_h1_typo'];
			$local['h2_typo'] = $meta_opt['modern_h2_typo'];
			$local['h3_typo'] = $meta_opt['modern_h3_typo'];
			$local['h4_typo'] = $meta_opt['modern_h4_typo'];
			$local['h5_typo'] = $meta_opt['modern_h5_typo'];
			$local['h6_typo'] = $meta_opt['modern_h6_typo'];
		}else{
			$local['appearance_overide'] = "0";
			if(is_page()){
				$local['body_background'] = !empty($array['modern-body-background']) ? $array['modern-body-background'] : '';
				$local['body_typography'] = !empty($array['modern-page-typography-body']) ? $array['modern-page-typography-body'] : array('color'=>'#707070','font-size'=>'16px','font-family'=>'Lato','font-weight' => '','font-style'=> '', 'text-align'=> '', 'line-height' => '');
				$local['h1_typo'] = !empty($array['lpg_h1_typo']) && is_array($array['lpg_h1_typo']) ? $array['lpg_h1_typo'] : array('color'=>'#222','font-size'=>'','font-family'=>'Montserrat','font-weight' => '','font-style'=> '', 'text-align'=> '', 'line-height' => '');
				$local['h2_typo'] = !empty($array['lpg_h2_typo']) && is_array($array['lpg_h2_typo']) ? $array['lpg_h2_typo'] : array('color'=>'#222','font-size'=>'','font-family'=>'Montserrat','font-weight' => '','font-style'=> '', 'text-align'=> '', 'line-height' => '');
				$local['h3_typo'] = !empty($array['lpg_h3_typo']) && is_array($array['lpg_h3_typo']) ? $array['lpg_h3_typo'] : array('color'=>'#222','font-size'=>'','font-family'=>'Montserrat','font-weight' => '','font-style'=> '', 'text-align'=> '', 'line-height' => '');
				$local['h4_typo'] = !empty($array['lpg_h4_typo']) && is_array($array['lpg_h4_typo']) ? $array['lpg_h4_typo'] : array('color'=>'#222','font-size'=>'','font-family'=>'Montserrat','font-weight' => '','font-style'=> '', 'text-align'=> '', 'line-height' => '');
				$local['h5_typo'] = !empty($array['lpg_h5_typo']) && is_array($array['lpg_h5_typo']) ? $array['lpg_h5_typo'] : array('color'=>'#222','font-size'=>'','font-family'=>'Montserrat','font-weight' => '','font-style'=> '', 'text-align'=> '', 'line-height' => '');
				$local['h6_typo'] = !empty($array['lpg_h6_typo']) && is_array($array['lpg_h6_typo']) ? $array['lpg_h6_typo'] : array('color'=>'#222','font-size'=>'','font-family'=>'Montserrat','font-weight' => '','font-style'=> '', 'text-align'=> '', 'line-height' => '');
			}else{				
				$local['body_background'] = !empty($array['modern-post-body-background']) ? $array['modern-post-body-background'] : '';
				$local['body_typography'] = !empty($array['modern-post-typography-body']) ? $array['modern-post-typography-body'] : array('color'=>'#707070','font-size'=>'16px','font-family'=>'Lato','font-weight' => '','font-style'=> '', 'text-align'=> '', 'line-height' => '');
				$local['h1_typo'] = !empty($array['post_h1_typo']) && is_array($array['post_h1_typo']) ? $array['post_h1_typo'] : array('color'=>'#222','font-size'=>'','font-family'=>'Montserrat','font-weight' => '','font-style'=> '', 'text-align'=> '', 'line-height' => '');
				$local['h2_typo'] = !empty($array['post_h2_typo']) && is_array($array['post_h2_typo']) ? $array['post_h2_typo'] : array('color'=>'#222','font-size'=>'','font-family'=>'Montserrat','font-weight' => '','font-style'=> '', 'text-align'=> '', 'line-height' => '');
				$local['h3_typo'] = !empty($array['post_h3_typo']) && is_array($array['post_h3_typo']) ? $array['post_h3_typo'] : array('color'=>'#222','font-size'=>'','font-family'=>'Montserrat','font-weight' => '','font-style'=> '', 'text-align'=> '', 'line-height' => '');
				$local['h4_typo'] = !empty($array['post_h4_typo']) && is_array($array['post_h4_typo']) ? $array['post_h4_typo'] : array('color'=>'#222','font-size'=>'','font-family'=>'Montserrat','font-weight' => '','font-style'=> '', 'text-align'=> '', 'line-height' => '');
				$local['h5_typo'] = !empty($array['post_h5_typo']) && is_array($array['post_h5_typo']) ? $array['post_h5_typo'] : array('color'=>'#222','font-size'=>'','font-family'=>'Montserrat','font-weight' => '','font-style'=> '', 'text-align'=> '', 'line-height' => '');
				$local['h6_typo'] = !empty($array['post_h6_typo']) && is_array($array['post_h6_typo']) ? $array['post_h6_typo'] : array('color'=>'#222','font-size'=>'','font-family'=>'Montserrat','font-weight' => '','font-style'=> '', 'text-align'=> '', 'line-height' => '');
			}
			
		}
		
		//Theme Button Settings
		$local['btn_color_style'] = isset($array['btn_color_style']) ? $array['btn_color_style'] : 'solid';
		$local['btn_back_color'] = isset($array['btn_back_color']) ? $array['btn_back_color'] : '';
		$local['btn_text_color'] = isset($array['btn_text_color']) ? $array['btn_text_color'] : '';
		$local['btn_grad_color1'] = isset($array['btn_grad_color1']) ? $array['btn_grad_color1'] : '';
		$local['btn_grad_color2'] = isset($array['btn_grad_color2']) ? $array['btn_grad_color2'] : '';
		$local['btn_gra_per1'] = isset($array['btn_gra_per1']) ? $array['btn_gra_per1'] : '';
		$local['btn_gra_per2'] = isset($array['btn_gra_per2']) ? $array['btn_gra_per2'] : '';
		$local['btn_gra_type'] = isset($array['btn_gra_type']) ? $array['btn_gra_type'] : '';
		$local['btn_gra_degree'] = isset($array['btn_gra_degree']) ? $array['btn_gra_degree'] : '';
		
		//Hover
		$local['btn_hover_chk'] = isset($array['btn_hover_chk']) ? $array['btn_hover_chk'] : '';
		$local['btn_hov_color_style'] = isset($array['btn_hov_color_style']) ? $array['btn_hov_color_style'] : 'solid';
		$local['btn_hov_back_color'] = isset($array['btn_hov_back_color']) ? $array['btn_hov_back_color'] : '';
		$local['btn_hov_text_color'] = isset($array['btn_hov_text_color']) ? $array['btn_hov_text_color'] : '';
		$local['btn_hov_grad_color1'] = isset($array['btn_hov_grad_color1']) ? $array['btn_hov_grad_color1'] : '';
		$local['btn_hov_grad_color2'] = isset($array['btn_hov_grad_color2']) ? $array['btn_hov_grad_color2'] : '';
		$local['btn_hov_gra_per1'] = isset($array['btn_hov_gra_per1']) ? $array['btn_hov_gra_per1'] : '';
		$local['btn_hov_gra_per2'] = isset($array['btn_hov_gra_per2']) ? $array['btn_hov_gra_per2'] : '';
		$local['btn_hov_gra_type'] = isset($array['btn_hov_gra_type']) ? $array['btn_hov_gra_type'] : '';
		$local['btn_hov_gra_degree'] = isset($array['btn_hov_gra_degree']) ? $array['btn_hov_gra_degree'] : '';
		
		//Border		
		$local['btn_border_chk'] = isset($array['btn_border_chk']) ? $array['btn_border_chk'] : '';
		$local['btn_brdr_color'] = isset($array['btn_brdr_color']) ? $array['btn_brdr_color'] : '';
		$local['btn_brdr_hvr_color'] = isset($array['btn_brdr_hvr_color']) ? $array['btn_brdr_hvr_color'] : '';
		$local['btn_brdr_radi'] = isset($array['btn_brdr_radi']) ? $array['btn_brdr_radi'] : '';
		
		//Loader and Back To Top Button
		$local['page_loader'] = !empty($array['page_loader']) ? $array['page_loader']['thumbnail'] : '';
		$local['loader_bak_clr'] = !empty($array['loader_bak_clr']) ? $array['loader_bak_clr'] : '';
		$local['backtotop'] = isset($array['backtotop']) ? $array['backtotop'] : '';
		$local['bakToTop_align'] = isset($array['bakToTop_align']) ? $array['bakToTop_align'] : '';
		$local['backtotop_color'] = isset($array['backtotop_color']) ? $array['backtotop_color'] : '';
		$local['backtotop_custom'] = !empty($array['backtotop_custom']) ? $array['backtotop_custom']['thumbnail'] : '';
		/* Appearance */
		
		/* Sticky Bar */
		if(isset($meta_opt['modern_override_sticky_bar']) && $meta_opt['modern_override_sticky_bar'] == 1){
			$local['bar_switch'] = $meta_opt['modern_bar_switch'];
			$local['timerPosition'] = $meta_opt['modern_timerPosition'];
			$local['timer_head'] = $meta_opt['modern_timer_head'];
			$local['timer_date'] = $meta_opt['modern_timer_date'];
			$local['timer_time'] = $meta_opt['modern_timer_time'];
			$local['updateIn'] = $meta_opt['modern_updateIn'];
			$local['autoUpdateTime'] = $meta_opt['modern_autoUpdateTime'];
			$local['timeZone'] = $meta_opt['modern_timeZone'];
			$local['timer_period'] = $meta_opt['modern_period'];
			$local['timer_tag'] = $meta_opt['modern_timer_tag'];
			$local['short_desc'] = $meta_opt['modern_short_desc'];
			$local['btn1_text'] = $meta_opt['modern_btn1_text'];
			$local['btn1_link'] = $meta_opt['modern_btn1_link'];
			$local['btn2_text'] = $meta_opt['modern_btn2_text'];
			$local['btn2_link'] = $meta_opt['modern_btn2_link'];
			$local['bar_back_color'] = $meta_opt['modern_bar_back_color'];
			$local['bar_text_color'] = $meta_opt['modern_bar_text_color'];
			$local['timer_btn_bak_color'] = $meta_opt['modern_timer_btn_bak_color'];
			$local['timer_btn_txt_color'] = $meta_opt['modern_timer_btn_txt_color'];
			$local['timer_sorter'] = $meta_opt['modern_sticky_timer_sorter'];
		}else{
			$local['bar_switch'] = isset($array['bar-switch']) ? $array['bar-switch'] : '';
			$local['timerPosition'] = isset($array['timerPosition']) ? $array['timerPosition'] : '';
			$local['timer_head'] = isset($array['timer_head']) ? $array['timer_head'] : '';
			$local['timer_date'] = isset($array['timer_date']) ? $array['timer_date'] : '';
			$local['timer_time'] = isset($array['timer_time']) ? $array['timer_time'] : '';
			$local['updateIn'] = isset($array['updateIn']) ? $array['updateIn'] : '';
			$local['autoUpdateTime'] = isset($array['autoUpdateTime']) ? $array['autoUpdateTime'] : '';
			$local['timeZone'] = isset($array['timeZone']) ? $array['timeZone'] : '';
			$local['timer_period'] = isset($array['period']) ? $array['period'] : '';
			$local['timer_tag'] = isset($array['timer_tag']) ? $array['timer_tag'] : '';
			$local['short_desc'] = isset($array['short_desc']) ? $array['short_desc'] : '';
			$local['btn1_text'] = isset($array['btn1_text']) ? $array['btn1_text'] : '';
			$local['btn1_link'] = isset($array['btn1_link']) ? $array['btn1_link'] : '';
			$local['btn2_text'] = isset($array['btn2_text']) ? $array['btn2_text'] : '';
			$local['btn2_link'] = isset($array['btn2_link']) ? $array['btn2_link'] : '';
			$local['bar_back_color'] = isset($array['bar_back_color']) ? $array['bar_back_color'] : '';
			$local['bar_text_color'] = isset($array['bar_text_color']) ? $array['bar_text_color'] : '';
			$local['timer_btn_bak_color'] = isset($array['timer_btn_bak_color']) ? $array['timer_btn_bak_color'] : '';
			$local['timer_btn_txt_color'] = isset($array['timer_btn_txt_color']) ? $array['timer_btn_txt_color'] : '';
			$local['timer_sorter'] = isset($array['sticky-timer-sorter']) ? $array['sticky-timer-sorter'] : '';
		}
		/* Sticky Bar */
		
		/* Google Analytics/AdSense */
		if(isset($meta_opt['modern_override_scripts']) && $meta_opt['modern_override_scripts'] == 1){
			$local['analytics'] = $meta_opt($post->ID, 'modern_analytics_script', '');
		}else{
			$local['analytics'] = isset($array['analytics_script']) ? $array['analytics_script'] : '';
		}
		/* Google Analytics/AdSense */
		/* Single Post Page */
		if(isset($meta_opt['modern_override_single_post_style']) && $meta_opt['modern_override_single_post_style'] == 1){
			$local['post_single_overide'] = "1";
			$local['post_style'] = $meta_opt['post_style'];
			$local['post_date'] = $meta_opt['enable_date'];
			$local['post_author'] = $meta_opt['enable_author'];
			$local['author_img'] = isset($meta_opt['enable_author_img']) ? $meta_opt['enable_author_img'] : '';
			
			$local['post_comment'] = $meta_opt['enable_comment'];
			$local['post_tags'] = $meta_opt['enable_tags'];
			$local['post_cats'] = $meta_opt['enable_cats'];
			$local['cats_clr'] = $meta_opt['cats_clr'];
			$local['cats_ho_clr'] = $meta_opt['cats_ho_clr'];
			$local['social_share'] = $meta_opt['enable_social'];
			$local['social_style'] = $meta_opt['social_style'];
			$local['sharing_buttons'] = $meta_opt['sharing_buttons'];
			$local['about_author'] = $meta_opt['about_author'];
			$local['auth_back_clr'] = $meta_opt['auth_back_clr'];
			$local['auth_txt_clr'] = $meta_opt['auth_txt_clr'];
			$local['realted_post'] = $meta_opt['realted_post'];
			$local['default_clr'] = $meta_opt['default_clr'];
		}else{
			$local['post_single_overide'] = "0";
			$local['post_style'] = isset($array['modern_post_style']) ? $array['modern_post_style'] : '';
			$local['post_date'] = isset($array['modern_enable_date']) ? $array['modern_enable_date'] : '';
			$local['post_author'] = isset($array['modern_enable_author']) ? $array['modern_enable_author'] : '';
			$local['author_img'] = isset($array['modern_enable_author_img']) ? $array['modern_enable_author_img'] : false;
			$local['post_comment'] = isset($array['modern_enable_comment']) ? $array['modern_enable_comment'] : '';
			$local['post_tags'] = isset($array['modern_enable_tags']) ? $array['modern_enable_tags'] : '';
			$local['post_cats'] = isset($array['modern_enable_cats']) ? $array['modern_enable_cats'] : '';
			$local['cats_clr'] = isset($array['modern_cats_clr']) ? $array['modern_cats_clr'] : '';
			$local['cats_ho_clr'] = isset($array['modern_cats_ho_clr']) ? $array['modern_cats_ho_clr'] : '';
			$local['social_share'] = isset($array['modern_enable_social']) ? $array['modern_enable_social'] : false;
			$local['social_style'] = isset($array['modern_social_style']) ? $array['modern_social_style'] : 'with_back';
			$local['sharing_buttons'] = isset($array['modern_sharing_buttons']) ? $array['modern_sharing_buttons'] : array();
			$local['about_author'] = isset($array['modern_about_author']) ? $array['modern_about_author'] : '';
			$local['auth_back_clr'] = isset($array['modern_auth_back_clr']) ? $array['modern_auth_back_clr'] : '#ff9b00';
			$local['auth_txt_clr'] = isset($array['modern_auth_txt_clr']) ? $array['modern_auth_txt_clr'] : '#ffffff';
			$local['realted_post'] = isset($array['modern_realted_post']) ? $array['modern_realted_post'] : '';			
			$local['default_clr'] = isset($array['modern_default_clr']) ? $array['modern_default_clr'] : '#ff9b00';	
		}
		/* Single Post Page */
		
		$local['signle_page_enable'] = isset($array['signle_page_enable']) ? $array['signle_page_enable'] : '';
		
		/* Single Page Website */
		
		//Custom Code
		$local['custom_code_css'] = isset($array['modern_custom_css']) ? $array['modern_custom_css'] : '';
		$local['custom_code_js'] = isset($array['modern_custom_js']) ? $array['modern_custom_js'] : '';
		
		//Under Construction
		$local['uc_style'] = isset($array['uc_style']) ? $array['uc_style'] : '';
		$local['uc_head'] = isset($array['uc_head']) ? $array['uc_head'] : '';
		$local['uc_desc'] = isset($array['uc_desc']) ? $array['uc_desc'] : '';
		$local['uc_tilmer'] = isset($array['uc_tilmer']) ? $array['uc_tilmer'] : '';
		$local['uc_timer_style'] = isset($array['uc_timer_style']) ? $array['uc_timer_style'] : '';
		$local['uc_timer_head'] = isset($array['uc_timer_head']) ? $array['uc_timer_head'] : '';
		$local['uc_date'] = isset($array['uc_date']) ? $array['uc_date'] : '';
		$local['uc_time'] = isset($array['uc_time']) ? $array['uc_time'] : '';
		$local['uc_period'] = isset($array['uc_period']) ? $array['uc_period'] : '';
		$local['uc_timezone'] = isset($array['uc_timezone']) ? $array['uc_timezone'] : '';
		
		$local['uc_box_back_clr'] = isset($array['uc_box_back_clr']) ? $array['uc_box_back_clr'] : '';
		$local['uc_timer_number_color'] = isset($array['uc_timer_number_color']) ? $array['uc_timer_number_color'] : '';
		$local['uc_timer_label_color'] = isset($array['uc_timer_label_color']) ? $array['uc_timer_label_color'] : '';
		$local['uc_timer_border_color'] = isset($array['uc_timer_border_color']) ? $array['uc_timer_border_color'] : '';
		
		$local['uc_social'] = isset($array['uc_social']) ? $array['uc_social'] : '';
		$local['uc_form'] = isset($array['uc_form']) ? $array['uc_form'] : '';
		$local['uc_back_type'] = isset($array['uc_back_type']) ? $array['uc_back_type'] : '';
		$local['uc_back_image'] = isset($array['uc_back_image']) ? $array['uc_back_image'] : '';
		$local['uc_back_color'] = isset($array['uc_back_color']) ? $array['uc_back_color'] : '';
		$local['uc_head_color'] = isset($array['uc_head_color']) ? $array['uc_head_color'] : '';
		$local['uc_text_color'] = isset($array['uc_text_color']) ? $array['uc_text_color'] : '';
		
		$modern_redux = $local;
	}
	/*
	 * This function is responsible for get featured image.
	 */
	public function modern_set_feature_image($id, $cls = array(), $mode = 'thumbnail', $size = array()){		
		if(!has_post_thumbnail($id))
			return;
		$thumb = get_post_thumbnail_id($id);
		$src = wp_get_attachment_url($thumb);
		if(!empty($size))
			$attachment = wp_get_attachment_image_src($thumb, $size);
		else
			$attachment = wp_get_attachment_image_src($thumb, $mode);
		$attachment_url = !empty($attachment) ? $attachment[0] : '';
		if($id == null){
			modern_post_thumbnail();	
		}else{
			echo '<div class="',(isset($cls['divcls']) ? $cls['divcls'] : ''),'">','<a href="',esc_url( get_the_permalink() ),'"><img class="',(isset($cls['imgcls']) ? $cls['imgcls'] : ''),'" src="',esc_url($attachment_url),'" alt="',esc_html(get_the_title($id)),'"></a></div>';
		}
	}
	public function modern_post_meta($id, $args){
		echo '<ul>';
			if(isset($args['author']) && $args['author'] == 'author'){
				echo '<li><i class="fa fa-user"></i>';
					modern_posted_by();
				echo '</li>';
			}
			if(isset($args['date']) && $args['date'] == 'date'){
				echo '<li><i class="fa fa-calendar"></i>';
					modern_posted_on(true);
				echo '</li>';
			}
			if(isset($args['cats']) && $args['cats'] == 'category')
				echo '<li><i class="fa fa-folder-open">category</i> ',get_the_category_list(','),'</li>';
			if(isset($args['comment']) && $args['comment'] == 'comment'){
				echo '<li><i class="fa fa-comment"></i>';
				if ( ! post_password_required() && ( comments_open() || get_comments_number() ) ) {
					echo '<span class="comments-link">';
					comments_popup_link(
						sprintf(
							wp_kses(
								/* translators: %s: post title */
								__( 'Leave a Comment<span class="screen-reader-text"> on %s</span>', 'modern' ),
								array(
									'span' => array(
										'class' => array(),
									),
								)
							),
							get_the_title()
						)
					);
					echo '</span>';
				}
				echo '</li>';
			}
		echo '</ul>';
	}
	/*
	 * Function for post author image
	*/
	public function modern_post_author_image($author_id){
		$author = get_author_posts_url($author_id);
		$result = '<div class="modern_blog_user">
					  <a href="'.esc_url($author).'"><img src="'.esc_url(get_avatar_url($author_id, array('size' => 50))).'" alt="user_'.esc_attr($author_id).'"></a>
				   </div>';
		$html_validate = array(
						'div' => array( 'class' => array() ),
						'a' => array( 'href' => array() ),
						'img' => array( 'src' => array() ),
					);		   
		return wp_kses($result,$html_validate);		
	}
	/*
	 * Function For Blog Single Page Footer. It contains Sharing Icons, Comments, Tags
	*/
	public function post_more_metas($id, $args){
		$posttags = get_the_tags( $id );
		if(is_single()){
				if(!empty($posttags) && $args['tags'] == 'tags' ){
					echo '<div class="modern_blog_tags">
							<h6><span class="fa fa-tags"></span></h6>';
							$cont = 1;
							foreach( $posttags as $tags ){
								echo '<a href="'.esc_url(get_tag_link( $tags->term_id )).'">'.esc_html($tags->name).'';
								if( $cont < count($posttags) ) echo ',';
								echo '</a>';
								$cont++;
							}
					echo '</div>';
				}
				if( $args['comment'] == 'comment' ){
					$number = get_comments_number($id);
					$commnet_no = $number <= 1 ? $number . ' Comment' : $number . ' Comments';
					echo '<div class="modern_blog_cmnt">
							<h6><span class="fa fa-comments"></span></h6>
							<p>'.$commnet_no.'</p>
						</div>';
				}
		}		
	}
	/*
	 * Function For Social Share Icons
	*/
	public function modern_social_sharing($id) {
	    $modern_redux = modern_global_redux();
		if($modern_redux['social_share'] == 1){
		$postURL = urlencode(get_permalink()); // Get current Post URL
		$postTitle = str_replace( ' ', '%20', get_the_title()); // Get current Post Title
		$thumb = wp_get_attachment_image_src( get_post_thumbnail_id( $id ), 'full' ); // Get Post Thumbnail for pinterest
		// Construct sharing URL without using any script
		$twitterURL   = 'https://twitter.com/intent/tweet?text='.$postTitle.'&amp;url='.$postURL;
		$facebookURL  = 'https://www.facebook.com/sharer/sharer.php?u='.$postURL;
		//$googleURL 	  = 'https://plus.google.com/share?url='.$postURL;
		$whatsappURL  = 'whatsapp://send?text='.$postTitle . '-' . $postURL;
		$linkedInURL  = 'https://www.linkedin.com/shareArticle?mini=true&url='.$postURL.'&amp;title='.$postTitle;
		$pinterestURL = 'https://pinterest.com/pin/create/button/?url='.$postURL.'&amp;media='.$thumb[0].'&amp;description='.$postTitle;
		$res = $modern_redux['sharing_buttons'];
		echo '<div class="modern_blog_share"><h6>'.esc_html__('Share:','modern').'</h6>';
		if($res['twitter'] == true){
			echo '<a href="'.esc_url($twitterURL).'"><span class="fa fa-twitter"></span></a>';
		}
		if($res['facebook'] == true){
			echo '<a href="'.esc_url($facebookURL).'"><span class="fa fa-facebook"></span></a>';
		}
		if($res['whatsapp'] == true){
			echo '<a href="'.esc_url($whatsappURL).'"><span class="fa fa-whatsapp"></span></a>';
		}
		if($res['pinterest'] == true){
			echo '<a href="'.esc_url($pinterestURL).'"><span class="fa fa-pinterest"></span></a>';
		}
		if($res['linkedin'] == true){
			echo '<a href="'.esc_url($linkedInURL).'"><span class="fa fa-linkedin"></span></a>';
		}
		echo '</div>';
		}
	}
	/*
	 * Function For About Post Author
	*/
	public function modern_about_post_author($author_id) {
	  if(is_single()){
		$url = get_author_posts_url($author_id);
		$user_info = get_userdata($author_id);
		$desc = get_the_author_meta('description',$author_id);
	    $name = !empty($user_info->first_name) ? $user_info->first_name : $user_info->user_login;
		$name .= !empty($user_info->last_name) ? $user_info->last_name : '';
		echo '<div class="modern_blog_author">
				<div class="modern_blog_auth_img">
					<a href="'.esc_url($url).'"><img src="'.get_avatar_url($author_id, array('size' => 120)).'" alt="'.esc_html($name).'"></a>
				</div>
				<div class="modern_blog_auth_data">
					<h5>About - <a href="'.esc_url($url).'">'.esc_html($name).'</a></h5>
					<p>'.wp_trim_words(esc_html($desc), 35, '...').'</p> 
				</div>
			</div>';
		}	
	}
	/*
	 * Function For Related Post Slider
	*/
	public function modern_related_post_slider($id) {
	$cats = wp_get_post_categories( $id );
	$args = array(
		'post_type' => 'post',
		'posts_per_page' => -1,
		'post__not_in' => array( $id ),
		'orderby' => 'rand',
		'category__in' => array( $cats )
	);
	if(is_single()){
	$related = new WP_Query( $args );
		global $modern_local, $post;
		echo '<div class="modern_blog_related">
					<div class="modern_related_slider">';
					while($related->have_posts()){
						$related->the_post();
						 $user_info = get_userdata($post->post_author);
						 $fname = !empty($user_info->first_name) ? $user_info->first_name : $user_info->user_login;
						 $lname = $user_info->last_name;
						 $author = get_author_posts_url($post->post_author);
						 $number = get_comments_number($post->ID);
						 $commnet_no = $number <= 1 ? $number . ' Comment' : $number . ' Comments';
						echo '<div class="modern_related_slides">
								<div class="modern_related_box">
									<h5 class="post_title"><a href="'.esc_url(get_the_permalink()).'">'.esc_html(get_the_title()).'</a></h5>';
									$modern_local->modern_post_author_image($post->post_author);					
									echo '<div class="modern_blog_meta">
										<ul>';
										 echo '<li class="meta_user_name"><a href="'.esc_url($author).'">'.esc_html__('By','modern').' - '.esc_html($fname).' '.esc_html($lname).'</a></li>';
										 echo '<li class="meta_comment"><span class="fa fa-comments"></span> '.esc_html($commnet_no).'</li>';
										 echo '</ul>
									</div>
								</div>
							   </div>';
				   }
				   wp_reset_postdata();
				   echo '</div>
				</div>';
		}		
	}
	/*
	 * This function is fallback function which is invoke when main menu isn't checked.
	 */
	public function modern_add_menu_button($args){
		if ( ! current_user_can( 'manage_options' ) ){
			return;
		}
		// see wp-includes/nav-menu-template.php for available arguments
		extract( $args );
		$link = $link_before . '<a href="' .admin_url( 'nav-menus.php' ) . '">' . $before . 'Add a menu' . $after . '</a>' . $link_after;
		// We have a list
		if( FALSE !== stripos( $items_wrap, '<ul' ) or FALSE !== stripos( $items_wrap, '<ol') ){
			$link = "<li>$link</li>";
		}
		$output = sprintf( $items_wrap, $menu_id, $menu_class, $link );
		if ( ! empty ( $container ) ){
			$output  = "$output";
		}
		if ( $echo ){
			$allowed_html = array(
				'ul' => array( 'class' => array() ),
				'li' => array( 'class' => array() ),
				'a' => array( 'href' => array() ),
			);
			echo wp_kses($output,$allowed_html);
		}
		return $output;
	}
	public function modern_comments_list( $comment, $args, $depth ){
		
		if ( 'div' === $args['style'] ) {
			$tag       = 'div';
			$add_below = 'comment';
		} else {
			$tag       = 'li';
			$add_below = 'div-comment';
		}?>
		<<?php echo esc_attr($tag); ?> <?php comment_class( empty( $args['has_children'] ) ? '' : 'parent' ); ?> id="comment-<?php comment_ID() ?>"><?php 
		if ( 'div' != $args['style'] ) { ?>
			<div id="div-comment-<?php comment_ID() ?>" class="modern_comment"><?php
		} ?>
			<div class="modern_avatar"><?php 
				if ( $args['avatar_size'] != 0 ) {
					echo get_avatar( $comment, $args['avatar_size'] ); 
				}
				echo '<span class="initials">', modern_get_first_letter( get_comment_author() ), '</span>';
				?>
			</div><?php 
			//printf( __( '<cite class="fn">%s</cite> <span class="says">says:</span>' ), get_comment_author_link() );
			if ( $comment->comment_approved == '0' ) { ?>
				<em class="comment-awaiting-moderation"><?php _e( 'Your comment is awaiting moderation.', 'modern' ); ?></em><br/><?php 
			} ?>
			<div class="modern_comment_detail">
				<?php printf( __( '<h3>%s</h3>', 'modern' ), get_comment_author_link() ); ?>
				<a href="<?php echo htmlspecialchars( get_comment_link( $comment->comment_ID ) ); ?>" class="modern_comment_date"><?php
					/* translators: 1: date, 2: time */
					printf( 
						__('%1$s at %2$s', 'modern' ), 
						get_comment_date(),  
						get_comment_time() 
					); ?>
				</a><?php 
				edit_comment_link( __( '(Edit)', 'modern'  ), '  ', '' ); ?>
				<div class="modern_comment_reply"><?php 
					comment_reply_link( 
						array_merge( 
							$args, 
							array( 
								'add_below' => $add_below, 
								'depth'     => $depth, 
								'reply_text'=> '<i class="fa fa-reply"></i> '.esc_html__( 'Reply', 'modern' ),
								'max_depth' => $args['max_depth'] 
							) 
						) 
					); ?>
				</div>
				<?php 
				$comm_type = get_comment_type();
				if( $comm_type != 'pingback' ) comment_text(); 
				?>
			</div>
			<?php 
		if ( 'div' != $args['style'] ) : ?>
			</div><?php 
		endif;
	}
	public function modern_site_loader(){
		$modern_redux = modern_global_redux();
		$html = '';
		if( !empty($modern_redux['page_loader']) ){
			$html .= '<div class="modern_preloader modern_custom_loader">';
				$html .= '<div class="modern_preloader_inner"><img src="'.esc_url($modern_redux['page_loader']).'"/></div>';
			$html .= '</div>';
		}else{
			$html .= '<div class="modern_preloader">';
				$html .= '<div class="modern_preloader_inner"></div>';
			$html .= '</div>';
		}
		
		echo (is_home() || is_front_page()) ? $html : '';
	}
}