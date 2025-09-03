<?php

/**
 * The public-facing functionality of the plugin.
 *
 * @link       http://kamleshyadav.com/
 * @since      1.0.0
 *
 * @package    modern_Core
 * @subpackage modern_Core/public
 */

/**
 * The public-facing functionality of the plugin.
 *
 * Defines the plugin name, version, and two examples hooks for how to
 * enqueue the public-facing stylesheet and JavaScript.
 *
 * @package    modern_Core
 * @subpackage modern_Core/public
 * @author     Kamleshyadav <admin@himanshusofttech.com>
 */
class modern_Core_Public {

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
	 * @param      string    $plugin_name       The name of the plugin.
	 * @param      string    $version    The version of this plugin.
	 */
	public function __construct( $plugin_name, $version ) {

		$this->plugin_name = $plugin_name;
		$this->version = $version;
		
		add_action( 'wp_ajax_modern_load_event_ajax', array($this,'modern_load_event_ajax') );
		add_action( 'wp_ajax_nopriv_modern_load_event_ajax', array($this,'modern_load_event_ajax') );
		
		add_action( 'wp_ajax_modern_show_all_posts', array($this,'modern_show_all_posts') );
		add_action( 'wp_ajax_nopriv_modern_show_all_posts', array($this,'modern_show_all_posts') );
		
		add_action( 'wp_ajax_modern_newsletter_widget', array($this,'modern_newsletter_widget') );
		add_action( 'wp_ajax_nopriv_modern_newsletter_widget', array($this,'modern_newsletter_widget') );
		
		add_action( 'wp_footer', array( $this, 'modern_custom_css' ) );
		
	}

	/**
	 * Register the stylesheets for the public-facing side of the site.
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

		wp_enqueue_style( $this->plugin_name, plugin_dir_url( __FILE__ ) . 'css/modern-core-public.css', array(), $this->version, 'all' );

	}

	/**
	 * Register the JavaScript for the public-facing side of the site.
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

		wp_enqueue_script( $this->plugin_name, plugin_dir_url( __FILE__ ) . 'js/modern-core-public.js', array( 'jquery' ), $this->version, false );

	}
	
	public function modern_load_event_ajax() {
		if(isset($_POST['action']) && $_POST['action'] == 'modern_load_event_ajax'){
			$cat_slug = $_POST['cat_slug'];
			$numb = $_POST['numb'];
			$btn_txt = $_POST['btn_txt'];
			$args = array(
				'post_type'	=> 'modern_event',
				'posts_per_page'	=> $numb,
				'tax_query' => array(
					array(
						'taxonomy' => 'event_cat',
						'field' => 'slug',
						'terms' => $cat_slug
						)
					)
			);
			$loop = new WP_Query($args);
		if( $loop->have_posts() ):
		$count = 1;
		$result = '';
		while( $loop->have_posts() ): $loop->the_post();
		global $post;
		$terms = get_the_terms( $post->ID, 'event_cat' );
		$active = ($count==1) ? ' active' : '';
		Redux::init( 'modern_options' );
		$event_meta = redux_post_meta( "modern_options", $post->ID );
		$src = wp_get_attachment_image_src( get_post_thumbnail_id($post->ID), 'modern_event_img' );	
		$sec = strtotime($event_meta['modern_event_date']);
		$date = date("l, d F", $sec); 
		$result .= '<div class="modern_event_section">
							<div class="row">';
							if( $count%2 != 0 ){
								$result .= '<div class="col-lg-6 col-md-6 padder_right0">
											<img src="'.esc_url($src[0]).'" alt="'.get_the_title().'" class="img-fluid"/>
											</div>
											<div class="col-lg-6 col-md-6 padder_left0">
												<div class="modern_event_text modern_border_left">
													<h2>'.get_the_title().'</h2>
													<ul>
														<li><i class="fa fa-map-marker"></i>'.$event_meta['modern_event_address'].'</li>
														<li><i class="fa fa-calendar"></i>'.$date.'</li>
														<li><i class="fa fa-clock"></i>'.$event_meta['modern_event_time'].'</li>  
													</ul>
													<p>'.get_the_excerpt().'</p> 
													<a href="'.get_the_permalink().'" class="modern_button">'.esc_html($btn_txt).'</a>
												</div>
											</div>';
							}else{
								$result .= '<div class="col-lg-6 col-md-6 padder_right0">
												<div class="modern_event_text modern_border_right">
													<h2>'.get_the_title().'</h2>
													<ul>
														<li><i class="fa fa-map-marker"></i>'.$event_meta['modern_event_address'].'</li>
														<li><i class="fa fa-calendar"></i>'.$date.'</li>
														<li><i class="fa fa-clock"></i>'.$event_meta['modern_event_time'].'</li>  
													</ul>
													<p>'.get_the_excerpt().'</p> 
													<a href="'.get_the_permalink().'" class="modern_button">'.esc_html($btn_txt).'</a>
												</div>
											</div>
											<div class="col-lg-6 col-md-6 padder_left0">
												<img src="'.esc_url($src[0]).'" alt="'.get_the_title().'" class="img-fluid"/>
											</div>';
							}
		$result .= '</div></div>';
		$count++;	  
		endwhile;	
		wp_reset_postdata();	
		endif;
		echo ($result);
		}
		wp_die();
	}
	
	//Blog Post Show Posts On Click Show All Button
	public function modern_show_all_posts() {
		if(isset($_POST['action']) && $_POST['action'] == 'modern_show_all_posts'){
		$args = array(
		'post_type' 	 => 'post',
		'posts_per_page' => 999,
		'orderby' 		 => $_POST['order_by'],
		'order'   		 => $_POST['sorting'],
		'category_name'  => $_POST['cat'],
		'offset'		 => $_POST['number']
	);
	$loop = new WP_Query( $args );
	$result = '';
	while ( $loop->have_posts() ) {
		global $post;
		$loop->the_post();
		$number = get_comments_number();
		$commnet_no = $number <= 1 ? $number . ' Comment' : $number . ' Comments';
		$post_img = wp_get_attachment_image_src(get_post_thumbnail_id( $post->ID ),'modern_post_570_370');
		$col = $_POST['columns'];
		if( $col == '6' ){
			$src = $post_img[0];
		}elseif( $col == '4' ){
			$src = function_exists('aq_resize') && !empty($post_img[0]) ? aq_resize($post_img[0], 370,240) : '';
		}elseif($col == '3'){
			$src = function_exists('aq_resize') && !empty($post_img[0]) ? aq_resize($post_img[0], 270,175) : '';
		}else{
			$post_img = wp_get_attachment_image_src(get_post_thumbnail_id( $post->ID ),'modern_post_384_500');
			$src = function_exists('aq_resize') && !empty($post_img[0]) ? aq_resize($post_img[0], 184,240) : '';
		}
		$trimed_words = $col == '12' ? wp_trim_words(get_the_content(), 50, '.') : get_the_excerpt();
		$result .= '<div class="col-xl-'.esc_attr($col).' col-lg-'.esc_attr($col).' col-md-6 col-sm-12 col-12">';
		$result .= '<div class="modern_blog_box">';
		if(!empty($post_img)){
		$result .= '<div class="modern_blog_img"> 
						<a href="'.get_the_permalink().'"><img src="'.esc_url($src).'" alt="'.get_the_title().'"></a>
					</div>';
		}
			$user_info = get_userdata($post->post_author);
			$fname = $user_info->first_name;
			$lname = $user_info->last_name;
			$author = get_author_posts_url($post->post_author);
			$result .= '<div class="modern_blog_content">';			
				$result .= '<div class="modern_blog_data">
								<h4 class="post_title"><a href="'.get_the_permalink().'">'.get_the_title().'</a></h4>
								<p class="post_content">'.$trimed_words.'</p>';
								$result .= $read_more == 'true' ? '<a href="'.get_the_permalink().'" class="modern_transparent_blog_btn">Read More</a>' : '';
				$result .= '</div>';
				$result .= '<div class="modern_blog_meta">
								<ul>';
								$result .= '<li><img class="meta_user_img" src="'.$_POST['icon_url'].'images/user.svg"/>'.esc_html__('By','modern').' - <a href="'.esc_url($author).'" class="meta_user_name">'.esc_html($fname).' '.esc_html($lname).'</a> '.esc_html__('On','modern').' <span class="meta_date">'.get_the_date().'</span></li>
								<li class="meta_comment"><img class="meta_comment_img" src="'.$_POST['icon_url'].'images/comment.svg"/>
								<a href="'.esc_url(get_the_permalink()).'#Comments">'.$commnet_no.'</a></li>
								</ul>
							</div>';
			$result .= '</div>
					</div>
				</div>';
	}
	wp_reset_postdata();
		echo ($result);
	}	
		wp_die();
	}
	
	//Newsletter
	public function modern_newsletter_widget() {
		require_once WP_PLUGIN_DIR . '/modern-core/admin/autoresponder/Mailchimp/MCAPI.class.php';
		$MailChimp = new MailChimp($_POST['api']);
		$listID = $_POST['list'];
		if(!empty($listID)){
			$mdata = $MailChimp->post("lists/$listID/members", array(
				'email_address' => $_POST['email'],
				'status'        => 'subscribed',
			));
		}
		echo $mdata['status'];
		wp_die();
	}
	
	public function modern_custom_css(){
		global $modern_index_css;
		$index_css = '';
		if(!empty($modern_index_css)){
			foreach( $modern_index_css as $css ){
				$index_css .= $css;
			}
			if(is_admin()) return;
			echo '<style type="text/css">'.$index_css.'</style>';
		}	
	}

}
