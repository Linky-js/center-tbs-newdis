<?php 
// Подключаем ядро WP
require_once(__DIR__ . '../../../../../wp-load.php');

// Получаем JSON через POST
$json = file_get_contents('php://input');
$post = json_decode($json, true);

// Проверяем есть ли у нас POST данные
if (isset($post) && !empty($post)) {

    // Получение HTML корзины
    if ($post['template'] === 'basket') {
        // Подключаем шаблон товара в корзине
        echo get_template_part('goodini-basket/templates/basket');
    }

    // Получение HTML товара для корзины
    if ($post['template'] === 'item') {
        $count = $post['count'];
        $variation = $post['variation'];
        // Создаем запрос WP
        $query = new WP_Query(array(
            'post_type' => 'catalog',
            'posts_per_page' => -1,
            'post__in'  => [$post['id']]
        ));
        // print_r($query->posts[0]);
        while ($query->have_posts()) { $query->the_post();
            // Подключаем шаблон товара в корзине
            echo get_template_part('goodini-basket/templates/item');
        } wp_reset_postdata();
    }

    // Получаем секция оформления заказа
    if ($post['template'] === 'making-order') {
        echo get_template_part('goodini-basket/templates/making-order');
    }

    if ($post['pay'] === 'sberbank') {
        echo get_template_part('goodini-basket/pays/sberbank');
    }

} 
die();