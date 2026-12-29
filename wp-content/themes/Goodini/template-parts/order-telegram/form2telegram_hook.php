<?php

/*

— создать канал в телеграм: [Бренд]. Заявки с сайта

— получить ключ для бота через @botfather

—— Название бота: [Бренд латиницей]-Bot

—— username: [Бренд латиницей]_orders_bot

- Узнать ID канала через @username_to_id_bot

- Добавить бота [Бренд латиницей]_orders_bot в созданный канал

*/



require_once 'PHPTelebot.php';



$bot_token = $telegram['bot-token']; // Токен бота, полученный от @botfather

$bot_username = ""; // Логин бота - не обязательно

$channel_id = $telegram['channel-id']; // Идентификатор телеграм канала или группы

$debug = false; // Режим отладки



$bot = new PHPTelebot($bot_token, $bot_username);

$bot::$debug = $debug;

date_default_timezone_set('Europe/Moscow');

$order_get_date = date("d.m.Y H:i:s");



$message = "Новая заявка <b>№".$orderID."</b>\n\n";



if ($name) 			$message .= "<b>Имя:</b> ".$_POST['name1']."\n";

if ($phone) 		$message .= "<b>Телефон:</b> +".preg_replace('#[^\d]#','',$phone)." \n";

if ($email) 		$message .= "<b>Почта:</b> ".$email."\n";

if ($block_head) 	$message .= "<b>Вакансия:</b> ".$block_head."\n";

if ($textarea) 		$message .= "<b>Сообщение:</b> ".$textarea."\n";

if ($answers_check) $message .= "<b>Ответы с опросника:</b> \n<i>".$answers_check."</i>\n";

if ($city) 			$message .= "\n<b>Город:</b> ".$city."\n";



$message .= "\n";



if ($title) 		$message .= '<b>Страница:</b> <a href="'.$url.'">'.$title.'</a>';

if ($formid) 		$message .= "\n<b>Форма:</b> ".$formid;



$message .= "\n\n<i>Заявка получена {$order_get_date}</i>";



$result = Bot::sendMessage($message, ['chat_id' => $channel_id, 'parse_mode' => 'html']);

?>