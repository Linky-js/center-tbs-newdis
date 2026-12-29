<?php

/**

 * Пример. В дочерней теме будет свой набор полей

 */

if ( !defined( 'ABSPATH' ) ) exit; // Exit if accessed directly



$object = get_queried_object();





//записи для текущего термина или false для каталога

$all_posts = null;

if ( is_a( $object, WP_Term::class ) ) {

    $all_posts = get_posts( [

        'fields'      => 'ids',

        'numberposts' => -1,

        'post_type'   => 'catalog',

        'tax_query'   => [

            [

                'taxonomy' => $object->taxonomy,

                'terms'    => $object->term_id,

            ]

        ]

    ] );

}



//Категории: навигация

//goodini_filter_navigation('', 'catalog_category');

goodini_filter_navigation('Категории', 'catalog_category', 'active');









//цена

goodini_price_filter(goodini_prices($all_posts));



/**

 * Новый вывод

 */



/*

//Отображение прямых потомков текущей категории

if ( is_a( $object, WP_Term::class ) ) {

    $cat         = $object;

}

goodini_filter_field([

	'title' => 'Категории', // Заголовок

	'class' => 'active', // Css класс

	'type' => 'checkbox', // Тип поля : checkbox, select, radio, toggle, range

	'tax' => 'catalog_category', // Имя таксономии

    'parent' => !empty( $cat ) ? $cat->term_id : 0, // Только прямые потомки

	'object_ids' => $all_posts, //формировать значения только на основе этих товаров

]);



*/





/*

//Таксономия Чекбоксы

goodini_filter_field([

	'title' => 'Шарики', // Заголовок

	'class' => '', // Css класс

	'type' => 'checkbox', // Тип поля : checkbox, select, radio, toggle, range

	'tax' => 'catalog_shar', // Имя таксономии

	'object_ids' => $all_posts, //формировать значения только на основе этих товаров

]);

*/







//Таксономия: тоглы

/*goodini_filter_field([

	'title' => '', // Заголовок

	'class' => '', // Css класс

	'type' => 'toggle', // Тип поля : checkbox, select, radio, toggle, range

	'tax' => 'catalog_tags', // Имя таксономии

	'object_ids' => $all_posts, //формировать значения только на основе этих товаров

]);*/





/*

//Для acf radio filter

goodini_filter_field([

	'title' => 'Бренд', // Заголовок

	'class' => '', // Css класс

	'type' => 'radio', // Тип поля : checkbox, select, radio, toggle, range

	'acf' => 'brand', // Имя таксономии

	'object_ids' => $all_posts, //формировать значения только на основе этих товаров

]);

*/



/*

//Для acf range filter

goodini_filter_field([

	'title' => 'Энергопотребление, W', // Заголовок

	'class' => '', // Css класс

	'type' => 'range', // Тип поля : checkbox, select, radio, toggle, range

	'acf' => 'energy', // Имя таксономии

	'object_ids' => $all_posts, //формировать значения только на основе этих товаров

]);

*/







/**

 * Старый вывод

 */

/*

//Отображение прямых потомков текущей категории

if ( is_a( $object, WP_Term::class ) ) {

    $cat         = $object;

}

$options = get_terms( [

    'taxonomy' => 'catalog_category',

    'parent' => !empty( $cat ) ? $cat->term_id : 0,

] );



$options = array_map( function ($term) {

    return [

        'value' => $term->slug,

        'label' => $term->name,

    ];

}, $options );

$options = array_values( $options );



if(count($options)>0) {

    goodini_checkbox_filter( 'Категории', 'catalog_category', $options, 'active' );

}

*/





/*

//Таксономия Чекбоксы

$options = get_terms( [

    'taxonomy' => 'catalog_shar',

    'object_ids' => $all_posts, // если надо ограничить по примеру цены и acf чекбоксов

] );



$options = array_map( function ($term) {

    return [

        'value' => $term->slug,

        'label' => $term->name,

    ];

}, $options );

$options = array_values( $options );



goodini_checkbox_filter( 'Категории', 'catalog_category', $options, 'active' );

*/







//Таксономия: тоглы

/*$options = get_terms( [

    'taxonomy' => 'catalog_tags',

] );



$options = array_map( function ($term) {

    return [

        'value' => $term->slug,

        'label' => $term->name,

    ];

}, $options );

$options = array_values( $options );



if(count($options)>0) {

	echo '<div class="ui-toggle-list">';

	foreach ($options as $option) {

		goodini_toggle_filter( 'catalog_tags', $option);

	}

	echo '</div>';

}

*/





/*

//Для acf полей

$options = array_keys( goodini_values_of_metafield( 'catalog', 'brand', $all_posts ) );

//название поля начинается с filter_meta_{$name} для того, чтобы фильтр понял, что это acf поле

goodini_checkbox_filter( 'Бренд', 'filter_meta_brand',  $options);

*/





/*

//Для acf range filter

$options = array_keys( goodini_values_of_metafield( 'catalog', 'energy', $all_posts ) );

//название поля как есть

goodini_range_filter( 'Энергопотребление, W', 'energy', $options );

*/

