<?php

/**
 * Template for displaying content of archive courses page.
 * This template can be overridden by copying it to yourtheme/learnpress/archive-course.php
 * @author  ThimPress and ya
 * @package LearnPress/Templates
 * @version 4.0.0
 * Template Name: shedule courses
 */

defined('ABSPATH') || exit;
wp_enqueue_script('lp-courses');
wp_enqueue_style('learnpress');

/**
 * @since 4.0.0
 *
 * @see LP_Template_General::template_header()
 */
if (!wp_is_block_theme()) {
	do_action('learn-press/template-header');
}

/**
 * LP Hook
 */
do_action('learn-press/before-main-content');

$page_title = learn_press_page_title(false);
?>
<div class="container">
    <div class="lp-content-area">
	<?php if ($page_title) : ?>

	<?php endif; ?>




	<?php
	/**
	 * LP Hook
	 */
	do_action('learn-press/before-courses-loop');
	?>
	<div class="courses-wrap">
        
		<!-- тут код фильтра -->
		<div class="containers">
			<div class="row">
				<div class="col-md-3">
					<div class="courses-filter sticky">
						<?php get_template_part('template-parts/filter-courses', null, ['type' => 'catalog']); ?>
						
					</div>
				</div>
				<div class="col-md-9">
				    <div class="desctop-filteer">
				        <div class="h6 filter-h6">Фильтр <i class="fa fa-filter"></i></div>
				        <div class="lp-courses-bar <?php echo esc_attr( $active ); ?>">
                    	<form class="search-courses" method="get" action="<?php echo esc_url_raw( learn_press_get_page_link( 'courses' ) ); ?>">
                    		<input type="hidden" name="post_type" value="<?php echo esc_attr( LP_COURSE_CPT ); ?>">
                    		<input type="hidden" name="taxonomy" value="<?php echo esc_attr( get_queried_object()->taxonomy ?? $_GET['taxonomy'] ?? '' ); ?>">
                    		<input type="hidden" name="term_id" value="<?php echo esc_attr( get_queried_object()->term_id ?? $_GET['term_id'] ?? '' ); ?>">
                    		<input type="hidden" name="term" value="<?php echo esc_attr( get_queried_object()->slug ?? $_GET['term'] ?? '' ); ?>">
                    		<input type="text" placeholder="<?php esc_attr_e( 'Search courses...', 'learnpress' ); ?>" name="c_search" value="<?php echo esc_attr( $s ); ?>">
                    		<button type="submit"><img src="/wp-content/uploads/2023/10/search.svg" alt="search"></button>
                    	</form>
                    	<div class="lp-courses-sort">
                    	    <p>Сортировать по</p>
                    	    <div class="select-wrapper">
                    	        <form action="#">
                                    <select name="sort" class="select js-example-basic-single" name="state" id="sort">
                                        <option value="default">Выберите...</option>
                                        <option value="course_category" <?php if(isset($_GET['order_by']) && $_GET['order_by'] == 'course_category') echo 'selected'; ?>>Направлению</option>
                                        <option value="post_title" <?php if(isset($_GET['order_by']) && $_GET['order_by'] == 'post_title') echo 'selected'; ?>>Название</option>
										<option value="start_date" <?php if(isset($_GET['order_by']) && $_GET['order_by'] == 'start_date') echo 'selected'; ?>>Дата старта</option>  
                                    </select>
                                </form>
                    	    </div>
                    	    <script>
                    	        
                    	    </script>
                    	</div>
                    </div>
				    </div>
				    
					<?php
					session_start();
					$_SESSION["is_shedule"]= 1;
					LearnPress::instance()->template('course')->begin_courses_loop();
					if (LP_Settings_Courses::is_ajax_load_courses() && !LP_Settings_Courses::is_no_load_ajax_first_courses()) {
						echo '<div class="lp-archive-course-skeleton" style="width:100%">';
						
						echo lp_skeleton_animation_html(10, 'random', 'height:20px', 'width:100%');
						echo '</div>';
						if($_SESSION['is_shedule'] && $_REQUEST['order_by'] == 'start_date'){?>
							<script>
							jQuery(document).ready(function(){
								setTimeout(function(){
									jQuery(".learn-press-courses").append(function() {
										return jQuery(this).children().sort(function(a, b) {
										return jQuery(a).attr("attr-data-date") - jQuery(b).attr("attr-data-date");
										});
									}); } , 1000);

								jQuery(document).find('#sort').change(function(){
									if(jQuery('#sort').find('option:selected').val() == 'start_date'){
											setTimeout(function(){
									jQuery(".learn-press-courses").append(function() {
										return jQuery(this).children().sort(function(a, b) {
										return jQuery(a).attr("attr-data-date") - jQuery(b).attr("attr-data-date");
										});
									}); } , 1000);
								}
								});
							});
							</script>
						<?php } 
					} else {
						if (have_posts()) {?>

							
							<?php
							while (have_posts()) :
								the_post();
								?>
					
		<?php						
							endwhile;?>
							<?php
						} else {
							LearnPress::instance()->template('course')->no_courses_found();
						}

						if (LP_Settings_Courses::is_ajax_load_courses()) {
							echo '<div class="lp-archive-course-skeleton no-first-load-ajax" style="width:100%; display: none">';
							echo lp_skeleton_animation_html(10, 'random', 'height:20px', 'width:100%');
							echo '</div>';
						}
					}




					?>
				</div>
			</div>
			<div class="row form-question-row">
			    <div class="col-md-6 col-sm-12 contact-container-left contact-container-all">
			        <div class="help-block">
                        <div class="back-question">У вас остались вопросы?</div>
                        <p>Закажите консультацию и мы будем рады ответить на все ваши вопросы!</p>
                        <div class="back-link">
                            <a href="tel:77008700777"><img src="/wp-content/uploads/2023/11/phone.svg" alt="">+7 (700) 870-07-77</a>
                            <a href="mailto:info@dtu.kz"><img src="/wp-content/uploads/2023/11/mail.svg" alt=""> info@dtu.kz</a>
                        </div>
                    </div>
			    </div>
			    <div class="col-md-6 col-sm-12 contact-container-right help-block__form contact-container-all">
			        <?php echo do_shortcode( '[contact-form-7 id="101454" title="Форма - вопрос"]' ) ?>
			    </div>
			</div>
		</div>




	</div>
	<?php LearnPress::instance()->template('course')->end_courses_loop(); ?>
	<?php
	do_action('learn-press/after-courses-loop');


	/**
	 * LP Hook
	 */
	do_action('learn-press/after-main-content');

	/**
	 * LP Hook
	 *
	 * @since 4.0.0
	 */
	do_action('learn-press/sidebar');
	?>
</div>
</div>


<?php
/**
 * @since 4.0.0
 *
 * @see   LP_Template_General::template_footer()
 */
if (!wp_is_block_theme()) {
	do_action('learn-press/template-footer');
}
