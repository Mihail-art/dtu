<?php
/**
 * Features
 */
//global $modern_index_css;
add_shortcode('modern_features', 'modern_features_view');
function modern_features_view($atts, $content)
{
    extract(shortcode_atts(
        array(
            'style' => 'style1',
            'select_column' => '1',
            'radius' => '',
            'thikness' => '',
        ), $atts));
    $result = '';
    $id = uniqid();
    global $column, $feature_style, $feature_counter;
    $column = $select_column;
    $feature_style = $style;
    $feature_counter = 1;
    $result = '<div class="modern_feature_' . esc_attr($id) . '"><div class="row"> ' . do_shortcode($content) . ' </div></div>';
//Css
    $border_width = !empty($thikness) ? str_replace('px', '', $thikness) . 'px' : '1px';
    $css = '';
    $css .= isset($radius) ? '.modern_feature_' . esc_attr($id) . ' .modern_features_box,.modern_feature_' . esc_attr($id) . ' .modern_feature_data{ border-radius: ' . esc_attr($radius) . '; }' : '';
    if ($style == 'style2') {
        $css .= !empty($border_width) ? '.modern_feature_' . esc_attr($id) . ' .modern_features_box.modern_no_shadow .modern_icon_box{ border-width: ' . esc_attr($border_width) . '; }' : '';
    }
    global $modern_index_css;
    $modern_index_css[] = $css;
    return $result;
}

/**
 * Features List
 */
add_shortcode('modern_feature', 'modern_feature_view');
function modern_feature_view($atts, $content)
{
    extract(shortcode_atts(
        array(
            'title' => '',
            'desc' => '',
            'icon' => 'font',
            'font_icon' => '',
            'image_icon' => '',
            'icon_color' => '',
            'custom_link' => 'off',
            'link_lbl' => '',
            'url' => '',
            'link_color' => '',
            'link_hover_color' => '',
            'back_color' => '',
            'font_color' => '',
            'heading_color' => '',
            'bottom_border' => '',
            'border_color' => '',
        ), $atts));
    $result = '';
    global $column, $feature_style;
    $id = uniqid();
    $style_cls1 = ($feature_style == 'style2') ? ' modern_no_shadow' : ($feature_style == 'style3' ? ' modern_features_box_style3' : ($feature_style == 'style4' ? ' modern_features_box_style4' : ($feature_style == 'style5' ? ' modern_features_box_style5' : ($feature_style == 'style6' ? ' modern_features_box_style6' : ' modern_features_box_style1'))));
    $style_cls2 = ($feature_style == 'style2') ? ' modern_featured_red' : '';
    $col = $column == '3' ? '4' : ($column == '4' ? '3' : ($column == '2' ? '6' : '12'));
    $result = '<div class="col-lg-' . esc_attr($col) . ' col-md-6">
				<div class="modern_' . esc_attr($id) . ' modern_features_box text-center' . esc_attr($style_cls1) . '">';
    if ($feature_style == 'style5') {
        global $feature_counter;
        $result .= '<span class="feature_counter" style="color:' . esc_attr($heading_color) . '">' . esc_attr($feature_counter) . '.</span>';
        $feature_counter++;
    }

    $color = !empty($icon_color) ? 'color:' . $icon_color . '; border-color:' . $icon_color . ';' : '';
    $result .= '<div class="modern_icon_box' . esc_attr($style_cls2) . '" style="' . esc_attr($color) . '">';
    if ($icon == 'font') {
        $icon_cls = !empty($font_icon) ? $font_icon : 'fa fa-check-square';
        $result .= '<i class="' . esc_attr($icon_cls) . '"></i>';
    } elseif (!empty($image_icon)) {
        $src = wp_get_attachment_image_src($image_icon, 'thumbnail');
        $img_src = aq_resize($src[0], 80);
        $result .= '<img src="' . esc_url($img_src) . '" alt="' . esc_attr__('feature', 'modern') . '">';
    }

    $result .= '</div>
					<div class="modern_feature_data"><h3>' . esc_html($title) . '</h3>
					<p>' . wp_kses($desc, array('br' => array())) . '</p>';
    $result .= ($custom_link == 'on') ? '<a href="' . esc_url($url) . '">' . esc_html($link_lbl) . ' <i class="fa fa-long-arrow-right"></i></a>' : '';
    $result .= '</div>';
    $result .= '</div>
			</div>';
    $css = '';
    if ($feature_style == 'style2') {
        $css .= !empty($back_color) ? '.modern_' . esc_attr($id) . '.modern_no_shadow .modern_icon_box{ background-color: ' . esc_attr($back_color) . ';border-color: ' . esc_attr($back_color) . '; }' : '';
    } elseif ($feature_style == 'style1' || $feature_style == 'style3') {
        $css .= !empty($back_color) ? '.modern_' . esc_attr($id) . ' .modern_feature_data{ background-color: ' . esc_attr($back_color) . '; }' : '';
    } else {
        $css .= !empty($back_color) ? '.modern_' . esc_attr($id) . '.modern_features_box{ background-color: ' . esc_attr($back_color) . '; }' : '';
    }
    $css .= !empty($heading_color) ? '.modern_' . esc_attr($id) . '.modern_features_box h3{ color: ' . esc_attr($heading_color) . '; }' : '';
    $css .= !empty($font_color) ? '.modern_' . esc_attr($id) . '.modern_features_box p{ color: ' . esc_attr($font_color) . '; }' : '';
    $css .= $bottom_border == 'true' ? '.modern_' . esc_attr($id) . '.modern_features_box { border-bottom: 4px solid ' . esc_attr($border_color) . '; }' : '';
    $css .= !empty($link_color) ? '.modern_' . esc_attr($id) . ' a{ color: ' . esc_attr($link_color) . '; }' : '';
    $css .= !empty($link_hover_color) ? '.modern_' . esc_attr($id) . ' a:hover{ color: ' . esc_attr($link_hover_color) . '; }' : '';
    global $modern_index_css;
    $modern_index_css[] = $css;
    return $result;
}

/**
 * Testimonials
 */
add_shortcode('modern_testimonials', 'modern_testimonials_view');
function modern_testimonials_view($atts, $content)
{
    extract(shortcode_atts(
        array(
            'post_number' => '',
            'orderby' => 'none',
            'order' => 'DESC',
            'testi_style' => 'style1',
            'back_color' => '',
            'name_color' => '',
            'border_color' => '',
            'font_color' => '',
            'columns' => '1',
            'slide_scroll' => 1,
            'dots' => 'false',
            'dots_color' => '',
            'inact_dots_color' => '',
            'arrows' => '',
            'arrow_back' => '',
            'arrow_icon' => '',
            'arrow_back_hover' => '',
            'arrow_icon_hover' => '',
            'autoplay' => 'off',
            'speed' => '',
            'cat' => 'all',
        ), $atts));
    $result = '';
    $random_class = uniqid();
    $testi_slider_data = json_encode(array('columns' => $columns, 'arrows' => $arrows, 'scrollto' => $slide_scroll, 'dots' => $dots, 'autoplay' => $autoplay, 'speed' => $speed));
    $testi_cls = (!empty($testi_style)) ? 'modern_slider_' . $testi_style : 'modern_slider_style1';

    $result .= '<div class="modern_testi_' . esc_attr($random_class) . ' ' . esc_attr($testi_cls) . '">
					<input type="hidden" class="testi_slider_data" value="' . esc_attr($testi_slider_data) . '">';
    if ($testi_style == 'style11') {
        $result .= '<div class="modern_slide_foo_img"><svg
									 xmlns="http://www.w3.org/2000/svg"
									 xmlns:xlink="http://www.w3.org/1999/xlink"
									 width="40px" height="30px">
									<path fill-rule="evenodd"  fill="rgb(255, 142, 32)"
									 d="M34.285,30.000 L25.714,30.000 L31.428,18.000 L22.857,18.000 L22.857,-0.000 L40.000,-0.000 L40.000,18.000 L34.285,30.000 ZM2.857,30.000 L8.571,18.000 L0.000,18.000 L0.000,-0.000 L17.143,-0.000 L17.143,18.000 L11.429,30.000 L2.857,30.000 Z"/>
									</svg></div>';
    }
    if ($testi_style == 'style20') {
        $result .= '<div class="modern_quote_img"><img src="' . esc_url(get_template_directory_uri() . '/assets/images/quote3.png') . '" alt="' . esc_attr__('Testimonial', 'modern') . '"></div>';
    }
    $result .= ($testi_style != 'style5' && $testi_style != 'style15') ? '<div class="test_slider slick_crousel">' : '';
    if ($cat != 'all') {
        $args = array(
            'post_type' => 'modern_testimonial',
            'posts_per_page' => !empty($post_number) ? (int) $post_number : -1,
            'orderby' => !empty($orderby) ? $orderby : 'none',
            'order' => !empty($order) ? $order : 'DESC',
            'tax_query' => array(
                array(
                    'taxonomy' => 'testi_cat',
                    'field' => 'slug',
                    'terms' => $cat,
                ),
            ),
        );
    } else {
        $args = array(
            'post_type' => 'modern_testimonial',
            'posts_per_page' => !empty($post_number) ? (int) $post_number : -1,
            'orderby' => !empty($orderby) ? $orderby : 'none',
            'order' => !empty($order) ? $order : 'DESC',
        );
    }
    $query = new WP_Query($args);
    if ($testi_style == 'style5' || $testi_style == 'style15') {
        $posts_array = get_posts($args);
        //Images
        $result .= '<div class="center test_slider slick_crousel slick-image">';
        foreach ($posts_array as $data) {
            $src = wp_get_attachment_image_src(get_post_thumbnail_id($data->ID), 'thumbnail');
            if (!empty($src)) {
                $img_src = $testi_style == 'style5' ? aq_resize($src[0], 80) : aq_resize($src[0], 140);
            } else { $img_src = '';}
            $result .= (!empty($img_src)) ? '<div class="modern_test_box"><img src="' . esc_url($img_src) . '" alt="' . esc_attr($data->post_name) . '"></div>' : '';
        }
        wp_reset_postdata();
        $result .= '</div>';
        //Content
        $result .= '<div class="slick_contents text-center">';
        $count = 1;
        foreach ($posts_array as $data) {
            $desi = function_exists('redux_post_meta') ? redux_post_meta('modern_options', $data->ID, 'modern_testi_desig') : '';
            $result .= '<div class="slick_cls content_' . esc_attr($count) . '">
													<p>' . $data->post_content . '</p>
													<h3>' . esc_html($data->post_name);
            $result .= !empty($desi) ? '<span> -  ' . esc_html($desi) . '</span>' : '';
            $result .= '</h3>
													</div>';
            $count++;
        }
        $result .= '</div>';
        wp_reset_postdata();
    } elseif ($testi_style == 'style6' || $testi_style == 'style7' || $testi_style == 'style8' || $testi_style == 'style9' || $testi_style == 'style12' || $testi_style == 'style14' || $testi_style == 'style16' || $testi_style == 'style17' || $testi_style == 'style20' || $testi_style == 'style21' || $testi_style == 'style22' || $testi_style == 'style23' || $testi_style == 'style24' || $testi_style == 'style25' || $testi_style == 'style26') {
        $posts_array = get_posts($args);
        global $post;
        foreach ($posts_array as $data) {
            $desi = function_exists('redux_post_meta') ? redux_post_meta('modern_options', $data->ID, 'modern_testi_desig') : '';
            if ($testi_style == 'style9') {
                $src = wp_get_attachment_image_src(get_post_thumbnail_id($data->ID), 'modern_testi_9')[0];
            } elseif ($testi_style == 'style17') {
                $src = wp_get_attachment_image_src(get_post_thumbnail_id($data->ID), 'thumbnail')[0];
                $src = !empty($src) ? aq_resize($src, 130) : '';
            } elseif ($testi_style == 'style20') {
                $src = wp_get_attachment_image_src(get_post_thumbnail_id($data->ID), 'modern_team_img')[0];
                $src = !empty($src) ? aq_resize($src, 140) : '';
            } elseif ($testi_style == 'style21') {
                $src = wp_get_attachment_image_src(get_post_thumbnail_id($data->ID), 'thumbnail')[0];
                $src = !empty($src) ? aq_resize($src, 85) : '';
            } elseif ($testi_style == 'style22') {
                $src = wp_get_attachment_image_src(get_post_thumbnail_id($data->ID), 'thumbnail')[0];
                $src = !empty($src) ? aq_resize($src, 100) : '';
            } elseif ($testi_style == 'style23') {
                $src = wp_get_attachment_image_src(get_post_thumbnail_id($data->ID), 'thumbnail')[0];
                $src = !empty($src) ? aq_resize($src, 110) : '';
            } elseif ($testi_style == 'style24') {
                $src = wp_get_attachment_image_src(get_post_thumbnail_id($data->ID), 'modern_team_img')[0];
                $src = !empty($src) ? aq_resize($src, 120) : '';
            } elseif ($testi_style == 'style25') {
                $src = wp_get_attachment_image_src(get_post_thumbnail_id($data->ID), 'modern_team_img')[0];
                $src = !empty($src) ? aq_resize($src, 250) : '';
            } elseif ($testi_style == 'style8') {
                $src = wp_get_attachment_image_src(get_post_thumbnail_id($data->ID), 'full')[0];
                $src = !empty($src) ? aq_resize($src, 220, 220) : '';
            } else {
                $src = wp_get_attachment_image_src(get_post_thumbnail_id($data->ID), 'thumbnail')[0];
            }
            $desi = function_exists('redux_post_meta') ? redux_post_meta('modern_options', $data->ID, 'modern_testi_desig') : '';
            $result .= '<div class="test_slider_inner">
											<div class="modern_slide_box">';
            if ($testi_style == 'style26') {
                $video_url = function_exists('redux_post_meta') ? redux_post_meta('modern_options', $data->ID, 'modern_testi_video') : '';
                if (!empty($video_url)) {
                    $result .= '<div class="modern_slide_iframe">
																<iframe width="770" height="399" src="' . esc_url($video_url) . '" frameborder="0" allow="autoplay; encrypted-media" allowfullscreen></iframe>
															</div>';
                } else {
                    $result .= '<div class="modern_slide_foo_img">';
                    $result .= (!empty($src)) ? '<img src="' . esc_url($src) . '" alt="' . esc_attr($data->post_name) . '">' : '';
                    $result .= '</div>';
                }
            } else {
                $result .= (!empty($src)) ? '<div class="modern_slide_foo_img"><img src="' . esc_url($src) . '" alt="' . esc_attr($data->post_name) . '"></div>' : '';
            }

            $result .= '<div class="modern_slide_data">';
            $result .= $testi_style == 'style8' ? '<h1>Testimonial</h1>' : '';
            $result .= '<p>' . $data->post_content . '</p>
												<div class="modern_slide_footer">
													<div class="modern_slide_foo_text">';
            if (!empty($desi)) {
                $result .= '<span><img src="/wp-content/uploads/2023/07/mdi_format-quote-close.svg" alt=""></span>' . '<h3>' . esc_html($data->post_title) . '</h3>';
            } else {
                $result .= '<h3>' . esc_html($data->post_title) . '</h3>';
            }
            $result .= '</div>
													</div>
												</div>
											</div>
										</div>';
        }
    } else {
        if ($query->have_posts()):
            while ($query->have_posts()):
                $query->the_post();
                global $post;
                $src = wp_get_attachment_image_src(get_post_thumbnail_id(), 'thumbnail');
                $img_src = !empty($src) ? aq_resize($src[0], 80) : '';
                if ($testi_style == 'style10') {
                    $src = wp_get_attachment_image_src(get_post_thumbnail_id(), 'thumbnail');
                    $img_src = $src[0];
                }
                $desi = function_exists('redux_post_meta') ? redux_post_meta('modern_options', $post->ID, 'modern_testi_desig') : '';
                $result .= '<div class="test_slider_inner">
																			<div class="modern_slide_box">';
                $result .= ($testi_style == 'style13' || $testi_style == 'style19') ? '<div class="modern_slide_data">' : '';
                $result .= ($testi_style != 'style3' && $testi_style != 'style10') ? '<p>' . get_the_content() . '</p>' : '';
                $result .= ($testi_style == 'style19') ? '</div>' : '';
                $result .= '<div class="modern_slide_footer">';
                if ($testi_style != 'style11') {
                    $result .= (!empty($img_src)) ? '<div class="modern_slide_foo_img"><img src="' . esc_url($img_src) . '" alt="' . esc_attr(get_the_title()) . '"></div>' : '';
                }
                $result .= ($testi_style == 'style3' || $testi_style == 'style10') ? '<p>' . get_the_content() . '</p>' : '';
                $result .= '<div class="modern_slide_foo_text">
																								<h3>' . esc_html(get_the_title()) . '</h3>';
                $result .= !empty($desi) ? '<span>' . esc_html($desi) . '</span>' : '';
                $result .= '</div>
																						</div>';
                $result .= ($testi_style == 'style13') ? '</div>' : '';
                $result .= '</div>
																		</div>';
            endwhile;
            wp_reset_postdata();
        endif;
    }

    $result .= ($testi_style != 'style5' && $testi_style != 'style15') ? '</div>' : '';
    $result .= '</div>';

//Css
    $css = '';
    $css .= '.modern_testi_' . $random_class . '.' . $testi_cls . ' .test_slider .modern_slide_box{';
    $css .= !empty($back_color) ? 'background: ' . esc_html($back_color) . ';' : '';
    $css .= '}';
    $css .= '.modern_testi_' . $random_class . '.' . $testi_cls . ' .test_slider .modern_slide_box p,.modern_testi_' . $random_class . '.' . $testi_cls . ' .slick_contents p{';
    $css .= !empty($font_color) ? 'color: ' . esc_html($font_color) . ';' : '';
    $css .= '}';
    $css .= '.modern_testi_' . $random_class . '.' . $testi_cls . ' .test_slider .modern_slide_foo_text h3,.modern_testi_' . $random_class . '.' . $testi_cls . ' .test_slider .modern_slide_foo_text h3,.modern_slider_style15 .slick_contents h3 span,.' . $testi_cls . ' .slick_contents h3,.modern_slider_style3 .test_slider,.modern_slider_style16 .modern_slide_foo_text span{';
    $css .= !empty($name_color) ? 'color: ' . esc_html($name_color) . ';' : '';
    $css .= '}';
    if ($testi_style == 'style10') {
        $css .= '.modern_testi_' . $random_class . '.modern_slider_style10 .modern_slide_foo_img:before, .modern_testi_' . $random_class . '.modern_slider_style10 .modern_slide_foo_img:after{';
        $css .= !empty($name_color) ? 'background-color: ' . esc_html($name_color) . ';' : '';
        $css .= '}';
    }
    if ($testi_style == 'style25') {
        $css .= '.modern_testi_' . $random_class . '.modern_slider_style25 .modern_slide_foo_img:before{';
        $css .= !empty($name_color) ? 'background-color: ' . esc_html($name_color) . ';' : '';
        $css .= '}';
    }
    if ($testi_style == 'style11') {
        $css .= '.modern_testi_' . $random_class . '.modern_slider_style11 .modern_slide_foo_img svg path{';
        $css .= !empty($name_color) ? 'fill: ' . esc_html($name_color) . ';' : '';
        $css .= '}';
    }

    $css .= $testi_style == 'style16' ? '.modern_testi_' . $random_class . ' .modern_slide_foo_img img{border-color:' . esc_attr($name_color) . '}' : '';
    if ($testi_style == 'style17' || $testi_style == 'style19' || $testi_style == 'style9' || $testi_style == 'style13' || $testi_style == 'style16') {
        $css .= '.modern_testi_' . $random_class . '.modern_slider_style17 .modern_slide_box,
					.modern_testi_' . $random_class . '.modern_slider_style19 .modern_slide_data,
					.modern_testi_' . $random_class . '.modern_slider_style19 .modern_slide_data:before,
					.modern_testi_' . $random_class . '.modern_slider_style16 .modern_slide_data,
					.modern_testi_' . $random_class . '.modern_slider_style13 .modern_slide_box,
					.modern_testi_' . $random_class . '.modern_slider_style9 .modern_slide_box{';
        $css .= !empty($border_color) ? 'border-color: ' . esc_html($border_color) . ';' : '';
        $css .= '}';
    } elseif ($testi_style == 'style2') {
        $css .= '.modern_testi_' . $random_class . '.' . $testi_cls . ' .test_slider:before{';
        $css .= !empty($border_color) ? 'border-color: ' . esc_attr($border_color) . ';' : '';
        $css .= '}';
    } elseif ($testi_style == 'style11') {
        $css .= '.modern_testi_' . $random_class . '.' . $testi_cls . '{';
        $css .= !empty($border_color) ? 'border-color: ' . esc_attr($border_color) . ';' : '';
        $css .= '}';
    } elseif ($testi_style == 'style15') {
        $css .= '.modern_testi_' . $random_class . '.' . $testi_cls . ' .slick_contents{';
        $css .= !empty($border_color) ? 'border-color: ' . esc_attr($border_color) . ';' : '';
        $css .= '}';
    } elseif ($testi_style == 'style26') {
        $css .= '.modern_testi_' . $random_class . '.modern_slider_style26 .modern_slide_iframe:before,.modern_testi_' . $random_class . '.modern_slider_style26 .modern_slide_foo_img:before{';
        $css .= !empty($border_color) ? 'background-color: ' . esc_attr($border_color) . ';' : '';
        $css .= '}';
        $css .= '.modern_testi_' . $random_class . '.modern_slider_style26 .modern_slide_data{';
        $css .= !empty($border_color) ? 'border-color: ' . esc_attr($border_color) . ';' : '';
        $css .= '}';
    } else {
        $css .= '.modern_testi_' . $random_class . '.' . $testi_cls . ' .test_slider.slick_crousel{';
        $css .= !empty($border_color) ? 'border-color: ' . esc_attr($border_color) . ';' : '';
        $css .= '}';
    }

    $css .= '.modern_testi_' . $random_class . '.' . $testi_cls . ' .slick-dots li.slick-active button:before{';
    $css .= !empty($dots_color) ? 'color: ' . esc_attr($dots_color) . '' : '';
    $css .= '}';
    $css .= '.modern_testi_' . $random_class . ' .slick-dots li button:before{';
    $css .= !empty($inact_dots_color) ? 'color: ' . esc_attr($inact_dots_color) . '' : '';
    $css .= '}';
    $css .= '.modern_slider_style2 .test_slider .slick-dots li.slick-active button:before{';
    $css .= !empty($dots_color) ? 'background: ' . esc_attr($dots_color) . '' : '';
    $css .= '}';

    $css .= '.modern_testi_' . $random_class . '.' . $testi_cls . ' .slick-arrow,.modern_testi_' . $random_class . '.' . $testi_cls . ' .slick-arrow svg path{';
    $css .= !empty($arrow_back) ? 'background-color: ' . esc_attr($arrow_back) . ';' : '';
    $css .= !empty($arrow_icon) ? 'fill: ' . esc_attr($arrow_icon) . ';' : '';
    $css .= !empty($arrow_icon) ? 'color: ' . esc_attr($arrow_icon) . ';' : '';
    $css .= !empty($arrow_icon) ? 'border-color: ' . esc_attr($arrow_icon) . ';' : '';
    $css .= '}';

    $css .= '.modern_testi_' . $random_class . '.' . $testi_cls . ' .slick-prev:before,.modern_testi_' . $random_class . '.' . $testi_cls . ' .slick-next:before{';
    $css .= !empty($arrow_icon) ? 'color: ' . esc_attr($arrow_icon) . ';' : '';
    $css .= '}';

    $css .= '.modern_testi_' . $random_class . '.' . $testi_cls . ' .slick-arrow:hover,.modern_testi_' . $random_class . '.' . $testi_cls . ' .slick-arrow:hover svg path{';
    $css .= !empty($arrow_back_hover) ? 'background-color: ' . esc_attr($arrow_back_hover) . ';' : '';
    $css .= !empty($arrow_icon_hover) ? 'fill: ' . esc_attr($arrow_icon_hover) . ';' : '';
    $css .= !empty($arrow_icon_hover) ? 'color: ' . esc_attr($arrow_icon_hover) . ';' : '';
    $css .= !empty($arrow_icon_hover) ? 'border-color: ' . esc_attr($arrow_icon_hover) . ';' : '';
    $css .= '}';

    $icon_clr_cls = '.modern_testi_' . $random_class . '.' . $testi_cls . '';
    $css .= $icon_clr_cls . ' .slick-prev:hover:before, ' . $icon_clr_cls . ' .slick-prev:focus:before, ' . $icon_clr_cls . ' .slick-next:hover:before, ' . $icon_clr_cls . ' .slick-next:focus:before{';
    $css .= !empty($arrow_icon_hover) ? 'color: ' . esc_attr($arrow_icon_hover) . ';' : '';
    $css .= '}';

    if ($testi_style == 'style8') {
        $css .= '.modern_testi_' . $random_class . '.modern_slider_style8 .modern_slide_foo_img:before{
			background: url(' . get_template_directory_uri() . '/assets/images/circle.png) no-repeat;
		}';
    } elseif ($testi_style == 'style23') {
        $css .= '.modern_testi_' . $random_class . '.modern_slider_style23 .modern_slide_box:before{
			background: url(' . get_template_directory_uri() . '/assets/images/quote_big.png) no-repeat;
		}';
    } elseif ($testi_style == 'style2') {
        $css .= '.modern_testi_' . $random_class . '.modern_slider_style2 .modern_slide_box p:after{
			background: url(' . get_template_directory_uri() . '/assets/images/slider/quote1.png) no-repeat;
		}';
    } elseif ($testi_style == 'style12') {
        $css .= '.modern_testi_' . $random_class . '.modern_slider_style12 .modern_slide_data:after{
			background: url(' . get_template_directory_uri() . '/assets/images/slider/quote7.png) no-repeat;
		}';
    }
    global $modern_index_css;
    $modern_index_css[] = $css;
    return $result;
}

/**
 * Modern Heading
 */
add_shortcode('modern_heading', 'modern_heading_view');
function modern_heading_view($atts, $content)
{
    extract(shortcode_atts(
        array(
            'heading' => '',
            'subheading' => '',
            'position' => 'after',
            'sub_color' => '',
            'html_tag' => 'h2',
            'size' => '',
            'weight' => '400',
            'line_height' => '',
            'spacing' => '',
            'transformation' => 'none',
            'alignment' => 'left',
            'border' => 'bottom',
            'border_length' => '',
            'border_width' => '',
            'border_color' => '',
            'base_color' => '',
            'apply_on' => 'full',
            'color_style' => 'solid',
            'color' => '',
            'grad_color1' => '',
            'grad_color2' => '',
            'percent1' => '',
            'percent2' => '',
            'gradient_type' => 'vertical',
            'degree' => '',
            'vert_center' => '',
            'back_img' => '',
            'img_align' => 'center center',
            //'back_style' => 'simple',
            'head_border' => 'on',
            'border_style' => 'solid',
            'head_border_width' => '',
            'head_border_color' => '',
            'border_radius' => '',
            'padding' => '',
            'back_color_style' => 'none',
            'back_color' => '',
            'back_color1' => '',
            'back_color2' => '',
            'back_percent1' => '',
            'back_percent2' => '',
            'back_gradient_type' => 'vertical',
            'back_grad_degree' => '',
            'heading_shadow' => '',
            'shadow_options' => '0px 4px 27px 0px #1917177d',
        ), $atts));
    $result = '';
    $random_class = uniqid();
    if ($apply_on == 'full') {
        $heading = isset($heading) ? $heading : '';
    } elseif ($apply_on == 'first') {
        $split = isset($heading) ? explode(" ", $heading) : '';
        $heading = '<span>' . esc_html($split[0]) . '</span>';
        array_shift($split);
        $heading .= ' ' . implode(" ", $split);
    } else {
        $split = isset($heading) ? explode(" ", $heading) : '';
        $remaining_words = '<span>' . esc_html(end($split)) . '</span>';
        array_pop($split);
        $heading = implode(" ", $split);
        $heading .= ' ' . $remaining_words;
    }

    $head_section_classes = 'modern_fancy_heading';
    $head_section_classes .= ($vert_center == true) ? ' modern_vertical_center' : '';
    $align_cls = ($alignment == 'left') ? 'text-left' : ($alignment == 'right' ? 'text-right' : 'text-center');
    $head_section_classes .= ' ' . $align_cls;
    $head_section_classes .= ($border == 'left') ? ' modern_border_left' : ($border == 'right' ? ' modern_border_right' : ($border == 'bottom' ? ' border_bottom' : ($border == 'h_right' ? ' modern_center_right_border' : ($border == 'h_left' ? ' modern_center_left_border' : ($border == 'h_left_right' ? ' modern_both_border' : ' no_border')))));
    $head_section_classes .= ' modern_' . $random_class . '';

    $subheading = isset($subheading) ? $subheading : '';

    $result .= '<section class="' . esc_attr($head_section_classes) . '">';

    $result .= ($position == 'before' && !empty($subheading)) ? '<span class="modern_sub_head">' . esc_html($subheading) . '</span>' : '';

    $result .= $back_color_style != 'none' ? '<div class="modern_heading_back">' : ''; //add div when background color set
    $result .= '<' . esc_html($html_tag) . '>';
    if ($border == 'h_left' || $border == ' modern_center_right_border' || $border == ' modern_center_left_border' || $border == ' modern_both_border') {
        $result .= '' . $heading . '';
    } else {
        $result .= $heading;
    }
    $result .= '</' . esc_html($html_tag) . '>';
    $result .= $back_color_style != 'none' ? '</div>' : ''; //close div when background color set

    $result .= ($position == 'after' && !empty($subheading)) ? '<span class="modern_sub_head">' . esc_html($subheading) . '</span>' : '';

    $result .= '</section>';

    //Css
    $css = '';
    $css .= '.modern_' . $random_class . '.modern_fancy_heading ' . esc_html($html_tag) . '{';
    $css .= $transformation == 'capitalize' ? 'text-transform: capitalize;'
    : ($transformation == 'uppercase' ? 'text-transform: uppercase;'
        : ($transformation == 'lowercase' ? 'text-transform: lowercase;'
            : 'text-transform: none;'));

    $css .= (!empty($size)) ? 'font-size: ' . esc_html(rtrim($size, 'px')) . 'px;' : '';
    $css .= (!empty($weight)) ? 'font-weight: ' . esc_html($weight) . ';' : '';
    $css .= (!empty($line_height)) ? 'line-height: ' . esc_html(rtrim($line_height, 'px')) . 'px;' : '';
    $css .= (!empty($spacing)) ? 'letter-spacing: ' . esc_html(rtrim($spacing, 'px')) . 'px;' : '';
    $css .= '}';

    //Heading Text Gradient
    $css .= !empty($base_color) ? '.modern_' . $random_class . '.modern_fancy_heading ' . esc_html($html_tag) . '{ color: ' . esc_html($base_color) . '; }' : '';
    $css .= ($apply_on != 'full') ? '.modern_' . $random_class . '.modern_fancy_heading ' . esc_html($html_tag) . ' span{'
    : '.modern_' . $random_class . '.modern_fancy_heading ' . esc_html($html_tag) . '{';
    if ($color_style == 'solid') {
        $css .= (!empty($color)) ? 'color: ' . esc_html($color) . ';' : '';
    } else {
        $grad_values = array();
        $grad_values['type'] = $gradient_type;
        $grad_values['degree'] = $degree;
        $grad_values['color1'] = $grad_color1;
        $grad_values['color2'] = $grad_color2;
        $grad_values['percent1'] = $percent1;
        $grad_values['percent2'] = $percent2;
        $grad_values['apply_on'] = 'text';
        $css .= modern_set_gradient_color($grad_values);
    }
    $css .= '}';
    //Heading Background Gradient
    $css .= '.modern_' . $random_class . ' .modern_heading_back{';
    if ($back_color_style == 'solid') {
        $css .= (!empty($back_color)) ? 'background: ' . esc_html($back_color) . ';' : '';
    } else {
        $grad_values = array();
        $grad_values['type'] = $back_gradient_type;
        $grad_values['degree'] = $back_grad_degree;
        $grad_values['color1'] = $back_color1;
        $grad_values['color2'] = $back_color2;
        $grad_values['percent1'] = $back_percent1;
        $grad_values['percent2'] = $back_percent2;
        $grad_values['apply_on'] = '';
        $css .= modern_set_gradient_color($grad_values);
    }
    $css .= '}';

    //Border
    $css .= '.modern_' . $random_class . '.modern_fancy_heading.' . $align_cls . '.border_bottom ' . esc_html($html_tag) . ':after{';
    $css .= (!empty($border_length)) ? 'width: ' . esc_html(rtrim($border_length, '%')) . '%;' : '';
    $css .= (!empty($border_color)) ? 'border-color: ' . esc_html($border_color) . ';' : '';
    $css .= (!empty($border_width)) ? 'border-width: ' . esc_html(rtrim($border_width, 'px')) . 'px;' : '';
    $css .= '}';

    if ($border == 'h_left_right') {
        $css .= '.modern_' . $random_class . '.modern_both_border ' . esc_html($html_tag) . ':before,.modern_' . $random_class . '.modern_both_border ' . esc_html($html_tag) . ':after{';
        $css .= (!empty($border_length)) ? 'width: ' . esc_html(rtrim($border_length, '%')) . '%;' : '';
        $css .= (!empty($border_color)) ? 'background: ' . esc_html($border_color) . ';' : '';
        $css .= (!empty($border_width)) ? 'height: ' . esc_html(rtrim($border_width, 'px')) . 'px;' : '';
        $css .= '}';
    }

    if ($border == 'h_right' || $border == 'h_left') {
        $css .= '.modern_' . $random_class . '.modern_center_right_border ' . esc_html($html_tag) . ':after{';
        $css .= (!empty($border_color)) ? 'background: ' . esc_html($border_color) . ';' : '';
        $css .= (!empty($border_width)) ? 'height: ' . esc_html(rtrim($border_width, 'px')) . 'px;' : '';
        $css .= (!empty($border_length)) ? 'width: ' . esc_html(rtrim($border_length, '%')) . '%;' : '';
        $css .= '}';
        $css .= '.modern_' . $random_class . '.modern_center_left_border ' . esc_html($html_tag) . ':before{';
        $css .= (!empty($border_color)) ? 'background: ' . esc_html($border_color) . ';' : '';
        $css .= (!empty($border_width)) ? 'height: ' . esc_html(rtrim($border_width, 'px')) . 'px;' : '';
        $css .= (!empty($border_length)) ? 'width: ' . esc_html(rtrim($border_length, '%')) . '%;' : '';
        $css .= '}';
    }

    if ($border == 'left' || $border == 'right') {
        $css .= '.modern_' . $random_class . '.modern_fancy_heading.modern_border_left,.modern_' . $random_class . '.modern_fancy_heading.modern_border_right{';
        $css .= (!empty($border_width)) ? 'border-width: ' . esc_html(rtrim($border_width, 'px')) . 'px;' : '';
        $css .= (!empty($border_color)) ? 'border-color: ' . esc_html($border_color) . ';' : '';
        $css .= '}';
    }

    //Background Image
    if (!empty($back_img)) {
        $src = wp_get_attachment_image_src($back_img, 'full');
        $css .= '.modern_' . $random_class . '.modern_fancy_heading ' . esc_html($html_tag) . '{
			background: url(' . esc_url($src[0]) . ') no-repeat ' . esc_attr($img_align) . ';
			padding-top: 7px;
			padding-bottom: 7px;
			background-size: contain;
		}';
    }
    //if($back_style=='simple'){
    //Heading background Border
    $css .= '.modern_' . $random_class . ' .modern_heading_back{';
    $css .= $head_border == 'on' && !empty($head_border_width) ? 'border: ' . esc_attr(rtrim($head_border_width, 'px')) . 'px ' . esc_attr($border_style) . ' ' . esc_attr($head_border_color) . ';' : '';
    $css .= !empty($border_radius) ? 'border-radius: ' . esc_attr($border_radius) . ';' : '';
    $css .= !empty($padding) ? 'padding: ' . esc_attr($padding) . ';' : '';
    //Shadow
    if ($heading_shadow == 'true') {
        $css .= !empty($shadow_options) ? 'box-shadow: ' . esc_attr($shadow_options) . ';' : '';
    }
    $css .= '}';
    //}

    //Subheading Color
    $css .= !empty($sub_color) ? '.modern_' . $random_class . ' .modern_sub_head{color: ' . esc_attr($sub_color) . ';}' : '';

    global $modern_index_css;
    $modern_index_css[] = $css;
    return $result;
}

/**
 * Modern Buttons
 */
add_shortcode('modern_buttons', 'modern_buttons_view');
function modern_buttons_view($atts, $content)
{
    extract(shortcode_atts(array(
        'btn_label' => 'Click Here',
        'btn_link' => '#',
        'btn_new_tab' => 'off',
        'transformation' => 'capitalize',
        'padding' => '',
        'color_style' => 'solid',
        'back_color' => '',
        'grad_color1' => '',
        'grad_color2' => '',
        'percent1' => '',
        'percent2' => '',
        'gradient_type' => 'vertical',
        'degree' => '',
        'text_color' => '',
        'border' => 'off',
        'border_style' => 'solid',
        'border_width' => '',
        'border_color' => '',
        'border_radius' => '0px 0px 0px 0px',
        'btn_hover' => 'off',
        'ht_color' => '',
        'hb_color' => '',
        'h_border_color' => '',
        'btn_shadow' => '',
        'shadow_options' => '0px 4px 27px 0px #1917177d',
        'font_size' => '',
        'line_height' => '',
        'weight' => '',
        'icon' => '',
        'icon_align' => 'left',
        'icon_color' => '',
        'icon_hover_color' => '',
        'margin' => '',
        'scroll' => '',
        'scroll_id' => '',
    ), $atts));

    $result = $classes = '';
    $random_class = uniqid();
    $classes .= ($transformation == 'uppercase') ? ' text-uppercase' : ($transformation == 'lowercase' ? ' text-lowercase' : ' text-capitalize');
    //$classes .= ($btn_shadow == true) ? ' modern_button_shadow' : '';
    $classes .= ($margin == true) ? ' modern_button_margin' : '';
    $newtab = ($btn_new_tab == 'on') ?: '';
    $btn_link = !empty($btn_link) ? 'href=' . $btn_link . '' : '';
    if ($scroll == true) {
        $btn_link = 'href=#' . $scroll_id . '';
        $classes .= ' modern_scroll_down_to_section';
    }
    $result .= '<a ' . $btn_link . ' class="modern_button ' . esc_attr($classes) . ' modern_' . esc_attr($random_class) . '" ' . esc_attr($newtab) . '>';

    if (!empty($btn_label)) { //This condition will make button as simply icon button
        $result .= !empty($icon) && $icon_align == 'left' ? '<span class="' . esc_attr($icon) . ' modern_btn_icon btn_icn_left"></span>' : '';
        $result .= '<span>' . esc_html($btn_label) . '</span>';
        $result .= !empty($icon) && $icon_align == 'right' ? '<span class="' . esc_attr($icon) . ' modern_btn_icon btn_icn_right"></span>' : '';
    } else {
        $result .= '<span class="' . esc_attr($icon) . '"></span>';
    }

    $result .= '</a>';

    //Css
    $css = '';
    $css .= '.modern_button.modern_' . $random_class . '{';
    if ($color_style == 'solid') {
        $css .= (!empty($back_color)) ? 'background-color: ' . esc_html($back_color) . ';' : '';
    } else {
        $grad_values = array();
        $grad_values['type'] = $gradient_type;
        $grad_values['degree'] = $degree;
        $grad_values['color1'] = $grad_color1;
        $grad_values['color2'] = $grad_color2;
        $grad_values['percent1'] = $percent1;
        $grad_values['percent2'] = $percent2;
        $css .= modern_set_gradient_color($grad_values);
    }

    $css .= (!empty($text_color)) ? 'color: ' . esc_html($text_color) . ';' : '';
    $css .= (!empty($font_size)) ? 'font-size: ' . esc_html(rtrim($font_size, 'px')) . 'px;' : '';
    $css .= (!empty($line_height)) ? 'line-height: ' . esc_html(rtrim($line_height, 'px')) . 'px;' : '';
    $css .= (!empty($weight)) ? 'font-weight: ' . esc_html($weight) . ';' : '';

    if ($border == 'on') {
        $css .= (!empty($border_width)) ? 'border: ' . esc_html(rtrim($border_width, 'px')) . 'px ' . esc_attr($border_style) . ';' : '';
        $css .= (!empty($border_color)) ? 'border-color: ' . esc_html($border_color) . ';' : '';
        $css .= (!empty($border_radius)) ? 'border-radius: ' . esc_html($border_radius) . ';' : '';
    }
    $css .= !empty($padding) ? 'padding: ' . esc_html($padding) . ';' : '';
    //Button Shadow
    if ($btn_shadow == true) {
        $css .= !empty($shadow_options) ? 'box-shadow: ' . esc_attr($shadow_options) . ';' : '';
    }
    $css .= '}';
    //Hover
    if ($btn_hover == 'on') {
        $css .= '.modern_' . $random_class . '.modern_button:hover, .modern_button:focus, .modern_button:active {';
        $css .= !empty($hb_color) ? 'background:' . $hb_color . ';' : '';
        $css .= !empty($ht_color) ? 'color:' . $ht_color . ';' : '';
        $css .= !empty($h_border_color) ? 'border-color:' . $h_border_color . ';' : '';
        $css .= 'outline: none;';
        $css .= '}';
    }

    //Icon
    if (!empty($icon)) {
        $css .= '.modern_' . $random_class . ' .modern_btn_icon{';
        $css .= !empty($icon_color) ? 'color:' . $icon_color . ';' : 'color:#fff';
        $css .= '}';
        //$css .= '.modern_'.$random_class.' .modern_btn_icon{';
        $css .= '.modern_' . $random_class . ':hover .modern_btn_icon, .modern_' . $random_class . ':focus .modern_btn_icon, .modern_' . $random_class . ':active .modern_btn_icon{';
        $css .= !empty($icon_hover_color) ? 'color:' . $icon_hover_color . ';' : 'color:#fff';
        $css .= '}';
    }

    global $modern_index_css;
    $modern_index_css[] = $css;
    return $result;
}

/**
 * Modern Services
 */

add_shortcode('modern_service', 'modern_service_view');
function modern_service_view($atts, $content)
{

    extract(shortcode_atts(array(
        'name' => '',
        'desc' => '',
        'picture' => 'icon',
        'icon_color' => '',
        'pic_image' => '',
        'img_style' => 'none',
        'over_style' => 'style1',
        'divider' => 'off',
        'divider_style' => 'style1',
        'divider_place' => 'above_head',
        'divider_width' => '',
        'divider_color' => '',
        'divider_height' => '',
        'pic_icon' => '',
        'custom_link' => 'off',
        'link_lbl' => '',
        'url' => '',
        'link_color' => '',
        'link_hover_color' => '',
        'box_border' => '',
        'border_width' => '1',
        'box_border_style' => 'solid',
        'border_radius' => '20px 20px 20px 20px',
        'border_color' => '',
        'shadow_options' => '0px 4px 27px 0px #1917177d',
        'ici_border' => '',
        'ici_border_style' => 'solid',
        'ici_border_width' => '1',
        'ici_border_radius' => '20px 20px 20px 20px',
        'ici_border_color' => '',
        'box_color' => '',
        'head_color' => '',
        'text_color' => '',
        'hover_switch' => '',
        'ho_bak_clr' => '',
        'ho_head_clr' => '',
        'ho_txt_clr' => '',
        'ho_divider_clr' => '',
        'ho_icon_clr' => '',
        'ho_bb_clr' => '',
        'ho_icb_clr' => '',
        'alignment' => 'text-center',
    ), $atts));

    if ($divider == 'on') {
        $divider_on = ($divider_style == 'style2') ? '<div class="modern_service_divider modern_border_circle"></div>' : '<div class="modern_service_divider"></div>';
    } else {
        $divider_on = '';
    }

    if ($picture == 'icon') {
        $pic = '<span class="' . esc_html($pic_icon) . '"></span>';
    } else {
        if ($img_style == 'overlay') {
            $src = wp_get_attachment_image_src($pic_image, 'service_overlay_img');
            $pic = '<img src="' . esc_url($src[0]) . '" alt="' . esc_html($name) . '" class="img-fluid">';
            if ($over_style == 'style2') {
                $pic .= '<div class="modern_ser_hover_ovrly"></div>
					<div class="modern_ser_text">';
                $pic .= $divider_place == 'above_head' ? $divider_on : '';
                $pic .= '<h3>' . esc_html($name) . '</h3>';
                $pic .= $divider_place == 'below_head' ? $divider_on : '';
                $pic .= '</div>';
            } else {
                $pic .= '<div class="modern_overlay_text text-center"><div class="modern_service_data">';
                $pic .= $divider_place == 'above_head' ? $divider_on : '';
                $pic .= '<h3>' . esc_html($name) . '</h3>';
                $pic .= $divider_place == 'below_head' ? $divider_on : '';
                $pic .= '</div></div>';
            }
        } else {
            $src = wp_get_attachment_image_src($pic_image, 'thumbnail');
            $pic = '<img src="' . esc_url($src[0]) . '" alt="' . esc_html($name) . '" class="img-fluid">';
        }
    }
    $img_class = ($img_style == 'rounded' ? 'modern_service_round' : ($img_style == 'circular' ? 'modern_service_circle' : ($img_style == 'overlay' ? '' : '')));
    $img_class .= $ici_border == 'true' ? ' modern_service_border' : '';
    if ($img_style == 'overlay') {
        $img_class .= ($over_style == 'style2') ? ' modern_service_hover' : ' modern_over_image';
    }
    $id = uniqid();
    $border_cls = $box_border == true ? ' modern_border_section' : '';
    $result = '<div class="modern_service_' . esc_attr($id) . ' modern_services ' . esc_attr($alignment) . '' . esc_attr($border_cls) . '">
						<div class="modern_service_image ' . esc_attr($img_class) . '">' . $pic . '</div>';

    $result .= $divider == 'on' && $img_style != 'overlay' && $divider_place == 'above_head' ? $divider_on : '';

    if ($img_style != 'overlay') {
        $result .= '<h3>' . esc_html($name) . '</h3>';
        $result .= $divider == 'on' && $img_style != 'overlay' && $divider_place == 'below_head' ? $divider_on : '';
        $result .= '<p>' . wp_kses($desc, array('br' => array())) . '</p>';
        if ($custom_link == 'on') {
            $label = !empty($link_lbl) ? $link_lbl : 'Read More';
            $result .= '<a href="' . esc_url($url) . '" class="modern_service_link">' . $label . ' <i class="fa fa-long-arrow-right"></i></a>';
        }
    }
    $result .= '</div>';
    $css = '';
    if (!empty($head_color) || !empty($head_color)) {
        $css .= '.modern_service_' . esc_attr($id) . ' h3{';
        $css .= !empty($head_color) ? 'color: ' . esc_html($head_color) . ';' : '';
        $css .= '}';
        $css .= '.modern_service_' . esc_attr($id) . ' p{';
        $css .= !empty($text_color) ? 'color: ' . esc_html($text_color) . ';' : '';
        $css .= '}';
    }
    if ($box_border == true) {
        $css .= '.modern_service_' . esc_attr($id) . '.modern_border_section{';
        $css .= !empty($border_width) ? 'border: ' . esc_html(rtrim($border_width, 'px')) . 'px ' . esc_attr($box_border_style) . ' ' . esc_attr($border_color) . ';' : '';
        $css .= !empty($border_radius) ? 'border-radius: ' . esc_html(rtrim($border_radius, 'px')) . 'px;' : '';
        $css .= '}';
        $css .= '.modern_service_' . esc_attr($id) . '.modern_border_section:hover{';
        $css .= !empty($shadow_options) ? 'box-shadow: ' . esc_html($shadow_options) . ';' : '';
        $css .= '}';
    }
    if ($divider == 'on') {
        $css .= '.modern_service_' . esc_attr($id) . ' .modern_service_divider{';
        $css .= !empty($divider_width) ? 'width: ' . esc_html($divider_width) . ';' : '';
        $css .= !empty($divider_height) ? 'height: ' . esc_html($divider_height) . ';' : '';
        $css .= !empty($divider_color) ? 'background: ' . esc_html($divider_color) . ';' : '';
        $css .= $alignment == 'text-left' ? 'margin: 15px 0;' : ($alignment == 'text-right' ? 'margin: 15px 0 15px auto;' : '');
        $css .= '}';
        $css .= '.modern_service_' . esc_attr($id) . ' .modern_border_circle:after{';
        $css .= !empty($divider_color) ? 'background: ' . esc_html($divider_color) . ';' : '';
        $css .= '}';
    }
    //Image/Icon Border
    if ($ici_border == 'true') {
        $css .= '.modern_service_' . esc_attr($id) . ' .modern_service_border{';
        $css .= !empty($ici_border_width) ? 'border: ' . esc_attr(rtrim($ici_border_width, 'px')) . 'px ' . esc_attr($ici_border_style) . ' ' . esc_attr($ici_border_color) . ';' : '';
        $css .= !empty($ici_border_radius) ? 'border-radius: ' . esc_attr($ici_border_radius) . ';' : '';
        $css .= '}';
    }
    //Box Background Color
    if ($img_style != 'overlay') {
        $css .= '.modern_service_' . esc_attr($id) . '{';
        $css .= !empty($box_color) ? 'background: ' . esc_attr($box_color) . ';' : '';
        $css .= !empty($box_color) || !empty($ho_bak_clr) ? 'padding: 45px 30px 30px 30px;' : '';
        $css .= '}';
    } else {
        if ($over_style == 'style1') {
            $css .= '.modern_service_' . esc_attr($id) . ' .modern_overlay_text.text-center{';
            $css .= !empty($box_color) ? 'background: ' . esc_attr($box_color) . ';' : '';
            $css .= '}';
        } else {
            $css .= '.modern_service_' . esc_attr($id) . ' .modern_ser_hover_ovrly{';
            $css .= !empty($box_color) ? 'background: ' . esc_attr($box_color) . ';' : '';
            $css .= '}';
        }
    }
    if ($custom_link == 'on') {
        $css .= !empty($link_color) ? '.modern_service_' . esc_attr($id) . '.modern_services a{ color: ' . esc_attr($link_color) . ' }' : '';
        $css .= !empty($link_hover_color) ? '.modern_service_' . esc_attr($id) . '.modern_services a:hover{ color: ' . esc_attr($link_hover_color) . ' }' : '';
    }
    $css .= !empty($icon_color) ? '.modern_service_' . esc_attr($id) . ' span.fas{color: ' . esc_attr($icon_color) . ';}' : '';

    //********Hover********//
    if ($hover_switch == true) {
        $css .= '.modern_service_' . esc_attr($id) . ':hover:after{';
        $css .= !empty($ho_bak_clr) ? 'background: ' . esc_attr($ho_bak_clr) . ';' : '';
        $css .= $box_border == true && !empty($border_radius) ? 'border-radius: ' . esc_html(rtrim($border_radius, 'px')) . 'px;' : '';
        $css .= '}';
        $css .= '.modern_service_' . esc_attr($id) . ':hover{';
        $css .= !empty($ho_txt_clr) ? 'color: ' . esc_attr($ho_txt_clr) . ';' : '';
        $css .= !empty($ho_bak_clr) ? 'padding: 45px 30px 30px 30px;' : '';
        $css .= '}';
        $css .= '.modern_service_' . esc_attr($id) . ':hover p{';
        $css .= !empty($ho_txt_clr) ? 'color: ' . esc_attr($ho_txt_clr) . ';' : '';
        $css .= '}';
        $css .= '.modern_service_' . esc_attr($id) . ':hover .modern_service_image .fa{';
        $css .= !empty($ho_icon_clr) ? 'color: ' . esc_attr($ho_icon_clr) . ';' : '';
        $css .= '}';
        $css .= '.modern_service_' . esc_attr($id) . ':hover h3,.modern_service_hover:hover .modern_ser_text h3{';
        $css .= !empty($ho_head_clr) ? 'color: ' . esc_attr($ho_head_clr) . ';' : '';
        $css .= '}';
        $css .= '.modern_service_' . esc_attr($id) . ':hover .modern_service_divider,.modern_service_' . esc_attr($id) . ':hover .modern_border_circle:after{';
        $css .= !empty($ho_divider_clr) ? 'background: ' . esc_attr($ho_divider_clr) . ';' : '';
        $css .= '}';
        $css .= '.modern_service_' . esc_attr($id) . '.modern_border_section:hover{';
        $css .= !empty($ho_bb_clr) ? 'border-color: ' . esc_attr($ho_bb_clr) . ';' : '';
        $css .= '}';
        $css .= '.modern_service_' . esc_attr($id) . ':hover .modern_service_border{';
        $css .= !empty($ho_icb_clr) ? 'border-color: ' . esc_attr($ho_icb_clr) . ';' : '';
        $css .= '}';
    }

    global $modern_index_css;
    $modern_index_css[] = $css;
    return $result;
}

/**
 * Modern Boxed Services
 */
add_shortcode('modern_boxedservices', 'modern_boxedservices_view');
function modern_boxedservices_view($atts, $content)
{
    extract(shortcode_atts(array(
        'box_back' => 'color',
        'back_img' => '',
        'back_color' => '',
        'font_color' => '',
        'head_color' => '',
        'service_style' => 'style1',
        'style2_back_color' => '',
        'back_hover_color' => '',
        'head_hover_color' => '',
        'txt_hover_color' => '',
        'divider_color' => '',
        'div_hover_color' => '',
        'divider_height' => '',
        'box_col' => '',
        'box_shadow' => 'true',
    ), $atts));
    $result = '';
    global $service_count, $serviceStyle, $box_column;
    $id = uniqid();
    $serviceStyle = $service_style;
    $box_column = $box_col;
    $ser_cls = $serviceStyle == 'style1' ? ' modern_ser_bg' : '';
    $ser_cls .= ' modern_boxed_' . esc_attr($id) . '';
    $service_count = 1;
    $result .= '<div class="modern_services' . esc_attr($ser_cls) . '">
					<div class="row">';
    $result .= do_shortcode($content);
    $result .= '</div></div>';

    //css
    $css = '';
    $src = wp_get_attachment_image_src($back_img, 'full');
    $css .= '.modern_boxed_' . esc_attr($id) . '.modern_ser_bg{';
    $css .= $box_back == 'image' ? 'background: url(' . esc_url($src[0]) . ');' : 'background: ' . esc_attr($back_color) . ';';
    $css .= 'color:' . $font_color . ';';
    $css .= '}';
    $css .= '.modern_boxed_' . esc_attr($id) . '.modern_ser_bg h3{
				color: ' . $head_color . ';
			}';
    $css .= '.modern_boxed_' . esc_attr($id) . ' .modern_services p{
				color: ' . $font_color . ';
			}';
    $css .= $box_shadow != 'true' ? '.modern_boxed_' . esc_attr($id) . '{ box-shadow: none; }' : '';
    if ($service_style == 'style2') {
        $css .= '.modern_boxed_' . esc_attr($id) . ' .modern_radimodern_service{';
        $css .= !empty($style2_back_color) ? 'background: ' . $style2_back_color . ';' : '';
        $css .= !empty($head_color) ? 'color: ' . $head_color . ';' : '';
        $css .= '}';
        $css .= '.modern_boxed_' . esc_attr($id) . ' .modern_radimodern_service h6{';
        $css .= !empty($head_color) ? 'color: ' . $head_color . ';' : '';
        $css .= '}';
        $css .= '.modern_boxed_' . esc_attr($id) . ' .modern_radimodern_service:hover{';
        $css .= !empty($back_hover_color) ? 'background: ' . $back_hover_color . ';' : '';
        $css .= '}';
        $css .= '.modern_boxed_' . esc_attr($id) . ' .modern_radimodern_service:hover p{';
        $css .= 'color: ' . $txt_hover_color . ';';
        $css .= '}';
        $css .= '.modern_boxed_' . esc_attr($id) . ' .modern_radimodern_service:hover h6,.modern_boxed_' . esc_attr($id) . ' .modern_radimodern_service:hover span{';
        $css .= 'color: ' . $head_hover_color . ';';
        $css .= '}';

        $css .= '.modern_boxed_' . esc_attr($id) . ' .modern_radimodern_service .modern_service_divider{';
        $css .= !empty($divider_color) ? 'background: ' . $divider_color . ';' : '';
        $css .= !empty($divider_height) ? 'height: ' . rtrim($divider_height, 'px') . 'px;' : '';
        $css .= '}';
        $css .= '.modern_boxed_' . esc_attr($id) . ' .modern_radimodern_service:hover .modern_service_divider{';
        $css .= !empty($div_hover_color) ? 'background: ' . $div_hover_color . ';' : '';
        $css .= '}';
    }
    global $modern_index_css;
    $modern_index_css[] = $css;
    return $result;
}
add_shortcode('modern_boxedservice', 'modern_boxedservice_view');
function modern_boxedservice_view($atts, $content)
{
    extract(shortcode_atts(array(
        'picture' => 'icon',
        'pic_image' => '',
        'pic_icon' => '',
        'name' => '',
        'desc' => '',
    ), $atts));
    $result = '';
    global $service_count, $serviceStyle, $box_column;
    if ($serviceStyle == 'style1') {
        $border = (($service_count % 2) == 0) ? '' : ' modern_after_border';
        $result .= '<div class="col-lg-6 col-md-6">
					<div class="modern_services text-center ' . esc_attr($border) . ' modern_ser_spacer">
						<div class="modern_service_image">';
        if ($picture == 'image') {
            $src = wp_get_attachment_image_src($pic_image, 'thumbnail');
            $result .= '<img src="' . esc_url($src[0]) . '" alt="' . esc_attr__('Service', 'modern') . '" class="img-fluid">';
        } else {
            $result .= '<span class="' . esc_attr($pic_icon) . '"></span>';
        }

        $result .= '</div>
						<h3>' . esc_html($name) . '</h3>';
        $result .= !empty($desc) ? '<p>' . esc_html($desc) . '</p>' : '';
        $result .= '</div></div>';
    } else {
        $col = $box_column == '3' ? '4' : ($box_column == '4' ? '3' : '2');
        $col2 = $box_column == '3' || $box_column == '4' ? '6' : '4';

        $result .= '<div class="col-lg-' . esc_attr($col) . ' col-md-' . esc_attr($col2) . '">
			<div class="modern_services modern_radimodern_service text-center">';
        if ($picture == 'image') {
            $src = wp_get_attachment_image_src($pic_image, 'thumbnail');
            $result .= '<img src="' . esc_url($src[0]) . '" alt="' . esc_attr__('Service', 'modern') . '" class="img-fluid">';
        } else {
            $result .= '<span class="' . esc_attr($pic_icon) . '"></span>';
        }
        $result .= '<div class="modern_service_divider"></div>
				<h6>' . esc_html($name) . '</h6>';
        $result .= !empty($desc) ? '<p>' . esc_html($desc) . '</p>' : '';
        $result .= '</div></div>';
    }
    $service_count++;
    return $result;
}

/**
 * Modern Team
 */
add_shortcode('modern_team', 'modern_team_view');
function modern_team_view($atts, $content)
{
    extract(shortcode_atts(array(
        'team_style' => 'style1',
        'columns' => '4',
        'slider' => 'off',
        'slide_scroll' => '',
        'slide_arrow' => '',
        'dots' => '',
        'autoplay' => 'off',
        'speed' => 2000,
        'back_clr' => '',
        'text_clr' => '',
        'hover_color' => '',
        'hb_color' => '',
        'ht_color' => '',
        'overlay_clr' => '',
        'icon_clr' => '',
        'icon_hover_clr' => '',
        'ar_do_clr' => '',
        'ar_do_ho_clr' => '',
        'div_color' => '',
    ), $atts));
    $result = '';

    global $team_clm, $teamStyle, $iconcolors;
    $id = uniqid();
    $team_clm = $columns;
    $teamStyle = $team_style;
    $iconcolors = array('ic' => $icon_clr, 'ich' => $icon_hover_clr, 'div_clr' => $div_color);
    $team_slider_data = json_encode(array('columns' => $columns, 'arrow' => $slide_arrow, 'scrollto' => $slide_scroll, 'dots' => $dots, 'autoplay' => $autoplay, 'speed' => $speed));
    $result .= $slider != 'on' ? '<div class="modern_team_' . $id . ' row">' : '<div class="modern_team_' . $id . '">';
    $result .= ($slider == 'on') ?
    '<input type="hidden" class="team_slider_data" data-team_slider_data="' . esc_attr($team_slider_data) . '">
					<div class="modern_team_slider carousel row">'
    : '';
    $result .= do_shortcode($content);
    $result .= ($slider == 'on') ? '</div>' : '';
    $result .= '</div>';

    //CSS
    $css = '';
    if ($team_style == 'style1' || $team_style == 'style3' || $team_style == 'style4' || $team_style == 'style5') {
        $css .= '.modern_team_' . $id . ' .modern_team_text,.modern_team_' . $id . ' .modern-list-container{';
        $css .= !empty($back_clr) ? 'background: ' . esc_attr($back_clr) . ';' : '';
        $css .= !empty($text_clr) ? 'color: ' . esc_attr($text_clr) . ';' : '';
        $css .= $team_style == 'style3' && !empty($text_clr) ? 'border-color: ' . esc_attr($text_clr) . ';' : '';
        $css .= '}';
        if ($team_style == 'style4') {
            $css .= !empty($overlay_clr) ? '.modern_team_' . $id . ' .modern-list-container .btn-list li .fa{color: ' . esc_attr($text_clr) . ';}' : '';
        }
        if ($team_style == 'style5') {
            $css .= !empty($overlay_clr) ? '.modern_team_section.modern_team_fulloverlay:after{background: ' . esc_attr($overlay_clr) . ';}' : '';
        }
        if ($hover_color == 'true' && $team_style != 'style4') {
            $css .= '.modern_team_' . $id . ' .modern_team_section:hover .modern_team_text{';
            $css .= !empty($hb_color) ? 'background: ' . esc_attr($hb_color) . ';' : '';
            $css .= !empty($ht_color) ? 'color: ' . esc_attr($ht_color) . ';' : '';
            $css .= $team_style == 'style3' && !empty($ht_color) ? 'border-color: ' . esc_attr($ht_color) . ';' : '';
            $css .= '}';
        }
    } else {
        $css .= '.modern_team_' . $id . ' .modern_team_overlay:after{';
        $css .= !empty($overlay_clr) ? 'background: ' . esc_attr($overlay_clr) . ';' : '';
        $css .= '}';
        $css .= '.modern_team_' . $id . ' .modern_team_text{';
        $css .= !empty($text_clr) ? 'color: ' . esc_attr($text_clr) . ';' : '';
        $css .= '}';
    }
    if ($slide_arrow == 'true' || $dots = "true") {
        $css .= '.modern_team_' . $id . ' .slick-prev, .modern_team_' . $id . ' .slick-next{';
        $css .= !empty($ar_do_clr) ? 'background: ' . esc_attr($ar_do_clr) . ';' : '';
        $css .= '}';
        $css .= '.modern_team_' . $id . ' .slick-prev:before, .modern_team_' . $id . ' .slick-next:before{';
        $css .= !empty($icon_clr) ? 'color: ' . esc_attr($icon_clr) . ';' : '';
        $css .= '}';
        $css .= '.modern_team_' . $id . ' .slick-prev:hover:before, .modern_team_' . $id . ' .slick-next:hover:before{';
        $css .= !empty($icon_hover_clr) ? 'color: ' . esc_attr($icon_hover_clr) . ';' : '';
        $css .= '}';
        $css .= '.modern_team_' . $id . ' .slick-dots li.slick-active button:before{';
        $css .= !empty($ar_do_clr) ? 'color: ' . esc_attr($ar_do_clr) . ';' : '';
        $css .= '}';
        $css .= '.modern_team_' . $id . ' .slick-prev:hover, .modern_team_' . $id . ' .slick-next:hover{';
        $css .= !empty($ar_do_ho_clr) ? 'background: ' . esc_attr($ar_do_ho_clr) . ';' : '';
        $css .= '}';
        $css .= '.modern_team_' . $id . ' .slick-dots li.slick-active button:hover:before{';
        $css .= !empty($ar_do_ho_clr) ? 'color: ' . esc_attr($ar_do_ho_clr) . ';' : '';
        $css .= '}';
    }

    global $modern_index_css;
    $modern_index_css[] = $css;
    return $result;
}
add_shortcode('modern_team_member', 'modern_team_member_view');
function modern_team_member_view($atts, $content)
{
    extract(shortcode_atts(array(
        'image' => '',
        'name' => '',
        'designation' => '',
        'facebook' => '',
        'twitter' => '',
        'instagram' => '',
        'linkedin' => '',
        'flicker' => '',
        'youtube' => '',
        'skype' => '',
        'pinterest' => '',
        'vimeo' => '',
        'custom_link' => '',
        'btn_back_clr' => '',
        'btn_txt_clr' => '',
        'link_lbl' => '',
        'url' => '',
    ), $atts));
    $result = '';
    global $team_clm, $teamStyle, $iconcolors;
    $id = uniqid();
    $team_cls = 'modern_team_section';
    $team_cls .= ($teamStyle == 'style1') ? ''
    : ($teamStyle == 'style2' ? ' modern_team_overlay'
        : ($teamStyle == 'style3' ? ' modern_bottom_team'
            : ($teamStyle == 'style4' ? ' modern_ver_team'
                : ($teamStyle == 'style5' ? ' modern_team_fulloverlay'
                    : ''))));
    $col = $team_clm == '3' ? 4 : 3;
    $result .= '<div class="col-sm-6 col-lg-' . $col . ' col-md-4">
				<div class="modern_member_' . esc_attr($id) . ' ' . esc_attr($team_cls) . '">
					<div class="modern_team_img">';
    $src = wp_get_attachment_image_src($image, 'modern_team_img');
    if (!empty($src[0])) {
        $img_src = $team_clm == '3' ? $src[0] : aq_resize($src[0], 268);
    } else { $img_src = '';}

    $result .= '<img src="' . esc_url($img_src) . '" alt="' . esc_html($name) . '" class="img-fluid">';
    $result .= '</div>
					<div class="modern_team_text">';
    $social = array('facebook' => $facebook, 'twitter' => $twitter, 'instagram' => $instagram, 'linkedin' => $linkedin, 'flicker' => $flicker, 'youtube' => $youtube, 'skype' => $skype, 'pinterest' => $pinterest, 'vimeo' => $vimeo);

    $result .= $teamStyle == 'style2' ? modern_team_social_icons('modern_team_icon', $social) : '';
    $result .= $teamStyle == 'style3' ? '<div class="modern_tm_left">' : '';
    $result .= '<h3 class="modern_tem_mem">' . esc_html($name) . '</h3>
								<h4 class="modern_tem_desig">' . esc_html($designation) . '</h4>';
    $result .= $custom_link == 'on' && $teamStyle == 'style2'
    ? '<a href="' . esc_url($url) . '" class="modern_anchor">' . esc_html($link_lbl) . '</a>' : '';
    $result .= $teamStyle == 'style3' ? '</div>' : '';
    $result .= $teamStyle == 'style3' ? modern_team_social_icons('modern_team_icon', $social) : '';
    $result .= '</div>';
    if ($teamStyle == 'style4') {
        $result .= '<div class="modern-list-container">';
        $result .= modern_team_social_icons('btn-list', $social);
        $result .= '</div>';
    }
    if ($teamStyle == 'style5') {
        $result .= '<div class="modern_overlaydiv">
								<h3>' . esc_html($name) . '</h3>
								<p>' . esc_html($designation) . '</p>';
        $result .= modern_team_social_icons('', $social);
        $result .= $custom_link == 'on' ? '<a href="' . esc_url($url) . '" class="modern_anchor">' . esc_html($link_lbl) . '</a>' : '';
        $result .= '</div>';
    }
    $result .= '</div>
			</div>';
    $css = '';
    $css .= '.modern_member_' . esc_attr($id) . '.modern_team_overlay .modern_team_text a.modern_anchor,.modern_member_' . esc_attr($id) . '.modern_team_fulloverlay .modern_overlaydiv .modern_anchor{';
    $css .= !empty($btn_back_clr) ? 'background: ' . $btn_back_clr . ';' : '';
    $css .= !empty($btn_txt_clr) ? 'color: ' . $btn_txt_clr . ';' : '';
    $css .= '}';

    $css .= '.modern_member_' . esc_attr($id) . ' .modern_team_text ul.modern_team_icon li a, .modern_member_' . esc_attr($id) . ' .modern-list-container a,.modern_team_section.modern_team_fulloverlay .modern_overlaydiv ul li a{';
    $css .= !empty($iconcolors['ic']) ? 'color: ' . esc_attr($iconcolors['ic']) . ';' : '';
    $css .= !empty($iconcolors['ic']) ? 'border-color: ' . esc_attr($iconcolors['ic']) . ';' : '';
    $css .= '}';

    $css .= '.modern_member_' . esc_attr($id) . ' .modern_team_text ul.modern_team_icon li a:hover,.modern_member_' . esc_attr($id) . ' .modern-list-container a:hover,.modern_team_section.modern_team_fulloverlay .modern_overlaydiv ul li a:hover{';
    $css .= !empty($iconcolors['ich']) ? 'color: ' . esc_attr($iconcolors['ich']) . ';' : '';
    $css .= !empty($iconcolors['ich']) ? 'border-color: ' . esc_attr($iconcolors['ich']) . ';' : '';
    $css .= '}';

    if ($teamStyle == 'style2' || $teamStyle == "style5") {
        $css .= '.modern_member_' . $id . '.modern_team_fulloverlay .modern_overlaydiv p:after,.modern_member_' . $id . '.modern_team_overlay .modern_team_text h3.modern_tem_mem:after{';
        $css .= !empty($iconcolors['div_clr']) ? 'background: ' . esc_attr($iconcolors['div_clr']) . ';' : '';
        $css .= '}';
    }

    global $modern_index_css;
    $modern_index_css[] = $css;
    return $result;
}

/**
 * Modern Countdown
 */
add_shortcode('modern_countdown', 'modern_countdown_view');
function modern_countdown_view($atts, $content)
{
    extract(shortcode_atts(array(
        'styles' => 'style1',
        'date' => '',
        'time' => '',
        'period' => 'am',
        'back_color' => '',
        'text_color' => '',
        'label_color' => '',
        'border_color' => '',
    ), $atts));

    $santizedate = array();
    if (!empty($date)) {
        $getDate = explode('/', $date);
        $santizedate['day'] = $getDate[0];
        $santizedate['month'] = $getDate[1];
        $santizedate['year'] = $getDate[2];
    }
    $santizedate['zone'] = '-4';
    $targetDate = json_encode($santizedate);

    $autoUpdate['in'] = 'disable';
    $autoUpdate['updateTime'] = '';
    $autoData = json_encode($autoUpdate);

    if (!empty($time)) {
        if ($period != 'am') {
            $time_array = explode(":", $time);
            $time = ($time_array[0] + 12);
            $time .= '/' . $time_array[1];
        } else {
            $time_array = explode(":", $time);
            $time = $time_array[0];
            $time .= isset($time_array[1]) ? '/' . $time_array[1] : '';
        }
    }
    $style_cls = ($styles == 'style2' ? 'modern_countdown_style1' : ($styles == 'style3' ? 'modern_countdown_style2' : ($styles == 'style4' ? 'modern_countdown_style3' : ($styles == 'style5' ? 'modern_countdown_style4' : 'modern_countdown_style'))));
    $color_cls = $styles == 'style5' ? 'style5_countdown' : 'all4_countdown';
    $result = '';
    $id = uniqid();
    $result .= '<div class="modern_countdown_wrapper ' . esc_attr($style_cls) . ' modern_contdown_' . esc_attr($id) . '">
				<input type="hidden" class="counter_date_time" data-date="' . esc_attr($targetDate) . '" data-time="' . esc_attr($time) . '">
					<div class="ce-countdown ce-countdown--theme-1">
						<div class="ce-col"><span class="ce-days ' . esc_attr($color_cls) . '"></span> <span class="ce-days-label countdown_label"></span></div>
						<div class="ce-col"><span class="ce-hours ' . esc_attr($color_cls) . '"></span> <span class="ce-hours-label countdown_label"></span></div>
						<div class="ce-col"><span class="ce-minutes ' . esc_attr($color_cls) . '"></span> <span class="ce-minutes-label countdown_label"></span></div>
						<div class="ce-col"><span class="ce-seconds ' . esc_attr($color_cls) . '"></span> <span class="ce-seconds-label countdown_label"></span></div>
					</div>
				</div>';
    wp_enqueue_script('modern-counter');

    $css = '';
    if ($styles == 'style2' || $styles == 'style3') {
        $cls = '.modern_contdown_' . esc_attr($id) . ' .all4_countdown';
        $css .= '' . $cls . ',' . $cls . ' .style5_countdown span{';
        $css .= !empty($back_color) ? 'background: ' . $back_color . ';' : '';
        $css .= !empty($text_color) ? 'color: ' . $text_color . ';' : '';
        $css .= $styles == 'style2' && !empty($border_color) ? 'border-color: ' . $border_color . ';' : '';
        $css .= '}';
        $css .= !empty($border_color) ? '.modern_contdown_' . esc_attr($id) . '.modern_countdown_style2 .all4_countdown:before{ border-color: ' . $border_color . ' }' : '';
    } else {
        $css .= '.modern_contdown_' . esc_attr($id) . ' .all4_countdown,.modern_contdown_' . esc_attr($id) . ' .style5_countdown span{';
        $css .= !empty($back_color) ? 'background: ' . $back_color . ';' : '';
        $css .= !empty($text_color) ? 'color: ' . $text_color . ';' : '';
        $css .= '}';
    }
    $css .= !empty($label_color) ? '.modern_contdown_' . esc_attr($id) . ' .countdown_label {color: ' . $label_color . ';}' : '';
    global $modern_index_css;
    $modern_index_css[] = $css;

    return $result;
}

/**
 * Modern Portfolio
 */
add_shortcode('modern_portfolio', 'modern_portfolio_view');
function modern_portfolio_view($atts, $content)
{
    extract(shortcode_atts(array(
        'post_number' => '',
        'port_style' => 'boxed',
        'category' => 'all',
        'columns' => '4',
        'overlay_style' => 'with_icons',
        'filter' => '',
        'link' => '',
        'popup' => '',
        'space' => '',
        'overlay_color' => '',
        'btn_back_color' => '',
        'btn_text_color' => '',
        'btn_back_hov_clr' => '',
        'btn_text_hov_clr' => '',
        'border' => '',
        'border_color' => '',
        'border_color_hover' => '',
        'border_radius' => '',
        'head_back' => '',
        'head_clr' => '',
        'img_brd_clr' => '',
    ), $atts));
    $result = '';

    wp_enqueue_style('magnific-css');
    wp_enqueue_script('isotop');
    wp_enqueue_script('magnific-popup');

    $col = ($columns == '2') ? '6' : ($columns == '3' ? '4' : '3');
    if ($port_style == 'masonry') {
        $classes = ($space == true) ? 'modern_left_padder_15 modern_right_padder_15 modern_btm_marger30' : '';
        $responsive_class = ' modern_masonry_wrapper';
    } elseif ($port_style == 'boxed') {
        $classes = ($space == true) ? 'modern_left_padder_15 modern_right_padder_15 modern_btm_marger30' : 'modern_left_padder modern_right_padder';
        $responsive_class = '';
    } else {
        $classes = ($space == true) ? 'modern_btm_marger30' : '';
        $responsive_class = '';
    }

    if ($filter == true) {
        $classes .= ' id_filter_item all';
        $terms = get_terms('port_cat');
        $result .= '<div class="modern_filter_menu">
							<ul>';
        $count = 1;
        $result .= '<li data-filter=".all" class="active">All</li>';
        foreach ($terms as $cat) {
            ///$active = ($count==1) ? 'active' : '';
            $result .= '<li data-filter=".' . esc_attr($cat->slug) . '">' . esc_attr($cat->name) . '</li>';
            $count++;
        }
        $result .= '</ul>
						</div>';
    }

    $result .= ($filter == true) ? '<div class="modern_grid_filter">' : '';

    $result .= ($port_style == 'masonry') ? '<div class="modern_grid"><div class="modern_gal_wrapper' . esc_attr($responsive_class) . '" data-port_style="' . esc_attr($port_style) . '">' : '<div class="modern_gal_wrapper" data-port_style="' . esc_attr($port_style) . '"><div class="row modern_grid_wrapper">';

    $args = array('post_type' => 'modern_portfolio', 'posts_per_page' => !empty($post_number) ? $post_number : '');
    if ($category != 'all') {
        $args = array(
            'tax_query' => array(
                array(
                    'taxonomy' => 'port_cat',
                    'field' => 'slug',
                    'terms' => $category,
                ),
            ),
        );
    }

    $loop = new WP_Query($args);
    //print_r($loop);
    if ($loop->have_posts()):
        global $post;
        $count = 1;
        while ($loop->have_posts()): $loop->the_post();

            if ($count == 6) {$count = 1;}

            $cat_slug = '';
            if ($filter == true) {
                $cats = get_the_terms($post->ID, 'port_cat');
                if (!empty($cats)) {
                    foreach ($cats as $cat) {
                        $cat_slug .= $cat->slug . ' ';
                    }
                }

            }

            if ($port_style == 'boxed') {
                $img_src = wp_get_attachment_image_src(get_post_thumbnail_id(), 'modern_portfolio_img');
                if (!empty($img_src)) {
                    $src = $columns == '3' ? aq_resize($img_src[0], 644) : ($columns == '4' ? aq_resize($img_src[0], 483) : $img_src[0]);
                } else { $src = '';}

            } elseif ($port_style == 'masonry') {
            if ($count % 2 == 0 || $count == 5) {
                $src = wp_get_attachment_image_src(get_post_thumbnail_id(), 'modern_portfolio_mas_img1')[0];
            } else {
                $src = wp_get_attachment_image_src(get_post_thumbnail_id(), 'modern_portfolio_mas_img2')[0];
            }
        } else {
            $src = wp_get_attachment_image_src(get_post_thumbnail_id(), 'thumbnail')[0];
        }

        $pop_img = wp_get_attachment_image_src(get_post_thumbnail_id(), 'full')[0];
        $result .= ($port_style == 'boxed') ? '<div class="col-xs-12 col-sm-12 col-md-6 col-lg-' . esc_attr($col) . ' ' . esc_attr($classes) . ' ' . esc_attr($cat_slug) . '">' : ($port_style == 'masonry' ? '<div class="element-item ' . esc_attr($classes) . ' ' . esc_attr($cat_slug) . '">' : '<div class="col-xs-12 col-sm-12 col-md-6 col-lg-6 modern_btm_marger30 ' . esc_attr($classes) . ' ' . esc_attr($cat_slug) . '">');

        $div_cls = $overlay_style == 'with_content' ? ' modern_only_content' : '';
        $div_cls .= $port_style == 'list_view' ? ' modern_inlinestyle' : '';

        $result .= '<div class="modern_gal_box' . esc_attr($div_cls) . '">
										<div class="modern_gallery_img">
											<img src="' . esc_url($src) . '" alt="' . esc_attr(get_the_title()) . '" class="img-fluid" />';
        if ($port_style != 'list_view') {
            $result .= '<div class="modern_gal_icon">';
            if ($overlay_style == 'with_content') {
                $result .= '<a href="' . get_the_permalink() . '"><img src="' . plugin_dir_url(__FILE__) . 'images/gallery_arrow.png" alt="' . esc_attr__('Image Missing', 'modern') . '" ></a>';
            } else {
                $result .= ($link == false) ? '<a href="' . get_the_permalink() . '"><i class="fa fa-link" aria-hidden="true"></i></a>' : '';
                $result .= ($popup == false) ? '<span class="modern_gal_zoom"><a href="' . esc_url($pop_img) . '"><i class="fa fa-plus" aria-hidden="true"></i></a></span>' : '';
            }
            $result .= '</div>';
        }

        if ($overlay_style == 'with_content') {
            $result .= '<div class="modern_gal_data">
													<h3><a href="' . get_the_permalink() . '">' . esc_html(get_the_title()) . '</a></h3>
													<p>' . esc_html(wp_trim_words(get_the_content(), 15, '.')) . '</p>
												</div>';
        }
        $result .= $port_style != 'list_view' ? '<div class="modern_gal_overlay"></div>' : '';
        $result .= '</div>';
        if ($port_style == 'list_view') {
            $result .= '<div class="modern_gal_data">
													<h3><a href="' . get_the_permalink() . '">' . esc_html(get_the_title()) . '</a></h3>
													<p>' . esc_html(wp_trim_words(get_the_content(), 11, '...')) . '</p>
												</div>'; //
        }
        $result .= '</div>
							</div>';
        $count++;
    endwhile;
    wp_reset_query();
    endif;
    $result .= ($port_style == 'masonry') ? '</div></div>' : '</div></div>';

    $result .= ($filter == true) ? '</div>' : ''; //Filter div end <div class="modern_grid_filter">

    $css = '';
    if ($filter == 'true') {
        $css .= '.modern_filter_menu ul li{';
        $css .= !empty($btn_back_color) ? 'background-color: ' . esc_html($btn_back_color) . ';' : '';
        $css .= !empty($btn_text_color) ? 'color: ' . esc_html($btn_text_color) . ';' : '';
        $css .= '}';
        $css .= '.modern_filter_menu ul li:hover,.modern_filter_menu ul li.active{';
        $css .= !empty($btn_back_hov_clr) ? 'background-color: ' . esc_html($btn_back_hov_clr) . ';' : '';
        $css .= !empty($btn_text_hov_clr) ? 'color: ' . esc_html($btn_text_hov_clr) . ';' : '';
        $css .= $border == 'on' ? 'border-color: ' . esc_html($border_color_hover) . ';' : '';
        $css .= '}';
    }

    if ($border == 'on') {
        $css .= '.modern_filter_menu ul li{';
        $css .= !empty($border_color) ? 'border-color: ' . esc_html($border_color) . ';' : '';
        $css .= !empty($border_radius) ? 'border-radius: ' . esc_html($border_radius) . ';' : 'border-radius: 0px 0px 0px 0px';
        $css .= '}';
    }

    if ($port_style == 'list_view') {
        $css .= '.modern_gal_box.modern_inlinestyle .modern_gal_data h3{';
        $css .= !empty($head_back) ? 'background: ' . esc_html($head_back) . ';' : '';
        $css .= '}';
        $css .= '.modern_gal_box.modern_inlinestyle .modern_gal_data h3 a,.modern_gal_box.modern_inlinestyle .modern_gal_data h3{';
        $css .= !empty($head_clr) ? 'color: ' . esc_html($head_clr) . ';' : '';
        $css .= '}';
        $css .= '.modern_gal_box.modern_inlinestyle .modern_gallery_img img{';
        $css .= !empty($img_brd_clr) ? 'border-color: ' . esc_html($img_brd_clr) . ';' : '';
        $css .= '}';
    }

    $css .= !empty($overlay_color) ? '.modern_gal_overlay{background: ' . esc_html($overlay_color) . ';}' : '';

    global $modern_index_css;
    $modern_index_css[] = $css;

    return $result;
}

/**
 * Modern Events
 */
add_shortcode('modern_events', 'modern_events_view');
function modern_events_view($atts, $content)
{
    extract(shortcode_atts(array(
        'filter' => '',
        'post_number' => '',
        'subheading' => '',

        'btn_txt' => '',
        'bb_color' => '',
        'bt_color' => '',
        'btn_radius' => '',

        'tab_color' => '',
        'tab_txt' => '',
        'title_clr' => '',
        'txt_clr' => '',
    ), $atts));

    $result = '';
    $id = uniqid();
    $terms = get_terms('event_cat');
    $btn_txt = !empty($btn_txt) ? $btn_txt : 'Read More';
    if ($filter == true) {
        $result .= '<ul class="nav nav-tabs modern_events modern_tab_' . $id . '" id="modern_event_tab" role="tablist">
					<input type="hidden" class="modern_number_events" data-btn_text="' . esc_attr($btn_txt) . '" value="' . esc_attr($post_number) . '">';
        $count = 1;
        foreach ($terms as $cat) {
            $active = ($count == 1) ? ' active' : '';
            $result .= '<li class="nav-item">
							<a class="nav-link' . esc_attr($active) . '" id="' . esc_attr($cat->slug) . '-tab" data-toggle="tab" href="#' . esc_attr($cat->slug) . '" role="tab" aria-controls="' . esc_attr($cat->slug) . '" aria-selected="true"><span class="modern_number">' . esc_attr($cat->name) . '</span><span class="modern_desc_count"> ' . esc_html($subheading) . '</span></a>
					  </li>';
            $count++;
        }
        $result .= '</ul>';
    }
    $cats = get_terms('event_cat');
    $args = array(
        'post_type' => 'modern_event',
        'posts_per_page' => $post_number,
    );
    if ($filter == true) {
        $args['tax_query'] = array(
            array(
                'taxonomy' => 'event_cat',
                'field' => 'slug',
                'terms' => !empty($cats[0]) ? $cats[0]->slug : '',
            ),
        );
    }
    $loop = new WP_Query($args);
    if ($loop->have_posts()):
        $count = 1;

        $result .= '<div class="tab-content"><div class="tab-pane fade show active" id="' . esc_attr($terms[0]->slug) . '" role="tabpanel" aria-labelledby="' . esc_attr($terms[0]->slug) . '-tab">';

        while ($loop->have_posts()): $loop->the_post();
            global $post;
            $terms = get_the_terms($post->ID, 'event_cat');
            $active = ($count == 1) ? ' active' : '';
            $event_meta = function_exists('redux_post_meta') ? redux_post_meta("modern_options", $post->ID) : '';
            $src = wp_get_attachment_image_src(get_post_thumbnail_id($post->ID), 'modern_event_img');
            $sec = strtotime($event_meta['modern_event_date']);
            $date = !empty($sec) ? date("l, d F", $sec) : '';
            $result .= '<div class="modern_event_section">
													<div class="row">';
            if ($count % 2 != 0) {
                $result .= '<div class="col-lg-6 col-md-6 padder_right0">
																	<img src="' . esc_url($src[0]) . '" alt="' . get_the_title() . '" class="img-fluid"/>
																	</div>
																	<div class="col-lg-6 col-md-6 padder_left0">
																		<div class="modern_event_text modern_border_left">
																			<h2>' . get_the_title() . '</h2>
																			<ul>';
                $result .= !empty($event_meta['modern_event_address']) ? '<li><i class="fas fa-map-marker-alt"></i>' . $event_meta['modern_event_address'] . '</li>' : '';
                $result .= !empty($date) ? '<li><i class="far fa-calendar-alt"></i>' . $date . '</li>' : '';
                $result .= !empty($event_meta['modern_event_time']) ? '<li><i class="fa fa-clock"></i>' . $event_meta['modern_event_time'] . '</li>' : '';
                $result .= '</ul>
																			<p>' . get_the_excerpt() . '</p>
																			<a href="' . get_the_permalink() . '" class="modern_button">' . esc_html($btn_txt) . '</a>
																		</div>
																	</div>';
            } else {
                $result .= '<div class="col-lg-6 col-md-6 padder_right0">
																		<div class="modern_event_text modern_border_right">
																			<h2>' . get_the_title() . '</h2>
																			<ul>';
                $result .= !empty($event_meta['modern_event_address']) ? '<li><i class="fas fa-map-marker-alt"></i>' . $event_meta['modern_event_address'] . '</li>' : '';
                $result .= !empty($date) ? '<li><i class="fa fa-calendar"></i>' . $date . '</li>' : '';
                $result .= !empty($event_meta['modern_event_time']) ? '<li><i class="fa fa-clock"></i>' . $event_meta['modern_event_time'] . '</li>' : '';
                $result .= '</ul>
																			<p>' . get_the_excerpt() . '</p>
																			<a href="' . get_the_permalink() . '" class="modern_button">' . esc_html($btn_txt) . '</a>
																		</div>
																	</div>
																	<div class="col-lg-6 col-md-6 padder_left0">
																		<img src="' . esc_url($src[0]) . '" alt="' . get_the_title() . '" class="img-fluid"/>
																	</div>';
            }

            $result .= '</div></div>';
            $count++;
        endwhile;
        $result .= '</div></div>';
        wp_reset_postdata();
    endif;
    $css = '';
    $css .= '.modern_tab_' . $id . '.modern_events li a.active .modern_desc_count{';
    $css .= !empty($tab_color) ? 'background-color: ' . $tab_color . ';' : '';
    $css .= !empty($tab_txt) ? 'color: ' . $tab_txt . ';' : '';
    $css .= '}';

    $css .= '.modern_tab_' . $id . '.modern_events li a.active .modern_number,.modern_event_text ul li i{';
    $css .= !empty($tab_color) ? 'color: ' . $tab_color . ';' : '';
    $css .= '}';
    $css .= '.modern_event_text h2{';
    $css .= !empty($title_clr) ? 'color: ' . $title_clr . ';' : '';
    $css .= '}';
    $css .= '.modern_event_text p{';
    $css .= !empty($txt_clr) ? 'color: ' . $txt_clr . ';' : '';
    $css .= '}';

    $css .= '.modern_border_left,.modern_border_right{';
    $css .= !empty($tab_color) ? 'border-color: ' . $tab_color . ';' : '';
    $css .= '}';

    //Button
    $css .= '.modern_event_text a.modern_button{';
    $css .= !empty($bb_color) ? 'background-color: ' . $bb_color . ';' : '';
    $css .= !empty($bt_color) ? 'color: ' . $bt_color . ';' : '';
    $css .= !empty($btn_radius) ? 'border-radius: ' . $btn_radius . ';' : '';
    $css .= '}';

    global $modern_index_css;
    $modern_index_css[] = $css;
    return $result;
}

/**
 * Modern Image
 */
add_shortcode('modern_image', 'modern_image_view');
function modern_image_view($atts, $content)
{
    extract(shortcode_atts(array(
        'image' => '',
        'img_link' => '',
        'new_tab' => '',
        'image_radius' => '',
        'overlay' => 'off',
        'overlay_color' => '',
        'opacity' => '0.5',
        'background' => 'off',
        'back_color' => '',
        'backr_opacity' => '',
        'back_style' => 'modern_top_left',
        'back_border' => 'off',
        'border_width' => '1',
        'border_color' => '',
    ), $atts));
    $result = '';
    $id = uniqid();
    $url = !empty($image) ? wp_get_attachment_image_src($image, "full") : array();
    $border_style = $background == 'on' ? $back_style : '';
    $result .= '<div class="modern_img_design ' . $border_style . ' modern_bg_opacity modern_img_border modern_image_' . $id . '">';
    if (!empty($img_link)) {
        $new_tab = $new_tab == true ?: '';
        $result .= '<a href="' . esc_url($img_link) . '" ' . esc_attr($new_tab) . '><img src="' . esc_url($url[0]) . '" class="img-fluid" alt="' . esc_attr__('Image Missing', 'modern') . '" />';
        $result .= ($overlay == 'on') ? '<div class="modern_img_overlay"></div>' : '';
        $result .= '</a>';
    } elseif (!empty($url)) {
        $result .= '<img src="' . esc_url($url[0]) . '" alt="' . esc_attr__('Image Missing', 'modern') . '" class="img-fluid"/>';
        $result .= ($overlay == 'on') ? '<div class="modern_img_overlay"></div>' : '';
    }

    $result .= '</div>';
    $css = '';
    $css .= '.modern_image_' . $id . ' img,.modern_image_' . $id . '.modern_img_design:after{';
    $css .= (!empty($image_radius)) ? 'border-radius: ' . esc_html($image_radius) . ';' : '';
    $css .= '}';
    if ($background == 'on') {
        $css .= '.modern_image_' . $id . '.modern_img_design:after {';
        $css .= 'display:block;';
        $css .= !empty($back_color) ? 'background: ' . $back_color . ';' : '';
        $css .= !empty($backr_opacity) ? 'opacity: ' . $backr_opacity . ';' : '';
        $css .= ($back_border == 'on' && !empty($border_width)) ? 'border: ' . rtrim($border_width, 'px') . 'px solid;' : '';
        $css .= ($back_border == 'on' && !empty($border_color)) ? 'border-color: ' . $border_color . ';' : '';
        $css .= '}';
    }

    $css .= $overlay == 'on' && !empty($overlay_color) ? '.modern_image_' . $id . '.modern_img_design .modern_img_overlay{ background: ' . $overlay_color . '; opacity: ' . $opacity . '; border-radius: ' . esc_html($image_radius) . ';}' : '';

    global $modern_index_css;
    $modern_index_css[] = $css;
    return $result;
}

/**
 * Modern Video With Image
 */
add_shortcode('modern_shaped_img', 'modern_shaped_img_view');
function modern_shaped_img_view($atts, $content)
{
    extract(shortcode_atts(array(
        'image' => '',
        'shape_style' => 'none',
        'image_radius' => '',
        'overlay' => 'off',
        'overlay_color' => '',
        'opacity' => '0.5',
        'box_shadow' => '',
        'shadow_options' => '',

        'play_btn' => 'on',
        'btn_size' => 'small',
        'icon_type' => 'default',
        'icon' => '',
        'btn_actn' => 'vid_pop',
        'vid_link' => '',
        'autoplay' => '',
        'popup' => '',
        'custom_link' => '',

        'btn_style' => 'style1',
        'btn_back_color' => '',
        'btn_icon_color' => '',
        'btn_border_color' => '',

        'hover_color' => '',
        'hb_color' => '',
        'hi_color' => '',
        'hbord_color' => '',
    ), $atts));

    $result = '';
    $id = uniqid();

    $btn_css = array();
    $btn_css['id'] = $id;
    $btn_css['play_btn'] = $play_btn;
    $btn_css['btn_style'] = $btn_style;
    $btn_css['btn_back_color'] = $btn_back_color;
    $btn_css['btn_icon_color'] = $btn_icon_color;
    $btn_css['btn_border_color'] = $btn_border_color;
    $btn_css['hover_color'] = $hover_color;
    $btn_css['hb_color'] = $hb_color;
    $btn_css['hi_color'] = $hi_color;
    $btn_css['hbord_color'] = $hbord_color;

    $options = array();
    $options['id'] = $id;
    $options['size'] = $btn_size;
    $options['icon_type'] = $icon_type;
    $options['icon'] = $icon;
    $options['action'] = $btn_actn;
    $options['cust_link'] = $custom_link;
    $options['style'] = $btn_style;
    $options['act_cls'] = 'modern_pop_video_btn';
    $options['play_btn'] = $play_btn;

    $src = wp_get_attachment_image_src($image, 'full');
    $shap_cls = ($shape_style == 'style2') ? 'modern_img_4side' : ($shape_style == 'style3' ? 'modern_img_3side' : ($shape_style == 'style1' ? 'modern_img_2side' : ''));
    if ($btn_actn == 'inline') {
        $vid = $vid_link . '?enablejsapi=1';
        $rand = rand();
        $result .= '<div class="modern_inline_video_iframe" >
				<div class="usiv_iframe" data-id="modern_' . $rand . '">
					<iframe id="modern_' . $rand . '" class="embed-responsive-item" src="' . esc_url($vid) . '" frameborder="0" allowfullscreen=""></iframe>
				</div>
				<div class="usiv_overlay">
					<img class="usiv_image" src="' . esc_url($src[0]) . '" alt="' . esc_attr__('Image Missing', 'modern') . '" />';
        $result .= modern_play_button($options); //play button
        $result .= '</div>
			</div>';
    } else {
        $vid = $autoplay == true ? $vid_link . '?autoplay=1' : $vid_link;
        $result .= '<div class="modern_shaped_' . $id . ' modern_shaped_img ' . esc_attr($shap_cls) . '"><img src="' . esc_url($src[0]) . '" alt="' . esc_attr__('Image Missing', 'modern') . '">';
        $result .= modern_play_button($options); //play button
        $result .= !empty($vid) ? '<input type="hidden" value="' . esc_url($vid) . '">' : '';
        $result .= '</div>';

        if ($btn_actn == 'vid_pop') {
            $result .= '<!-- Video Popup Start -->
						<div class="modal fade pc_popup modern_shaped_popup_video" role="dialog">
						  <div class="modal-dialog modal-lg">
							<div class="modal-content">
							  <div class="modal-body">
								<div class="pc_videodiv">
									<div class="embed-responsive embed-responsive-16by9">
										<iframe class="embed-responsive-item" src="" frameborder="0" allowfullscreen=""></iframe>
									</div>
								</div>
							</div>
							</div>
						  </div>
						</div>
						<!-- Video Popup End -->';
        }
    }
    $css = '';
    if ($overlay == 'on') {
        $css .= '.modern_shaped_' . $id . '.modern_shaped_img:after{';
        $css .= !empty($overlay_color) ? 'background: ' . esc_attr($overlay_color) . ';' : '';
        $css .= !empty($opacity) ? 'opacity: ' . esc_attr($opacity) . ';' : '';
        $css .= !empty($image_radius) ? 'border-radius: ' . esc_attr($image_radius) . ';' : '';
        $css .= '}';
    }
    $css .= modern_play_button_styles($btn_css); //return play button css

    if ($box_shadow == 'true') {
        $css .= '.modern_shaped_' . $id . '{';
        $css .= !empty($shadow_options) ? 'box-shadow: ' . $shadow_options . ';' : '0px 4px 27px 0px #1917177d';
        $css .= '}';
    }
    $css .= !empty($image_radius) ? '.modern_shaped_' . $id . '.modern_shaped_img img{border-radius: ' . esc_attr($image_radius) . ';}' : '';
    global $modern_index_css;
    $modern_index_css[] = $css; //apply css
    return $result;
}

/**
 * Modern Clients Logo
 */
add_shortcode('modern_client_logo', 'modern_client_logo_view');
function modern_client_logo_view($atts, $content)
{
    extract(shortcode_atts(array(
        'display' => 'slider',
        'slider_style' => 'style1',
        'grid_columns' => '3',
        'slider_columns' => '5',
        'slide_scroll' => '1',
        'dots' => '',
        'arrows' => '',
        'autoplay' => 'off',
        'speed' => 2000,
        'active_dot' => '',
        'inactive_dot' => '',
        'arrow_back_clr' => '',
        'arrow_icn_clr' => '',
        'arrow_back_hvr_clr' => '',
        'arrow_icn_hvr_clr' => '',
    ), $atts));
    global $clnt_logo_dta;
    $clnt_logo_dta['disp'] = $display;
    $clnt_logo_dta['colmn'] = $grid_columns == '3' ? '4' : '3';
    $result = $data = '';
    $row_cls = 'row modern_client_grid ';
    if ($display == 'slider') {
        $data .= !empty($slider_columns) ? $slider_columns . ',' : '5' . ',';
        $data .= !empty($slide_scroll) ? $slide_scroll . ',' : '1' . ',';
        $data .= $dots == true ? 1 . ',' : 0 . ',';
        $data .= $arrows == true ? 1 . ',' : 0 . ',';
        $data .= $autoplay == 'on' ? 1 . ',' : 0 . ',';
        $data .= !empty($speed) ? $speed . ',' : 2000 . ',';
        $data .= !empty($slider_style) ? $slider_style : 'style1';
        $row_cls = '';
    } else { $data = 'grid';}

    $slider_cls = $slider_style == 'style2' ? 'modern_client_slider_style2'
    : ($slider_style == 'style3' ? 'modern_client_slider_style3'
        : ($slider_style == 'style4' ? 'modern_client_slider_style4'
            : ($slider_style == 'style5' ? 'modern_client_slider_style5'
                : ($slider_style == 'style6' ? 'modern_client_slider_style6' : 'modern_client_slider_style1'))));

    $result .= '<div class="' . esc_attr($row_cls) . 'modern_client_slider ' . esc_attr($slider_cls) . '" data-additional="' . $data . '">';
    $result .= $display == 'slider' ? '<div class="slick_crousel">' : '';
    $result .= do_shortcode($content);
    $result .= $display == 'slider' ? '</div>' : '';
    $result .= '</div>';

    $css = '';

    $css .= !empty($arrow_back_clr) ? '.modern_client_slider .slick-arrow{background: ' . $arrow_back_clr . '; border-color: ' . $arrow_back_clr . ';}' : '';
    $css .= !empty($arrow_back_hvr_clr) ? '.modern_client_slider .slick-arrow:hover{background: ' . $arrow_back_hvr_clr . '; border-color: ' . $arrow_back_hvr_clr . ';}' : '';
    $css .= !empty($arrow_icn_clr) ? '.modern_client_slider .slick-arrow i{ color: ' . $arrow_icn_clr . ';}' : '';
    $css .= !empty($arrow_icn_hvr_clr) ? '.modern_client_slider .slick-arrow:hover i{ color: ' . $arrow_icn_hvr_clr . ';}' : '';
    $css .= !empty($arrow_icn_hvr_clr) ? '.modern_client_slider .slick-arrow:hover{ border-color: ' . $arrow_icn_hvr_clr . ';}' : '';
    $css .= !empty($active_dot) ? '.modern_client_slider .slick-dots li.slick-active button:before{ color: ' . $active_dot . ';}' : '';
    $css .= !empty($inactive_dot) ? '.modern_client_slider .slick-dots li button:before{ color: ' . $inactive_dot . ';}' : '';

    global $modern_index_css;
    $modern_index_css[] = $css; //apply css

    return $result;
}

/**
 * Modern Clients Logo Child
 */
add_shortcode('modern_client_logo_child', 'modern_client_logo_chimodern_view');
function modern_client_logo_chimodern_view($atts, $content)
{
    extract(shortcode_atts(array(
        'logo' => '',
        'link' => '',
    ), $atts));
    global $clnt_logo_dta;
    $result = '';
    $src = wp_get_attachment_image_src($logo, 'full');

    $result .= ($clnt_logo_dta['disp'] == 'grid') ? '<div class="col-md-' . $clnt_logo_dta['colmn'] . '">' : '';
    $result .= '<div class="modern_client_box">
					<a href="' . esc_url($link) . '"><img src="' . esc_url($src[0]) . '" alt="' . esc_attr__('Image Missing', 'modern') . '"></a>
				</div>';
    $result .= ($clnt_logo_dta['disp'] == 'grid') ? '</div>' : '';
    return $result;
}

/**
 * Modern List
 */
add_shortcode('modern_lists', 'modern_list_view');
function modern_list_view($atts, $content)
{
    extract(shortcode_atts(array(
        'list_back' => '',
        'list_text' => '',
        'list_style' => 'simple',
        'back_clr' => '',
        'icon_clr' => '',
        'hover' => 'off',
        'hover_back_color' => '',
        'hover_icon_color' => '',
        'icon_align' => 'left',
        'border' => 'off',
        'icon_border' => '',
        'border_width' => '1',
        'border_style' => 'solid',
        'border_color' => '',
        'margin' => '15px',
    ), $atts));
    $result = '';
    global $align;
    $align = $icon_align;
    $id = uniqid();
    $ul_cls = '';
    $ul_cls .= $border == 'on' ? ' list_has_border' : '';
    $ul_cls .= $list_style == 'larger' ? ' modern_list_larger' : '';
    $ul_cls .= !empty($list_back) ? ' list_has_background' : '';
    $result .= '<div class="modern_list_' . esc_attr($id) . ' modern_list' . $ul_cls . '">
					<ul>' . do_shortcode($content) . '</ul>
				</div>';
    $css = '';

    $css .= '.modern_list_' . esc_attr($id) . '.modern_list ul li span.modern_list_icon{';
    $css .= !empty($back_clr) ? 'background: ' . esc_attr($back_clr) . ';' : '';
    $css .= !empty($icon_clr) ? 'color: ' . esc_attr($icon_clr) . ';' : '';
    $css .= !empty($border_color) ? 'border: ' . esc_attr(rtrim($border_width, 'px')) . 'px ' . esc_attr($border_style) . ' ' . esc_attr($border_color) . ';' : '';
    $css .= !empty($icon_border) ? 'border-radius: ' . esc_attr($icon_border) . ';' : '';
    $css .= '}';

    if ($hover == 'on') {
        $css .= '.modern_list_' . esc_attr($id) . '.modern_list ul li span:hover{';
        $css .= !empty($hover_back_color) ? 'background: ' . esc_attr($hover_back_color) . ';' : '';
        $css .= !empty($hover_icon_color) ? 'color: ' . esc_attr($hover_icon_color) . ';' : '';
        $css .= '}';

        $css .= '.modern_list_' . esc_attr($id) . '.modern_list ul li a:hover{';
        $css .= !empty($hover_icon_color) ? 'color: ' . esc_attr($hover_icon_color) . ';' : '';
        $css .= '}';
    }

    if (!empty($list_back)) {
        $css .= '.modern_list_' . esc_attr($id) . '.modern_list ul li{';
        $css .= 'background: ' . esc_attr($list_back) . ';';
        $css .= '}';
    }

    $css .= !empty($list_text) ? '.modern_list_' . esc_attr($id) . '.modern_list ul li p{color: ' . esc_attr($list_text) . ';}' : '';
    $css .= !empty($margin) ? '.modern_list_' . esc_attr($id) . '.modern_list ul li{margin-bottom: ' . esc_attr(rtrim($margin, 'px')) . 'px;}' : '';

    global $modern_index_css;
    $modern_index_css[] = $css;

    return $result;
}
add_shortcode('modern_list_child', 'modern_list_child_view');
function modern_list_child_view($atts, $content)
{
    extract(shortcode_atts(array(
        'title' => '',
        'link' => '',
        'list_icon' => 'off',
        'icon_type' => 'integrated',
        'icon' => '',
        'image' => '',
    ), $atts));

    $result = '';
    $id = uniqid();
    global $align;
    $li_classes = isset($align) && $align == 'right' ? 'list_right' : '';
    $if_link_has = !empty($link) ? $li_classes : '';
    $li_classes .= $list_icon == 'on' ? ' is_list_has_icon' : '';
    $result .= '<li class="' . esc_attr($li_classes) . '">';
    $result .= !empty($link) ? '<a href="' . esc_url($link) . '" class="' . esc_attr($if_link_has) . '">' : '';

    if ($list_icon == 'on') {
        $result .= '<span class="modern_list_icon">';
        if ($icon_type == 'integrated') {
            $result .= '<i class="' . esc_attr($icon) . '" aria-hidden="true"></i>';
        } else {
            $src = wp_get_attachment_image_src($image, 'thumbnail');
            $result .= '<img src="' . esc_url($src[0]) . '" alt="' . esc_attr__('Image Missing', 'modern') . '">';
        }
        $result .= '</span>';
    }

    $result .= !empty($title) ? '<p class="modern_list_desc">' . esc_html($title) . '</p>' : '';
    $result .= !empty($link) ? '</a>' : '';
    $result .= '</li>';

    return $result;
}

/**
 * Modern Call To Action
 */
add_shortcode('modern_call_to_action', 'modern_call_to_action_view');
function modern_call_to_action_view($atts, $content)
{
    extract(shortcode_atts(array(
        'action_style' => 'style1',
        'back_color' => '',
        'heading' => '',
        'size' => '',
        'subhead_size' => '',
        'weight' => '400',
        'spacing' => '',
        'subheading' => '',
        'description' => '',
        'button' => 'off',
        'btn_txt' => '',
        'btn_link' => '',
        'btn_back_clr' => '',
        'btn_txt_clr' => '',
        'btn_border_clr' => '',
        'back_img' => '',
        'overlay' => 'on',
        'overlay_color' => '',
        'opacity' => 'none',
        'font_color' => '',
        'txt_color' => '',

        'play_btn' => 'on',
        'btn_size' => 'small',
        'icon_type' => 'default',
        'icon' => '',
        'btn_actn' => 'vid_pop',
        'vid_link' => '',
        'custom_link' => '',

        'btn_style' => 'style1',
        'btn_back_color' => '',
        'btn_icon_color' => '',
        'btn_border_color' => '',

        'hover_color' => '',
        'hb_color' => '',
        'hi_color' => '',
        'hbord_color' => '',

    ), $atts));

    $result = '';
    $id = uniqid();

    $btn_css = array();
    $btn_css['id'] = $id;
    $btn_css['play_btn'] = $play_btn;
    $btn_css['btn_style'] = $btn_style;
    $btn_css['btn_back_color'] = $btn_back_color;
    $btn_css['btn_icon_color'] = $btn_icon_color;
    $btn_css['btn_border_color'] = $btn_border_color;
    $btn_css['hover_color'] = $hover_color;
    $btn_css['hb_color'] = $hb_color;
    $btn_css['hi_color'] = $hi_color;
    $btn_css['hbord_color'] = $hbord_color;

    $options = array();
    $options['id'] = $id;
    $options['size'] = $btn_size;
    $options['icon_type'] = $icon_type;
    $options['icon'] = $icon;
    $options['action'] = $btn_actn;
    $options['cust_link'] = $custom_link;
    $options['style'] = $btn_style;
    $options['act_cls'] = 'modern_pop_call_to_btn';
    $options['play_btn'] = $play_btn;

    $btn_stl = $btn_style == 'style2' ? ' modern_style' : '';
    $icon = !empty($icon) ? $icon : 'fa fa-play';
    $img_src = !empty($back_img) ? wp_get_attachment_image_src($back_img, 'full')[0] : '';
    $call_cls = $action_style == 'style1' ? 'modern_action_style1' : 'modern_full_action';
    $result .= '<div class="modern_call_action_section ' . esc_attr($call_cls) . ' modern_action_' . esc_attr($id) . '">
					<div class="row">';
    if ($action_style == 'style1') {
        $result .= '<div class="col-lg-6 col-md-6 no_padder">
										<div class="modern_call_action">
											<div class="modern_call_display">';
        $result .= !empty($heading) ? '<h3>' . esc_html($heading) . '</h3>' : '';
        $result .= !empty($subheading) ? '<h2>' . esc_html($subheading) . '</h2>' : '';
        $result .= !empty($description) ? '<p>' . $description . '</p>' : '';
        $result .= $button == 'on' ? '<a href="' . esc_url($btn_link) . '" class="modern_call_action_btn">' . esc_html($btn_txt) . '</a>' : '';

        $result .= '</div></div>
									</div>
									<div class="col-lg-6 col-md-6 no_padder">
										<div class="modern_call_action_img">
											<img src="' . esc_url($img_src) . '" class="img-fluid" alt="' . esc_attr__('Image Missing', 'modern') . '"/>';
        $result .= modern_play_button($options); //play button
        $result .= !empty($vid_link) ? '<input type="hidden" value="' . esc_url($vid_link) . '">' : '';
        $result .= '</div>
									</div>';
    } else {
        $result .= '<div class="col-lg-6 col-md-10 offset-lg-3 offset-md-1">
									<div class="modern_call_action_img">';
        $result .= '
												<div class="modern_action_content">';
        $result .= modern_play_button($options); //play button
        $result .= !empty($vid_link) ? '<input type="hidden" value="' . esc_url($vid_link) . '">' : '';
        $result .= !empty($heading) ? '<h3>' . esc_html($heading) . '</h3>' : '';
        $result .= !empty($subheading) ? '<h2>' . esc_html($subheading) . '</h2>' : '';
        $result .= !empty($description) ? '<p>' . $description . '</p>' : '';
        $result .= $button == 'on' ? '<a href="' . esc_url($btn_link) . '" class="modern_call_action_btn">' . esc_html($btn_txt) . '</a>' : '';
        $result .= '</div>
									</div>
								</div>';
    }
    if ($btn_actn == 'vid_pop') {
        $result .= '<!-- Video Popup Start -->
				<div class="modal fade pc_popup modern_callto_popup_video" role="dialog">
				  <div class="modal-dialog modal-lg">
					<div class="modal-content">
					  <div class="modal-body">
						<div class="pc_videodiv">
							<div class="embed-responsive embed-responsive-16by9">
								<iframe class="embed-responsive-item" src="" frameborder="0" allowfullscreen=""></iframe>
							</div>
						</div>
					</div>
					</div>
				  </div>
				</div>
				<!-- Video Popup End -->';
    }
    $result .= '</div>
				</div>';
    $css = '';
    //Background Color
    $css .= '.modern_action_' . esc_attr($id) . ' .modern_call_action,.modern_action_' . esc_attr($id) . ' .modern_call_action:after{';
    $css .= !empty($back_color) ? 'background: ' . esc_html($back_color) . ';' : '';
    $css .= '}';

    if ($action_style == 'style2') {
        $css .= '.modern_action_' . esc_attr($id) . '.modern_call_action_section{';
        $css .= !empty($img_src) ? 'background-image: url(' . esc_url($img_src) . ');' : '';
        $css .= '}';
    }

    //Default Button
    $css .= '.modern_action_' . esc_attr($id) . ' .modern_call_action_btn{';
    $css .= !empty($btn_back_clr) ? 'background: ' . esc_html($btn_back_clr) . ';' : '';
    $css .= !empty($btn_txt_clr) ? 'color: ' . esc_html($btn_txt_clr) . '!important;' : '';
    $css .= !empty($btn_border_clr) ? 'border-color: ' . esc_html($btn_border_clr) . ';' : '';
    $css .= '}';

    //heading
    $css .= '.modern_action_' . esc_attr($id) . ' h3{';
    $css .= !empty($size) ? 'font-size: ' . esc_html(rtrim($size, 'px')) . 'px;' : '';
    $css .= !empty($weight) ? 'font-weight: ' . esc_html($weight) . ';' : '';
    $css .= !empty($spacing) ? 'letter-spacing: ' . esc_html($spacing) . 'px;' : '';
    $css .= !empty($font_color) ? 'color: ' . esc_html($font_color) . ';' : '';
    $css .= '}';
    $css .= '.modern_action_' . esc_attr($id) . ' h2{';
    $css .= !empty($subhead_size) ? 'font-size: ' . esc_html(rtrim($subhead_size, 'px')) . 'px;' : '';
    $css .= '}';

    //Text
    $css .= '.modern_action_' . esc_attr($id) . ' p{';
    $css .= !empty($txt_color) ? 'color: ' . esc_html($txt_color) . ';' : '';
    $css .= '}';

    //Overlay
    if ($overlay == 'on') {
        $css .= '.modern_action_' . esc_attr($id) . '.modern_full_action:after,.modern_action_' . esc_attr($id) . ' .modern_call_action_img:after{';
        $css .= !empty($overlay_color) ? 'background: ' . esc_html($overlay_color) . ';' : '';
        $css .= !empty($opacity) && $opacity != 'none' ? 'opacity: ' . esc_html($opacity) . ';' : '';
        $css .= '}';
    }
    $css .= modern_play_button_styles($btn_css); //return play button css

    global $modern_index_css;
    $modern_index_css[] = $css;
    return $result;
}

/**
 * Modern Counters
 */
add_shortcode('modern_counters', 'modern_counters_view');
function modern_counters_view($atts, $content)
{
    extract(shortcode_atts(array(
        'counter_style' => 'style1',
        'back_style' => 'image',
        'back_img' => '',
        'overlay' => 'on',
        'overlay_color' => '',
        'back_color' => '',
        'columns' => 'col4',
        'speed' => 4000,
        'box_back' => '',
        'title_color' => '',
        'number_color' => '',
        'crcl_brdr_color' => '',
        'divider_color' => '',
    ), $atts));
    $result = '';
    $id = uniqid();
    global $counters_data;
    $counters_data['style'] = $counter_style;
    $counters_data['speed'] = $speed;
    $counters_data['colm'] = $columns == 'col2' ? '6' : ($columns == 'col3' ? '4' : '3');

    $style_cls = $counter_style == 'style1' ? 'modern_counter_section'
    : ($counter_style == 'style2' ? 'modern_counter_section modern_counter_style1'
        : ($counter_style == 'style4' ? 'modern_counter_section modern_counter_section3'
            : 'modern_counter_section2'));
    $result .= '<div class="' . esc_attr($style_cls) . ' modern_counter_' . esc_attr($id) . '">
					<div class="row">
						' . do_shortcode($content) . '
					</div>
				</div>';
    wp_enqueue_script('counto');
    $src = !empty($back_img) ? wp_get_attachment_image_src($back_img, 'full') : array();
    $css = '';
    if ($counters_data['style'] != 'style3') {
        $css .= '.modern_counter_' . esc_attr($id) . '{';
        $css .= !empty($back_color) ? 'background-color: ' . esc_attr($back_color) . ';' : '';
        $css .= !empty($src) ? 'background-image: url(' . esc_url($src[0]) . ');' : '';
        $css .= '}';
        if ($overlay == 'on' && !empty($overlay_color)) {
            $css .= '.modern_counter_' . esc_attr($id) . ':after{';
            $css .= 'background-color: ' . esc_html($overlay_color) . ';';
            $css .= '}';
        }
        if ($counters_data['style'] == 'style2') {
            $css .= '.modern_counter_' . esc_attr($id) . '.modern_counter_style1 .counter_text .counter_wraper{';
            $css .= 'border-color: ' . esc_html($crcl_brdr_color) . ';';
            $css .= '}';
            $css .= '.modern_counter_' . esc_attr($id) . '.modern_counter_style1 .modern_counter_divider{';
            $css .= 'background-color: ' . esc_html($divider_color) . ';';
            $css .= '}';
        }
        $css .= '.modern_counter_' . esc_attr($id) . '.modern_counter_section3 .modern_counter_divider{';
        $css .= 'background-color: ' . esc_html($divider_color) . ';';
        $css .= '}';
    } else {
        $css .= '.modern_counter_' . esc_attr($id) . '.modern_counter_section2 .counter_block{';
        $css .= 'background-color: ' . esc_html($box_back) . '!important;';
        $css .= '}';
    }
    $css .= '.modern_counter_' . esc_attr($id) . ' .counter_block .counter_text h4.count_no{';
    $css .= !empty($number_color) ? 'color:' . esc_html($number_color) . '' : '';
    $css .= '}';
    $css .= '.modern_counter_' . esc_attr($id) . ' .counter_block .counter_text h5{';
    $css .= !empty($title_color) ? 'color:' . esc_html($title_color) . '' : '';
    $css .= '}';
    global $modern_index_css;
    $modern_index_css[] = $css;

    return $result;
}

/**
 * Modern Counter Child
 */
add_shortcode('modern_counter_child', 'modern_counter_chimodern_view');
function modern_counter_chimodern_view($atts, $content)
{
    extract(shortcode_atts(array(
        'title' => '',
        'number' => '',
        'sign' => '',
        'sign_color' => '',
        'icon_type' => 'integrated',
        'icon' => '',
        'icon_color' => '',
        'image' => '',
    ), $atts));
    $result = '';

    global $counters_data;
    $id = uniqid();
    $src = wp_get_attachment_image_src($image, 'thumbnail');
    $src = function_exists('aq_resize') && !empty($src[0]) ? aq_resize($src[0], 80) : '';
    $result .= '<div class="col-md-' . esc_attr($counters_data['colm']) . '">
					<div class="counter_block counter_' . $id . '">';
    if ($icon_type == 'integrated') {
        $result .= !empty($icon) && $counters_data['style'] != 'style2' ? '<div class="counter_icon">
										<i class="' . esc_html($icon) . '" aria-hidden="true"></i></div>' : '';
    } else {
        $result .= !empty($image) && $counters_data['style'] != 'style2' ? '<div class="counter_icon">
										<img src="' . esc_url($src) . '" class="img-fluid" alt="' . esc_attr__('Image Missing', 'modern') . '"></div>' : '';
    }
    $result .= '<div class="counter_text">';
    $result .= '<div class="counter_wraper">';
    $result .= !empty($number) ? '<div class="count_no" data-to="' . esc_html($number) . '" data-speed="' . esc_attr($counters_data['speed']) . '">' . esc_html($number) . '</div>' : '';
    $result .= !empty($sign) ? '<div class="modern_extra_simbol">' . esc_html($sign) . '</div>' : '';
    $result .= '</div>';
    $result .= !empty($title) ? '<h5>' . esc_html($title) . '</h5>' : '';
    $result .= '</div>';
    $result .= '<div class="ldcounter_border"></div>';
    $result .= '</div>
				</div>';
    $css = '';
    $css .= !empty($icon_color) ? '.counter_' . $id . ' .counter_icon{ color: ' . esc_attr($icon_color) . '; }' : '';
    $css .= !empty($sign_color) ? '.counter_' . $id . ' .counter_wraper h4.modern_extra_simbol{ color: ' . esc_attr($sign_color) . '; }' : '';
    global $modern_index_css;
    $modern_index_css[] = $css;
    return $result;
}

/**
 * Modern Image Slider
 */
add_shortcode('modern_img_slider', 'modern_img_slider_view');
function modern_img_slider_view($atts, $content)
{
    extract(shortcode_atts(array(
        'images' => '',
        'arrow_check' => 'true',
        'arrow_style' => 'style1',
        'autoplay' => '',
        'speed' => 2000,
    ), $atts));
    $result = '';
    $data = '';

    $data .= $arrow_check . ',';
    $data .= $autoplay . ',';
    $data .= $speed;

    $style = $arrow_style == 'style2' ? ' img_slider_style1'
    : ($arrow_style == 'style3' ? ' img_slider_style2'
        : ($arrow_style == 'style4' ? ' img_slider_style3'
            : ($arrow_style == 'style5' ? ' img_slider_style4'
                : ($arrow_style == 'style6' ? ' img_slider_style5'
                    : ''))));

    $result .= '<input type="hidden" data-img_slider="' . esc_attr($data) . '">
				<div class="modern_img_slider">
						<div class="img_slider' . esc_attr($style) . ' slick_crousel">';
    $img_ids = explode(",", $images);
    foreach ($img_ids as $id) {
        $src = wp_get_attachment_image_src($id, 'full');
        $result .= '<div class="modern_img_slide_inner">
											<div class="modern_img_slide_box">
												<img src="' . esc_url($src[0]) . '" alt="modern">
											</div>
										</div>';
    }
    $result .= '</div>
				</div>';
    return $result;
}

/**
 * Modern Zigzag Boxes
 */
add_shortcode('modern_zigzag_boxes', 'modern_zigzag_boxes_view');
function modern_zigzag_boxes_view($atts, $content)
{
    extract(shortcode_atts(array(
        'style' => '',
        'odd_back' => '',
        'odd_text' => '',
        'even_back' => '',
        'even_text' => '',
    ), $atts));
    $result = '';
    $id = uniqid();
    $class = $style == 'style2' ? ' modern_zigzag_style2' : '';
    $result .= '<div class="modern_zigzag modern_zigzag_' . esc_attr($id) . '' . esc_attr($class) . '">
					<div class="row">
						' . do_shortcode($content) . '
					</div>
				</div>';
    $css = '';
    $css .= '.modern_zigzag_' . esc_attr($id) . ' .modern_zigzag_box{';
    $css .= !empty($odd_back) ? 'background: ' . esc_html($odd_back) . ';' : '';
    $css .= !empty($odd_text) ? 'color: ' . esc_html($odd_text) . ';' : '';
    $css .= '}';
    $css .= '.modern_zigzag_' . esc_attr($id) . ' .modern_zigzag_box .modern_zigzag_text p{';
    $css .= !empty($odd_text) ? 'color: ' . esc_html($odd_text) . ';' : '';
    $css .= '}';
    $css .= '.modern_zigzag_' . esc_attr($id) . '.modern_zigzag .modern_zigzag_common:nth-child(even) .modern_zigzag_box{';
    $css .= !empty($even_back) ? 'background: ' . esc_html($even_back) . ';' : '';
    $css .= !empty($even_text) ? 'color: ' . esc_html($even_text) . ';' : '';
    $css .= '}';

    $css .= '.modern_zigzag_' . esc_attr($id) . '.modern_zigzag .modern_zigzag_common:nth-child(even) .modern_zigzag_box .modern_zigzag_text p{';
    $css .= !empty($even_text) ? 'color: ' . esc_html($even_text) . ';' : '';
    $css .= '}';
    global $modern_index_css;
    $modern_index_css[] = $css;
    return $result;
}

/**
 * Modern Zigzag Box
 */
add_shortcode('modern_zigzag_box', 'modern_zigzag_box_view');
function modern_zigzag_box_view($atts, $content)
{
    extract(shortcode_atts(array(
        'head' => '',
        'desc' => '',
        'box_icon' => '',
        'icon' => '',
        'image' => '',
    ), $atts));
    $result = '';
    $src = !empty($image) ? wp_get_attachment_image_src($image, 'full') : array();
    $result .= '<div class="col-lg-3 col-md-6 modern_zigzag_common">
					<div class="modern_zigzag_box">
						<div class="modern_zigzag_icon">';
    $result .= ($box_icon == 'custom' && !empty($image)) ? '<img src="' . esc_url($src[0]) . '" alt="' . esc_attr__('Image Missing', 'modern') . '">' : (!empty($icon) ? '<i class="' . esc_attr($icon) . '" aria-hidden="true"></i>' : '');
    $result .= '</div>';
    $result .= !empty($image) || !empty($icon) ? '<span class="modern_zigzag_icon_border"></span>' : '';
    $result .= '<div class="modern_zigzag_text">
										<h1>' . esc_html($head) . '</h1>
										<p>' . esc_html($desc) . '</p>
									</div>
					</div>
				</div>';
    return $result;
}

/**
 * Modern Process
 */
add_shortcode('modern_process', 'modern_process_view');
function modern_process_view($atts, $content)
{
    extract(shortcode_atts(array(
        'first_back_clr' => '',
        'second_back_clr' => '',
        'head' => '',
        'desc' => '',
        'first_head_clr' => '',
        'first_text_clr' => '',
        'second_head_clr' => '',
        'second_text_clr' => '',
    ), $atts));
    $result = '';
    $id = uniqid();
    $result .= '<div class="modern_process_' . esc_attr($id) . ' modern_process_section">
					<div class="row">
						<div class="col-lg-3 col-md-12 no_padder">
							<div class="modern_call_action">
								<div class="modern_call_display">
									<h2>' . esc_html($head) . '</h2>
									<p>' . esc_html($desc) . '</p>
								</div>
							</div>
						</div>
						<div class="col-lg-9 col-md-12">
							<div class="modern_process_content row">
								 ' . do_shortcode($content) . '
							</div>
						</div>
					</div>
				</div>';
    $css = '';
    $css .= '.modern_process_' . esc_attr($id) . ' .modern_call_action,.modern_process_' . esc_attr($id) . ' .modern_call_display,.modern_process_' . esc_attr($id) . ' .modern_call_action:after{';
    $css .= !empty($first_back_clr) ? 'background: ' . esc_html($first_back_clr) . ';' : '';
    $css .= '}';
    $css .= !empty($second_back_clr) ? '.modern_process_' . esc_attr($id) . ' .modern_process_content{ background: ' . esc_html($second_back_clr) . '; }' : '';
    $css .= !empty($first_head_clr) ? '.modern_process_' . esc_attr($id) . ' .modern_call_display h2{ color: ' . esc_html($first_head_clr) . '; }' : '';
    $css .= !empty($first_text_clr) ? '.modern_process_' . esc_attr($id) . ' .modern_call_display p{ color: ' . esc_html($first_text_clr) . '; }' : '';

    $css .= !empty($second_head_clr) ? '.modern_process_' . esc_attr($id) . ' .modern_process_box h5,.modern_process_' . esc_attr($id) . ' .modern_process_box a{ color: ' . esc_html($second_head_clr) . '; }' : '';
    $css .= !empty($second_text_clr) ? '.modern_process_' . esc_attr($id) . ' .modern_process_box p{ color: ' . esc_html($second_text_clr) . '; }' : '';
    global $modern_index_css;
    $modern_index_css[] = $css;
    return $result;
}

/**
 * Modern Process Child
 */
add_shortcode('modern_process_child', 'modern_process_chimodern_view');
function modern_process_chimodern_view($atts, $content)
{
    extract(shortcode_atts(array(
        'logo' => '',
        'icon' => '',
        'image' => '',
        'head' => '',
        'desc' => '',
        'link' => '',
    ), $atts));
    $result = '';

    $result .= '<div class="col-lg-3 col-md-3 text-center no_padder">
					<div class="modern_process_box">';
    if ($logo == 'image_type') {
        $src = !empty($image) ? wp_get_attachment_image_src($image, 'thumbnail') : array();
        $url = !empty($src[0]) ? aq_resize($src[0], 70) : array();
        $result .= '<img src="' . esc_url($url) . '" alt="process" class="img-fluid">';
    } else {
        $result .= !empty($icon) ? '<span class="' . esc_attr($icon) . '"></span>' : '';
    }
    $result .= !empty($link) ? '<h5><a href="' . esc_url($link) . '">' . esc_html($head) . '</a></h5>' : '<h5>' . esc_html($head) . '</h5>';
    $result .= !empty($desc) ? '<p>' . esc_html($desc) . '</p>' : '';
    $result .= '</div>
				</div>';
    return $result;
}

/**
 * Modern Spacer
 */
add_shortcode('modern_spacer', 'modern_spacer_view');
function modern_spacer_view($atts, $content)
{
    extract(shortcode_atts(array(
        'desk_hegiht' => '35px',
        'lap_hegiht' => '',
        'tab_hegiht' => '',
        'mob_hegiht' => '',
    ), $atts));
    $result = '';

    $id = uniqid();
    $result .= '<div class="modern_' . esc_attr($id) . '"></div>';
    $css = '';
    if (!empty($desk_hegiht)) {
        $css .= '.modern_' . esc_attr($id) . '{
					height: ' . rtrim($desk_hegiht, 'px') . 'px;
				}';
    }
    if (!empty($lap_hegiht)) {
        $css .= '@media (max-width:1440px){
					.modern_' . esc_attr($id) . '{
						height: ' . rtrim($lap_hegiht, 'px') . 'px;
					}
				}';
    }
    if (!empty($tab_hegiht)) {
        $css .= '@media (max-width:992px){
					.modern_spacer_' . esc_attr($id) . '{
						height: ' . rtrim($tab_hegiht, 'px') . 'px;
					}
				}';
    }
    if (!empty($mob_hegiht)) {
        $css .= '@media (max-width:767px){
					.modern_spacer_' . esc_attr($id) . '{
						height: ' . rtrim($mob_hegiht, 'px') . 'px;
					}
				}';
    }
    global $modern_index_css;
    $modern_index_css[] = $css;
    return $result;
}

/**
 * Modern Jumbotron
 */
add_shortcode('modern_jumbotron', 'modern_jumbotron_view');
function modern_jumbotron_view($atts, $content)
{
    extract(shortcode_atts(array(
        'heading' => '',
        'desc' => '',
        'bedge_text' => '',
        'back_color' => '',
        'text_color' => '',

        'box_border' => '',
        'box_border_style' => 'solid',
        'border_width' => '1',
        'border_radius' => '20px 20px 20px 20px',
        'border_color' => '',
        'box_shadow' => '',
        'shadow_options' => '0px 4px 27px 0px #1917177d',

        'alignment' => 'left',
        'bedge_back_color' => '',
        'badge_txt_clr' => '',
        'back_color_style' => 'solid',
        'back_color1' => '',
        'back_color2' => '',
        'back_percent1' => '',
        'back_percent2' => '',
        'back_gradient_type' => 'vertical',
        'back_grad_degree' => '',
    ), $atts));
    $result = '';
    $id = uniqid();
    $bedge_class = $alignment == 'right' ? ' modern_red_bonmodern_box_right' : ($alignment == 'top' ? ' modern_red_bonmodern_box_top' : (($alignment == 'bottom' ? ' modern_red_bonmodern_box_bottom' : '')));
    $result .= '<div class="modern_bonmodern_' . esc_attr($id) . ' modern_red_bonmodern_box' . esc_attr($bedge_class) . '">';
    $result .= !empty($bedge_text) ? '<div class="modern_red_bonmodern_title"><h3>' . esc_html($bedge_text) . '</h3></div>' : '';
    $result .= !empty($heading) ? '<h2>' . esc_html($heading) . '</h2>' : '';
    $result .= !empty($desc) ? '<p>' . $desc . '</p>' : '';
    $result .= '</div>';
    $css = '';
    $css .= '.modern_bonmodern_' . esc_attr($id) . '.modern_red_bonmodern_box{';
    $css .= !empty($back_color) ? 'background-color: ' . esc_attr($back_color) . ';' : '';
    if ($box_border == 'true') {
        $css .= !empty($border_width) ? 'border: ' . esc_attr(rtrim($border_width, 'px')) . 'px ' . esc_attr($box_border_style) . ' ' . esc_attr($border_color) . ';' : '';
        $css .= !empty($border_radius) ? 'border-radius: ' . esc_attr($border_radius) . ';' : '';
    }
    if ($box_shadow == 'true') {
        $css .= !empty($shadow_options) ? 'box-shadow: ' . esc_attr($shadow_options) . ';' : '';
    }
    $css .= '}';
    $css .= '.modern_bonmodern_' . esc_attr($id) . '.modern_red_bonmodern_box h2,.modern_bonmodern_' . esc_attr($id) . '.modern_red_bonmodern_box p{';
    $css .= !empty($text_color) ? 'color: ' . esc_attr($text_color) . ';' : '';
    $css .= '}';
    $css .= '.modern_bonmodern_' . esc_attr($id) . ' .modern_red_bonmodern_title{';
    $css .= !empty($bedge_back_color) ? 'background: ' . esc_attr($bedge_back_color) . ';' : '';
    $css .= !empty($badge_txt_clr) ? 'color: ' . esc_attr($badge_txt_clr) . ';' : '';
    $grad_values = array();
    $grad_values['type'] = $back_gradient_type;
    $grad_values['degree'] = $back_grad_degree;
    $grad_values['color1'] = $back_color1;
    $grad_values['color2'] = $back_color2;
    $grad_values['percent1'] = $back_percent1;
    $grad_values['percent2'] = $back_percent2;
    $css .= modern_set_gradient_color($grad_values);
    $css .= '}';
    global $modern_index_css;
    $modern_index_css[] = $css;
    return $result;
}

/**
 * Modern Notification Box
 */
add_shortcode('modern_notification', 'modern_notification_view');
function modern_notification_view($atts, $content)
{
    extract(shortcode_atts(array(
        'style' => 'style1',
        'image' => '',
        'position_right' => '',
        'back_color' => '',
        'text_color' => '',
        'border' => 'off',
        'border_style' => 'solid',
        'border_width' => '',
        'border_color' => '',
        'border_radius' => '',
    ), $atts));
    $result = '';
    $id = uniqid();
    $icon_pos = $position_right == 'true' ? ' modern_red_support_box-right' : '';
    $notice_cls = $style == 'style2' ? ' modern_notice_style2' : ($style == 'style3' ? ' modern_notice_style3' : '');
    $src = !empty($image) ? wp_get_attachment_image_src($image, 'thumbnail') : '';
    $result .= '<div class="modern_red_support_' . esc_attr($id) . ' modern_red_support_box' . esc_attr($icon_pos) . ' ' . esc_attr($notice_cls) . '">';
    $result .= !empty($src) ? '<div class="modern_red_suprt_icon"><img src="' . esc_url($src[0]) . '" alt="' . esc_attr__('Image Missing', 'modern') . '"></div>' : '';
    $result .= '<div class="modern_red_suprt_data">' . $content . '</div>
				</div>';

    $css = '';
    $css .= '.modern_red_support_' . esc_attr($id) . '.modern_red_support_box .modern_red_suprt_data{';
    $css .= !empty($back_color) ? 'background: ' . esc_attr($back_color) . ';' : '';
    $css .= !empty($text_color) ? 'color: ' . esc_attr($text_color) . ';' : '';
    $css .= '}';
    if ($border == 'on') {
        $css .= '.modern_red_support_' . esc_attr($id) . ' .modern_red_suprt_data{';
        $css .= !empty($border_width) ? 'border: ' . esc_attr(rtrim($border_width, 'px')) . 'px ' . esc_attr($border_style) . ' ' . esc_attr($border_color) . ';' : '';
        $css .= !empty($border_radius) ? 'border-radius: ' . esc_attr($border_radius) . ';' : '';
        $css .= '}';
    }
    global $modern_index_css;
    $modern_index_css[] = $css;
    return $result;
}

/**
 * Modern About Author
 */
add_shortcode('modern_about_author', 'modern_about_author_view');
function modern_about_author_view($atts, $content)
{
    extract(shortcode_atts(array(
        'style' => 'style1',
        'image' => '',
        'name' => '',
        'desi' => '',
        'fb_id' => '',
        'skype_id' => '',

        'color_style' => 'solid',
        'back_color' => '',
        'grad_color1' => '',
        'grad_color2' => '',
        'percent1' => '',
        'percent2' => '',
        'gradient_type' => 'vertical',
        'degree' => '',

        'border_color' => '',
        'fb_back_color' => '',
        'sky_back_color' => '',
        'head_color' => '',
        'text_color' => '',
    ), $atts));
    $result = '';
    $id = uniqid();
    $style_cls = $style == 'style2' ? ' modern_author_style2' : ($style == 'style3' ? ' modern_author_style3' : ($style == 'style4' ? ' modern_author_style4' : ($style == 'style5' ? ' modern_author_style5' : '')));
    $src = !empty($image) ? wp_get_attachment_image_src($image, 'modern_team_img') : '';
    $result .= '<div class="modern_author_' . esc_attr($id) . ' modern_red_team_box' . esc_attr($style_cls) . '">
					<div class="modern_red_team_img">
						<img src="' . esc_url($src[0]) . '" class="img-fluid" alt="' . esc_attr__('Image Missing', 'modern') . '">
					</div>
					<div class="modern_red_team_data">';
    $result .= !empty($name) ? '<h3>' . esc_html($name) . '</h3>' : '';
    $result .= !empty($desi) ? '<p>' . esc_html($desi) . '</p>' : '';
    if (!empty($fb_id) || !empty($skype_id)) {
        $result .= '<ul>';
        if (!empty($fb_id)) {
            $result .= '<li><a href="https://www.facebook.com/' . $fb_id . '"><i class="fa fa-facebook" aria-hidden="true"></i>';
            $result .= $style != 'style2' ? '<span>' . esc_html($fb_id) . '</span>' : '';
            $result .= '</a></li>';
        }
        if (!empty($skype_id)) {
            $result .= '<li><a href="skype:' . $skype_id . '?userinfo"><i class="fa fa-skype" aria-hidden="true"></i>';
            $result .= $style != 'style2' ? '<span>' . esc_html($skype_id) . '</span>' : '';
            $result .= '</a></li>';
        }
        $result .= '</ul>';
    }
    $result .= '</div>
				</div>';

    $css = '';
    $css .= '.modern_author_' . esc_attr($id) . ' .modern_red_team_data,.modern_author_' . esc_attr($id) . '.modern_author_style5{';
    $css .= !empty($border_color) ? 'border-color: ' . esc_attr($border_color) . ';' : '';
    //Background Color Css
    if ($color_style == 'solid') {
        $css .= (!empty($back_color)) ? 'background: ' . esc_html($back_color) . ';' : '';
    } else {
        $grad_values = array();
        $grad_values['type'] = $gradient_type;
        $grad_values['degree'] = $degree;
        $grad_values['color1'] = $grad_color1;
        $grad_values['color2'] = $grad_color2;
        $grad_values['percent1'] = $percent1;
        $grad_values['percent2'] = $percent2;
        $css .= modern_set_gradient_color($grad_values);
    }
    $css .= '}';
    $css .= !empty($head_color) ? '.modern_author_' . esc_attr($id) . ' .modern_red_team_data h3{color: ' . esc_attr($head_color) . '}' : '';
    $css .= !empty($text_color) ? '.modern_author_' . esc_attr($id) . ' .modern_red_team_data p{color: ' . esc_attr($text_color) . '}' : '';
    $css .= !empty($fb_back_color) ? '.modern_author_' . esc_attr($id) . ' .modern_red_team_data ul li a i.fa.fa-facebook{ background: ' . esc_attr($fb_back_color) . '; }' : '';
    $css .= !empty($sky_back_color) ? '.modern_author_' . esc_attr($id) . ' .modern_red_team_data ul li a i.fa.fa-skype{ color: ' . esc_attr($sky_back_color) . '; }' : '';

    global $modern_index_css;
    $modern_index_css[] = $css;
    return $result;
}

/**
 * Modern Package
 */
add_shortcode('modern_package', 'modern_package_view');
function modern_package_view($atts, $content)
{
    extract(shortcode_atts(array(
        'back_color' => '',
        'text_color' => '',
        'price' => '',
        'sub_text' => '',
        'package_back_color' => '',
        'package_text_color' => '',
        'position' => '',
    ), $atts));
    $result = '';
    $id = uniqid();
    $pos_class = $position == 'right' ? ' modern_sp_package_right' : '';
    $result .= '<div class="modern_package_' . esc_attr($id) . ' modern_sp_package' . esc_attr($pos_class) . '">
						<div class="modern_sp_pack_price">
							<h2>' . esc_html($price) . ' <span>' . esc_html($sub_text) . '</span></h2>
						</div>';
    $result .= !empty($content) ? '<div class="modern_sp_pack_data"><p>' . $content . '</p></div>' : '';
    $result .= '</div>';

    $css = '';
    $css .= '.modern_package_' . esc_attr($id) . '.modern_sp_package{';
    $css .= !empty($back_color) ? 'background-color: ' . esc_attr($back_color) . ';' : '';
    $css .= !empty($text_color) ? 'color: ' . esc_attr($text_color) . ';' : '';
    $css .= !empty($package_back_color) ? 'border-color: ' . esc_attr($package_back_color) . ';' : '';
    $css .= '}';
    $css .= '.modern_package_' . esc_attr($id) . ' .modern_sp_pack_price{';
    $css .= !empty($package_back_color) ? 'background-color: ' . esc_attr($package_back_color) . ';' : '';
    $css .= !empty($package_text_color) ? 'color: ' . esc_attr($package_text_color) . ';' : '';
    $css .= '}';
    $css .= '.modern_package_' . esc_attr($id) . ' .modern_sp_pack_data p span{';
    $css .= !empty($package_back_color) ? 'color: ' . esc_attr($package_back_color) . ';' : '';
    $css .= '}';
    global $modern_index_css;
    $modern_index_css[] = $css;
    return $result;
}

/**
 * Modern Circular Boxes
 */
add_shortcode('modern_circular_boxes', 'modern_circular_boxes_view');
function modern_circular_boxes_view($atts, $content)
{
    extract(shortcode_atts(array(
        'back_color' => '',
    ), $atts));
    $result = '';
    $id = uniqid();
    global $box_count;
    $box_count = 1;
    $result .= '<div class="modern_circular_' . $id . ' modern_circular_main_wrapper">
					<div class="container-fluid">';
    $result .= '<div class="row">' . do_shortcode($content) . '</div>
					</div>
				</div>';
    $css = '';
    $css .= !empty($back_color) ? '.modern_circular_' . $id . '{ background: ' . esc_attr($back_color) . ' }' : '';
    global $modern_index_css;
    $modern_index_css[] = $css;

    return $result;
}

add_shortcode('modern_circular_child', 'modern_circular_child_view');
function modern_circular_child_view($atts, $content)
{
    extract(shortcode_atts(array(
        'box_title' => '',
        'title_color' => '',
        'num_color' => '',
        'back_image' => '',
    ), $atts));
    $result = '';
    $id = uniqid();
    global $box_count;
    $class = $box_count % 2 == 0 ? ' modern_circular_box_top' : '';
    $result .= '<div class="col-lg-3 col-md-6 modern_circular_wrap modern_circle_' . $id . '">
					<div class="modern_circular_box' . esc_attr($class) . '">
						<span class="modern_circle_no">#' . esc_attr($box_count) . '</span>
						<h2>' . esc_html($box_title) . '</h2>
					</div>
				</div>';
    $box_count++;
    $css = '';
    if (!empty($back_image)) {
        $src = wp_get_attachment_image_src($back_image, 'full');
        $css .= '.modern_circle_' . $id . ' .modern_circular_box{ background-image: url(' . esc_url($src[0]) . ') }';
    } else {
        $css .= '.modern_circle_' . $id . ' .modern_circular_box{ background-image: url(' . get_template_directory_uri() . '/assets/images/circle_bg.png) }';
        $css .= '.modern_circle_' . $id . ' .modern_circular_box.modern_circular_box_top{ background-image: url(' . get_template_directory_uri() . '/assets/images/circle_bg1.png) }';
    }
    $css .= !empty($title_color) ? '.modern_circle_' . $id . ' .modern_circular_box h2{ color: ' . esc_attr($title_color) . ' }' : '';
    $css .= !empty($num_color) ? '.modern_circle_' . $id . ' .modern_circle_no{ color: ' . esc_attr($num_color) . ' }' : '';
    global $modern_index_css;
    $modern_index_css[] = $css;
    return $result;
}

/**
 * Modern Testimonial Box
 */
add_shortcode('modern_testimonial_box', 'modern_testimonial_box_view');
function modern_testimonial_box_view($atts, $content)
{
    extract(shortcode_atts(array(
        'client_img' => '',
        'name' => '',
        'desi' => '',
        'desc' => '',
        'style' => 'style1',
        'color_style' => 'solid',
        'back_color' => '',
        'grad_color1' => '',
        'grad_color2' => '',
        'percent1' => '',
        'percent2' => '',
        'gradient_type' => 'vertical',
        'degree' => '',
        'head_color' => '',
        'text_color' => '',
        'border' => '',
        'border_color' => '',
        'border_radius' => '',
        'shadow' => '',
        'shadow_color' => '',
    ), $atts));
    $result = '';
    $id = uniqid();
    $src = wp_get_attachment_image_src($client_img, array('120', '120'), true);
    $testi_cls = $style == 'style2' ? ' modern_box_testimonial2' : ($style == 'style3' ? ' modern_box_testimonial3' : ($style == 'style4' ? ' modern_box_testimonial4' : ''));
    $result .= '<div class="modern_testi_box_' . $id . ' modern_box_testimonial' . esc_html($testi_cls) . '">';
    if ($style != 'style3' && $style != 'style4') {
        $result .= '<div class="modern_box_test_header">';
        $result .= !empty($src) ? '<div class="modern_box_test_img"><img src="' . esc_url($src[0]) . '" alt="' . esc_html($name) . '"></div>' : '';
        $result .= '<div class="modern_box_test_name">
						<h3>' . esc_html($name) . '</h3>
						<span>' . esc_html($desi) . '</span>
					</div>
				</div>';
    }
    if ($style == 'style3') {
        $result .= '<span class="modern_box_testimonial_quote">
							<svg
							 xmlns="http://www.w3.org/2000/svg"
							 xmlns:xlink="http://www.w3.org/1999/xlink"
							 width="43px" height="37px">
							<path fill-rule="evenodd"  fill="rgb(255, 82, 72)"
							 d="M43.000,27.998 C43.108,33.806 39.302,36.998 34.740,36.998 C25.132,36.998 16.188,26.743 30.999,2.103 L31.016,2.103 L31.304,1.486 C31.502,1.065 32.006,0.881 32.430,1.077 C32.855,1.272 33.039,1.773 32.842,2.195 C32.842,2.195 30.885,6.444 30.885,11.919 C30.885,13.696 31.017,15.122 31.666,16.313 C32.244,17.373 33.914,18.985 36.392,18.998 L36.272,19.143 C40.101,19.856 43.054,22.547 43.000,27.998 ZM11.614,36.998 C2.006,36.998 -6.938,26.743 7.873,2.103 L7.890,2.103 L8.178,1.486 C8.376,1.065 8.880,0.881 9.304,1.077 C9.729,1.272 9.913,1.773 9.716,2.195 C9.716,2.195 7.759,6.444 7.759,11.919 C7.759,13.696 7.891,15.122 8.540,16.313 C9.117,17.373 10.788,18.985 13.266,18.998 L13.146,19.143 C16.975,19.856 19.928,22.547 19.874,27.998 C19.982,33.806 16.176,36.998 11.614,36.998 Z"/>
							</svg>
						</span>';
    }
    $result .= '<div class="modern_box_test_data"><p>' . esc_html($desc) . '</p></div>';
    if ($style == 'style3') {
        $result .= '<div class="modern_box_test_name"><h3>- ' . esc_html($name) . '</h3></div>';
        $result .= !empty($src) ? '<div class="modern_box_test_img"><img src="' . esc_url($src[0]) . '" alt="' . esc_html($name) . '"></div>' : '';
    }
    if ($style == 'style4') {
        $result .= '<div class="modern_box_test_header">';
        $result .= !empty($src) ? '<div class="modern_box_test_img"><img src="' . esc_url($src[0]) . '" alt="' . esc_html($name) . '"></div>' : '';
        $result .= '<div class="modern_box_test_name">
								<h3>' . esc_html($name) . '</h3>
								<span>' . esc_html($desi) . '</span>
							</div>
						</div>';
    }
    $result .= '</div>';
    $css = '';
    $css .= ($style == 'style4') ? '.modern_testi_box_' . $id . ' .modern_box_test_data{' : '.modern_testi_box_' . $id . '.modern_box_testimonial{';
    if ($color_style == 'solid') {
        $css .= (!empty($back_color)) ? 'background: ' . esc_html($back_color) . ';' : '';
    } else {
        $grad_values = array();
        $grad_values['type'] = $gradient_type;
        $grad_values['degree'] = $degree;
        $grad_values['color1'] = $grad_color1;
        $grad_values['color2'] = $grad_color2;
        $grad_values['percent1'] = $percent1;
        $grad_values['percent2'] = $percent2;
        $css .= modern_set_gradient_color($grad_values);
    }
    $css .= !empty($text_color) ? 'color: ' . esc_html($text_color) . ';' : '';
    //border
    if ($border == 'true') {
        $css .= !empty($border_color) ? 'border: 1px solid ' . esc_html($border_color) . ';' : '';
        $css .= !empty($border_radius) ? 'border-radius: ' . esc_html($border_radius) . ';' : '';
    }
    $css .= '}';

    //Box With Shadow(Style 2)
    if ($style == 'style2') {
        $css .= '.modern_testi_box_' . $id . '.modern_box_testimonial{';
        //enable shadow using border color
        $css .= !empty($shadow_color) ? 'box-shadow: 0px 11px 25px 0px ' . esc_html($shadow_color) . ';' : '';
        $css .= '}';
        $css .= '.modern_testi_box_' . $id . '.modern_box_testimonial2:after{';
        $css .= !empty($head_color) ? 'background-color: ' . esc_html($head_color) . ';' : '';
        $css .= '}';
    } elseif ($style == 'style3') {
        $css .= '.modern_testi_box_' . $id . ' .modern_box_testimonial_quote svg path{';
        $css .= !empty($head_color) ? 'fill: ' . esc_html($head_color) . ';' : '';
        $css .= '}';
    } elseif ($style == 'style4') {
        $css .= '.modern_testi_box_' . $id . '.modern_box_testimonial4 .modern_box_test_data:after{';
        $css .= !empty($back_color) ? 'border-top: 20px solid ' . esc_html($back_color) . ';' : 'border-top: 20px solid ' . esc_html($grad_color1) . ';';
        $css .= '}';
        $css .= '.modern_testi_box_' . $id . '.modern_box_testimonial4{';
        $css .= !empty($shadow_color) ? 'box-shadow: 0px 6px 18px 0px ' . esc_html($shadow_color) . ';' : '';
        $css .= '}';
    } else {
        $css .= '.modern_testi_box_' . $id . '.modern_box_testimonial{';
        //enable shadow using border color
        $css .= !empty($shadow_color) ? 'box-shadow: 0px 6px 18px 0px ' . esc_html($shadow_color) . ';' : '';
        $css .= '}';
    }
    $css .= '.modern_testi_box_' . $id . ' h3{';
    $css .= !empty($head_color) ? 'color: ' . esc_html($head_color) . ';' : '';
    $css .= '}';
    global $modern_index_css;
    $modern_index_css[] = $css;
    return $result;
}

/**
 * Modern Training Video
 */
add_shortcode('modern_traning_video', 'modern_traning_video_view');
function modern_traning_video_view($atts, $content)
{
    extract(shortcode_atts(array(
        'preview' => '',
        'desc' => '',
        'number' => '',
        'alignment' => '',

        'color_style' => 'solid',
        'back_color' => '',
        'grad_color1' => '',
        'grad_color2' => '',
        'percent1' => '',
        'percent2' => '',
        'gradient_type' => 'vertical',
        'degree' => '',
        'txt_color' => '',
        'arrow_color' => '',

        'btn_size' => 'small',
        'btn_style' => 'style1',
        'vid_link' => '',
        'btn_back_color' => '',
        'btn_icon_color' => '',
        'btn_border_color' => '',
        'hover_color' => '',
        'hb_color' => '',
        'hi_color' => '',
        'hbord_color' => '',

    ), $atts));
    $result = '';
    $id = uniqid();
    $src = wp_get_attachment_image_src($preview, 'full');

    if ($alignment == 'right') {
        $row_cls = ' right_video';
        $push = ' push-lg-6 push-md-6';
        $pull = ' pull-lg-6 pull-md-6';
    } else { $row_cls = $push = $pull = '';}

    $btn_css = array();
    $btn_css['id'] = $id;
    $btn_css['play_btn'] = 'on';
    $btn_css['btn_style'] = $btn_style;
    $btn_css['btn_back_color'] = $btn_back_color;
    $btn_css['btn_icon_color'] = $btn_icon_color;
    $btn_css['btn_border_color'] = $btn_border_color;
    $btn_css['hover_color'] = $hover_color;
    $btn_css['hb_color'] = $hb_color;
    $btn_css['hi_color'] = $hi_color;
    $btn_css['hbord_color'] = $hbord_color;

    $options = array();
    $options['id'] = $id;
    $options['size'] = $btn_size;
    $options['style'] = $btn_style;
    $options['icon_type'] = 'default';
    $options['icon'] = '';
    $options['action'] = 'vid_pop';
    $options['cust_link'] = '';
    $options['act_cls'] = 'modern_training_video_btn';
    $options['play_btn'] = 'on';

    $result .= '<div class="row' . esc_attr($row_cls) . '"><div class="col-lg-6 col-md-6' . esc_attr($push) . '">
					<div class="tra_video_box_' . $id . ' modern_tra_video_box">
						<img src="' . esc_url($src[0]) . '" alt="' . esc_attr__('Image Missing', 'modern') . '" class="img-fluid">';
    $result .= modern_play_button($options); //play button
    $result .= !empty($vid_link) ? '<input type="hidden" value="' . esc_url($vid_link) . '">' : '';
    $result .= '<div class="modern_tra_video_arrow">
							<svg
							 xmlns="http://www.w3.org/2000/svg"
							 xmlns:xlink="http://www.w3.org/1999/xlink"
							 width="141px" height="121px" viewBox="0 0 141 121">
							<defs><linearGradient id="PSgrad_0" x1="0%" x2="0%" y1="100%" y2="0%"><stop offset="0%" stop-color="rgb(255,176,208)" stop-opacity="1" /> <stop offset="79%" stop-color="rgb(255,117,140)" stop-opacity="1" /></linearGradient></defs><path fill-rule="evenodd"  fill="rgb(255, 255, 255)" d="M140.976,89.680 C140.586,90.823 140.279,91.970 139.968,93.092 C139.686,94.241 139.439,95.397 139.204,96.555 C138.742,98.874 138.453,101.223 138.264,103.577 C138.181,104.757 138.138,105.935 138.105,107.111 C138.083,108.291 138.118,109.470 138.154,110.645 C138.264,112.997 138.499,115.337 138.812,117.651 C138.968,118.799 138.166,119.860 137.022,120.020 C136.542,120.089 136.079,119.985 135.691,119.759 L135.393,119.587 L132.653,117.991 C131.747,117.455 130.824,116.941 129.925,116.392 C129.026,115.845 128.112,115.319 127.217,114.768 L124.525,113.121 C122.733,112.020 120.986,110.846 119.283,109.584 C117.587,108.311 115.917,106.984 114.377,105.386 C113.914,104.905 113.941,104.071 114.421,103.605 C114.712,103.322 115.122,103.138 115.490,103.213 L115.514,103.218 C116.617,103.435 117.641,103.830 118.682,104.166 C119.701,104.540 120.714,104.953 121.697,105.397 C123.670,106.277 125.567,107.310 127.393,108.445 C129.215,109.588 131.014,110.773 132.759,112.032 C133.406,112.498 134.041,112.981 134.676,113.463 C134.749,112.494 134.829,111.526 134.919,110.559 C135.032,109.342 135.186,108.130 135.326,106.922 C135.470,105.710 135.646,104.508 135.825,103.304 C136.000,102.101 136.210,100.905 136.417,99.711 L137.105,96.139 C137.348,94.948 137.509,93.745 137.789,92.566 L138.532,89.017 L138.537,88.992 C138.661,88.365 139.423,88.008 140.044,88.156 C140.664,88.309 141.100,88.944 140.950,89.568 C140.941,89.602 140.987,89.647 140.976,89.680 ZM128.534,100.923 C127.987,101.063 127.432,100.787 127.203,100.290 L127.183,100.246 C127.183,100.246 126.903,99.640 126.377,98.505 C125.840,97.378 125.158,95.688 124.136,93.605 C123.641,92.557 123.094,91.399 122.497,90.140 C121.869,88.896 121.190,87.554 120.463,86.119 C119.005,83.253 117.251,80.088 115.290,76.671 C114.298,74.968 113.183,73.240 112.110,71.411 C110.935,69.642 109.802,67.762 108.493,65.924 C105.999,62.160 103.115,58.374 100.044,54.529 C99.276,53.567 98.457,52.635 97.656,51.671 C96.857,50.710 96.037,49.754 95.173,48.828 C94.326,47.886 93.474,46.936 92.617,45.983 C91.731,45.056 90.840,44.127 89.946,43.191 C86.309,39.511 82.480,35.885 78.406,32.545 C74.339,29.202 70.152,25.974 65.796,23.141 C61.439,20.313 57.049,17.656 52.597,15.476 C51.501,14.897 50.394,14.362 49.284,13.860 C48.179,13.353 47.083,12.847 46.000,12.346 C43.789,11.452 41.650,10.507 39.502,9.765 C35.252,8.141 31.116,6.950 27.288,5.908 C25.366,5.415 23.500,5.038 21.739,4.628 C19.960,4.302 18.272,3.993 16.686,3.702 C15.089,3.482 13.595,3.274 12.213,3.084 C10.830,2.894 9.559,2.832 8.412,2.715 C6.132,2.481 4.276,2.451 3.030,2.398 C1.780,2.353 1.113,2.327 1.113,2.327 C0.476,2.302 -0.020,1.766 0.005,1.124 C0.030,0.486 0.567,-0.013 1.204,0.010 C1.212,0.010 1.225,0.013 1.233,0.013 C1.233,0.013 1.899,0.051 3.148,0.132 C4.400,0.227 6.218,0.260 8.583,0.536 C10.949,0.729 13.781,1.130 17.028,1.590 C18.642,1.884 20.359,2.196 22.170,2.522 C23.962,2.932 25.858,3.322 27.817,3.809 C31.726,4.804 35.955,5.949 40.306,7.526 C44.676,9.047 49.204,10.885 53.783,13.019 C58.377,15.128 62.985,17.605 67.558,20.313 C72.158,22.986 76.611,26.068 80.962,29.291 C85.327,32.504 89.402,36.094 93.322,39.723 C97.255,43.345 100.806,47.245 104.135,51.108 C105.754,53.077 107.360,55.004 108.805,56.991 C110.306,58.936 111.677,60.911 113.003,62.838 C114.330,64.764 115.478,66.737 116.664,68.589 C117.772,70.494 118.825,72.344 119.774,74.152 C120.680,75.984 121.633,77.695 122.374,79.403 C123.120,81.111 123.872,82.704 124.495,84.239 C125.088,85.790 125.643,87.236 126.157,88.579 C126.642,89.923 127.020,91.192 127.395,92.317 C127.774,93.442 128.084,94.455 128.305,95.352 C128.540,96.246 128.740,97.006 128.901,97.621 C129.210,98.853 129.374,99.513 129.374,99.513 C129.530,100.132 129.154,100.765 128.534,100.923 Z"/>
							</svg>
						</div>';
    //Model
    $result .= '<!-- Video Popup Start -->
								<div class="modal fade pc_popup modern_shaped_popup_video" role="dialog">
								  <div class="modal-dialog modal-lg">
									<div class="modal-content">
									  <div class="modal-body">
										<div class="pc_videodiv">
											<div class="embed-responsive embed-responsive-16by9">
												<iframe class="embed-responsive-item" src="" frameborder="0" allowfullscreen=""></iframe>
											</div>
										</div>
									</div>
									</div>
								  </div>
								</div>
								<!-- Video Popup End -->';
    $result .= '</div>
				</div>
				<div class="col-lg-6 col-md-6' . esc_attr($pull) . '">
					<div class="tra_video_' . $id . ' modern_tra_video_data_box">
						<span class="modern_tra_no">' . esc_html($number) . '</span>
						<p>' . esc_html($desc) . '</p>
					</div>
				</div></div>';
    $css = '';
    $css .= '.tra_video_' . $id . '.modern_tra_video_data_box{';

    if ($color_style == 'solid') {
        $css .= (!empty($back_color)) ? 'background-color: ' . esc_html($back_color) . ';' : '';
    } else {
        $grad_values = array();
        $grad_values['type'] = $gradient_type;
        $grad_values['degree'] = $degree;
        $grad_values['color1'] = $grad_color1;
        $grad_values['color2'] = $grad_color2;
        $grad_values['percent1'] = $percent1;
        $grad_values['percent2'] = $percent2;
        $css .= modern_set_gradient_color($grad_values);
    }
    $css .= '}';

    $css .= '.tra_video_' . $id . '.modern_tra_video_data_box p{';
    $css .= !empty($txt_color) ? 'color:' . $txt_color . ';' : '';
    $css .= '}';

    $css .= modern_play_button_styles($btn_css); //return play button css

    $css .= !empty($arrow_color) ? '.tra_video_box_' . $id . ' .modern_tra_video_arrow svg path{ fill: ' . $arrow_color . ' }' : '';
    global $modern_index_css;
    $modern_index_css[] = $css;
    return $result;
}

/**
 * Modern FAQ
 */
add_shortcode('modern_faq', 'modern_faq_view');
function modern_faq_view($atts, $content)
{
    extract(shortcode_atts(array(
        'style' => 'style1',
        'heading' => '',
        'back_color' => '',
        'txt_color' => '',
        'shadow_color' => '',
        'icon_back' => '',
        'icon_color' => '',
    ), $atts));
    $result = '';
    $id = uniqid();
    $cls = ($style == 'style2') ? ' modern_faq_style2' : '';
    $result .= '<div class="modern_faq_' . $id . ' modern_faq_box' . $cls . '">
					<div class="h2">' . esc_html($heading) . '</div>
					<p>' . $content . '</p>
				</div>';
    $css = '';
    $css .= '.modern_faq_' . $id . ' h1{';
    $css .= !empty($back_color) ? 'background-color: ' . esc_attr($back_color) . ';' : '';
    $css .= !empty($txt_color) ? 'color: ' . esc_attr($txt_color) . ';' : '';
    $css .= !empty($shadow_color) ? 'box-shadow: 0px 11px 21px 0px ' . esc_attr($shadow_color) . ';' : '';
    $css .= '}';
    if ($style == 'style2') {
        $css .= '.modern_faq_' . $id . '.modern_faq_style2:after{';
        $css .= !empty($icon_back) ? 'background-color: ' . esc_attr($icon_back) . ';' : '';
        $css .= !empty($icon_color) ? 'color: ' . esc_attr($icon_color) . ';' : '';
        $css .= '}';
    }
    global $modern_index_css;
    $modern_index_css[] = $css;
    return $result;
}

/**
 * Modern Accordion
 */
add_shortcode('modern_accordion', 'modern_accordion_view');
function modern_accordion_view($atts, $content)
{
    extract(shortcode_atts(array(
        'font_size' => '',
        'color_style' => 'solid',
        'back_color' => '',
        'grad_color1' => '',
        'grad_color2' => '',
        'percent1' => '',
        'percent2' => '',
        'gradient_type' => 'vertical',
        'degree' => '',
        'icon_color' => '',
        'head_color' => '',
    ), $atts));
    $result = '';
    $id = uniqid();
    global $acc_id;
    $acc_id = $id;
    $result .= '<div id="modern_accordion-' . $id . '" class="modern_accordion_' . $id . ' modern_accordion">
					<div class="card mb-0">
						' . do_shortcode($content) . '
					</div>
				</div>';
    $css = '';
    $css .= '.modern_accordion_' . $id . ' .card-header .card-title:after{';
    if ($color_style == 'solid') {
        $css .= (!empty($back_color)) ? 'background: ' . esc_html($back_color) . ';' : '';
    } else {
        $grad_values = array();
        $grad_values['type'] = $gradient_type;
        $grad_values['degree'] = $degree;
        $grad_values['color1'] = $grad_color1;
        $grad_values['color2'] = $grad_color2;
        $grad_values['percent1'] = $percent1;
        $grad_values['percent2'] = $percent2;
        $css .= modern_set_gradient_color($grad_values);
    }
    $css .= !empty($icon_color) ? 'color: ' . esc_html($icon_color) . '' : '';
    $css .= '}';

    $css .= '.modern_accordion_' . $id . ' .card-title{';
    $css .= (!empty($head_color)) ? 'color: ' . esc_html($head_color) . ';' : '';
    $css .= (!empty($font_size)) ? 'font-size: ' . rtrim($font_size, 'px') . 'px;' : '';
    $css .= '}';

    global $modern_index_css;
    $modern_index_css[] = $css;
    return $result;
}

add_shortcode('modern_accordion_child', 'modern_accordion_child_view');
function modern_accordion_child_view($atts, $content)
{
    extract(shortcode_atts(array(
        'heading' => '',
        'default_show' => '',
    ), $atts));
    global $acc_id;
    $result = '';
    $show = $default_show == 'true' ? ' show' : '';
    $collapsed = $default_show == 'true' ? '' : ' collapsed';
    $result .= '<a class="card-header' . $collapsed . '" data-toggle="collapse" href="#' . esc_html(sanitize_title($heading)) . '" aria-expanded="true">
					<span class="card-title">' . esc_html($heading) . '</span>
				</a>
				<div id="' . esc_html(sanitize_title($heading)) . '" class="card-body collapse' . $show . '" data-parent="#modern_accordion-' . $acc_id . '">
				   <div class="data">' . $content . '</div>
				</div>';
    return $result;
}

/**
 * Modern About Us
 */
add_shortcode('modern_about_us', 'modern_about_modern_view');
function modern_about_modern_view($atts, $content)
{
    extract(shortcode_atts(array(
        'image' => '',
        'head' => '',
        'btn_txt' => 'Read More',
        'btn_link' => '',
        'border_color' => '',
        'link_color' => '',
        'link_hover_color' => '',
        'head_color' => '',

    ), $atts));
    $result = '';
    $id = uniqid();
    $result .= '<div class="modern_what_section">
			<div class="row">
				<div class="col-lg-6 col-md-6 padder_right0">
					<img src="' . esc_url(wp_get_attachment_url($image)) . '" alt="' . esc_html($head) . '" class="img-fluid">
				</div>
				<div class="col-lg-6 col-md-6 padder_left0">
					<div class="modern_what_' . $id . ' modern_what_box">';
    if (!empty($head)) {
        $result .= '<section class="modern_fancy_heading text-left modern_center_right_border">
											<h2>' . esc_html($head) . '</h2>
										</section>';
    }
    $result .= '<div class="modern_about_wrap"><div class="modern_what_text">
							<p>' . $content . '</p>';
    $result .= !empty($btn_link) ? '<a href="' . esc_url($btn_link) . '">' . esc_html($btn_txt) . '</a>' : '';
    $result .= '</div>
								    </div>
					</div>
				</div>
			</div>
		</div>';
    $css = '';

    $css .= !empty($border_color) ? '.modern_what_' . $id . ' .modern_what_text{ border-color: ' . esc_attr($border_color) . '; }' : '';
    $css .= !empty($link_color) ? '.modern_what_' . $id . ' .modern_what_text a{ color: ' . esc_attr($link_color) . '; }' : '';
    $css .= !empty($link_color) ? '.modern_what_' . $id . ' .modern_what_text a:after{ background-color: ' . esc_attr($link_color) . '; }' : '';
    $css .= !empty($link_hover_color) ? '.modern_what_' . $id . ' .modern_what_text a:hover{ color: ' . esc_attr($link_hover_color) . '; }' : '';
    $css .= !empty($head_color) ? '.modern_what_' . $id . '.modern_what_box h2{ color: ' . esc_attr($head_color) . '; }' : '';
    $css .= !empty($border_color) ? '.modern_what_' . $id . '.modern_what_box h2:after{ background-color: ' . esc_attr($border_color) . '; }' : '';
    global $modern_index_css;
    $modern_index_css[] = $css;
    return $result;
}

/**
 * Modern Contact Info
 */
add_shortcode('modern_contact_info', 'modern_contact_info_view');
function modern_contact_info_view($atts, $content)
{
    extract(shortcode_atts(array(
        'number' => '',
        'email' => '',
        'address' => '',
        'text_color' => '',
        'text_hover_color' => '',
    ), $atts));
    $result = '';
    $id = uniqid();
    $result .= '<ul class="contact_' . $id . ' modern_contact_info">';
    $result .= '<li>
									<a href="tel:' . esc_html($number) . '">
										<span class="modern_con_info_icon"><i class="fas fa-phone-alt" aria-hidden="true"></i></span>
										<p class="modern_con_info_para">' . esc_html($number) . '</p>
									</a>
								</li>';
    $result .= '<li>
									<a href="mailto:' . esc_html($email) . '">
										<span class="modern_con_info_icon"><i class="fas fa-envelope" aria-hidden="true"></i></span>
										<p class="modern_con_info_para">' . esc_html($email) . '</p>
									</a>
								</li>';
    $result .= '<li>
									<a href="javacript:;">
										<span class="modern_con_info_icon"><i class="fas fa-map-marker-alt" aria-hidden="true"></i></span>
										<p class="modern_con_info_para">' . esc_html($address) . '</p>
									</a>
								</li>';
    $result .= '</ul>';
    $css = '';
    $css .= !empty($text_color) ? 'ul.contact_' . $id . ' li a{ color: ' . esc_attr($text_color) . '; }' : '';
    $css .= !empty($text_color) ? 'ul.contact_' . $id . ' li span.modern_con_info_icon{ border-color: ' . esc_attr($text_color) . '; }' : '';
    $css .= !empty($text_hover_color) ? 'ul.contact_' . $id . ' li a:hover{ color: ' . esc_attr($text_hover_color) . '; }' : '';
    global $modern_index_css;
    $modern_index_css[] = $css;
    return $result;
}

/**
 * Modern Guarantee Box
 */
add_shortcode('modern_guarantee_box', 'modern_guarantee_box_view');
function modern_guarantee_box_view($atts, $content)
{
    extract(shortcode_atts(array(
        'image' => '',
        'img_align' => 'left_corner',
        'box_color' => '',
        'border' => 'off',
        'border_style' => 'solid',
        'border_width' => '',
        'border_color' => '',
        'border_radius' => '',
    ), $atts));
    $result = '';
    $id = uniqid();
    $align = $img_align == 'top_left_corner' ? ' modern_guarantee_style1' : ($img_align == 'top_right_corner' ? ' modern_guarantee_style2' : '');
    $src = $img_align == 'left_corner' ? wp_get_attachment_image_url($image, array(200, 200)) : wp_get_attachment_image_url($image, 'full');
    $result .= '<div class="modern_guarantee_box' . esc_attr($align) . '">
					<div class="modern_guarantee_img">
						<img src="' . esc_url($src) . '" alt="' . esc_attr__('Image Missing', 'modern') . '" class="img-fluid">
					</div>
					<div class="modern_guarantee_data modern_guarantee_' . $id . '">' . wpautop($content) . '</div>
				</div>';
    $css = '';
    $css .= '.modern_guarantee_' . $id . '{';
    $css .= !empty($box_color) ? 'background-color: ' . esc_attr($box_color) . ';' : '';
    $css .= $border == 'on' ? 'border: ' . esc_attr(rtrim($border_width, 'px')) . 'px ' . esc_attr($border_style) . ' ' . esc_attr($border_color) . ';' : '';
    $css .= !empty($border_radius) ? 'border-radius: ' . esc_attr($border_radius) . ';' : '';
    $css .= '}';

    global $modern_index_css;
    $modern_index_css[] = $css;
    return $result;
}

/**
 * Modern Poster
 */
add_shortcode('modern_poster', 'modern_poster_view');
function modern_poster_view($atts, $content)
{
    extract(shortcode_atts(array(
        'image' => '',
        'heading' => '',
        'desc' => '',
        'number' => '',
        'supp_text' => '',
        'btn_text' => '',
        'btn_link' => '',
        'box_color' => '',
        'supp_back_color' => '',
        'txt_color' => '',
        'btn_back_clr' => '',
        'bbo_color' => '',
        'btn_txt_color' => '',
        'bbh_color' => '',
        'bth_color' => '',
        'bboh_color' => '',
    ), $atts));
    $result = '';
    $id = uniqid();

    $src = wp_get_attachment_image_url($image, 'full');
    $result .= '<div class="modern_poster_wrap">';
    $result .= !empty($src) ? '<div class="modern_poster_img"><img src="' . esc_url($src) . '" alt="' . esc_attr__('Image Missing', 'modern') . '" class="img-fluid"></div>' : '';
    $result .= '<div class="modern_poster_data modern_poster_' . esc_attr($id) . '">
						<h1>' . esc_html($heading) . '</h1>
						<p>' . esc_html($desc) . '</p>
						<div class="modern_poster_con">
							<span class="modern_poster_no">' . esc_html($number) . '</span>
							<div class="modern_poster_info">' . esc_html($supp_text) . '</div>
						</div>
						<a href="' . esc_url($btn_link) . '" class="modern_poster_btn">' . esc_html($btn_text) . '</a>
					</div>
				</div>';
    $css = '';

    $css .= '.modern_poster_' . esc_attr($id) . '{';
    $css .= !empty($box_color) ? 'background-color: ' . esc_attr($box_color) . ';' : '';
    $css .= !empty($txt_color) ? 'color: ' . esc_attr($txt_color) . ';' : '';
    $css .= '}';
    $css .= '.modern_poster_' . esc_attr($id) . ' p{';
    $css .= !empty($txt_color) ? 'color: ' . esc_attr($txt_color) . ';' : '';
    $css .= '}';

    $css .= '.modern_poster_' . esc_attr($id) . ' .modern_poster_con{';
    $css .= !empty($supp_back_color) ? 'background-color: ' . esc_attr($supp_back_color) . ';' : '';
    $css .= '}';

    $css .= '.modern_poster_' . esc_attr($id) . ' .modern_poster_btn{';
    $css .= !empty($btn_back_clr) ? 'background-color: ' . esc_attr($btn_back_clr) . ';' : '';
    $css .= !empty($btn_txt_color) ? 'color: ' . esc_attr($btn_txt_color) . ';' : '';
    $css .= !empty($bbo_color) ? 'border-color: ' . esc_attr($bbo_color) . ';' : '';
    $css .= '}';

    $css .= '.modern_poster_' . esc_attr($id) . ' .modern_poster_btn:hover{';
    $css .= !empty($bbh_color) ? 'background-color: ' . esc_attr($bbh_color) . ';' : '';
    $css .= !empty($bth_color) ? 'color: ' . esc_attr($bth_color) . ';' : '';
    $css .= !empty($bboh_color) ? 'border-color: ' . esc_attr($bboh_color) . ';' : '';
    $css .= '}';

    $css .= '.modern_poster_' . esc_attr($id) . ' .modern_poster_con .modern_poster_no:after{';
    $css .= !empty($box_color) ? 'background-color: ' . esc_attr($box_color) . ';' : '';
    $css .= '}';

    global $modern_index_css;
    $modern_index_css[] = $css;
    return $result;
}

/**
 * Modern Key Heading
 */
add_shortcode('modern_key_heading', 'modern_key_heading_view');
function modern_key_heading_view($atts, $content)
{
    extract(shortcode_atts(array(
        'main_head' => '',
        'box_number' => '',
        'box_head' => '',
        'alignment' => 'left',
        'main_head_back_color' => '',
        'main_head_txt_color' => '',
        'box_color_style' => 'solid',
        'box_back_color' => '',
        'back_color1' => '',
        'back_color2' => '',
        'back_percent1' => '',
        'back_percent2' => '',
        'back_gradient_type' => 'vertical',
        'back_grad_degree' => '',
        'box_txt_color' => '',
        'box_shadow' => '',
        'shadow_options' => '0px 4px 27px 0px #1917177d',
    ), $atts));
    $result = '';
    $id = uniqid();

    $cls = $alignment == 'right' ? ' modern_key_heading_right' : '';
    $result .= '<div class="modern_key_head_' . $id . ' modern_key_heading' . esc_attr($cls) . '">
					<div class="modern_key_heading_box">
						<span class="modern_key_head_no">' . esc_html($box_number) . '</span>
						<span class="modern_key_head_name">' . esc_html($box_head) . '</span>
					</div>
					<div class="modern_key_heading_text">
						<h3>' . esc_html($main_head) . '</h3>
					</div>
				</div>';
    $css = '';
    $css .= '.modern_key_head_' . $id . ' .modern_key_heading_box{';
    if ($box_color_style == 'solid') {
        $css .= (!empty($box_back_color)) ? 'background: ' . esc_html($box_back_color) . ';' : '';
    } else {
        $grad_values = array();
        $grad_values['type'] = $back_gradient_type;
        $grad_values['degree'] = $back_grad_degree;
        $grad_values['color1'] = $back_color1;
        $grad_values['color2'] = $back_color2;
        $grad_values['percent1'] = $back_percent1;
        $grad_values['percent2'] = $back_percent2;
        $css .= modern_set_gradient_color($grad_values);
    }
    $css .= (!empty($box_txt_color)) ? 'color: ' . esc_html($box_txt_color) . ';' : '';
    $css .= '}';

    $css .= !empty($main_head_back_color) ? '.modern_key_head_' . $id . ' .modern_key_heading_text{background-color: ' . esc_html($main_head_back_color) . ';}' : '';

    $css .= !empty($main_head_txt_color) ? '.modern_key_head_' . $id . ' .modern_key_heading_text h3{color: ' . esc_html($main_head_txt_color) . ';}' : '';
    if ($box_shadow == true) {
        $css .= !empty($shadow_options) ? '.modern_key_head_' . $id . ' .modern_key_heading_text{box-shadow: ' . esc_attr($shadow_options) . ';}' : '';
    }

    global $modern_index_css;
    $modern_index_css[] = $css;
    return $result;
}

/**
 * Modern Social Icons
 */
add_shortcode('modern_social_icons', 'modern_social_icons_view');
function modern_social_icons_view($atts, $content)
{
    extract(shortcode_atts(array(
        'facebook' => '',
        'twitter' => '',
        'google_plus' => '',
        'linkedin' => '',
        'pinterest' => '',
        'youtube' => '',
        'vine' => '',
        'instagram' => '',
        'tumblr' => '',
        'flickr' => '',
        'vimeo' => '',
        'dribbble' => '',
        'back_color' => '',
        'icon_color' => '',
        'hover_color' => '',
        'back_ho_color' => '',
        'icon_ho_color' => '',
        'border' => 'off',
        'border_style' => 'solid',
        'border_width' => '',
        'border_color' => '',
        'boh_color' => '',
        'border_radius' => '0px 0px 0px 0px',

    ), $atts));
    $result = '';
    $id = uniqid();

    $result .= '<div class="modern_social_' . $id . ' modern_so_icons"><ul>';

    if (!empty($facebook)) {
        $result .= '<li><a href="' . esc_url($facebook) . '"><img src="/wp-content/uploads/2023/10/facebook.svg" alt="facebook"></a></li>';
    }
    if (!empty($twitter)) {
        $result .= '<li><a href="' . esc_url($twitter) . '"><img src="/wp-content/uploads/2024/02/telegram-icon-512x512-z8lb0qsx.png" alt="telegram"></a></li>';
    }

    if (!empty($youtube)) {
        $result .= '<li><a href="' . esc_url($youtube) . '"><i class="fa fa-youtube" aria-hidden="true"></i></a></li>';
    }
    if (!empty($linkedin)) {
        $result .= '<li><a href="' . esc_url($linkedin) . '"><img src="/wp-content/uploads/2023/10/linkdn.svg" alt="linkedin"></a></li>';
    }
    if (!empty($pinterest)) {
        $result .= '<li><a href="' . esc_url($pinterest) . '"><i class="fa fa-pinterest" aria-hidden="true"></i></a></li>';
    }
    if (!empty($vine)) {
        $result .= '<li><a href="' . esc_url($vine) . '"><i class="fa fa-vine" aria-hidden="true"></i></a></li>';
    }
    if (!empty($instagram)) {
        $result .= '<li><a href="' . esc_url($instagram) . '"><img src="/wp-content/uploads/2023/10/instagram.svg" alt="instagram"></a></li>';
    }
    if (!empty($google_plus)) {
        $result .= '<li><a href="' . esc_url($google_plus) . '"><img src="/wp-content/uploads/2023/10/watchapp.svg" alt="watchapp"></a></li>';
    }
    if (!empty($tumblr)) {
        $result .= '<li><a href="' . esc_url($tumblr) . '"><i class="fa fa-tumblr" aria-hidden="true"></i></a></li>';
    }
    if (!empty($flickr)) {
        $result .= '<li><a href="' . esc_url($flickr) . '"><i class="fa fa-flickr" aria-hidden="true"></i></a></li>';
    }
    if (!empty($vimeo)) {
        $result .= '<li><a href="' . esc_url($vimeo) . '"><i class="fa fa-vimeo" aria-hidden="true"></i></a></li>';
    }
    if (!empty($dribbble)) {
        $result .= '<li><a href="' . esc_url($dribbble) . '"><i class="fa fa-dribbble" aria-hidden="true"></i></a></li>';
    }
    $result .= '</ul></div>';
    $css = '';
    $css .= '.modern_social_' . $id . '.modern_so_icons ul li a{';
    $css .= !empty($back_color) ? 'background-color: ' . esc_html($back_color) . ';' : '';
    $css .= !empty($icon_color) ? 'color: ' . esc_html($icon_color) . ';' : '';
    if ($border == 'on') {
        $css .= !empty($border_color) ? 'border: ' . esc_attr(rtrim($border_width, 'px')) . 'px ' . esc_attr($border_style) . ' ' . esc_attr($border_color) . ';' : '';
        $css .= !empty($border_radius) ? 'border-radius: ' . esc_html($border_radius) . ';' : '';
    } else {
        $css .= 'border: none;';
    }
    $css .= '}';
    //Icon On Hover
    if ($hover_color == 'true') {
        $css .= '.modern_social_' . $id . '.modern_so_icons ul li:hover a{';
        $css .= !empty($back_ho_color) ? 'background-color: ' . esc_html($back_ho_color) . ';' : '';
        $css .= !empty($icon_ho_color) ? 'color: ' . esc_html($icon_ho_color) . ';' : '';
        if ($border == 'on') {
            $css .= !empty($boh_color) ? 'border-color: ' . esc_html($boh_color) . ';' : '';
        }
        $css .= '}';
    }

    global $modern_index_css;
    $modern_index_css[] = $css;
    return $result;
}

/**
 * Modern Google Map
 */
add_shortcode('modern_google_map', 'modern_google_map_view');
function modern_google_map_view($atts, $content)
{
    extract(shortcode_atts(array(
        'api_key' => '',
        'map_style' => 'simple',
        'simple_lat_long' => '',
        'cluster_center_ll' => '',
        'cluster_lat_long' => '',
        'map_type' => 'ROADMAP',
        'map_zoom' => '7',
        'map_height' => '500px',

        'labels_icon' => '',
        'labels_color' => '#333333',
        'strock_color' => '',
        'water_color' => '#e9e9e9',
        'land_color' => '#f5f5f5',
        'road_color' => '#ffffff',
        'park_color' => '#dedede',
        'adminis_color' => '#5281eb',
    ), $atts));

    $result = '';
    $id = uniqid();
    $result .= '<div id="modern_map_' . $id . '" class="modern_google_map"></div>';

    if ($map_style == 'cluster') {
        //Center Latitude and Longitude
        $sll = explode(',', $cluster_center_ll);
        $sll = 'lat: ' . $sll[0] . ',lng: ' . $sll[1];
        $cll = explode('},', $cluster_lat_long);
    } else {
        $sll = explode(',', $simple_lat_long);
        $sll = 'lat: ' . $sll[0] . ',lng: ' . $sll[1];
        $cll = array();
    }
    ?>
    <script>
       var map;
      function modern_initMap() {
        map = new google.maps.Map(document.getElementById('modern_map_<?php echo $id; ?>'), {
          center: {<?php echo $sll; ?>},
          zoom: <?php echo esc_html($map_zoom); ?>,
		  mapTypeId:google.maps.MapTypeId.<?php echo esc_html($map_type); ?>,
		  styles: CustomMapStyles
        });
		<?php if ($map_style == 'cluster') {?>
		// Create an array of alphabetical characters used to label the markers.
        var labels = 'ABCDEFGHIJKLMNOPQRSTUVWXYZ';

        var markers = locations.map(function(location, i) {
          return new google.maps.Marker({
            position: location,
            label: labels[i % labels.length]
          });
        });

        // Add a marker clusterer to manage the markers.
        var markerCluster = new MarkerClusterer(map, markers,
            {imagePath: 'https://developers.google.com/maps/documentation/javascript/examples/markerclusterer/m'});
		<?php }?>
      }

	  var locations = [
		<?php
foreach ($cll as $val) {
        $trimed_ll = explode(',', trim($val, '{}'));
        echo '{lat: ' . $trimed_ll[0] . ', lng: ' . $trimed_ll[1] . '},';
    }
    ?>
      ];
	 var CustomMapStyles = [
	 {elementType: 'geometry', stylers: [{color: "<?php echo $strock_color; ?>"}]},
	 {elementType: 'labels.text.stroke', stylers: [{color: "<?php echo $strock_color; ?>"}]},
     {elementType: 'labels.text.fill', stylers: [{color: "<?php echo $road_color; ?>"}]},
    {
        "featureType": "water",
        "elementType": "geometry",
        "stylers": [
            {
                "color": "<?php echo $water_color; ?>"
            },
            {
                "lightness": 17
            }
        ]
    },
    {
        "featureType": "landscape",
        "elementType": "geometry",
        "stylers": [
            {
                "color": "<?php echo $land_color; ?>"
            },
            {
                "lightness": 20
            }
        ]
    },
    {
        "featureType": "road.highway",
        "elementType": "geometry.fill",
        "stylers": [
            {
                "color": "<?php echo $road_color; ?>"
            },
            {
                "lightness": 17
            }
        ]
    },
    {
        "featureType": "road.highway",
        "elementType": "geometry.stroke",
        "stylers": [
            {
                "color": "<?php echo $road_color; ?>"
            },
            {
                "lightness": 29
            },
            {
                "weight": 0.2
            }
        ]
    },
    {
        "featureType": "road.arterial",
        "elementType": "geometry",
        "stylers": [
            {
                "color": "<?php echo $road_color; ?>"
            },
            {
                "lightness": 18
            }
        ]
    },
    {
        "featureType": "road.local",
        "elementType": "geometry",
        "stylers": [
            {
                "color": "<?php echo $road_color; ?>"
            },
            {
                "lightness": 16
            }
        ]
    },
    {
        "featureType": "poi",
        "elementType": "geometry",
        "stylers": [
            {
                "color": "#f5f5f5"
            },
            {
                "lightness": 21
            }
        ]
    },
    {
        "featureType": "poi.park",
        "elementType": "geometry",
        "stylers": [
            {
                "color": "<?php echo $park_color; ?>"
            },
            {
                "lightness": 21
            }
        ]
    },
    {
        "elementType": "labels.text.fill",
        "stylers": [
            {
                "saturation": 36
            },
            {
                "color": "<?php echo $labels_color; ?>"
            },
            {
                "lightness": 40
            }
        ]
    },
    {
        "elementType": "labels.icon",
        "stylers": [
            {
                "visibility": "<?php echo $labels_icon == 'true' ? 'on' : 'off'; ?>"
            }
        ]
    },

    {
        "featureType": "administrative",
        "elementType": "geometry.stroke",
        "stylers": [
            {
                "color": "<?php echo $adminis_color; ?>"
            },
            {
                "lightness": 17
            },
            {
                "weight": 1.2
            }
        ]
    }
];
    </script>
  	<?php

    if ($map_style == 'cluster') {
        wp_enqueue_script('modern-map-cluster', 'https://developers.google.com/maps/documentation/javascript/examples/markerclusterer/markerclusterer.js', array(), time(), true);
    }
    wp_enqueue_script('modern-googlemap-main', 'https://maps.googleapis.com/maps/api/js?key=' . esc_html($api_key) . '&callback=modern_initMap', array(), time(), true);
    $css = '';
    $css .= '#modern_map_' . $id . '{ height: ' . esc_html(rtrim($map_height, 'px')) . 'px; }';

    global $modern_index_css;
    $modern_index_css[] = $css;
    return $result;
}

/**
 * Modern Blog Posts
 **/
add_shortcode('modern_blog_posts', 'modern_blog_posts_view');
function modern_blog_posts_view($atts, $content)
{
    extract(shortcode_atts(array(
        'style' => '',
        'columns' => '3',
        'number' => '',
        'post_cat' => '',
        'order_by' => '',
        'sorting' => '',
        'read_more' => '',
        'read_clr' => '',
        'read_ho_clr' => '',

        'post_design' => 'with_author_img',
        'title_color' => '',
        'title_ho_color' => '',
        'heading' => '',
        'head_back' => '',
        'txt_clr' => '',

        'slide_scroll' => '1',
        'dots' => 'on',
        'dots_color' => '',
        'arrows' => 'off',
        'arrow_back' => '',
        'arrow_icon_clr' => '',
        'arrow_back_ho' => '',
        'arrow_icon_clr_ho' => '',
        'autoplay' => 'off',
        'speed' => '2000',

        'enable_desc' => 'true',
        'enable_date' => '',
        'enable_author' => '',
        'enable_comment' => '',

        'post_data_clr' => '',
        'post_data_ho_clr' => '',
        'date_bak_clr' => '',
        'date_clr' => '',

    ), $atts));
    $result = $wrapper_classes = '';
    $id = uniqid();
    $file_dirurl = plugin_dir_url(__FILE__);

    $col = $columns == '1' ? '12' : ($columns == '2' ? '6' : ($columns == '4' ? '3' : '4'));
    $main_cls = $post_design == 'with_highlighted_date' ? ' modern_blog_style2' : ($post_design == 'with_view_all' ? ' modern_blog_style3' : ' modern_blog_style1');
    $wrapper_classes .= $main_cls;
    $wrapper_classes .= $style == 'slider' ? ' modern_slider_blog' : '';
    //$wrapper_classes .= $columns == '1' && $style != 'slider' ? ' style3_full_width' : '';
    $wrapper_classes .= $columns == '1' ? ' style3_full_width' : '';
    $wrapper_classes .= ' modern_blog_' . $id . '';

    $result .= '<div class="modern_blog_wrapper' . esc_attr($wrapper_classes) . '">';
    $result .= '<div class="row">';
    if ($style == 'slider') {
        $slider_data = json_encode(array('columns' => $columns, 'arrows' => $arrows, 'scrollto' => $slide_scroll, 'dots' => $dots, 'autoplay' => $autoplay, 'speed' => $speed));
        $result .= '<div class="col-xl-12 col-lg-12 col-sm-12 col-12"><div class="modern_blog_slider modern_post_slider" data-slider-data="' . esc_attr($slider_data) . '">';
    }

    if ($post_design == 'with_view_all' && $style != 'slider' && !empty($heading)) {
        $post_data = json_encode(array('icon_url' => $file_dirurl, 'columns' => $col, 'number' => $number, 'order_by' => $order_by, 'sorting' => $sorting, 'cat' => $post_cat));
        $result .= '<div class="col-xl-12 col-lg-12">
						<div class="modern_blog_head">
							<h4 class="modern_blog_category"><i class="fa fa-bolt" aria-hidden="true"></i>' . esc_html($heading) . '</h4>
							<a href="javascript:;" class="modern_blog_read_more modern_load_posts" data-post-data="' . esc_attr($post_data) . '">' . esc_html__('view all', 'modern') . '</a>
						</div>
					</div>';
    }

    $args = array(
        'post_type' => 'post',
        'posts_per_page' => !empty($number) ? (int) $number : -1,
        'orderby' => $order_by,
        'order' => $sorting,
        'category_name' => $post_cat != 'all' ? $post_cat : '',
    );
    $query = new WP_Query($args);

    while ($query->have_posts()) {
        global $post;

        $query->the_post();
        $number = get_comments_number();
        $commnet_no = $number <= 1 ? $number . ' Comment' : $number . ' Comments';
        $post_img = wp_get_attachment_image_src(get_post_thumbnail_id($post->ID), 'modern_post_570_370');

        if ($style == 'slider' && $post_design == 'with_view_all') {
            $post_img = wp_get_attachment_image_src(get_post_thumbnail_id($post->ID), 'modern_post_384_500');
            $src = $post_img[0];
            $user_img = $file_dirurl . 'images/user_white.svg';
            $comm_img = $file_dirurl . 'images/comment_white.svg';
        } else {
            if ($col == '6') {
                $src = $post_img[0];
            } elseif ($col == '4') {
                $src = function_exists('aq_resize') && !empty($post_img[0]) ? aq_resize($post_img[0], 370, 240) : '';
            } elseif ($col == '3') {
                $src = function_exists('aq_resize') && !empty($post_img[0]) ? aq_resize($post_img[0], 270, 175) : '';
            } else {
                $post_img = wp_get_attachment_image_src(get_post_thumbnail_id($post->ID), 'modern_post_384_500');
                $src = function_exists('aq_resize') && !empty($post_img[0]) ? aq_resize($post_img[0], 184, 240) : '';
            }
            $user_img = $file_dirurl . 'images/user.svg';
            $comm_img = $file_dirurl . 'images/comment.svg';
        }
        $trimed_words = $col == '12' ? wp_trim_words(get_the_content(), 50, '.') : ($style == 'slider' && $post_design == 'with_view_all' ? '' : wp_trim_words(get_the_content(), 15, '.'));

        $result .= $style != 'slider' ? '<div class="col-xl-' . esc_attr($col) . ' col-lg-' . esc_attr($col) . ' col-md-6 col-sm-12 col-12">'
        : '<div class="modern_blog_slides">';

        $result .= '<div class="modern_blog_box">';
        if (!empty($post_img)) {
            $result .= '<div class="modern_blog_img">
								<a href="' . get_the_permalink() . '"><img src="' . esc_url($src) . '" alt="' . get_the_title() . '"></a>';
            if ($post_design == 'with_highlighted_date') {
                $date = explode(',', get_the_date('d,M'));
                $result .= $enable_date == 'true' ? '<div class="modern_blog_date"><p>' . $date[0] . '<span>' . $date[1] . '</span></p></div>' : '';
            }
            $result .= '</div>';
        }
        $user_info = get_userdata($post->post_author);
        $fname = !empty($user_info->first_name) ? $user_info->first_name : $user_info->user_login;
        $lname = $user_info->last_name;
        $author = get_author_posts_url($post->post_author);
        $result .= '<div class="modern_blog_content">';

        if ($post_design != 'with_view_all') {
            $modern_local = modern_local_var();
            $result .= $enable_author == 'true' ? $modern_local->modern_post_author_image($post->post_author) : '';

            if ($post_design == 'with_highlighted_date') {
                if ($enable_author == 'true' || $enable_comment == 'true') {
                    $result .= '<div class="modern_blog_meta">
											<ul>';
                    $result .= !empty($fname) && $enable_author == 'true' ? '<li class="meta_user_name"><a href="' . esc_url($author) . '">' . esc_html__('By', 'modern') . ' - ' . esc_html($fname) . ' ' . esc_html($lname) . '</a></li>' : '';
                    $result .= $enable_comment == 'true' ? '<li class="meta_comment"><img class="meta_comment_img" src="' . $comm_img . '" alt="' . esc_attr__('Image Missing', 'modern') . '"/>
											<a href="' . esc_url(get_the_permalink()) . '#Comments">' . $commnet_no . '</a></li>' : '';
                    $result .= '</ul>
										</div>';
                }
            } else {
                if ($enable_author == 'true' || $enable_comment == 'true' || $enable_date == 'true') {
                    $result .= '<div class="modern_blog_meta">
											<ul>';
                    $result .= !empty($fname) && $enable_author == 'true' ? '<li class="meta_user_name"><a href="' . esc_url($author) . '">' . esc_html__('By', 'modern') . ' - ' . esc_html($fname) . ' ' . esc_html($lname) . '</a></li>' : '';
                    $result .= $enable_date == 'true' && $post_design != 'with_highlighted_date' ? '<li class="meta_date"><a href="' . esc_url(get_the_permalink()) . '">' . get_the_date() . '</a></li>' : '';
                    $result .= $enable_comment == 'true' ? '<li class="meta_comment"><img class="meta_comment_img" src="' . $comm_img . '" alt="' . esc_attr__('Image Missing', 'modern') . '"/>
											<a href="' . esc_url(get_the_permalink()) . '#Comments">' . $commnet_no . '</a></li>' : '';
                    $result .= '</ul>
										</div>';
                }
            }
        }
        $result .= '<div class="modern_blog_data">
									<h4 class="post_title"><a href="' . get_the_permalink() . '">' . mb_strimwidth(get_the_title(), 0, 40, '...') . '</a></h4>';
        $result .= $enable_desc == 'true' && !empty($trimed_words) ? '<p class="post_content">' . $trimed_words . '</p>' : '';
        $result .= $read_more == 'true' ? '<a href="' . get_the_permalink() . '" class="modern_transparent_blog_btn">Подробнее <img src="/wp-content/uploads/2023/07/cil_arrow-right-1.svg" alt=""></a>' : '';
        $result .= '</div>';
        if ($post_design == 'with_view_all') {
            $result .= '<div class="modern_blog_meta">
									<ul>';
            $result .= !empty($fname) && $enable_author == 'true' ? '<li><img class="meta_user_img" src="' . $user_img . '" alt="' . esc_attr__('Image Missing', 'modern') . '"/>' . esc_html__('By', 'modern') . ' - <a href="' . esc_url($author) . '" class="meta_user_name">' . esc_html($fname) . ' ' . esc_html($lname) . '</a> ' . esc_html__('On', 'modern') . ' <a href="' . get_the_permalink() . '" class="meta_date">' . get_the_date() . '</a></li>' : '';
            $result .= $enable_comment == 'true' ? '<li class="meta_comment"><img class="meta_comment_img" src="' . $comm_img . '" alt="' . esc_attr__('Image Missing', 'modern') . '"/>
									<a href="' . esc_url(get_the_permalink()) . '#Comments">' . $commnet_no . '</a></li>' : '';
            $result .= '</ul>
								</div>';
        }
        $result .= '</div>
						</div>
					</div>';
    }
    wp_reset_postdata();
    $result .= $style == 'slider' ? '</div></div>' : '';
    $result .= '</div>';
    $result .= '</div>';

    $css = '';
    $main_cls = '.modern_blog_' . $id . '';
    $css .= $main_cls . ' .modern_blog_head > .modern_blog_category{';
    $css .= !empty($head_back) ? 'background: ' . esc_attr($head_back) . ';' : '';
    $css .= !empty($txt_clr) ? 'color: ' . esc_attr($txt_clr) . ';' : '';
    $css .= '}';

    $css .= !empty($head_back) ? $main_cls . ' .modern_blog_head .modern_blog_read_more:after{background: ' . esc_attr($head_back) . ';}' : '';
    $css .= !empty($head_back) ? $main_cls . ' .modern_blog_head .modern_blog_read_more:hover{color: ' . esc_attr($head_back) . ';}' : '';

    //Post Data
    if ($post_design == 'with_view_all') {
        $data_cls = $main_cls . ' .modern_blog_meta';
        if (!empty($post_data_clr)) {
            $css .= $data_cls . ' ul li .meta_user_name,' . $data_cls . ' > ul > li .meta_date,' . $data_cls . ' ul li.meta_comment a{
				color: ' . esc_attr($post_data_clr) . '
			}';
        }
        if (!empty($post_data_ho_clr)) {
            $css .= $data_cls . ' .meta_user_name:hover,' . $data_cls . ' > ul > li .meta_date:hover,' . $data_cls . ' ul li.meta_comment a:hover{
				color: ' . esc_attr($post_data_ho_clr) . '
			}';
        }
    } else {
        $data_cls = $main_cls . ' .modern_blog_meta';
        if (!empty($post_data_clr)) {
            $css .= $data_cls . ' .meta_user_name a,' . $data_cls . ' ul .meta_date a,' . $data_cls . ' .meta_comment a{
				color: ' . esc_attr($post_data_clr) . '
			}';
        }
        if (!empty($post_data_ho_clr)) {
            $css .= $data_cls . ' .meta_user_name a:hover,' . $data_cls . ' ul .meta_date a:hover,' . $data_cls . ' .meta_comment a:hover{
				color: ' . esc_attr($post_data_ho_clr) . '
			}';
        }
        if ($post_design == 'with_highlighted_date') {
            $css .= $main_cls . ' .modern_blog_box > .modern_blog_img .modern_blog_date{ background: ' . esc_attr($date_bak_clr) . ' }';
            $css .= $main_cls . ' .modern_blog_box > .modern_blog_img .modern_blog_date p{ color: ' . esc_attr($date_clr) . ' }';
        }
    }
    //Post Title
    $css .= !empty($title_color) ? $main_cls . ' .post_title a{color: ' . esc_attr($title_color) . ';}' : '';
    $css .= !empty($title_ho_color) ? $main_cls . ' .post_title a:hover,.modern_blog_style3' . $main_cls . ' .post_title a:hover{color: ' . esc_attr($title_ho_color) . ';}' : '';
    //Read More
    $css .= !empty($read_clr) ? $main_cls . ' .modern_transparent_blog_btn{color: ' . esc_attr($read_clr) . ';}' : '';
    $css .= !empty($read_ho_clr) ? $main_cls . ' .modern_transparent_blog_btn:hover{color: ' . esc_attr($read_ho_clr) . ';}' : '';
    $css .= !empty($read_clr) ? $main_cls . ' .modern_blog_box > .modern_blog_img .modern_blog_date{background: ' . esc_attr($date_bak_clr) . ';}' : '';

    //Slider Dots/Arrow Color
    if ($style == 'slider') {
        $css .= !empty($dots_color) ? $main_cls . '.modern_slider_blog .slick-dots li button{background: ' . esc_attr($dots_color) . ';}' : '';
        $css .= !empty($arrow_back) ? $main_cls . ' .slick-prev, .slick-next,' . $main_cls . '.modern_slider_blog .modern_blog_slider .slick-arrow, .modern_blog_related .slick-arrow{background: ' . esc_attr($arrow_back) . ';}' : '';
        $css .= !empty($arrow_icon_clr) ? $main_cls . ' .slick-prev:before, .slick-next:before{color: ' . esc_attr($arrow_icon_clr) . ';}' : '';

        //Hover
        $css .= !empty($arrow_back_ho) ? $main_cls . ' .slick-prev, .slick-next:hover,' . $main_cls . '.modern_slider_blog .modern_blog_slider .slick-arrow:hover, .modern_blog_related .slick-arrow:hover{background: ' . esc_attr($arrow_back_ho) . ';}' : '';
        $css .= !empty($arrow_icon_clr_ho) ? $main_cls . ' .slick-prev:hover:before, .slick-next:hover:before{color: ' . esc_attr($arrow_icon_clr_ho) . ';}' : '';

        if ($post_design == 'with_highlighted_date' && $style == 'slider') {
            $css .= '.modern_blog_style2.modern_slider_blog .modern_blog_slider .slick-arrow:after{background-image: url(' . esc_url($file_dirurl . 'images/arrow.svg') . ');}';
            $css .= !empty($arrow_back_ho) ? $main_cls . '.modern_slider_blog .modern_blog_slider .slick-arrow:hover{background: ' . esc_attr($arrow_back_ho) . ';}' : '';
        }
    }

    global $modern_index_css;
    $modern_index_css[] = $css;
    return $result;
}

/**
 * Modern Pricing List
 */
add_shortcode('modern_pricing', 'modern_pricing_view');
function modern_pricing_view($atts, $content)
{
    extract(shortcode_atts(array(
        'plan_name' => '',
        'desc' => '',
        'price' => '',
        'currency' => '',
        'duration' => '',
        'btn_txt' => '',
        'btn_link' => '',
        'active_color' => '',
        'back_color' => '',
        'text_color' => '',
        'hb_color' => '',
        'ht_color' => '',
        'border' => '',
        'border_style' => 'solid',
        'border_width' => '',
        'border_color' => '',
        'border_radius' => '0px 0px 0px 0px',
        'h_border_color' => '',

        'back_type' => 'image',
        'box_bak_color' => '',
        'back_img' => '',
        'overlay' => '',
        'head_color' => '',
        'box_text_color' => '',
        'div_color' => '',

    ), $atts));
    $result = '';
    $id = uniqid();
    $result .= '<div class="modern_pricing_table modern_pricing_' . esc_attr($id) . '">
					<div class="modern_pricing_header">
						<h3>' . esc_html($plan_name) . '</h3>';
    $result .= !empty($desc) ? '<p>' . esc_html($desc) . '</p>' : '';
    $result .= '<h1><small>' . esc_html($currency) . '</small>' . esc_html($price) . '<span>/' . esc_html($duration) . '</span></h1>
					</div>
					<div class="modern_pricingg_content">
						<ul>' . do_shortcode($content) . '</ul>
					</div>
					<div class="modern_pricing_footer">
						<a href="' . esc_url($btn_link) . '" class="modern_button">' . esc_html($btn_txt) . '</a>
					</div>
				</div>';
    $css = '';
    if ($back_type == 'color' && !empty($box_bak_color)) {
        $css .= '.modern_pricing_' . $id . ':after{ background: ' . esc_attr($box_bak_color) . ' }';
    } else {
        $src = wp_get_attachment_image_src($back_img, 'full');
        $css .= !empty($back_img) ? '.modern_pricing_' . $id . '{ background-image: url(' . esc_url($src[0]) . ') }' : '';
    }
    $css .= !empty($overlay) ? '.modern_pricing_' . $id . ':after{ background: ' . esc_attr($overlay) . ' }' : '';
    $css .= !empty($box_text_color) ? '.modern_pricing_' . $id . ' .modern_pricingg_content ul li,.modern_pricing_' . $id . ' .modern_pricing_header p{ color: ' . esc_attr($box_text_color) . ' }' : '';
    $css .= !empty($head_color) ? '.modern_pricing_' . $id . ' .modern_pricing_header h3,.modern_pricing_' . $id . ' .modern_pricing_header h1{ color: ' . esc_attr($head_color) . ' }' : '';

    $css .= '.modern_pricing_' . $id . ' .modern_pricing_footer .modern_button{';
    $css .= !empty($back_color) ? 'background: ' . esc_attr($back_color) . ';' : '';
    $css .= !empty($text_color) ? 'color: ' . esc_attr($text_color) . ';' : '';
    if ($border == 'true') {
        $css .= 'border: ' . esc_attr(rtrim($border_width, 'px')) . 'px ' . esc_attr($border_style) . ' ' . esc_attr($border_color) . ';';
        $css .= 'border-radius: ' . esc_attr($border_radius) . '';
    }
    $css .= '}';

    $css .= '.modern_pricing_' . $id . ' .modern_pricing_footer .modern_button:hover,.modern_pricing_' . $id . '.modern_pricing_active .modern_pricing_footer .modern_button:hover{';
    $css .= !empty($hb_color) ? 'background: ' . esc_attr($hb_color) . ';' : '';
    $css .= !empty($ht_color) ? 'color: ' . esc_attr($ht_color) . ';' : '';
    $css .= !empty($h_border_color) ? 'border-color: ' . esc_attr($h_border_color) . ';' : '';
    $css .= '}';
    if (!empty($div_color)) {
        $css .= '.modern_pricing_' . $id . ' .modern_pricing_header h1 span{ color: ' . esc_attr($div_color) . '; }';
        $css .= '.modern_pricing_' . $id . ' .modern_pricing_header h3:after{ background: ' . esc_attr($div_color) . '; }';
    }

    global $modern_index_css;
    $modern_index_css[] = $css;
    return $result;
}
/**
 * Modern Pricing List Child
 */
add_shortcode('modern_pricing_list', 'modern_pricing_list_view');
function modern_pricing_list_view($atts, $content)
{
    extract(shortcode_atts(array(
        'heading' => '',
    ), $atts));
    $result = '';
    $result .= '<li>' . esc_html($heading) . '</li>';

    return $result;
}

/**
 * Modern Instagram
 */
add_shortcode('modern_instagram', 'modern_instagram_view');
function modern_instagram_view($atts, $content)
{
    extract(shortcode_atts(array(
        'username' => '',
        'number' => '',
    ), $atts));
    $result = '';
    if ('' !== $username) {
        $media_array = get_instagram_images($username);
        if (is_wp_error($media_array)) {
            echo wp_kses_post($media_array->get_error_message());
        } else {
            // filter for images only?
            $media_array = array_filter($media_array, 'check_insta_images_only');

            // slice list down to required limit.
            $limit = !empty($number) ? $number : 8;
            $media_array = array_slice($media_array, 0, $limit);
            ?>
				<div class="modern_instagram_info">
					<ul>
						<?php
foreach ($media_array as $item) {
                echo '<li><a href="' . esc_url($item['link']) . '"><img src="' . esc_url($item['small']) . '" alt="' . esc_attr($item['description']) . '" title="' . esc_attr($item['description']) . '"  class="img-responsive"/></a></li>';
            }?>
					</ul>
					<div class="instagram_user_info"><i class="fa fa-instagram" aria-hidden="true"></i><a href="<?php echo esc_url("https://www.instagram.com/" . $username); ?>"><?php echo esc_html($username); ?></a></div>
				</div>
				<?php
}
    }
}

/**
 * Modern Pricing Compare Table
 */
add_shortcode('modern_pricing_compare', 'modern_pricing_compare_view');
function modern_pricing_compare_view($atts, $content)
{
    extract(shortcode_atts(array(
        'pro_fea_head' => '',
        'heading1' => '',
        'heading2' => '',
        'back_clr' => '',
        'txt_clr' => '',
        'icon' => '',
        'icon_clr' => '',
    ), $atts));
    $result = '';
    $id = uniqid();
    global $table_icn;
    $table_icn = $icon;
    $result .= '<table class="sp_table table-responsive modern_table_' . esc_attr($id) . '" style="visibility: visible;">
						<tbody>
							<tr>
								<th>' . $pro_fea_head . '</th>
								<th>' . $heading1 . '</th>
								<th>' . $heading2 . '</th>
							</tr>
							' . do_shortcode($content) . '
						</tbody>
				</table>';
    $css = '';
    $css .= '.modern_table_' . esc_attr($id) . ' tr th{ background-color: ' . esc_attr($back_clr) . '; color: ' . esc_attr($txt_clr) . ' }';
    $css .= !empty($icon_clr) ? '.modern_table_' . esc_attr($id) . ' .modern_table_icon{ color: ' . esc_attr($icon_clr) . '; }' : '';
    $css .= !empty($back_clr) ? '.modern_table_' . esc_attr($id) . ' .sp_blue_color{ color: ' . esc_attr($back_clr) . '; }' : '';

    global $modern_index_css;
    $modern_index_css[] = $css;
    return $result;
}

add_shortcode('modern_compare_list', 'modern_compare_list_view');
function modern_compare_list_view($atts, $content)
{
    extract(shortcode_atts(array(
        'colm1' => '',
        'colm2' => '',
        'colm3' => '',
    ), $atts));
    global $table_icn;
    $result = '';
    $result .= '<tr>
					<td class="sp_money"><span class="modern_table_icon"><i class="' . esc_attr($table_icn) . '" aria-hidden="true"></i></span>' . $colm1 . '</td>
					<td class="sp_blue_color sp_black">' . $colm2 . '</td>
					<td class="sp_blue_color sp_black">' . $colm3 . '</td>
				</tr>';
    return $result;
}

add_shortcode('modern_blog_slider', 'modern_blog_slider_view');
function modern_blog_slider_view($atts, $content)
{
    extract(shortcode_atts(array(
        'left_head' => '',
        'right_head' => '',
        'number' => '',
        'cat' => '',
        'order_by' => '',
        'sorting' => '',
        'color' => '',
        'auto' => '',
        'auto_speed' => 4000,
    ), $atts));

    $result = '';
    $auto = !empty($auto) ? true : false;
    $slider_data = json_encode(array('columns' => 1, 'arrows' => true, 'scrollto' => 1, 'dots' => false, 'autoplay' => $auto, 'speed' => $auto_speed));

    $result .= '<div class="modern_banner_slider">
	<div class="modern_banner_overlay_txt modern_website_name">
		<h1>' . esc_html($left_head) . '</h1>
	</div>
	<div class="modern_banner_overlay_txt modern_trending">
		<h1>' . esc_html($right_head) . '</h1>
	</div>

	<div class="modern_blog_banner" data-slider-data="' . esc_attr($slider_data) . '">';
    $args = array(
        'post_type' => 'post',
        'posts_per_page' => !empty($number) ? $number : 6,
        'orderby' => $order_by,
        'order' => $sorting,
        'category_name' => $cat != 'all' ? $cat : '',
    );
    $query = new WP_Query($args);
    while ($query->have_posts()) {
        global $post;
        $query->the_post();
        $post_img = wp_get_attachment_image_src(get_post_thumbnail_id($post->ID), 'full');

        $user_info = get_userdata($post->post_author);
        $fname = !empty($user_info->first_name) ? $user_info->first_name : $user_info->user_login;
        $lname = $user_info->last_name;
        $author = get_author_posts_url($post->post_author);
        $count = get_comments_number();
        $comments = $count > 1 ? $count . 'Comments' : $count . 'Comment';

        $user_icon = plugin_dir_url(__FILE__) . 'images/user.svg';
        $comm_icon = plugin_dir_url(__FILE__) . 'images/comment.svg';
        $result .= '<div class="modern_blog_slides">
						<div class="modern_blog_box">
							<div class="modern_blog_img">
								<a href="' . esc_url(get_the_permalink()) . '"><img src="' . esc_url($post_img[0]) . '" alt="' . esc_attr(get_the_title()) . '"></a>
							</div>
							<div class="modern_blog_content">
								<div class="modern_blog_data">';
        $cats = get_the_category();
        foreach ($cats as $cat) {
            $result .= $cat->name != 'Uncategorized' ? '<h6 class="post_category"><a href="' . esc_url(get_category_link($cat->term_id)) . '">' . esc_html($cat->name) . '</a></h6>' : '';
        }
        $result .= '<h4 class="post_title"><a href="' . esc_url(get_the_permalink()) . '">' . esc_html(get_the_title()) . '</a></h4>
									<p class="post_content">' . esc_html(get_the_excerpt()) . '</p>
								</div>
								<div class="modern_blog_meta">
									<ul>
										<li><img class="meta_user_img" src="' . esc_url($user_icon) . '" alt="' . esc_attr($fname) . '"/>By - <a href="#" class="meta_user_name">' . esc_html($fname) . ' ' . esc_html($lname) . '</a> ' . esc_html__('On', 'modern') . ' <span class="meta_date">' . esc_html(get_the_date()) . '</span></li>
										<li class="meta_comment"><img class="meta_comment_img" src="' . esc_url($comm_icon) . '" alt="' . esc_attr__('Image Missing', 'modern') . '"/>
										<a href="' . esc_url(get_the_permalink()) . '#comment">' . esc_html($comments) . '</a></li>
									</ul>
								</div>
							</div>
						</div>
					</div>';
    }
    wp_reset_postdata();
    $result .= '</div>
</div>';
    if (!empty($color)) {
        $css = '';
        $css .= '.modern_banner_slider .modern_blog_data .post_category a,.modern_banner_slider .modern_blog_box > .modern_blog_content > .modern_blog_data >.post_title > a:hover,.modern_banner_slider .modern_blog_box > .modern_blog_content > .modern_blog_meta > ul > li .meta_user_name,.modern_banner_slider .slick-arrow:hover:before{ color: ' . esc_attr($color) . '; }';
        $css .= '.modern_banner_slider .modern_blog_data .post_category:after{ background: ' . esc_attr($color) . '; }';
        global $modern_index_css;
        $modern_index_css[] = $css;
    }
    return $result;

}

/**
 * Modern Custom Navigation
 */
add_shortcode('modern_navi_menu', 'modern_navi_menu_view');
function modern_navi_menu_view($atts)
{
    extract(shortcode_atts(array(
        'header_menu' => '',
    ), $atts));
    ob_start();
    $modern_redux = modern_global_redux();
    $align = $modern_redux['menu_alginment'];
    $args = array('menu' => $header_menu, 'container' => 'div', 'container_class' => 'modern_nav ' . $align . '', 'depth' => 4, 'menu_class' => 'modern-menu');
    //Mega Menu Enable
    $locations = get_nav_menu_locations();
    if (isset($locations['modern_mega_menu'])) {
        $menu = get_term($locations['modern_mega_menu'], 'nav_menu');
        $items = wp_get_nav_menu_items($menu->name);
        if (!empty($items)) {
            $args['theme_location'] = 'modern_mega_menu';
            $args['walker'] = new modern_Mega_Menu();
            $args['menu_class'] = 'modern-mega-menu';
        }
    }
    wp_nav_menu($args);

    echo '<div class="modern_header_icon">
				<ul>
					<li class="modern_nav_toggle">
						<span></span>
						<span></span>
						<span></span>
					</li>
				</ul>
			</div>';

    $output = ob_get_contents();
    ob_end_clean();
    return $output;

}

/** Instagram Widget **/
add_shortcode('modern_instagram_widget', 'modern_instagram_widget_view');
function modern_instagram_widget_view($atts, $content)
{
    extract(shortcode_atts(array(
        'title' => '',
        'username' => '',
        'number' => '',
        'target' => '',
        'link' => '',
    ), $atts));
    $instance = array(
        'title' => $title,
        'username' => $username,
        'number' => $number,
        'target' => $target,
        'link' => $link,
    );
    $args = array(
        'before_widget' => '<section id="%1$s" class="widget">',
        'after_widget' => '</section>',
        'before_title' => '<h2 class="widget-title"><span>',
        'after_title' => '</span></h2>',
    );
    global $wp_widget_factory;
    // to avoid unwanted warnings let's check before using widget
    if (is_object($wp_widget_factory) && isset($wp_widget_factory->widgets, $wp_widget_factory->widgets['modern_Instagram_Widget'])) {
        ob_start();
        the_widget('modern_Instagram_Widget', $instance, $args);
        $output = ob_get_contents();
        ob_end_clean();
        return $output;
    }

}

/** Blog Posts Widget **/
add_shortcode('modern_blog_posts_widget', 'modern_blog_posts_widget_view');
function modern_blog_posts_widget_view($atts, $content)
{
    extract(shortcode_atts(array(
        'title' => '',
        'post_style' => 'with_small_image',
        'number' => '',
        'post_image' => 'on',
        'post_cat' => 'all',
        'clr1' => '',
        'clr2' => '',
    ), $atts));
    $instance = array(
        'title' => $title,
        'post_style' => $post_style,
        'post_number' => $number,
        'post_image' => $post_image,
        'post_cat' => $post_cat,
    );
    $id = uniqid();
    $args = array(
        'before_widget' => '<section id="%1$s" class="widget modern_blog_posts mv4_blog_' . $id . '">',
        'after_widget' => '</section>',
        'before_title' => '<h2 class="widget-title"><span>',
        'after_title' => '</span></h2>',
    );
    global $wp_widget_factory;
    // to avoid unwanted warnings let's check before using widget
    if (is_object($wp_widget_factory) && isset($wp_widget_factory->widgets, $wp_widget_factory->widgets['modern_Blog_Posts_Widget'])) {
        ob_start();
        the_widget('modern_Blog_Posts_Widget', $instance, $args);
        $output = ob_get_contents();
        ob_end_clean();
        $css = '';
        $css .= '.sidebar_blog .modern_footer .mv4_blog_' . $id . '.modern_blog_posts .post_title > a,.mv4_blog_' . $id . ' .post_title a,.mv4_blog_' . $id . ' .modern_blog_meta > ul > li .meta_date{ color: ' . esc_attr($clr1) . '; }';
        $css .= '.mv4_blog_' . $id . ' .post_title a:hover,.sidebar_default .modern_footer .modern_blog_posts.mv4_blog_' . $id . ' .post_title a:hover,.sidebar_blog .modern_blog_posts.mv4_blog_' . $id . ' .modern_blog_meta > ul > li .meta_date,.modern_footer .mv4_blog_' . $id . ' .modern_blog_meta > ul > li .meta_date{ color: ' . esc_attr($clr2) . '; }';
        global $modern_index_css;
        $modern_index_css[] = $css;
        return $output;
    }

}

/** Contact Information Widget **/
add_shortcode('modern_contact_info_widget', 'modern_contact_info_widget_view');
function modern_contact_info_widget_view($atts, $content)
{
    extract(shortcode_atts(array(
        'title' => '',
        'address' => '',
        'website_txt' => '',
        'website_link' => '',
        'email' => '',
        'phone' => '',
        'clr1' => '',
        'clr2' => '',
    ), $atts));
    $instance = array(
        'title' => $title,
        'address' => $address,
        'website' => $website_txt,
        'website_link' => $website_link,
        'email' => $email,
        'phone' => $phone,
    );
    $id = uniqid();
    $args = array(
        'before_widget' => '<section id="%1$s" class="widget mt4_info_' . $id . '">',
        'after_widget' => '</section>',
        'before_title' => '<h2 class="widget-title"><span>',
        'after_title' => '</span></h2>',
    );
    global $wp_widget_factory;
    // to avoid unwanted warnings let's check before using widget
    if (is_object($wp_widget_factory) && isset($wp_widget_factory->widgets, $wp_widget_factory->widgets['modern_Widget_ContactInfo'])) {
        ob_start();
        the_widget('modern_Widget_ContactInfo', $instance, $args);
        $output = ob_get_contents();
        ob_end_clean();
        $css = '';
        $css .= '.mt4_info_' . $id . ' .modern_footer .widget_contact ul li p,.mt4_info_' . $id . ' .modern_footer .widget_contact ul li a,.mt4_info_' . $id . ' .widget_contact ul li p,.mt4_info_' . $id . ' .widget_contact ul li a{ color: ' . esc_attr($clr1) . '; }';
        $css .= '.mt4_info_' . $id . ' .widget_contact ul li > span,.mt4_info_' . $id . ' .widget_contact ul li p span,.mt4_info_' . $id . ' .widget_contact ul li a span, .mt4_info_' . $id . '.widget_contact ul li a:hover,.mt4_info_' . $id . ' .widget_contact ul li a:hover,.mt4_info_' . $id . ' .sidebar_blog .widget_contact ul li a:hover,.mt4_info_' . $id . ' .widget_contact ul > li > a:hover{ color: ' . esc_attr($clr2) . '; }';
        global $modern_index_css;
        $modern_index_css[] = $css;
        return $output;
    }
}

/** Twitter Feed Widget **/
add_shortcode('modern_twitter_feed_widget', 'modern_twitter_feed_widget_view');
function modern_twitter_feed_widget_view($atts, $content)
{
    extract(shortcode_atts(array(
        'title' => '',
        'count_feed' => '',
        'consumer_key' => '',
        'consumer_secret' => '',
        'oauth_access_token' => '',
        'oauth_access_token_secret' => '',
        'clr1' => '',
        'clr2' => '',
    ), $atts));
    $instance = array(
        'title' => $title,
        'count_feed' => $count_feed,
        'consumer_key' => $consumer_key,
        'consumer_secret' => $consumer_secret,
        'oauth_access_token' => $oauth_access_token,
        'oauth_access_token_secret' => $oauth_access_token_secret,
    );
    global $wp_widget_factory;
    // to avoid unwanted warnings let's check before using widget
    if (is_object($wp_widget_factory) && isset($wp_widget_factory->widgets, $wp_widget_factory->widgets['modern_Twitter_Feed'])) {
        ob_start();
        $args = array(
            'before_widget' => '<section id="%1$s" class="widget">',
            'after_widget' => '</section>',
            'before_title' => '<h2 class="widget-title"><span>',
            'after_title' => '</span></h2>',
        );
        the_widget('modern_Twitter_Feed', $instance, $args);
        $output = ob_get_contents();
        ob_end_clean();
        $css = '';
        $css .= '.modern_footer .widget_twitter_feed .twitter_feeds ul li h6 a{ color: ' . esc_attr($clr1) . '; }';
        $css .= '.sidebar_default .widget_twitter_feed .twitter_feeds ul li span,.widget ul li a:hover,.widget_twitter_feed .twitter_feeds ul li span{ color: ' . esc_attr($clr2) . '; }';
        global $modern_index_css;
        $modern_index_css[] = $css;
        return $output;
    }
}

/** Get Followers Widget **/
add_shortcode('modern_get_followers_widget', 'modern_get_followers_widget_view');
function modern_get_followers_widget_view($atts, $content)
{
    extract(shortcode_atts(array(
        'title' => '',
        'widget_text' => '',
        'facebook_link' => '',
        'twitter_link' => '',
        'youtube_link' => '',
        'instagram_link' => '',
        'pinterest_link' => '',
        'rss_link' => '',
        'clr1' => '',
        'clr2' => '',
    ), $atts));
    $instance = array(
        'title' => $title,
        'widget_text' => $widget_text,
        'facebook_link' => $facebook_link,
        'twitter_link' => $twitter_link,
        'youtube_link' => $youtube_link,
        'instagram_link' => $instagram_link,
        'pinterest_link' => $pinterest_link,
        'rss_link' => $rss_link,
    );
    global $wp_widget_factory;
    // to avoid unwanted warnings let's check before using widget
    if (is_object($wp_widget_factory) && isset($wp_widget_factory->widgets, $wp_widget_factory->widgets['modern_Widget_Followers'])) {
        ob_start();
        $args = array(
            'before_widget' => '<section id="%1$s" class="widget">',
            'after_widget' => '</section>',
            'before_title' => '<h2 class="widget-title"><span>',
            'after_title' => '</span></h2>',
        );
        the_widget('modern_Widget_Followers', $instance, $args);
        $output = ob_get_contents();
        ob_end_clean();
        $css = '';
        $css .= '.widget_follow .widget-title span{ color: ' . esc_attr($clr1) . '; }';
        $css .= '.modern_follow_us p{ color: ' . esc_attr($clr2) . '; }';
        global $modern_index_css;
        $modern_index_css[] = $css;
        return $output;
    }
}
?>