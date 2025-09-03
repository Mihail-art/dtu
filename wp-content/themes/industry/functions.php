<?php

/**
 * Modern functions and definitions
 *
 * @link https://developer.wordpress.org/themes/basics/theme-functions/
 *
 * @package modern
 */



use Carbon_Fields\Container;
use Carbon_Fields\Field;




add_action('carbon_fields_register_fields', 'crb_attach_theme_options');
function crb_attach_theme_options()
{
	Container::make('post_meta', __('Настройки'))
		->where('post_id', 'IN', ['15', '80808014052', '80808014051'])
		->add_tab(
			'Факты о нас',
			array(

				Field::make('complex', 'about', 'Факт')

					->add_fields(
						array(

							Field::make('text', 'title', 'Title'),

							Field::make('textarea', 'desc', 'Description'),

						)

					)

			)
		);
	Container::make('post_meta', __('Настройки слайдера'))
		->where('post_id', 'IN', ['932', '80808014052', '80808014051'])
		->add_tab(
			'Слайдер',
			array(
				Field::make('complex', 'requirements', 'Слайды')

					->add_fields(
						array(

							Field::make('text', 'title', 'Заголовок'),

							Field::make('textarea', 'desc', 'Описание'),

							Field::make('text', 'title-button-left', 'Название кнопки')->set_width(50),

							Field::make('text', 'website-url', 'URL')->set_attribute('type', 'url')->set_width(50),

							Field::make('text', 'website-url-logo', 'URL Логотипа')->set_attribute('type', 'url')->set_width(50),
						)

					)

			)
		)
		->add_tab(
			'Факты о нас',
			array(

				Field::make('complex', 'projs', 'Факт')

					->add_fields(
						array(

							Field::make('text', 'title', 'Title'),

							Field::make('textarea', 'desc', 'Description'),

						)

					)

			)
		);
	Container::make('post_meta', __('Настройки'))
		->where('post_type', '=', 'lp_course')
		->add_tab(
			'Требования',
			array(
				Field::make('complex', 'requirements', 'Требования')

					->add_fields(
						array(

							Field::make('text', 'title', 'Title'),

							Field::make('rich_text', 'desc', 'Description'),

						)

					)

			)
		)
		->add_tab(
			'Аудитория',
			array(
				Field::make('complex', 'audience', 'Аудитория')

					->add_fields(
						array(

							Field::make('text', 'title', 'Title'),

							Field::make('rich_text', 'desc', 'Description'),

						)

					)

			)
		)
		->add_tab(
			'Локация и время',
			array(
				Field::make('complex', 'locktime', 'Локация и время')

					->add_fields(
						array(

							Field::make('date', 'date-start', 'Дата начала')->set_width(50),
							Field::make('date', 'date-finish', 'Дата конца')->set_width(50),
							Field::make('text', 'location-course', 'Локация')->set_width(50),
							Field::make('select', 'course-format', 'Формат обучения')
								->add_options(array(
									'online' => 'Онлайн',
									'offline' => 'Оффлайн',
								))->set_width(50),
						)

					)

			)
		)
		->add_tab(
			'Программа',
			array(
				Field::make('complex', 'programm', 'Программа')

					->add_fields(
						array(

							Field::make('text', 'title', 'Title'),

							Field::make('rich_text', 'desc', 'Description'),

						)

					)

			)
		);
}


if (!function_exists('modern_setup')) :
	/**
	 * Sets up theme defaults and registers support for various WordPress features.
	 *
	 * Note that this function is hooked into the after_setup_theme hook, which
	 * runs before the init hook. The init hook is too late for some features, such
	 * as indicating support for post thumbnails.
	 */
	function modern_setup()
	{

		load_theme_textdomain('modern', get_template_directory() . '/languages');

		// Add default posts and comments RSS feed links to head.
		add_theme_support('automatic-feed-links');

		/*
		 * Let WordPress manage the document title.
		 * By adding theme support, we declare that this theme does not use a
		 * hard-coded <title> tag in the document head, and expect WordPress to
		 * provide it for us.
		 */
		add_theme_support('title-tag');

		/*
		 * Enable support for Post Thumbnails on posts and pages.
		 *
		 * @link https://developer.wordpress.org/themes/functionality/featured-images-post-thumbnails/
		 */
		add_theme_support('post-thumbnails');

		// This theme uses wp_nav_menu() in one location.
		register_nav_menus(
			array(
				'modern_primary' => __('Primary Menu', 'modern'),
				'modern_mega_menu' => __('Mega Menu, For full documentation on this, visit: <a href="#">#Link Here</a>', 'modern'),
				'modern_left_menu' => __('Left Menu', 'modern'),
				'modern_right_menu' => __('Right Menu', 'modern')
			)
		);



		/*
		 * Switch default core markup for search form, comment form, and comments
		 * to output valid HTML5.
		 */
		add_theme_support(
			'html5',
			array(
				'search-form',
				'comment-form',
				'comment-list',
				'gallery',
				'caption',
			)
		);

		// Set up the WordPress core custom background feature.
		add_theme_support(
			'custom-background',
			apply_filters(
				'modern_custom_background_args',
				array(
					'default-color' => 'ffffff',
					'default-image' => '',
				)
			)
		);

		// Add theme support for selective refresh for widgets.
		add_theme_support('customize-selective-refresh-widgets');

		/**
		 * Add support for core custom logo.
		 *
		 * @link https://codex.wordpress.org/Theme_Logo
		 */
		add_theme_support(
			'custom-logo',
			array(
				'height' => 250,
				'width' => 250,
				'flex-width' => true,
				'flex-height' => true,
			)
		);


		add_image_size('service_overlay_img', 350, 234, true);
		add_image_size('modern_team_img', 378, 452, true);
		add_image_size('modern_testi_9', 98, 128, true);
		add_image_size('modern_event_img', 570, 357, true);
		add_image_size('modern_portfolio_img', 570, 570, true); // It will only work for Grid layout.

		//Portfolio Masonory Image Size
		add_image_size('modern_portfolio_mas_img1', 370, 410, true);
		add_image_size('modern_portfolio_mas_img2', 370, 250, true);

		//Blog Posts
		add_image_size('modern_post_570_370', 570, 370, true);
		add_image_size('modern_post_384_500', 384, 500, true);
	}
endif;
add_action('after_setup_theme', 'modern_setup');

/**
 * Set the content width in moderns, based on the theme's design and stylesheet.
 *
 * Priority 0 to make it available to lower priority callbacks.
 *
 * @global int $content_width
 */
function modern_content_width()
{
	// This variable is intended to be overruled from themes.
	// Open WPCS issue: {@link https://github.com/WordPress-Coding-Standards/WordPress-Coding-Standards/issues/1043}.
	// phpcs:ignore WordPress.NamingConventions.PrefixAllGlobals.NonPrefixedVariableFound
	$GLOBALS['content_width'] = apply_filters('modern_content_width', 640);
}
add_action('after_setup_theme', 'modern_content_width', 0);

/**
 * Register widget area.
 *
 * @link https://developer.wordpress.org/themes/functionality/sidebars/#registering-a-sidebar
 */
function modern_widgets_init()
{
	register_sidebar(
		array(
			'name' => esc_html__('Right Sidebar', 'modern'),
			'id' => 'sidebar-1',
			'description' => esc_html__('Add widgets here.', 'modern'),
			'before_widget' => '<section id="%1$s" class="widget %2$s">',
			'after_widget' => '</section>',
			'before_title' => '<h2 class="widget-title"><span>',
			'after_title' => '</span></h2>',
		)
	);
	register_sidebar(
		array(
			'name' => esc_html__('Left Sidebar', 'modern'),
			'id' => 'sidebar-2',
			'description' => esc_html__('Add widgets here.', 'modern'),
			'before_widget' => '<section id="%1$s" class="widget %2$s">',
			'after_widget' => '</section>',
			'before_title' => '<h2 class="widget-title"><span>',
			'after_title' => '</span></h2>',
		)
	);
	register_sidebar(
		array(
			'name' => esc_html__('Additional Sidebar', 'modern'),
			'id' => 'sidebar-3',
			'description' => esc_html__('You can add this sidebar to any page using page builder.', 'modern'),
			'before_widget' => '<section id="%1$s" class="widget %2$s">',
			'after_widget' => '</section>',
			'before_title' => '<h2 class="widget-title"><span>',
			'after_title' => '</span></h2>',
		)
	);
}
add_action('widgets_init', 'modern_widgets_init');

/**
 * Registers an editor stylesheet for the theme.
 */
function modern_add_editor_styles()
{
	add_editor_style('editor-style.css');
}
add_action('admin_init', 'modern_add_editor_styles');


/**
 * Implement the Custom Header feature.
 */
require get_template_directory() . '/inc/custom-header.php';

/**
 * Custom template tags for this theme.
 */
require get_template_directory() . '/inc/template-tags.php';

/**
 * Functions which enhance the theme by hooking into WordPress.
 */
require get_template_directory() . '/inc/template-functions.php';

/**
 * Customizer additions.
 */
require get_template_directory() . '/inc/customizer.php';

/**
 * Load Jetpack compatibility file.
 */
if (defined('JETPACK__VERSION')) {
	require get_template_directory() . '/inc/jetpack.php';
}

/**
 * Set a constant that holds the theme's minimum supported PHP version.
 */
define('modern_MIN_PHP_VERSION', '5.6');

require_once get_template_directory() . '/vendor/tgmpa/recommended-plugins.php';

require_once get_template_directory() . '/vendor/modern-class.php';

require_once get_template_directory() . '/vendor/modern-functions.php';

require_once get_template_directory() . '/vendor/modern-mega-menu.php';



/**
 * Course card inc.
 */
require get_template_directory() . '/inc/course-card.php';


function trim_title_chars($count, $after)
{
	$title = get_the_title();
	if (mb_strlen($title) > $count)
		$title = mb_substr($title, 0, $count);
	else
		$after = '';
	echo $title . $after;
}

// Добавляем действие для незарегистрированных пользователей
add_action('wp_ajax_nopriv_get_menu_description', 'get_menu_description');
// Добавляем действие для зарегистрированных пользователей
add_action('wp_ajax_get_menu_description', 'get_menu_description');

function get_menu_description()
{
	// Подключаемся к WordPress
	define('WP_USE_THEMES', false);
	require_once('../../../wp-load.php');

	// Получаем значение поля "menu_description" с использованием ACF функции
	$menu_description = get_field('menu_description');

	// Отправляем значение обратно в JSON формате
	echo json_encode($menu_description);

	// Не забываем завершить выполнение
	wp_die();
}


function myprefix_enqueue_scripts()
{
	wp_enqueue_script('tabs-script', get_template_directory_uri() . '/assets/js/easyResponsiveTabs.js', array(), true);
}
add_action('wp_enqueue_scripts', 'myprefix_enqueue_scripts');


function lernpress_style()
{
	wp_enqueue_style('tabs-style', get_template_directory_uri() . '/assets/css/easy-responsive-tabs.css');
}

add_action('wp_enqueue_scripts', 'lernpress_style');


function get_courses_location_cities()
{
	global $wpdb;

	$query = "SELECT DISTINCT meta_value FROM $wpdb->postmeta WHERE meta_key = 'location_cources' AND meta_value != ''";

	$results = $wpdb->get_results($query, ARRAY_A);

	$cities = array();
	foreach ($results as $result) {
		$cities[] = $result['meta_value'];
	}

	return $cities;
}



function get_similar_posts($post_id = null, $post_type = 'post')
{

	if ($post_id === null) {
		$post_id = get_the_ID();
		if ($post_id === null) {
			return false;
		}
	}

	$title = get_the_title($post_id);

	$args = array(
		'post_type' => $post_type,
		'title' => $title,
		'post__not_in' => array($post_id),
		'posts_per_page' => -1
	);

	$the_query = new WP_Query($args);
	$similar_posts = array();

	if ($the_query->have_posts()) {
		while ($the_query->have_posts()) {
			$the_query->the_post();
			$similar_posts[] = array(
				'ID' => get_the_ID(),
				'title' => get_the_title(),
				'link' => get_the_permalink(),
			);
		}
	}

	wp_reset_postdata();

	return $similar_posts;
}


function get_formats_course($formats)
{
	$labels = array(
		'Дистанционно' => '/wp-content/uploads/2023/09/icon-on.png',
		'В аудитории' => '/wp-content/uploads/2023/09/icon-off.png'
	);

	$result = '';

	foreach ($formats as $key => $value) {
		$result .= '<img src="' . $labels[$value] . '" alt="">';
	}

	return $result;
}


function my_template_redirect_function(&$wp)
{

	$uri = $_SERVER['REQUEST_URI'];
	$segments = explode('/', trim($uri, '/'));
	$last_segment = end($segments);


	if (count($segments) < 2) {
		return;
	}


	if (check_course_list()) {
		$wp->query_vars['name'] = '404404a';
		$wp->query_vars['post_type'] = 1;
	}


	if (is_numeric($last_segment)) {
		// if (!preg_match('#page/\d+$#', implode('/', $segments))) {
		if (isset($wp->query_vars['page']) || isset($wp->query_vars['paged'])) {
			$wp->query_vars['page'] = '';
			$wp->query_vars['pagename'] = '404404a';
			$wp->query_vars['name'] = '404404a';
			$wp->query_vars['lp_course'] = '404404a';
			$wp->query_vars['blog_post'] = '404404a';
		}

		// }
	}
}
add_action('parse_request', 'my_template_redirect_function');


add_filter('wpseo_robots_array', 'noindex_for_filtered_pages');

function noindex_for_filtered_pages($robots_array)
{
	$required_keys = array('term_id', 's', 'date', 'format', 'location', 'order_by', 'order', 'c_search', 'paged');

	foreach ($required_keys as $key) {
		if (isset($_GET[$key])) {
			$robots_array['index'] = 'noindex';
			$robots_array['follow'] = 'nofollow';
			return $robots_array;
		}
	}


	return $robots_array;
}


function stop_redirect()
{
	if (isset($_GET['paged'])) {
		remove_filter('template_redirect', 'redirect_canonical');
	}
}
add_action('init', 'stop_redirect');

function generate_api_url($base_url, $paged)
{
	$params = $_GET;
	// unset($params['paged']); 
	$query_string = http_build_query($params);
	return $base_url . '/?' . $query_string;
}

function check_course_list()
{


	if (isset($_GET['paged']) && intval($_GET['paged'])) {
		$paged = isset($_GET['paged']) ? intval($_GET['paged']) : 1;
		$api_url = generate_api_url("https://www.dtu.kz/wp-json/lp/v1/courses/archive-course/", $paged);
		$response = wp_remote_get($api_url);
		$response_body = wp_remote_retrieve_body($response);
		$data = json_decode($response_body, true);

		if (isset($data['data']['totals'])) {
			$totals = intval($data['data']['totals']);
			$posts_per_page = 8;
			$max_pages = ceil($totals / $posts_per_page);

			if ($paged > $max_pages) {
				// global $wp_query;
				// $wp_query->set_404();
				// status_header(404);
				// nocache_headers();
				return true;
			}
		}

		// $wp_query->set_404();
		// status_header(404);		
		return false;
	}
}

function redirect_paged()
{


	if (isset($_GET['paged']) && $_GET['paged'] == 1) {
		wp_redirect(remove_query_arg('paged'), 301);
		exit;
	}
}
add_action('template_redirect', 'redirect_paged');

function my_custom_shortcode()
{
	wp_reset_postdata();

	$facts = carbon_get_the_post_meta('projs');

	if (!empty($facts)) {
		foreach ($facts as $item) {
			$output .= '<div class="slide-block">';
			$output .= '<p class="facts-title">' . $item['title'] . '</p>';
			$output .= '<div class="slide-description">' . $item['desc'] . '</div>';
			$output .= '</div>';
		}
		return $output;
	}
}

add_shortcode('my_shortcode', 'my_custom_shortcode');

function my_custom_shortcode_slide() {
    $output = ''; // Initialize output variable

    $slide = carbon_get_the_post_meta('requirements');

    if (!empty($slide)) {
        $first_slide = true; // Flag to track if it's the first slide
        foreach ($slide as $item) {
            $output .= '<div class="custom-item">';
            $output .= '<div>';
				$output .= '<div class="slide-titles">';
            if ($first_slide) {
                $output .= '<h1>' . esc_html($item['title']) . '</h1>'; // Change to h1 tag for the first slide's title
                $first_slide = false; // Update the flag after the first slide
            } else {
                	$output .= '<div class="h1-slide">' . esc_html($item['title']) . '</div>'; // For other slides, keep using div with class 'h1-slide'
            }
        
            $output .= '<img src="' . esc_url($item['website-url-logo']) . '" alt="">';
            

				$output .= '</div>';
            $output .= '<p>' . esc_html($item['desc']) . '</p>'; // Escape HTML output for security
            $output .= '</div>';
            $output .= '<div class="slider-btn">';
            if (!empty($item['website-url']) && !empty($item['title-button-left'])) {
					$output .= '<a class="slider-button active" href="' . esc_url($item['website-url']) . '">';
					$output .= '<p>' . esc_html($item['title-button-left']) . '</p>'; // Escape HTML output for security
					$output .= '<img src="/wp-content/uploads/2023/07/arrow-white.svg" alt="">'; // Consider using wp_get_upload_dir() for dynamic URL
					$output .= '</a>';
			  	}
            $output .= '<a class="slider-button help-button-main" data-toggle="modal" data-target="#exampleModalCenterTwo">';
            $output .= '<p>Получить консультацию</p>'; // Hardcoded text, consider making it dynamic
            $output .= '</a>';
            $output .= '</div>';
            $output .= '</div>';
        }
    } else {
        $output = '<p>No requirements found.</p>';
    }

    return $output;
}

add_shortcode('my_shortcode_slide', 'my_custom_shortcode_slide');


function create_course_query($course_query)
{

	$new_sort = array();
	$fin_courses = array();
	if ($course_query->have_posts()) {
		while ($course_query->have_posts()) {
			$course_query->the_post();
			$date_cources = CFS()->get('date_cources');
			$finish_course = CFS()->get('dateend_cources');
			$additional_dates =  carbon_get_the_post_meta('locktime');

			$cid = get_the_ID();
			$dts = array();
			$today = date('Y-m-d');

			if ($additional_dates && !empty($additional_dates)) {

				foreach ($additional_dates as $add_date) {
					$fin = $add_date['date-finish'];
					//var_dump($add_date['date-start']);
					if (strtotime($add_date['date-start']) >= strtotime($today)) {
						$dts[$fin] = strtotime($add_date['date-start']);
						//$new_sort[$cid]  = strtotime($add_date['date-start']);
					}

					//$fin_courses[$cid]  = $add_date['dateend_cources'];
				}

				$newval = $dts;

				//var_dump($newval);
				foreach ($newval as $n => $d) {
					$new_sort[$cid][$n]  = $d;
					$fin_courses[$cid]  = $n;
				}
			} else {

				if (strtotime($date_cources >= $today)) {
					$new_sort[$cid][$finish_course] =  strtotime($date_cources);
					$fin_courses[$cid][]  = $finish_course;
				}
			}
		}
	}
	//var_dump($new_sort);
	asort($new_sort, SORT_NUMERIC);
	//var_dump($new_sort);
	return array('query' => $new_sort, 'fin' => $fin_courses);
}


function my_custom_shortcode_related_cources()
{


	$output  = '<section class="wpb_column vc_column_container vc_col-sm-12">';
	$output .= '<div class="container">';
	$output .= '<div class="row">';
	$output .= '<div class="col-12 upcoming_cources-col" data-aos="fade-up" data-aos-duration="1500">';
	$output .= '<div class="section_tittle">';
	$output .= '<div>';
	$output .= '<div class="related_cources_h2">Вас может заинтересовать</div>';
	$output .= '</div>';
	$output .= '<a href="' . esc_url(home_url('/course-schedule/')) . '" class="all-cources">Расписание <img src="/wp-content/uploads/2023/07/cil_arrow-right.svg" alt=""></a>';
	$output .= '</div>';
	$output .= '</div>';
	$output .= '</div>';
	$output .= '<div class="row qw" id="list">';

	$related_courses = get_array_course_with_repeater_date(3);

	foreach ($related_courses as $course) {
		$output .= get_the_course_card_html([
			'id' => $course['id'],
			'title' => $course['title'],
			'url' => $course['url'],
			'date_start' => $course['date_start'],
			'date_end' => $course['date_end'],
			'location' => $course['location'],
			'format_lesson' => $course['format_lesson']
		]);
	}

	$output .= '</div>';
	$output .= '</div>';
	$output .= '</section>';

	return $output;
}

add_shortcode('my_shortcode_related_cources', 'my_custom_shortcode_related_cources');
// function my_custom_shortcode_upcoming_cources() {

//     $output  = '<section class="wpb_column vc_column_container vc_col-sm-12">';
//     $output .= '<div class="containerst">';
//     $output .= '<div class="row">';
//     $output .= '<div class="col-12 upcoming_cources-col" data-aos="fade-up" data-aos-duration="1500">';
//     $output .= '<div class="section_tittle">';
//     $output .= '<div>';
//     $output .= '<h2>Ближайшие курсы</h2>';
//     $output .= '</div>';
//     $output .= '<a href="' . esc_url(home_url('/course-schedule/')) . '" class="all-cources">Расписание <img src="/wp-content/uploads/2023/07/cil_arrow-right.svg" alt=""></a>';
//     $output .= '</div>';
//     $output .= '</div>';
//     $output .= '</div>';
//     $output .= '<div class="row qw" id="list">';

//     $args = array(
//         'post_type'      => 'lp_course',
//         'posts_per_page' => -1,
// 		/*'order' => 'DESC',
// 		'meta_key' => 'date_cources',
// 		'ordeby' => 'meta_value'*/
//     );
// 	$course_query = new WP_Query($args);
// 	$newquery = create_course_query($course_query);

// 	$new_sort = $newquery['query'];
// 	$fin_courses = $newquery['fin'];
// 	//die();

//     // $course_query = new WP_Query($args);
// 	$i = 0;	 
//     //if ($course_query->have_posts()) {
//         foreach($new_sort as $ns=>$sorting){
//             //$course_query->the_post();
// 			foreach($sorting as $nk=>$v){
// 			$date_cources = $v;
// 			$id_modal = $finish_course;
// 			$finish_course = strtotime($nk);
// 			$location_cources = get_post_meta($ns,'location_cources', true);
// 			$values = get_post_meta($ns,'format_lesson', true);
//             $course_url = get_the_permalink($ns);
// 			$title_post = get_post($ns)->post_title;

// 				$today = strtotime(date('Y-m-d'));


// 				if($i>=6){
// 						continue;
// 					}

//                 $output .= '<div class="col-md-4 col-xl-4 col-sm-12 item" data-sort="' . $date_cources . '">';
//                 $output .= '<div class="upcoming-items">';
//                 $output .= '<div>';
//                 $output .= '<div class="title">';
//                 $output .= '<h2>';
//                 $output .= '<a href="' . esc_url($course_url) . '">' . $title_post . '</a>';
//                 $output .= '</h2>';
//                 $output .= '</div>';
//                 $output .= '<div class="upcoming-meta">';
//                 $output .= '<div class="upcoming-meta">';
//                 $output .= '<div class="time">';
//                 $output .= '<img src="/wp-content/uploads/2023/07/mdi_calendar-month.svg" alt="">';
//                 $output .= date_i18n('j F', $date_cources);
//                 $output .= '</div>';
//                 $output .= '<div class="date-iqual">';
//                 $output .= '<img src="/wp-content/uploads/2023/07/mdi_calendar-clock.svg" alt="">';
//                 $output .= learn_press_get_post_translated_duration($ns, esc_html__('Lifetime access', 'learnpress'));
//                 $output .= '</div>';
//                 $output .= '<div class="location">';
//                 $output .= '<img src="/wp-content/uploads/2023/07/mdi_map-marker-outline.svg" alt="">';
//                 $output .= $location_cources;
//                 $output .= '</div>';
//                 $output .= '</div>';
//                 $output .= '</div>';
//                 $output .= '</div>';
//                 $output .= '<div class="upcoming-btn">';
//                 $output .= '<a href="' . esc_url($course_url) . '" class="course-permalink">Подробнее</a>';
//                 $output .= '<a type="button" class="btn btn-primary" data-toggle="modal" data-target="#exampleModalCenter-'.$id_modal . $ns . '">Записаться</a>';
//                 $output .= '<div class="modal fade" id="exampleModalCenter-'.$id_modal . $ns . '" tabindex="-1" role="dialog" aria-labelledby="exampleModalCenterTitle" aria-hidden="true">';
//                 $output .= '<div class="modal-dialog modal-dialog-centered" role="document">';
//                 $output .= '<div class="modal-content">';
//                 $output .= '<div class="modal-header">';
//                 $output .= '<button type="button" class="close" data-dismiss="modal" aria-label="Close">';
//                 $output .= '<span aria-hidden="true">&times;</span>';
//                 $output .= '</button>';
//                 $output .= '</div>';
//                 $output .= '<div class="modal-reheader">';
//                 $output .= '<h5 class="modal-title" id="exampleModalLongTitle">Оставить заявку</h5>';
//                 $output .= '<span>на обучение на курсе<span>';
//                 $output .= '</div>';
//                 $output .= '<div class="modal-body">';

//                 $output .= '<form class="contact" id="myForm" action="' . esc_url(get_template_directory_uri()) . '/mail.php" method="post">';
//                 $output .= '<div class="course-pretitle">';
//                 $output .= '<textarea rows="2" name="title-course" id="text-title" disabled>Курс ' . $title_post . '</textarea>';
//                 $output .= '<input type="hidden" name="title-course" value="' . $title_post . '">';
//                 $output .= '<div class="pretitle-info" id="' . $select1 . '" data-start-hidden>
//                                                                           <div class="course-pretitle-date">
//                                                                               <img src="/wp-content/uploads/2023/08/calendar.png" alt="">
//                                                                               <input type="text" name="date-course" id="course-data-start" value="';

//                 if (empty($date_cources) || empty($finish_course)) {
//                     $output .= '';
//                 } else {
//                     $output .= date('d.m.Y', $date_cources) . ' - ' . date('d.m.Y', $finish_course);
//                 }

//                 $output .= '" disabled>
//                                                                               <input type="hidden" name="date-course-hidden" value="';

//                 if (empty($date_cources) || empty($finish_course)) {
//                     $output .= '';
//                 } else {
//                     $output .= date('d.m.Y', $date_cources) . ' - ' . date('d.m.Y', $finish_course);
//                 }

//                 $output .= '">
//                                                                           </div>';

//                 if (!empty($location_cources)) {
//                     $output .= '<div class="course-pretitle-location">
//                                                                               <img src="/wp-content/uploads/2023/08/location.png" alt="">
//                                                                               ' . $location_cources . '
//                                                                           </div>';
//                 }

//                 $output .= '<input type="hidden" name="location_cources" value="' . htmlspecialchars($location_cources) . '">
//                                                                       <div class="course-pretitle-destination">';

//                 $values = CFS()->get('format_lesson');
//                 foreach ($values as $key => $label) {
//                     if ($label == 'Дистанционно') {
//                         $output .= '<i style="margin-right: 5px;" class="fa fa-laptop" title="Дистанционно" aria-hidden="true"></i> Онлайн';
//                     } elseif ($label == 'В аудитории') {
//                         $output .= '<img src="/wp-content/uploads/2023/08/offline.png" alt=""> Оффлайн';
//                     }
//                 }

//                 $output .= '</div></div><a class="choice-course" href="' . home_url() . '/course-schedule/">Выбрать
//                                                                     другой курс</a>';


//                 $output .= '</div>';

// 								$output .= '<div class="note"></div>';


//                 $output .= '<div class="form-group">
//                                                               <label for="exampleInputEmail1">Имя</label>
//                                                               <input type="text" class="form-control" name="name" id="exampleInputEmail1" aria-describedby="emailHelp" placeholder="Ваше имя">
//                                                               <div id="name-error" class="error-message"></div>
//                                                           </div>
//                                                           <div class="form-group">
//                                                               <label for="exampleInputEmail1">Номер телефона</label>
//                                                               <input type="tel" class="form-control" name="phone" id="exampleInputEmail1" aria-describedby="emailHelp" placeholder="Номер телефона">
//                                                               <div id="phone-error" class="error-message"></div>
//                                                           </div>
//                                                           <div class="form-group">
//                                                               <label for="exampleInputPassword1">Email</label>
//                                                               <input type="email" class="form-control" name="email" id="exampleInputPassword1" placeholder="Ваш Е-mail">
//                                                               <div id="email-error" class="error-message"></div>
//                                                           </div>
//                                                           <div class="form-group">
//                                                               <label for="exampleInputPassword1">Дополнительная информация</label>
//                                                               <textarea name="info" id="exampleInputPassword1" cols="30" rows="10" placeholder="Ваш комментарий"></textarea>
//                                                           </div>
//                                                           <div class="button-group"><button type="submit" class="btn btn-primary">Отправить</button></div>';
//                 $output .= '</form>';
//                 $output .= '</div>';
//                 $output .= '</div>';
//                 $output .= '</div>';
//                 $output .= '</div>';
//                 $output .= '</div>';
//                 $output .= '</div>';

//                 $output .= '</div>';
// 				$i++;
//             }

//         }



//     $output .= '</div>';
//     $output .= '</div>';
//     $output .= '</section>';

//     return $output;
// }

function my_custom_shortcode_upcoming_cources()
{

	$output  = '<section class="wpb_column vc_column_container vc_col-sm-12">';
	$output .= '<div class="containerst">';
	$output .= '<div class="row">';
	$output .= '<div class="col-12 upcoming_cources-col" data-aos="fade-up" data-aos-duration="1500">';
	$output .= '<div class="section_tittle">';
	$output .= '<div>';
	$output .= '<h2>Ближайшие курсы</h2>';
	$output .= '</div>';
	$output .= '<a href="' . esc_url(home_url('/course-schedule/')) . '" class="all-cources">Расписание <img src="/wp-content/uploads/2023/07/cil_arrow-right.svg" alt=""></a>';
	$output .= '</div>';
	$output .= '</div>';
	$output .= '</div>';
	$output .= '<div class="row qw" id="list">';

	$related_courses = get_array_course_with_repeater_date(6);

	foreach ($related_courses as $course) {
		$output .= get_the_course_card_html([
			'id' => $course['id'],
			'title' => $course['title'],
			'url' => $course['url'],
			'date_start' => $course['date_start'],
			'date_end' => $course['date_end'],
			'location' => $course['location'],
			'format_lesson' => $course['format_lesson']
		]);
	}

	$output .= '</div>';
	$output .= '</div>';
	$output .= '</section>';

	return $output;
}
add_shortcode('my_shortcode_upcoming_cources', 'my_custom_shortcode_upcoming_cources');

function display_course_categories_shortcode()
{
	$terms = get_terms(array(
		'taxonomy' => 'course_category',
		'hide_empty' => true,
	));

	$half_term_count = ceil(count($terms) / 2);
	$first_half_terms = array_slice($terms, 0, $half_term_count);
	$second_half_terms = array_slice($terms, $half_term_count);

	$html = '<div class="category">';
	$html .= '<div class="category-name section_tittle">';
	$html .= '<h2>Направления</h2>';
	$html .= '<a href="/course-schedule/" class="all-cources">Все направления <img src="/wp-content/uploads/2023/07/cil_arrow-right.svg" alt=""></a>';
	$html .= '</div>';
	$html .= '<div class="category-block" >';


	$html .= '<div class="category-block__inner">';
	foreach ($first_half_terms as $term) {
		$html .= '<p><a href="' . get_term_link($term) . '" class="custom-cursor">' . $term->name . '</a></p>';
	}
	$html .= '</div>';


	$html .= '<div class="category-block__inner">';
	foreach ($second_half_terms as $term) {
		$html .= '<p><a href="' . get_term_link($term) . '" class="custom-cursor">' . $term->name . '</a></p>';
	}
	$html .= '</div>';


	$html .= '</div>';
	$html .= '</div>';

	return $html;
}
add_shortcode('course_categories', 'display_course_categories_shortcode');



add_filter('lp/courses/filter', function ($filter) {

	global $wpdb;

	if (strpos($_SERVER['HTTP_REFERER'], '/course-schedule') !== false) {
		$today = date('Y-m-d');
		$filter->join[] = "INNER JOIN {$wpdb->postmeta} AS pm ON pm.post_id = p.ID";


		if (!empty($filter->csf_date)) {
			$filter->csf_date = $filter->csf_date - 1;
			$future_date = date('Y-m-t', strtotime("+$filter->csf_date month -1 day"));
			$filter_date = " AND STR_TO_DATE(pm.meta_value, '%Y-%m-%d') BETWEEN '$today' AND '$future_date'";
		} else {
			$filter_date = " AND STR_TO_DATE(pm.meta_value, '%Y-%m-%d') >= '$today'";
		}


		$filter->where[] = "AND ((pm.meta_key = 'date_cources' OR pm.meta_key LIKE '\_locktime|date-start|%|0|value') $filter_date)";



		if (!empty($filter->csf_format) && count($filter->csf_format) != 2) {
			$filter->limit = '10000';
			$filter->max_limit = 10000;
		}

		if (!empty($filter->csf_location) && count($filter->csf_location) != 2) {
			$filter->limit = '10000';
			$filter->max_limit = 10000;
		}


		$filter->only_fields[] = 'STR_TO_DATE(pm.meta_value, "%Y-%m-%d") AS start_date';


		if ($filter->order_by == 'post_date') {
			$filter->order_by = 'start_date';
			$filter->order = 'ASC';
		}
	} else {

		$filter->where[] = "AND p.ID IN (
			SELECT MIN(sub_p.ID)
			FROM {$wpdb->posts} AS sub_p
			GROUP BY sub_p.post_title
	)";

		if ($filter->order_by == 'post_date') {
			$filter->order_by = 'post_title';
			$filter->order = 'ASC';
		}
	}

	return $filter;
});




function my_about_shortcode()
{

	$about = carbon_get_the_post_meta('about');


	if (!empty($about)) {
		foreach ($about as $item) {

			$output .= '<div class="slide-block">';
			$output .= '<p class="fatcs-title">' . $item['title'] . '</p>';
			$output .= '<div class="slide-description">' . $item['desc'] . '</div>';
			$output .= '</div>';
		}
		return $output;
	}
}

add_shortcode('about_shortcode', 'my_about_shortcode');


function display_course_categories_shortcode_about()
{
	$terms = get_terms(array(
		'taxonomy' => 'course_category',
		'hide_empty' => true,
	));

	$half_term_count = ceil(count($terms) / 2);
	$first_half_terms = array_slice($terms, 0, $half_term_count);
	$second_half_terms = array_slice($terms, $half_term_count);

	$html = '<div class="category">';

	$html .= '<div class="category-block" >';


	$html .= '<div class="category-block__inner">';
	foreach ($first_half_terms as $term) {
		$html .= '<p><a href="' . get_term_link($term) . '" class="custom-cursor">' . $term->name . '</a></p>';
	}
	$html .= '</div>';


	$html .= '<div class="category-block__inner">';
	foreach ($second_half_terms as $term) {
		$html .= '<p><a href="' . get_term_link($term) . '" class="custom-cursor">' . $term->name . '</a></p>';
	}
	$html .= '</div>';


	$html .= '</div>';
	$html .= '</div>';
	
	
	

	return $html;
}
add_shortcode('course_categories_about', 'display_course_categories_shortcode_about');


function filter_data($input) {
    $input = trim($input);
    $input = stripslashes($input);
    $input = htmlspecialchars($input);
    return $input;
}

add_filter('wp_nav_menu_items', 'remove_current_page_links', 10, 2);
function remove_current_page_links($items, $args)
{

	global $wp_query;
	$current_url = '';

	if (is_singular()) {
		$current_page_id = get_queried_object_id();
		$current_url = get_permalink($current_page_id);
	} elseif (is_category() || is_tag() || is_tax()) {
		$term = $wp_query->get_queried_object();
		$current_url = get_term_link($term, $term->taxonomy);
	} elseif (is_post_type_archive()) {
		$current_url = get_post_type_archive_link(get_post_type());
	}

	if (!empty($current_url)) {
		$items = preg_replace(
			'/<a\s+(.*?href="' . preg_quote($current_url, '/') . '".*?)>(.*?)<\/a>/i',
			'<a>$2</a>',
			$items
		);
	}

	return $items;
}

function custom_yoast_seo_robots( $robots ) {
    // Проверяем, является ли текущая страница страницей типа modern_testimonial или таксономией testi_cat
    if ( is_singular( 'modern_testimonial' ) || is_tax( 'testi_cat' ) ) {
        // Если да, добавляем noindex и nofollow
        $robots['index'] = 'noindex';
        $robots['follow'] = 'nofollow';
        
        // Добавим отладочный вывод, чтобы убедиться, что функция выполняется
        // error_log( 'Custom Yoast SEO robots function is executed.' );
    }
    return $robots;
}
add_filter( 'wpseo_robots', 'custom_yoast_seo_robots' );


// custom Yoast SEO for Learnpress fix title and description

function custom_learnpress_yoast_title($title) {
	if (strpos($_SERVER['REQUEST_URI'], '/catalog-courses/') !== false) {
			$custom_title = get_post_meta(966, '_yoast_wpseo_title', true);
			if (!empty($custom_title)) {
					return $custom_title;
			}
	}
	return $title;
}

add_filter('wpseo_title', 'custom_learnpress_yoast_title');

function custom_learnpress_yoast_description($description) {
	if (strpos($_SERVER['REQUEST_URI'], '/catalog-courses/') !== false) {
			$custom_description = get_post_meta(966, '_yoast_wpseo_metadesc', true);
			if (!empty($custom_description)) {
					return $custom_description;
			}
	}
	return $description;
}

add_filter('wpseo_metadesc', 'custom_learnpress_yoast_description');

function wpbaws_recent_blog_post( $atts, $content = null ) {
	// Получаем глобальные переменные
	global $post;

	// Параметры шорткода
	extract( shortcode_atts(array(
		'limit'					=> 10,
		'category'				=> '',
		'grid'					=> 0,
		'show_date'				=> 'true',
		'show_author'			=> 'true',
		'show_category_name'	=> 'true',
		'show_content'			=> 'true',
		'show_full_content'		=> 'false',
		'content_words_limit'	=> 15,
		'order'					=> 'DESC',
		'orderby'				=> 'date',
		'extra_class'			=> '',
		'className'				=> '',
		'align'					=> '',
	), $atts, 'recent_blog_post') );

	// Определяем переменные
	$limit = !empty($limit) ? $limit : 10;
	$category = !empty($category) ? explode(',', $category) : '';
	$grid = wpbaw_clean_number($grid, 0);
	$show_date = ($show_date == 'true') ? 1 : 0;
	$show_category_name = ($show_category_name == 'true') ? 1 : 0;
	$show_content = ($show_content == 'true') ? 1 : 0;
	$show_author = ($show_author == 'true') ? 1 : 0;
	$show_full_content = ($show_full_content == 'true') ? 1 : 0;
	$content_words_limit = !empty($content_words_limit) ? $content_words_limit : 10;
	$order = strtolower($order) == 'asc' ? 'ASC' : 'DESC';
	$orderby = !empty($orderby) ? $orderby : 'date';
	$align = !empty($align) ? 'align' . $align : '';
	$extra_class = $extra_class . ' ' . $align . ' ' . $className;
	$extra_class = wpbaw_get_sanitize_html_classes($extra_class);

	$count = 0;

	$current_post_id = get_the_ID(); // ID текущего поста

	$args = array(
		'post_type'			=> WPBAW_POST_TYPE,
		'orderby'			=> $orderby,
		'order'				=> $order,
		'posts_per_page'	=> $limit,
		'no_found_rows'		=> true,
	);

	if(!empty($category)) {
		$args['tax_query'] = array(
			array(
				'taxonomy'	=> WPBAW_CAT,
				'field'		=> 'id',
				'terms'		=> $category,
			)
		);
	}

	$query = new WP_Query($args);

	ob_start();

	if($query->have_posts()): ?>
		<div class="blogfree-plugin blog-clearfix <?php echo esc_attr($extra_class); ?>">
			<?php while($query->have_posts()): $query->the_post();
				$count++;
				if(get_the_ID() == $current_post_id) continue; // Исключаем текущий пост

				$news_links = array();
				$post_title = get_the_title();
				$terms = get_the_terms($post->ID, WPBAW_CAT);
				$feat_image = wpbaw_get_post_featured_image($post->ID, 'large');

				if($terms) {
					foreach($terms as $term) {
						$term_link = get_term_link($term);
						$news_links[] = '<a href="' . esc_url($term_link) . '">' . $term->name . '</a>';
					}
				}
				$cate_name = join(", ", $news_links);

				$main_wrap_css = "wpbaw-blog-class blog-col-{$grid}";
				$main_wrap_css .= ($grid && $count % $grid == 1) ? ' wpbaw-first' : '';
				$main_wrap_css .= ($show_date) ? ' has-date' : ' has-no-date';
				$main_wrap_css .= ($feat_image) ? ' has-thumb' : ' no-thumb';
			?>
				<div id="post-<?php the_ID(); ?>" class="blog type-blog <?php echo esc_attr($main_wrap_css); ?>">
					<div class="blog-inner-wrap-view blog-clearfix">
						<?php if($feat_image): ?>
							<div class="blog-thumb">
								<div class="grid-blog-thumb">
									<a href="<?php the_permalink(); ?>"><img class="wpbaw-blog-img" src="<?php echo esc_url($feat_image); ?>" alt="<?php the_title_attribute(); ?>"/></a>
								</div>
							</div>
						<?php endif; ?>
						<div class="blog-content">
							<?php if($grid == 1 && $show_date): ?>
								<div class="date-post">
									<h2><span><?php echo get_the_date('j'); ?></span></h2>
									<p><?php echo get_the_date('M y'); ?></p>
								</div>
							<?php elseif($show_category_name && $cate_name != ''): ?>
								<div class="grid-category-post">
									<?php echo wp_kses_post($cate_name); ?>
								</div>
							<?php endif; ?>

							<?php if($show_author || $show_date): ?>
								<div class="blog-author">
									<?php if($show_author): ?>
										<span><?php esc_html_e('By', 'wp-blog-and-widgets'); ?><a href="<?php echo esc_url(get_author_posts_url($post->post_author)); ?>" target="_self"> <?php echo get_the_author(); ?></a></span>
									<?php endif;
									echo ($show_author && $show_date) ? ' / ' : '';
									echo ($show_date) ? get_the_date() : ''; ?>
								</div>
							<?php endif; ?>

							<div class="post-content-text">
								<?php if($grid == 1 && $show_date): ?>
									<div class="grid-1-date"><?php echo get_the_date(); ?></div>
								<?php endif; ?>

								<?php if($post_title): ?>
									<h3 class="blog-title"><a href="<?php the_permalink(); ?>" rel="bookmark"><?php trim_title_chars(55, '...'); ?></a></h3>
								<?php endif; ?>

								<?php if($grid == 1): ?>
									<div class="blog-cat">
										<?php if($show_author): ?>
											<span class="grid-1-author"><?php esc_html_e('By', 'wp-blog-and-widgets'); ?><a href="<?php echo esc_url(get_author_posts_url($post->post_author)); ?>" target="_self"><?php echo get_the_author(); ?></a></span>
										<?php endif;
										echo ($show_author && ($show_category_name && $cate_name)) ? ' / ' : '';
										if($show_category_name) { echo wp_kses_post($cate_name); } ?>
									</div>
								<?php endif; ?>

								<?php if($show_content): ?>
									<div class="blog-content-excerpt">
										<?php if(!$show_full_content): ?>
											<p class="blog-short-content"><?php echo wpbaw_get_post_excerpt($post->ID, get_the_content(), $content_words_limit, '...'); ?></p>
											<a href="<?php the_permalink(); ?>" class="blog-more-link"><?php esc_html_e('Read More', 'wp-blog-and-widgets'); ?> →</a>
										<?php else: echo get_the_content(); endif; ?>
									</div>
								<?php endif; ?>
							</div>
						</div>
					</div>
				</div>
			<?php endwhile; ?>
		</div>
	<?php endif;

	wp_reset_postdata();
	$content .= ob_get_clean();
	return $content;
}

add_shortcode('recent_blog_posts', 'wpbaws_recent_blog_post');

add_filter('wpseo_title', 'custom_lp_course_title', 10, 1);

function custom_lp_course_title($title) {
    if (is_singular('lp_course')) {
        $title = 'Курс ' . single_post_title('', false) . ' | dtu.kz';
    }
    return $title;
}

add_filter('wpseo_metadesc', 'custom_lp_course_metadesc', 10, 1);

function custom_lp_course_metadesc($metadesc) {
    if (is_singular('lp_course')) {
        $title = get_the_title();
        $metadesc = 'Изучите ' . $title . ' на нашем курсе';
    }
    return $metadesc;
}

add_filter( 'wpcf7_validate_email*', 'block_specific_domain', 10, 2 );
add_filter( 'wpcf7_validate_email', 'block_specific_domain', 10, 2 );
 
function block_specific_domain( $result, $tag ) {
    $name = $tag->name;
    
    // Проверяем, что фильтр применяется к полю с email
    if ( 'your-email' == $name ) {
        $email = isset( $_POST['your-email'] ) ? sanitize_email( $_POST['your-email'] ) : '';
        
        // Проверка домена
        if ( strpos( $email, '@code-gmail.com' ) !== false ) {
            $result->invalidate( $tag, "Этот домен заблокирован." );
        }
    }

    return $result;
}

