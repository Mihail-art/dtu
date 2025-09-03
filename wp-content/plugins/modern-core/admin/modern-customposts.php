<?php
/**
  * Register Portfolio Post Type
**/
add_action( 'init', 'modern_portfolio_post_type' );
function modern_portfolio_post_type() {
	$labels = array(
		'name'               => _x( 'Portfolio', 'post type general name', 'modern' ),
		'singular_name'      => _x( 'Portfolio', 'post type singular name', 'modern' ),
		'menu_name'          => _x( 'Portfolio', 'admin menu', 'modern' ),
		'name_admin_bar'     => _x( 'Portfolio', 'add new on admin bar', 'modern' ),
		'add_new'            => _x( 'Add New', 'portfolio', 'modern' ),
		'add_new_item'       => __( 'Add New Portfolio', 'modern' ),
		'new_item'           => __( 'New Portfolio', 'modern' ),
		'edit_item'          => __( 'Edit Portfolio', 'modern' ),
		'view_item'          => __( 'View Portfolio', 'modern' ),
		'all_items'          => __( 'All', 'modern' ),
		'search_items'       => __( 'Search Portfolio', 'modern' ),
		'parent_item_colon'  => __( 'Parent Portfolio:', 'modern' ),
		'not_found'          => __( 'No Portfolio found.', 'modern' ),
		'not_found_in_trash' => __( 'No Portfolio found in Trash.', 'modern' )
	);

	$args = array(
		'labels'             => $labels,
                'description'        => __( 'Description.', 'modern' ),
		'public'             => true,
		'publicly_queryable' => true,
		'show_ui'            => true,
		'show_in_menu'       => true,
		'query_var'          => true,
		'rewrite'            => array( 'slug' => 'modern_portfolio' ),
		'capability_type'    => 'post',
		'has_archive'        => true,
		'hierarchical'       => false,
		'show_in_rest' 		 => true,
		'menu_position'      => null,
		'supports'           => array( 'title', 'editor', 'thumbnail' ),
		'menu_icon'			 => 'dashicons-images-alt2'	
	);

	register_post_type( 'modern_portfolio', $args );
}

add_action( 'init', 'modern_portfolio_taxonomy' );
function modern_portfolio_taxonomy() {
	register_taxonomy(
		'port_cat',
		'modern_portfolio',
		array(
			'label' => __( 'Portfolio Category', 'modern' ),
			'rewrite' => array( 'slug' => 'portfolio-category' ),
			'hierarchical' => true,
			'show_in_rest' => true,
		)
	);
}

/**
  * Register Testimonial Post Type
**/
add_action( 'init', 'modern_testimonial_post_type' );
function modern_testimonial_post_type() {
	$labels = array(
		'name'               => _x( 'Testimonial', 'Testimonial', 'modern' ),
		'singular_name'      => _x( 'Testimonial', 'Testimonial', 'modern' ),
		'menu_name'          => _x( 'Testimonials', 'admin menu', 'modern' ),
		'name_admin_bar'     => _x( 'Testimonials', 'add new on admin bar', 'modern' ),
		'add_new'            => _x( 'Add New', 'Testimonial', 'modern' ),
		'add_new_item'       => __( 'Add New Testimonial', 'modern' ),
		'new_item'           => __( 'New Testimonial', 'modern' ),
		'edit_item'          => __( 'Edit Testimonial', 'modern' ),
		'view_item'          => __( 'View Testimonial', 'modern' ),
		'all_items'          => __( 'All Testimonials', 'modern' ),
		'search_items'       => __( 'Search Testimonial', 'modern' ),
		'parent_item_colon'  => __( 'Parent Testimonial:', 'modern' ),
		'not_found'          => __( 'No Testimonial found.', 'modern' ),
		'not_found_in_trash' => __( 'No Testimonial found in Trash.', 'modern' )
	);

	$args = array(
		'labels'             => $labels,
        'description'        => __( 'Description.', 'modern' ),
		'public'             => true,
		'publicly_queryable' => true,
		'show_ui'            => true,
		'show_in_menu'       => true,
		'query_var'          => true,
		'rewrite'            => array( 'slug' => 'modern_testimonial' ),
		'capability_type'    => 'post',
		'has_archive'        => true,
		'hierarchical'       => false,
		'show_in_rest' 		 => true,
		'menu_position'      => null,
		'supports'           => array( 'title', 'editor', 'thumbnail' ),
		'menu_icon'			 => 'dashicons-format-status'	
	);

	register_post_type( 'modern_testimonial', $args );
}
add_action( 'init', 'modern_testimonial_category' );
function modern_testimonial_category() {
	register_taxonomy(
		'testi_cat',
		'modern_testimonial',
		array(
			'rewrite' => array( 'slug' => 'testimonial-category' ),
			'label' => __( 'Testimonial Category', 'modern' ),
			'hierarchical' => true,
			'show_in_rest' => true,
		)
	);
}

/**
  * Register Event Post Type
**/
add_action( 'init', 'modern_event_post_type' );
function modern_event_post_type() {
	$labels = array(
		'name'               => _x( 'Event', 'Event', 'modern' ),
		'singular_name'      => _x( 'Event', 'Event', 'modern' ),
		'menu_name'          => _x( 'Events', 'admin menu', 'modern' ),
		'name_admin_bar'     => _x( 'Events', 'add new on admin bar', 'modern' ),
		'add_new'            => _x( 'Add New', 'Event', 'modern' ),
		'add_new_item'       => __( 'Add New Event', 'modern' ),
		'new_item'           => __( 'New Event', 'modern' ),
		'edit_item'          => __( 'Edit Event', 'modern' ),
		'view_item'          => __( 'View Event', 'modern' ),
		'all_items'          => __( 'All Events', 'modern' ),
		'search_items'       => __( 'Search Event', 'modern' ),
		'parent_item_colon'  => __( 'Parent Event:', 'modern' ),
		'not_found'          => __( 'No Event found.', 'modern' ),
		'not_found_in_trash' => __( 'No Event found in Trash.', 'modern' )
	);

	$args = array(
		'labels'             => $labels,
                'description'        => __( 'Description.', 'modern' ),
		'public'             => true,
		'publicly_queryable' => true,
		'show_ui'            => true,
		'show_in_menu'       => true,
		'query_var'          => true,
		'rewrite'            => array( 'slug' => 'modern_event' ),
		'capability_type'    => 'post',
		'has_archive'        => true,
		'hierarchical'       => false,
		'show_in_rest' 		 => true,
		'menu_position'      => null,
		'supports'           => array( 'title', 'editor', 'thumbnail' ),
		'menu_icon'			 => 'dashicons-calendar-alt'	
	);

	register_post_type( 'modern_event', $args );
}

add_action( 'init', 'modern_event_taxonomy' );
function modern_event_taxonomy() {
	register_taxonomy(
		'event_cat',
		'modern_event',
		array(
			'label' => __( 'Event Category' ),
			'rewrite' => array( 'slug' => 'event-category' ),
			'hierarchical' => true,
			'show_in_rest' 		 => true,
		)
	);
}
?>