<?php
/**
 * Functions which enhance the theme by hooking into WordPress
 *
 * @package modern
 */

/**
 * Adds custom classes to the array of body classes.
 *
 * @param array $classes Classes for the body element.
 * @return array
 */
function modern_body_classes( $classes ) {
	// Adds a class of hfeed to non-singular pages.
	if ( ! is_singular() ) {
		$classes[] = 'hfeed';
	}

	// Adds a class of no-sidebar when there is no sidebar present.
	if ( ! is_active_sidebar( 'sidebar-1' ) ) {
		$classes[] = 'no-sidebar';
	}
	
	global $modern_redux;
	if(is_archive() || is_home() || is_search()){
		$classes[] = !empty($modern_redux['default_post_style']) ? $modern_redux['default_post_style'] . ' modern_blog_single' : 'modern_single_default';
		if(class_exists( 'WooCommerce' ) && is_shop()){
			$classes[] = !empty($modern_redux['woo_style']) ? $modern_redux['woo_style'] : 'woo_default';
		}
	}elseif(is_single()){
		$classes[] = !empty($modern_redux['post_style']) ? $modern_redux['post_style'] . ' modern_blog_single' : 'modern_single_default';
		if(class_exists( 'WooCommerce' )){
			$classes[] = !empty($modern_redux['woo_style']) ? $modern_redux['woo_style'] : 'woo_default';
		}
	}elseif(class_exists( 'WooCommerce' ) && (is_cart() || is_checkout())){
		$classes[] = !empty($modern_redux['woo_style']) ? $modern_redux['woo_style'] : 'woo_default';
	}else{
		$classes[] = !empty($modern_redux['modern_post_style']) ? $modern_redux['modern_post_style'] . ' modern_blog_single' : 'modern_single_default';
	}
	
	if(is_home() || is_single() || is_archive() || is_search() || (function_exists('is_shop') && is_shop()))
	$classes[] = isset($modern_redux['page_title_switch']) && $modern_redux['page_title_switch'] != 1 ? 'noPageTitle' : '';
		
	$classes[] = $modern_redux['header_fix'] == 1 ? 'modern_fixed_header' : '';
	$classes[] = $modern_redux['boxed_layout'] == 1 ? 'modern_boxed' : '';
	$classes[] = has_nav_menu( 'modern_mega_menu' ) ? 'modern_mega_menu' : '';

	return $classes;
}
add_filter( 'body_class', 'modern_body_classes' );

/**
 * Add a pingback url auto-discovery header for single posts, pages, or attachments.
 */
function modern_pingback_header() {
	if ( is_singular() && pings_open() ) {
		printf( '<link rel="pingback" href="%s">', esc_url( get_bloginfo( 'pingback_url' ) ) );
	}
}
add_action( 'wp_head', 'modern_pingback_header' );
