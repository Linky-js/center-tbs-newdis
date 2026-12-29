<?php

/**

 * Функции для магазина.

 *

 * @since 4.1.36

 */



//Меняем основные запросы записей, поэтому для админки и для не главных запросов - не меняем ничего

add_action( 'pre_get_posts', function ( $query ) {



    if ( ! $query->is_main_query() ) {

        return;

    }

    if ( is_admin() ) {

        return;

    }



    $q = &$query->query_vars;

    // обработка meta

    if ( ! empty( $q['meta_query'] ) && is_array( $q['meta_query'] ) ) {

        $meta_query = $q['meta_query'];

    } else {

        $meta_query = array();

    }

    foreach ( $_REQUEST as $key => $value ) {

        if ( $value === '' ) {

            continue;

        }

        if ( substr( $key, 0, strlen( 'filter_meta_' ) ) === 'filter_meta_' ) {

            $meta_query[] = array(

                'key'     => str_replace( 'filter_meta_', '', $key ),

                'value'   => '[[:<:]]' . implode( '|', goodini_query_var_to_array($key) ) . '[[:>:]]',

                'compare' => 'REGEXP'

            );

            $q[ $key ]    = $value;

        } elseif ( substr( $key, 0, strlen( 'filter_range_filter_meta_' ) ) === 'filter_range_filter_meta_' ) {

            $parts        = explode( '_', str_replace( 'filter_range_filter_meta_', '', $key ) );

            $dir          = array_pop( $parts );

            $name         = implode( '_', $parts );

            $meta_query[] = array(

                'key'     => $name,

                'value'   => $value,

                'compare' => 'from' === $dir ? '>=' : '<=',

                'type'    => 'NUMERIC',

            );

            $q[ $key ]    = $value;

        }

    }

    $q['meta_query'] = $meta_query;





    //исправляем косяк wp, который для иерархических таксономий не поддерживает массив терминов в запросе

    if ( ! empty( $q['tax_query'] ) && is_array( $q['tax_query'] ) ) {

        $tax_query = $q['tax_query'];

    } else {

        $tax_query = array();

    }

    foreach ( get_taxonomies( array(), 'objects' ) as $taxonomy => $t ) {

        if ( $t->query_var && empty( $q[ $t->query_var ] ) && ! empty( $_REQUEST[ $t->query_var ] )

            && is_array( $_REQUEST[ $t->query_var ] )

            && ! empty( $t->rewrite['hierarchical'] )

        ) {

            $terms       = array_map( 'wp_basename', $_REQUEST[ $t->query_var ] );

            $tax_query[] = array(

                'taxonomy' => $taxonomy,

                'terms'    => $terms,

                'field'    => 'slug',

            );

        }

    }

    $q['tax_query'] = $tax_query;



} );



if ( ! function_exists( 'goodini_regular_price_field' ) ) {

    function goodini_regular_price_field() {

        return 'price';

    }

}



if ( ! function_exists( 'goodini_sale_price_field' ) ) {

    function goodini_sale_price_field() {

        return 'price-sale';

    }

}



if ( ! function_exists( 'goodini_price_fields' ) ) {

    function goodini_price_fields() {

        return [goodini_sale_price_field(), goodini_regular_price_field()];

    }

}



// регистрируем доп переменные для фильтров

add_filter( 'query_vars', function ( $qvars ) {

    if ( ! get_theme_support( 'goodini-store' ) ) {

        return $qvars;

    }

    $qvars[] = 'price_from';

    $qvars[] = 'price_to';

    $qvars[] = 'sort';

    $qvars[] = 'posts_per_page';



    return $qvars;

} );



// меняем сложные запросы

add_filter( 'posts_clauses', function ( $clauses, $query ) {

    if ( ! get_theme_support( 'goodini-store' ) ) {

        return $clauses;

    }

    $qv = &$query->query_vars;

    if ( is_admin() ) {

        return $clauses;

    }

    global $wpdb;

    $orderby = false;

    if ( ! empty( $qv['sort'] ) ) {

        list( $orderby, $order ) = explode( '_', $qv['sort'] );

        if ( ! is_string( $order ) || empty( $order ) ) {

            $order = 'DESC';

        }



        if ( 'ASC' === strtoupper( $order ) ) {

            $order = 'ASC';

        } else {

            $order = 'DESC';

        }

        if ( ! in_array( $orderby, [ 'price', 'title' ] ) ) {

            $orderby = '';

        }

        if ( 'title' === $orderby ) {

            $orderby = "$wpdb->posts.post_title";

        }

        if ( $orderby ) {

            $clauses['orderby'] = "$orderby $order";

        }

    }



    if ( ! empty( $qv['price_from'] ) || ! empty( $qv['price_to'] ) || 'price' === $orderby ) {

        $join = (empty( $qv['price_from'] ) && empty( $qv['price_to'] )) ? 'LEFT JOIN' : 'INNER JOIN';

        $table_query = goodini_product_price_table();

        $join_query = " $join ($table_query) `price_table` ON ( `price_table`.ID = $wpdb->posts.ID )";



        $clauses['join'] .= $join_query;



        $where = '';

        if ( ! empty( $qv['price_from'] ) ) {

            $where .= $wpdb->prepare( " AND (`price_table`.price >= %d ) ",

                $qv['price_from'], $qv['price_from'] );

        }

        if ( ! empty( $qv['price_to'] ) ) {

            $where .= $wpdb->prepare( " AND (`price_table`.price <= %d ) ",

                $qv['price_to'], $qv['price_to'] );

        }



        $clauses['where'] .= $where;

    }



    return $clauses;

}, 10, 2 );



/**

 *

 * @return string SQL price table query.

 */

function goodini_product_price_table() {

    global $wpdb;



    $price_fields = goodini_price_fields();



    $main_table = 'main_table';

    $tables = "(SELECT DISTINCT post_id FROM $wpdb->postmeta )`$main_table`";

    $price_queries = [];



    foreach ( $price_fields as $price_field ) {

        $table       = $price_field . '_table';

        $price_queries[] = "NULLIF(`$price_field`,'')";

        $tables .= " LEFT JOIN  (SELECT post_id, meta_value as `$price_field` FROM $wpdb->postmeta WHERE meta_key = '$price_field') `$table` USING(post_id)";

    }



    $price_query = implode(',', $price_queries);

    return "SELECT `post_id` as ID, CAST(COALESCE($price_query) AS SIGNED) as `price` FROM $tables";

}



if ( ! function_exists( 'product_price' ) ) {

    function product_price( $product_id ) {

        $price_fields = goodini_price_fields();

        $price      = '';

        foreach ($price_fields as $price_field) {

            $cur_price      = get_post_meta( $product_id, $price_field, 1 );

            if ('' === $cur_price) {

                continue;

            }

            if ('' === $price) {

                $price = floatval( $cur_price);

            } elseif ( floatval( $cur_price) < $price ) {

                $price = floatval( $cur_price);

            }

        }



        return $price;

    }

}



/**

 * Return min and max value in wp_postmeta.

 *

 * @param array|null $posts_id Ids of posts that should be used in query

 *

 * @return array

 * @global wpdb      $wpdb

 */

function goodini_prices( $posts_id = null ) {



    global $wpdb;



    $price_table = goodini_product_price_table();



    $sql = "

	SELECT `price_table`.price 

	FROM {$wpdb->posts} 

    LEFT JOIN ($price_table) `price_table` ON ( `price_table`.ID = $wpdb->posts.ID )

    WHERE {$wpdb->posts}.post_type = 'catalog' AND {$wpdb->posts}.post_status = 'publish'

    ";



    if ( ! empty( $posts_id ) ) {

        $sql .= " AND {$wpdb->posts}.ID IN ('" . implode( "','", array_map( 'intval', $posts_id ) ) . "')";

    }



    return $wpdb->get_col( $sql );

}



if ( ! function_exists( 'goodini_price_filter' ) ) {

    // Создание фильтра из диапазона чисел

    function goodini_price_filter( $c_prices ) {

	

        // Максимальная и минималная цена у товаров

        $c_price_min = min( $c_prices );

        $c_price_max = max( $c_prices );



        echo '<div class="filter_element filter-price active">

                    <div class="filter_element__heading"><svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24"><path d="M2.7 6.9h0c-.5.5-.5 1.3 0 1.8l8.4 8.4c.4.4 1 .4 1.4 0l8.4-8.4c.5-.5.5-1.3 0-1.8h0c-.5-.5-1.3-.5-1.8 0l-7.3 7.3-7.3-7.3c-.5-.4-1.3-.4-1.8 0z"/></svg>Цена</div>

                    <div class="filter_element__content">';

        echo '<label>

                    <span class="filter-price_from"><input type="number" name="price_from" value="'

            . get_query_var( 'price_from' ) . '" data-default="' . $c_price_min . '" placeholder="' . $c_price_min

            . '" min="' . $c_price_min . '" max="' . $c_price_max . '" /></span>

                    <span class="filter-price_to"><input type="number" name="price_to" value="'

            . get_query_var( 'price_to' ) . '" placeholder="' . $c_price_max . '" min="' . $c_price_min

            . '" data-default="' . $c_price_max . '" max="' . $c_price_max . '" /></span>

                 </label>';

        echo '</div></div>';

    }

}





if ( ! function_exists( 'goodini_range_filter' ) ) {

    // Создание фильтра из диапазона чисел

    function goodini_range_filter( $name, $param, $options, $class_filter = "", $step = 1 ) {

        // Максимальная и минималная цена у товаров

        $min   = min( $options ) ?: '0';

        $max   = max( $options );

		$from_name = 'price' === $param ? 'price_from' : "filter_range_{$param}_from";

		$to_name = 'price' === $param ? 'price_to' : "filter_range_{$param}_to";

        $c_min = get_query_var( $from_name );

        $c_max = get_query_var( $to_name );

        echo <<<EOL

<div class="filter_element filter_range $class_filter">

    <div class="filter_element__heading"><svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24"><path d="M2.7 6.9h0c-.5.5-.5 1.3 0 1.8l8.4 8.4c.4.4 1 .4 1.4 0l8.4-8.4c.5-.5.5-1.3 0-1.8h0c-.5-.5-1.3-.5-1.8 0l-7.3 7.3-7.3-7.3c-.5-.4-1.3-.4-1.8 0z"/></svg>$name</div>

    <div class="filter_element__content">

        <label>

            <span class="range-slider-from"><input type="number" name="$from_name" value="$c_min" data-default="$min" placeholder="$min" min="$min" max="$max" /></span>

            <span class="range-slider-to"><input type="number" name="$to_name" value="$c_max" placeholder="$max" min="$min" data-default="$max" max="$max" /></span>

        </label>

        <span class="range-slider" data-min="$min" data-max="$max" data-step="$step"></span>

    </div>

</div>

EOL;

    }

}





/**

 * Count appearance number of each value from custom field. Return object. Keys

 * are presenting value of the field. Value is object {meta_value=>'value of the field',

 * 'num'=>'number of appearance'}.

 *

 * @param string $post_type

 * @param string $metafield Name of custom field

 * @param int[]  $posts     ID of the posts to search

 *

 * @return array

 * @global wpdb  $wpdb

 */

function goodini_values_of_metafield( $post_type, $metafield, $posts = null ) {

    global $wpdb;

//    $metafield = addslashes($metafield);



    $where_clause = "WHERE 1=1";



    if ( $posts ) {

        $posts_to_search_string = implode( ',', array_map( 'intval', $posts ) );

        $where_clause           .= " AND t4.ID IN ( $posts_to_search_string )";

    }



    $where_clause .= $wpdb->prepare( " AND t4.post_status = 'publish' AND t4.post_type = %s AND t5.meta_key = %s",

        $post_type, $metafield );



//    echo $where_clause;

//    wp_die();

    $result = [];

    $array = $wpdb->get_results( "SELECT t5.meta_value, COUNT(1) as num

        FROM $wpdb->posts AS t4

        INNER JOIN $wpdb->postmeta AS t5 ON t4.ID=t5.post_id

        $where_clause

        GROUP BY t5.meta_value", OBJECT_K );



    foreach ($array as $key => $value) {

        if (0 === strpos($key, 'a:')) {

            $data = maybe_unserialize($key);

            if (is_array($data)) {

                foreach ($data as $key) {

                    $result[$key] = ($result[$key] ?? 0) + $value->num;

                }

            }

        } else {

            $result[$key] = ($result[$key] ?? 0) + $value->num;

        }

    }



    return $result;

}



function goodini_query_var_to_array($param) {

    $value = get_query_var( $param ) ?: ( $_REQUEST[ $param ] ?? '' );

    if (is_array($value)) {

        return $value;

    }

    if (!is_string($value)) {

        return [];

    }

    if ( strpos( $value, '+' ) !== false ) {

        return preg_split( '/[+]+/', $value );

    } else {

        return preg_split( '/[,]+/', $value );

    }

}



if ( ! function_exists( 'goodini_radio_filter' ) ) {

    // Создание фильтра из радиокнопок

    function goodini_radio_filter( $name, $param, $options, $class_filter = "" ) {

        if ( $name ) {

            echo '<div class="filter_element filter_radio radio_btn_format' . $class_filter . '">

                <div class="filter_element__heading"><svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24"><path d="M2.7 6.9h0c-.5.5-.5 1.3 0 1.8l8.4 8.4c.4.4 1 .4 1.4 0l8.4-8.4c.5-.5.5-1.3 0-1.8h0c-.5-.5-1.3-.5-1.8 0l-7.3 7.3-7.3-7.3c-.5-.4-1.3-.4-1.8 0z"/></svg>'

                . $name . '</div>

                <div class="filter_element__content">';

        }



        $selected = get_query_var( $param ) ?: ( $_REQUEST[ $param ] ?? '' );

        for ( $i = 0; $i < count( $options ); $i ++ ) {

            $option = $options[ $i ];

            if ( empty( $option ) ) {

                continue;

            }

            if ( ! is_array( $option ) ) {

                $option = [

                    'value' => $option,

                    'label' => $option,

                ];

            }

            $option['value'] = strval( $option['value'] );

            $on              = ( $option['value'] === $selected ? ' checked' : '' );

            echo '<label><span class="ui-radio__name">' . $option['label']

                . '</span><input type="radio" class="ui-radio__input" name="' . $param . '" value="' . $option['value']

                . '"' . $on . '><span class="ui-radio__box ui-radio__box_list"></span></label>';

        }

        if ( $name ) {

            echo '</div></div>';

        }

    }

}



if ( ! function_exists( 'goodini_select_filter' ) ) {

    // Создание фильтра из радиокнопок

    function goodini_select_filter( $name, $param, $options, $class_filter = "" ) {

        if ( $name ) {

            echo '<div class="filter_element filter_select ' . $class_filter . '">

                    <div class="filter_element__heading"><svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24"><path d="M2.7 6.9h0c-.5.5-.5 1.3 0 1.8l8.4 8.4c.4.4 1 .4 1.4 0l8.4-8.4c.5-.5.5-1.3 0-1.8h0c-.5-.5-1.3-.5-1.8 0l-7.3 7.3-7.3-7.3c-.5-.4-1.3-.4-1.8 0z"/></svg>'

                . $name . '</div>

                    <div class="filter_element__content">';

        }

        $selected = get_query_var( $param ) ?: ( $_REQUEST[ $param ] ?? '' );

        $disabled = count( $options ) <= 1 ? 'disabled' : '';

        echo "<div class='select-wrap'><select name='$param' $disabled>";

        for ( $i = 0; $i < count( $options ); $i ++ ) {

            $option = $options[ $i ];

            if ( empty( $option ) ) {

                continue;

            }

            if ( ! is_array( $option ) ) {

                $option = [

                    'value' => $option,

                    'label' => $option,

                ];

            }

            $option['value'] = strval( $option['value'] );

            $on              = ( $option['value'] === $selected ? ' selected' : '' );

            echo "<option value='{$option['value']}' $on>{$option['label']}</option>";

        }

        echo '</select></div>';

        if ( $name ) {

            echo '</div></div>';

        }

    }

}



if ( ! function_exists( 'goodini_checkbox_filter' ) ) {

    // Создание фильтра из чекбоксов

    function goodini_checkbox_filter( $name, $param, $options, $class_filter = "" ) {

        echo '<div class="filter_element filter_checkbox ' . $class_filter . '">';

        if ( $name ) {

            echo '<div class="filter_element__heading"><svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24"><path d="M2.7 6.9h0c-.5.5-.5 1.3 0 1.8l8.4 8.4c.4.4 1 .4 1.4 0l8.4-8.4c.5-.5.5-1.3 0-1.8h0c-.5-.5-1.3-.5-1.8 0l-7.3 7.3-7.3-7.3c-.5-.4-1.3-.4-1.8 0z"/></svg>'

                . $name . '</div>

                    <div class="filter_element__content">';

        }

        $selected = goodini_query_var_to_array($param);

        for ( $i = 0; $i < count( $options ); $i ++ ) {

            $option = $options[ $i ];

            if ( empty( $option ) ) {

                continue;

            }

            if ( ! is_array( $option ) ) {

                $option = [

                    'value' => $option,

                    'label' => $option,

                ];

            }

            $option['value'] = strval( $option['value'] );

            $on              = in_array( $option['value'], $selected, true ) ? ' checked' : '';



            echo '<label><span class="ui-checkbox__name">' . $option['label']

                . '</span><input type="checkbox" class="ui-checkbox__input" name="' . $param . '[]" value="'

                . $option['value'] . '"' . $on

                . '><span class="ui-checkbox__box ui-checkbox__box_list"></span></label>';

        }

        if ( $name ) {

            echo '</div>';

        }

        echo '</div>';

    }

}



if ( ! function_exists( 'goodini_toggle_filter' ) ) {

    // Создание фильтра из чекбоксов

    function goodini_toggle_filter( $param, $option ) {



        $selected = goodini_query_var_to_array($param);



        if ( ! is_array( $option ) ) {

            $option = [

                'value' => $option,

                'label' => $option,

            ];

        }

        $option['value'] = strval( $option['value'] );

        $on              = in_array( $option['value'], $selected, true ) ? ' checked' : '';



        echo '<div class="ui-toggle"><span class="ui-toggle__name">' . $option['label']

            . '</span><label><input type="checkbox" class="ui-toggle__input" name="' . $param . '[]" value="'

            . $option['value'] . '"' . $on . '><span class="ui-toggle__box"></span></label></div>';



    }

}





if ( ! function_exists( 'goodini_buttons_filter' ) ) {

    function goodini_buttons_filter() {

        $refresh_strategy = 'refresh_on_update';//тут надо изменить и поставить get_field('название опции','option')

        echo '<div class="filter_buttons ' . $refresh_strategy . '">

                    <button class="filter_button filter_search btn"><span>Применить</span></button>

                    <button class="filter_button filter_reset"><span>Сбросить</span></button>

                </div>';

    }

}



if ( ! function_exists( 'goodini_filter_navigation' ) ) {

    // Создание меню

    function goodini_filter_navigation( $name, $taxonomy, $class_filter = "" ) {

        echo '<div class="filter_element filter_navigation '.$class_filter.'">';

        if ( $name ) {

            echo '<div class="filter_element__heading">'

                . '<svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24"><path d="M2.7 6.9h0c-.5.5-.5 1.3 0 1.8l8.4 8.4c.4.4 1 .4 1.4 0l8.4-8.4c.5-.5.5-1.3 0-1.8h0c-.5-.5-1.3-.5-1.8 0l-7.3 7.3-7.3-7.3c-.5-.4-1.3-.4-1.8 0z"/></svg>'

                . $name

                . '</div>';



        }

        echo '<div class="filter_element__content">';



        add_filter( 'category_css_class', 'category_walker_add_has_children_class', 10, 4 );

        add_filter( 'category_css_class', 'category_walker_add_active_class' );

        echo '<ul>';

        wp_list_categories( [

            'taxonomy' => $taxonomy,

            'title_li' => '',

        ] );

        echo '</ul>';

        remove_filter( 'category_css_class', 'category_walker_add_has_children_class' );

        remove_filter( 'category_css_class', 'category_walker_add_active_class' );



        echo '</div>';

        echo '</div>';

    }

}



/**

 * @param string[] $css_classes

 * @param WP_Term  $category

 * @param int      $depth

 * @param array    $args

 *

 * @return string[]

 */

function category_walker_add_has_children_class( $css_classes, $category, $depth, $args ) {

    if ( ! empty( $args['depth'] ) && $depth + 1 >= $args['depth'] ) {

        return $css_classes;

    }

    $children = get_term_children( $category->term_id, $category->taxonomy );

    if ( ! is_wp_error( $children ) && ! empty( $children ) ) {

        $css_classes[] = 'has_children';

    }



    return $css_classes;

}



/**

 * @param string[] $css_classes

 *

 * @return string[]

 */

function category_walker_add_active_class( $css_classes ) {

    if ( array_intersect( $css_classes, array( 'current-cat', 'current-cat-ancestor' ) ) ) {

        $css_classes[] = 'active';

    }



    return $css_classes;

}





/**

 * Fabric function.

 *

 * @param array{post_type: string, title:string, class: string, tax: string, acf:string, step: int, type: string, parent: int, object_ids: array<int>, empty: string} $props

 */

function goodini_filter_field( $props ) {

    $default = array(

        'post_type' => 'catalog',

        'title'     => '',

        'class'     => '',

        'tax'       => '',

        'acf'       => '',

        'step'      => 1,

        'type'      => 'checkbox',

        'empty'     => '',

    );



    $props   = wp_parse_args( $props, $default );

    $options = [];

    if ( 'price' === $props['type'] ) {

        $options = goodini_prices($props['object_ids'] ?? null);

    } elseif ( $props['tax'] ) {

        $args = array_diff_key($props, $default);

        $args['taxonomy'] = $props['tax'];



        $options = get_terms( $args );



        $options = array_map( function ( $term ) {

            return [

                'value' => $term->slug,

                'label' => $term->name,

            ];

        }, $options );

        $options = array_values( $options );



    } elseif ( $props['acf'] ) {

        $cur_field = acf_get_field( $props['acf'] );

        if ( $cur_field ) {

            switch ( $cur_field['type'] ) {

                case 'taxonomy':

                    $props['tax'] = $cur_field['taxonomy'];

                    goodini_filter_field( $props );



                    return;



                case 'true_false':

                    $options[] = [

                        'value' => 1,

                        'label' => 'Да',

                    ];

                    break;



                default:

                    if ( ! empty( $cur_field['choices'] ) ) {

                        foreach ( $cur_field['choices'] as $key => $label ) {

                            $options[] = [

                                'value' => $key,

                                'label' => $label,

                            ];

                        }

                    }

            }

        }

        $used = array_keys( goodini_values_of_metafield(

            $props['post_type'],

            $props['acf'],

            $props['object_ids'] ?? null

        ) );

        if ( $options ) {

            $options = array_values(array_filter( $options, function ( $option ) use ( $used ) {

                return in_array( $option['value'], $used, true );

            } ));

        } else {

            $options = $used;

        }

    }



    if ( count( $options ) < 1 ) {

        return;

    }

    if ($props['empty']) {

        array_unshift($options, [

            'value' => '',

            'label' => $props['empty'],

        ]);

    }

    $param = $props['tax'] ? $props['tax'] : 'filter_meta_' . $props['acf'];

    switch ( $props['type'] ) {

        case 'checkbox':

            goodini_checkbox_filter( $props['title'], $param, $options, $props['class'] );

            break;

        case 'radio':

            goodini_radio_filter( $props['title'], $param, $options, $props['class'] );

            break;

        case 'select':

            goodini_select_filter( $props['title'], $param, $options, $props['class'] );

            break;

        case 'toggle':

            echo '<div class="ui-toggle-list">';

            foreach ( $options as $option ) {

                goodini_toggle_filter( $param, $option );

            }

            echo '</div>';

            break;

        case 'range':

            if ( count( $options ) < 2 ) {

                return;

            }

            goodini_range_filter( $props['title'], $param, $options, $props['class'], $props['step'] );

            break;

        case 'price':

            if ( count( $options ) < 2 ) {

                return;

            }

            goodini_range_filter( $props['title'], 'price', $options, $props['class'], $props['step'] );

            break;

    }



}