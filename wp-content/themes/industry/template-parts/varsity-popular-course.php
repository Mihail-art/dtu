<?php

/**
 * Elementor Popular Course Widget.
 *
 * Elementor widget that inserts popular course item into the page.
 *
 * @since 1.2
 */
function true_popular_course(){
class Varsity_Popular_Course_Widget extends \Elementor\Widget_Base
{

	/**
	 * Get widget name.
	 *
	 * Retrieve Varsity widget name.
	 *
	 * @since 1.2
	 * @access public
	 *
	 * @return string Widget name.
	 */
	public function get_name()
	{
		return 'varsity-popular-course';
	}

	/**
	 * Get widget title.
	 *
	 * Retrieve Varsity widget title.
	 *
	 * @since 1.2
	 * @access public
	 *
	 * @return string Widget title.
	 */
	public function get_title()
	{
		return __('Varsity Popular Course', 'varsity-extension');
	}

	/**
	 * Get widget icon.
	 *
	 * Retrieve Varsity widget icon.
	 *
	 * @since 1.2
	 * @access public
	 *
	 * @return string Widget icon.
	 */
	public function get_icon()
	{
		return 'eicon-products';
	}

	/**
	 * Get widget categories.
	 *
	 *
	 * @since 1.2
	 * @access public
	 *
	 * @return array Widget categories.
	 */
	public function get_categories()
	{
		return ['varsity-elements'];
	}

	/**
	 * Register Varsity widget controls.
	 *
	 * Adds different input fields to allow the user to change and customize the widget settings.
	 *
	 * @since 1.2
	 * @access protected
	 */
	protected function register_controls()
	{

		$this->start_controls_section(
			'content_section',
			[
				'label' => __('Popular Course', 'varsity-extension'),
				'tab' => \Elementor\Controls_Manager::TAB_CONTENT,
			]
		);

		$this->add_control(
			'select_course_style',
			[
				'label'         => esc_html__('Select Course Style', 'varsity-extension'),
				'type'          => \Elementor\Controls_Manager::SELECT,
				'label_block'   => true,
				'options' => [
					'slider'     => esc_html__('Slider', 'varsity-extension'),
					'grid'     => esc_html__('Grid', 'varsity-extension'),
				],
				'default' => 'slider'
			]
		);

		$this->add_control(
			'course_item_column',
			[
				'label' => __('Select Course Column', 'varsity-extension'),
				'type' => \Elementor\Controls_Manager::SELECT,
				'input_type' => 'SELECT',
				'options' => [
					'columns-1' => __('1', 'varsity-extension'),
					'columns-2' => __('2', 'varsity-extension'),
					'columns-3' => __('3', 'varsity-extension'),
					'columns-4' => __('4', 'varsity-extension')
				],
				'default' => 'columns-3',
				'condition' => [
					'select_course_style' => 'grid'
				]
			]
		);

		$this->add_control(
			'popular_course_title',
			[
				'label' => __('Title', 'varsity-extension'),
				'type' => \Elementor\Controls_Manager::TEXT,
				'show_label' => true,
				'default' => __('Explore Our <br>
                            Popular Courses', 'varsity-extension'),
			]
		);

		$this->add_control(
			'popular_course_desc',
			[
				'label' => __('Description', 'varsity-extension'),
				'type' => \Elementor\Controls_Manager::TEXTAREA,
				'show_label' => true,
				'default' => __('Jeffrey crikey victoria sponge mush spiffing super arse over 
                        tit matie boy smashing. The little rotter off his nut codswallop.!', 'varsity-extension'),
			]
		);

		$this->add_control(
			'show_hide_course_details',
			[
				'label'         => esc_html__('Show/Hide Course Details', 'varsity-extension'),
				'type'          => \Elementor\Controls_Manager::SELECT,
				'label_block'   => true,
				'options' => [
					'1'     => esc_html__('Show', 'varsity-extension'),
					'2'     => esc_html__('Hide', 'varsity-extension'),
				],
				'default' => '1'
			]
		);

		$this->add_control(
			'order',
			[
				'label' => esc_html__('Courses Order By', 'varsity-extension'),
				'type' => \Elementor\Controls_Manager::SELECT,
				'options' => [
					'DESC'      => esc_html__('DESC', 'varsity-extension'),
					'ASC'       => esc_html__('ASC', 'varsity-extension'),
				],
				'default' => 'DESC',
			]
		);

		$this->add_control(
			'count',
			[
				'label' => esc_html__('Courses Per Page', 'varsity-extension'),
				'type' => \Elementor\Controls_Manager::NUMBER,
				'default' => 10
			]
		);

		$this->add_control(
			'offset',
			[
				'label' => esc_html__('Offset', 'varsity-extension'),
				'type' => \Elementor\Controls_Manager::NUMBER,
				'description' => __('Skip number of posts', 'varsity-extension')
			]
		);

		$this->end_controls_section();
	}

	/**
	 * Render Varsity widget output on the frontend.
	 *
	 * Written in PHP and used to generate the final HTML.
	 *
	 * @since 1.2
	 * @access protected
	 */
	protected function render()
	{

		$settings = $this->get_settings_for_display();

		if ($settings['course_item_column'] == 'columns-1') :
			$course_column = 'col-lg-12 col-md-12 col-sm-12';
		elseif ($settings['course_item_column'] == 'columns-2') :
			$course_column = 'col-lg-6 col-md-6 col-sm-6';
		elseif ($settings['course_item_column'] == 'columns-3') :
			$course_column = 'col-lg-4 col-md-6 col-sm-6';
		elseif ($settings['course_item_column'] == 'columns-4') :
			$course_column = 'col-lg-3 col-md-6 col-sm-6';
		endif;

		$args = array(
			'post_type' => 'lp_course',
			'order'          => $settings['order'],
			'posts_per_page' => $settings['count'],
			'offset'         => $settings['offset']
		);

		$post_array = new \WP_Query($args); ?>

		<!-- popular course part here -->
		<section class="popular_course section_padding section_bg">
			<div class="container">
				<div class="row">
					<div class="col-12" data-aos='fade-up' data-aos='fade-up' data-aos-duration="1500">
						<div class="section_tittle">
							<h2>Ближайшие курсы</h2>
						</div>
					</div>
				</div>

				<div class="row" id="list">
					<?php
					$args_course = array(
						'post_type' => 'lp_course',
						'posts_per_page' => 6,
					);

					$courses = new WP_Query($args_course);

					if ($courses->have_posts()) : ?>
						<?php
						// courses list
						while ($courses->have_posts()) :
							$courses->the_post();
							// $course_id = get_the_ID();
							$course_title = get_the_title();
						?>
							<div class="col-md-4 item" data-sort="<?php echo strtotime(CFS()->get('date_cources'));  ?>">
								<div class="upcoming-items">
									<div class="time">Старт курса: <?php echo CFS()->get('date_cources');  ?></div>
									<div class="title">
										<h2><a href="<?php the_permalink(); ?>" class="course-permalink"> <?php echo $course_title; ?></a></h2>
									</div>
								</div>
							</div>
					<?php endwhile;
						wp_reset_postdata(); // reset WP_Query
					endif; // end is_have course
					?>
				</div>
			</div>

		</section>
<?php
	}
}

	
}
 
add_shortcode( 'popular_course', 'true_popular_course' );
