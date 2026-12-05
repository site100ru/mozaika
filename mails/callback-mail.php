<?php

session_start();

require_once explode( 'wp-content', __FILE__ )[0] . 'wp-load.php'; // Путь в корневую папку и к файлу wp-load.php

$win = "true";
$name = $_POST['name']; // Имя клиента
$tel = isset( $_POST['tel'] ) ? $_POST['tel'] : $_POST['phone']; // Телефон клиента (в одной форме поле tel, в другой phone)

// Формируем тело письма
$message = "
    Потенциальный клиент с именем <strong>$name</strong><br>
    просит перезвонить на номер <strong>$tel</strong>
";

// Форма из блока акций передаёт название акции
if ( !empty( $_POST['action_type'] ) ) {
    $message .= "<br>Акция: <strong>" . $_POST['action_type'] . "</strong>";
}

wp_mail(
	"sidorov-vv3@mail.ru, vasilyev-r@mail.ru, vasilyev-r@yandex.ru",
	"Запрос на обратный звонок с сайта МозаикаТемплейт.ru",
	$message,
	"Content-type: text/html; charset=utf-8\r\n"
);

$_SESSION['win'] = 1;
$_SESSION['recaptcha'] = '<p class="text-light">Спасибо за обращение в салон кухонь «Мозаика». Мы ответим Вам в&#160;ближайшее время.</p>';
header("Location: ".$_SERVER['HTTP_REFERER']);
