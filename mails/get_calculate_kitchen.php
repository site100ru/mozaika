<?php

session_start();

require_once explode( 'wp-content', __FILE__ )[0] . 'wp-load.php'; // Путь в корневую папку и к файлу wp-load.php

// Капча
require_once __DIR__ . "/../captcha/captcha-check.php";

// куда вернуть посетителя — на страницу, откуда пришла форма
$back = !empty($_SERVER["HTTP_REFERER"]) ? $_SERVER["HTTP_REFERER"] : "/";

// Капча
if (!captcha_is_valid(isset($_POST["captcha"]) ? $_POST["captcha"] : null)) {
	$_SESSION["win"] = 1;
	$_SESSION["recaptcha"] = '<p class="text-light">Ошибка! Неверный ответ на пример.</p>';
	header("Location: " . $back);
	exit;
}

// Телефон
if (!captcha_phone_is_valid(isset($_POST["phone"]) ? $_POST["phone"] : null)) {
	$_SESSION["win"] = 1;
	$_SESSION["recaptcha"] = '<p class="text-light">Ошибка! Введите телефон полностью.</p>';
	header("Location: " . $back);
	exit;
}

$win = "true";
$name = $_POST['name']; // Имя клиента
$tel = $_POST['phone']; // Телефон клиента
$answer1 = isset( $_POST['answer1'] ) ? $_POST['answer1'] : 'Не указано'; // Квиз: Что нужно
$answer2 = isset( $_POST['answer2'] ) ? $_POST['answer2'] : 'Не указано'; // Квиз: Планировка
$size1 = isset( $_POST['answer3-1'] ) ? $_POST['answer3-1'] : ''; // Квиз: Размер кухни, сторона 1
$size2 = isset( $_POST['answer3-2'] ) ? $_POST['answer3-2'] : ''; // Квиз: Размер кухни, сторона 2
$size3 = isset( $_POST['answer3-3'] ) ? $_POST['answer3-3'] : ''; // Квиз: Размер кухни, сторона 3
$size4 = isset( $_POST['answer3-4'] ) ? $_POST['answer3-4'] : ''; // Квиз: Размер кухни, сторона 4
$answer4 = isset( $_POST['answer4'] ) ? $_POST['answer4'] : 'Не указано'; // Квиз: Стиль
$answer5 = isset( $_POST['answer5'] ) ? $_POST['answer5'] : 'Не указано'; // Квиз: Материал фасада
$answer6 = isset( $_POST['answer6'] ) ? $_POST['answer6'] : 'Не указано'; // Квиз: Подарок

// Формируем тело письма
$email_body = "
    <h3>Заявка на расчет стоимости кухни с сайта МозаикаТемплейт.ru</h3>
    <p><strong>Имя:</strong> " . $name . "</p>
    <p><strong>Телефон:</strong> " . $tel . "</p>
    <hr>
    <p><strong>Что нужно:</strong> " . $answer1 . "</p>
    <p><strong>Планировка:</strong> " . $answer2 . "</p>
    <p><strong>Размеры:</strong> " . $size1 . " " . $size2 . " " . $size3 . " " . $size4 . "</p>
    <p><strong>Стиль:</strong> " . $answer4 . "</p>
    <p><strong>Материал фасада:</strong> " . $answer5 . "</p>
    <p><strong>Подарок:</strong> " . $answer6 . "</p>
";

$mailTo = []; // Заполнить, если почта отличается от указанной в настройках темы (Внешний вид → Настроить → Контакты), например: ["mail@example.ru", "mail2@example.ru"]

mytheme_send_mail(
	"Заявка на расчет стоимости кухни с сайта МозаикаТемплейт.ru",
	$email_body,
	[],
	$mailTo
);

$_SESSION['win'] = 1;
$_SESSION['recaptcha'] = '<p class="text-light">Спасибо за обращение в салон кухонь «Мозаика». Мы ответим Вам в&#160;ближайшее время.</p>';
header("Location: ".$_SERVER['HTTP_REFERER']);
