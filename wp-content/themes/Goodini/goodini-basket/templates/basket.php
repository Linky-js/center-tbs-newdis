<div class="inner__gb">

    <div class="header-goodini-basket">
        <div class="title-basket">
            Корзина
        </div>
        <button class="clear__gb">Очистить корзину</button>
    </div>

    <div class="message-goodini-basket"></div>
   
    <div class="items__gb">
        <div class="items__gb-header">
            <div>Наименование</div>
            <div>Количество</div>
            <div>Стоимость</div>
        </div>
        <?php 
        // Если в корзине есть товары
        // Выведем их
        if (!empty($post['items'])) {
            // Создадим массив с ID товаров для запроса
            $ids = array();
            $array_item_basket = array();
            for ($i = 0; $i < count($post['items']); $i++) {
                array_push($ids, $post['items'][$i]['id']);
                $array_item_basket[$post['items'][$i]['id']] = array(
                    'count' => $post['items'][$i]['count'],
                    'variation' => $post['items'][$i]['variation']
                );
            }

            $postitems = $post['items'];

            // Создаем запрос WP
            $query = new WP_Query(array(
                'post_type' => 'catalog',
                'posts_per_page' => -1,
                'post__in'  => $ids
            ));
            while ($query->have_posts()) { $query->the_post();
                // Ищем данные для нашего товара (количество, вариация)
                $id_item = get_the_id();
                $count = $array_item_basket[$id_item]['count'];
                $variation = $array_item_basket[$id_item]['variation'];
                // Подключаем шаблон товара в корзине
                for ($i = 0; $i < count($postitems); $i++) {
                    if ((int)$postitems[$i]['id'] == (int)$id_item) {
                        $count = $postitems[$i]['count'];
                        $variation = $postitems[$i]['variation'];
                        // Подключаем шаблон товара в корзине
                        include(locate_template('goodini-basket/templates/item.php'));
                        unset($postitems[$i]['id']);
                        unset($postitems[$i]['count']);
                        unset($postitems[$i]['variation']);
                    }
                }
            } wp_reset_postdata();
            
        } ?>
    </div>
    
    <?php if (!get_field('gc_pay', 'option')) { ?>
    <div class="footer-goodini-basket">
        <div class="left-footer-goodini-basket">
            <?php if(get_field('gb_coupon', 'option')) { ?>
                <div class="message-coupon__gb"></div>
                <div class="wrapper-coupon__gb">
                    <input type="text" class="coupon__gb" placeholder="Промокод">
                    <button class="btn-coupon__gb">Применить</button>
                </div>
                <div class="active-coupons__gb"></div>
            <?php } ?>
        </div>
        <div class="right-footer-goodini-basket">
            <div class="amount-goodini-basket">
                <div class="text-amount__gb">Сумма заказа:</div> <small><del class="old-amount__gb"></del></small> <div class="amount__gb"></div>
            </div>
            <div class="skidka__gb"></div>
            <div class="dostavka__gb"></div>
            <div class="itogo__gb"></div>
        </div>
    </div>
    <?php } ?>

    <div class="basket-empty">
        <p>Корзина пуста</p>
        <a href="<?php echo get_post_type_archive_link('catalog'); ?>" class="btn">
            <span>
                Перейти в каталог
            </span>
        </a>
    </div>

</div>
<div class="making-order__gb"></div>