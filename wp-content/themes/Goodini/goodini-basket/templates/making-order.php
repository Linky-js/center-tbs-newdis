<?php if (get_field('gc_pay', 'option')) { ?>

    <?php // Переход на страницу оформления заказа 
    ?>
    <div class="making-order__gc-inner">
        <div class="old-amoint-goodini-basket">
            <div class="text-old-amount__gb">Без учета скидок:</div> <del class="old-amount__gb"></del>
        </div>
        <div class="amount-goodini-basket">
            <div class="text-amount__gb">Общая сумма:</div>
            <div class="amount__gb"></div>
        </div>
        <a href="<?php the_permalink(get_field('gc_order-page', 'option')); ?>" class="btn">
            <span>
                Перейти к оформлению
            </span>
        </a>
    </div>


<?php } else { ?>

    <?php // Обычная форма отправки почты 
    ?>
    <div class="form form-style-1 hideLabels form__gb">
        <div class="form-header">
            <div class="form-head">
                Оформить заказ
            </div>
        </div>
        <form method="POST" class="form__gb form_block" enctype="multipart/form-data">
            <div class="hidden"><input type="text" name="e-mail"></div>

            <div class="form-group animate-top form-mini">
                <input type="text" name="name1" class="form-control required">
                <label>Ваше имя</label>
            </div>

            <div class="form-group animate-top form-mini">
                <input type="tel" name="phone" class="form-control required inp">
                <label>Ваш телефон</label>
            </div>

            <div class="form-group animate-top form-mini">
                <input type="email" name="email" class="form-control required">
                <label>Ваш e-mail</label>
            </div>

            <div class="form-group animate-top form-mini">
                <input type="text" name="time" class="form-control">
                <label>Дата и время доставки</label>
            </div>

            <div class="form-group animate-top">
                <textarea type="text" name="address" class="form-control" rows="3"></textarea>
                <label>Адрес</label>
            </div>

            <div class="form-group animate-top">
                <textarea type="text" name="textarea" class="form-control" rows="3"></textarea>
                <label>Пожелания</label>
            </div>

            <div class="button animate-top">
                <button type="submit" name="send" class="btn disabled" data-anim="ripple"><span>Оформить</span></button>
            </div>

        </form>
    </div>

<?php } ?>