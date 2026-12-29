<?php
$page_data = ctbs_get_page_info();

$field_preffix_modules = ! empty($field_preffix_modules) ? $field_preffix_modules : $page_data['field_preffix_modules'];
$field_postfix = ! empty($field_postfix) ? $field_postfix : $page_data['field_postfix'];


// Единый фон для страницы
$bg_modules_default = get_field('bg-modules-default', 'option'); // Фон из Дизайна по умолчанию
$bg_modules         = get_field($field_preffix_modules . 'bg-modules', $field_postfix); // Фоны для конкретной страницы
$bg_modules_disable = ! empty($bg_modules['bg-modules-disable']) ? $bg_modules['bg-modules-disable'] : false; // TRUE - отключение любых фонов

if (empty($bg_modules_disable)) {
	$bg_lg = "";
	if (empty($bg_modules['lg'])) {
		$bg_lg = $bg_modules_default;
	} else {
		$bg_lg = $bg_modules['lg'];
	}

	$bg_ml = ! empty($bg_modules['ml']) ? $bg_modules['ml'] : false;
	$bg_md = ! empty($bg_modules['md']) ? $bg_modules['md'] : false;
	$bg_xs = ! empty($bg_modules['xs']) ? $bg_modules['xs'] : false;

	echo '<style>';
	if (! empty($bg_lg)) {
		echo '.bg_modules {background-image: url(' . $bg_lg . ');}';
	}
	if (! empty($bg_ml)) {
		echo '@media screen and (max-width: 1365px) {.bg_modules {background-image: url(' . $bg_ml . ');}';
	}
	if (! empty($bg_md)) {
		echo '@media screen and (max-width: 1023px) {.bg_modules {background-image: url(' . $bg_md . ');}';
	}
	if (! empty($bg_xs)) {
		echo '@media screen and (max-width: 767px) {.bg_modules {background-image: url(' . $bg_xs . ');}';
	}
	echo '</style>';
}
