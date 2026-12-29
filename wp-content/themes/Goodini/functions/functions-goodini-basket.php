<?php
// GOODINI BASKET
define( 'GOODINI_BASKET', THEME_URI_GOODINI . '/goodini-basket' );

// Подключаем скрипты и стили
function goodini_basket_scripts() {
	wp_enqueue_style( 'goodini-basket', get_parent_theme_file_uri('goodini-basket/goodini-basket.css') , );
	wp_enqueue_script( 'goodini-basket', get_parent_theme_file_uri('goodini-basket/goodini-basket.js') , array(), '', true );
}
add_action( 'get_footer', 'goodini_basket_scripts' );