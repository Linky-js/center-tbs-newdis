<?php
global $post_name, $field_preffix, $field_preffix_hero, $field_preffix_modules, $field_postfix, $field_postfix_parent;

const THANK_YOU_PAGE_ID = 430;
const CONTACTS_PAGE_ID = 432;
const PRIVACY_PAGE_ID = 3;

const SMARTCAPTCHA_PUBLIC_KEY = 'ysc1_HgHAaL4XfQf7cjZbm9N66HER3CzHvYjy2Ee8MUNf776d7b90';
const SMARTCAPTCHA_SERVER_KEY = 'ysc2_HgHAaL4XfQf7cjZbm9N66ze8nnzfRBUYdX1BbMYf3dd88e69';

const VERSION = '1.0.5';
remove_filter('the_content', 'wpautop');
remove_filter('the_excerpt', 'wpautop');
/**
 * Редирект с заглавных на прописные
 *
 * @return void
 */
function ctbs_redirect_uppercase_to_lowercase()
{
	if (is_admin()) {
		return;
	}

	$uri = $_SERVER['REQUEST_URI'];

	if (strpos($uri, '/wp-json/') === 0) {
		return;
	}

	if (stripos($uri, 'calltouch_tm') !== false) {
		return;
	}

	$lower_uri = strtolower($uri);
	if ($uri !== $lower_uri) {
		$site_url = home_url();
		$redirect_url = rtrim($site_url, '/') . $lower_uri;

		wp_redirect($redirect_url, 301);
		exit();
	}
}
add_action('template_redirect', 'ctbs_redirect_uppercase_to_lowercase');

//	Константы
//	Константы родительской темы без
//	====================
define('THEME_URI', get_stylesheet_directory_uri());
define('THEME_IMAGES', THEME_URI . '/assets/i');
define('THEME_CSS', THEME_URI . '/assets/css');
define('THEME_JS', THEME_URI . '/assets/js');
define('THEME_FONTS', THEME_URI . '/assets/fonts');


//	Подключение стилевого файла CSS и кастомного JS
//	====================
//echo get_template_directory() . '/assets/js/custom.js';
//echo THEME_JS;
add_action('wp_enqueue_scripts', 'theme_name_scripts');

function theme_name_scripts()
{
	// CSS
	wp_enqueue_style('style_animate', THEME_CSS . '/animate.css', [], VERSION);
	wp_enqueue_style('intlTelInput', THEME_CSS . '/intlTelInput.css', [], VERSION);
	wp_enqueue_style('demo', THEME_CSS . '/demo.css', [], VERSION);
	wp_enqueue_style('style-name', get_stylesheet_uri(), [], VERSION);

	// На всякий случай явно ставим jQuery в очередь
	wp_enqueue_script('jquery');

	// JS в футере
	$scripts = [
		'intlTelInputWithUtils' => THEME_JS . '/intlTelInput.js',
		'mask'                  => THEME_JS . '/jquery.mask.min.js',
		'wow'                   => THEME_JS . '/wow.min.js',

		'script-name' => THEME_JS . '/custom.js?v=' . filemtime(
			str_replace(
				get_theme_root_uri(),
				get_theme_root(),
				THEME_JS
			) . '/custom.js'
		),

		'optimize' => THEME_JS . '/optimize.js',
	];

	foreach ($scripts as $handle => $src) {
		wp_enqueue_script(
			$handle,
			$src,
			[],
			VERSION,
			true
		);
	}
}


//  Подключение поддержки goodini-store
//  ====================
add_theme_support('goodini-store');
function goodini_price_fields()
{
	return ['flowers_repeat_0_type_0_sale', 'price'];
}


if (function_exists('add_image_size')) {
	add_image_size('smi', 337, 187, true);
	add_image_size('prof', 161, 233, true);
	add_image_size('fea', 600, 600, true);
}

add_filter('wpseo_json_ld_output', '__return_false');

// Шорткод [why_block]
function shortcode_why_block_static()
{
	ob_start();
?>
	<div class="why__wrap">
		<div class="why__wrapper-bg">

			<div class="why__inner-bg why__inner-bg_blog">
				<div class="why__bg">
					<img loading="lazy" src="https://centertbs.ru/wp-content/themes/centertbs/assets/i/v2.webp"
						alt="картинка голубой фон">
				</div>
				<svg class="flt_svg" xmlns="http://www.w3.org/2000/svg">
					<defs>
						<filter id="flt_tag2">
							<feGaussianBlur in="SourceGraphic" stdDeviation="10" result="blur"></feGaussianBlur>
							<feColorMatrix in="blur"
								values="1 0 0 0 0
                                            0 1 0 0 0
                                            0 0 1 0 0
                                            0 0 0 19 -9"
								result="flt_tag"></feColorMatrix>
							<feComposite in="SourceGraphic" in2="flt_tag" operator="atop"></feComposite>
						</filter>
					</defs>
				</svg>
			</div>
		</div>
		<h2 class="title-blog-form">Почему более 300 пациентов ежегодно доверяет своё здоровье Ивану Константиновичу</h2>

		<div class="why__inner why__inner_blog">
			<div class="title wow fadeInLeft animated title_blog"
				data-wow-duration="2s"
				style="visibility: visible; animation-duration: 2s; animation-name: fadeInLeft;">

				<ul>
					<li><strong>Первым внедрил уникальную</strong> для России и СНГ малоинвазивную
						<strong>методику операции</strong> по замене тазобедренного сустава без разреза мышц и сухожилий (DAA).
					</li>
					<li>
						<strong>Обучался методике DAA у профессора Кристофа Кортена</strong> — хирурга №1 в мире по прямому переднему доступу.
					</li>
					<li>
						<strong>Основатель и руководитель Центра хирургии ТБС.</strong> Собрал и подготовил команду хирургов, владеющих методом DAA.
					</li>
					<li>
						<strong>Регулярно проходит повышение квалификации</strong> и участвует в международных конференциях в США, Европе.
					</li>
					<li><strong>Обучает малоинвазивному методу</strong> прямого доступа будущих врачей в ординатуре.
					</li>
				</ul>
				<button class="btn g_btn-glow g_btn-wave"
					data-src="#popup-call"
					data-fancybox
					data-formtitle="Оставить заявку"
					data-formdesk="Оставьте свой номер - наш специалист перезвонит в ближайшее время"
					data-formtextarea=""
					data-formbtn="Отправить"
					data-pagetitle="Блог">
					<span>Записаться на консультацию</span>
				</button>
			</div>

			<div class="why__img why__img_blog">
				<img loading="lazy" src="https://centertbs.ru/wp-content/uploads/2020/glavnaya/Eremin-53-1-Photoroom.png" alt="">
			</div>
		</div>
	</div>
<?php
	return trim(ob_get_clean());
}
add_shortcode('why_block', 'shortcode_why_block_static');

/**
 * @return void
 */
function add_rutube_player_video_script()
{
	if (is_front_page()) {
		wp_enqueue_script(
			'video-handler',
			get_template_directory_uri() . '/assets/js/rutube-player.js',
			array(),
			'1.0',
			true
		);
	}
}
add_action('wp_enqueue_scripts', 'add_rutube_player_video_script');

/**
 * ХК
 *
 * @return void
 */
function ctbs_breadcrumbs()
{
?>
	<div id="breadcrumbs2" class="white-text">
		<?php
		if (function_exists('dimox_breadcrumbs')) {
			dimox_breadcrumbs();
		} ?>
	</div>
	<?php
}

/**
 * Получаем информацию о старнице. Логика из Goodini/template-parts/type-page.php
 *
 * @see Goodini/template-parts/type-page.php
 *
 * @return array
 */
function ctbs_get_page_info()
{
	if (is_tax()) {
		// Тип таксономии
		$object   = get_queried_object();
		$taxonomy = $object->taxonomy;

		$term_cat_ID        = $object->term_id;
		$term_cat_slug      = $object->slug;
		$term_cat_ID_parent = $object->parent;

		$field_preffix         = '';
		$field_preffix_hero    = $field_preffix;
		$field_preffix_modules = $field_preffix;
		$field_postfix         = $taxonomy . '_' . $term_cat_ID;
		$field_postfix_parent  = $taxonomy . '_' . $term_cat_ID_parent;
		$post_name             = $object->name;

		// Если это страница каталога
	} elseif (is_post_type_archive()) {
		// Тип произвольной записи
		$object       = get_queried_object();
		$object_name  = $object->name;
		$object_label = $object->label;

		$field_preffix         = $object_name . '_';
		$field_preffix_hero    = 'hero-' . $field_preffix;
		$field_preffix_modules = 'modules-' . $field_preffix;
		$field_postfix         = 'option';
		$post_name             = $object_label;

		// Если это просто страница
	} else {
		$field_preffix         = '';
		$field_preffix_hero    = $field_preffix;
		$field_preffix_modules = $field_preffix;
		$field_postfix         = get_the_ID();
		$post_name             = get_the_title();
	}

	return array(
		'field_preffix'         => $field_postfix,
		'field_preffix_hero'    => $field_preffix_hero,
		'field_preffix_modules' => $field_preffix_modules,
		'field_postfix'         => $field_postfix,
		'post_name'             => $post_name,
		'field_postfix_parent'  => ! empty($field_postfix_parent) ? $field_postfix_parent : ''
	);
}

function get_local_path_by_url($url)
{
	$site_url = site_url();
	if (strpos($url, $site_url) === 0) {
		$relative_path = substr($url, strlen($site_url));
		$relative_path = ltrim($relative_path, '/');
		$local_path = ABSPATH . $relative_path;
		if (file_exists($local_path)) {
			return $local_path;
		}
	}
	return false; // Файл не найден или URL не принадлежит сайту
}

// Выводит трассировку ошибки, чтоб понимать откуда она произошла. Для включения в wp-config надо изменить константу WP_DEBUG_FULL на true
if (defined('WP_DEBUG') && WP_DEBUG && defined('WP_DEBUG_FULL') && WP_DEBUG_FULL) {
	function wp_custom_error_handler($errno, $errstr, $errfile, $errline)
	{
		$trace = debug_backtrace(DEBUG_BACKTRACE_IGNORE_ARGS);
		array_shift($trace); // убрать текущий вызов
		$trace_str = '';
		foreach ($trace as $i => $frame) {
			$file = $frame['file'] ?? '[internal function]';
			$line = $frame['line'] ?? '';
			$function = $frame['function'] ?? '';
			$trace_str .= "#$i $file($line): $function()\n";
		}
		$message = "PHP Error [$errno]: $errstr in $errfile on line $errline\nStack trace:\n$trace_str";
		error_log($message);
		// Можно вернуть false, чтобы передать обработку дальше
		return false;
	}

	function wp_custom_exception_handler($exception)
	{
		$message = "Uncaught Exception: " . $exception->getMessage() .
			" in " . $exception->getFile() . " on line " . $exception->getLine() .
			"\nStack trace:\n" . $exception->getTraceAsString();
		error_log($message);
	}

	set_error_handler('wp_custom_error_handler');
	set_exception_handler('wp_custom_exception_handler');
}

/**
 * Добавляем столбец с типом отзыва
 *
 * @param $columns
 *
 * @return array|string[]
 */
function ctbs_add_reviews_type_columns($columns)
{
	$columns_before = array_slice($columns, 0, 2, true);
	$columns_after = array_slice($columns, 2, null, true);

	return $columns_before + ['type' => 'Тип'] + $columns_after;
}
add_filter('manage_reviews_posts_columns', 'ctbs_add_reviews_type_columns');

/**
 * Добавляем содержимое столбца с типом отзыва
 *
 * @param $column
 * @param $post_id
 */
function ctbs_add_reviews_type_columns_content($column, $post_id)
{
	if ($column === 'type') {
		$video_id = get_post_meta($post_id, 'video-id', true);
		if (!empty($video_id)) {
			echo 'Видео';
		} else {
			echo 'Текст';
		}
	}
}
add_action('manage_reviews_posts_custom_column', 'ctbs_add_reviews_type_columns_content', 10, 2);

/**
 * Добавляем сортировку по типу отзыва
 *
 * @param $columns
 *
 * @return mixed
 */
function ctbs_reviews_type_sortable_columns($columns)
{
	$columns['type'] = 'type';
	return $columns;
}
add_filter('manage_edit-reviews_sortable_columns', 'ctbs_reviews_type_sortable_columns');

/**
 * Сортируем по типу отзыва
 *
 * @param $query
 */
function ctbs_reviews_type_sorter_query($query)
{
	if (!is_admin()) {
		return;
	}

	$orderby = $query->get('orderby');
	if ($orderby === 'type' && $query->get('post_type') === 'reviews') {
		$query->set('meta_key', 'video-id');
		$query->set('orderby', 'meta_value');
	}
}
add_action('pre_get_posts', 'ctbs_reviews_type_sorter_query');

/**
 * Добавляем фильтр по типу отзыва
 */
function ctbs_reviews_filter_block()
{
	global $typenow;
	if ($typenow === 'reviews') {
		$current = isset($_GET['filter_type']) ? $_GET['filter_type'] : '';
	?>
		<select name="filter_type" id="filter_type">
			<option value="" <?php selected($current, ''); ?>>Все типы</option>
			<option value="video" <?php selected($current, 'video'); ?>>Видео</option>
			<option value="text" <?php selected($current, 'text'); ?>>Текст</option>
		</select>
<?php
	}
}
add_action('restrict_manage_posts', 'ctbs_reviews_filter_block');

/**
 * Фильтруем по типу отзыва
 *
 * @param $query
 */
function ctbs_reviews_filter_query($query)
{
	global $pagenow;
	if (!is_admin() || $pagenow !== 'edit.php' || $query->get('post_type') !== 'reviews') {
		return;
	}

	if (isset($_GET['filter_type']) && $_GET['filter_type'] !== '') {
		$filter_type = $_GET['filter_type'];

		if ($filter_type === 'video') {
			$meta_query = [
				[
					'key' => 'video-id',
					'value' => '',
					'compare' => '!=',
				],
			];
			$query->set('meta_query', $meta_query);
		} elseif ($filter_type === 'text') {
			$meta_query = [
				[
					'key' => 'video-id',
					'value' => '',
					'compare' => '=',
				],
			];
			$query->set('meta_query', $meta_query);
		}
	}
}
add_action('pre_get_posts', 'ctbs_reviews_filter_query');

/**
 * Получаем ID видео из ссылки на rutube.ru
 *
 * @param string $url
 * @return string
 */
function ctbs_get_rutube_id($url = '')
{
	if (empty($url)) {
		return '';
	}

	if (strpos($url, 'rutube.ru') === false) {
		return '';
	}

	$url_parts = explode('?', $url);
	$clean_url = $url_parts[0];
	$parsed_url = parse_url($clean_url);
	if (empty($parsed_url['path'])) {
		return '';
	}

	$path_segments = explode('/', trim($parsed_url['path'], '/'));

	return end($path_segments);
}

/**
 * Получаем информацию о видео из rutube.ru
 *
 * @param string $id
 * @return array
 */
function ctbs_get_rutube_video_info($id = '')
{
	if (empty($id)) {
		return [];
	}

	$url = 'https://rutube.ru/api/video/' . $id . '/';
	$args = [
		'headers' => [
			'User-Agent' => 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/115.0 Safari/537.36',
			'Accept'     => 'application/json',
		],
		'timeout' => 10,
	];
	$response = wp_remote_get($url, $args);
	if (is_wp_error($response)) {
		return [];
	}

	$body = wp_remote_retrieve_body($response);
	$data = json_decode($body, true);

	if (empty($data['thumbnail_url'])) {
		return [];
	}

	$thumbnail_url = ctbs_save_rutube_preview($id, $data['thumbnail_url']);
	$thumbnail_webp_url = ctbs_get_rutube_preview_webp($id, $thumbnail_url);


	return [
		'thumbnail' => $thumbnail_url,
		'thumbnail_webp' => $thumbnail_webp_url,
	];
}

/**
 * Сохраняем превью видео из rutube.ru
 *
 * @param string $id
 * @param string $url
 * @return string
 */
function ctbs_save_rutube_preview($id, $url)
{
	$upload_dir = wp_upload_dir();
	$rutube_dir = trailingslashit($upload_dir['basedir']) . 'rutube_preview/';

	if (!file_exists($rutube_dir)) {
		wp_mkdir_p($rutube_dir);
	}

	$path_info = pathinfo(parse_url($url, PHP_URL_PATH));
	$extension = isset($path_info['extension']) ? $path_info['extension'] : 'jpg';

	$save_path = $rutube_dir . $id . '.' . $extension;
	$saved_url = trailingslashit($upload_dir['baseurl']) . 'rutube_preview/' . $id . '.' . $extension;

	if (file_exists($save_path)) {
		return $saved_url;
	}

	$image_response = wp_remote_get($url, ['timeout' => 10]);
	if (is_wp_error($image_response)) {
		return '';
	}

	$image_body = wp_remote_retrieve_body($image_response);
	if (empty($image_body)) {
		return '';
	}

	file_put_contents($save_path, $image_body);

	return $saved_url;
}

/**
 * Сохраняем превью видео из rutube.ru в формате webp
 *
 * @param string $id
 * @param string $original_url
 * @return string
 */
function ctbs_get_rutube_preview_webp($id, $original_url)
{
	$upload_dir = wp_upload_dir();
	$rutube_dir = trailingslashit($upload_dir['basedir']) . 'rutube_preview/';

	if (!file_exists($rutube_dir)) {
		wp_mkdir_p($rutube_dir);
	}

	$webp_path = $rutube_dir . $id . '.webp';
	$webp_url = trailingslashit($upload_dir['baseurl']) . 'rutube_preview/' . $id . '.webp';

	if (file_exists($webp_path)) {
		return $webp_url;
	}

	$path_info = pathinfo(parse_url($original_url, PHP_URL_PATH));
	$extension = isset($path_info['extension']) ? $path_info['extension'] : 'jpg';

	$original_path = $rutube_dir . $id . '.' . $extension;

	if (!file_exists($original_path)) {
		$saved_url = ctbs_save_rutube_preview($id, $original_url);
		if (!$saved_url) {
			return '';
		}
	}

	switch (strtolower($extension)) {
		case 'jpg':
		case 'jpeg':
			$img = imagecreatefromjpeg($original_path);
			break;
		case 'png':
			$img = imagecreatefrompng($original_path);
			break;
		case 'gif':
			$img = imagecreatefromgif($original_path);
			break;
		default:
			return '';
	}

	if (!$img) {
		return '';
	}

	$saved = imagewebp($img, $webp_path);
	imagedestroy($img);

	if (!$saved) {
		return '';
	}

	return $webp_url;
}

/**
 * Добавляет блок Yandex SmartCaptch
 *
 * @return void
 */
function Yandex_SmartCaptcha_block()
{
	echo '<div class="smart-captcha" data-sitekey="' . SMARTCAPTCHA_PUBLIC_KEY . '"></div>';
}
//Добавляем версионность стилям
add_filter('style_loader_src', function ($src, $handle) {
	if ($handle === 'style-name') {
		$src = get_stylesheet_uri() . '?v=' . filemtime(get_stylesheet_directory() . '/style.css');
	}

	return $src;
}, PHP_INT_MAX, 2);




/**
 * Schema.org JSON-LD
 * centertbs.ru
 */
add_action('wp_head', 'centertbs_schema_jsonld', 20);

function centertbs_schema_jsonld()
{

	$graph = [];

	/*
	 * Главная
	 * MedicalClinic + WebSite
	 */
	if (is_front_page()) {
		$graph[] = centertbs_schema_clinic();
		$graph[] = centertbs_schema_website();
	}

	/*
	 * Страница врача
	 */
	if (
		is_singular('team') &&
		get_post_field('post_name', get_queried_object_id()) === 'eremin-ivan-konstantinovich'
	) {
		$graph[] = centertbs_schema_physician();
	}

	/*
	 * Раздел услуг
	 */


	if (is_page('uslugi')) {
		$graph[] = centertbs_schema_services_page();
	}

	/*
	 * Страницы внутри /uslugi/
	 */

	if (centertbs_is_child_of('uslugi')) {
		$graph[] = centertbs_schema_medical_procedure();
	}
	/*
	 * Контакты
	 */

	if (is_page('contacts')) {
		$graph[] = centertbs_schema_contacts();
	}

	/*
	 * Стоимость
	 */

	if (is_page('stoimost')) {
		$graph[] = centertbs_schema_prices();
	}

	/*
	 * Блог
	 */

	if (is_singular('blog')) {
		$graph[] = centertbs_schema_medical_webpage();
	}


	/*
	 * BreadcrumbList
	 */

	$graph[] = centertbs_schema_breadcrumbs();

	$graph = array_filter($graph);

	if (!$graph) {
		return;
	}

	$schema = [
		'@context' => 'https://schema.org',
		'@graph'   => $graph,
	];

	echo "\n<script type=\"application/ld+json\">\n";
	echo wp_json_encode(
		$schema,
		JSON_UNESCAPED_UNICODE |
			JSON_UNESCAPED_SLASHES |
			JSON_PRETTY_PRINT
	);
	echo "\n</script>\n";
}

function centertbs_schema_clinic()
{

	return [
		'@type' => 'MedicalClinic',
		'@id'   => home_url('/#medical-clinic'),

		'name' => 'Центр хирургии тазобедренного сустава доктора Ерёмина',

		'url' => home_url('/'),

		'telephone' => '+7 499 450-65-66',

		'address' => [
			'@type' => 'PostalAddress',
			'streetAddress'   => 'Кременчугская улица, 3',
			'addressLocality' => 'Москва',
			'addressCountry'  => 'RU',
		],

		'sameAs' => [
			'https://youtube.com/@Dr.Eremin',
			'https://t.me/DAA_DoctorEremin',
		],
	];
}
function centertbs_schema_website()
{

	return [
		'@type' => 'WebSite',
		'@id'   => home_url('/#website'),

		'url'  => home_url('/'),
		'name' => get_bloginfo('name'),

		'publisher' => [
			'@id' => home_url('/#medical-clinic'),
		],
	];
}
//Для врача
function centertbs_schema_physician()
{
	return [
		'@type' => [
			'Physician',
			'Person',
		],

		'@id' => get_permalink() . '#physician',

		'name' => 'Ерёмин Иван Константинович',

		'alternateName' => [
			'Еремин Иван Константинович',
			'Доктор Ерёмин',
		],

		'url' => get_permalink(),

		'image' => 'https://centertbs.ru/wp-content/uploads/2024/team/eremin-ivan-konstantinovich/photo-17-04-43.jpg',

		'jobTitle' => 'Врач травматолог-ортопед, руководитель Центра хирургии тазобедренного сустава',

		'medicalSpecialty' => 'https://schema.org/Musculoskeletal',

		'knowsAbout' => [
			'Эндопротезирование тазобедренного сустава',
			'Прямой передний доступ (DAA)',
			'Коксартроз',
			'Асептический некроз головки бедренной кости',
		],

		'alumniOf' => [
			[
				'@type' => 'CollegeOrUniversity',
				'name'  => 'Самарский военно-медицинский институт',
			],
			[
				'@type' => 'EducationalOrganization',
				'name'  => 'ЦИТО им. Н.Н. Приорова',
			],
		],

		'memberOf' => [
			'@id' => home_url('/#medical-clinic'),
		],

		'worksFor' => [
			'@id' => home_url('/#medical-clinic'),
		],

		'sameAs' => [
			'https://www.youtube.com/@Dr.Eremin',
			'https://t.me/DAA_DoctorEremin',
			'https://vk.com/doctoreremin',
			'https://www.tiktok.com/@doctor.eremin',
		],
	];
}
//Для конкретной услуги
function centertbs_schema_medical_procedure()
{

	return [
		'@type' => 'MedicalProcedure',
		'@id'   => get_permalink() . '#medical-procedure',

		'name' => get_the_title(),
		'url'  => get_permalink(),
	];
}
//Страница услуги(хабовая)
function centertbs_schema_services_page()
{

	return [
		'@type' => 'Service',
		'@id'   => get_permalink() . '#service',

		'name' => get_the_title(),
		'url'  => get_permalink(),

		'provider' => [
			'@id' => home_url('/#medical-clinic'),
		],
	];
}
//Стоимость
function centertbs_schema_prices()
{
	return [
		'@type' => 'Service',
		'@id'   => get_permalink() . '#service',

		'name' => 'Эндопротезирование тазобедренного сустава',
		'url'  => get_permalink(),

		'provider' => [
			'@id' => home_url('/#medical-clinic'),
		],

		'offers' => [
			[
				'@type'         => 'Offer',
				'name'          => 'Лайт',
				'price'         => '1200000',
				'priceCurrency' => 'RUB',
				'url'           => get_permalink(),
			],
			[
				'@type'         => 'Offer',
				'name'          => 'Стандарт',
				'price'         => '1500000',
				'priceCurrency' => 'RUB',
				'url'           => get_permalink(),
			],
			[
				'@type'         => 'Offer',
				'name'          => 'Премиум',
				'price'         => '1800000',
				'priceCurrency' => 'RUB',
				'url'           => get_permalink(),
			],
		],
	];
}

function centertbs_is_child_of($parent_slug)
{

	if (!is_page()) {
		return false;
	}

	$post = get_queried_object();

	if (!$post || empty($post->post_parent)) {
		return false;
	}

	$ancestors = get_post_ancestors($post->ID);

	foreach ($ancestors as $ancestor_id) {

		$ancestor = get_post($ancestor_id);

		if ($ancestor && $ancestor->post_name === $parent_slug) {
			return true;
		}
	}

	return false;
}
//ХК
function centertbs_schema_breadcrumbs()
{
	if (is_front_page()) {
		return null;
	}

	if (is_post_type_archive('blog')) {
		return [
			'@type' => 'BreadcrumbList',
			'@id'   => get_post_type_archive_link('blog') . '#breadcrumb',

			'itemListElement' => [
				[
					'@type'    => 'ListItem',
					'position' => 1,
					'name'     => 'Главная',
					'item'     => home_url('/'),
				],
				[
					'@type'    => 'ListItem',
					'position' => 2,
					'name'     => 'Блог',
					'item'     => get_post_type_archive_link('blog'),
				],
			],
		];
	}

	if (!is_singular()) {
		return null;
	}

	$post = get_queried_object();

	if (!$post || empty($post->ID)) {
		return null;
	}

	$items = [];

	$items[] = [
		'@type'    => 'ListItem',
		'position' => 1,
		'name'     => 'Главная',
		'item'     => home_url('/'),
	];

	if (get_post_type($post->ID) === 'blog') {
		$items[] = [
			'@type'    => 'ListItem',
			'position' => count($items) + 1,
			'name'     => 'Блог',
			'item'     => get_post_type_archive_link('blog'),
		];
	}

	$ancestors = array_reverse(get_post_ancestors($post->ID));

	foreach ($ancestors as $ancestor_id) {
		$items[] = [
			'@type'    => 'ListItem',
			'position' => count($items) + 1,
			'name'     => get_the_title($ancestor_id),
			'item'     => get_permalink($ancestor_id),
		];
	}

	$items[] = [
		'@type'    => 'ListItem',
		'position' => count($items) + 1,
		'name'     => get_the_title($post->ID),
		'item'     => get_permalink($post->ID),
	];

	return [
		'@type'           => 'BreadcrumbList',
		'@id'             => get_permalink($post->ID) . '#breadcrumb',
		'itemListElement' => $items,
	];
}
//Контакты
function centertbs_schema_contacts()
{
	return [
		'@type' => [
			'MedicalOrganization',
			'LocalBusiness',
		],

		'@id' => home_url('/#medical-clinic'),

		'name' => 'Центр хирургии тазобедренного сустава доктора Ерёмина',

		'url' => home_url('/'),

		'telephone' => '+7 499 450-65-66',

		'address' => [
			'@type' => 'PostalAddress',
			'streetAddress'   => 'Кременчугская улица, 3',
			'addressLocality' => 'Москва',
			'addressCountry'  => 'RU',
		],

		'sameAs' => [
			'https://youtube.com/@Dr.Eremin',
			'https://t.me/DAA_DoctorEremin',
		],
	];
}
//Блог
function centertbs_schema_medical_webpage()
{
	$post_id = get_queried_object_id();

	$description = '';

	if (function_exists('YoastSEO')) {
		$description = YoastSEO()->meta->for_current_page()->description;
	}

	if (empty($description)) {
		$description = get_post_meta($post_id, '_yoast_wpseo_metadesc', true);
	}

	$physician_id = home_url(
		'/team/eremin-ivan-konstantinovich/#physician'
	);

	$schema = [
		'@type' => 'MedicalWebPage',

		'url' => get_permalink($post_id),
		'headline' => get_the_title($post_id),
		'description' => $description,
		'image' => get_the_post_thumbnail_url($post_id, 'full'),

		'inLanguage' => 'ru',

		'datePublished' => get_the_date('Y-m-d', $post_id),
		'dateModified' => get_the_modified_date('Y-m-d', $post_id),

		'author' => [
			'@id' => $physician_id,
		],

		'reviewedBy' => [
			'@id' => $physician_id,
		],

		'lastReviewed' => get_the_modified_date('Y-m-d', $post_id),

		'publisher' => [
			'@id' => home_url('/#medical-clinic'),
		],
	];

	return array_filter($schema);
}



// Категории для вопросов FAQ
add_action('init', function () {
	register_taxonomy('faq_category', ['faq'], [
		'labels' => [
			'name'          => 'Категории FAQ',
			'singular_name' => 'Категория FAQ',
			'menu_name'     => 'Категории FAQ',
			'all_items'     => 'Все категории',
			'edit_item'     => 'Редактировать категорию',
			'add_new_item'  => 'Добавить категорию',
			'search_items'  => 'Поиск категорий',
		],
		'public'            => true,
		'hierarchical'      => true,
		'show_ui'           => true,
		'show_admin_column' => true,
		'show_in_rest'      => true,
		'rewrite'           => false,
	]);
}, 20);

//Закрываем раздел FAQ От индексирования
add_filter('wpseo_robots', function ($robots) {

	if (
		is_singular('faq') ||
		is_post_type_archive('faq') ||
		is_tax('faq_category')
	) {
		return 'noindex, follow';
	}

	return $robots;
}, 100);
