<?php
get_header();

$page_attr = [
	'show_breadcrumb' => true,
];

// Определение типа записи
include( locate_template( 'template-parts/type-page.php' ) );

// первый экран
$hero3        = get_field( $field_preffix_hero . 'hero3', $field_postfix );
$hero3_design = get_field( $field_preffix_hero . 'hero3-design', $field_postfix );

if ( $hero3 && $hero3[0]['group__text']['text'] || in_array( 'disable', $hero3_design ) ) {
	include_once( locate_template( 'template-parts/hero3.php' ) );
} else {
	include_once( locate_template( 'template-parts/hero.php' ) );
	$page_attr['show_breadcrumb'] = false;
}

// Клиенты, Партнёры, Твиты
get_template_part( 'template-parts/hero-bottom' );

// Модули
get_template_part( 'template-parts/modules', null, $page_attr );
//include_once( locate_template( 'template-parts/modules.php' ) );

// Отзывы, Директор, Сотрудники, Диалоги, Документы, Клиенты, Партнёры, FAQ, Филиалы
include_once( locate_template( 'template-parts/not_modules.php' ) );

//	Менеджер
if ( ! get_field( $field_preffix . 'manager-off', $field_postfix ) ) {
	include_once( locate_template( 'blocks/block-manager.php' ) );
}

//	Смежные статьи
if ( in_array( "similar", get_field( 'sections', 'option' ) ) && ! in_array( get_the_ID(), get_field( 'similar-setting', 'option' )['disable'] ) ) {
	get_template_part( 'blocks/block', 'similar' );
}
get_footer();
