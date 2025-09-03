<?php
/**
 * Template part for displaying posts
 *
 * @link https://developer.wordpress.org/themes/basics/template-hierarchy/
 *
 * @package modern
 */

$modern_local = modern_local_var();
$post = modern_global_post_var();
$modern_redux = modern_global_redux();

extract($modern_redux);
$metas = array();
$metas['date']    = !empty($post_date) && $post_date == true ? 'date' : '';
$metas['author']  = !empty($post_author) && $post_author == true ? 'author' : '';

$metas['cats']    = !empty($post_cats) && $post_cats == true ? 'cats' : '';
$metas['social']  = !empty($social_share) && $social_share == true ? 'social' : '';
$metas['social_style']  = $social_style;
$style = isset($post_style) ? $post_style : '';
?>
<div id="post-<?php the_ID(); ?>" <?php post_class('modern_blog'); ?>>
<div class="modern_blog_wrapper">
<?php $modern_local->modern_set_feature_image($post->ID, array('divcls'=>'modern_blog_image','imgcls'=>''), 'modern_postimage', array()); ?>
	
	<div class="modern_blog_detail">
	<?php
		if ( is_sticky() && is_home() && ! is_paged() ) {
			printf( '<span class="sticky-post">%s</span>', _x( 'Featured', 'post', 'modern' ) );
		}
		if(has_post_thumbnail() && $style != 'modern_single_dark' && $author_img == true){
			$modern_local->modern_post_author_image($post->post_author);
		}
		
		$style == 'modern_single_dark' && $author_img == true ? $modern_local->modern_post_author_image($post->post_author) : '';
		?>
		
		<div class="modern_blog_meta">
			<?php if( $style == 'modern_single_default' ){
					if(is_archive()){
						$metas['date']    = true;
						$metas['author']  = true;
					}
					if ( 'post' === get_post_type() ) : $modern_local->modern_post_meta($post->ID, $metas); endif;
			 }else{
				$post_author  = !empty($post_author) && $post_author == false ? false : true;
				$post_date    = !empty($post_date) && $post_date == false ? false : true;
				 $user_info = get_userdata($post->post_author);
				 $fname = !empty($user_info->first_name) ? $user_info->first_name : $user_info->user_login;
				 $lname = $user_info->last_name;
				 $author = get_author_posts_url($post->post_author);
				 echo '<ul>';
				 
				 if($post_author == true){
					 echo '<li class="meta_user_name"><i class="fa fa-user"></i><a href="'.esc_url($author).'">'.esc_html__('By','modern').' - '.esc_html($fname).' '.esc_html($lname).'</a></li>';
				 }
				 if($post_date == true){
					echo '<li class="meta_date"><i class="fa fa-calendar"></i>'.get_the_date().'</li>';
				 }
				 echo '</ul>';
			 }
			 ?>
		</div>
		<div class="entry-content">
			<?php
			if ( is_front_page() && is_home() ) {
			  the_content();
			} elseif ( is_home() || is_archive() ) {
			  the_excerpt();
			} else{
				the_content( sprintf(
					wp_kses(
						/* translators: %s: Name of current post. Only visible to screen readers */
						__( 'Continue reading<span class="screen-reader-text"> "%s"</span>', 'modern' ),
						array(
							'span' => array(
								'class' => array(),
							),
						)
					),
					get_the_title()
				) );
			}
			
			wp_link_pages( array(
				'before' => '<div class="page-links">' . esc_html__( 'Pages:', 'modern' ),
				'after'  => '</div>',
			) );
			?>
		</div><!-- .entry-content -->
		<div class="containers">
		    <div class="rows">
		        <div class="cols">
		            <div class="blog-related-post">
		                <h2>Читайте далее</h2>
		            </div>
		            <div class="related-post__slide">
		                <?php echo do_shortcode( '[recent_blog_posts]' ); ?>
		            </div>
		        </div>
		    </div>
		</div>
		<div class="contact-container-all blog-contact-container">
        	<div class="row">
        		<div class="col-md-6 col-sm-12">
        			<div class="help-block">
        				<div class="back-question">У вас остались вопросы?</div>
        					<p>Закажите консультацию и мы будем рады ответить на все ваши вопросы!</p>
        					<div class="back-link">
        						<a href="tel:77477777777"><i class="fa fa-phone" aria-hidden="true"></i> +7 (747) 777-77-77</a>
        						<a href="mailto:info@dtu.kz"><i class="fa fa-envelope" aria-hidden="true"></i> info@dtu.kz</a>
        					</div>
        				</div>
        			</div>
        		<div class="col-md-6 col-sm-12">
        			<div class="contact-form help-block__form">
        				<?php echo do_shortcode( '[contact-form-7 id="101454" title="Форма - вопрос"]' ); ?>
        			</div>
        		</div>
        	</div>
        </div>
		<?php if(is_archive()){ ?>
		<a href="<?php echo esc_url( get_permalink() ); ?>" class="modern_btn"><?php echo esc_html__("Read More","modern");?></a>
		<?php } ?>
		<footer class="entry-footer">
			<?php modern_entry_footer(); ?>
		</footer><!-- .entry-footer -->
		<?php $modern_local->modern_social_sharing($post->ID); //Get Sharing Buttons  ?>
	</div>
	</div>
	<?php $about_author == true ? $modern_local->modern_about_post_author($post->post_author) : ''; ?>
	<?php $realted_post == true ? $modern_local->modern_related_post_slider($post->ID) : ''; ?>
		
</div><!-- #post-<?php the_ID(); ?> -->