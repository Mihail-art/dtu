<?php

if (!empty($args['url'])) {
  $link = $args['url'];
} else {
  $link = learn_press_get_page_link('courses');
}

$isCatalog = ($args['type'] == 'catalog');

if ($isCatalog) {
  echo "<style>
  .course-filter__block{
    margin-bottom: 0;
  }
  </style>";
}

function opened_accordeon_filter($isGetParam, $isImg = false)
{

$isGetParam = $isGetParam[0] == '' ? '' : $isGetParam;
  if ($isGetParam) {
    if ($isImg) {
      echo 'class="trnsform"';
    } else {
      echo 'course-filter__show';
    }
  }
}


$selected_categories = isset($_GET['term_id']) ? explode(',', $_GET['term_id']) : array();
$selected_difficulty = isset($_GET['course_difficulty']) ? explode(',', $_GET['course_difficulty']) : array();
$selected_date = isset($_GET['date']) ? $_GET['date'] : '';
$selected_format = isset($_GET['format']) ? explode(',', $_GET['format']) : array();
$selected_location = isset($_GET['location']) ? explode(',', $_GET['location']) : array();
?>

<form id="course-filter-form" class="course-filter" method="get" action="<?php echo esc_url(add_query_arg($_GET, $link)); ?>">
    <div class="course-filter__block course-filter__block-date">
    <div class="course-filter__title">Даты <img src="/wp-content/uploads/2023/08/arrows.png" alt="" <?php opened_accordeon_filter($selected_date, true); ?>></div>
    <div class="course-filter__content <?php opened_accordeon_filter($selected_date); ?>">
      <?php

      $date_inputs = array(
        'На текущий месяц' => '1',
        'На 2 месяца' => '2',
        'На 3 месяца' => '3',
        'На 6 месяцев' => '6',
      );


      foreach ($date_inputs as $key => $value) {
        $checked = $selected_date == $value ? 'checked="checked"' : '';
        echo '<div class="course-filter__checkbox"><input name="date" id="date_' . $value . '" class="course-filter-date-input" type="radio" value="' . $value . '" ' . $checked . '><label for="date_' . $value . '">' . $key . '</label></div>';
      }

      ?>
    </div>

  </div>
  <div class="course-filter__block">
    <div class="course-filter__title">Направления <img src="/wp-content/uploads/2023/08/arrows.png" alt="" <?php opened_accordeon_filter($selected_categories, true); ?>></div>
    <div class="course-filter__content <?php opened_accordeon_filter($selected_categories); ?>">
      <?php

      $categories = get_terms(array(
        'taxonomy' => 'course_category',
        'hide_empty' => true,
      ));




      if (!empty($categories)) {
        foreach (array_slice($categories, 0, 10, true) as $category) {
          $checked = in_array($category->term_id, $selected_categories) ? 'checked="checked"' : '';
          $count = '(' . $category->count . ')';
          echo '<div class="course-filter__checkbox"><input id="term_' . $category->term_id . '" class="course-filter-category-input" type="checkbox" value="' . $category->term_id . '" ' . $checked . '><label for="term_' . $category->term_id . '">' . $category->name . ' ' . '</label></div>';
        }
        if (count($categories) > 10) {
          echo '<div id="second_part">Показать еще ...</div><div id="hone2">';
          foreach (array_slice($categories, 10, count($categories), true) as $category) {
            $checked = in_array($category->term_id, $selected_categories) ? 'checked="checked"' : '';
            $count = '(' . $category->count . ')';
            echo '<div class="course-filter__checkbox"><input id="term_' . $category->term_id . '" class="course-filter-category-input" type="checkbox" value="' . $category->term_id . '" ' . $checked . '><label for="term_' . $category->term_id . '">' . $category->name . ' ' . '</label></div>';
          }
          echo '<div id="second_part" class="second-part__close">Скрыть</div></div>';
        }
      };

      ?>
    </div>

  </div>
  

  <div class="course-filter__block course-filter__block-format">
    <div class="course-filter__title">Формат <img src="/wp-content/uploads/2023/08/arrows.png" alt="" <?php opened_accordeon_filter($selected_format, true); ?>></div>
    <div class="course-filter__content <?php opened_accordeon_filter($selected_format); ?>">
      <?php

      $format_inputs = array(
        'Онлайн' => 'online',
        'Оффлайн' => 'offline'
      );


      foreach ($format_inputs as $key => $value) {
        $checked = in_array($value, $selected_format) ? 'checked="checked"' : '';
        echo '<div class="course-filter__checkbox"><input id="format_' . $value . '" class="course-filter-format-input" type="checkbox" value="' . $value . '" ' . $checked . '><label for="format_' . $value . '">' . $key . '</label></div>';
      }

      ?>
    </div>

  </div>

  <div class="course-filter__block course-filter__block-location">
    <div class="course-filter__title">Локация <img src="/wp-content/uploads/2023/08/arrows.png" alt="" <?php opened_accordeon_filter($selected_location, true); ?>></div>
    <div class="course-filter__content <?php opened_accordeon_filter($selected_location); ?>">
      <?php

      $location_inputs = get_courses_location_cities();

      foreach ($location_inputs as $key => $value) {
        $checked = in_array($value, $selected_location) ? 'checked="checked"' : '';
        echo '<div class="course-filter__checkbox"><input id="location_' . $key . '" class="course-filter-location-input" type="checkbox" value="' . $value . '" ' . $checked . '><label for="location_' . $key . '">' . $value . '</label></div>';
      }

      ?>
    </div>

  </div>
  <!-- <div class="course-filter__block">
    <div class="course-filter__title">Уровень сложности</div>
    <div class="course-filter__checkbox">
      <input id="diff1" class="course-filter-difficulty-input" type="checkbox" value="beginner" <?php echo (isset($_GET['course_difficulty']) && in_array('beginner', $selected_difficulty)) ? 'checked="checked"' : ''; ?>>
      <label for="diff1">Начинающий</label>
    </div>
    <div class="course-filter__checkbox">
      <input id="diff2" class="course-filter-difficulty-input" type="checkbox" value="intermediate" <?php echo (isset($_GET['course_difficulty']) && in_array('intermediate', $selected_difficulty)) ? 'checked="checked"' : ''; ?>>
      <label for="diff2">Средний</label>
    </div>
    <div class="course-filter__checkbox">
      <input id="diff3" class="course-filter-difficulty-input" type="checkbox" value="expert" <?php echo (isset($_GET['course_difficulty']) && in_array('expert', $selected_difficulty)) ? 'checked="checked"' : ''; ?>>
      <label for="diff3">Эксперт</label>
    </div>
  </div> -->

  <!-- Добавляем скрытое поле для отправки формы -->

  <input type="hidden" id="term_id_input" name="term_id" value="<?php echo isset($_GET['term_id']) && !empty($_GET['term_id']) ? esc_attr($_GET['term_id']) : ''; ?>">
  <!-- <input type="hidden" id="course_difficulty_input" name="course_difficulty" value="<?php // echo isset($_GET['course_difficulty']) && !empty($_GET['course_difficulty']) ? esc_attr($_GET['course_difficulty']) : ''; 
                                                                                          ?>"> -->
  <input type="hidden" id="course_format_input" name="format" value="<?php echo isset($_GET['format']) && !empty($_GET['format']) ? esc_attr($_GET['format']) : ''; ?>">
  <input type="hidden" id="course_location_input" name="location" value="<?php echo isset($_GET['location']) && !empty($_GET['location']) ? esc_attr($_GET['location']) : ''; ?>">


  <!-- Добавляем кнопку для отправки формы -->

  <?php //if (!$isCatalog) : 
  ?>
  <div class="course-filter__btns">
    <!-- <button type="submit">Выбрать</button> -->
    <a href="#" id="btn-reset" style="display:none;">Сбросить</a>
  </div>
  <?php //endif; 
  ?>
</form>
<script>
  // Обработчик отправки формы

  // jQuery(document).on('click', '.course-filter-date-input:checked', function (e) { 
  //   jQuery(this).removeAttr('checked');
  //   });

  window.btnToggleWithFilterParams = function($el) {
    setTimeout(() => {
      const paramsString = window.location.search.substring(1);
      const paramsArray = paramsString.split('&');
      let hasParams = false;
      for (let i = 0; i < paramsArray.length; i++) {
        const paramPair = paramsArray[i].split('=');
    
        if (paramPair[0] === "paged" && paramPair[1] === "1") {
          continue;
        }
        if (paramPair[1] && paramPair[1].trim() !== "") {
          hasParams = true;
          break;
        }
      }
      if (hasParams) {
        $el.show();
      } else {
        $el.hide();
      } 
    }, 0);
  }

  jQuery('.course-filter-date-input + label').on('click', function(e) {
    $input = jQuery(this).prev();
    if ($input.is(':checked')) {
      setTimeout(() => {
        $input.removeAttr('checked');
        submitFilterCode();
      }, 0);
    }
  });
  window.$btnReset = jQuery('#btn-reset');
 
  $btnReset.on('click', function(e) {
    e.preventDefault();
    window.location.href = window.location.origin + window.location.pathname;
  });
  btnToggleWithFilterParams($btnReset);


  function submitFilterCode() {
    var selectedCategories = Array.from(document.querySelectorAll('.course-filter-category-input:checked')).map(function(checkbox) {
      return checkbox.value;
    });


    var selectedFormat = Array.from(document.querySelectorAll('.course-filter-format-input:checked')).map(function(checkbox) {
      return checkbox.value;
    });


    var selectedLocation = Array.from(document.querySelectorAll('.course-filter-location-input:checked')).map(function(checkbox) {
      return checkbox.value;
    });


    var inpDate = document.querySelector('.course-filter-date-input:checked');
    var selectedDate = inpDate ? inpDate.value : '';



    var termInput = document.getElementById('term_id_input');
    var formatInput = document.getElementById('course_format_input');
    var locInput = document.getElementById('course_location_input');


    termInput.value = selectedCategories.join(',');
    formatInput.value = selectedFormat.join(',');
    locInput.value = selectedLocation.join(',');

    if (termInput.value === '') {
      termInput.removeAttribute('name');
    }
    if (formatInput.value === '') {
      formatInput.removeAttribute('name');
    }
    <?php if ($isCatalog) : ?>
      let lp_order_by = decodeURIComponent(new URLSearchParams(window.location.search).get("order_by"));
      let lp_order = decodeURIComponent(new URLSearchParams(window.location.search).get("order"));
      let paged = decodeURIComponent(new URLSearchParams(window.location.search).get("paged"));
      const lp_request = {
        term_id: selectedCategories,
        date: selectedDate,
        format: selectedFormat,
        location: selectedLocation,
      };

      if (lp_order_by !== 'null') {
        lp_request.order_by = lp_order_by;
      }
      if (lp_order !== 'null') {
        lp_request.order = lp_order;
      }
      if (paged !== 'null') {
        lp_request.paged = 1;
      }

      lpArchiveRequestCourse(lp_request, function() {
        btnToggleWithFilterParams($btnReset);
      });
      // document.getElementById('course-filter-form').submit();
    <?php endif; ?>
  }
  document.getElementById('course-filter-form').addEventListener('submit', function() {
    // Получаем выбранные значения категорий
    submitFilterCode();
  });

  <?php if ($isCatalog) : ?>
    var allInputsCategory = document.querySelectorAll('.course-filter-category-input, .course-filter-date-input, .course-filter-format-input, .course-filter-location-input');

    allInputsCategory.forEach(input => {
      input.addEventListener('change', function(e) {
        submitFilterCode();

      });
    });

  <?php endif; ?>

  function removeEmptyParamsFromUrl() {
    const url = new URL(window.location.href);
    const params = new URLSearchParams(url.search);


    for (const [key, value] of params.entries()) {
      if (value === '') {
        params.delete(key);
      }
    }


    const newUrl = `${url.origin}${url.pathname}?${params}${url.hash}`;
    window.history.replaceState({}, '', newUrl);

  }
</script>