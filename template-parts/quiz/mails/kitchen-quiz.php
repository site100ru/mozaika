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

// Данные кухни
$answer1_kitchen = isset($_POST['form-question-1-kitchen']) ? $_POST['form-question-1-kitchen'] : 'Не указано';

// Дополнительные особенности (множественный выбор)
$features = array();
if (isset($_POST['form-answer-2-kitchen-1']) && $_POST['form-answer-2-kitchen-1']) 
$features[] = $_POST['form-answer-2-kitchen-1'];
if (isset($_POST['form-answer-2-kitchen-2']) && $_POST['form-answer-2-kitchen-2']) 
$features[] = $_POST['form-answer-2-kitchen-2'];
if (isset($_POST['form-answer-2-kitchen-3']) && $_POST['form-answer-2-kitchen-3']) 
$features[] = $_POST['form-answer-2-kitchen-3'];
$features_str = !empty($features) ? implode(', ', $features) : 'Не выбрано';

// Упрощенный размер кухни (НОВОЕ)
$kitchen_size = isset($_POST['form-kitchen-size']) ? $_POST['form-kitchen-size'] : 'Не указано';

$answer4_kitchen = isset($_POST['form-question-4-kitchen']) ? $_POST['form-question-4-kitchen'] : 'Не указано';
$answer5_kitchen = isset($_POST['form-question-5-kitchen']) ? $_POST['form-question-5-kitchen'] : 'Не указано';
$answer55_kitchen = isset($_POST['form-question-5-5-kitchen']) ? $_POST['form-question-5-5-kitchen'] : 'Не указано';
$answer6_kitchen = isset($_POST['form-question-6-kitchen']) ? $_POST['form-question-6-kitchen'] : 'Не указано';

// Формируем тело письма
$email_body = "
    <h3>Новая заявка с Квиза (Кухня) с сайта МозаикаТемплейт.ru</h3>
    <p><strong>Имя:</strong> " . $name . "</p>
    <p><strong>Телефон:</strong> " . $phone . "</p>
    <p><strong>Способы связи:</strong> " . $contact_methods_str . "</p>
    <hr>
    <h4>Параметры кухни:</h4>
    <p><strong>Планировка:</strong> " . $answer1_kitchen . "</p>
    <p><strong>Дополнительные особенности:</strong> " . $features_str . "</p>
    <p><strong>Размеры кухни:</strong> " . $kitchen_size . "</p>
    <p><strong>Стиль:</strong> " . $answer4_kitchen . "</p>
    <p><strong>Материал фасада:</strong> " . $answer5_kitchen . "</p>
    <p><strong>Бюджет:</strong> " . $answer55_kitchen . "</p>
    <p><strong>Специальное предложение:</strong> " . $answer6_kitchen . "</p>
";

/* Проверяем что заполнено поле с телефоном */
if ($_POST && $phone) {
	// Отправляем письмо
	$mailTo = []; // Заполнить, если почта отличается от указанной в настройках темы (Внешний вид → Настроить → Контакты), например: ["mail@example.ru", "mail2@example.ru"]

	mytheme_send_mail(
		"Заявка с Квиза (Кухня) с сайта МозаикаТемплейт.ru",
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
