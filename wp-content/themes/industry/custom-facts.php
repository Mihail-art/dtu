<?php

function my_custom_shortcode() {
    return "Привет, это мой первый шорткод!";
}

add_shortcode('my_shortcode', 'my_custom_shortcode');