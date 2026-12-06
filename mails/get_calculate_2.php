<?php

session_start();

require_once explode( 'wp-content', __FILE__ )[0] . 'wp-load.php'; // Путь в корневую папку и к файлу wp-load.php

$win = "true";
$name = $_POST['name']; // Имя клиента
$tel = $_POST['tel']; // Телефон клиента
$mes = isset( $_POST['mes'] ) ? $_POST['mes'] : ''; // Сообщение клиента (необязательное)

// Прикреплённые файлы (если есть): .jpg, .png или .pdf, не более 5 МБ каждый
$attachments = array();
if ( !empty( $_FILES['file']['name'][0] ) ) {
	foreach ( $_FILES['file']['name'] as $key => $value ) {
		$file_type = $_FILES['file']['type'][ $key ];
		$file_size = $_FILES['file']['size'][ $key ];

		if ( ( $file_type == 'image/png' OR $file_type == 'image/jpeg' OR $file_type == 'application/pdf' OR $file_type == 'application/octet-stream' ) and ( $file_size < 5120000 ) ) {
			$attachments[] = [ "path" => $_FILES['file']['tmp_name'][ $key ], "name" => $value ];
		} else {
			$_SESSION['win'] = 1;
			$_SESSION['recaptcha'] = '<p class="text-light">Вы пытаетесь загрузить неподходящий формат или размер одного или нескольких файлов. Файлы должны быть в формате .jpg, .jpeg, .png, .pdf или .heic и размером не более 5 МБ каждый. Пожалуйста повторите попытку.</p>';
			header("Location: ".$_SERVER['HTTP_REFERER']);
			exit;
		}
	}
}

// Формируем тело письма
$message = "
	<strong>Имя:</strong> ".$name."<br><br>
	<strong>Телефон:</strong> ".$tel."<br><br>
	<strong>Сообщение:</strong> ".$mes."<br><br>
";
if ( $attachments ) {
	$message .= "<strong>В прикрепленных файлах находятся изображения изделия или схематично нарисованный рисунок!</strong><br><br>";
}

$mailTo = []; // Заполнить, если почта отличается от указанной в настройках темы (Внешний вид → Настроить → Контакты), например: ["mail@example.ru", "mail2@example.ru"]

mytheme_send_mail(
	"Заявка на расчет стоимости с сайта МозаикаТемплейт.ru",
	$message,
	$attachments,
	$mailTo
);

$_SESSION['win'] = 1;
$_SESSION['recaptcha'] = '<p class="text-light">Спасибо за обращение в салон кухонь «Мозаика». Мы ответим Вам в&#160;ближайшее время.</p>';
header("Location: ".$_SERVER['HTTP_REFERER']);
