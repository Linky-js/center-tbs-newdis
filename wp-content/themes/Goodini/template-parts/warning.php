<?php 
	
// Определение типа записи
	include(locate_template('template-parts/type-page.php')); 
	
$mail_order = get_field('order','option');
$mail_parts = explode("@", $mail_order);
$mail_part_0 = $mail_parts[0];
$mail_part_1 = $mail_parts[1] ?? "";


// ID типовых страницах
$page_ID_home = get_option( 'page_on_front' );
$page_ID_contacts = get_page_by_title('Контакты')->ID;
$page_ID_privacy = get_page_by_title('Политика конфиденциальности')->ID;
$page_ID_thanks = get_page_by_title('Страница благодарности')->ID;
$page_IDs = array($page_ID_home, $page_ID_contacts, $page_ID_privacy, $page_ID_thanks);


// Сайт закрыт от индексации
$no_index = "";
if (get_option('blog_public') == '0') {
	$no_index = "<li>Сайт закрыт от индексации</li>";
}

// Проверка версии php
$phpversion = "";
if(phpversion()<7){
	$phpversion = "<li>Старая версия PHP: ".phpversion()."</li>";
}

// Проверка на почту
$message = "";
if(!$mail_order){
	$message = "<li>Почта не прописана</li>";
}elseif($mail_order != 'multy@b2b-c.ru' && $mail_order != 'info@b2b-c.ru' && ($mail_part_1 == 'b2b-c.ru' || $mail_part_1 == 'kp16.ru' || $mail_part_0 == 'skwisgard') ){ 
	$message = "<li>Прописана почта разработчика: ".$mail_order.'</li>';
}

// Наименование бренда
$brand = "";
if(!get_field('company', 'option')['brand']){
if(!get_bloginfo('name')){
	$brand = "<li>Название компании не прописано</li>";
}
}

// Favicon
$favicon = "";
if(!$favicon_url = get_field('logos','option')['favicon']){
	$favicon = "<li>Нет favicon</li>";
}

// Картинка первого экрана
$hero_group = get_field($field_preffix_hero.'group',$field_postfix);
if(!empty($hero_group)){
$hero_bg = $hero_group['hero-bg']['url'] ?? "";
$hero_bg_sm = $hero_group['hero-bg-sm'];
$hero_image = $hero_group['hero-image'];
}

$hero_img = "";
if(!empty($hero_bg)){
if(!$hero_bg_sm && !$hero_image){
	$hero_img = "<li>Нет картинки первого экрана мобильников</li>";
}
}


//print("<pre>".strip_tags(print_r(get_post_meta(get_the_ID()),true))."</pre>");


// На каких страницах ещё нет картинки для мобильников
$args = array(
	'post_type' => array('page'),
	'meta_query' => [
		'relation'      => 'OR',
		[
			'key' => 'group_hero-bg-sm',
			'value'   => '',
			'compare' => '=',
		],		
		[
			'key' => 'hero3_0_group__style_small',
			'value'   => '',
			'compare' => '=',
		]
	],
	'orderby' => 'title',
	'order' => 'ASC',
	'post__not_in' => $page_IDs, // исключаем главную страницу
	
);
$arr_posts = [];
$arr_k = -1;
$the_query = new WP_Query( $args );
$the_query_posts = $the_query->posts;
while ( $the_query->have_posts() ) : $the_query->the_post(); 
	$arr_k++;
	$arr_posts[$arr_k] = '<a href="'.get_edit_post_link(get_the_ID()).'" target="_blank">'.get_the_title().'</a>';
endwhile;
wp_reset_query();

$hero_img_posts = "";
if(!empty($arr_posts)){
	$hero_img_posts = '<li>Мобильной картинки нет на страницах:<br> '.implode(', ', $arr_posts).'</li>';
}


// Картинка мессенджеров
$ogimage = "";
if(empty($hero_bg_sm)){
if(!get_field('logos','option')['messenger']){
	$ogimage = "<li>Нет картинки для мессенджеров</li>";
}
}


$privacy = "";
if(get_post($page_ID_privacy)->post_content){
	$privacy = '<li>Страница <a href="'.get_page_link($page_ID_privacy).'">политики конфиденциальности</a> не пуста</li>'; 
}

?>
	<?php if($no_index || $message || $phpversion || $brand || $ogimage || $favicon || $hero_img || $privacy){ ?>
	<section id="warning">
		<div class="container-fluid">
			<div class="text">
				<h3>Внимание!</h3>
				<ul>
					<?php echo $brand ? $brand : "" ; ?>
					<?php echo $ogimage ? $ogimage : "" ; ?>
					<?php echo $favicon ? $favicon : "" ; ?>
					<?php echo $hero_img ? $hero_img : "" ; ?>
					<?php echo $hero_img_posts; ?>
					<?php echo $privacy ? $privacy : "" ; ?>
				</ul>
				<ul>
					<?php echo $no_index ? $no_index : "" ; ?>
					<?php echo $message ? $message : "" ; ?>
					<?php echo $phpversion ? $phpversion : "" ; ?>
				</ul>
			</div>
		</div>
	</section>
	<?php } ?>
	