<?php

/**
 * Template for displaying content of single course.
 *
 * This template can be overridden by copying it to yourtheme/learnpress/single-course/content.php.
 *
 * @author   ThimPress
 * @package  Learnpress/Templates
 * @version  3.0.0
 */
$requirements = carbon_get_the_post_meta('requirements');
$audience = carbon_get_the_post_meta('audience');
$programm = carbon_get_the_post_meta('programm');
defined('ABSPATH') || exit();
$date_cources = CFS()->get('date_cources');
$finish_course = CFS()->get('dateend_cources');
$location_cources = CFS()->get('location_cources');
$values = CFS()->get('format_lesson');
$tabs = learn_press_get_course_tabs();
$locktime = carbon_get_the_post_meta('locktime');
if (empty($tabs)) {
    return;
}
$course_id = absint($instance['course_id']);
$course    = learn_press_get_course($course_id);
// $active_tab = 'overview';
$active_tab = key($tabs);
?>

<div class="course-content course-summary-content">
    <div class="container">
        <div class="row">
            <!-- Первый блок (половина страницы на мобильных устройствах) -->
            <div class="col-md-8">
                <div class="learnpress-tabs-info">
                    <div class="tabs">
                        <button class="tablinks" data-tab="tab1">Описание</button>
                        <?php if (!empty($programm)) : ?>
                            <button class="tablinks" data-tab="tab2">Программа</button>
                        <?php endif; ?>

                        <?php if (!empty($audience)) : ?>
                            <button class="tablinks" data-tab="tab3">Аудитория</button>
                        <?php endif; ?>

                        <?php if (!empty($requirements)) : ?>
                            <button class="tablinks" data-tab="tab4">Требования</button>
                        <?php endif; ?>
                    </div>
                    <div class="tabcontent" id="tab1">
                        <p><?php the_content(); ?></p>
                    </div>
                    <div class="tabcontent" id="tab2">
                        <?php if (!empty($programm)) : ?>

                            <div class="row">

                                <div class="column programm-wrapper">
                                    <div class="programm-list">
                                        <?php foreach ($programm as $item) : ?>
                                            <div class="programm-list__item" data-aos="fade-left">
                                                <div class="head">
                                                    <h2><?php echo $item['title']; ?></h2>

                                                </div>
                                                <div class="content">
                                                    <p><?php echo wpautop($item['desc']); ?></p>
                                                </div>
                                            </div>
                                        <?php endforeach; ?>
                                    </div>
                                </div>

                            </div>

                        <?php endif; ?>
                    </div>
                    <div class="tabcontent" id="tab3">
                        <?php if (!empty($audience)) : ?>

                            <div class="row">

                                <div class="column audience-wrapper">
                                    <div class="audience-list">
                                        <?php foreach ($audience as $item) : ?>
                                            <div class="audience-list__item" data-aos="fade-left">
                                                <div class="head">
                                                    <h2><?php echo $item['title']; ?></h2>

                                                </div>
                                                <div class="content">
                                                    <p><?php echo wpautop($item['desc']); ?></p>
                                                </div>
                                            </div>
                                        <?php endforeach; ?>
                                    </div>
                                </div>

                            </div>

                        <?php endif; ?>
                    </div>
                    <div class="tabcontent" id="tab4">
                        <?php if (!empty($requirements)) : ?>

                            <div class="row">

                                <div class="column requirements-wrapper">
                                    <div class="requirements-list">
                                        <?php foreach ($requirements as $item) : ?>
                                            <div class="programm-list__item requirements-list__item" data-aos="fade-left">
                                                <div class="head">
                                                    <h2><?php echo $item['title']; ?></h2>

                                                </div>
                                                <div class="content">
                                                    <p><?php echo wpautop($item['desc']); ?></p>
                                                </div>
                                            </div>
                                        <?php endforeach; ?>
                                    </div>
                                </div>

                            </div>

                        <?php endif; ?>
                    </div>
                    <!--<a href="<?php home_url(); ?>/course-schedule/" class="cources-program">Скачать программу курса <img src="/wp-content/uploads/2023/09/mdi_download.png" alt=""></a>-->
                </div>
            </div>
            <!-- Второй блок (половина страницы на мобильных устройствах) -->
            <div class="col-md-4 md-f">
                <div class="form">
                    <div class="form-title-course-h2">Регистрация на ближайший курс</div>
                    <p class="form-title-course"><?php the_title(); ?></p>
                    <p class="course-duration-content">Продолжительность - <span><?php echo learn_press_get_post_translated_duration(get_the_ID(), esc_html__('Lifetime access', 'learnpress')); ?></span>
                    <p>
                        <?php if (!empty($locktime)) : ?>


                            <script>
                                function updateCourseInfo(date, location, format) {
                                    document.getElementById('course-data-start').value = date;
                                    document.getElementById('date-course-hidden').value = date;

                                    document.getElementById('course-pretitle-location').innerHTML = '<img src="/wp-content/uploads/2023/08/location.png" alt="">' + location;

                                    var destinationBlock = document.querySelector('.course-pretitle-destination');
                                    if (format == 'Дистанционно') {
                                        destinationBlock.innerHTML = '<i style="margin-right: 5px;" class="fa fa-laptop" title="Дистанционно" aria-hidden="true"></i> Онлайн';
                                    } else if (format == 'В аудитории') {
                                        destinationBlock.innerHTML = '<img src="/wp-content/uploads/2023/08/offline.png" alt=""> Оффлайн';
                                    }
                                }
                            </script>

                            <script>
                                window.onload = function() {
                                    var selectedDate = document.querySelector('input[name="course-date"]:checked');

                                    if (selectedDate) {
                                        var onchangeValue = selectedDate.getAttribute('onchange');

                                        var dateMatch = onchangeValue.match(/updateCourseInfo\('([^']+)'/);

                                        if (dateMatch && dateMatch.length >= 2) {
                                            var startDate = dateMatch[1];
                                            var location = '<?php echo $item['location-course']; ?>';
                                            var format = '<?php echo $item['course-format']; ?>';

                                            updateCourseInfo(startDate, location, format);
                                        }
                                    }
                                };
                            </script>


                            <?php foreach ($locktime as $item) : ?>
                                <?php
                                $dateStart = $item['date-start'];
                                $currentDate = date('Y-m-d');

                                if ($currentDate <= $dateStart) {
                                ?>
                    <div class="course-ringle-info">

                        <input type="radio" <?php if ($_GET['date'] == $item['date-start']) : ?> checked="checked" <?php endif; ?> name="course-date" id="" onchange="updateCourseInfo('<?php echo date('d.m.Y', strtotime($item['date-start'])); ?> - <?php echo date('d.m.Y', strtotime($item['date-finish'])); ?>', '<?php echo $item['location-course']; ?>', '<?php echo $item['course-format']; ?>')">

                        <div class="date">
                            <?php echo date('d.m.Y', strtotime($dateStart)); ?>
                        </div>
                        <div class="location">
                            <?php echo $item['location-course']; ?>
                        </div>
                        <div class="format">
                            <?php
                                    $course_format = $item['course-format'];

                                    if ($course_format == 'online') {
                                        echo '<img src="/wp-content/uploads/2023/10/laptop.svg" title="Дистанционно" alt="Онлайн">';
                                    } else if ($course_format == 'offline') {
                                        echo '<img src="/wp-content/uploads/2023/10/home.svg" title="В аудитории" alt="Оффлайн">';
                                    }



                            ?>

                        </div>
                    </div>

                <?php
                                }
                ?>

            <?php endforeach; ?>
            <script>
                function updateCourseInfo(date, location, format) {
                    var dateElement = document.getElementById('course-data-start');
                    dateElement.value = date;

                    var hiddenDateElement = document.getElementsByName('date-course-hidden')[0];
                    hiddenDateElement.value = date;

                    if (location.trim() !== '') {
                        var locationElement = document.querySelector('.course-pretitle-location');
                        locationElement.innerHTML = '<img src="/wp-content/uploads/2023/08/location.png" alt="">' + location;
                    }

                    var formatElement = document.querySelector('.course-pretitle-destination');
                    if (format === 'online') {
                        formatElement.innerHTML = '<img src="/wp-content/uploads/2023/10/laptop.svg" title="Дистанционно" alt="Онлайн"> Онлайн';
                    } else if (format === 'offline') {
                        formatElement.innerHTML = '<img src="/wp-content/uploads/2023/10/home.svg" title="В аудитории" alt="Оффлайн"> Оффлайн';
                    }
                }
            </script>
        <?php else : ?>

            <?php
                            $date_cources = CFS()->get('date_cources');
                            $current_date = date('Y-m-d');

                            if (!empty($date_cources) && strtotime($date_cources) > strtotime($current_date)) {
            ?>
                <div class="course-ringle-info">
                    <div class="date">
                        <?php echo date('d.m.Y', strtotime($date_cources)); ?>
                    </div>
                    <div class="location"><?php echo CFS()->get('location_cources'); ?></div>
                    <div class="format">
                        <?php
                                $values = CFS()->get('format_lesson');
                                foreach ($values as $key => $label) {
                                    if ($label == 'Дистанционно') {
                                        echo '<img src="/wp-content/uploads/2023/09/icon-on.png" alt="">';
                                    } elseif ($label == 'В аудитории') {
                                        echo '<img src="/wp-content/uploads/2023/09/icon-off.png" alt="">';
                                    }
                                }
                        ?>
                    </div>
                </div>
            <?php
                            }
            ?>
        <?php endif; ?>
        <div class="botton-course">

            <?php
            $date_cources = CFS()->get('date_cources');
            $finish_course = CFS()->get('dateend_cources');
            $values = CFS()->get('format_lesson');
            $course_url = get_permalink();
            $additional_dates = carbon_get_the_post_meta('locktime');

            if ($additional_dates) {
            ?>
                <button type="button" class="btn btn-primary" data-toggle="modal" data-target="#exampleModalCenter-<?= get_the_ID() ?>">Записаться</button>

                <?php
                foreach ($additional_dates as $add_date) {
                    $today = date('Y-m-d');
                    $date_cources = $add_date['date-start'];
                    $finish_course = $add_date['date-finish'];
                    $location_cources = $add_date['location-course'];
                    $formay_cources = $add_date['course-format'];

                    if ($date_cources < $today || $i == 6) {
                        continue;
                    }

                ?>

                    <div class="modal fade" id="exampleModalCenter-<?= get_the_ID() ?>" tabindex="-1" role="dialog" aria-labelledby="exampleModalCenterTitle" aria-hidden="true">
                        <div class="modal-dialog modal-dialog-centered" role="document">
                            <div class="modal-content">
                                <div class="modal-header">
                                    <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                                        <span aria-hidden="true">&times;</span>
                                    </button>
                                </div>
                                <div class="modal-reheader">
                                    <h4 class="modal-title" id="exampleModalLongTitle">Оставить заявку</h4>
                                    <span>на обучение на курсе<span>
                                </div>
                                <div class="modal-body">
                                    <form class="contact" id="myForm" action="<?php esc_url(get_template_directory_uri()) ?>/mail.php" method="post">
                                        <div class="course-pretitle">
                                            <textarea rows="2" name="title-course" id="text-title" disabled>Курс <?= get_the_title() ?></textarea>
                                            <input type="hidden" name="title-course" value="<?= get_the_title() ?>">
                                            <div class="pretitle-info" id="<?= $select1 ?>" data-start-hidden>
                                                <div class="course-pretitle-date">
                                                    <img src="/wp-content/uploads/2023/08/calendar.png" alt="">
                                                    <input type="text" name="date-course" id="course-data-start" value="<?php if (empty($date_cources) || empty($finish_course)) {
                                                                                                                            echo '';
                                                                                                                        } else {
                                                                                                                            echo date('d.m.Y', strtotime($date_cources)) . ' - ' . date('d.m.Y', strtotime($finish_course));
                                                                                                                        } ?>" disabled>
                                                    <input type="hidden" name="date-course-hidden" value="<?php if (empty($date_cources) || empty($finish_course)) {
                                                                                                                echo '';
                                                                                                            } else {
                                                                                                                echo date('d.m.Y', strtotime($date_cources)) . ' - ' . date('d.m.Y', strtotime($finish_course));
                                                                                                            } ?>">
                                                </div>
                                                <?php if (!empty($location_cources)) : ?>
                                                    <div class="course-pretitle-location">
                                                        <img src="/wp-content/uploads/2023/08/location.png" alt="">
                                                        <?= $location_cources ?>
                                                    </div>
                                                <?php endif; ?>
                                                <input type="hidden" name="location_cources" value="<?= htmlspecialchars($location_cources) ?>">
                                                <div class="course-pretitle-destination">

                                                </div>
                                            </div>
                                            <a class="choice-course" href="<?= home_url() ?>/course-schedule/">Выбрать
                                                другой курс</a>
                                        </div>
										<div class="note"></div>
                                        <div class="form-group">
                                            <label for="exampleInputEmail1">Имя</label>
                                            <input type="text" class="form-control" name="name" id="exampleInputEmail1" aria-describedby="emailHelp" placeholder="Ваше имя">
                                            <div id="name-error" class="error-message"></div>
                                        </div>
                                        <div class="form-group">
                                            <label for="exampleInputEmail1">Номер телефона</label>
                                            <input type="tel" class="form-control" name="phone" id="exampleInputEmail1" aria-describedby="emailHelp" placeholder="Номер телефона">
                                            <div id="phone-error" class="error-message"></div>
                                        </div>
                                        <div class="form-group">
                                            <label for="exampleInputPassword1">Email</label>
                                            <input type="email" class="form-control" name="email" id="exampleInputPassword1" placeholder="Ваш Е-mail">
                                            <div id="email-error" class="error-message"></div>
                                        </div>
                                        <div class="form-group">
                                            <label for="exampleInputPassword1">Дополнительная информация</label>
                                            <textarea name="info" id="exampleInputPassword1" cols="30" rows="10" placeholder="Ваш комментарий"></textarea>
                                        </div>
										
<!--										<div class="g-recaptcha" data-sitekey="6LemjKYpAAAAAOucxOOe-nShAk-UihGM1k736lfG"></div>-->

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
                }
            } else {
                $date_cources = CFS()->get('date_cources');
                $finish_course = CFS()->get('dateend_cources');
                $location_cources = CFS()->get('location_cources');
                $values = CFS()->get('format_lesson');
                $course_url = get_permalink();
                $today = date('Y-m-d');

        ?>
        <button type="button" class="btn btn-primary" data-toggle="modal" data-target="#exampleModalCenter-<?= get_the_ID() ?>">Записаться</button>
        <div class="modal fade" id="exampleModalCenter-<?= get_the_ID() ?>" tabindex="-1" role="dialog" aria-labelledby="exampleModalCenterTitle" aria-hidden="true">
            <div class="modal-dialog modal-dialog-centered" role="document">
                <div class="modal-content">
                    <div class="modal-header">
                        <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                            <span aria-hidden="true">&times;</span>
                        </button>
                    </div>
                    <div class="modal-reheader">
                        <h4 class="modal-title" id="exampleModalLongTitle">Оставить заявку</h4>
                        <span>на обучение на курсе<span>
                    </div>
                    <div class="modal-body">
                        <form class="contact" id="myForm" action="<?= esc_url(get_template_directory_uri()) ?>/mail.php" method="post">
                            <div class="course-pretitle">
                                <textarea rows="2" name="title-course" id="text-title" disabled>Курс <?= get_the_title() ?></textarea>
                                <input type="hidden" name="title-course" value="<?= get_the_title() ?>">
                                <?php
                                if (!empty($date_cources)) {
                                    $current_date = date('Y-m-d');
                                    $date_cources_formatted = date('Y-m-d', strtotime($date_cources));

                                    if ($date_cources_formatted >= $current_date) {
                                ?>
                                        <div class="pretitle-info" id="<?= $select1 ?>" data-start-hidden>
                                            <div class="course-pretitle-date">
                                                <img src="/wp-content/uploads/2023/08/calendar.png" alt="">
                                                <input type="text" name="date-course" id="course-data-start" value="<?= date('d.m.Y', strtotime($date_cources)) . ' - ' . date('d.m.Y', strtotime($finish_course)) ?>" disabled>
                                                <input type="hidden" name="date-course-hidden" value="<?= date('d.m.Y', strtotime($date_cources)) . ' - ' . date('d.m.Y', strtotime($finish_course)) ?>">
                                            </div>
                                            <?php if (!empty($location_cources)) : ?>
                                                <div class="course-pretitle-location">
                                                    <img src="/wp-content/uploads/2023/08/location.png" alt="">
                                                    <?= $location_cources ?>
                                                </div>
                                            <?php endif; ?>
                                            <input type="hidden" name="location_cources" value="<?= htmlspecialchars($location_cources) ?>">
                                            <div class="course-pretitle-destination">
                                                <?php
                                                $values = CFS()->get('format_lesson');
                                                foreach ($values as $key => $label) {
                                                    if ($label == 'Дистанционно') {
                                                        echo '<i style="margin-right: 5px;" class="fa fa-laptop" title="Дистанционно" aria-hidden="true"></i> Онлайн';
                                                    } elseif ($label == 'В аудитории') {
                                                        echo '<img src="/wp-content/uploads/2023/08/offline.png" alt=""> Оффлайн';
                                                    }
                                                }
                                                ?>
                                            </div>
                                        </div>
                                <?php
                                    }
                                }
                                ?>

                                <a class="choice-course" href="<?= home_url() ?>/course-schedule/">Выбрать
                                    другой курс</a>
                            </div>
                        </form>
                    </div>
                    <form style="padding: 0px 42px 42px 42px;">
						<div class="note"></div>
                        <div class="form-group">
                            <label for="exampleInputEmail1">Имя</label>
                            <input type="text" class="form-control" name="name" id="exampleInputEmail1" aria-describedby="emailHelp" placeholder="Ваше имя">
                            <div id="name-error" class="error-message"></div>
                        </div>
                        <div class="form-group">
                            <label for="exampleInputEmail1">Номер телефона</label>
                            <input type="tel" class="form-control" name="phone" id="exampleInputEmail1" aria-describedby="emailHelp" placeholder="Номер телефона">
                            <div id="phone-error" class="error-message"></div>
                        </div>
                        <div class="form-group">
                            <label for="exampleInputPassword1">Email</label>
                            <input type="email" class="form-control" name="email" id="exampleInputPassword1" placeholder="Ваш Е-mail">
                            <div id="email-error" class="error-message"></div>
                        </div>
                        <div class="form-group">
                            <label for="exampleInputPassword1">Дополнительная информация</label>
                            <textarea name="info" id="exampleInputPassword1" cols="30" rows="10" placeholder="Ваш комментарий"></textarea>
                        </div>
<!--						<div class="g-recaptcha" data-sitekey="6LemjKYpAAAAAOucxOOe-nShAk-UihGM1k736lfG"></div>-->

                        <div class="h-captcha" data-sitekey="abcc9f2a-deb2-4a3a-8052-f65e827cdd24" data-force="true"></div>

                        <div class="button-group"><button type="submit" class="btn btn-primary">Отправить</button></div>
                    </form>
                </div>
            </div>
        </div>
        </div>
    </div>
</div>
<?php
            }
?>
</div>
</div>
</div>
</div>
<div class="row">

</div>
</div>


<?php echo do_shortcode('[my_shortcode_related_cources]'); ?>


<!-- <div class="container container-related">
    <div class="container container-related containerst">
        <div class="row">
            <div class="col-12" data-aos='fade-up' data-aos='fade-up' data-aos-duration="1500">
                <div class="section_tittle">
                    <div>
                        <h2>Вас может заинтересовать</h2>
                    </div>
                    <a href="<?php home_url(); ?>/course-schedule/" class="all-cources">Расписание <img src="/wp-content/uploads/2023/07/cil_arrow-right.svg" alt=""></a>
                </div>
                <div class="row qw" id="list">



                </div>
            </div>
        </div>
    </div>
</div> -->

<div class="container container-answer">
    <div class="row">
        <div class="col-md-6 col-sm-12 contact-container-all">
            <div class="help-block">
                <div class="back-question">У вас остались вопросы?</div>
                <p>Закажите консультацию и мы будем рады ответить на все ваши вопросы!</p>
                <div class="back-link">
                    <a href="tel:77008700777"><i class="fa fa-phone" aria-hidden="true"></i> +7 (700) 870-07-77</a>
                    <a href="mailto:info@dtu.kz"><i class="fa fa-envelope" aria-hidden="true"></i> info@dtu.kz</a>
                </div>
            </div>
        </div>
        <div class="col-md-6 col-sm-12 help-block__form contact-container-all">
            <?php echo do_shortcode('[contact-form-7 id="101454" title="Форма - вопрос"]') ?>
        </div>
    </div>
</div>
</div>