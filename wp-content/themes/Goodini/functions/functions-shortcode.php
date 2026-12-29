<?php
// https://misha.blog/wordpress/shortcodes.html


//	Выделение цветом
//	============================================================
function shortcode_text_color($atts, $content)
{
	return '<span>' . $content . '</span>';
}
add_shortcode('text_color', 'shortcode_text_color');


//	Шорткод даты окончания с периодичностью
//	============================================================
function shortcode_offer_date($atts, $content)
{

	extract(shortcode_atts(array(
		"start" => date('Y-m-d'),
		"week" => '2',
		"simple" => '0',
	), $atts));

	$date_start 		= $atts['start']; // дата старта
	$date_current 		= date('Y-m-d'); // дата текущая
	$week_range 		= $week; // периодичность в неделях
	$simple_print 		= $simple; // формат вывода dd.mm.YY 
	$months 			= array(1 => 'января', 'февраля', 'марта', 'апреля', 'мая', 'июня', 'июля', 'августа', 'сентября', 'октября', 'ноября', 'декабря');

	$date_time_start 	= new DateTime($date_start);
	$date_week_start 	= $date_time_start->format("W"); // стартовая неделя
	$date_month_start 	= $date_time_start->format("n"); // стартовый месяц
	$date_year_start 	= $date_time_start->format("y"); // стартовый год

	$date_week_current 	= date('W'); // текущая неделя
	$date_year_current 	= date('y'); // текущий год

	$floor_week 		= floor($date_week_start / 52); // =1, если дата старта совпала с 52 неделей (завершающей в году)
	$floor_month		= floor(1 / $date_month_start); // =1, если стартовый месяц - январь
	// Если отличается текущий год от года старта, либо дата старта попала на начало года, но неделя там 52
	$week_offset 		= 52 * ($date_year_current - $date_year_start) + 52 * $floor_week * $floor_month;
	$week_count 		= ceil(($date_week_current + $week_offset - $date_week_start) / $week_range) * $week_range; // количество кратных недель
	$day_count 			= $week_count * 7;

	$date_strto			= strtotime($date_start . "+ $day_count day");
	$date_strto_current = strtotime($date_current);

	if ($date_strto <= $date_strto_current) {
		$day_count 		= ($week_count + 1) * 7;
		$date_strto		= strtotime($date_start . "+ $day_count day");
	}

	if ($simple_print) {
		$date_end 	= date('d.m.Y', $date_strto);
	} else {
		$date_end 	= date('j ' . $months[date('n', $date_strto)] . ' Y года', $date_strto);
	}

	return $date_end;
}
add_shortcode('offer_date', 'shortcode_offer_date');


//	Шорткод кнопки popup
//	============================================================
function shortcode_popup_btn($atts, $content)
{
	extract(shortcode_atts(array(
		"center" => '',
		"link" => 'popup-order',
	), $atts));

	return '
			<div class="button ' . $center . '">
			 	<button data-src="#' . $link . '" data-fancybox class="btn" data-formtitle="' . $atts['formtitle'] . '" data-formdesk="' . $atts['formdesk'] . '" data-formtextarea="' . $atts['formtextarea'] . '" data-formbtn="' . $atts['formbtn'] . '" data-pagetitle="' . $atts['pagetitle'] . '">
					<span>' . $content . '</span>
				</button>
			</div>
			';
}
add_shortcode('popup_btn', 'shortcode_popup_btn');


//	Шорткод кнопки
//	============================================================
function shortcode_btn($atts, $content)
{
	extract(shortcode_atts(array(
		"center" => '',
		"link" => '#',
		"id" => '',
	), $atts));

	$target = "";
	if ($id) {
		$link = get_permalink($id);
	} elseif (preg_match("@^http://@i", $link) || preg_match("@^https://@i", $link)) {
		$link = $link;
		$target = 'target="_blank"';
	} else {
		$link = home_url($link);
	}
	return '
			<div class="button ' . $center . '">
			 	<a href="' . $link . '" class="btn" ' . $target . '>
					<span>' . $content . '</span>
				</a>
			</div>
			';
}
add_shortcode('btn', 'shortcode_btn');


//	Шорткод квиза
//	============================================================
function shortcode_marquiz($atts, $content)
{
	extract(shortcode_atts(array(
		"center" => '',
		"marquiz" => '',
	), $atts));
	return '
			<div class="button ' . $center . '">
			 	<a data-marquiz="' . $marquiz . '" href="#popup:marquiz_' . $marquiz . '" class="btn">
					<span>' . $content . '</span>
				</a>
			</div>
			';
}
add_shortcode('marquiz', 'shortcode_marquiz');


//	Телефон
//	============================================================
function city_phone()
{
	if (function_exists('city_ph')) {
		return '<a href="tel:+7' . substr(preg_replace('#[^\d]#', '', city_ph()), 1) . '" class="phone-content">' . city_ph() . '</a>';
	} else {
		return '<a href="tel:+7' . substr(preg_replace('#[^\d]#', '', get_field('phone', 'option')), 1) . '" class="phone-content">' . get_field('phone', 'option') . '</a>';
	}
}
add_shortcode('phone', 'city_phone');


//	Телефон дополнительный
//	============================================================
function phone_second()
{
	if (get_field('phone-second', 'option')) {
		return '<a href="tel:+7' . substr(preg_replace('#[^\d]#', '', get_field('phone-second', 'option')), 1) . '" class="phone-content">' . get_field('phone-second', 'option') . '</a>';
	}
}
add_shortcode('phone_second', 'phone_second');


//	Телефон WhatsApp
//	============================================================
function phone_wa($atts, $content)
{
	if (get_field('wa', 'option')) {
		return '<a href="https://api.whatsapp.com/send?phone=7' . substr(preg_replace('#[^\d]#', '', get_field('wa', 'option')), 1) . '&text=' . $content . '" class="phone-content">' . get_field('wa', 'option') . '</a>';
	}
}
add_shortcode('phone_wa', 'phone_wa');


//	Адрес
//	============================================================
function city_adress()
{
	if (function_exists('city_adr')) {
		return city_adr();
	} else {
		return get_field('adress', 'option');
	}
}
add_shortcode('adress', 'city_adress');


//	Email
//	============================================================
function city_mail()
{
	if (function_exists('city_email')) {
		return '<a href="mailto:' . city_email() . '">' . city_email() . '</a>';
	} else {
		return '<a href="mailto:' . get_field('email', 'option') . '">' . get_field('email', 'option') . '</a>';
	}
}
add_shortcode('email', 'city_mail');


//	Координаты
//	============================================================
function city_coordinate()
{
	if (function_exists('city_coor')) {
		return city_coor();
	} else {
		return get_field('coordinate', 'option');
	}
}
add_shortcode('coordinate', 'city_coordinate');

//	Прайс-лист
//	============================================================
function price_list($atts, $content)
{
	return do_shortcode('<div class="price-list">' . $content . '</div>');
}
add_shortcode('price-list', 'price_list');


//	Спойлер
//	============================================================
function spoiler_short($atts, $content)
{
	extract(shortcode_atts(array(
		"class" => '',
		"head" => '',
	), $atts));
	return do_shortcode('<div class="spoiler_mini one-click' . $class . '"><div class="spoiler_mini-head"><span>' . $head . '</span></div><div class="spoiler_mini-desc">' . $content . '</div></div>');
}
add_shortcode('spoiler_mini', 'spoiler_short');


// удалить теги <p> у шорткодов
//add_filter( 'the_content', 'wpautop' , 99);
//add_filter( 'acf_the_content', 'wpautop' , 100);


//	Вывод сообщений Работаем до или Закрыты до
//	============================================================
// function getOpenHours($schedule) {
// 	// Короткие обозначения дней недели на русском языке
// 	$daysOfWeek = ['Пн', 'Вт', 'Ср', 'Чт', 'Пт', 'Сб', 'Вс'];
// 
// 	// Получите текущую дату и время
// 	$now = new DateTime('now', new DateTimeZone('+0300'));
// 	
// 	// Получите день недели
// 	$dayOfWeek = (int) $now->format('N') - 1;
// 	
// 	// Если сегодня выходной
// 	if($schedule[$dayOfWeek] === null) {
// 		$nextWorkDay = getNextWorkDay($dayOfWeek, $schedule);
// 		return "Закрыты до " . $schedule[$nextWorkDay][0]->format('H:i') . " " . $daysOfWeek[$nextWorkDay];
// 	}
// 
// 	// Если сегодня рабочий день, но еще не начался
// 	if($now < $schedule[$dayOfWeek][0]) {
// 		return "Закрыты до " . $schedule[$dayOfWeek][0]->format('H:i');
// 	}
// 
// 	// Если сейчас рабочее время
// 	if($now >= $schedule[$dayOfWeek][0] && $now <= $schedule[$dayOfWeek][1]) {
// 		return "Работаем до " . $schedule[$dayOfWeek][1]->format('H:i');
// 	}
// 
// 	// Если рабочий день уже закончился
// 	$nextWorkDay = getNextWorkDay($dayOfWeek, $schedule);
// 	return "Закрыты до " . $schedule[$nextWorkDay][0]->format('H:i') . " " . $daysOfWeek[$nextWorkDay];
// 
// return $now->format('Y-m-d H:i:s');
// }
// 
// function getNextWorkDay($currentDay, $schedule) {
// 	for($i = $currentDay + 1; $i < $currentDay + 7; $i++) {
// 		$nextDayIndex = $i % 7;
// 		if($schedule[$nextDayIndex] !== null) {
// 			return $nextDayIndex;
// 		}
// 	}
// 	return null;
// }
// 
// // Представление графика работы
// $work_hours = get_field('mode','option');
// 
// // Разбиваем строку на массив по новым строкам
// $work_hours = explode("\n", trim($work_hours));
// 
// // Обработка форматов времени
// foreach($work_hours as &$day_schedule) {
// 	$day_schedule = trim($day_schedule);
// 	if (strpos($day_schedule, 'Выходной') !== false) {
// 		$day_schedule = null;
// 		continue;
// 	}
// 	$day_schedule = preg_replace("/[^0-9-.:]/", "", $day_schedule);
// 	$day_schedule = str_replace('.', ':', $day_schedule);
// 	$hours = explode('-', $day_schedule);
// 	$day_schedule = array_map(function ($hour) {
// 		if(strpos($hour, ":") === false) {
// 			$hour .= ":00";
// 		}
// 		return new DateTime($hour, new DateTimeZone('+0300'));
// 	}, $hours);
// }
// unset($day_schedule); // разрушаем ссылку на последний элемент
// 
// // Обработка форматов графика
// switch(count($work_hours)) {
// 	case 1:
// 		$work_hours = array_fill(0, 7, $work_hours[0]);
// 		break;
// 	case 2:
// 		$work_hours = array_merge(array_fill(0, 5, $work_hours[0]), array_fill(5, 2, $work_hours[1]));
// 		break;
// 	case 3:
// 		$work_hours = array_merge(array_fill(0, 5, $work_hours[0]), array($work_hours[1]), array($work_hours[2]));
// 		break;
// 	case 6:
// 		$work_hours = array_merge($work_hours, array($work_hours[5]));
// 		break;
// 	case 7:
// 		break;
// 	default:
// 		die('Некорректный формат графика работ');
// }
// 
// function getWorkStatus($schedule) {
// 	// Получите текущую дату и время
// 	$now = new DateTime('now', new DateTimeZone('+0300'));
// 
// 	// Получите день недели
// 	$dayOfWeek = (int) $now->format('N') - 1;
// 
// 	// Если сегодня выходной или нерабочее время
// 	if ($schedule[$dayOfWeek] === null || $now < $schedule[$dayOfWeek][0] || $now > $schedule[$dayOfWeek][1]) {
// 		return "work_close";
// 	} else {
// 		return "work_open";
// 	}
// }

//echo getWorkStatus($work_hours); // вставляет класс
//echo getOpenHours($work_hours); // вставляет сообщение


//	Добавление кнопок html-редактор
//	============================================================

// Хуки
add_filter('mce_external_plugins', 'true_add_tinymce_script');
add_filter('mce_buttons', 'true_register_mce_button');

// В этом функции указываем ссылку на JavaScript-файл кнопки
function true_add_tinymce_script($plugin_array)
{
	$plugin_array['city'] =
		$plugin_array['popup_buttons'] =
		$plugin_array['contacts_short'] =
		$plugin_array['text_color'] =
		$plugin_array['text_middle'] =
		$plugin_array['text_big'] =
		$plugin_array['text_bigger'] =
		$plugin_array['price-list'] =
		$plugin_array['spoiler_mini'] =
		$plugin_array['offer_date'] =
		THEME_JS_GOODINI . 'buttons.js';
	return $plugin_array;
}

// Регистрируем кнопку в редакторе
function true_register_mce_button($buttons)
{
	array_push($buttons, 'text_color', 'text_middle', 'text_big', 'text_bigger', 'city', 'popup_buttons', 'contacts_short', 'price-list', 'spoiler_mini', 'offer_date');
	return $buttons;
}

/**
 * Вывод блока FAQ в статье
 *
 * 
 *
 * @return string
 */
function get_faq_shortcode(): string
{
	$faq = get_field('faq');
	$faqTitle = (get_field('faq_title')) ? "<h2>" . get_field('faq_title') . "</h2>" : "";
	$output = '';
	if ($faq) {
		$output .= '
			<section class="spoiler-section style-bg-none">
				' . $faqTitle . '
				<div class="spoilers" itemprop="hasPart" itemscope itemtype="https://schema.org/FAQPage">';
		foreach ($faq as $k => $item) {
			$output .= '
				<div class="spoiler" itemprop="mainEntity" itemscope itemtype="http://schema.org/Question">
					<div class="spoiler-head">
						<div class="spoiler-title" itemprop="name">' . $item['faq_question'] . '</div>
					</div>
					<div class="spoiler-content list" itemscope itemprop="acceptedAnswer" itemtype="http://schema.org/Answer">
						<div itemprop="text">' . $item['faq_answer'] . '</div>
					</div>
				</div>
			';
		}
		$output .= '
				</div>
			</section>';
	}
	return $output;
}
add_shortcode('get_faq', 'get_faq_shortcode');

/**
 * Вывод блока формы в статье
 *
 * 
 *
 * @return string
 */
function get_form_shortcode(): string
{
	$formPageTitle = get_the_title();
	$formImg = get_field('image')['url'];
	$formText = get_field('form_text');
	if ($formText) {
		$output = '';
		$output .= '
			<div class="form__shortcode">
				<div class="form__shortcode-text">
					' . $formText . '
					<div class="button">
						<button
							class="btn g_btn-glow g_btn-wave g_btn-glow g_btn-wave"
							data-src="#popup-call"
							data-fancybox=""
							data-formtitle="Получить консультацию"
							data-formdesk="Заполните форму, мы свяжемся с вами"
							data-formtextarea=""
							data-formbtn="Получить консультацию"
							data-pagetitle="' . $formPageTitle . '"
						>
							<span style="padding: 0rem 2rem">Записаться на консультацию</span>
						</button>
					</div>
				</div>
				<div class="form__shortcode-img">
					<img src="' . $formImg . '" alt="Записаться на консультацию">
				</div>
			</div>';
	}

	return $output;
}
add_shortcode('get_form', 'get_form_shortcode');

/**
 * Вывод блока экспертного мнения в статье
 *
 * 
 *
 * @return string
 */
function get_expert_shortcode(): string
{
	$expertImg = '/wp-content/uploads/2020/glavnaya/Eremin-53-1-Photoroom-e1768826793979.png';
	$expertText = get_field('expert_text');
	$output = '';
	if ($expertText) {
		$output .= '
			<div class="form__shortcode img">
				<div class="form__shortcode-text">
					' . $expertText . '
				</div>
				<div class="form__shortcode-img full">
					<img src="' . $expertImg . '" alt="Записаться на консультацию">
				</div>
			</div>';
	}

	return $output;
}
add_shortcode('get_expert', 'get_expert_shortcode');
