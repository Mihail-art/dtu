<?php
$post = (!empty($_POST)) ? true : false;

if ($post) {
    $response = $_POST['h-captcha-response'];

    if (trim($response) === '')
    {
        die("Подтвердите что вы не робот");
    }

    // Проверка reCAPTCHA
    $recaptcha_secret = "6LemjKYpAAAAAKTmi_OPrGEi18N6KS4H-4BBombt";
    $response = $_POST['g-recaptcha-response'];
    $url = 'https://www.google.com/recaptcha/api/siteverify';
    $data = [
        'secret' => $recaptcha_secret,
        'response' => $response
    ];
    $options = [
        'http' => [
            'header' => "Content-Type: application/x-www-form-urlencoded\r\n",
            'method' => 'POST',
            'content' => http_build_query($data)
        ]
    ];
    $context = stream_context_create($options);
    $verify = file_get_contents($url, false, $context);

    // Функция фильтрации данных
    function filter_data($input) {
        $input = trim($input); // Удаление лишних пробелов в начале и конце строки
        $input = stripslashes($input); // Удаление экранирования символов
        $input = htmlspecialchars($input); // Преобразование специальных символов в HTML-сущности
        return $input;
    }

    $date_course_hidden = $_POST['date-course-hidden'];
    $name = filter_data($_POST["name"]);
    $titleCourse = $_POST['title-course'];
    $phone = filter_data($_POST["phone"]);
    $email = filter_data($_POST["email"]);
    $message = filter_data($_POST["info"]);
    $error = '';

    // Валидация имени
    function validate_name($name) {
        if (empty($name)) {
            return "Имя не может быть пустым";
        }
        
        if (!preg_match("/^[a-zA-Zа-яА-ЯёЁ\s]+$/u", $name)) {
            return "Имя может содержать только буквы и пробелы";
        }
        
    }

    // Проверка имени
    $name_error = validate_name($name);
    if (!empty($name_error)) {
        echo '<div class="err">' . $name_error . '</div>';
        exit;
    }
    
    // Валидация телефона
    function validate_phone($phone) {
        $phone = preg_replace('/[^0-9]/', '', $phone);

        if (strlen($phone) < 10 || strlen($phone) > 14) {
            return "Некорректный номер телефона";
        }

    }

    function validate_email($email) {
        if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
            return "Некорректный адрес электронной почты";
        }

    }

    // Проверка телефона
    $phone_error = validate_phone($phone);
    if (!empty($phone_error)) {
        echo '<div class="err">' . $phone_error . '</div>';
        exit;
    }

    // Проверка email
    $email_error = validate_email($email);
    if (!empty($email_error)) {
        echo '<div class="err">' . $email_error . '</div>';
        exit;
    }

    if (!$name || !$phone || !$email) {
    $error = 'Пожалуйста, заполните все данные';
}

if (!$name_error && !$phone_error && !$email_error && !$error) {
    // Если ошибок нет, формируем и отправляем письмо
    $from = "university@dtu.kz";
    $address = "university@dtu.kz";
    $mes = "Добрый день. Меня зовут " . $name . "\n" . "Я хочу записаться к Вам на курс " . $titleCourse . " который будет проходить " . $date_course_hidden . "\n" . "Мои " . "контактные данные:" . "\n" . "Имя: " . $name . "\n" . "E-mail: " . $email . "\n" . "Номер телефона: " . $phone . "\n" . "\n\n";

    $send = mail($address, "Заявка на курс - $name", $mes, "Content-type:text/plain; charset = UTF-8\r\nFrom:$from");

    if ($send) {
        echo "OK";
    }
} else {
    // Если есть ошибки, выводим их сообщения
    if (!empty($name_error)) {
        echo '<div class="err">' . $name_error . '</div>';
    }
    if (!empty($phone_error)) {
        echo '<div class="err">' . $phone_error . '</div>';
    }
    if (!empty($email_error)) {
        echo '<div class="err">' . $email_error . '</div>';
    }
    if (!empty($error)) {
        echo '<div class="err">' . $error . '</div>';
    }
}
}
?>