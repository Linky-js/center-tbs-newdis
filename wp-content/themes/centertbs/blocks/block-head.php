<?php
/*
==============================

УВАЖАЕМЫЕ РАЗРАБОТЧИКИ!
Добавляйте код, в том числе: <meta>, метрику, аналитику и прочее, через админку "Код / Виджеты"

==============================
*/

// ID страниц
$page_ID_current  = get_the_ID();
$page_ID_contacts = CONTACTS_PAGE_ID;
$page_ID_privacy  = PRIVACY_PAGE_ID;

// Наименование бренда
if (get_field('company', 'option')['brand']) {
	$brand = get_field('company', 'option')['brand'];
} else {
	$brand = get_bloginfo('name');
}

// Картинка мессенджеров
$image_field = get_field('image');
if (! empty(get_field('group')['hero-bg-sm'])) {
	$ogimage = get_field('group')['hero-bg-sm'];
} elseif ($image_field && is_array($image_field) && isset($image_field[0]['url'])) {
	$ogimage = $image_field[0]['url'];
} elseif (get_field('logos', 'option')['messenger']) {
	$ogimage = get_field('logos', 'option')['messenger'];
} else {
	$ogimage = '';
}
?>
<!doctype html>
<html lang="ru-RU" prefix="og: http://ogp.me/ns# article: http://ogp.me/ns/article# profile: http://ogp.me/ns/profile# fb: http://ogp.me/ns/fb#">

<head>
	<meta charset="utf-8">
	<?php
	if (is_plugin_active('multycity/multycity.php')) {

		$title       = do_shortcode('[meta_title]');
		$description = do_shortcode('[meta_description]');

		if (! $title || $title === "Посмотри в SEO") {
			if ($page_ID_current == $page_ID_contacts) {
				$title       = 'Контакты «' . $brand . '» ' . strip_tags(do_shortcode('[city_gde]'));
				$description = 'Контакты «' . $brand . '». Наш адрес: г. ' . strip_tags(do_shortcode('[city_i]')) . ', ' . do_shortcode('[city_adr]') . '. Режим работы: ' . get_field('mode', 'option') . '. Звоните по номеру: ' . do_shortcode('[city_ph]');
			}
			if ($page_ID_current == $page_ID_privacy) {
				$title       = 'Политика конфиденциальности - «' . $brand . '» ';
				$description = 'Политика конфиденциальности - «' . $brand . '» ';
			}
		}
	?>
		<title><?php echo $title ?></title>

		<meta name="twitter:card" content="summary" />
		<meta name="twitter:title" content="<?php echo $title ?>" />
		<meta name="twitter:description" content="<?php echo $description ?>" />

		<meta property="og:locale" content="ru_RU" />
		<meta property="og:type" content="article" />
		<meta property="og:title" content="<?php echo $title ?>" />
		<meta property="og:description" content="<?php echo $description ?>" />
		<meta property="og:url" content="<?php echo home_url($_SERVER['REDIRECT_URL']); ?>" />
		<meta property="og:site_name" content="<?php echo $brand; ?> - <?php echo do_shortcode('[city_ph]'); ?>" />

	<?php
	} else {
	?>
		<title><?php wp_title(); ?></title>
	<?php
	} ?>
	<meta property="og:image" content="<?php echo $ogimage; ?>">

	<meta http-equiv="x-ua-compatible" content="ie=edge">
	<meta id="myViewport" name="viewport" content="width=device-width, initial-scale=1">
	<meta name="cmsmagazine" content="81f3fc50cb9181fe0f99b77b756d5aa0" />

	<?php get_template_part('functions/functions', 'css');
	?>

	<link rel="preconnect" href="https://mc.yandex.ru" />
	<!-- Оригинальная строка — возвращена (можно оставить как fallback или убрать) -->
	<link rel="stylesheet" type="text/css" href="<?php echo THEME_CSS_GOODINI; ?>base.min.css">

	<!-- Отложенная загрузка остальных стилей -->
	<link rel="preload" href="<?php echo THEME_CSS_GOODINI; ?>blocks.css" as="style" onload="this.onload=null;this.rel='stylesheet'">
	<noscript>
		<link rel="stylesheet" href="<?php echo THEME_CSS_GOODINI; ?>blocks.css">
	</noscript>

	<link rel="preload" href="<?php echo THEME_CSS_GOODINI; ?>modules.css" as="style" onload="this.onload=null;this.rel='stylesheet'">
	<noscript>
		<link rel="stylesheet" href="<?php echo THEME_CSS_GOODINI; ?>modules.css">
	</noscript>

	<link rel="preload" href="<?php echo THEME_CSS_GOODINI; ?>anim.css" as="style" onload="this.onload=null;this.rel='stylesheet'">
	<noscript>
		<link rel="stylesheet" href="<?php echo THEME_CSS_GOODINI; ?>anim.css">
	</noscript>

	<?php if (is_front_page()) : ?>
		<link rel="preload"
			as="image"
			href="<?php echo esc_url('/wp-content/uploads/2020/glavnaya/photo_2025-06-27_11-28-32-e1751875069998.png'); ?>"
			fetchpriority="high">
	<?php endif; ?>
	<?php
	/*	==============================
	Добавляйте стили через wp_enqueue_style() в function.php дочерней темы или через админку "Код / Виджеты"
	==============================
	*/

	the_field('script-head', 'option');

	include(locate_template('template-parts/bg-modules.php')); // Фон страницы

	?>
	<script src="<?php echo THEME_JS_GOODINI; ?>jquery-3.5.1.min.js"></script>
	<?php wp_head(); ?>
</head>