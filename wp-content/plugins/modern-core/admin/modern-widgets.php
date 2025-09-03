<?php
/**
 * Registration of all the widgets.
 */
function modern_load_widgets() {
  register_widget( 'modern_Blog_Posts_Widget' );
  register_widget( 'modern_Newsletter_Widget' );
  register_widget( 'modern_Instagram_Widget' );
  register_widget( 'modern_Widget_ContactInfo' );
  register_widget( 'modern_Twitter_Feed' );
  register_widget( 'modern_Widget_Followers' );
  register_widget( 'modern_Widget_custom_menu' );
}
add_action('widgets_init', 'modern_load_widgets');

/**
 * Extend Recent Posts Widget 
 *
 * Adds different formatting to the default WordPress Recent Posts Widget
 */

Class modern_Blog_Posts_Widget extends WP_Widget {

	public function __construct() {
		$widget_ops = array( 
			'classname' => 'modern_blog_posts',
			'description' => 'Display blog posts using this widget.',
		);
		parent::__construct( 'modern-blog-posts', 'Blog Posts', $widget_ops );
	}	
	
	public function form( $instance ) {
		$title = ! empty( $instance['title'] ) ? $instance['title'] : '';
		$post_style = ! empty( $instance['post_style'] ) ? $instance['post_style'] : '';
		$post_number = ! empty( $instance['post_number'] ) ? $instance['post_number'] : 5;
		$post_image = ! empty( $instance['post_image'] ) ? $instance['post_image'] : '';
		$post_cat = ! empty( $instance['post_cat'] ) ? $instance['post_cat'] : '';
		
		$post_cats = get_categories();
		$terms['All'] = 'all';
		?>
		<p>
		<label for="<?php echo esc_attr( $this->get_field_id( 'title' ) ); ?>"><?php esc_attr_e( 'Title:', 'modern' ); ?></label> 
		<input class="widefat" id="<?php echo esc_attr( $this->get_field_id( 'title' ) ); ?>" name="<?php echo esc_attr( $this->get_field_name( 'title' ) ); ?>" type="text" value="<?php echo esc_attr( $title ); ?>">
		</p>
		
		<p>
		<label for="<?php echo esc_attr( $this->get_field_id( 'post_number' ) ); ?>"><?php esc_attr_e( 'Number of posts to show:', 'modern' ); ?></label>
		<input class="tiny-text" id="<?php echo esc_attr( $this->get_field_id( 'post_number' ) ); ?>" name="<?php echo esc_attr( $this->get_field_name( 'post_number' ) ); ?>" type="number" step="1" min="1" value="<?php echo esc_attr( $post_number ); ?>" size="3">
		</p>
		
		<p>
		<label for="<?php echo esc_attr( $this->get_field_id( 'post_style' ) ); ?>"><?php esc_attr_e( 'Post Style:', 'modern' ); ?></label> 
		<select class='widefat' id="<?php echo esc_attr( $this->get_field_id( 'post_style' ) ); ?>" name="<?php echo esc_attr( $this->get_field_name( 'post_style' ) ); ?>">
			<option value="with_small_image" <?php echo ($post_style=='with_small_image')?'selected':''; ?>><?php esc_attr_e( 'Small Image', 'modern' ); ?></option>
			<option value="with_large_image" <?php echo ($post_style=='with_large_image')?'selected':''; ?>><?php esc_attr_e( 'Large Image', 'modern' ); ?></option>	
		</select>
		</p>
		
		<p>
		<label for="<?php echo esc_attr( $this->get_field_id( 'post_image' ) ); ?>"><?php esc_attr_e( 'Post Image:', 'modern' ); ?></label> 
		<select class='widefat' id="<?php echo esc_attr( $this->get_field_id( 'post_image' ) ); ?>" name="<?php echo esc_attr( $this->get_field_name( 'post_image' ) ); ?>">
			<option value="on" <?php echo ($post_image=='on')? 'selected': ''; ?>><?php esc_attr_e( 'On', 'modern' ); ?></option>
			<option value="off" <?php echo ($post_image=='off')? 'selected': ''; ?>><?php esc_attr_e( 'Off', 'modern' ); ?></option>	
		</select>
		</p>
		
		<p>
		<label for="<?php echo esc_attr( $this->get_field_id( 'post_cat' ) ); ?>"><?php esc_attr_e( 'Category', 'modern' ); ?></label> 
		<select class='widefat' id="<?php echo esc_attr( $this->get_field_id( 'post_cat' ) ); ?>" name="<?php echo esc_attr( $this->get_field_name( 'post_cat' ) ); ?>">
		<?php
			foreach( $post_cats as $cat ){ ?>
				<option value="<?php echo esc_attr($cat->slug); ?>" <?php echo ($post_cat == $cat->slug) ? 'selected' : ''; ?> ><?php echo esc_html($cat->name); ?></option>
		<?php } ?>			
		</select>
		</p>
	<?php
	}

	public function widget($args, $instance) {
		extract( $args );
		$title = apply_filters('widget_title', empty($instance['title']) ? '' : $instance['title'], $instance, $this->id_base);
		if( empty( $instance['post_number'] ) || ! $number = absint( $instance['post_number'] ) )
			$number = 5;
			
		$post_style = ! empty( $instance['post_style'] ) ? $instance['post_style'] : '';
		$post_image = ! empty( $instance['post_image'] ) ? $instance['post_image'] : '';
		$post_cat = ! empty( $instance['post_cat'] ) && $instance['post_cat'] != 'all' ? $instance['post_cat'] : '';

		$post_cls = $post_style == 'with_small_image' ?	' recent_blog2' : '';
					
		$recent = new WP_Query( apply_filters( 'widget_posts_args', array( 'posts_per_page' => $number, 'no_found_rows' => true, 'post_status' => 'publish', 'ignore_sticky_posts' => true, 'category_name' => $post_cat ) ) );
		
			echo $before_widget;
			if( $title ) echo $before_title . $title . $after_title; ?>
			
				<?php while( $recent->have_posts() ) : $recent->the_post();
					global $post;
					echo '<div class="modern_blog_box'.esc_attr($post_cls).'">';
					
					$src = $post_style == 'with_large_image' ? wp_get_attachment_image_src( get_post_thumbnail_id($post->ID),'modern_event_img' ) : wp_get_attachment_image_src( get_post_thumbnail_id($post->ID),'thumbnail' );
						 if($post_image == 'on' && !empty($src)){
							echo '<div class="modern_blog_img">
									<a href="'.esc_url(get_the_permalink()).'"><img src="'.esc_url($src[0]).'" alt="'.esc_attr(get_the_title()).'"></a>
								  </div>';
						 }
						$user_img =  plugin_dir_url( __FILE__ ) . 'shortcodes/images/user.svg';
						$user_info = get_userdata($post->post_author);
						$fname = !empty($user_info->first_name) ? $user_info->first_name : $user_info->user_login;
						$lname = $user_info->last_name;
						$author = get_author_posts_url($post->post_author);
						echo '<div class="modern_blog_data">
								<h5 class="post_title"><a href="'.esc_url(get_the_permalink()).'">'.esc_html(get_the_title()).'</a></h5>
								<div class="modern_blog_meta"> 
									<ul>
										<li>';
										if($post_style == 'with_large_image'){
										echo '<img class="meta_user_img" src="'.esc_url($user_img).'">'.esc_html__('By','modern').' - <a href="'.esc_url($author).'" class="meta_user_name">'.esc_html($fname).' '.esc_html($lname).'</a> '.esc_html__('on ','modern').'';
										}
										echo '<span class="meta_date">'.get_the_date('M d,Y').'</span></li> 
									</ul>
								</div> 
							</div>
						</div>';	
				endwhile;
				echo $after_widget;
				wp_reset_postdata();
	}
	
	public function update( $new_instance, $old_instance ) {
		$instance = array();
		$instance['title']       = ( ! empty( $new_instance['title'] ) )       ? sanitize_text_field( $new_instance['title'] )       : '';
		$instance['post_style']  = ( ! empty( $new_instance['post_style'] ) )  ? sanitize_text_field( $new_instance['post_style'] )  : '';
		$instance['post_number'] = ( ! empty( $new_instance['post_number'] ) ) ? sanitize_text_field( $new_instance['post_number'] ) : '';
		$instance['post_image']  = ( ! empty( $new_instance['post_image'] ) )  ? sanitize_text_field( $new_instance['post_image'] )  : '';
		$instance['post_cat']    = ( ! empty( $new_instance['post_cat'] ) )    ? sanitize_text_field( $new_instance['post_cat'] )    : '';
		return $instance;
	}
}


/**
 * Newsletter Widget
 */

Class modern_Newsletter_Widget extends WP_Widget  {

	/**
	 * Register widget with WordPress.
	 */
	function __construct() {
		add_action( 'load-widgets.php', array(&$this, 'my_custom_load') );
		parent::__construct(
			'newsletter_widget', // Base ID
			esc_html__( 'Newsletter Widget', 'modern' ),
			array( 'description' => esc_html__( 'Make sure, you have installed Form Builder plugin.', 'modern' ), )
		);
	}
	
	public function my_custom_load() {   
        wp_enqueue_style( 'wp-color-picker' );        
        wp_enqueue_script( 'wp-color-picker' );    
    }
		
	public function form( $instance ) {
		$title    = ! empty( $instance['title'] )    ? $instance['title']    : esc_html__( 'Newsletter', 'modern' );
		$heading  = ! empty( $instance['heading'] )  ? $instance['heading']  : '';
		$desc     = ! empty( $instance['desc'] )     ? $instance['desc']     : '';
		$api_key  = ! empty( $instance['api_key'] )  ? $instance['api_key']  : '';
		$list_id  = ! empty( $instance['list_id'] )  ? $instance['list_id']  : '';
		$ib_clr   = ! empty( $instance['ib_clr'] )   ? $instance['ib_clr']   : '';
		$icn_clr  = ! empty( $instance['icn_clr'] )  ? $instance['icn_clr']  : '';
		$iboh_clr = ! empty( $instance['iboh_clr'] ) ? $instance['iboh_clr'] : '';
		$ioh_clr  = ! empty( $instance['ioh_clr'] )  ? $instance['ioh_clr']  : '';
		$msg  	  = ! empty( $instance['msg'] )  	 ? $instance['msg']  	 : 'Thank You For Subscription';
		
		$autoresponder = get_option('modern_autoresponder_settings');
		?>
		<p>
		<label for="<?php echo esc_attr( $this->get_field_id( 'title' ) ); ?>"><?php esc_attr_e( 'Widget Title:', 'modern' ); ?></label> 
		<input class="widefat" id="<?php echo esc_attr( $this->get_field_id( 'title' ) ); ?>" name="<?php echo esc_attr( $this->get_field_name( 'title' ) ); ?>" type="text" value="<?php echo esc_attr( $title ); ?>">
		</p>
		
		<p>
		<label for="<?php echo esc_attr( $this->get_field_id( 'heading' ) ); ?>"><?php esc_attr_e( 'Heading:', 'modern' ); ?></label> 
		<input class="widefat" id="<?php echo esc_attr( $this->get_field_id( 'heading' ) ); ?>" name="<?php echo esc_attr( $this->get_field_name( 'heading' ) ); ?>" type="text" value="<?php echo esc_attr( $heading ); ?>">
		</p>
		
		<p>
		<label for="<?php echo esc_attr( $this->get_field_id( 'desc' ) ); ?>"><?php esc_attr_e( 'Short Description:', 'modern' ); ?></label>
		<textarea class="widefat" id="<?php echo esc_attr( $this->get_field_id( 'desc' ) ); ?>" name="<?php echo esc_attr( $this->get_field_name( 'desc' ) ); ?>"><?php echo esc_attr( $desc ); ?></textarea>
		</p>
		
		<p>
		<label for="<?php echo esc_attr( $this->get_field_id( 'api_key' ) ); ?>"><?php esc_attr_e( 'Select Autoresponder:', 'modern' ); ?></label> 
		<select id="<?php echo esc_attr( $this->get_field_id( 'api_key' ) ); ?>" name="<?php echo esc_attr( $this->get_field_name( 'api_key' ) ); ?>" class="up_autoreponder" data-list_id="<?php echo esc_attr( $list_id ); ?>"> 
			<option value=""><?php echo esc_html__('Select Autoresponder','modern');?></option>
			<?php if(!empty($autoresponder)){ ?>
				<?php foreach($autoresponder as $k=>$p){ ?>
					<option value="<?php echo $k; ?>" <?php echo $api_key == $k ? 'selected' : ''; ?> ><?php echo $k; ?></option>
				<?php } ?>
			<?php } ?>
		</select>
		</p>
		
		<p>
		<label for="<?php echo esc_attr( $this->get_field_id( 'list_id' ) ); ?>"><?php esc_attr_e( 'Select List ID:', 'modern' ); ?></label> 
		<select id="<?php echo esc_attr( $this->get_field_id( 'list_id' ) ); ?>" name="<?php echo esc_attr( $this->get_field_name( 'list_id' ) ); ?>"></select>
		</p>
		
		<p>
		<label for="<?php echo esc_attr( $this->get_field_id( 'msg' ) ); ?>"><?php esc_attr_e( 'Subscription Success Message:', 'modern' ); ?></label> 
		<input class="widefat" id="<?php echo esc_attr( $this->get_field_id( 'msg' ) ); ?>" name="<?php echo esc_attr( $this->get_field_name( 'msg' ) ); ?>" type="text" value="<?php echo esc_attr( $msg ); ?>">
		</p>
		
		<p>
		<label for="<?php echo esc_attr( $this->get_field_id( 'ib_clr' ) ); ?>"><?php esc_attr_e( 'Icon Background Color:', 'modern' ); ?></label> 
		<input class="widefat modern_color_picker" id="<?php echo esc_attr( $this->get_field_id( 'ib_clr' ) ); ?>" name="<?php echo esc_attr( $this->get_field_name( 'ib_clr' ) ); ?>" type="text" value="<?php echo esc_attr( $ib_clr ); ?>">
		</p>
		
		<p>
		<label for="<?php echo esc_attr( $this->get_field_id( 'icn_clr' ) ); ?>"><?php esc_attr_e( 'Icon Color:', 'modern' ); ?></label> 
		<input class="widefat modern_color_picker" id="<?php echo esc_attr( $this->get_field_id( 'icn_clr' ) ); ?>" name="<?php echo esc_attr( $this->get_field_name( 'icn_clr' ) ); ?>" type="text" value="<?php echo esc_attr( $icn_clr ); ?>">
		</p>
		
		<p>
		<label for="<?php echo esc_attr( $this->get_field_id( 'iboh_clr' ) ); ?>"><?php esc_attr_e( 'Icon Background On Hover Color:', 'modern' ); ?></label> 
		<input class="widefat modern_color_picker" id="<?php echo esc_attr( $this->get_field_id( 'iboh_clr' ) ); ?>" name="<?php echo esc_attr( $this->get_field_name( 'iboh_clr' ) ); ?>" type="text" value="<?php echo esc_attr( $iboh_clr ); ?>">
		</p>
		
		<p>
		<label for="<?php echo esc_attr( $this->get_field_id( 'ioh_clr' ) ); ?>"><?php esc_attr_e( 'Icon Color On Hover:', 'modern' ); ?></label> 
		<input class="widefat modern_color_picker" id="<?php echo esc_attr( $this->get_field_id( 'ioh_clr' ) ); ?>" name="<?php echo esc_attr( $this->get_field_name( 'ioh_clr' ) ); ?>" type="text" value="<?php echo esc_attr( $ioh_clr ); ?>">
		</p>
	<?php	
	}

	public function widget($args, $instance) {
		extract( $args );
		$title    = ! empty( $instance['title'] )    ? $instance['title']    : esc_html__( 'Newsletter', 'modern' );
		$heading  = ! empty( $instance['heading'] )  ? $instance['heading']  : '';
		$desc     = ! empty( $instance['desc'] )     ? $instance['desc']     : '';
		$api_key  = ! empty( $instance['api_key'] )  ? $instance['api_key']  : '';
		$list_id  = ! empty( $instance['list_id'] )  ? $instance['list_id']  : '';
		$ib_clr   = ! empty( $instance['ib_clr'] )   ? $instance['ib_clr']   : '';
		$icn_clr  = ! empty( $instance['icn_clr'] )  ? $instance['icn_clr']  : '';
		$iboh_clr = ! empty( $instance['iboh_clr'] ) ? $instance['iboh_clr'] : '';
		$ioh_clr  = ! empty( $instance['ioh_clr'] )  ? $instance['ioh_clr']  : '';
		$msg      = ! empty( $instance['msg'] )  	 ? $instance['msg']  	 : '';
		$info = json_encode(array("fd" => $api_key, "bvc" => $list_id, "msg" => $msg ));
			echo $before_widget;
			if( $title ) echo $before_title . $title . $after_title;
			echo '<div class="modern_newsletter_box">';
			echo !empty($heading) ? '<h4 class="newsletter_heading">'.esc_html($heading).'</h4>' : '';
			echo !empty($desc) ? '<p>'.esc_html($desc).'</p>' : '';
					echo '<div class="newsletter_form" data-mail-info="'.esc_attr($info).'">
						<input type="text" placeholder="'.esc_html__('Enter Your Email', 'modern').'">
						<button class="newsletter_widget_submit"><span class="fa fa-paper-plane"></span></button>
						<div class="modern_loader_img"><div></div><div></div></div>
					</div>
				  </div>
				  <!--Alert Message-->
				  <div class="um_alert_wrapper"><div class="um_alert_inner"><p></p></div></div>';
			echo $after_widget;
	}
	
	public function update( $new_instance, $old_instance ) {
		$instance = array();
		$instance['title']    = ( ! empty( $new_instance['title'] ) )    ? sanitize_text_field( $new_instance['title'] )    : '';
		$instance['heading']  = ( ! empty( $new_instance['heading'] ) )  ? sanitize_text_field( $new_instance['heading'] )  : '';
		$instance['desc']     = ( ! empty( $new_instance['desc'] ) ) 	 ? sanitize_text_field( $new_instance['desc'] )     : '';
		$instance['api_key']  = ( ! empty( $new_instance['api_key'] ) )  ? sanitize_text_field( $new_instance['api_key'] )  : '';
		$instance['list_id']  = ( ! empty( $new_instance['list_id'] ) )  ? sanitize_text_field( $new_instance['list_id'] )  : '';
		$instance['ib_clr']   = ( ! empty( $new_instance['ib_clr'] ) )   ? sanitize_text_field( $new_instance['ib_clr'] )   : '';
		$instance['icn_clr']  = ( ! empty( $new_instance['icn_clr'] ) )  ? sanitize_text_field( $new_instance['icn_clr'] )  : '';
		$instance['iboh_clr'] = ( ! empty( $new_instance['iboh_clr'] ) ) ? sanitize_text_field( $new_instance['iboh_clr'] ) : '';
		$instance['ioh_clr']  = ( ! empty( $new_instance['ioh_clr'] ) )  ? sanitize_text_field( $new_instance['ioh_clr'] )  : '';
		$instance['msg']      = ( ! empty( $new_instance['msg'] ) )      ? sanitize_text_field( $new_instance['msg'] )      : '';
		return $instance;
	}
}


/**
 * Instagram Widget
*/
Class modern_Instagram_Widget extends WP_Widget {

	function __construct() {
		parent::__construct(
			'modern-instagram-feed',
			__( 'Instagram Widget', 'modern' ),
			array(
				'classname' => 'modern-instagram-feed',
				'description' => esc_html__( 'Displays your latest Instagram photos', 'modern' ),
				'customize_selective_refresh' => true,
			)
		);
	}

	function widget( $args, $instance ) {

		$title = empty( $instance['title'] ) ? '' : apply_filters( 'widget_title', $instance['title'] );
		$username = empty( $instance['username'] ) ? '' : $instance['username'];
		$limit = empty( $instance['number'] ) ? 9 : $instance['number'];
		$size = 'thumbnail';
		$target = empty( $instance['target'] ) ? '_self' : $instance['target'];
		$link = empty( $instance['link'] ) ? '' : $instance['link'];

		echo $args['before_widget'];
		echo '<div class="instagram_widget">';
		if ( ! empty( $title ) ) { echo $args['before_title'] . wp_kses_post( $title ) . $args['after_title']; };
		//do_action( 'wpiw_before_widget', $instance );
		if ( '' !== $username ) {
			$media_array = get_instagram_images( $username );
			if ( is_wp_error( $media_array ) ) {
				echo wp_kses_post( $media_array->get_error_message() );
			} else {
				// filter for images only?
				//if ( $images_only = apply_filters( 'wpiw_images_only', false ) ) {
					$media_array = array_filter( $media_array, 'check_insta_images_only' );
				//}

				// slice list down to required limit.
				$media_array = array_slice( $media_array, 0, $limit );

				// filters for custom classes.
				$ulclass = apply_filters( 'wpiw_list_class', 'instagram-pics instagram-size-' . $size );
				$liclass = apply_filters( 'wpiw_item_class', '' );
				$aclass = apply_filters( 'wpiw_a_class', '' );
				$imgclass = apply_filters( 'wpiw_img_class', '' );
				$template_part = apply_filters( 'wpiw_template_part', 'parts/modern-widgets.php' );

				?>
				<div class="vt_instagram_info">
				<ul class="<?php echo esc_attr( $ulclass ); ?>"><?php
				foreach( $media_array as $item ) {
					if ( locate_template( $template_part ) !== '' ) {
						include locate_template( $template_part );
					} else {
						echo '<li class="' . esc_attr( $liclass ) . '"><a href="' . esc_url( $item['link'] ) . '" target="' . esc_attr( $target ) . '"  class="' . esc_attr( $aclass ) . '"><img src="' . esc_url( $item[$size] ) . '" class="' . esc_attr( $imgclass ) . 'img-responsive"/></a></li>';
					}
				}
				?></ul>
				</div>
				<?php
			}
		}

		$linkclass = apply_filters( 'wpiw_link_class', 'clear' );
		$linkaclass = apply_filters( 'wpiw_linka_class', '' );

		switch ( substr( $username, 0, 1 ) ) {
			case '#':
				$url = '//instagram.com/explore/tags/' . str_replace( '#', '', $username );
				break;

			default:
				$url = '//instagram.com/' . str_replace( '@', '', $username );
				break;
		}

		if ( '' !== $link ) {
			?><p class="<?php echo esc_attr( $linkclass ); ?>"><a href="<?php echo trailingslashit( esc_url( $url ) ); ?>" rel="me" target="<?php echo esc_attr( $target ); ?>" class="<?php echo esc_attr( $linkaclass ); ?>"><?php echo wp_kses_post( $link ); ?></a></p><?php
		}
		echo '</div>';
		//do_action( 'wpiw_after_widget', $instance );
	
		echo $args['after_widget'];
	}

	function form( $instance ) {
		$instance = wp_parse_args( (array) $instance, array(
			'title' => __( 'Instagram', 'modern' ),
			'username' => '',
			'size' => 'large',
			'link' => __( 'Follow Me!', 'modern' ),
			'number' => 9,
			'target' => '_self',
		) );
		$title = $instance['title'];
		$username = $instance['username'];
		$number = absint( $instance['number'] );
		$size = 'thumbnail';
		$target = $instance['target'];
		$link = $instance['link'];
		?>
		<p><label for="<?php echo esc_attr( $this->get_field_id( 'title' ) ); ?>"><?php esc_html_e( 'Title', 'modern' ); ?>: <input class="widefat" id="<?php echo esc_attr( $this->get_field_id( 'title' ) ); ?>" name="<?php echo esc_attr( $this->get_field_name( 'title' ) ); ?>" type="text" value="<?php echo esc_attr( $title ); ?>" /></label></p>
		<p><label for="<?php echo esc_attr( $this->get_field_id( 'username' ) ); ?>"><?php esc_html_e( '@username or #tag', 'modern' ); ?>: <input class="widefat" id="<?php echo esc_attr( $this->get_field_id( 'username' ) ); ?>" name="<?php echo esc_attr( $this->get_field_name( 'username' ) ); ?>" type="text" value="<?php echo esc_attr( $username ); ?>" /></label></p>
		<p><label for="<?php echo esc_attr( $this->get_field_id( 'number' ) ); ?>"><?php esc_html_e( 'Number of photos', 'modern' ); ?>: <input class="widefat" id="<?php echo esc_attr( $this->get_field_id( 'number' ) ); ?>" name="<?php echo esc_attr( $this->get_field_name( 'number' ) ); ?>" type="text" value="<?php echo esc_attr( $number ); ?>" /></label></p>
		<p><label for="<?php echo esc_attr( $this->get_field_id( 'target' ) ); ?>"><?php esc_html_e( 'Open links in', 'modern' ); ?>:</label>
			<select id="<?php echo esc_attr( $this->get_field_id( 'target' ) ); ?>" name="<?php echo esc_attr( $this->get_field_name( 'target' ) ); ?>" class="widefat">
				<option value="_self" <?php selected( '_self', $target ); ?>><?php esc_html_e( 'Current window (_self)', 'modern' ); ?></option>
				<option value="_blank" <?php selected( '_blank', $target ); ?>><?php esc_html_e( 'New window (_blank)', 'modern' ); ?></option>
			</select>
		</p>
		<p><label for="<?php echo esc_attr( $this->get_field_id( 'link' ) ); ?>"><?php esc_html_e( 'Link text', 'modern' ); ?>: <input class="widefat" id="<?php echo esc_attr( $this->get_field_id( 'link' ) ); ?>" name="<?php echo esc_attr( $this->get_field_name( 'link' ) ); ?>" type="text" value="<?php echo esc_attr( $link ); ?>" /></label></p>
		<?php

	}

	function update( $new_instance, $old_instance ) {
		$instance = $old_instance;
		$instance['title'] = strip_tags( $new_instance['title'] );
		$instance['username'] = trim( strip_tags( $new_instance['username'] ) );
		$instance['number'] = ! absint( $new_instance['number'] ) ? 9 : $new_instance['number'];
		$instance['size'] = 'thumbnail';
		$instance['target'] = ( ( '_self' === $new_instance['target'] || '_blank' === $new_instance['target'] ) ? $new_instance['target'] : '_self' );
		$instance['link'] = strip_tags( $new_instance['link'] );
		return $instance;
	}
}

/**
 * Instagram Contact Information
*/
class modern_Widget_ContactInfo extends WP_Widget {

    function __construct() {
    
        parent::__construct(
              'modern_widget_contactus', // Base ID of your widget
               esc_html__('Contact Information', 'modern'), // Widget name will appear in UI
               array( 'description' => __( 'Shows Address, Emails and phone number', 'modern' ), ) // Widget description
             );
    
    }

    public function widget( $args, $instance ) {
	    $title = isset($instance['title']) ? $instance['title'] : '';
	    $address = isset($instance['address']) ? $instance['address'] : '';
	    $website = isset($instance['website']) ? $instance['website'] : '';
	    $website_link = isset($instance['website_link']) ? $instance['website_link'] : '';
	    $email = isset($instance['email']) ? $instance['email'] : '';
	    $phone = isset($instance['phone']) ? $instance['phone'] : '';
		
        echo __($args['before_widget']); ?>
	   <div class="widget_contact">
			<?php echo !empty($title) ? '<h2 class="widget-title"><span>'.esc_html($title).'</span></h2>' : ''; ?>
			<div class="modern_contact_us">
				<ul>
					<?php if( !empty($address) ){ ?>
						<li>
							<span class="fas fa-map-marker-alt"></span>
							<p><span><?php esc_html_e( 'Address:','modern'); ?></span><?php esc_html_e($address); ?></p>
						</li>
					<?php } ?>
					<?php if( !empty($website) ){ ?>
						<li>
							<span class="fas fa-globe"></span>
							<a href="<?php echo esc_url($website_link); ?>"><span><?php esc_html_e( 'Website:','modern'); ?></span><?php esc_html_e($website); ?></a>
						</li>
					<?php } ?>
					<?php if( !empty($email) ){ ?>
						<li>
							<span class="fas fa-envelope"></span>
							<p><span><?php esc_html_e( 'Email:','modern'); ?></span><?php esc_html_e($email); ?></p>
						</li>
					<?php } ?>
					<?php if( !empty($phone) ){ ?>
						<li>
							<span class="fas fa-phone-alt"></span>
							<p><span><?php esc_html_e( 'Phone:','modern'); ?></span><?php esc_html_e($phone); ?></p>
						</li>
					<?php } ?>
				</ul>
			</div>
		</div>
    <?php
    echo __($args['after_widget']);
    
    }

    public function form( $instance ) {
        $title = isset($instance['title']) ? $instance['title'] : '';
	    $address = isset($instance['address']) ? $instance['address'] : '';
	    $website = isset($instance['website']) ? $instance['website'] : '';
	    $website_link = isset($instance['website_link']) ? $instance['website_link'] : '';
	    $email = isset($instance['email']) ? $instance['email'] : '';
	    $phone = isset($instance['phone']) ? $instance['phone'] : '';
    ?>
   
    <p>
        <label for="<?php echo esc_attr($this->get_field_id( 'title' )); ?>">
    	<?php esc_html_e( 'Title:','modern'); ?></label> 
    
        <input class="widefat" id="<?php echo esc_attr($this->get_field_id( 'title' )); ?>" name="<?php echo esc_attr($this->get_field_name( 'title' )); ?>" type="text" value="<?php echo esc_attr( $title ); ?>" />
    </p>
    
    <p>
        <label for="<?php echo esc_attr($this->get_field_id( 'address' )); ?>">
    	<?php esc_html_e( 'Address:','modern'); ?></label> 
    
        <input class="widefat" id="<?php echo esc_attr($this->get_field_id( 'address' )); ?>" name="<?php echo esc_attr($this->get_field_name( 'address' )); ?>" type="text" value="<?php echo esc_attr( $address ); ?>"  />
    
        <label for="<?php echo esc_attr($this->get_field_id( 'website' )); ?>">
    	<?php esc_html_e( 'Website link Text:','modern'); ?></label> 
    
        <input class="widefat" id="<?php echo esc_attr($this->get_field_id( 'website' )); ?>" name="<?php echo esc_attr($this->get_field_name( 'website' )); ?>" type="text" value="<?php echo esc_attr( $website ); ?>" />
        
        <label for="<?php echo esc_attr($this->get_field_id( 'website_link' )); ?>">
    	<?php esc_html_e( 'Website Link:','modern'); ?></label> 
    
        <input class="widefat" id="<?php echo esc_attr($this->get_field_id( 'website_link' )); ?>" name="<?php echo esc_attr($this->get_field_name( 'website_link' )); ?>" type="text" value="<?php echo esc_attr( $website_link ); ?>" />
        
        <label for="<?php echo esc_attr($this->get_field_id( 'email' )); ?>">
    	<?php esc_html_e( 'Email:','modern'); ?></label> 
    
        <input class="widefat" id="<?php echo esc_attr($this->get_field_id( 'email' )); ?>" name="<?php echo esc_attr($this->get_field_name( 'email' )); ?>" type="text" value="<?php echo esc_attr( $email ); ?>" />
        
        <label for="<?php echo esc_attr($this->get_field_id( 'phone' )); ?>">
    	<?php esc_html_e( 'Phone:','modern'); ?></label> 
    
        <input class="widefat" id="<?php echo esc_attr($this->get_field_id( 'phone' )); ?>" name="<?php echo esc_attr($this->get_field_name( 'phone' )); ?>" type="text" value="<?php echo esc_attr( $phone ); ?>" />
    </p>
    <?php
    }

    public function update( $new_instance, $old_instance ) {
    
        $instance = array();
        $instance['title'] = ( ! empty( $new_instance['title'] ) ) ? strip_tags( $new_instance['title'] ) : '';
        $instance['address'] = ( ! empty( $new_instance['address'] ) ) ? strip_tags( $new_instance['address'] ) : '';
        $instance['website'] = ( ! empty( $new_instance['website'] ) ) ? strip_tags( $new_instance['website'] ) : '';
        $instance['website_link'] = ( ! empty( $new_instance['website_link'] ) ) ? strip_tags( $new_instance['website_link'] ) : '';
        $instance['email'] = ( ! empty( $new_instance['email'] ) ) ? strip_tags( $new_instance['email'] ) : '';
        $instance['phone'] = ( ! empty( $new_instance['phone'] ) ) ? strip_tags( $new_instance['phone'] ) : '';
        return $instance;
    }

} 

/**
 * Twitter Feed
*/
class modern_Twitter_Feed extends WP_Widget {
	function __construct() {
		parent::__construct(
			'Twitter_feed', // Base ID
			__('Twitter Feed', 'modern'), // Name
			array( 'description' => __( 'Twitter Feed Widget', 'modern' ), ) // Args 
		);
	} 
	public function widget( $args, $instance ) {
	
		$title = !empty($instance[ 'title' ]) ? $instance[ 'title' ] : '';
		$key = !empty($instance[ 'consumer_key' ]) ? $instance[ 'consumer_key' ] : '';
		$secret = !empty($instance[ 'consumer_secret' ]) ? $instance[ 'consumer_secret' ] : '';
		$access_token = !empty($instance[ 'oauth_access_token' ]) ? $instance[ 'oauth_access_token' ] : '';
		$access_token_secret = !empty($instance[ 'oauth_access_token_secret' ]) ? $instance[ 'oauth_access_token_secret' ] : '';
		$count = !empty($instance[ 'count_feed' ]) ? $instance[ 'count_feed' ] : 2;;
		$screen_name = isset($instance[ 'screen_name' ]) ? $instance[ 'screen_name' ] : '';	
		
		require_once('twitter/TwitterAPIExchange.php');
		/** Set access tokens here - see: https://dev.twitter.com/apps/ **/
		if(!empty($instance['oauth_access_token']) && !empty($instance['oauth_access_token_secret']) && !empty($instance['consumer_key']) && !empty($instance['consumer_secret']) ){
			$settings = array(
				'oauth_access_token' => esc_attr($access_token),
				'oauth_access_token_secret' => esc_attr($access_token_secret),
				'consumer_key' => esc_attr($key),
				'consumer_secret' => esc_attr($secret)
			);
			$url = 'https://api.twitter.com/1.1/statuses/user_timeline.json';
			$getfield = '?screen_name='.$screen_name.'&count='.$count.'&skip_status=1';
			$requestMethod = 'GET';
			$twitter = new TwitterAPIExchange($settings);
			$twisss= $twitter->setGetfield($getfield)->buildOauth($url, $requestMethod)->performRequest(); 
			$myarr=json_decode($twisss);
			echo __($args['before_widget']);
			?>
			
		       <div class="widget_twitter_feed">
					<?php echo !empty($title) ? '<h2 class="widget-title"><span>'.esc_html($title).'</span></h2>' : ''; ?>
					<div class="twitter_feeds">
						<?php
						if(empty($myarr)){
							echo '<p>'.__('There is problem for getting data. Please check the keys you entered correct. Thankyou','modern').'</p>';
						}
						elseif(!empty($myarr->errors))
						{
							echo $myarr->errors[0]->message;
						}
						else{
							echo '<ul>';
							for($i=0;$i<$count;$i++)
							{
								echo '<li><span class="fa fa-twitter"></span>
										<h6><a href="">'.esc_html($myarr[$i]->text).'</a></h6>
									</li>';
							}
							echo '</ul>'; 
							}
					}else{
						echo '<p>'.__('You have not created the twitter app , Please create the twitter app for your site. Thankyou','modern').'</p>';
					}
					?>
				</div>
			</div>
    		<?php
    		echo __($args['after_widget']);
	}
	
	public function form( $instance ) {
		if ( isset( $instance[ 'title' ] ) ) {
			$title = $instance[ 'title' ];
			$key = $instance[ 'consumer_key' ];
			$secret = $instance[ 'consumer_secret' ];
			$access_token = $instance[ 'oauth_access_token' ];
			$access_token_secret = $instance[ 'oauth_access_token_secret' ];
			$count = $instance[ 'count_feed' ];
			$screen_name = $instance[ 'screen_name' ];
		}
		else {
			$title = '';
			$key = '';
			$secret = '';
			$access_token = '';
			$access_token_secret = '';
			$count = 2;
			$screen_name = 'modern';
		}
		?>
		<p>
		<label for="<?php echo $this->get_field_id( 'title' ); ?>"><?php echo __('Title:','modern'); ?></label> 
		<input class="widefat" id="<?php echo $this->get_field_id( 'title' ); ?>" name="<?php echo $this->get_field_name( 'title' ); ?>" type="text" value="<?php if(isset($title)) echo esc_attr( $title ); ?>">
		</p>
		<p>
		<label for="<?php echo $this->get_field_id( 'count_feed' ); ?>"><?php echo __('Show No Of Feed:','modern'); ?></label> 
		<input class="widefat" id="<?php echo $this->get_field_id( 'count_feed' ); ?>" name="<?php echo $this->get_field_name( 'count_feed' ); ?>" type="text" value="<?php if(isset($count)) echo esc_attr( $count ); ?>">
		</p>
		<p>
		<label for="<?php echo $this->get_field_id( 'screen_name' ); ?>"><?php echo __('Screen Name:','modern'); ?></label> 
		<input class="widefat" id="<?php echo $this->get_field_id( 'screen_name' ); ?>" name="<?php echo $this->get_field_name( 'screen_name' ); ?>" type="text" value="<?php if(isset($screen_name)) echo esc_attr( $screen_name ); ?>">
		</p>
		<p>
		<label for="<?php echo $this->get_field_id( 'consumer_key' ); ?>"><?php echo __('Consumer Key:','modern'); ?></label> 
		<input class="widefat" id="<?php echo $this->get_field_id( 'consumer_key' ); ?>" name="<?php echo $this->get_field_name( 'consumer_key' ); ?>" type="text" value="<?php if(isset($key)) echo esc_attr( $key ); ?>">
		</p>
		<p>
		<label for="<?php echo $this->get_field_id( 'consumer_secret' ); ?>"><?php echo __('Consumer Secret:','modern'); ?></label> 
		<input class="widefat" id="<?php echo $this->get_field_id( 'consumer_secret' ); ?>" name="<?php echo $this->get_field_name( 'consumer_secret' ); ?>" type="text" value="<?php if(isset($secret)) echo esc_attr( $secret ); ?>">
		</p>
		<p>
		<label for="<?php echo $this->get_field_id( 'oauth_access_token' ); ?>"><?php echo __('Access Token:','modern'); ?></label> 
		<input class="widefat" id="<?php echo $this->get_field_id( 'oauth_access_token' ); ?>" name="<?php echo $this->get_field_name( 'oauth_access_token' ); ?>" type="text" value="<?php if(isset($access_token)) echo esc_attr( $access_token ); ?>">
		</p>
		<p>
		<label for="<?php echo $this->get_field_id( 'oauth_access_token_secret' ); ?>"><?php echo __('Access Token Secret:','modern'); ?></label> 
		<input class="widefat" id="<?php echo $this->get_field_id( 'oauth_access_token_secret' ); ?>" name="<?php echo $this->get_field_name( 'oauth_access_token_secret' ); ?>" type="text" value="<?php if(isset($access_token_secret)) echo esc_attr( $access_token_secret ); ?>">
		</p> 
		  <?php 
	}
	public function update( $new_instance, $old_instance ) {
		$instance = array();
		$instance['title'] = ( ! empty( $new_instance['title'] ) ) ? strip_tags( $new_instance['title'] ) : '';
		$instance['consumer_key'] = ( ! empty( $new_instance['consumer_key'] ) ) ? strip_tags( $new_instance['consumer_key'] ) : '';
		$instance['consumer_secret'] = ( ! empty( $new_instance['consumer_secret'] ) ) ? strip_tags( $new_instance['consumer_secret'] ) : '';
		$instance['oauth_access_token'] = ( ! empty( $new_instance['oauth_access_token'] ) ) ? strip_tags( $new_instance['oauth_access_token'] ) : '';
		$instance['oauth_access_token_secret'] = ( ! empty( $new_instance['oauth_access_token_secret'] ) ) ? strip_tags( $new_instance['oauth_access_token_secret'] ) : '';
		$instance['count_feed'] = ( ! empty( $new_instance['count_feed'] ) ) ? strip_tags( $new_instance['count_feed'] ) : '';
		$instance['screen_name'] = ( ! empty( $new_instance['screen_name'] ) ) ? strip_tags( $new_instance['screen_name'] ) : '';
		return $instance;
	}
}

/**
 * Get Followers
*/
class modern_Widget_Followers extends WP_Widget {

    function __construct() {
    
        parent::__construct(
              'modern_Widget_Followers', // Base ID of your widget
               esc_html__('Get Followers', 'modern'), // Widget name will appear in UI
               array( 'description' => __( 'Get followers from social sites.', 'modern' ), ) // Widget description
             );
    
    }

    public function widget( $args, $instance ) {
	    $title = isset($instance['title']) ? $instance['title'] : '';
	    $widget_text = isset($instance['widget_text']) ? $instance['widget_text'] : '';
	    $facebook_link = isset($instance['facebook_link']) ? $instance['facebook_link'] : '';
        $twitter_link = isset($instance['twitter_link']) ? $instance['twitter_link'] : '';
        $youtube_link = isset($instance['youtube_link']) ? $instance['youtube_link'] : '';
        $instagram_link = isset($instance['instagram_link']) ? $instance['instagram_link'] : '';
        $pinterest_link = isset($instance['pinterest_link']) ? $instance['pinterest_link'] : '';
        $rss_link = isset($instance['rss_link']) ? $instance['rss_link'] : '';
       
        echo __($args['before_widget']);
    ?>
	<div class="widget_follow">
		<?php echo !empty($title) ? '<h2 class="widget-title"><span>'.esc_html($title).'</span></h2>' : ''; ?>
		<div class="modern_follow_us">
			<p><?php esc_html_e($widget_text); ?></p> 
			<ul>
				<?php if(!empty($facebook_link)): ?>
				<li>
					<a href="<?php echo esc_url($facebook_link); ?>" class="facebook"><i class="fa fa-facebook"></i></a>
				</li>
				<?php endif;
				if(!empty($twitter_link)): ?>
				<li>
					<a href="<?php echo esc_url($twitter_link); ?>" class="twitter"><i class="fa fa-twitter"></i></a>
				</li>
				<?php endif;
				if(!empty($youtube_link)): ?>
				<li>
					<a href="<?php echo esc_url($youtube_link); ?>" class="youtube"><i class="fa fa-youtube-play"></i></a>
				</li>
				<?php endif;
				if(!empty($instagram_link)): ?>
				<li>
					<a href="<?php echo esc_url($instagram_link); ?>" class="instagram"><i class="fa fa-instagram"></i></a>
				</li>
				<?php endif;
				if(!empty($pinterest_link)): ?>
				<li>
					<a href="<?php echo esc_url($pinterest_link); ?>" class="pinterest"><i class="fa fa-pinterest"></i></a>
				</li>
				<?php endif;
				if(!empty($rss_link)): ?>
				<li>
					<a href="<?php echo esc_url($rss_link); ?>" class="rss"><i class="fa fa-rss"></i></a>
				</li>
				<?php endif; ?>
			</ul>
		</div>
	</div>
    <?php
    echo __($args['after_widget']);
    
    }

    public function form( $instance ) {
        $title = isset($instance['title']) ? $instance['title'] : '';
        $widget_text = isset($instance['widget_text']) ? $instance['widget_text'] : '';
        $facebook_link = isset($instance['facebook_link']) ? $instance['facebook_link'] : '';
        $twitter_link = isset($instance['twitter_link']) ? $instance['twitter_link'] : '';
        $youtube_link = isset($instance['youtube_link']) ? $instance['youtube_link'] : '';
        $instagram_link = isset($instance['instagram_link']) ? $instance['instagram_link'] : '';
        $pinterest_link = isset($instance['pinterest_link']) ? $instance['pinterest_link'] : '';
        $rss_link = isset($instance['rss_link']) ? $instance['rss_link'] : '';
    ?>   
    <p>
        <label for="<?php echo esc_attr($this->get_field_id( 'title' )); ?>">
    	<?php esc_html_e( 'Title:','modern'); ?></label> 
    
        <input class="widefat" id="<?php echo esc_attr($this->get_field_id( 'title' )); ?>" name="<?php echo esc_attr($this->get_field_name( 'title' )); ?>" type="text" value="<?php echo esc_attr( $title ); ?>" />
    </p>
    
    <p>
        <label for="<?php echo esc_attr($this->get_field_id( 'widget_text' )); ?>">
    	<?php esc_html_e( 'Text:','modern'); ?></label> 
    
        <input class="widefat" id="<?php echo esc_attr($this->get_field_id( 'widget_text' )); ?>" name="<?php echo esc_attr($this->get_field_name( 'widget_text' )); ?>" type="text" value="<?php echo esc_attr( $widget_text ); ?>" />
    </p>
    
    <p>
        <label for="<?php echo esc_attr($this->get_field_id( 'facebook_link' )); ?>">
    	<?php esc_html_e( 'Facebook:','modern'); ?></label> 
    
        <input class="widefat" id="<?php echo esc_attr($this->get_field_id( 'facebook_link' )); ?>" name="<?php echo esc_attr($this->get_field_name( 'facebook_link' )); ?>" type="text" value="<?php echo esc_attr( $facebook_link ); ?>" />
        
        <label for="<?php echo esc_attr($this->get_field_id( 'twitter_link' )); ?>">
    	<?php esc_html_e( 'Twitter:','modern'); ?></label> 
    
        <input class="widefat" id="<?php echo esc_attr($this->get_field_id( 'twitter_link' )); ?>" name="<?php echo esc_attr($this->get_field_name( 'twitter_link' )); ?>" type="text" value="<?php echo esc_attr( $twitter_link ); ?>" />
        
        <label for="<?php echo esc_attr($this->get_field_id( 'youtube_link' )); ?>">
    	<?php esc_html_e( 'Youtube:','modern'); ?></label> 
    
        <input class="widefat" id="<?php echo esc_attr($this->get_field_id( 'youtube_link' )); ?>" name="<?php echo esc_attr($this->get_field_name( 'youtube_link' )); ?>" type="text" value="<?php echo esc_attr( $youtube_link ); ?>" />
        
        <label for="<?php echo esc_attr($this->get_field_id( 'instagram_link' )); ?>">
    	<?php esc_html_e( 'Instagram:','modern'); ?></label> 
    
        <input class="widefat" id="<?php echo esc_attr($this->get_field_id( 'instagram_link' )); ?>" name="<?php echo esc_attr($this->get_field_name( 'instagram_link' )); ?>" type="text" value="<?php echo esc_attr( $instagram_link ); ?>" />
        
        <label for="<?php echo esc_attr($this->get_field_id( 'pinterest_link' )); ?>">
    	<?php esc_html_e( 'Pinterest:','modern'); ?></label> 
    
        <input class="widefat" id="<?php echo esc_attr($this->get_field_id( 'pinterest_link' )); ?>" name="<?php echo esc_attr($this->get_field_name( 'pinterest_link' )); ?>" type="text" value="<?php echo esc_attr( $pinterest_link ); ?>" />
        
        <label for="<?php echo esc_attr($this->get_field_id( 'rss_link' )); ?>">
    	<?php esc_html_e( 'RSS:','modern'); ?></label> 
    
        <input class="widefat" id="<?php echo esc_attr($this->get_field_id( 'rss_link' )); ?>" name="<?php echo esc_attr($this->get_field_name( 'rss_link' )); ?>" type="text" value="<?php echo esc_attr( $rss_link ); ?>" />
        
    </p>
    
    <?php 
    }

    public function update( $new_instance, $old_instance ) {
    
        $instance = array();
        $instance['title'] = ( ! empty( $new_instance['title'] ) ) ? strip_tags( $new_instance['title'] ) : '';
        $instance['widget_text'] = ( ! empty( $new_instance['widget_text'] ) ) ? strip_tags( $new_instance['widget_text'] ) : '';
        
        $instance['facebook_link'] = ( ! empty( $new_instance['facebook_link'] ) ) ? strip_tags( $new_instance['facebook_link'] ) : '';
        $instance['twitter_link'] = ( ! empty( $new_instance['twitter_link'] ) ) ? strip_tags( $new_instance['twitter_link'] ) : '';
        $instance['youtube_link'] = ( ! empty( $new_instance['youtube_link'] ) ) ? strip_tags( $new_instance['youtube_link'] ) : '';
        $instance['instagram_link'] = ( ! empty( $new_instance['instagram_link'] ) ) ? strip_tags( $new_instance['instagram_link'] ) : '';
        $instance['pinterest_link'] = ( ! empty( $new_instance['pinterest_link'] ) ) ? strip_tags( $new_instance['pinterest_link'] ) : '';
        $instance['rss_link'] = ( ! empty( $new_instance['rss_link'] ) ) ? strip_tags( $new_instance['rss_link'] ) : '';
    
        return $instance;
    
	}
}

/**
 * Custom Menu
*/
class modern_Widget_custom_menu extends WP_Widget {

    function __construct() {
    
        parent::__construct(
              'modern_Widget_custom_menu', // Base ID of your widget
               esc_html__('Custom Menu', 'modern'), // Widget name will appear in UI
               array( 'description' => __( 'Custom Menu WIdget.', 'modern' ), ) // Widget description
             );
    
    }

    public function widget( $args, $instance ) {
	    $title = isset($instance['title']) ? $instance['title'] : '';
	    $menuID = isset($instance['menuID']) ? $instance['menuID'] : '';
       
        echo __($args['before_widget']);
		
		$params = array( 'menu' => $menuID, 'container' => 'div', 'container_class' => 'modern_nav','depth' => 4, 'menu_class' => 'modern-menu' );
		//Mega Menu Enable
			$locations = get_nav_menu_locations();
			if( isset($locations['modern_mega_menu']) ){
				$menu = get_term( $locations[ 'modern_mega_menu' ], 'nav_menu' );
				$items = wp_get_nav_menu_items( $menu->name );
				if(!empty($items)){
					$params['theme_location'] = 'modern_mega_menu';
					$params['walker'] = new modern_Mega_Menu();
					$params['menu_class'] = 'modern-mega-menu';
				}					
			}
		wp_nav_menu( $args );
		
    echo __($args['after_widget']);
    
    }

    public function form( $instance ) {
        $title = isset($instance['title']) ? $instance['title'] : '';
        $menuID = isset($instance['menuID']) ? $instance['menuID'] : '';
		
		$menus = get_terms('nav_menu');
		$menuName = array( "0" => "Select" );
		
    ?>   
    <p>
        <label for="<?php echo esc_attr($this->get_field_id( 'title' )); ?>">
    	<?php esc_html_e( 'Title:','modern'); ?></label> 
    
        <input class="widefat" id="<?php echo esc_attr($this->get_field_id( 'title' )); ?>" name="<?php echo esc_attr($this->get_field_name( 'title' )); ?>" type="text" value="<?php echo esc_attr( $title ); ?>" />
    </p>
    
    <p>
        <label for="<?php echo esc_attr($this->get_field_id( 'menuID' )); ?>">
    	<?php esc_html_e( 'Select Menu:','modern'); ?></label> 
		<select id="<?php echo esc_attr( $this->get_field_id( 'menuID' ) ); ?>" name="<?php echo esc_attr( $this->get_field_name( 'menuID' ) ); ?>" class="widefat">
		<?php
			foreach($menus as $menu){
			 // $menuName[$menu->term_id] = $menu->name;
			  $selected = $menuID == $menu->term_id ? 'selected': '';
			  echo '<option value="'.$menu->term_id.'" '.$selected.'>'.$menu->name.'</option>';
			}
		?>
		</select>
    </p>
	
    <?php 
    }

    public function update( $new_instance, $old_instance ) {
    
        $instance = array();
        $instance['title'] = ( ! empty( $new_instance['title'] ) ) ? strip_tags( $new_instance['title'] ) : '';
        $instance['menuID'] = ( ! empty( $new_instance['menuID'] ) ) ? strip_tags( $new_instance['menuID'] ) : '';
        return $instance;
    
	}
}