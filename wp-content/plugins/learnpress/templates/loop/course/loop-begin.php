<?php
/**
 * Template for displaying wrap start of archive course within the loop.
 *
 * This template can be overridden by copying it to yourtheme/learnpress/loop/course/loop-begin.php.
 *
 * @author   ThimPress
 * @package  Learnpress/Templates
 * @version  4.0.0
 */

defined( 'ABSPATH' ) || exit();

echo '<div class="custom-table__head ' . learn_press_get_courses_layout() . '"> 

    <div class="table-col" id="courseNameHeader">Название курса</div> 
    <div class="table-col col-mobile" id="courseDirectionHeader">Направление</div> 
    <div class="table-col col-tablet">Длительность (академ. часы)</div> <div class="table-col" id="courseNameDate">Даты</div>
    <div class="table-col" id="courseNameLocation">Локация</div><div class="table-col btn-mobile"></div></div>
    ';
    
echo wp_kses_post( apply_filters( 'learn_press_course_loop_begin', '<ul class="learn-press-courses" data-layout="' . learn_press_get_courses_layout() . '">' ) );


?>
