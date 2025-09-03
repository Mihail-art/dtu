<?php

/**
 * Template for displaying course content within the loop.
 *
 * This template can be overridden by copying it to yourtheme/learnpress/content-course.php
 *
 * @author  ThimPress
 * @package LearnPress/Templates
 * @version 4.0.0
 */

/**
 * Prevent loading this file directly
 */
defined('ABSPATH') || exit();
?>
<?php

$is_shedule = strpos($_SERVER['HTTP_REFERER'], '/course-schedule') !== false;

// шаблон для расписание
if ($is_shedule) {

	$start_date = false;
	if (isset($args['start_date']) && !empty($args['start_date'])) {
		$start_date = $args['start_date'];
	}

	$rest_format = $args['format'] ?? false;
	$rest_location = $args['location'] ?? false;

	$formatKeys = [
		'online' => ['online', 'Дистанционно'],
		'offline' => ['offline', 'В аудитории'],
	];

	$locktime = carbon_get_the_post_meta('locktime');

	$date_cources = CFS()->get('date_cources');
	$finish_course = CFS()->get('dateend_cources');
	$location_cources = CFS()->get('location_cources');
	$values = CFS()->get('format_lesson');


	if ($start_date && $date_cources !== $start_date) {
		foreach ($locktime as $item) {
			if ($item['date-start'] == $start_date) {
				$date_cources = $item['date-start'];
				$finish_course = $item['date-finish'];
				$location_cources = $item['location-course'];
				$values = [$item['course-format'] => $item['course-format']];
			}
		}
	}

	if (count($rest_format) != 2 && !empty($rest_format)) {
		foreach ($rest_format as $value) {
			if (!in_array(key($values), $formatKeys[$value])) {
				return;
			}
		}
	}


	if (count($rest_location) != 2 && !empty($rest_location)) {
		if (!in_array($location_cources, $rest_location)) {
			return;
		}
	}

	$uniq_id = get_the_ID() . '-' . strtotime($start_date);

?>

	<li id="post-<?php the_ID(); ?>" <?php post_class(); ?>>

		<!-- <div class="course-item"> -->
		<?php

		/**
		 * LP Hook
		 *
		 * @since 3.0.0
		 *
		 * @called loop/course/thumbnail.php
		 * @echo DIV tag
		 */
		// do_action( 'learn-press/before-courses-loop-item' );
		?>




		<div class="table-col 1">
			<a href="<?php the_permalink(); ?>?date=<?php echo $date_cources ?>" class="course-permalink">

				<?php
				/**
				 * @since 3.0.0
				 *
				 * @called loop/course/title.php
				 */
				do_action('learn-press/courses-loop-item-title');
				?>

			</a>
		</div>

		<div class="table-col table-category">
			<?php
			$categories = get_the_terms(get_the_ID(), 'course_category');
			if (!empty($categories)) {
				$category = array_shift($categories);

				$category_name = $category->name;
				$category_id = $category->term_id;

				echo $category_name;
			}
			?>
		</div>
		<div class="table-col table-date">
			<div class="date">


				<?php

				if (empty($date_cources) || empty($finish_course)) {
					echo '';
				} else {
					echo date_i18n('d F', strtotime($date_cources)) . ' - ' . date_i18n('d F', strtotime($finish_course));
				}

				?>

			</div>
			<div class="time"><?php echo CFS()->get('start_lesson'); ?> - <?php echo CFS()->get('finish_lesson'); ?></div>
		</div>
		<div class="table-col table-location">
			<div class="location"><?php echo $location_cources; ?></div>

			<div class="format">
				<?php
				foreach ($values as $key => $label) {
					if ($label == 'Дистанционно' || $label == 'online') {
						echo '<img src="/wp-content/uploads/2023/08/online_shedule.png" alt="" title="Дистанционно">';
					} elseif ($label == 'В аудитории' || $label == 'offline') {
						echo '<img src="/wp-content/uploads/2023/08/offline_shedule.png" alt="" title="В аудитории">';
					};
				}
				?>
			</div>
		</div>
		<div class="table-col table-lifetime">
			<?php echo learn_press_get_post_translated_duration(get_the_ID(), esc_html__('Lifetime access', 'learnpress')); ?>
		</div>

		<div class="table-col">
			<div class="botton-course">
				<?php
				// Проверяем, все ли три значения пусты
				if (empty($date_cources) && empty($location_cources) && empty($values)) {

					// Если все три значения пусты, устанавливаем текст кнопки "Оставить заявку"
					$button_text = "Записаться";
				} else {
					// Иначе, если хотя бы одно из значений не пустое, устанавливаем текст кнопки "Записаться"
					$button_text = "Записаться";
				}


				?>
				<button type="button" class="btn btn-primary" data-toggle="modal" data-target="#exampleModalCenter-<?php echo $uniq_id; ?>"><?php echo $button_text; ?></button>

				<!-- start modal -->
				<div class="modal fade" id="exampleModalCenter-<?php echo $uniq_id; ?>" tabindex="-1" role="dialog" aria-labelledby="exampleModalCenterTitle" aria-hidden="true">

					<div class="modal-dialog modal-dialog-centered" role="document">
						<div class="modal-content">
							<div class="modal-header">

								<button type="button" class="close" data-dismiss="modal" aria-label="Close">
									<span aria-hidden="true">&times;</span>
								</button>
							</div>
							<div class="modal-reheader">
								<div class="modal-title" id="exampleModalLongTitle">Оставить заявку</div>
								<span>на обучение на курсе<span>
							</div>
							<div class="modal-body">

								<form class="contact" action="<?php bloginfo('template_url'); ?>/mail.php" method="post">
									<div class="course-pretitle">

										<p>Курс: <?php echo get_the_title(); ?></p>
										<input type="hidden" name="title-course" value="<?php echo get_the_title(); ?>">
										<div class="pretitle-info">
											<div class="course-pretitle-date">
												<img src="/wp-content/uploads/2023/08/calendar.png" alt="">

												<input type="text" name="date-course" id="course-data-start" value="<?php
																																														if (empty($date_cources) || empty($finish_course)) {
																																															echo '';
																																														} else {

																																															echo date('d.m.Y', strtotime($date_cources)) . ' - ' . date('d.m.Y', strtotime($finish_course));
																																														}
																																														?>" disabled>
												<!-- Скрытое поле для передачи значения -->
												<input type="hidden" name="date-course-hidden" value="<?php
																																							if (empty($date_cources) || empty($finish_course)) {
																																								echo '';
																																							} else {
																																								echo date('d.m.Y', strtotime($date_cources)) . ' - ' . date('d.m.Y', strtotime($finish_course));
																																							}
																																							?>">
											</div>
											<?php

											if (!empty($location_cources)) {
											?>
												<div class="course-pretitle-location">
													<img src="/wp-content/uploads/2023/08/location.png" alt="">
													<?php echo $location_cources; ?>
												</div>
											<?php
											}

											?>
											<input type="hidden" name="location_cources" value="<?php echo htmlspecialchars($location_cources); ?>">
											<div class="course-pretitle-destination">
												<?php
												foreach ($values as $key => $label) {
													if ($label == 'Дистанционно' || $label == 'online') {
														echo '<i style="margin-right: 5px;" class="fa fa-laptop" title="Дистанционно" aria-hidden="true"></i> Онлайн';
													} elseif ($label == 'В аудитории' || $label == 'offline') {
														echo '<img src="/wp-content/uploads/2023/08/offline.png" alt=""> Оффлайн';
													};
												}
												?>
											</div>
										</div>
										<a class="choice-course" href="<?php home_url(); ?>/course-schedule/">Выбрать другой курс</a>
									</div>
									<div class="note"></div>
									<div class="form-group">
										<label for="exampleInputEmail-<?php echo $uniq_id; ?>">Имя</label>
										<input type="text" class="form-control" name="name" id="exampleInputEmail-<?php echo $uniq_id; ?>" aria-describedby="emailHelp" placeholder="Ваше имя">
										<div id="name-error" class="error-message"></div>
									</div>
									<div class="form-group">
										<label for="exampleInputEmail-<?php echo $uniq_id; ?>">Номер телефона</label>
										<input type="tel" class="form-control" name="phone" id="exampleInputEmail-<?php echo $uniq_id; ?>" aria-describedby="emailHelp" placeholder="Номер телефона">
										<div id="phone-error" class="error-message"></div>
									</div>
									<div class="form-group">
										<label for="exampleInputPassword-<?php echo $uniq_id; ?>">Email</label>
										<input type="email" class="form-control" name="email" id="exampleInputPassword-<?php echo $uniq_id; ?>" placeholder="Ваш Е-mail">
										<div id="email-error" class="error-message"></div>
									</div>
									<div class="form-group">
										<label for="exampleInputPassword-<?php echo $uniq_id; ?>">Дополнительная информация</label>
										<textarea name="exampleInputPassword-<?php echo $uniq_id; ?>" name="info" id="exampleInputPassword-<?php echo $uniq_id; ?>" cols="30" rows="10" placeholder="Ваш комментарий"></textarea>
									</div>

<!--									<div class="gglcptch_recaptcha g-recaptcha g-recaptcha-for-ajax" data-sitekey="6LemjKYpAAAAAOucxOOe-nShAk-UihGM1k736lfG"></div>-->

<!--                                    --><?php //= do_shortcode('[hcaptcha]'); ?>

<!--                                    <div class="h-captcha" data-sitekey="abcc9f2a-deb2-4a3a-8052-f65e827cdd24"></div>-->

                                    <div class="h-captcha" data-sitekey="abcc9f2a-deb2-4a3a-8052-f65e827cdd24" data-force="true"></div>

									<div class="button-group"><button type="submit" class="btn btn-primary">Записаться на курс</button></div>
								</form>
							</div>
						</div>
					</div>
				</div>
				<!-- end modal -->
			</div>



			<?php

			/**
			 * LP Hook
			 *
			 * @since 3.0.0
			 *
			 * @see LP_Template_Course::courses_loop_item_meta()
			 * @see LP_Template_Course::courses_loop_item_info_begin()
			 * @see LP_Template_Course::clearfix()
			 * @see LP_Template_Course::courses_loop_item_price()
			 * @see LP_Template_Course::courses_loop_item_info_end()
			 */
			// do_action( 'learn-press/after-courses-loop-item' );

			?>




			<!-- </div> -->
	</li>


<?php

	// шаблон для catalog
} else {
	$date_cources = CFS()->get('date_cources');
	$finish_course = CFS()->get('dateend_cources');
	$location_cources = CFS()->get('location_cources');
	$values = CFS()->get('format_lesson');
	$stl = "";
	$today = date('Y-m-d');
	if ($date_cources < $today && $is_shedule) {
		$stl = ' style="display:none !important;"';
	} ?>

	<li id="post-<?php the_ID(); ?>" <?php echo $stl; ?> attr-data-date="<?php echo strtotime($date_cources); ?>" <?php post_class(); ?>>

		<!-- <div class="course-item"> -->
		<?php

		/**
		 * LP Hook
		 *
		 * @since 3.0.0
		 *
		 * @called loop/course/thumbnail.php
		 * @echo DIV tag
		 */
		// do_action( 'learn-press/before-courses-loop-item' );
		?>




		<div class="table-col 1">
			<a href="<?php the_permalink(); ?>" class="course-permalink">

				<?php
				/**
				 * @since 3.0.0
				 *
				 * @called loop/course/title.php
				 */
				do_action('learn-press/courses-loop-item-title');
				?>

			</a>
		</div>

		<div class="table-col table-category">
			<?php
			$categories = get_the_terms(get_the_ID(), 'course_category');
			if (!empty($categories)) {
				$category = array_shift($categories);

				$category_name = $category->name;
				$category_id = $category->term_id;

				echo $category_name;
			}
			?>
		</div>
		<div class="table-col table-date">
			<div class="date">


				<?php

				if (empty($date_cources) || empty($finish_course)) {
					echo '';
				} else {
					echo date_i18n('d F', strtotime($date_cources)) . ' - ' . date_i18n('d F', strtotime($finish_course));
				}

				?>

			</div>
			<div class="time"><?php echo CFS()->get('start_lesson'); ?> - <?php echo CFS()->get('finish_lesson'); ?></div>
		</div>
		<div class="table-col table-location">
			<div class="location"><?php echo CFS()->get('location_cources'); ?></div>

			<div class="format">
				<?php
				$values = CFS()->get('format_lesson');
				foreach ($values as $key => $label) {
					if ($label == 'Дистанционно') {
						echo '<img src="/wp-content/uploads/2023/08/online_shedule.png" alt="" title="Дистанционно">';
					} elseif ($label == 'В аудитории') {
						echo '<img src="/wp-content/uploads/2023/08/offline_shedule.png" alt="" title="В аудитории">';
					};
				}
				?>
			</div>
		</div>
		<div class="table-col table-lifetime">
			<?php echo learn_press_get_post_translated_duration(get_the_ID(), esc_html__('Lifetime access', 'learnpress')); ?>
		</div>

		<div class="table-col">
			<div class="botton-course">
				<?php
				// Проверяем, все ли три значения пусты
				if (empty($date_cources) && empty($location_cources) && empty($values)) {
					// Если все три значения пусты, устанавливаем текст кнопки "Оставить заявку"
					$button_text = "Записаться";
				} else {
					// Иначе, если хотя бы одно из значений не пустое, устанавливаем текст кнопки "Записаться"
					$button_text = "Записаться";
				}

				?>
				<button type="button" class="btn btn-primary" data-toggle="modal" data-target="#exampleModalCenter-<?php echo get_the_ID(); ?>"><?php echo $button_text; ?></button>

				<!-- start modal -->
				<div class="modal fade" id="exampleModalCenter-<?php echo get_the_ID(); ?>" tabindex="-1" role="dialog" aria-labelledby="exampleModalCenterTitle" aria-hidden="true">
					<div class="modal-dialog modal-dialog-centered" role="document">
						<div class="modal-content">
							<div class="modal-header">

								<button type="button" class="close" data-dismiss="modal" aria-label="Close">
									<span aria-hidden="true">&times;</span>
								</button>
							</div>
							<div class="modal-reheader">
								<div class="modal-title" id="exampleModalLongTitle">Оставить заявку</div>
								<span>на обучение на курсе<span>
							</div>
							<div class="modal-body">

								<form class="contact" action="<?php bloginfo('template_url'); ?>/mail.php" method="post">
									<div class="course-pretitle">

										<p>Курс: <?php echo get_the_title(); ?></p>
										<input type="hidden" name="title-course" value="<?php echo get_the_title(); ?>">
										<div class="pretitle-info">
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
				echo '<img src="/wp-content/uploads/2023/10/laptop.svg" title="Онлайн" alt="Онлайн">';
		  } else if ($course_format == 'offline') {
				echo '<img src="/wp-content/uploads/2023/10/home.svg" title="Оффлайн" alt="Оффлайн">';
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
formatElement.innerHTML = '<img src="/wp-content/uploads/2023/10/laptop.svg" title="Онлайн" alt="Онлайн"> Онлайн';
} else if (format === 'offline') {
formatElement.innerHTML = '<img src="/wp-content/uploads/2023/10/home.svg" title="Оффлайн" alt="Оффлайн"> Оффлайн';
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
<img src="/wp-content/uploads/2023/08/calendar.png" alt="">
<?php echo date('d.m.Y', strtotime($date_cources)); ?>
</div>
<div class="location"><img src="/wp-content/uploads/2023/08/location.png" alt=""> <?php echo CFS()->get('location_cources'); ?></div>
<div class="format">
<?php
	 $values = CFS()->get('format_lesson');
	 foreach ($values as $key => $label) {
		  if ($label == 'Дистанционно') {
				echo '<img src="/wp-content/uploads/2023/09/icon-on.png" alt=""> Онлайн';
		  } elseif ($label == 'В аудитории') {
				echo '<img src="/wp-content/uploads/2023/09/icon-off.png" alt=""> Оффлайн';
		  }
	 }
?>
</div>
</div>
<?php
}
?>
<?php endif; ?>
										</div>


										<a class="choice-course" href="<?php home_url(); ?>/course-schedule/">Выбрать другой курс</a>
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
										<textarea name="exampleInputPassword1" name="info" id="exampleInputPassword1" cols="30" rows="10" placeholder="Ваш комментарий"></textarea>
									</div>
<!--									<div class="gglcptch_recaptcha g-recaptcha g-recaptcha-for-ajax" data-sitekey="6LemjKYpAAAAAOucxOOe-nShAk-UihGM1k736lfG"></div>-->

<!--                                    --><?php //= do_shortcode('[hcaptcha]'); ?>

                                    <div class="h-captcha" data-sitekey="abcc9f2a-deb2-4a3a-8052-f65e827cdd24" data-force="true"></div>

									<div class="button-group"><button type="submit" class="btn btn-primary">Записаться на курс</button></div>
								</form>
							</div>
						</div>
					</div>
				</div>
				<!-- end modal -->
			</div>



			<?php

			/**
			 * LP Hook
			 *
			 * @since 3.0.0
			 *
			 * @see LP_Template_Course::courses_loop_item_meta()
			 * @see LP_Template_Course::courses_loop_item_info_begin()
			 * @see LP_Template_Course::clearfix()
			 * @see LP_Template_Course::courses_loop_item_price()
			 * @see LP_Template_Course::courses_loop_item_info_end()
			 */
			// do_action( 'learn-press/after-courses-loop-item' );

			?>




			<!-- </div> -->
	</li>

<?php } ?>
			
				
	