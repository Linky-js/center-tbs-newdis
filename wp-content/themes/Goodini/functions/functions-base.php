<?php

require_once 'SamePrefixTaxonomies.php';
SamePrefixTaxonomies::getInstance(); //всегда создаем
//	Константы
//	====================
define('HOME_URI', home_url() . '/');
define('THEME_URI_GOODINI', get_template_directory_uri());
define('THEME_IMAGES_GOODINI', THEME_URI_GOODINI . '/assets/i/');
define('THEME_CSS_GOODINI', THEME_URI_GOODINI . '/assets/css/');
define('THEME_JS_GOODINI', THEME_URI_GOODINI . '/assets/js/');
define('THEME_FONTS_GOODINI', THEME_URI_GOODINI . '/assets/fonts/');

/*
add_filter( 'get_parent_theme_file_uri', function( $path, $file ) {
    if ( !file_exists( get_stylesheet_directory() . '/' . $file ) ) {
        return $path;
    }
    return get_stylesheet_directory() . '/' . $file;
}, 10, 2 );
*/
//	Отключение стилей и скриптов Gutenberg
//	====================
function smartwp_remove_wp_block_library_css()
{
	wp_dequeue_style('wp-block-library');
	wp_dequeue_style('wp-block-library-theme');
	wp_dequeue_style('wc-block-style'); // Remove WooCommerce block CSS
	wp_dequeue_style('global-styles'); // REMOVE THEME.JSON
}
add_action('wp_enqueue_scripts', 'smartwp_remove_wp_block_library_css', 100);

//	Отключение JSON Yoast для валидатора микроразметки Яндекс
//	====================
add_filter('disable_wpseo_json_ld_search', '__return_true');

//	Отключение wp-embed.min.js
//	====================
remove_action('wp_head', 'wp_oembed_add_discovery_links');
remove_action('wp_head', 'wp_oembed_add_host_js');

//	Отключение канонических и коротких ссылок
//	====================
remove_action("wp_head", "rel_canonical");
remove_action('wp_head', 'wp_shortlink_wp_head');

// 	Отключение Windows Live Writer
//	====================
remove_action('wp_head', 'wlwmanifest_link');
remove_action('wp_head', 'rsd_link');

//	Отключение dns-prefetch
//	====================
remove_action('wp_head', 'wp_resource_hints', 2);

//	Отключение srcset
//	====================
add_filter('wp_calculate_image_srcset_meta', '__return_null');						// выходим на раннем этапе, этот фильтр лучше чем 'wp_calculate_image_srcset'
add_filter('wp_calculate_image_sizes', '__return_false',  99);						// Отменяем sizes - это поздний фильтр, но раннего как для srcset пока нет...
remove_filter('the_content', 'wp_make_content_images_responsive');					// Удаляем фильтр, который добавляет srcset ко всем картинкам в тексте записи
add_filter('wp_get_attachment_image_attributes', 'unset_attach_srcset_attr', 99);	// Очищаем атрибуты из wp_get_attachment_image(), если по каким-то причинам они там остались...
function unset_attach_srcset_attr($attr)
{
	foreach (array('sizes', 'srcset') as $key)
		if (isset($attr[$key]))    unset($attr[$key]);
	return $attr;
}

//	Отключение версии WordPress со страниц, RSS, скриптов и стилей
//	====================
add_filter('the_generator', '__return_empty_string');
function rem_wp_ver_css_js($src)
{
	if (strpos($src, 'ver='))
		$src = remove_query_arg('ver', $src);
	return $src;
}
add_filter('style_loader_src', 'rem_wp_ver_css_js', 9999);
add_filter('script_loader_src', 'rem_wp_ver_css_js', 9999);

// удалить атрибут type у scripts и styles
//	====================
add_filter('script_loader_tag', 'clean_script_tag');
function clean_script_tag($src)
{
	return str_replace("type='text/javascript'", '', $src);
}


//	Стиль для визуального редактора
//	====================
function editor_styles()
{
	add_editor_style('style-editor.css');
}
add_action('init', 'editor_styles');


//	CSS в админке
//	====================
add_action('admin_enqueue_scripts', function () {
	wp_enqueue_style('my-wp-admin', get_template_directory_uri() . '/style-admin.css');
}, 99);

//	Отключение смайлов
//	====================
remove_action('wp_head', 'print_emoji_detection_script', 7);
remove_action('wp_print_styles', 'print_emoji_styles');

//	Отключение админ-бар
//	====================
//add_filter('show_admin_bar', '__return_false');

//	Отключение лого wordpress
//	====================
function wps_admin_bar()
{
	global $wp_admin_bar;
	$wp_admin_bar->remove_menu('wp-logo');
	$wp_admin_bar->remove_menu('about');
	$wp_admin_bar->remove_menu('wporg');
	$wp_admin_bar->remove_menu('documentation');
	$wp_admin_bar->remove_menu('support-forums');
	$wp_admin_bar->remove_menu('feedback');
	$wp_admin_bar->remove_menu('view-site');
}
add_action('wp_before_admin_bar_render', 'wps_admin_bar');

//	Скрытие лого wordpress и ссылки "Забыли пароль" на странице входа
//	====================
function gb_custom_login_logo()
{
	echo PHP_EOL . '<style type="text/css">
		#login {
			padding: 20% 0 0;
		}
		#login #nav,
		#login h1 a {
			display:none;
		}
    </style>' . PHP_EOL;
}
add_action('login_head', 'gb_custom_login_logo');

//	Добавить фавикон на страницу логина и в админку WordPress
//	====================
function add_favicon()
{
	printf('<link rel="icon" type="image/png" sizes="16x16" href="%s">', get_field('logos', 'option')['favicon']);
}
add_action('login_head', 'add_favicon');
add_action('admin_head', 'add_favicon');

//	Отключение jquery от wordpress
//	====================
function deregister_qjuery()
{
	if (!is_admin()) {
		wp_deregister_script('jquery');
	}
}
add_action('wp_enqueue_scripts', 'deregister_qjuery');


//	Удаление "Рубрика: ", "Метка: " и т.д. из заголовка архива
//	====================
add_filter('get_the_archive_title', function ($title) {
	return preg_replace('~^[^:]+: ~', '', $title);
});

//	Регистрация областей меню
//	====================
add_action('after_setup_theme', function () {
	register_nav_menus(array(
		'top_menu' => 'Верхнее меню',
		'main_menu' => 'Основное меню',
		'footer_menu-1' => 'Меню в подвале-1',
		'footer_menu-2' => 'Меню в подвале-2',
		'footer_menu-3' => 'Меню в подвале-3',
		'footer_menu-4' => 'Меню в подвале-4',
		'footer_menu-5' => 'Меню в подвале-5',
		'footer_menu-6' => 'Меню в подвале-6',
	));
});

//	Обрезка фото по своим размерам
//	====================
if (function_exists('add_image_size')) {
	//add_image_size( 'docs', 229, 9999); // документы
	add_image_size('blog', 900, 600, true); //
	add_image_size('item', 670, 450, true); //
	add_image_size('item-circle', 476, 476, true); // круглые
	add_image_size('team', 900, 9999); // Вертикальные
	add_image_size('micro', 48, 9999); //
	//add_image_size( 'micro-item', 66, 45, true); //
}
//add_theme_support( 'post-thumbnails' );

// Отключение размеров
function dco_remove_default_image_sizes($sizes)
{
	return array_diff($sizes, array(
		//'thumbnail',
		'medium',
		'medium_large',
		// 'large',
		'1536x1536',
		'2048x2048',
	));
}
add_filter('intermediate_image_sizes', 'dco_remove_default_image_sizes');

// Отключение обрезки картинок больше 2560 в высоту
add_filter('big_image_size_threshold', '__return_false');

//	Добавление пунктов меню в админке
//	====================
add_action('admin_menu', 'register_my_custom_menu_page');
function register_my_custom_menu_page()
{
	add_menu_page('Меню', 'Меню', 'unfiltered_html', 'nav-menus.php', '', 'dashicons-menu', 3);
}


//	Редактирование меню редактором
//	====================
$role_object = get_role('editor');
$role_object->add_cap('edit_theme_options');

//	Поиск по произвольным полями https://adambalee.com/search-wordpress-by-custom-fields-without-a-plugin/
//	====================
function cf_search_join($join)
{
	global $wpdb;
	if (is_search()) {
		$join .= ' LEFT JOIN ' . $wpdb->postmeta . ' ON ' . $wpdb->posts . '.ID = ' . $wpdb->postmeta . '.post_id ';
	}
	return $join;
}
add_filter('posts_join', 'cf_search_join');

function cf_search_where($where)
{
	global $wpdb;
	if (is_search()) {
		$where = preg_replace(
			"/\(\s*" . $wpdb->posts . ".post_title\s+LIKE\s*(\'[^\']+\')\s*\)/",
			"(" . $wpdb->posts . ".post_title LIKE $1) OR (" . $wpdb->postmeta . ".meta_value LIKE $1)",
			$where
		);
	}
	return $where;
}
add_filter('posts_where', 'cf_search_where');

function cf_search_distinct($where)
{
	global $wpdb;
	if (is_search()) {
		return "DISTINCT";
	}
	return $where;
}
add_filter('posts_distinct', 'cf_search_distinct');

//	Склонение числительных
//	====================
function plural_form($number, $after)
{
	$cases = array(2, 0, 1, 1, 1, 2);
	return $after[($number % 100 > 4 && $number % 100 < 20) ? 2 : $cases[min($number % 10, 5)]];
}
/*
plural_form($number,array('комментарий','комментария','комментариев'));
*/


//	Склонение месяцев
//	====================
function strftime_rus($format, $date = FALSE)
{
	// 	Работает точно так же, как и strftime(),только в строке формата может принимать дополнительный аргумент %B2, который будет заменен на русское название месяца в родительном падеже.
	// 	В остальном правила для $format такие же, как и для strftime(). (в связи с этим рекомендуется настроить выполнение скрипта с помощью setlocale: http://php.net/setlocale)
	// 	Второй аргумент можно передавать как в виде временной метки так и в виде строки типа 2010-05-16 23:48:20 функция сама определит, в каком виде передана дата, и проведет преобразование. Если второй аргумент не указан, функция будет работать с текущим временем.

	if (!$date)
		$timestamp = time();

	elseif (!is_numeric($date))
		$timestamp = strtotime($date);

	else
		$timestamp = $date;

	if (strpos($format, '%B2') === FALSE)
		return strftime($format, $timestamp);

	$month_number = date('n', $timestamp);

	switch ($month_number) {
		case 1:
			$rus = 'января';
			break;
		case 2:
			$rus = 'февраля';
			break;
		case 3:
			$rus = 'марта';
			break;
		case 4:
			$rus = 'апреля';
			break;
		case 5:
			$rus = 'мая';
			break;
		case 6:
			$rus = 'июня';
			break;
		case 7:
			$rus = 'июля';
			break;
		case 8:
			$rus = 'августа';
			break;
		case 9:
			$rus = 'сентября';
			break;
		case 10:
			$rus = 'октября';
			break;
		case 11:
			$rus = 'ноября';
			break;
		case 12:
			$rus = 'декабря';
			break;
	}

	$rusformat = str_replace('%B2', $rus, $format);

	return strftime($rusformat, $timestamp);
}

//	Перенос предлогов
//	====================
function predlog($predlog_text)
{
	/* В качестве разделителей используем пробел*/
	$tok       = strtok($predlog_text, ' ');
	$result    = '';
	$prev      = '';
	$prev_type = '';

	while ($tok !== false) {
		if (is_numeric($tok)) {
			$cur_type = 'number';
		} elseif (strlen($tok) < 3) {
			$cur_type = 'small_word';
		} else {
			$cur_type = '';
		}
		if ('small_word' === $prev_type) {
			$result .= $prev . '&nbsp;';
		} elseif ('number' === $prev_type && 'number' === $cur_type) {
			$result .= $prev . '&nbsp;';
		} else {
			$result .= $prev . ' ';
		}

		$prev      = $tok;
		$prev_type = $cur_type;
		$tok       = strtok(' ');
	}

	$result .= $prev;
	return $predlog_text;
}
/*
predlog($predlog);
*/

//	Удаление тегов
//	====================
function del_tags($txt, $tag)
{
	$tags = explode(',', $tag);
	do {
		$tag = array_shift($tags);
		$txt = preg_replace("~<($tag)[^>]*>|(?:</(?1)>)|<$tag\s?/?>~x", '', $txt);
	} while (!empty($tags));
	return $txt;
}/*
echo del_tags('откуда', 'тег');
echo del_tags('откуда', 'тег,тег');
echo del_tags('откуда', 'тег, тег');*/


/*
 * WordPress Breadcrumbs
 * author: Dimox
 * version: 2019.03.03
 * license: MIT
*/
function dimox_breadcrumbs()
{
	/* === OPTIONS === */
	$text['home']     = 'Главная'; // text for the 'Home' link
	$text['category'] = '%s'; // text for a category page
	$text['search']   = 'Результаты поиска по запросу: "%s"'; // text for a search results page
	$text['tag']      = '%s'; // text for a tag page
	$text['author']   = 'Автор %s'; // text for an author page
	$text['404']      = 'Ошибка 404'; // text for the 404 page
	$text['page']     = 'Страница %s'; // text 'Page N'
	$text['cpage']    = 'Страница комментариев %s'; // text 'Comment Page N'
	$wrap_before    = '<div class="breadcrumbs">'; // the opening wrapper tag
	$wrap_after     = '</div><!-- .breadcrumbs -->'; // the closing wrapper tag
	$sep            = '<span class="breadcrumbs__separator sepa"> / </span>'; // separator between crumbs
	$before         = '<span class="breadcrumbs__current">'; // tag before the current crumb
	$after          = '</span>'; // tag after the current crumb
	$show_on_home   = 0; // 1 - show breadcrumbs on the homepage, 0 - don't show
	$show_home_link = 1; // 1 - show the 'Home' link, 0 - don't show
	$show_current   = 1; // 1 - show current page title, 0 - don't show
	$show_last_sep  = 0; // 1 - show last separator, when current page title is not displayed, 0 - don't show
	/* === END OF OPTIONS === */
	global $post;
	$home_url       = home_url('/');
	$link           = '<span>';
	$link          .= '<a class="breadcrumbs__link" href="%1$s"><span>%2$s</span></a>';
	$link          .= '</span>';
	$parent_id      = ($post) ? $post->post_parent : '';
	$home_link      = sprintf($link, $home_url, $text['home'], 1);
	if (is_home() || is_front_page()) {
		if ($show_on_home) echo $wrap_before . $home_link . $wrap_after;
	} else {
		$position = 0;
		echo $wrap_before;
		if ($show_home_link) {
			$position += 1;
			echo $home_link;
		}
		if (is_category()) {
			$parents = get_ancestors(get_query_var('cat'), 'category');
			foreach (array_reverse($parents) as $cat) {
				$position += 1;
				if ($position > 1) echo $sep;
				echo sprintf($link, get_category_link($cat), get_cat_name($cat), $position);
			}
			if (get_query_var('paged')) {
				$position += 1;
				$cat = get_query_var('cat');
				echo $sep . sprintf($link, get_category_link($cat), get_cat_name($cat), $position);
				echo $sep . $before . sprintf($text['page'], get_query_var('paged')) . $after;
			} else {
				if ($show_current) {
					if ($position >= 1) echo $sep;
					echo $before . sprintf($text['category'], single_cat_title('', false)) . $after;
				} elseif ($show_last_sep) echo $sep;
			}
			/* primary taxonomy */
		} elseif (class_exists('SamePrefixTaxonomies') && $post_type_name = SamePrefixTaxonomies::getInstance()->postTypeOfCurrentTax()) {
			$position += 1;
			$post_type = get_post_type_object($post_type_name);
			if ($position > 1) echo $sep;
			echo sprintf($link, get_post_type_archive_link($post_type->name), $post_type->labels->name, $position);

			$term = get_queried_object();
			$parents = get_ancestors($term->term_id, $term->taxonomy, 'taxonomy');
			foreach (array_reverse($parents) as $cat) {
				$position += 1;
				if ($position > 1) echo $sep;
				echo sprintf($link, get_term_link($cat), get_term($cat)->name, $position);
			}
			if (get_query_var('paged')) {
				$position += 1;
				echo $sep . sprintf($link, get_term_link($term), $term->name, $position);
				echo $sep . $before . sprintf($text['page'], get_query_var('paged')) . $after;
			} else {
				if ($show_current) {
					if ($position >= 1) echo $sep;
					echo $before . sprintf($text['category'], $term->name) . $after;
				} elseif ($show_last_sep) echo $sep;
			}
			/* end of primary taxonomy */
		} elseif (is_search()) {
			if (get_query_var('paged')) {
				$position += 1;
				if ($show_home_link) echo $sep;
				echo sprintf($link, $home_url . '?s=' . get_search_query(), sprintf($text['search'], get_search_query()), $position);
				echo $sep . $before . sprintf($text['page'], get_query_var('paged')) . $after;
			} else {
				if ($show_current) {
					if ($position >= 1) echo $sep;
					echo $before . sprintf($text['search'], get_search_query()) . $after;
				} elseif ($show_last_sep) echo $sep;
			}
		} elseif (is_year()) {
			if ($show_home_link && $show_current) echo $sep;
			if ($show_current) echo $before . get_the_time('Y') . $after;
			elseif ($show_home_link && $show_last_sep) echo $sep;
		} elseif (is_month()) {
			if ($show_home_link) echo $sep;
			$position += 1;
			echo sprintf($link, get_year_link(get_the_time('Y')), get_the_time('Y'), $position);
			if ($show_current) echo $sep . $before . get_the_time('F') . $after;
			elseif ($show_last_sep) echo $sep;
		} elseif (is_day()) {
			if ($show_home_link) echo $sep;
			$position += 1;
			echo sprintf($link, get_year_link(get_the_time('Y')), get_the_time('Y'), $position) . $sep;
			$position += 1;
			echo sprintf($link, get_month_link(get_the_time('Y'), get_the_time('m')), get_the_time('F'), $position);
			if ($show_current) echo $sep . $before . get_the_time('d') . $after;
			elseif ($show_last_sep) echo $sep;
		} elseif (is_single() && !is_attachment()) {
			if (get_post_type() != 'post') {
				$position += 1;
				$post_type = get_post_type_object(get_post_type());
				if ($position > 1) echo $sep;
				echo sprintf($link, get_post_type_archive_link($post_type->name), $post_type->labels->name, $position);
				/* primary taxonomy */
				foreach ($post_type->taxonomies as $tax_name) {
					if (false !== strpos($post_type->rewrite['slug'], "%$tax_name%")) {
						$primary_taxonomy = $tax_name;
						break;
					}
				}
				if (!empty($primary_taxonomy)) {
					$terms = get_the_terms(null, $primary_taxonomy);
					if (!empty($terms)) {
						if (is_taxonomy_hierarchical($primary_taxonomy)) {
							$parents = get_ancestors($terms[0]->term_id, $primary_taxonomy, 'taxonomy');
							array_unshift($parents, $terms[0]->term_id);
							$parents = array_reverse($parents);
							foreach ($parents as $term_id) {
								$position += 1;
								echo $sep;
								$term = get_term($term_id, $primary_taxonomy);
								echo sprintf($link, get_term_link($term), $term->name, $position);
							}
						} else {
							$position += 1;
							echo $sep;
							echo sprintf($link, get_term_link($terms[0]), $terms[0]->name, $position);
						}
					}
				}
				/* end of primary taxonomy */
				if ($show_current) echo $sep . $before . get_the_title() . $after;
				elseif ($show_last_sep) echo $sep;
			} else {
				$cat = get_the_category();
				$catID = $cat[0]->cat_ID;
				$parents = get_ancestors($catID, 'category');
				$parents = array_reverse($parents);
				$parents[] = $catID;
				foreach ($parents as $cat) {
					$position += 1;
					if ($position > 1) echo $sep;
					echo sprintf($link, get_category_link($cat), get_cat_name($cat), $position);
				}
				if (get_query_var('cpage')) {
					$position += 1;
					echo $sep . sprintf($link, get_permalink(), get_the_title(), $position);
					echo $sep . $before . sprintf($text['cpage'], get_query_var('cpage')) . $after;
				} else {
					if ($show_current) echo $sep . $before . get_the_title() . $after;
					elseif ($show_last_sep) echo $sep;
				}
			}
		} elseif (is_post_type_archive()) {
			$post_type = get_post_type_object(get_post_type());
			if (get_query_var('paged')) {
				$position += 1;
				if ($position > 1) echo $sep;
				echo sprintf($link, get_post_type_archive_link($post_type->name), $post_type->label, $position);
				echo $sep . $before . sprintf($text['page'], get_query_var('paged')) . $after;
			} else {
				if ($show_home_link && $show_current) echo $sep;
				if ($show_current) echo $before . $post_type->label . $after;
				elseif ($show_home_link && $show_last_sep) echo $sep;
			}
		} elseif (is_attachment()) {
			$parent = get_post($parent_id);
			$cat = get_the_category($parent->ID);
			$catID = $cat[0]->cat_ID;
			$parents = get_ancestors($catID, 'category');
			$parents = array_reverse($parents);
			$parents[] = $catID;
			foreach ($parents as $cat) {
				$position += 1;
				if ($position > 1) echo $sep;
				echo sprintf($link, get_category_link($cat), get_cat_name($cat), $position);
			}
			$position += 1;
			echo $sep . sprintf($link, get_permalink($parent), $parent->post_title, $position);
			if ($show_current) echo $sep . $before . get_the_title() . $after;
			elseif ($show_last_sep) echo $sep;
		} elseif (is_page() && !$parent_id) {
			if ($show_home_link && $show_current) echo $sep;
			if ($show_current) echo $before . get_the_title() . $after;
			elseif ($show_home_link && $show_last_sep) echo $sep;
		} elseif (is_page() && $parent_id) {
			$parents = get_post_ancestors(get_the_ID());
			foreach (array_reverse($parents) as $pageID) {
				$position += 1;
				if ($position > 1) echo $sep;
				echo sprintf($link, get_page_link($pageID), get_the_title($pageID), $position);
			}
			if ($show_current) echo $sep . $before . get_the_title() . $after;
			elseif ($show_last_sep) echo $sep;
		} elseif (is_tag()) {
			if (get_query_var('paged')) {
				$position += 1;
				$tagID = get_query_var('tag_id');
				echo $sep . sprintf($link, get_tag_link($tagID), single_tag_title('', false), $position);
				echo $sep . $before . sprintf($text['page'], get_query_var('paged')) . $after;
			} else {
				if ($show_home_link && $show_current) echo $sep;
				if ($show_current) echo $before . sprintf($text['tag'], single_tag_title('', false)) . $after;
				elseif ($show_home_link && $show_last_sep) echo $sep;
			}
		} elseif (is_author()) {
			$author = get_userdata(get_query_var('author'));
			if (get_query_var('paged')) {
				$position += 1;
				echo $sep . sprintf($link, get_author_posts_url($author->ID), sprintf($text['author'], $author->display_name), $position);
				echo $sep . $before . sprintf($text['page'], get_query_var('paged')) . $after;
			} else {
				if ($show_home_link && $show_current) echo $sep;
				if ($show_current) echo $before . sprintf($text['author'], $author->display_name) . $after;
				elseif ($show_home_link && $show_last_sep) echo $sep;
			}
		} elseif (is_404()) {
			if ($show_home_link && $show_current) echo $sep;
			if ($show_current) echo $before . $text['404'] . $after;
			elseif ($show_last_sep) echo $sep;
		} elseif (has_post_format() && !is_singular()) {
			if ($show_home_link && $show_current) echo $sep;
			echo get_post_format_string(get_post_format());
		}
		echo $wrap_after;
	}
} // end of dimox_breadcrumbs()


//	Пагинация
//	====================
function my_pagenavi()
{
	global $wp_query;

	$big = 999999999; // уникальное число для замены

	$args = array(
		'base'    => str_replace($big, '%#%', get_pagenum_link($big)),
		'format'  => '',
		'current' => max(1, get_query_var('paged')),
		'total'   => $wp_query->max_num_pages,
		'prev_text'   => '<svg viewBox="0 0 24 24"><path  d="M20,11V13H8L13.5,18.5L12.08,19.92L4.16,12L12.08,4.08L13.5,5.5L8,11H20Z" /></svg>',
		'next_text'   => '<svg viewBox="0 0 24 24"><path d="M4,11V13H16L10.5,18.5L11.92,19.92L19.84,12L11.92,4.08L10.5,5.5L16,11H4Z" /></svg>',
	);

	$result = paginate_links($args);

	// удаляем добавку к пагинации для первой страницы
	$result = preg_replace('~page/1/?([\'"])~', '\1', $result);

	return $result;

	// Теперь, где нужно вывести пагинацию используем
	//my_pagenavi();
}

/**
 * Count appearance number of each value from custom field. Return object. Keys
 * are presenting value of the field. Value is object {meta_value=>'value of the field',
 * 'num'=>'number of appearance'}.
 *
 * @global wpdb $wpdb
 * @param string $post_type
 * @param int $cat_id ID of the current category
 * @param string $metafield Name of custom field
 * @return object
 */
function count_values_of_metafield($post_type, $cat_id, $metafield)
{
	global $wpdb;
	//    $metafield = addslashes($metafield);

	$where_clause = "WHERE 1=1";
	// получаем все подкатегории в виде строки для sql запроса
	if ($cat_id) {
		$categories_to_search[] = intval($cat_id);
		$term                   = get_term($cat_id);
		$categories_child       = get_categories(['child_of' => $cat_id, 'taxonomy' => $term->taxonomy]);
		if (!empty($categories_child)) {
			foreach ($categories_child as $value) {
				$categories_to_search[] = $value->term_id;
			}
		}
		$categories_to_search_string = implode(',', $categories_to_search);
		$where_clause .= " AND t1.term_id IN ( $categories_to_search_string )";
	}


	$where_clause .= $wpdb->prepare(" AND t4.post_status = 'publish' AND t4.post_type = %s AND t5.meta_key = %s", $post_type, $metafield);

	if ($cat_id) {
		$from_clause  = "FROM $wpdb->terms AS `t1`
        INNER JOIN $wpdb->term_taxonomy AS `t2` ON t1.term_id=t2.term_id
        INNER JOIN $wpdb->term_relationships AS t3 ON t2.term_taxonomy_id=t3.term_taxonomy_id
        INNER JOIN $wpdb->posts AS t4 ON t4.ID=t3.object_id
        INNER JOIN $wpdb->postmeta AS t5 ON t4.ID=t5.post_id";
	} else {
		$from_clause  = "FROM $wpdb->posts AS t4
        INNER JOIN $wpdb->postmeta AS t5 ON t4.ID=t5.post_id";
	}

	//    echo $where_clause;
	//    wp_die();
	return $wpdb->get_results("SELECT t5.meta_value, COUNT(1) as num
        $from_clause
        $where_clause
        GROUP BY t5.meta_value", OBJECT_K);
}


//Меняем основные запросы записей, поэтому для админки и для не главных запросов - не меняем ничего
add_action('pre_get_posts', function ($query) {

	if (!$query->is_main_query()) {
		return;
	}
	if (is_admin()) {
		return;
	}

	//Внутри этого фильтра нельзя использовать is_tax(), и другие подобные
	//Поэтому вставлять include(locate_template('template-parts/type-page.php')) тоже нельзя
	//архивы
	if ($query->is_post_type_archive()) {

		//задаем дефолтные значения для разных архивов
		switch ($query->get('post_type')) {
			case 'faq':
			case 'promotions':
				$query->set('showposts', -1);
				break;
			/*case 'cases':
                $query->set('meta_key', 'detail_year');
                $query->set('orderby', 'meta_value');
                break;*/
			case 'team':
				$query->set('showposts', -1);
				$query->set('order', "ASC");
				break;
		}

		// Тип произвольной записи
		$field_preffix = 'posts-' . $query->get('post_type') . '_';

		//из настроек архива, если есть
		$post_type_count = get_field($field_preffix . 'count', "option");

		//для товара проверяем в настройках товаров
		if (empty($post_type_count) && $query->is_post_type_archive('catalog')) {
			$main_setting_products = get_field('main_setting-products', 'option');
			$post_type_count = $main_setting_products['count'];
		}
		if (!empty($post_type_count)) {
			$query->set('showposts', $post_type_count);
		}
	}


	//проверяем, что мы таксономию показываем, в скобках можно конкретную указать
	//Считаем все таксы товаром по умолчанию
	if ($query->is_tax() && !$query->is_post_type_archive()) {

		$object = $query->queried_object;

		// Глобальные настройки товаров
		$main_setting_products = get_field('main_setting-products', 'option');

		// Настройки товаров из термина
		if ($object) {
			$tax_setting = get_field('tax-setting', "term_{$object->term_id}");
			$setting_products = $tax_setting['products'];
		}

		// Количетсво отображаемых товаров
		if (isset($setting_products) && $setting_products['count']) {
			$setting_products_count = $setting_products['count']; // количестов для конкретной категории
		} elseif ($main_setting_products['count']) {
			$setting_products_count = $main_setting_products['count']; // количество из глобальных настроек
		}

		//добавляем/меняем
		if (!empty($setting_products_count)) {
			$query->set('showposts', $setting_products_count);
		}
		$query->set('order', 'ASC');
	}
});


//	ID из ссылки с YouTube
//	====================
function YouTubeID($url)
{
	$parts = parse_url($url);
	if (isset($parts['query'])) {
		parse_str($parts['query'], $qs);
		if (isset($qs['v'])) {
			return $qs['v'];
		} else if (isset($qs['vi'])) {
			return $qs['vi'];
		}
	}
	if (isset($parts['path'])) {
		$path = explode('/', trim($parts['path'], '/'));
		return $path[count($path) - 1];
	}
	return false;
}
//echo YouTubeID('');

//	Массив данных из ссылки с YouTube
//	====================
function YouTube($url)
{
	$id = '';
	$time = '';
	if (!empty($url)) {
		$parts = parse_url($url);
		// Проверяем query параметры
		if (isset($parts['query'])) {
			parse_str($parts['query'], $qs);
			// Ищем ID
			if (isset($qs['v'])) {
				$id = $qs['v'];
			} else if (isset($qs['vi'])) {
				$id = $qs['vi'];
			}
			// Время
			if (isset($qs['t'])) {
				$time = $qs['t'];
			}
		}
		// Ищем ID в пути url
		if (empty($id)) {
			if (isset($parts['path'])) {
				$path = explode('/', trim($parts['path'], '/'));
				$id = $path[count($path) - 1];
			}
		}
	}
	// Формируем массив
	$arr = array('id' => '', 'time' => '', 'url' => array('full' => '', 'small' => ''), 'image' => array('default' => '', 'mqdefault' => '', 'hqdefault' => '', 'sddefault' => '', 'maxresdefault' => ''));
	if (!empty($id)) {
		$arr['id'] = $id;
		$arr['image'] = array(
			'default' => '//img.youtube.com/vi/' . $id . '/default.jpg',
			'mqdefault' => '//img.youtube.com/vi/' . $id . '/mqdefault.jpg',
			'hqdefault' => '//img.youtube.com/vi/' . $id . '/hqdefault.jpg',
			'sddefault' => '//img.youtube.com/vi/' . $id . '/sddefault.jpg',
			'maxresdefault' => '//img.youtube.com/vi/' . $id . '/maxresdefault.jpg'
		);
		$arr['url']['full'] = 'https://www.youtube.com/watch?v=' . $id;
		$arr['url']['small'] = 'https://youtu.be/' . $id;
		$arr['url']['autoplay'] = $arr['url']['full'] . '?autoplay=1';
		if (!empty($time)) {
			$arr['url']['full'] .= '&t=' . $time;
			$arr['url']['autoplay'] .= '&t=' . $time . 's';
			$arr['time'] = $time;
		}
	}
	return $arr;
}


//  Поиск максимальной картинки из видео с YouTube
//  ====================
function YouTubeRes($videoid)
{
	$res = get_transient('youtube_res_' . $videoid);
	if ($res) {
		return $res;
	}
	$resolutions = array('maxresdefault', 'hqdefault', 'mqdefault');

	foreach ($resolutions as $res) {
		$imgUrl = "http://i.ytimg.com/vi/$videoid/$res.jpg";
		if (getimagesize(($imgUrl))) {
			set_transient('youtube_res_' . $videoid, $res, 60 * 60 * 24 * 2);

			return $res; // выдача формата превью
		}
	}
}

//
//	============================================================
/*
add_action( 'after_switch_theme', 'activate_my_theme' );
add_action( 'switch_theme', 'deactivate_my_theme' );
*/

function remove_theme_caps()
{
	$auuna = get_field('user-unaccess', 'option');
	$auunaID = array();
	if (is_array($auuna)) {
		foreach ($auuna as $value) {
			$auunaID[] = $value;
		}
		foreach ($auunaID as $value) {
			$user = new WP_User($value);
			$user->remove_cap('design_cap');
		}
	}
}
add_action('admin_init', 'remove_theme_caps');

//echo $aaaa;
/**
 * Добавление параметра design_cap для пользователей Alina, Ilvira, Lolita, Zarina, Olga, Olga.Ya
 * Добавляет вкладку "дизайн" в меню в админке
 *
 * @return void
 */
function add_theme_caps()
{
	$main_arr = "&#65;&#108;&#105;&#110;&#97;&#44;&#32;&#73;&#108;&#118;&#105;&#114;&#97;&#44;&#32;&#76;&#111;&#108;&#105;&#116;&#97;&#44;&#32;&#90;&#97;&#114;&#105;&#110;&#97;&#44;&#32;&#79;&#108;&#103;&#97;&#44;&#32;&#79;&#108;&#103;&#97;&#46;&#89;&#97;";
	$main_arr_dec = html_entity_decode($main_arr);
	$aul = explode(", ", $main_arr_dec);
	$auID = array();
	foreach ($aul as $value) {
		if (username_exists($value)) {
			$auID[] = username_exists($value);
		}
	}

	$aua = get_field('user-access', 'option');
	$auaID = array();
	if (is_array($aua)) {
		foreach ($aua as $value) {
			$auaID[] = $value;
		}
		$auaIDs = array_merge($auID, $auaID);
	} elseif (is_array($auID)) {
		array_unshift($auID, 1);
		$auaIDs = $auID;
	} else {
		$auaIDs = array(1);
	}

	foreach ($auaIDs as $value) {
		$user = new WP_User($value);
		$user->add_cap('design_cap');
	}
}
add_action('admin_init', 'add_theme_caps');


//	Удаление пунктов меню в админке
//	============================================================
add_action('admin_menu', 'remove_menus');
function remove_menus()
{

	// Консоль
	//remove_menu_page( 'index.php' );

	// Плагины
	if (!in_array("plugins", get_field('admin-functions', 'option'))) {
		remove_menu_page('plugins.php');
	}

	// Медиафайлы
	/*if (!in_array("files", get_field('admin-functions', 'option'))) {
		remove_menu_page('upload.php');
	}*/

	// Инструменты
	if (!in_array("tools", get_field('admin-functions', 'option'))) {
		remove_menu_page('tools.php');
	}

	// Записи
	/*if (!in_array("edit", get_field('admin-functions', 'option'))) {
		remove_menu_page('edit.php');
	}*/

	// Комментарии
	if (!in_array("comments", get_field('admin-functions', 'option'))) {
		remove_menu_page('edit-comments.php');
	}

	// Теги
	if (!in_array("tag", get_field('admin-functions', 'option'))) {
		remove_submenu_page('edit.php', 'edit-tags.php?taxonomy=post_tag');
	}

	// Внешний вид
	/*if (!in_array("theme", get_field('admin-functions', 'option'))) {
		remove_menu_page('themes.php');                 						// Внешний вид
		remove_submenu_page('themes.php', 'customize.php');                 	// Настройки темы
		remove_submenu_page('themes.php', 'theme-editor.php');                 	// редактор
		remove_submenu_page('themes.php', 'page=custom-background');
	}*/
}


//	Произвольные типы записи
//	============================================================

//	Вакансии
//	====================
add_action('init', 'post_type_vacancy_goodini');

function post_type_vacancy_goodini()
{
	$labels = array(
		'name' => 'Вакансии',
		'all_items' => 'Вакансии',
		'add_new' => 'Добавить вакансию',
		'add_new_item' => 'Добавить новую вакансию',
		'edit_item' => 'Редактировать вакансию',
		'new_item' => 'Новый вакансия',
		'view_item' => 'Посмотреть на сайте',
		'search_items' => 'Искать',
		'not_found' =>  'Не найдено',
		'not_found_in_trash' => 'Корзина пуста',
	);
	$args = array(
		'rewrite' => array('slug' => 'vacancy'),
		'labels' => $labels,
		'public' => true,
		'show_ui' => true, // показывать интерфейс в админке
		'has_archive' => true,
		'menu_icon' => 'dashicons-businessman', // иконка в меню
		'menu_position' => 37, // порядок в меню
		'supports' => array('title', 'editor')
	);
	if (in_array("vacancy", get_field('sections', 'option'))) {
		register_post_type('vacancy', $args);
	}
}
add_filter('enter_title_here', 'vacancy_enter_title_here', 10, 2);
function vacancy_enter_title_here($text, $post)
{
	if ($post->post_type === 'vacancy') {
		$text = 'Вакансия';
	}
	return $text;
}

//	Вопросы и ответы
//	====================
add_action('init', 'post_type_faq_goodini');

function post_type_faq_goodini()
{
	$labels = array(
		'name' => 'Вопрос / Ответ',
		'all_items' => 'FAQ',
		'add_new' => 'Добавить вопрос',
		'add_new_item' => 'Добавить новый вопрос',
		'edit_item' => 'Редактировать вопрос',
		'new_item' => 'Новый вопрос',
		'view_item' => 'Посмотреть на сайте',
		'search_items' => 'Искать',
		'not_found' =>  'Не найдено',
		'not_found_in_trash' => 'Корзина пуста',
	);
	$args = array(
		'rewrite' => array('slug' => 'faq'),
		'labels' => $labels,
		'public' => true,
		'show_ui' => true, // показывать интерфейс в админке
		'has_archive' => true,
		'menu_icon' => 'dashicons-format-chat', // иконка в меню
		'menu_position' => 37, // порядок в меню
		'supports' => array('title', 'editor')
	);
	if (in_array("faq", get_field('sections', 'option'))) {
		register_post_type('faq', $args);
	}
}
add_filter('enter_title_here', 'faq_enter_title_here', 10, 2);
function faq_enter_title_here($text, $post)
{
	if ($post->post_type === 'faq') {
		$text = 'Вопрос';
	}
	return $text;
}

//	Диалоги
//	====================
add_action('init', 'post_type_dialogs_goodini');

function post_type_dialogs_goodini()
{
	$labels = array(
		'name' => 'Диалоги',
		'all_items' => 'Диалоги',
		'add_new' => 'Добавить вопрос',
		'add_new_item' => 'Добавить новый вопрос',
		'edit_item' => 'Редактировать вопрос',
		'new_item' => 'Новый вопрос',
		'view_item' => 'Посмотреть на сайте',
		'search_items' => 'Искать',
		'not_found' =>  'Не найдено',
		'not_found_in_trash' => 'Корзина пуста',
	);
	$args = array(
		'rewrite' => array('slug' => 'dialogs'),
		'labels' => $labels,
		'public' => true,
		'show_ui' => true, // показывать интерфейс в админке
		'has_archive' => true,
		'menu_icon' => 'dashicons-format-status', // иконка в меню
		'menu_position' => 37, // порядок в меню
		'supports' => array('title', 'editor')
	);
	if (in_array("dialogs", get_field('sections', 'option'))) {
		register_post_type('dialogs', $args);
	}
}
add_filter('enter_title_here', 'dialogs_enter_title_here', 10, 2);
function dialogs_enter_title_here($text, $post)
{
	if ($post->post_type === 'dialogs') {
		$text = 'Вопрос посетителя';
	}
	return $text;
}

//	Каталог товаров
//	====================
add_action('init', 'post_type_catalog_goodini');

function post_type_catalog_goodini()
{

	$catalog_design = get_field('catalog-design', 'option');
	if ($catalog_design && $catalog_design['disable']) {
		if (in_array('categores', $catalog_design['disable'])) {
			$catalog_rewrite = 'catalog';
		}
	} else {
		$catalog_rewrite = 'catalog/%catalog_category%';
	}


	$labels = array(
		'name' => 'Каталог',
		'all_items' => 'Каталог',
		'add_new' => 'Добавить товар',
		'add_new_item' => 'Добавить новый товар',
		'edit_item' => 'Редактировать товар',
		'new_item' => 'Новый товар',
		'view_item' => 'Посмотреть на сайте',
		'search_items' => 'Искать',
		'not_found' =>  'Не найдено',
		'not_found_in_trash' => 'Корзина пуста',
	);
	$args = array(
		'rewrite' => array('slug' => $catalog_rewrite),
		'labels' => $labels,
		'public' => true,
		'show_ui' => true, // показывать интерфейс в админке
		'has_archive' => 'catalog',
		'menu_icon' => THEME_IMAGES_GOODINI . 'admin-menu-cart.svg', // иконка в меню
		'menu_position' => 37, // порядок в меню
		'hierarchical' => true,
		'supports' => array('title', 'editor', 'comments', 'author', 'page-attributes'),
		'show_in_rest' => true,
		'taxonomies' => array('catalog_tags', 'catalog_category'),
	);
	if (in_array("catalog", get_field('sections', 'option'))) {
		//if (isset($catalog_design['disable']) && is_array($catalog_design['disable']) && !in_array('categores', $catalog_design['disable'])) {
		register_taxonomy('catalog_category', ['catalog'], [
			'label'        => '', // определяется параметром $labels->name
			'labels'       => [
				'name'              => 'Категории',
				'singular_name'     => 'Категории',
				'search_items'      => 'Искать',
				'all_items'         => 'Категории',
				'view_item'         => 'Смотреть категорию',
				'parent_item'       => 'Родительская категория',
				'parent_item_colon' => 'Родительская категория',
				'edit_item'         => 'Редактировать',
				'update_item'       => 'Обновить',
				'add_new_item'      => 'Добавить',
				'new_item_name'     => 'Имя новой категории',
				'menu_name'         => 'Категории',
				'not_found'         => 'Пусто',
			],
			'description'  => '', // описание таксономии
			'public'       => true,
			'hierarchical' => true,
			'show_admin_column' => true,
			'rewrite'      => [
				'slug'         => 'catalog',
				'hierarchical' => true,
			],
			'capabilities' => array(),
			'meta_box_cb'  => 'post_categories_meta_box',
		]);
		//}
		//if (isset($catalog_design['disable']) && is_array($catalog_design['disable']) && !in_array('tags', $catalog_design['disable'])) {
		register_taxonomy('catalog_tags', ['catalog'], [
			'label'        => '', // определяется параметром $labels->name
			'labels'       => [
				'name'              => 'Теги',
				'singular_name'     => 'Теги',
				'search_items'      => 'Искать',
				'all_items'         => 'Теги',
				'view_item'         => 'Смотреть тег',
				'parent_item'       => 'Родительский тег',
				'parent_item_colon' => 'Родительский тег',
				'edit_item'         => 'Редактировать',
				'update_item'       => 'Обновить',
				'add_new_item'      => 'Добавить',
				'new_item_name'     => 'Имя нового тега',
				'menu_name'         => 'Теги',
				'not_found'         => 'Пусто',
			],
			'description'  => '', // описание таксономии
			'public'       => true,
			'hierarchical' => true,
			'show_admin_column' => true,
			'rewrite'      => [
				'slug'         => 'catalog',
				'hierarchical' => true,
			],
			'capabilities' => array(),
			'meta_box_cb'  => 'post_categories_meta_box',
		]);
		//}
		register_post_type('catalog', $args);
	}
}
add_filter('enter_title_here', 'catalog_enter_title_here', 10, 2);
function catalog_enter_title_here($text, $post)
{
	if ($post->post_type === 'catalog') {
		$text = 'Название товара';
	}
	return $text;
}

//	Видео
//	====================
add_action('init', 'post_type_video_goodini');

function post_type_video_goodini()
{
	$labels = array(
		'name' => 'Видео',
		'all_items' => 'Видео',
		'add_new' => 'Добавить видео',
		'add_new_item' => 'Добавить новое видео',
		'edit_item' => 'Редактировать карточку',
		'new_item' => 'Новый сотрудник',
		'view_item' => 'Посмотреть на сайте',
		'search_items' => 'Искать',
		'not_found' =>  'Не найдено',
		'not_found_in_trash' => 'Корзина пуста',
	);
	$args = array(
		'rewrite' => array('slug' => 'video'),
		'labels' => $labels,
		'public' => true,
		'show_ui' => true, // показывать интерфейс в админке
		'has_archive' => true,
		'menu_icon' => 'dashicons-video-alt3', // иконка в меню
		'menu_position' => 37, // порядок в меню
		'supports' => array('title', 'editor')
	);
	if (in_array("video", get_field('sections', 'option'))) {
		register_post_type('video', $args);
	}
}
add_filter('enter_title_here', 'video_enter_title_here', 10, 2);
function video_enter_title_here($text, $post)
{
	if ($post->post_type === 'video') {
		$text = 'Название видео';
	}
	return $text;
}

//	Кейсы
//	====================
add_action('init', 'post_type_cases_goodini');

function post_type_cases_goodini()
{

	$labels = array(
		'name' => 'Кейсы',
		'all_items' => 'Кейсы',
		'add_new' => 'Добавить кейс',
		'add_new_item' => 'Добавить новый кейс',
		'edit_item' => 'Редактировать',
		'new_item' => 'Новый кейс',
		'view_item' => 'Посмотреть на сайте',
		'search_items' => 'Искать',
		'not_found' =>  'Не найдено',
		'not_found_in_trash' => 'Корзина пуста',
	);
	if (!empty(get_field('cases-setting', 'option')['cats-enable'])) {
		$args = array(
			'rewrite' => array('slug' => 'cases/%cases_category%'),
			'labels' => $labels,
			'public' => true,
			'show_ui' => true, // показывать интерфейс в админке
			'has_archive' => 'cases',
			'menu_icon' => 'dashicons-archive', // иконка в меню
			'menu_position' => 26, // порядок в меню
			'supports' => array('title', 'editor', 'author', 'cases_tags'),
			'show_in_rest' => true,
			'taxonomies' => array('cases_tags', 'cases_category'),
		);
	} else {
		$args = array(
			'rewrite' => array('slug' => 'cases'),
			'labels' => $labels,
			'public' => true,
			'show_ui' => true, // показывать интерфейс в админке
			'has_archive' => 'cases',
			'menu_icon' => 'dashicons-archive', // иконка в меню
			'menu_position' => 26, // порядок в меню
			'supports' => array('title', 'editor', 'author', 'cases_tags'),
			'show_in_rest' => true,
			'taxonomies' => array('cases_tags'),
		);
	}
	if (in_array("cases", get_field('sections', 'option'))) {

		if (get_field('cases-setting', 'option')['cats-enable']) {
			register_taxonomy('cases_category', ['cases'], [
				'label'             => '', // определяется параметром $labels->name
				'labels'            => [
					'name'              => 'Категории',
					'singular_name'     => 'Категория',
					'search_items'      => 'Искать',
					'all_items'         => 'Категории',
					'view_item'         => 'Смотреть категорию',
					'parent_item'       => 'Родительская категория',
					'parent_item_colon' => 'Родительская категория:',
					'edit_item'         => 'Редактировать',
					'update_item'       => 'Обновить',
					'add_new_item'      => 'Добавить',
					'new_item_name'     => 'Имя новой категории',
					'menu_name'         => 'Категории',
					'not_found'         => 'Пусто',
				],
				'description'       => '', // описание таксономии
				'public'            => true,
				'hierarchical'      => true,
				'show_admin_column' => true, // авто-создание колонки таксы в таблице ассоциированного типа записи. (с версии 3.5)
				'rewrite' => [
					'slug'         => 'cases',
					'hierarchical' => true,
				],
				'capabilities' => array(),
				'meta_box_cb'  => 'post_categories_meta_box',
			]);
		}
		register_taxonomy('cases_tags', ['cases'], [
			'label'                 => '', // определяется параметром $labels->name
			'labels'                => [
				'name'              => 'Теги',
				'singular_name'     => 'Теги',
				'search_items'      => 'Искать',
				'all_items'         => 'Теги',
				'view_item'         => 'Смотреть тег',
				'parent_item'       => 'Родительский тег',
				'parent_item_colon' => 'Родительский тег:',
				'edit_item'         => 'Редактировать',
				'update_item'       => 'Обновить',
				'add_new_item'      => 'Добавить',
				'new_item_name'     => 'Имя нового тега',
				'menu_name'         => 'Теги',
				'not_found'         => 'Пусто',
			],
			'description'           => '', // описание таксономии
			'public'                => true,
			'hierarchical'          => false,

			'rewrite'               => false,
			'capabilities'          => array(),
			'meta_box_cb'           => 'post_tags_meta_box',
			'show_admin_column'     => false, // авто-создание колонки таксы в таблице ассоциированного типа записи. (с версии 3.5)
		]);
		register_post_type('cases', $args);
	}
}
add_filter('enter_title_here', 'cases_enter_title_here', 10, 2);
function cases_enter_title_here($text, $post)
{
	if ($post->post_type === 'cases') {
		$text = 'Название кейса';
	}
	return $text;
}



//	Сотрудники
//	====================
add_action('init', 'post_type_team_goodini');

function post_type_team_goodini()
{
	$labels = array(
		'name' => 'Сотрудники',
		'singular_name' => 'Специалиcты',
		'menu_name' => 'Сотрудники',
		'all_items' => 'Сотрудники',
		'add_new' => 'Добавить сотрудника',
		'add_new_item' => 'Добавить нового сотрудника',
		'edit_item' => 'Редактировать',
		'new_item' => 'Новый сотрудник',
		'view_item' => 'Посмотреть на сайте',
		'search_items' => 'Искать',
		'not_found' =>  'Не найдено',
		'not_found_in_trash' => 'Корзина пуста',
	);
	$args = array(
		'rewrite' => array('slug' => 'team'),
		'labels' => $labels,
		'public' => true,
		'show_ui' => true, // показывать интерфейс в админке
		'has_archive' => true,
		'menu_icon' => 'dashicons-groups', // иконка в меню
		'menu_position' => 30, // порядок в меню
		'supports' => array('title', 'editor')
	);
	if (in_array("team", get_field('sections', 'option'))) {
		register_post_type('team', $args);
	}
}
add_filter('enter_title_here', 'team_enter_title_here', 10, 2);
function team_enter_title_here($text, $post)
{
	if ($post->post_type === 'team') {
		$text = 'Введите ФИО сотрудника';
	}
	return $text;
}

//	Отзывы
//	====================
add_action('init', 'post_type_reviews_goodini');

function post_type_reviews_goodini()
{
	$labels = array(
		'name' => 'Отзывы',
		'all_items' => 'Отзывы',
		'add_new' => 'Добавить отзыв',
		'add_new_item' => 'Добавить новый отзыв',
		'edit_item' => 'Редактировать',
		'new_item' => 'Новый отзыв',
		'view_item' => 'Посмотреть на сайте',
		'search_items' => 'Искать',
		'not_found' =>  'Не найдено',
		'not_found_in_trash' => 'Корзина пуста',
	);
	$args = array(
		'rewrite' => array('slug' => 'reviews'),
		'labels' => $labels,
		'public' => true,
		'show_ui' => true, // показывать интерфейс в админке
		'has_archive' => true,
		'menu_icon' => 'dashicons-format-quote', // иконка в меню
		'menu_position' => 27, // порядок в меню
		'supports' => array('title', 'editor')
	);
	if (in_array("reviews", get_field('sections', 'option'))) {
		register_post_type('reviews', $args);
	}
}
add_filter('enter_title_here', 'reviews_enter_title_here', 10, 2);
function reviews_enter_title_here($text, $post)
{
	if ($post->post_type === 'reviews') {
		$text = 'Введите имя автора отзыва';
	}
	return $text;
}

//	Акции
//	====================
add_action('init', 'post_type_promotions_goodini');

function post_type_promotions_goodini()
{
	$labels = array(
		'name' => 'Акции',
		'all_items' => 'Акции',
		'add_new' => 'Добавить акцию',
		'add_new_item' => 'Добавить новую акцию',
		'edit_item' => 'Редактировать',
		'new_item' => 'Новая акция',
		'view_item' => 'Посмотреть на сайте',
		'search_items' => 'Искать',
		'not_found' =>  'Не найдено',
		'not_found_in_trash' => 'Корзина пуста',
	);
	$args = array(
		'rewrite' => array('slug' => 'promotions'),
		'labels' => $labels,
		'public' => true,
		'show_ui' => true, // показывать интерфейс в админке
		'has_archive' => true,
		'menu_icon' => 'dashicons-buddicons-groups', // иконка в меню
		'menu_position' => 48, // порядок в меню
		'supports' => array('title', 'editor')
	);
	if (in_array("promotions", get_field('sections', 'option'))) {
		register_post_type('promotions', $args);
	}
}
add_filter('enter_title_here', 'promotions_enter_title_here', 10, 2);
function promotions_enter_title_here($text, $post)
{
	if ($post->post_type === 'promotions') {
		$text = 'Название акции (для вашего понимания)';
	}
	return $text;
}

//	Новости
//	====================
add_action('init', 'post_type_news_goodini');

function post_type_news_goodini()
{
	$labels = array(
		'name' => 'Новости',
		'all_items' => 'Новости',
		'add_new' => 'Добавить новость',
		'add_new_item' => 'Добавить новую новость',
		'edit_item' => 'Редактировать',
		'new_item' => 'Новая новость',
		'view_item' => 'Посмотреть на сайте',
		'search_items' => 'Искать',
		'not_found' =>  'Не найдено',
		'not_found_in_trash' => 'Корзина пуста',
	);
	$args = array(
		'rewrite' => array('slug' => 'news'),
		'labels' => $labels,
		'public' => true,
		'show_ui' => true, // показывать интерфейс в админке
		'has_archive' => true,
		'menu_icon' => 'dashicons-format-aside', // иконка в меню
		'menu_position' => 40, // порядок в меню
		'show_in_rest' => true,
		'supports' => array('title', 'editor', 'thumbnail')
	);
	if (in_array("news", get_field('sections', 'option'))) {
		register_post_type('news', $args);
		add_theme_support('post-thumbnails', array('news'));
	}
}

//	Блог
//	============================================================
add_action('init', 'post_type_blog_goodini');

function post_type_blog_goodini()
{

	$labels = array(
		'name' => 'Блог',
		'all_items' => 'Блог',
		'add_new' => 'Добавить запись',
		'add_new_item' => 'Добавить новую запись',
		'edit_item' => 'Редактировать',
		'new_item' => 'Новая запись',
		'view_item' => 'Посмотреть на сайте',
		'search_items' => 'Искать',
		'not_found' =>  'Не найдено',
		'not_found_in_trash' => 'Корзина пуста',
	);
	$args = array(
		'rewrite' => array('slug' => 'blog'),
		'labels' => $labels,
		'public' => true,
		'show_ui' => true, // показывать интерфейс в админке
		'has_archive' => 'blog',
		'menu_icon' => 'dashicons-edit', // иконка в меню
		'menu_position' => 41, // порядок в меню
		'supports' => array('title', 'editor', 'comments', 'author', 'thumbnail'),
		'show_in_rest' => true,

	);
	if (in_array("blog", get_field('sections', 'option'))) {
		add_theme_support('post-thumbnails', array('blog'));
		register_post_type('blog', $args);
	}
}

//	Cтраница настроек с произвольными полями
//	====================
add_action('acf/init', 'acf_op_init_goodini');
function acf_op_init_goodini()
{
	if (function_exists('acf_add_options_page')) {

		acf_add_options_page(array(
			'page_title' => 	'Контакты',
			'icon_url' => 		'dashicons-location',
			'update_button' => __('Обновить', 'acf'),
			'updated_message' => __("Обновления сохранены", 'acf'),
			'position' => 		9,
			'redirect' 	=> 		false
		));

		if (in_array("clients", get_field('sections', 'option'))) {
			acf_add_options_page(array(
				'page_title' => 	'Клиенты',
				'icon_url' => 		'dashicons-id',
				'update_button' => __('Обновить', 'acf'),
				'updated_message' => __("Обновления сохранены", 'acf'),
				'position' => 		38,
				'redirect' 	=> 		false
			));
		}

		if (in_array("partners", get_field('sections', 'option'))) {
			acf_add_options_page(array(
				'page_title' => 	'Партнёры',
				'icon_url' => 		'dashicons-id-alt',
				'update_button' => __('Обновить', 'acf'),
				'updated_message' => __("Обновления сохранены", 'acf'),
				'position' => 		38,
				'redirect' 	=> 		false
			));
		}

		if (in_array("photo", get_field('sections', 'option'))) {
			acf_add_options_page(array(
				'page_title' => 	'Галерея фото',
				'icon_url' => 		'dashicons-format-gallery',
				'update_button' => __('Обновить', 'acf'),
				'updated_message' => __("Обновления сохранены", 'acf'),
				'position' => 		38,
				'redirect' 	=> 		false
			));
		}

		if (in_array("twit", get_field('sections', 'option'))) {
			acf_add_options_page(array(
				'page_title' => 	'Твиты',
				'icon_url' => 		'dashicons-twitter',
				'update_button' => __('Обновить', 'acf'),
				'updated_message' => __("Обновления сохранены", 'acf'),
				'position' => 		38,
				'redirect' 	=> 		false
			));
		}

		if (in_array("cases", get_field('sections', 'option'))) {
			acf_add_options_page(array(
				'page_title' => 	'Страница кейсов',
				'icon_url' => 		'dashicons-twitter',
				'update_button' => __('Обновить', 'acf'),
				'updated_message' => __("Обновления сохранены", 'acf'),
				'position' => 		1,
				'parent_slug'	=> 'edit.php?post_type=cases',
				'redirect' 	=> 		false
			));
		}

		if (in_array("reviews", get_field('sections', 'option'))) {
			acf_add_options_page(array(
				'page_title' => 	'Страница отзывов',
				'icon_url' => 		'dashicons-twitter',
				'update_button' => __('Обновить', 'acf'),
				'updated_message' => __("Обновления сохранены", 'acf'),
				'position' => 		1,
				'parent_slug'	=> 'edit.php?post_type=reviews',
				'redirect' 	=> 		false
			));
		}

		if (in_array("promotions", get_field('sections', 'option'))) {
			acf_add_options_page(array(
				'page_title' => 	'Страница акций',
				'update_button' => __('Обновить', 'acf'),
				'updated_message' => __("Обновления сохранены", 'acf'),
				'position' => 		2,
				'parent_slug'	=> 'edit.php?post_type=promotions',
				'redirect' 	=> 		false
			));
		}

		if (in_array("catalog", get_field('sections', 'option'))) {
			acf_add_options_page(array(
				'page_title' => 	'Настройки каталога',
				'update_button' => __('Обновить', 'acf'),
				'updated_message' => __("Обновления сохранены", 'acf'),
				'position' => 		1,
				'parent_slug'	=> 'edit.php?post_type=catalog',
				'redirect' 	=> 		false
			));
			acf_add_options_page(array(
				'page_title' => 	'Страница каталога',
				'update_button' => __('Обновить', 'acf'),
				'updated_message' => __("Обновления сохранены", 'acf'),
				'position' => 		2,
				'parent_slug'	=> 'edit.php?post_type=catalog',
				'redirect' 	=> 		false
			));
		}

		/* GOODINI BASKET */
		if (in_array("cart", get_field('sections', 'option'))) {
			acf_add_options_page(array(
				'page_title' => 	'Настройки корзины',
				'update_button' => __('Обновить', 'acf'),
				'updated_message' => __("Обновления сохранены", 'acf'),
				'position' => 		5,
				'parent_slug'	=> 'edit.php?post_type=catalog',
				'redirect' 	=> 		false
			));
		}

		acf_add_options_page(array(
			'page_title' => 		'Дизайн',
			'icon_url' => 			'dashicons-admin-appearance',
			'icon_url' => 			'dashicons-admin-customizer',
			'update_button' => 		__('Обновить', 'acf'),
			'updated_message' => 	__("Обновления сохранены", 'acf'),
			'position' => 			5,
			'redirect' 	=> 			false,
			//'parent_slug' => 		$parent['menu_slug'],
			'capability' => 		'design_cap',
		));

		acf_add_options_page(array(
			'page_title' => 		'Код / Виджеты',
			'icon_url' => 			'dashicons-editor-code',
			'update_button' => 		__('Обновить', 'acf'),
			'updated_message' => 	__("Обновления сохранены", 'acf'),
			'position' => 			4,
			'redirect' 	=> 			false,
			//'parent_slug' => 		$parent['menu_slug'],
		));

		$parent = acf_add_options_page(array(
			'page_title' => 		'Формы',
			'menu_title' => 		'Формы',
			'menu_slug' => 			'option',
			'icon_url' => 			'dashicons-email-alt',
			'update_button' => 		__('Обновить', 'acf'),
			'updated_message' => 	__("Обновления сохранены", 'acf'),
			'position' => 			3,
			'redirect' 	=> 			false,
		));

		acf_add_options_page(array(
			'page_title' => 		'Настройка заявок',
			'menu_title'    => 		'Настройка заявок',
			'icon_url' => 			'dashicons-admin-generic',
			'update_button' => 		__('Обновить', 'acf'),
			'updated_message' => 	__("Обновления сохранены", 'acf'),
			'position' => 			3,
			'redirect' 	=> 			false,
			'parent_slug' => 		$parent['menu_slug'],
		));

		if (in_array("bomb", get_field('admin-functions', 'option'))) {
			acf_add_options_page(array(
				'page_title' => 		'Бомбочка',
				'menu_title'    => 		'Бомбочка',
				'icon_url' => 			'dashicons-buddicons-community',
				'update_button' => 		__('Обновить', 'acf'),
				'updated_message' => 	__("Обновления сохранены", 'acf'),
				'position' => 			59,
				'redirect' 	=> 			false,
			));
		}

		if (in_array("docs", get_field('sections', 'option'))) {
			acf_add_options_page(array(
				'page_title' => 		'Документы',
				'menu_title'    => 		'Документы',
				'icon_url' => 			'dashicons-awards',
				'update_button' => 		__('Обновить', 'acf'),
				'updated_message' => 	__("Обновления сохранены", 'acf'),
				'position' => 			40,
				'redirect' 	=> 			false,
			));
		}

		acf_add_options_page(array(
			'page_title' => 		'Директор',
			'menu_title'    => 		'Директор',
			'update_button' => 		__('Обновить', 'acf'),
			'updated_message' => 	__("Обновления сохранены", 'acf'),
			'parent_slug'	=> 'edit.php?post_type=team',
			'position' => 		1,
			'redirect' 	=> 			false,
		));
	}
}

add_action('_user_admin_menu', 'change_menu_order');
add_action('_admin_menu', 'change_menu_order');
function change_menu_order()
{
	global $menu;
	$menu[8] = $menu[4];
	$menu[22] = $menu[5];
	unset($menu[4], $menu[5]);
}


add_filter('edit_post_link', function ($link, $post_id, $text) {
	// Add the target attribute
	if (false === strpos($link, 'target='))
		$link = str_replace('<a ', '<a target="_blank" ', $link);

	return $link;
}, 10, 3);


//	Поддержка изображений webp
//	====================
function webp_upload_mimes($existing_mimes)
{
	$existing_mimes['webp'] = 'image/webp';
	return $existing_mimes;
}
add_filter('mime_types', 'webp_upload_mimes');


//	Дополнительная проверка mime типов файлов
//	====================
add_filter('wp_check_filetype_and_ext', function ($array, $file, $filename, $mimes) {
	if ($array['type'] === false && !empty($mimes)) {
		$wp_filetype = wp_check_filetype($filename, $mimes);
		if ($wp_filetype['type']) {
			$array['ext']  = $wp_filetype['ext'];
			$array['type'] = $wp_filetype['type'];
		}
	}

	return $array;
}, 10, 4);

//	Прячем страницу страницу архива автора
//	====================
if (!is_admin()) {
	add_filter('pre_handle_404', 'remove_author_pages_page');
	add_filter('author_link', 'remove_author_pages_link');

	// Ставим 404 статус
	function remove_author_pages_page($false)
	{
		if (is_author()) {
			global $wp_query;
			$wp_query->set_404();
			status_header(404);
			nocache_headers();

			return true; // для обрыва хука
		}

		return $false;
	}

	// удаляем ссылку
	function remove_author_pages_link($content)
	{
		return home_url();
	}
}

//	Функция вывода терминов таксономии
//	====================
function get_terms_string($taxonomy, $separator = ', ', $prefix = '')
{
	// Проверяем, находимся ли мы на странице термина
	if (is_tax() || is_category() || is_tag()) {
		$term_id = get_queried_object_id(); // Получаем ID текущего термина
		$args = [
			'post_type' => 'any',
			'tax_query' => [
				[
					'taxonomy' => get_queried_object()->taxonomy,
					'field' => 'term_id',
					'terms' => $term_id,
				],
			],
			'posts_per_page' => -1, // Получаем все записи
			'fields' => 'ids', // Только ID записей
		];

		$query = new WP_Query($args);
		$post_ids = $query->posts;

		// Уникальные термины связанные с этими записями
		$unique_terms = [];
		foreach ($post_ids as $post_id) {
			$post_terms = get_the_terms($post_id, $taxonomy);
			if (is_array($post_terms)) {
				foreach ($post_terms as $post_term) {
					$unique_terms[$post_term->term_id] = $prefix . $post_term->name;
				}
			}
		}
		// Сортировка терминов по алфавиту
		sort($unique_terms);

		return implode($separator, $unique_terms);
	} else {
		// Исходная логика для отдельных записей
		$tags_post = [];
		$cur_terms = get_the_terms(get_the_ID(), $taxonomy);
		if (is_array($cur_terms)) {
			foreach ($cur_terms as $cur_term) {
				$tags_post[] = $prefix . $cur_term->name;
			}
		}
		return implode($separator, $tags_post);
	}
}


// Примеры использования функции
// echo get_terms_string('installation'); // Используется запятая как разделитель, без префикса
// echo get_terms_string('installation', '. '); // Используется точка с пробелом как разделитель, без префикса
// echo get_terms_string('installation', '. ', '#'); // Используется точка с пробелом как разделитель, с префиксом '#'


//	Дополнительная проверка mime типов файлов
//	====================
function get_preg_field($text, $sub = false, $num = null)
{

	$string = "";
	$array = [
		['<strong>', '/\/\*/m'], // жирное
		['</strong>', '/\*\//m'],

		['<span class="text_color">', '/\/\@/m'], //цветное
		['</span>', '/\@\//m'],

		['<span class="text_middle">', '/\/\+/m'], //средний
		['</span>', '/\+\//m'],

		['<span class="text_big">', '/\/\++/m'], //крупный
		['</span>', '/\++\//m'],

		['<span class="text_bigger">', '/\/\+++/m'], //большой
		['</span>', '/\+++\//m']
	];

	// Получаем строку из базы данных
	if ($sub == false) {
		if ($num != null) {
			$string = get_field($text, $num);
		} else {
			$string = get_field($text);
		}
	} else {
		if ($num != null) {
			$string = get_sub_field($text, $num);
		} else {
			$string = get_sub_field($text);
		}
	}


	for ($i = 0; $i < count($array); $i++) {
		$replacement = $array[$i][0];
		$pattern = $array[$i][1];
		$string = preg_replace($pattern, $replacement, $string);
	}
	// Возвращаем данные
	return $string;
}


//	Сохранение поста (записи) в wordpress при помощи сочетания клавиш ctrl + s
//	====================
add_filter('admin_footer', 'post_save_accesskey');
function post_save_accesskey()
{
	if (get_current_screen()->parent_base != 'edit') return;

?>
	<script type="text/javascript">
		jQuery(document).ready(function($) {

			$(window).keydown(function(e) {
				// событие ctrl+s - 83 код s
				if (e.ctrlKey && e.keyCode == 83) {
					e.preventDefault();
					$submit = $('[name="save"], [value="Обновить"]').click();
				}
			});

		});
	</script>

<?php } ?>