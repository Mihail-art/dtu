<?php
$post = (!empty($_POST)) ? true : false;
if($post) {
   $date_course_hidden = $_POST['date-course-hidden'];
   $name = $_POST["name"];
   $titleCourse = $_POST['paragraphText'];
   $phone = $_POST["phone"];
   $email = $_POST["email"];
   $message = $_POST["info"];
	$error = '';

	if(!$name || !$phone || !$email){
		$error = 'Пожалуйста заполните все данные';
	}

	if(!$error) {
		$address = "6weeks.15n@gmail.com"; // ВНИМАНИЕ! Здесь указываем адрес электронной почты, на которую будут приходить письма
		$mes = "Добрый день. Меня зовут ".$name."\n"."Я хочу записаться до Вас на курс ". $titleCourse ." который будет проходить ". $date_course_hidden ."\n"."Мои "."контактные данные:" ."\n"."Имя: " .$name."\n"."E-mail: ".$email."\n"."Номер телефона: " .$phone."\n"."\n\n";
	
		$send = mail ($address,"Заявка на курс - $name",$mes,"Content-type:text/plain; charset = UTF-8\r\nFrom:$address");
		
		if($send) {
				echo "OK";
		    // header("Location: /");
        //     exit;
		}
	}
	else {echo '<div class="err">'.$error.'</div>';}
}
?>
