<?php
function modern_get_first_letter($str, $i = 2){
	$words = explode(" ", $str);
	$acronym = "";

	foreach ($words as $w) {
	  $acronym .= $w[0];
	}
	return substr( $acronym, 0, $i );
}

function modern_social_icons() {
    global $modern_options;
    ?>
		<ul>
			<?php if(isset($modern_options['modern_facebook']) && $modern_options['modern_facebook'] != ''){ ?>
			<li class="facebook">
				<a href="<?php echo esc_url($modern_options['modern_facebook']); ?>" class="modern_social">
					<span class="fa fa-facebook"></span>
				</a>
			</li>
			<?php } ?>			
			<?php if(isset($modern_options['modern_dribble']) && $modern_options['modern_dribble'] != ''){ ?>
			<li class="dribble">
				<a href="<?php echo esc_url($modern_options['modern_dribble']); ?>" class="modern_social">
					<span class="fa fa-dribbble"></span>
				</a>
			</li>
			<?php } ?>
			<?php if(isset($modern_options['modern_instagram']) && $modern_options['modern_instagram'] != ''){ ?>
			<li class="instagram">
				<a href="<?php echo esc_url($modern_options['modern_instagram']); ?>" class="modern_social">
					<span class="fa fa-instagram"></span>
				</a>
			</li>
			<?php } ?>
			<?php if(isset($modern_options['modern_linkedIn']) && $modern_options['modern_linkedIn'] != ''){ ?>
			<li class="linkedin">
				<a href="<?php echo esc_url($modern_options['modern_linkedIn']); ?>" class="modern_social">
					<span class="fa fa-linkedin"></span>
				</a>
			</li>
			<?php } ?>
			<?php if(isset($modern_options['modern_pinterst']) && $modern_options['modern_pinterst'] != ''){ ?>
			<li class="pinterest">
				<a href="<?php echo esc_url($modern_options['modern_pinterst']); ?>">
					<span class="fa fa-pinterest-p"></span>
				</a>
			</li>
			<?php } ?>
			<?php if(isset($modern_options['modern_skype']) && $modern_options['modern_skype'] != ''){ ?>
			<li class="skype">
				<a href="<?php echo esc_url($modern_options['modern_skype']); ?>" class="modern_social">
					<span class="fa fa-skype"></span>
				</a>
			</li>
			<?php } ?>
			<?php if(isset($modern_options['modern_twitter']) && $modern_options['modern_twitter'] != ''){ ?>
			<li class="twitter">
				<a href="<?php echo esc_url($modern_options['modern_twitter']); ?>" class="modern_social">
					<span class="fa fa-twitter"></span>
				</a>
			</li>
			<?php } ?>
			<?php if(isset($modern_options['modern_youtube']) && $modern_options['modern_youtube'] != ''){ ?>
			<li class="youtube">
				<a href="<?php echo esc_url($modern_options['modern_youtube']); ?>" class="modern_social">
					<span class="fa fa-youtube"></span>
				</a>
			</li>
			<?php } ?>
			<?php if(isset($modern_options['modern_flickr']) && $modern_options['modern_flickr'] != ''){ ?>
			<li class="flickr">
				<a href="<?php echo esc_url($modern_options['modern_flickr']); ?>" class="modern_social">
					<span class="fa fa-flickr"></span>
				</a>
			</li>
			<?php } ?>
			<?php if(isset($modern_options['modern_rss']) && $modern_options['modern_rss'] != ''){ ?>
			<li class="rss">
				<a href="<?php echo esc_url($modern_options['modern_rss']); ?>" class="modern_social">
					<span class="fa fa-rss"></span>
				</a>
			</li>
			<?php } ?>
			<?php if(isset($modern_options['modern_yahoo']) && $modern_options['modern_yahoo'] != ''){ ?>
			<li class="yahoo">
				<a href="<?php echo esc_url($modern_options['modern_yahoo']); ?>" class="modern_social">
					<span class="fa fa-yahoo"></span>
				</svg>
				</a>
			</li>
			<?php } ?>
			<?php if(isset($modern_options['modern_soundcloud']) && $modern_options['modern_soundcloud'] != ''){ ?>
			<li class="soundcloud">
				<a href="<?php echo esc_url($modern_options['modern_soundcloud']); ?>" class="modern_social">
					<span class="fa fa-soundcloud"></span>
				</a>
			</li>
			<?php } ?>
			<?php if(isset($modern_options['modern_tumblr']) && $modern_options['modern_tumblr'] != ''){ ?>
			<li class="tumblr">
				<a href="<?php echo esc_url($modern_options['modern_tumblr']); ?>" class="modern_social">
					<span class="fa fa-tumblr"></span>
				</a>
			</li>
			<?php } ?>
			<?php if(isset($modern_options['modern_vimeo']) && $modern_options['modern_vimeo'] != ''){ ?>
			<li class="vimeo">
				<a href="<?php echo esc_url($modern_options['modern_vimeo']); ?>" class="modern_social">
					<span class="fa fa-vimeo"></span>
				</a>
			</li>
			<?php } ?>
		</ul>
    <?php 
}

/**
 * Modern Breadcrumbs
 */
function modern_breadcrumbs() {

	# Category archive
	if (is_category() || is_tag()) {
		echo '<li><a href="'.esc_url(home_url()).'">'.esc_html__('Главная','modern').'</a></li>';
		echo '<li>'. get_the_archive_title() .'</li>';
	}
	# Daily archive
	elseif (is_day()) {
		echo '<li><a href="'.esc_url(home_url()).'">'.esc_html__('Главная','modern').'</a></li>';
		echo '<li>'. get_the_time('F jS, Y') .'</li>';
	}
	# Monthly archive
	elseif (is_month()) {
		echo '<li><a href="'.esc_url(home_url()).'">'.esc_html__('Главная','modern').'</a></li>';
		echo '<li>'. get_the_time('F, Y') .'</li>';
	}
	# Yearly archive
	elseif (is_year()) {
		echo '<li><a href="'.esc_url(home_url()).'">'.esc_html__('Главная','modern').'</a></li>';
		echo '<li>'. get_the_time('Y') .'</li>';
	}
	# Author archive
	elseif (is_author()) {
		echo '<li><a href="'.esc_url(home_url()).'">'.esc_html__('Главная','modern').'</a></li>';
		echo '<li>'.is_author().'<li>';
	}
	# Paged archive
	elseif (is_paged()) {
		echo '<li><a href="'.esc_url(home_url()).'">'.esc_html__('Главная','modern').'</a></li>';
	}
	# Single post
	elseif (is_singular('blog_post')) {
		echo '<li><a href="'.esc_url(home_url()).'">'.esc_html__('Главная','modern').'</a></li>';
		echo '<li><a href="'.esc_url(home_url()).'/blog-2">'.esc_html__('Блог','modern').'</a></li>';
		echo "<li>". get_the_title() ."</li>";
	}
	elseif (is_singular('lp_course')) {
	    echo '<li><a href="'.esc_url(home_url()).'">'.esc_html__('Главная','modern').'</a></li>';
		echo '<li><a href="'.esc_url(home_url()).'/catalog-courses">'.esc_html__('Каталог','modern').'</a></li>';
		echo "<li>". get_the_title() ."</li>";
	}

	# Single page

	elseif (is_page()) {
		global $post;
		echo '<li><a href="'.esc_url(home_url()).'">'.esc_html__('Главная','modern').'</a></li>';
		echo "<li>". get_the_title() ."</li>";   
	}
	elseif( class_exists("woocommerce") && is_shop()){
	    if(function_exists('woocommerce_breadcrumb')){
	        woocommerce_breadcrumb();
	    }
	}
	else {
		echo '<li><a href="'.esc_url(home_url()).'">'.esc_html__("Главная", "modern").'</a></li>';
		echo '<li><a href="'.esc_url(home_url()).'/catalog-courses">'.esc_html__('Каталог','modern').'</a></li>';
		echo '<li>'. get_the_archive_title() .'</li>';
	}
}

/***** Theme Auto Update Function ****/
$status = get_option('modern_auth_status');
if($status) add_filter ( 'pre_set_site_transient_update_themes', 'modern_auto_update' );
	function modern_auto_update ( $transient ) {
	 if( empty( $transient->checked['modern'] ) )
		return $transient;

	  $ch = curl_init();
	 
	  curl_setopt($ch, CURLOPT_URL, 'https://motothemes.co/updates/theme/theme_update.json' );
	 
	 // 3 second timeout to avoid issue on the server
	 curl_setopt($ch, CURLOPT_TIMEOUT, 3 ); 
	 curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);

	 $result = curl_exec($ch);
	 curl_close($ch);

	 // make sure that we received the data in the response is not empty
	 if( empty( $result ) )
	   return $transient;

	 //check server version against current installed version
	 $data = json_decode( $result );
	 //print_r($data);
	 if( $data ){
	   if( version_compare( $transient->checked['modern'], $data->new_version, '<' ) )
		$transient->response['modern'] = (array) $data;
	 }
	 return $transient;
}

add_action( 'admin_menu', 'mt4_system_requirements' );
function mt4_system_requirements() {
	add_options_page( 
		'System Requirements',
		'System Requirements',
		'manage_options',
		'mt4_system_requirements',
		'mt4_system_requirements_page'
	);
}

function mt4_system_requirements_page(){
	$msg = '';	

	echo '<div class="wrap mt4_welcome_wrap">
			<div class="moto_main_heading">
				<h1>Industry WordPress Theme</h1>
			</div>
			<div class="mt4_welcome"><h3>'.__('Thanks for being a part of Industry WordPress Theme. Please visit the theme documentation before proceeding.','modern').'</h3></div>
		  <div class="moto_main_heading">
			<h1>Required Step</h1>
			<p><a href="'.admin_url('themes.php?page=tgmpa-install-plugins&plugin_status=all').'">Click here</a> to install all the required and recommended plugins.</p>
		  </div>
		  </div>';

	require_once get_template_directory() . '/vendor/modern_system_requirements.php';
}

/**
 * Woocommerce Related Functions
**/
	if ( ! function_exists( 'modern_is_woocommerce_activated' ) ) {
		function modern_is_woocommerce_activated() {
			return class_exists( 'WooCommerce' ) ? true : false;
		}
	}

	function modern_add_woocommerce_support() {
		add_theme_support( 'woocommerce' );
		add_theme_support('wc-product-gallery-lightbox');
	}
	add_action( 'after_setup_theme', 'modern_add_woocommerce_support' );
	
/**
 * Remove woocommerce_sidebar
 */
remove_action( 'woocommerce_sidebar', 'woocommerce_get_sidebar', 10 );

function modern_set_gradient_color($atts){
	extract($atts);
	$gra = '';
	if( $type == 'vertical' ){
		$gra .= 'background:' .$color1.';';
		$gra .= 'background: -moz-linear-gradient(top, '.$color1.' '.rtrim($percent1,'%').'%, '.$color2.' '.rtrim($percent2,'%').'%);';
		$gra .= 'background: -webkit-linear-gradient(top, '.$color1.' '.rtrim($percent1,'%').'%,'.$color2.' '.rtrim($percent2,'%').'%);';
		$gra .= 'background: linear-gradient(to bottom, '.$color1.' '.rtrim($percent1,'%').'%,'.$color2.' '.rtrim($percent2,'%').'%);';
		$gra .= 'filter: progid:DXImageTransform.Microsoft.gradient( startColorstr='.rtrim($percent1,'%').'%, endColorstr='.rtrim($color2,'%').',GradientType=0 );';
		$gra .= (isset($apply_on) && $apply_on == 'text') ? '-webkit-background-clip: text;-webkit-text-fill-color: transparent;' : '';
	}elseif( $type == 'horizontal' ){
		$gra .= 'background:' .$color1.';';
		$gra .= 'background: -moz-linear-gradient(left, '.$color1.' '.rtrim($percent1,'%').'%, '.$color2.' '.rtrim($percent2,'%').'%);';
		$gra .= 'background: -webkit-linear-gradient(left, '.$color1.' '.rtrim($percent1,'%').'%,'.$color2.' '.rtrim($percent2,'%').'%);';
		$gra .= 'background: linear-gradient(to right, '.$color1.' '.rtrim($percent1,'%').'%,'.$color2.' '.rtrim($percent2,'%').'%);';
		$gra .= 'filter: progid:DXImageTransform.Microsoft.gradient( startColorstr='.rtrim($percent1,'%').'%, endColorstr='.$color2.',GradientType=1 );';
		$gra .= (isset($apply_on) && $apply_on == 'text') ? '-webkit-background-clip: text;-webkit-text-fill-color: transparent;' : '';
	}else{
		$gra .= 'background:' .$color1.';';
		$gra .= 'background: -moz-linear-gradient('.rtrim($degree,'deg').'deg, '.$color1.' '.rtrim($percent1,'%').'%, '.$color2.' '.rtrim($percent2,'%').'%);';
		$gra .= 'background: -webkit-linear-gradient('.rtrim($degree,'deg').'deg, '.$color1.' '.rtrim($percent1,'%').'%,'.$color2.' '.rtrim($percent2,'%').'%);';
		$gra .= 'background: linear-gradient('.rtrim($degree,'deg').'deg, '.$color1.' '.rtrim($percent1,'%').'%,'.$color2.' '.rtrim($percent2,'%').'%);';
		$gra .= 'filter: progid:DXImageTransform.Microsoft.gradient( startColorstr='.rtrim($percent1,'%').'%, endColorstr='.$color2.',GradientType=1 );';
		$gra .= (isset($apply_on) && $apply_on == 'text') ? '-webkit-background-clip: text;-webkit-text-fill-color: transparent;' : '';
	}
	return $gra;
}

//Play Button
function modern_play_button($options){
	extract($options);
	if($play_btn == 'on'){
	$result = '';
	$btn_cls = $size == 'medium' ? ' play_icon_medium' : ($size == 'large' ? ' play_icon_large' : '');
	$btn_cls .= $style == 'style2' ? ' play_icon_style2' : ($style == 'style3' ? ' play_icon_style3' : '');

	$result .= $action == 'vid_pop'
			   ? '<a href="javascript:;" data-toggle="modal" class="play_icon'.esc_attr($btn_cls).' '.esc_attr($act_cls).' play_icon_'.esc_attr($id).'">'
			   : ($action == 'inline' ? '<a href="javascript:;" class="play_icon'.esc_attr($btn_cls).' play_icon_'.esc_attr($id).'" id="play_inline_video">' 
			   : '<a href="'.esc_url($cust_link).'" class="play_icon'.esc_attr($btn_cls).' play_icon_'.esc_attr($id).'">'
			   );
	
	if($icon_type == 'default'){
		if($style == 'style2'){
			$result .= '<svg 
						 xmlns="http://www.w3.org/2000/svg"
						 xmlns:xlink="http://www.w3.org/1999/xlink"
						 width="35px" height="41px" viewBox="0 0 35 41">
						<path fill-rule="evenodd"  fill="#fff"
						 d="M31.654,14.932 C31.069,14.565 30.300,14.744 29.936,15.332 C29.571,15.921 29.750,16.695 30.334,17.061 C31.694,17.915 32.506,19.387 32.506,21.000 C32.506,22.613 31.694,24.085 30.334,24.939 L9.880,37.773 C8.437,38.678 6.688,38.723 5.201,37.893 C3.714,37.063 2.827,35.545 2.827,33.834 L2.827,8.166 C2.827,6.455 3.714,4.937 5.201,4.107 C6.688,3.277 8.437,3.321 9.880,4.227 L21.787,11.698 C22.372,12.065 23.141,11.885 23.505,11.297 C23.870,10.709 23.691,9.935 23.107,9.568 L11.200,2.097 C8.977,0.702 6.282,0.633 3.991,1.913 C1.701,3.192 0.333,5.529 0.333,8.166 L0.333,33.834 C0.333,36.470 1.701,38.808 3.991,40.087 C5.082,40.696 6.265,41.000 7.445,41.000 C8.742,41.000 10.036,40.633 11.200,39.902 L31.654,27.068 C33.749,25.753 35.000,23.485 35.000,21.000 C35.000,18.515 33.749,16.246 31.654,14.932 Z"/>
						</svg>';
		}elseif($style == 'style3'){
			$result .= '<svg 
						 xmlns="http://www.w3.org/2000/svg"
						 xmlns:xlink="http://www.w3.org/1999/xlink"
						 width="31px" height="42px" viewBox="0 0 31 42">
						<path fill-rule="evenodd"  fill="rgb(255, 255, 255)"
						 d="M30.568,20.206 L1.568,0.231 C1.261,0.021 0.863,-0.001 0.535,0.169 C0.206,0.342 -0.000,0.682 -0.000,1.053 L-0.000,41.002 C-0.000,41.374 0.206,41.715 0.535,41.887 C0.681,41.963 0.841,42.001 1.000,42.001 C1.199,42.001 1.397,41.941 1.568,41.824 L30.568,21.850 C30.839,21.663 31.000,21.356 31.000,21.028 C31.000,20.699 30.838,20.393 30.568,20.206 ZM2.000,39.101 L2.000,2.956 L28.239,21.029 L2.000,39.101 Z"/>
						</svg>';
		}else{
			$result .= '<i class="fa fa-play"></i>';
		}		
	}else{
		$result .= '<i class="'.esc_attr($icon).'"></i>';
	}
	$result .= '</a>';
	return $result;
	}
}

//Play Button Style CSS
function modern_play_button_styles($btn_css){
	extract($btn_css);
	$css = '';
	if($play_btn == 'on'){
		$css .= 'a.play_icon_'.$id.'{';
		$css .=	!empty($btn_back_color) ? 'background-color: '.esc_attr($btn_back_color).';' : '';
		$css .=	!empty($btn_icon_color) ? 'color: '.esc_attr($btn_icon_color).';' : '';
		$css .=	!empty($btn_border_color) ? 'border-color: '.esc_attr($btn_border_color).';' : '';
		$css .= '}';
		
		if($btn_style == 'style2' || $btn_style == 'style3'){
		
			$css .= '.play_icon_'.$id.'.play_icon_style2:after{';
			$css .=	!empty($btn_border_color) ? 'border-color: '.esc_attr($btn_border_color).';' : '';
			$css .= '}';
			
			$css .= '.play_icon_'.$id.'.play_icon_style3:before,.play_icon_'.$id.'.play_icon_style3:after{';
			$css .=	!empty($btn_border_color) ? 'background-color: '.esc_attr($btn_border_color).';' : '';
			$css .= '}';
			
			$css .= '.play_icon_'.$id.'.play_icon svg path{';
			$css .=	!empty($btn_icon_color) ? 'fill: '.esc_attr($btn_icon_color).';' : '';
			$css .= '}';
			
		}
				
		if($hover_color=='true'){
			$css .= '.play_icon_'.$id.'.play_icon:hover{';
			$css .=	!empty($hb_color) ? 'background-color: '.esc_attr($hb_color).';' : '';
			$css .=	!empty($hi_color) ? 'color: '.esc_attr($hi_color).';' : '';
			$css .=	!empty($hbord_color) ? 'border-color: '.esc_attr($hbord_color).';' : '';
			$css .= '}';
			
			if($btn_style == 'style2' || $btn_style == 'style3'){
				$css .= '.play_icon_'.$id.'.play_icon:hover svg path{';
				$css .=	!empty($hi_color) ? 'fill: '.esc_attr($hi_color).';' : '';
				$css .= '}';
				
				$css .= '.play_icon_'.$id.'.play_icon_style3:hover:before,.play_icon_'.$id.'.play_icon_style3:hover:after{';
				$css .=	!empty($hbord_color) ? 'background-color: '.esc_attr($hbord_color).';' : '';
				$css .= '}';
				
				$css .= '.play_icon_'.$id.'.play_icon_style2:hover:after{';
				$css .=	!empty($hbord_color) ? 'border-color: '.esc_attr($hbord_color).';' : '';
				$css .= '}';
				
			}
		}
	}
	return $css;
}

//Custom excerpt function
add_filter('excerpt_length', 'modern_excerpt');
function modern_excerpt($length){
	global $post;
	if ($post->post_type == 'post')
		return 20;
	else if ($post->post_type == 'modern_event')
		return 35;
	else
		return 20;
}
	
add_filter( 'excerpt_more', 'modern_excerpt_more' );
function modern_excerpt_more( $more ) {
	return '.';
}

//Team Social Icons
function modern_team_social_icons($main_class,$social){
	extract($social);
	$result  = '';
	$result .= '<ul class="'.esc_attr($main_class).'">';
	$result .= !empty($facebook) ? '<li><a href="'.esc_url($facebook).'"><i class="fa fa-facebook"></i></a></li>' : '';
	$result .= !empty($twitter) ? '<li><a href="'.esc_url($twitter).'"><i class="fa fa-twitter"></i></a></li>' : '';
	$result .= !empty($instagram) ? '<li><a href="'.esc_url($instagram).'"><i class="fa fa-instagram"></i></a></li>' : '';
	$result .= !empty($linkedin) ? '<li><a href="'.esc_url($linkedin).'"><i class="fa fa-linkedin"></i></a></li>' : '';
	$result .= !empty($flicker) ? '<li><a href="'.esc_url($flicker).'"><i class="fa fa-flickr"></i></a></li>' : '';
	$result .= !empty($youtube) ? '<li><a href="'.esc_url($youtube).'"><i class="fa fa-youtube"></i></a></li>' : '';
	$result .= !empty($skype) ? '<li><a href="'.esc_url($skype).'"><i class="fa fa-skype"></i></a></li>' : '';
	$result .= !empty($pinterest) ? '<li><a href="'.esc_url($pinterest).'"><i class="fa fa-pinterest"></i></a></li>' : '';
	$result .= !empty($vimeo) ? '<li><a href="'.esc_url($vimeo).'"><i class="fa fa-vimeo"></i></a></li>' : '';
	$result .= '</ul>';
	return $result;
}

//Modern Custom Search Form
function modern_search_form( $form ) {
    $form = '<form role="search" method="get" id="searchform" class="searchform" action="' . home_url( '/' ) . '" >
    <input type="text" value="' . get_search_query() . '" name="s" id="s" placeholder="'.esc_html__('Search','modern').'" />
	<button type="submit" id="searchsubmit" class="search-submit"><span class="fa fa-search"></span></button>
    </form>';
    return $form;
}
add_filter( 'get_search_form', 'modern_search_form' );



function check_insta_images_only( $media_item ) {
	if ( 'image' === $media_item['type'] ) { return true;	}
	return false;
}

//Modern VC row and column responsive
add_action( "wp_footer", 'modern_responsive_css' );
	function modern_responsive_css(){
		echo '<style>
				@media (max-width:991px){
					.modern_row_responsive{
						padding-left:30px!important;
						padding-right:30px!important;
					} 
					.modern_column_responsive {
						padding: 30px 30px !important;
					}
				}
				@media (max-width:480px){
					.modern_row_responsive{
						padding-left:15px!important;
						padding-right:15px!important;
					}
					.modern_column_responsive {
						padding: 20px 20px !important;
					}
				}
				</style>';
}

// Blog post Pagination
function modern_post_pagination(){
    if( is_singular() )
        return;
 
    global $wp_query;
 
    /** Stop execution if there's only 1 page */
    if( $wp_query->max_num_pages <= 1 )
        return;
 
    $paged = get_query_var( 'paged' ) ? absint( get_query_var( 'paged' ) ) : 1;
    $max   = intval( $wp_query->max_num_pages );
 
    /** Add current page to the array */
    if ( $paged >= 1 )
        $links[] = $paged;
 
    /** Add the pages around the current page to the array */
    if ( $paged >= 3 ) {
        $links[] = $paged - 1;
        $links[] = $paged - 2;
    }
 
    if ( ( $paged + 2 ) <= $max ) {
        $links[] = $paged + 2;
        $links[] = $paged + 1;
    }
 
    echo '<div class="navigation"><ul class="modern_search_pagination">' . "\n";
 
    /** Previous Post Link */
    if ( get_previous_posts_link() )
        printf( '<li>%s</li>' . "\n", get_previous_posts_link('&larr;') );
 
    /** Link to first page, plus ellipses if necessary */
    if ( ! in_array( 1, $links ) ) {
        $class = 1 == $paged ? ' class="active"' : '';
 
        printf( '<li%s><a href="%s">%s</a></li>' . "\n", $class, esc_url( get_pagenum_link( 1 ) ), '1' );
 
        if ( ! in_array( 2, $links ) )
            echo '<li><span>&#xb7;&#xb7;&#xb7;</span></li>';
    }
 
    /** Link to current page, plus 2 pages in either direction if necessary */
    sort( $links );
    foreach ( (array) $links as $link ) {
        $class = $paged == $link ? ' class="active"' : '';
        printf( '<li%s><a href="%s">%s</a></li>' . "\n", $class, esc_url( get_pagenum_link( $link ) ), $link );
    }
 
    /** Link to last page, plus ellipses if necessary */
    if ( ! in_array( $max, $links ) ) {
        if ( ! in_array( $max - 1, $links ) )
            echo '<li><span>&#xb7;&#xb7;&#xb7;</span></li>' . "\n";
 
        $class = $paged == $max ? ' class="active"' : '';
        printf( '<li%s><a href="%s">%s</a></li>' . "\n", $class, esc_url( get_pagenum_link( $max ) ), $max );
    }
 
    /** Next Post Link */
    if ( get_next_posts_link() )
        printf( '<li>%s</li>' . "\n", get_next_posts_link('&rarr;') );
 
    echo '</ul></div>' . "\n";
}

if(!function_exists('modern_mini_cart')){
	function modern_mini_cart(){
		if(class_exists("WooCommerce")){
			$modern_redux = modern_global_redux();
			$icn = $modern_redux['cart_icon_cls'];
			?> 
			<li class="modern_cart_main">
				<a href="" class="modern_cart_custom"><i class="fa <?php echo esc_attr($icn); ?>"></i>
					<span><?php echo WC()->cart->get_cart_contents_count(); ?></span>
				</a>
				<div class="modern_mini_cart">
					<div class="modern_cart_box">
						<?php woocommerce_mini_cart(); ?>
					</div>
				</div>
			</li>
			<?php   
		}
	}
}

//Add Sticy Bar To The Footer
function modern_sticky_bar(){
	$modern_redux = modern_global_redux();
	extract($modern_redux);
	if($bar_switch == 1){
	$santizedate = array();
		if(!empty($timer_date)){
			$date = explode('/',$timer_date);
			$santizedate['day'] = $date[1];
			$santizedate['month'] = $date[0];
			$santizedate['year'] = $date[2];
		}
		$santizedate['zone'] = $timeZone;
		$targetDate = json_encode($santizedate);
		if( !empty($timer_time) && $timer_period != 1 ){ // 1 stands for AM
			$time_array = explode(":",$timer_time);
			$time = ($time_array[0] + 12);
			$time .= '/'.$time_array[1];
		}else{
			$time_array = explode(":",$timer_time);
			$time  = $time_array[0];
			$time .= '/'.$time_array[1];
		}
		
		$autoUpdate['in'] = $updateIn != '0' ? $updateIn : 'disable';
		$autoUpdate['updateTime'] = $autoUpdateTime;
		$autoData = json_encode($autoUpdate);
		
		$posi = $timerPosition == 'top' ? ' mt4_sticky_top' : '';
		
		wp_enqueue_script('modern-counter');
		$sorter = $timer_sorter['Enable'];
		echo '<div class="hs_stickybar_wrapper'.esc_attr($posi).'">
				<div class="hs_stickybar_toggle">
					<span></span>
					<span></span>
				</div>
				<div class="hs_stickybar_inner">';
				foreach ($sorter as $key=>$value) {
					switch($key) {
						case 'timer':
						echo '<div class="hs_stickybar_timer">
								<div class="hs_timer_heading">'.esc_html($timer_head).'</div>
								<div class="hs_timer_box">
									<div class="modern_countdown_wrapper modern_countdown_style">
									<input type="hidden" class="counter_date_time" data-date="'.esc_attr($targetDate).'" data-time="'.esc_attr($time).'" data-autoUpdate="'.esc_attr($autoData).'">
										<div class="ce-countdown ce-countdown--theme-1">
											<div class="ce-col"><span class="ce-days all4_countdown"></span> <span class="ce-days-label countdown_label"></span></div>
											<div class="ce-col"><span class="ce-hours all4_countdown"></span> <span class="ce-hours-label countdown_label"></span></div>
											<div class="ce-col"><span class="ce-minutes all4_countdown"></span> <span class="ce-minutes-label countdown_label"></span></div>
											<div class="ce-col"><span class="ce-seconds all4_countdown"></span> <span class="ce-seconds-label countdown_label"></span></div> 
										</div>
									</div>
								</div>
							</div>';
						break;
				 
						case 'desc':
						echo '<div class="hs_stickybar_content">
								<h1>'.esc_html($timer_tag).'</h1>
								<p>'.esc_html($short_desc).'</p>
							</div>';
						break;
							
						case 'btn1': get_template_part( 'templates/content', 'services' );
						echo !empty($btn1_text) ? '<a href="'.esc_url($btn1_link).'" class="hs_stick_btn">'.esc_html($btn1_text).'</a>' : '';
						break;
				 
						case 'btn2': get_template_part( 'templates/content', 'staticpage' );
						echo !empty($btn2_text) ? '<a href="'.esc_url($btn2_link).'" class="hs_stick_btn">'.esc_html($btn2_text).'</a>' : '';						
						break;
					}
				}
			echo '</div>
		</div>';
	}
}
add_action('wp_footer', 'modern_sticky_bar');
/**
 * Theme Global Var
 */
function modern_global_redux(){
	global $modern_redux;
	return $modern_redux;
}

function modern_global_options(){
	global $modern_options;
	return $modern_options;
}

function modern_global_post_var(){
	global $post;
	return $post;
}

function modern_local_var(){
	global $modern_local;
	$modern_local = new modern_Main_Class();
	return $modern_local;
}

function modern_global_css(){
	global $modern_index_css;
	$modern_index_css = array();
	return $modern_index_css;
}

/***** Remove Query String From Static URL ****/
function _remove_script_version( $src ) {
    $parts = explode( '?ver', $src );
    return $parts[0];
}
add_filter( 'script_loader_src', '_remove_script_version', 15, 1 );
add_filter( 'style_loader_src', '_remove_script_version', 15, 1 );

/**
 *Single Page Menu Filter
 */

function modern_menu_sorting(){
	
	if ( !function_exists('modern_sort_sections') ){
		function modern_sort_sections(){
			if(!has_nav_menu('modern_primary')){
				return;
			} 
			if ( ( $locations = get_nav_menu_locations()) && isset( $locations['modern_primary'] )){
			$menu = wp_get_nav_menu_object( $locations['modern_primary'] );
				if(!isset($menu->term_id)) return;
				$items  = wp_get_nav_menu_items($menu->term_id);
				$sections = array();
				foreach((array) $items as $key => $menu_items){
					if('page' == $menu_items->object){
						$sections[] = $menu_items->object_id;
					}
				} 
				return $sections;
			}
		}
	  }

	add_filter('template_redirect', 'moto_page_section_redirect');
	function moto_page_section_redirect(){
		global $wp;
		if(is_404()){
			if(isset($wp->query_vars["page"]) && !empty($wp->query_vars["name"])){
				wp_redirect(home_url('/#').$wp->query_vars["name"]);
			}
		}
	}
	
	/**
	 * Navigation Related Functions
	*/ 
	add_filter( 'wp_nav_menu_objects', 'moto_single_page_nav_links' );
	function moto_single_page_nav_links($items) {
		foreach ( $items as $item ) {
			if('page' == $item->object){
				$current_post = get_post($item->object_id); 
				$menu_title = "#modern-".$current_post->post_name;
					if(is_page_template('modern-single-page.php')){
						$item->url = $menu_title;
					}else{
						if(is_single() || is_page() || is_category() || is_search() || is_tag() || is_404() || is_archive()){
							$item->url =  esc_url( home_url( '/' ) ).$menu_title;
						}
					}
			}elseif('custom' == $item->type && !is_home()){
				if( 1 === preg_match('/^#([^\/]+)$/', $item->url , $matches)){
				$item->url = esc_url( home_url( '/' ) ).$item->url;
				}
			}
		}
		return $items;   
	} 
	
}

//Check Minimum PHP Version
add_action( 'after_switch_theme', 'modern_fun_for_min_php' );
function modern_fun_for_min_php() {
	// Compare versions.
	if ( version_compare( PHP_VERSION, modern_MIN_PHP_VERSION, '<' ) ) {
		add_action( 'admin_notices', 'modern_admin_notice_version' );
		switch_theme( get_option( 'theme_switched' ) ); // switch back to previous theme.
		return false;
	}else{
		global $pagenow;
		if ( is_admin() && 'themes.php' == $pagenow && isset( $_GET['activated'] ) ) {
			wp_redirect(admin_url("options-general.php?page=mt4_system_requirements")); // Your admin page URL
		}	
	}
}

/**
 * An error notice that can be displayed if the Minimum PHP version is not met.
 */
function modern_admin_notice_version() {
	$class = 'notice notice-error';
	$message = __( 'Minimum PHP version required 5.6. Please update PHP version of the server.', 'modern' );
	printf( '<div class="%1$s"><p>%2$s</p></div>', esc_attr( $class ), esc_html( $message ) ); 
}


//Modern Heade Data
function modern_head_data(){
	global $post;
	$modern_redux = modern_global_redux();
	
	if(function_exists('redux_post_meta') && isset($post->ID)){
		if(metadata_exists('post',$post->ID,'modern_seo_desc')){
			$seo_desc = redux_post_meta( 'modern_options', $post->ID, 'modern_seo_desc' );
			$seo_keywords = redux_post_meta( 'modern_options', $post->ID, 'modern_seo_keywords' );
		}
		echo !empty($seo_keywords) ? '<meta name = "keywords" content = "'.esc_attr($seo_keywords).'" />' : '';
		echo !empty($seo_desc) ? '<meta name = "description" content = "'.esc_attr($seo_desc).'" />' : '';
	}
	
	echo !empty($modern_redux['analytics']) ? $modern_redux['analytics'] : '';
	
	echo '<style type="text/css">'.$modern_redux['custom_code_css'].'</style>';
}
add_action( 'wp_head', 'modern_head_data', 10 );

//Modern Footer Data		
function modern_footer_data(){
	$modern_redux = modern_global_redux();
	echo '<script type="text/javascript">'.$modern_redux['custom_code_js'].'</script>';
}
add_action( 'wp_footer', 'modern_footer_data' );

function modern_custom_wp_admin_style() {	
	wp_enqueue_style( 'mt4_admin_css', get_template_directory_uri() . '/assets/css/modern-admin.css' );
	return;
}
add_action( 'admin_enqueue_scripts', 'modern_custom_wp_admin_style' );



function add_menu_description( $item_output, $item, $depth, $args ) {
	if ( !empty( $item->description ) ) {
			
			$item_output = str_replace( '</a>', '<span class="menu-item-description">' . $item->description . '</span></a>', $item_output );
	}
	return $item_output;
}
add_filter( 'walker_nav_menu_start_el', 'add_menu_description', 10, 4 );