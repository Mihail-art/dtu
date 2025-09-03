<?php
/**
 * Template for displaying secondary course meta data such as: duration, level, lessons, quizzes, students, etc...
 *
 * @author  ThimPress
 * @package LearnPress/Templates
 * @version 4.0.0
 */

defined( 'ABSPATH' ) or die;

$has_meta_left  = LearnPress::instance()->template()->has_content( 'learn-press/course-meta-secondary-left' );
$has_meta_right = LearnPress::instance()->template()->has_content( 'learn-press/course-meta-secondary-right' );

// Do not echo anything if there is no content hooked
if ( ! $has_meta_left && ! $has_meta_right ) {
	return;
}
?>

