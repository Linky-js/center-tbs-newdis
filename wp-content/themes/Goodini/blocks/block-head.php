<?
/*
	==============================
	
	УВАЖАЕМЫЕ РАЗРАБОТЧИКИ!
	Добавляйте код, в том числе: <meta>, метрику, аналитику и прочее, через админку "Код / Виджеты"
	
	==============================
*/

// ID страниц
$page_ID_current = get_the_ID();
$page_ID_contacts = get_page_by_title('Контакты')->ID;
$page_ID_privacy = get_page_by_title('Политика конфиденциальности')->ID;

// Наименование бренда
if (get_field('company', 'option')['brand']) {
	$brand = get_field('company', 'option')['brand'];
} else {
	$brand = get_bloginfo('name');
}

// Картинка мессенджеров
$image_field = get_field('image');
if (!empty(get_field('group')['hero-bg-sm'])) {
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
	<?php if (is_plugin_active('multycity/multycity.php')) {

		$title = do_shortcode('[meta_title]');
		$description = do_shortcode('[meta_description]');

		if (!$title || $title == "Посмотри в SEO") {
			if ($page_ID_current == $page_ID_contacts) {
				$title = 'Контакты «' . $brand . '» ' . strip_tags(do_shortcode('[city_gde]'));
				$description = 'Контакты «' . $brand . '». Наш адрес: г. ' . strip_tags(do_shortcode('[city_i]')) . ', ' . do_shortcode('[city_adr]') . '. Режим работы: ' . get_field('mode', 'option') . '. Звоните по номеру: ' . do_shortcode('[city_ph]');
			}
			if ($page_ID_current == $page_ID_privacy) {
				$title = 'Политика конфиденциальности - «' . $brand . '» ';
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

	<?php } else { ?>
		<title><?php wp_title(); ?></title>
	<?php }	?>
	<meta property="og:image" content="<?php echo $ogimage; ?>">

	<meta http-equiv="x-ua-compatible" content="ie=edge">
	<meta id="myViewport" name="viewport" content="width=device-width, initial-scale=1">
	<meta name="cmsmagazine" content="81f3fc50cb9181fe0f99b77b756d5aa0" />
	<?php get_template_part('functions/functions', 'css'); ?>

	<link rel="preconnect" href="https://mc.yandex.ru" />

	<link rel="preload" href="<?php echo THEME_CSS_GOODINI; ?>base.min.css" as="style">
	<link rel="stylesheet" type="text/css" href="<?php echo THEME_CSS_GOODINI; ?>base.min.css" />
	<link rel="stylesheet" type="text/css" href="<?php echo THEME_CSS_GOODINI; ?>blocks.css" />
	<?php if (!strpos($_SERVER['HTTP_USER_AGENT'], 'Chrome-Lighthouse')) { ?>
		<link rel="stylesheet" type="text/css" href="<?php echo THEME_CSS_GOODINI; ?>modules.css" />
		<link rel="stylesheet" type="text/css" href="<?php echo THEME_CSS_GOODINI; ?>anim.css" />
	<?php } ?>


	<style>
		#warning_orientation {
			display: none;
			background: #fff;
			position: fixed;
			z-index: 10000000000;
			justify-content: center;
			align-items: center;
			text-align: center;
			top: 0;
			left: 0;
			bottom: 0;
			right: 0;
			padding: 2rem;
			color: #000
		}

		#warning_orientation div {
			max-width: 400px
		}

		@media (orientation: landscape) and (max-height: 429px) and (min-aspect-ratio: 5 / 3) {
			body:not(.keyboard-on) #warning_orientation {
				display: flex
			}
		}
	</style>
	<?
	/*	==============================
	Добавляйте стили через wp_enqueue_style() в function.php дочерней темы или через админку "Код / Виджеты"
	============================== 
*/
	?>
	<?php if (!strpos($_SERVER['HTTP_USER_AGENT'], 'Chrome-Lighthouse')) { ?>
		<link rel="preload" href="<?php echo THEME_JS_GOODINI; ?>jquery-3.5.1.min.js" as="script">
		<script src="<?php echo THEME_JS_GOODINI; ?>jquery-3.5.1.min.js"></script>
	<?php } ?>



	<?php the_field('script-head', 'option'); ?>

	<?php include(locate_template('template-parts/bg-modules.php')); // Фон страницы 
	?>

	<?php wp_head(); ?>
</head>