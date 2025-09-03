<?php /* Template Name: Cource Category */ ?>

<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/twitter-bootstrap/4.1.3/css/bootstrap.min.css">
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.11.2/css/all.min.css">
<style>
   :root {
      --tutor-major-color: #008CC9;
      --tutor-hover-color: #006fa0;
      --tutor-heading-color: #2A3235;
      --tutor-text-color: #6F7F86;
      --tutor-success-button-color: var(--tutor-major-color)
   }

   .tutor-sidebar-filter .single-filter {
      margin-bottom: 25px;
      color: var(--tutor-heading-color)
   }

   .tutor-sidebar-filter .single-filter:last-child {
      margin-bottom: 0
   }

   .tutor-course-col .tutor-course .tutor-loop-rating-wrap.no-rating .tutor-star-rating-group {
      color: #ddd
   }

   .tutor-sidebar-filter .single-filter label {
      display: block;
      cursor: pointer;
      transition: .3s
   }

   .tutor-sidebar-filter .single-filter label:hover {
      color: var(--tutor-major-color)
   }

   .tutor-sidebar-filter .single-filter label input {
      display: none
   }

   .tutor-sidebar-filter .single-filter label .filter-checkbox {
      height: 17px;
      width: 17px;
      display: inline-block;
      border: 1px solid #6d7382;
      border-radius: 3px;
      vertical-align: middle;
      transform: translateY(-2px);
      margin-right: 4px
   }

   .rtl .tutor-sidebar-filter .single-filter label .filter-checkbox {
      margin-right: 0;
      margin-left: 4px
   }

   .tutor-sidebar-filter .single-filter label input:checked+.filter-checkbox {
      border-color: var(--tutor-major-color);
      background: var(--tutor-major-color);
      position: relative
   }

   .tutor-sidebar-filter .single-filter label:hover input+.filter-checkbox {
      border-color: var(--tutor-major-color)
   }

   .tutor-sidebar-filter .single-filter label input:checked+.filter-checkbox::after {
      font-family: "Font Awesome 5 Free";
      font-weight: 900;
      -moz-osx-font-smoothing: grayscale;
      -webkit-font-smoothing: antialiased;
      display: inline-block;
      font-style: normal;
      font-variant: normal;
      text-rendering: auto;
      line-height: 1;
      content: "\f00c";
      line-height: 15px;
      top: 0;
      left: 0;
      position: absolute;
      font-size: 11px;
      width: 100%;
      text-align: center;
      color: #fff
   }

   .single-filter.filter-submit a,
   .single-filter.filter-submit button {
      padding: 0;
      display: inline-block;
      cursor: pointer
   }

   .single-filter.filter-submit a i,
   .single-filter.filter-submit button i {
      font-size: 11px
   }

   .single-filter.filter-submit a {
      color: #222;
      margin-right: 10px
   }

   .single-filter.filter-submit button {
      color: var(--tutor-major-color);
      background: 0 0;
      border: none
   }

   .tutor-archive-single-cat {
      position: relative;
      color: #2a3235
   }

   .tutor-archive-single-cat .category-toggle {
      position: absolute;
      right: 0;
      top: 0;
      padding: 0 8px;
      cursor: pointer;
      font-size: 10px;
      color: var(--tutor-heading-color);
      line-height: 24px
   }

   .tutor-archive-childern {
      padding: 0 15px 5px
   }

   .tutor-course-col {
      margin-bottom: 30px
   }

   .tutor-course-col .tutor-course {
      box-shadow: 0 1px 2px rgba(42, 50, 53, .2);
      border-radius: 2px;
      overflow: hidden;
      position: relative;
      height: 100%;
      display: flex;
      flex-direction: column
   }
#loadMore {
  width: 200px;
  color: #fff;
  display: block;
  text-align: center;
  margin: 20px auto;
  padding: 10px;
  border-radius: 10px;
  border: 1px solid transparent;
  background-color: blue;
  transition: .3s;
}
#loadMore:hover {
  color: blue;
  background-color: #fff;
  border: 1px solid blue;
  text-decoration: none;
}
.noContent {
  color: #000 !important;
  background-color: transparent !important;
  pointer-events: none;
}
   .tutor-course-col .tutor-course .tutor-course-header {
      overflow: hidden
   }

   .tutor-course-col .tutor-course .tutor-course-header img {
      transition: .3s
   }

   .tutor-course-col .tutor-course:hover .tutor-course-header img {
      filter: grayscale(90%)
   }

   .tutor-course-col .tutor-course .tutor-course-loop-level {
      font-size: 12px;
      font-weight: 500;
      background: var(--tutor-major-color)
   }

   .tutor-course-loop-header-meta {
      opacity: 0;
      visibility: hidden;
      transition: .3s;
      top: 0
   }

   .tutor-course-col .tutor-course:hover .tutor-course-loop-header-meta {
      opacity: 1;
      visibility: visible;
      top: 10px
   }

   .tutor-course-col .tutor-course .tutor-course-loop-header-meta .tutor-course-wishlist {
      padding: 3px 4px
   }

   .tutor-course-col .tutor-course-body {
      padding: 20px;
      flex-grow: 1;
      display: flex;
      flex-direction: column
   }

   .tutor-course-col .tutor-course-body h3 {
      font-size: 16px;
      font-weight: 500;
      line-height: 23px;
      height: 46px;
      overflow: hidden
   }

   .tutor-course-col .tutor-course-body h3 a {
      color: #2a3235;
      transition: .3s
   }

   .tutor-course-col .tutor-course-body h3 a:hover {
      color: var(--tutor-major-color)
   }

   .tutor-course-col .tutor-course .tutor-loop-rating-wrap {
      font-size: 14px;
      margin-bottom: 10px
   }

   .tutor-course-col .tutor-course .tutor-loop-rating-wrap .tutor-star-rating-group i {
      margin-right: 2px
   }

   .tutor-course-pricing {
      margin-top: auto;
      justify-self: flex-end
   }

   .tutor-course-pricing .tutor-course-loop-price {
      float: none;
      font-size: 16px;
      color: #2a3235;
      font-weight: 700
   }

   .tutor-course-author {
      color: #6f7f86;
      font-size: 13px;
      line-height: 25px;
      margin-bottom: 9px;
      transition: .3s
   }

   .tutor-course-pricing .tutor-course-loop-price .price del {
      font-size: 16px;
      color: #6f7f86;
      font-weight: 400
   }

   .tutor-course-pricing .tutor-course-loop-price .price {
      display: flex;
      align-items: center;
      white-space: nowrap
   }

   .tutor-course-pricing .tutor-course-loop-price .tutor-loop-cart-btn-wrap {
      flex-grow: 1;
      text-align: right;
      margin-left: 5px
   }

   .tutor-course-pricing .tutor-course-loop-price .tutor-loop-cart-btn-wrap a {
      display: none;
      font-size: 14px;
      font-weight: 500;
      position: relative;
      padding-right: 15px;
      transition: .3s;
      position: relative;
      display: inline-block
   }

   .tutor-course-pricing .tutor-course-loop-price .tutor-loop-cart-btn-wrap a:last-child {
      display: inline-block
   }

   .tutor-course-pricing .tutor-course-loop-price .tutor-loop-cart-btn-wrap a.loading {
      opacity: .5
   }

   .tutor-course-pricing .tutor-course-loop-price .tutor-loop-cart-btn-wrap a.loading::after {
      content: "\f110";
      animation: tutor-spin .5s linear infinite;
      position: absolute;
      left: 50%;
      top: 50%;
      width: 25px;
      height: 25px;
      margin-left: -12.5px;
      margin-top: -12.5px;
      font-family: "Font Awesome 5 Free";
      font-weight: 900;
      line-height: 25px;
      text-align: center;
      color: #0b0b0b
   }

   .tutor-pagination {
      width: 100%;
      text-align: center
   }

   ul.page-numbers li {
      display: inline-block;
      margin-right: 20px
   }

   .tutor-pagination ul li a {
      background: #008cc9;
      padding: 5px 8px;
      color: #fff !important
   }

   .tutor-pagination ul li span {
      border: 1px solid #008cc9;
      padding: 0px 8px;
      color: #008cc9
   }

   .course-pagination {
      margin-bottom: 50px
   }

   @keyframes tutor-spin {
      from {
         transform: rotate(0)
      }

      to {
         transform: rotate(360deg)
      }
   }

   select.small {
      -webkit-appearance: none;
      -moz-appearance: none;
      appearance: none
   }

   select.small {
      display: block;
      font-weight: 700;
      line-height: 1.3;
      padding: 10px 20px 10px 10px;
      width: 100%;
      max-width: 100%;
      box-sizing: border-box;
      margin: 0;
      border: 1px solid #aaa;
      box-shadow: 0 1px 0 1px rgba(0, 0, 0, .04);
      border-radius: .5em;
      -moz-appearance: none;
      -webkit-appearance: none;
      appearance: none;
      background-color: #fff;
      background-image: url('data:image/svg+xml;charset=US-ASCII,%3Csvg%20xmlns%3D%22http%3A%2F%2Fwww.w3.org%2F2000%2Fsvg%22%20width%3D%22292.4%22%20height%3D%22292.4%22%3E%3Cpath%20fill%3D%22%23007CB2%22%20d%3D%22M287%2069.4a17.6%2017.6%200%200%200-13-5.4H18.4c-5%200-9.3%201.8-12.9%205.4A17.6%2017.6%200%200%200%200%2082.2c0%205%201.8%209.3%205.4%2012.9l128%20127.9c3.6%203.6%207.8%205.4%2012.8%205.4s9.2-1.8%2012.8-5.4L287%2095c3.5-3.5%205.4-7.8%205.4-12.8%200-5-1.9-9.2-5.5-12.8z%22%2F%3E%3C%2Fsvg%3E'), linear-gradient(to bottom, #fff 0, #e5e5e5 100%);
      background-repeat: no-repeat, repeat;
      background-position: right .7em top 50%, 0 0;
      background-size: .65em auto, 100%
   }

   select.small::-ms-expand {
      display: none
   }

   select.small:hover {
      border-color: #888
   }

   select.small:focus {
      border-color: #aaa;
      box-shadow: 0 0 1px 3px rgba(59, 153, 252, .7);
      box-shadow: 0 0 0 3px -moz-mac-focusring;
      color: #222;
   }

   .mt-80 {
      margin-top: 80px;
   }

   .custom-page-content {
      margin-top: 20px;
   }
</style>
<?php
get_header(); ?>

<div class="container schedule-content">
	<div class="row">
	<div class="col filter-schedule-title">
		<div class="h6">Фильтр <i class="fa fa-filter"></i></div>
	</div>
</div>
   <div class="row">
      <div class="col-lg-3 col-md-12 col-xl-3 col-sm-12">
         <div class="courses-filter">
            <?php get_template_part('template-parts/filter-courses', null, ['url' => get_permalink()]); ?>
         </div>
      </div>
      <div class="col-lg-9 col-md-12 col-xl-9 col-sm-12 ">
         <div class="cources-categori wrapper-boxes" id="main">
            <?php
            $selected_categories = isset($_GET['term_id']) ? explode(',', $_GET['term_id']) : array();
            $selected_difficulty = isset($_GET['course_difficulty']) ? explode(',', $_GET['course_difficulty']) : array();

            $isNotCourses = 0;
            $args = array(
               'taxonomy' => 'course_category',
               'hide_empty' => true,
            );
            if (!empty($selected_categories)) {
               $args['include'] = $selected_categories;
            }
            $categories = get_terms($args);



            if (!empty($categories)) :
               foreach ($categories as $category) :

                  $args_course = array(
                     'post_type' => 'lp_course',
                     'tax_query' => array(
                        array(
                           'taxonomy' => 'course_category',
                           'field' => 'term_id',
                           'terms' => $category->term_id,
                        ),
                     ),
                  );
                  if (!empty($selected_difficulty)) {
                     $args_course['meta_query'] = array(
                        'relation' => 'OR',
                     );
                     foreach ($selected_difficulty as $difficulty) {
                        $args_course['meta_query'][] = array(
                           'key' => '_lp_level',
                           'value' => $difficulty,
                           'compare' => 'IN',
                        );
                     }
                  }

                  $courses = new WP_Query($args_course);

                  if ($courses->have_posts()) : ?>
						<div class="flex box">
						<span class="content ">
                        
                              <?php
                              // courses list
                              $iteration = 2;
                              while ($courses->have_posts()) :
                                 $courses->the_post();
                                 $course_id = get_the_ID();
                                 $course_title = get_the_title();

                                 $start = get_post_meta($course_id, '_lp_start_date', true);
                               

                              ?>
                              <table class="table">
                           <thead>
                              <tr>
                                 <th scope="col">Название курса</th>
                                 <th scope="col" class="course-duration-mobile">Локация</th>
								    <th scope="col" class="course-duration-mobile">Дата</th>
								    <th scope="col" class="course-duration-mobile">Формат</th>
								    <th scope="col" class="course-duration-mobile">Язык</th>
                                 <th></th>
                              </tr>
                           </thead>
                           <tbody>
                                 <tr>
                                    <td><a href="<?php the_permalink(); ?>" class="course-permalink"> <?php echo $course_title; ?></a></td>
                                    <td class="course-duration-mobile"><?php echo CFS()->get('location_cources'); ?></td>
									 <td class="course-duration-mobile"><?php echo date('d.m.Y', strtotime(CFS()->get('date_cources'))); ?> - <?php echo date('d.m.Y', strtotime(CFS()->get('dateend_cources'))); ?></td>
									 <td class="course-duration-mobile">
									     <?php
                                            $values = CFS()->get( 'format_lesson' );
                                            foreach ( $values as $key => $label ) {
                                                if($label == 'Дистанционно') {
                                                    echo '<i style="margin-right: 5px;" class="fa fa-laptop" title="Дистанционно" aria-hidden="true"></i>';
                                                } elseif($label == 'В аудитории') {
                                                    echo '<i style="margin-right: 5px;" class="fa fa-users" title="В аудитории" aria-hidden="true"></i>';
                                                };
                                                
                                            }
                                         ?>
									 </td>
									 <td class="course-duration-mobile">
									     <?php
                                            $values = CFS()->get( 'type_language' );
                                            foreach ( $values as $key => $labely ) {
                                                echo $labely;
                                            }
                                         ?>
									 </td>
									         <td class="course-duration-mobile"></td>
                                    <td class="cource-sign">
                                       <!-- Button trigger modal -->
                                       <button type="button" class="btn btn-primary" data-toggle="modal" data-target="#exampleModalCenter-<?php echo $course_id;?>">
                                       Записаться
                                       </button>
                                       <!-- Modal -->
                                       <div class="modal fade" id="exampleModalCenter-<?php echo $course_id;?>" tabindex="-1" role="dialog" aria-labelledby="exampleModalCenterTitle" aria-hidden="true">
                                       <div class="modal-dialog modal-dialog-centered" role="document">
                                          <div class="modal-content">
                                             <div class="modal-header">
                                             <h5 class="modal-title" id="exampleModalLongTitle">Записаться на курс</h5>
                                             <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                                                <span aria-hidden="true">&times;</span>
                                             </button>
                                             </div>
                                             <div class="modal-body">
                                                <form action="" method="post">
                                                   <div class="course-pretitle">
                                                      
                                                      <input type="text" name="text-title" id="text-title" value="Курс: <?php echo $course_title ?>" disabled>
													  <input type="text" name="text-title " id="course-data-start" value="Начало: <?php echo date_i18n('j F Y', strtotime(CFS()->get('date_cources'))); ?>" disabled>
                                                   </div>
                                                   <div class="form-group">
                                                      <div class="input-group-prepend">
                                                         <div class="input-group-text"><i class="fa fa-book"></i></div>
                                                      </div>
                                                      <input type="text" class="form-control" id="exampleInputEmail1" aria-describedby="emailHelp" placeholder="Ваше имя">
                                                   </div>
                                                   <div class="form-group">
                                                      <div class="input-group-prepend">
                                                         <div class="input-group-text"><i class="fa fa-at"></i></div>
                                                      </div>
                                                      <input type="email" class="form-control" id="exampleInputEmail1" aria-describedby="emailHelp" placeholder="Ваш Е-mail">
                                                   </div>
                                                   <div class="form-group">
                                                      <div class="input-group-prepend">
                                                         <div class="input-group-text"><i class="fa fa-phone"></i></div>
                                                      </div>
                                                      <input type="tel" class="form-control" id="exampleInputPassword1" placeholder="Номер телефона">
                                                   </div>
                                                   <button type="submit" class="btn btn-primary">Записаться на курс</button>
                                                </form>
                                             </div>                                          
                                          </div>
                                       </div>
                                       </div>
                                    </td>
                                    
                                 </tr>
                              <?php endwhile; ?>
                           </tbody>
                        </table>
                     </span>
						</div>
                  <?php
                     $isNotCourses++;
                     wp_reset_postdata(); // reset WP_Query
                  endif; // end is_have course
               endforeach; //end loop category
            endif; // end if category

            if(!$isNotCourses){
               echo '<span>Не было найдено курсов, соответствующих вашему выбору.</span>';
            }
            ?>
         </div>
         <div class="col text-center after-posts">
			 <button class="btn-more-b">Показать еще</button>
         </div>
      </div>
   </div>
</div>

<?php
get_footer();
?>