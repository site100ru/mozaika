<?php
session_start();
require_once explode( 'wp-content', __FILE__ )[0] . 'wp-load.php'; // Путь в корневую папку и к файлу wp-load.php

// Капча
require_once __DIR__ . "/../../../captcha/captcha-check.php";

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
if (!captcha_phone_is_valid(isset($_POST["form-phone"]) ? $_POST["form-phone"] : null)) {
	$_SESSION["win"] = 1;
	$_SESSION["recaptcha"] = '<p class="text-light">Ошибка! Введите телефон полностью.</p>';
	header("Location: " . $back);
	exit;
}
$_POST = wp_unslash( $_POST ); // WordPress добавляет слэши к данным формы — убираем
$win = "true";

// Общие данные
$name = isset($_POST['form-name']) ? $_POST['form-name'] : '';
$phone = isset($_POST['form-phone']) ? $_POST['form-phone'] : '';

// Способы связи (чекбоксы)
$answer_final_1 = isset($_POST['form-answer-final-1']) ? $_POST['form-answer-final-1'] : '';
$answer_final_2 = isset($_POST['form-answer-final-2']) ? $_POST['form-answer-final-2'] : '';
$answer_final_3 = isset($_POST['form-answer-final-3']) ? $_POST['form-answer-final-3'] : '';

// Собираем способы связи в одну строку
$contact_methods = array();
if ($answer_final_1) $contact_methods[] = $answer_final_1;
if ($answer_final_2) $contact_methods[] = $answer_final_2;
if ($answer_final_3) $contact_methods[] = $answer_final_3;
$contact_methods_str = !empty($contact_methods) ? implode(', ', $contact_methods) : 'Не выбрано';

// Данные шкафа
$answer1_wardrobe = isset($_POST['form-question-1-wardrobe']) ? $_POST['form-question-1-wardrobe'] : 'Не указано';
$answer2_wardrobe = isset($_POST['form-question-2-wardrobe']) ? $_POST['form-question-2-wardrobe'] : 'Не указано';
$answer3_wardrobe = isset($_POST['form-question-3-wardrobe']) ? $_POST['form-question-3-wardrobe'] : 'Не указано';

// Ширина шкафа (множественный выбор)
$widths = array();
for ($i = 1; $i <= 10; $i++) {
	if (isset($_POST['form-answer-4-wardrobe-' . $i]) && $_POST['form-answer-4-wardrobe-' . $i]) {
		$widths[] = $_POST['form-answer-4-wardrobe-' . $i];
	}
}
$widths_str = !empty($widths) ? implode(', ', $widths) : 'Не указано';

// Количество дверей (множественный выбор)
$doors = array();
for ($i = 1; $i <= 6; $i++) {
	if (isset($_POST['form-answer-5-wardrobe-' . $i]) && $_POST['form-answer-5-wardrobe-' . $i]) {
		$doors[] = $_POST['form-answer-5-wardrobe-' . $i];
	}
}
$doors_str = !empty($doors) ? implode(', ', $doors) : 'Не указано';

$answer55_wardrobe = isset($_POST['form-question-5-5-wardrobe']) ? $_POST['form-question-5-5-wardrobe'] : 'Не указано';
$answer6_wardrobe = isset($_POST['form-question-6-wardrobe']) ? $_POST['form-question-6-wardrobe'] : 'Не указано';

// Формируем тело письма
$email_body = "
    <h3>Новая заявка с Квиза (Шкаф) с сайта МозаикаТемплейт.ru</h3>
    <p><strong>Имя:</strong> " . $name . "</p>
    <p><strong>Телефон:</strong> " . $phone . "</p>
    <p><strong>Способы связи:</strong> " . $contact_methods_str . "</p>
    <hr>
    <h4>Параметры шкафа:</h4>
    <p><strong>Тип шкафа:</strong> " . $answer1_wardrobe . "</p>
    <p><strong>Тип дверей:</strong> " . $answer2_wardrobe . "</p>
    <p><strong>Материал фасада:</strong> " . $answer3_wardrobe . "</p>
    <p><strong>Ширина шкафа:</strong> " . $widths_str . "</p>
    <p><strong>Количество дверей:</strong> " . $doors_str . "</p>
    <p><strong>Бюджет:</strong> " . $answer55_wardrobe . "</p>
    <p><strong>Специальное предложение:</strong> " . $answer6_wardrobe . "</p>
    <p><strong>Источник:</strong> " . htmlspecialchars($_POST['form-source'] ?? '') . " / " . htmlspecialchars($_POST['button-context'] ?? '') . "</p>
";

/* Проверяем что заполнено поле с телефоном */
if ($_POST && $phone) {
	// Отправляем письмо
	$mailTo = []; // Заполнить, если почта отличается от указанной в настройках темы (Внешний вид → Настроить → Контакты), например: ["mail@example.ru", "mail2@example.ru"]

	mytheme_send_mail(
		"Заявка с Квиза (Шкаф) с сайта МозаикаТемплейт.ru",
		$email_body,
		[],
		$mailTo
	);
	
	$_SESSION['win'] = 1;
	$_SESSION['recaptcha'] = '<p class="text-light">Спасибо за обращение в салон кухонь «Мозаика». Мы ответим Вам в&#160;ближайшее время.</p>';
	header("Location: " . $_SERVER['HTTP_REFERER']);
} else {
	// Если поле с телефоном НЕ заполнено
	$_SESSION['win'] = 1;
	$_SESSION['recaptcha'] = '<p class="text-light"><strong>Извините!</strong><br>Ваши действия похожи на робота. Пожалуйста повторите попытку!</p>';
	header("Location: " . $_SERVER['HTTP_REFERER']);
}
?>
