<?php

if (in_array('footer', get_field('copyright', 'option'))) {

	$current_url = home_url($wp->request) . '/';

	$current_url_lenght = iconv_strlen($current_url, 'UTF-8');

	$current_post_type = get_post_type();

	$current_domain = $_SERVER['HTTP_HOST'];



	if (is_plugin_active('multycity/multycity.php')) {

		if (do_shortcode('[city_lat]')) {

			$copy_url = "https://webmaster-23.ru/" . do_shortcode('[city_lat]');
		} else {

			$copy_url = "https://webmaster-23.ru";
		}

		$copy_city_name = strip_tags(do_shortcode('[city_gde]'));
	} else {

		$copy_url = "https://webmaster-23.ru";

		$copy_city_name = "";
	}





	switch (true) {

		case in_array($current_url_lenght, range(0, 32)):

			$alt_icon = 'маркетинговое агентство';

			break;

		case in_array($current_url_lenght, range(33, 39)):

			$alt_icon = 'digital агентство';

			break;

		case in_array($current_url_lenght, range(40, 46)):

			$alt_icon = 'диджитал агентство';

			break;

		case in_array($current_url_lenght, range(47, 50)):

			$alt_icon = 'агентство рекламы';

			break;

		case in_array($current_url_lenght, range(51, 54)):

			$alt_icon = 'рекламное агентство полного цикла';

			break;

		case in_array($current_url_lenght, range(55, 57)):

			$alt_icon = 'маркетинговые услуги';

			break;

		case in_array($current_url_lenght, range(58, 60)):

			$alt_icon = 'агентство интернет маркетинга';

			break;

		case in_array($current_url_lenght, range(61, 63)):

			$alt_icon = 'маркетинговая компания';

			break;

		case 64:

		case 65:

			$alt_icon = 'сайт рекламного агентства';

			break;

		case 66:

		case 67:

			$alt_icon = 'маркетинговое агентство полного цикла';

			break;

		case 68:

		case 69:

			$alt_icon = 'комплексный маркетинг';

			break;

		case 70:

		case 71:

			$alt_icon = 'маркетинговый консалтинг';

			break;

		case 72:

		case 73:

			$alt_icon = 'маркетинговый отдел';

			break;

		case 74:

		case 75:

			$alt_icon = 'маркетинговое интернет агентство';

			break;

		case 76:

		case 77:

			$alt_icon = 'агентство полного цикла';

			break;

		case 78:

		case 79:

			$alt_icon = 'рекламное агентство в интернете';

			break;

		case 80:

		case 81:

			$alt_icon = 'цифровая реклама';

			break;

		case 82:

		case 83:

			$alt_icon = 'заказать интернет маркетинг';

			break;

		case 84:

		case 85:

			$alt_icon = 'маркетинг под ключ';

			break;

		case in_array($current_url_lenght, range(86, 90)):

			$alt_icon = 'услуги маркетингового агентства';

			break;

		case in_array($current_url_lenght, range(91, 100)):

			$alt_icon = 'агентство комплексного интернет маркетинга';

			break;

		case in_array($current_url_lenght, range(101, 110)):

			$alt_icon = 'агентство современных рекламных технологий';

			break;

		case in_array($current_url_lenght, range(111, 120)):

			$alt_icon = 'студия интернет маркетинга';

			break;

		case ($current_url_lenght > 120):

			$alt_icon = 'рекламное агентство онлайн';

			break;
	}





	if (is_plugin_active('multycity/multycity.php')) {

		if (is_front_page()) {

			$copy_link = '<a href="' . $copy_url . '/site/landing-page/?utm_source=copyright&utm_medium=land&utm_campaign=' . $current_domain . '" target="_blank" class="b2b-copy-link">Создание лендинга</a>';
		} elseif ($current_post_type == "blog" || is_post_type_archive("blog")) {

			$copy_link = '<a href="' . $copy_url . '/seo/?utm_source=copyright&utm_medium=blog&utm_campaign=' . $current_domain . '" target="_blank" class="b2b-copy-link">Продвижение сайта</a>';
		} elseif ($current_post_type == "news" || is_post_type_archive("news")) {

			$copy_link = '<a href="' . $copy_url . '/seo/?utm_source=copyright&utm_medium=news&utm_campaign=' . $current_domain . '" target="_blank" class="b2b-copy-link">SEO продвижение</a>';
		} elseif ($current_post_type == "cases" || is_post_type_archive("cases")) {

			$copy_link = '<a href="' . $copy_url . '/context/?utm_source=copyright&utm_medium=news&utm_campaign=' . $current_domain . '" target="_blank" class="b2b-copy-link">Реклама сайта</a>';
		} else {

			$copy_link = '<a href="' . $copy_url . '/site/?utm_source=copyright&utm_medium=main&utm_campaign=' . $current_domain . '" target="_blank" class="b2b-copy-link">Создание сайта</a>';
		}
	} else {

		$copy_link = '<a href="' . $copy_url . '/?utm_source=copyright&utm_medium=main&utm_campaign=' . $current_domain . '" target="_blank" class="b2b-copy-link">Разработано в</a>';
	}

?>

	<div class="b2b-copy">
		<?php echo $copy_link; ?>
		<a href="https://webmaster-23.ru/?utm_source=copyright&utm_medium=link&utm_campaign=<?php echo $current_domain; ?>" target="_blank" class="b2b-copy-svg">
			<img src="https://webmaster-23.ru/bitrix/templates/10_01_2023/images/logo.png" alt="">
		</a>
	</div>

<?php } ?>