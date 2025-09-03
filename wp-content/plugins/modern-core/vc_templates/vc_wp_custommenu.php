<?php
if ( ! defined( 'ABSPATH' ) ) {
	die( '-1' );
}

/**
 * Shortcode attributes
 * @var $atts
 * @var $title
 * @var $nav_menu
 * @var $el_class
 * @var $el_id
 * Shortcode class
 * @var $this WPBakeryShortCode_VC_Wp_Custommenu
 */
$title = $nav_menu = $el_class = $el_id = '';
$output = '';
$atts = vc_map_get_attributes( $this->getShortcode(), $atts );
extract( $atts );

$el_class = $this->getExtraClass( $el_class );
$wrapper_attributes = array();
if ( ! empty( $el_id ) ) {
	$wrapper_attributes[] = 'id="' . esc_attr( $el_id ) . '"';
}
$output = '<div ' . implode( ' ', $wrapper_attributes ) . ' class="vc_wp_custommenu wpb_content_element' . esc_attr( $el_class ) . '">';
$type = 'WP_Nav_Menu_Widget';
$args = array();
global $wp_widget_factory;
// to avoid unwanted warnings let's check before using widget
if ( is_object( $wp_widget_factory ) && isset( $wp_widget_factory->widgets, $wp_widget_factory->widgets[ $type ] ) ) {
	ob_start();
	the_widget( $type, $atts, $args );
	$output .= ob_get_clean();

	$output .= '</div>';
	
	$custom_css = '';
	$custom_css .= '.modern_footer .widget.widget_nav_menu .widgettitle,.modern_footer .widget.widget_nav_menu ul li a{';
	$custom_css .= !empty($clr1) ? 'color: '.esc_attr($clr1).';' : '';
	$custom_css .= '}';
	
	if(!empty($clr2)){
		$custom_css .= '.modern_footer .widget.widget_nav_menu ul li a:before{';
		$custom_css .= !empty($clr2) ? 'border-right: 2px solid '.esc_attr($clr2).';' : '';
		$custom_css .= !empty($clr2) ? 'border-bottom: 2px solid '.esc_attr($clr2).';' : '';
		$custom_css .= '}';
		
		$custom_css .= '.modern_footer .widget.widget_nav_menu ul li a:hover{';
		$custom_css .= !empty($clr2) ? 'color: '.esc_attr($clr2).';' : '';
		$custom_css .= '}';
		
		$custom_css .= '.sidebar_blog .widget ul li:before{';
		$custom_css .= !empty($clr2) ? 'background: '.esc_attr($clr2).';' : '';
		$custom_css .= '}';
	}
	global $modern_index_css;
	$modern_index_css[] = $custom_css;

	echo $output;
}