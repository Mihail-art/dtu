<?php

/**
 * Renders a course card with details.
 *
 * @param array $args {
 *     An array of arguments for displaying a course card.
 *
 *     @type int      $id            The course ID.
 *     @type string   $date_start    The start date of the course.
 *     @type string   $date_end      The end date of the course.
 *     @type string   $location      The location of the course.
 *     @type string   $title         The title of the course.
 *     @type string   $url           The URL to the course detail page.
 *     @type array    $format_lesson The format of the lesson (e.g., 'Дистанционно', 'В аудитории').
 * }
 */
function the_course_card($args)
{

  static $iteration = 0;


  $id_uniq = $args['id'] . '_' . $iteration;

  $format_date_course = (!empty($args['date_start']) && !empty($args['date_end'])) ? date('d.m.Y', strtotime($args['date_start'])) . ' - ' . date('d.m.Y', strtotime($args['date_end'])) : '';

  $format_start_date = date_i18n('j F', strtotime($args['date_start']));

  $duration = learn_press_get_post_translated_duration($args['id'], esc_html__('Lifetime access', 'learnpress'));
?>


  <div class="col-md-4 col-xl-4 col-sm-12 item">
    <div class="upcoming-items">
      <div>
        <div class="title">
          <div class="upcoming-items-h2">
            <a href="<?php echo $args['url']; ?>"><?php echo $args['title']; ?></a>
          </div>
        </div>
        <div class="upcoming-meta">
          <div class="upcoming-meta">
            <div class="time">
              <img src="/wp-content/uploads/2023/07/mdi_calendar-month.svg" alt="">
              <?php echo $format_start_date; ?>
            </div>
            <div class="date-iqual">
              <img src="/wp-content/uploads/2023/07/mdi_calendar-clock.svg" alt="">
              <?php echo $duration; ?>
            </div>
            <div class="location">
              <img src="/wp-content/uploads/2023/07/mdi_map-marker-outline.svg" alt="">
              <?php echo $args['location']; ?>
            </div>
          </div>
        </div>
      </div>
      <div class="upcoming-btn">
        <a href="<?php echo $args['url']; ?>" class="course-permalink">Подробнее</a>
        <a type="button" class="btn btn-primary" data-toggle="modal" data-target="#exampleModalCenter-<?php echo $id_uniq; ?>">Записаться</a>
        <div class="modal fade" id="exampleModalCenter-<?php echo $id_uniq; ?>" tabindex="-1" role="dialog" aria-labelledby="exampleModalCenterTitle" aria-hidden="true">
          <div class="modal-dialog modal-dialog-centered" role="document">
            <div class="modal-content">
              <div class="modal-header">
                <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                  <span aria-hidden="true">&times;</span>
                </button>
              </div>
              <div class="modal-reheader">
                <h4 class="modal-title" id="exampleModalLongTitle">Оставить заявку</h4>
                <span>на обучение на курсе</span>
              </div>
              <div class="modal-body">
                <form class="contact" id="myForm-<?php echo $id_uniq; ?>" action="<?php echo get_template_directory_uri(); ?>/mail.php" method="post">
                  <div class="course-pretitle">
                    <textarea rows="2" name="title-course" id="text-title" disabled>Курс <?php echo $args['title']; ?></textarea>
                    <input type="hidden" name="title-course" value="<?php echo $args['title']; ?>">
                    <div class="pretitle-info" id="select1-<?php echo $id_uniq; ?>" data-start-hidden>
                      <div class="course-pretitle-date">
                        <img src="/wp-content/uploads/2023/08/calendar.png" alt="">
                        <input type="text" name="date-course" id="course-data-start" value="<?php echo $format_date_course; ?>" disabled>
                        <input type="hidden" name="date-course-hidden" value="<?php echo $format_date_course; ?>">
                      </div>

                      <?php if ($args['location']) : ?>
                        <div class="course-pretitle-location">
                          <img src="/wp-content/uploads/2023/08/location.png" alt="">
                          <?php echo $args['location']; ?>
                        </div>
                      <?php endif; ?>
                      <input type="hidden" name="location_cources" value="<?php echo $args['location']; ?>">
                      <div class="course-pretitle-destination">

                        <?php foreach ($args['format_lesson'] as $key => $label) : ?>
                          <?php switch ($label) {
                            case 'online':
                            case 'Дистанционно': ?>
                              <i style="margin-right: 5px;" class="fa fa-laptop" title="Дистанционно" aria-hidden="true"></i> Онлайн
                            <?php break;
                            case 'offline':
                            case 'В аудитории': ?>
                              <img src="/wp-content/uploads/2023/08/offline.png" alt=""> Оффлайн
                          <?php break;
                          } ?>
                        <?php endforeach; ?>

                      </div>
                    </div>
                    <a class="choice-course" href="<?php echo home_url(); ?>/course-schedule/">Выбрать другой курс</a>
                  </div>
                  <div class="note"></div>
                  <div class="form-group">
                    <label for="exampleInputEmail-<?php echo $id_uniq; ?>">Имя</label>
                    <input type="text" class="form-control" name="name" id="exampleInputEmail-<?php echo $id_uniq; ?>" placeholder="Ваше имя">
                    <div id="name-error" class="error-message"></div>
                  </div>
                  <div class="form-group">
                    <label for="exampleInputEmail-<?php echo $id_uniq; ?>">Номер телефона</label>
                    <input type="tel" class="form-control" name="phone" id="exampleInputEmail-<?php echo $id_uniq; ?>" placeholder="Номер телефона">
                    <div id="phone-error" class="error-message"></div>
                  </div>
                  <div class="form-group">
                    <label for="exampleInputPassword-<?php echo $id_uniq; ?>">Email</label>
                    <input type="email" class="form-control" name="email" id="exampleInputPassword-<?php echo $id_uniq; ?>" placeholder="Ваш Е-mail">
                    <div id="email-error" class="error-message"></div>
                  </div>
                  <div class="form-group">
                    <label for="exampleInputPassword-<?php echo $id_uniq; ?>">Дополнительная информация</label>
                    <textarea name="info" id="exampleInputPassword-<?php echo $id_uniq; ?>" cols="30" rows="10" placeholder="Ваш комментарий"></textarea>
                  </div>
<!--					<div class="g-recaptcha" data-sitekey="6LemjKYpAAAAAOucxOOe-nShAk-UihGM1k736lfG"></div>-->

                    <div class="h-captcha" data-sitekey="abcc9f2a-deb2-4a3a-8052-f65e827cdd24" data-force="true"></div>

                  <div class="button-group"><button type="submit" class="btn btn-primary">Отправить</button></div>
                </form>
              </div>
            </div>
          </div>
        </div>
      </div>
    </div>
  </div>


<?php

  $iteration++;
}


function get_the_course_card_html($args) {
  ob_start();
  the_course_card($args);
  $content = ob_get_clean();
  return $content;
}



function get_array_course_with_repeater_date($limit = 0)
{

  $post_id = get_the_ID();

  $current_terms = get_the_terms($post_id, 'course_category');
  $category_ids = array();
  if (!empty($current_terms) && !is_wp_error($current_terms)) {
      foreach ($current_terms as $term) {
          $category_ids[] = $term->term_id;
      }
  }

  $args = array(
    'post_type'      => 'lp_course',
    'posts_per_page' => -1,
    // 'post__not_in'   => array($post_id)
  );

  if (!empty($category_ids)) {
    $args['tax_query'] = array(
        array(
            'taxonomy' => 'course_category',
            'field'    => 'term_id',
            'terms'    => $category_ids,
        ),
    );
}

  $courses = array();

  $query = new WP_Query($args);


  while ($query->have_posts()) {
    $query->the_post();
    $id = get_the_ID();
    $title = get_the_title();
    $url = get_the_permalink();
    $date_start_simple = get_post_meta($id, 'date_cources', true);
    $date_end_simple = get_post_meta($id, 'dateend_cources', true);
    $location_simple = get_post_meta($id, 'location_cources', true);
    $format_lesson = CFS()->get('format_lesson');


    if (!empty($date_start_simple) && strtotime($date_start_simple) >= strtotime(date('Y-m-d'))) {
      $courses[] = array(
        'id' => $id,
        'title' => $title,
        'url' => $url,
        'date_start' => $date_start_simple,
        'date_end' => $date_end_simple,
        'location' => $location_simple,
        'format_lesson' => $format_lesson
      );
    }

    $repeat_field = carbon_get_post_meta($id, 'locktime');
    foreach ($repeat_field as $repeat_item) {
      $date_start_repeater = $repeat_item['date-start'];
      $date_end_repeater = $repeat_item['date-finish'];
      $location_repeater = $repeat_item['location-course'];
      $format = [$repeat_item['course-format']];

      if (!empty($date_start_repeater) && strtotime($date_start_repeater) >= strtotime(date('Y-m-d'))) {
        $courses[] = array(
          'id' => $id,
          'title' => $title,
          'url' => $url,
          'date_start' => $date_start_repeater,
          'date_end' => $date_end_repeater,
          'location' => $location_repeater,
          'format_lesson' => $format
        );
      }
    }
  }


  usort($courses, function ($a, $b) {
    return strtotime($a['date_start']) - strtotime($b['date_start']);
  });

  if ($limit > 0) {
    return array_slice($courses, 0, $limit);
  }

  return $courses;
}
