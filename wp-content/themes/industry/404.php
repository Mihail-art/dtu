<?php
/**
 * The template for displaying 404 pages (not found)
 *
 * @link https://codex.wordpress.org/Creating_an_Error_404_Page
 *
 * @package modern
 */

get_header();
$modern_redux = modern_global_redux();
extract( $modern_redux );
?>
	<div class="modern_error_wrapper">
		<div class="container-fluid">
			<div class="row">
				<div class="col-lg-6 col-md-6 col-sm-12 col-12">
					<div class="blog_error_data">
						<h1><?php esc_html_e('Error','modern');?></h1>
						<p class="errors">404</p>
						<h3><?php esc_html_e("Ой!! Страница не найдена !","modern")?></h3>
						<p class="errors-text">Давайте посмотрим расписание</p>
						<div class="errors-btn">
						    <a href="<?php echo esc_url(home_url())?>" class="modern_btn"><?php esc_html_e('На главную','modern');?></a>
						    <a href="<?php echo esc_url(home_url())?>/course-schedule/" class="modern_btn"><?php esc_html_e('Расписание','modern');?></a>
						</div>

					</div>
				</div>
				<div class="col-lg-6 col-md-6 col-sm-12 col-12">
					<div class="blog_error_img">
						<img src="<?php echo get_template_directory_uri() . '/assets/images/error-404-page-3100479-2583000.webp';?>" class="img-fluid" alt="<?php esc_attr__('modern_404','modern');?>">
					</div>
				</div>
			</div>
		</div>
	</div>

<?php get_footer(); ?>
