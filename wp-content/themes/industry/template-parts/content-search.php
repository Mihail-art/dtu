<?php
/**
 * Template part for displaying results in search pages
 *
 * @link https://developer.wordpress.org/themes/basics/template-hierarchy/
 *
 * @package modern
 */

$modern_local = modern_local_var();
$post = modern_global_post_var();

$metas['date']    = true;
$metas['author']  = true;
?>
<div id="post-<?php the_ID(); ?>" <?php post_class('modern_blog'); ?>>
	<div class="modern_blog_wrapper">
	<?php $modern_local->modern_set_feature_image($post->ID, array('divcls'=>'modern_blog_image','imgcls'=>''), 'modern_postimage', array()); ?>
		<div class="modern_blog_detail">	
			<?php the_title( '<h3 class="entry-title"><a href="' . esc_url( get_permalink() ) . '" rel="'.esc_attr__('bookmark','modern').'">', '</a></h3>' );	?>
			<div class="modern_blog_meta">
				<?php if ( 'post' === get_post_type() ) : $modern_local->modern_post_meta($post->ID, $metas); endif; ?>
			</div>
			<div class="entry-content">
				<?php the_excerpt(); ?>
			</div><!-- .entry-content -->
			
			<?php if ( !is_singular() ){ ?>
				<a href="<?php echo esc_url( get_permalink() ); ?>" class="modern_btn"><?php echo esc_html__("Read More","modern");?></a>
			<?php } ?>
			
			<footer class="entry-footer">
				<?php modern_entry_footer(); ?>
			</footer><!-- .entry-footer -->
			
		</div>
	</div>
	
</div><!-- #post-<?php the_ID(); ?> -->
