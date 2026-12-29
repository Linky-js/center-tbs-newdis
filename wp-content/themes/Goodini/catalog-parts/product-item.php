<?php

// 	КАРТОЧКА ТОВАРА 



$image = get_field('image')[0];					// Картинка

$intro = get_field('intro');					// Краткое описание

$desc = get_field('desc');						// О товаре

$specifications = get_field('specifications');	// Характеристики

$price = get_field('price');					// Цена

$price_sale = get_field('price-sale');			// Цена со скидкой

$price_name = get_field('price-name');			// Единица измерения или валюта

$price_start = get_field('price-start');		// Цена "от"?



// Что отображать в кратком описании

if ($intro) {

	$text = $intro;
} elseif ($desc) {

	$text = $desc;
} elseif ($specifications) {

	$text = $specifications;
} else {

	$text = "";
}



//	Коллбек единицы измерения

if ($price_name) {

	$price_name_val = '&nbsp;' . $price_name;
} else {

	$price_name_val = '&nbsp;&#8381;';
}



//	Если цена ОТ

$price_start_val = '';

if ($price_start) {

	$price_start_val = 'от ';
}



//	Как открывать карточку

// 	Открывать во всплывающем окне

if ($click == 'popup') {

	$click_start = 'div';

	$click_end = 'div';

	$click_class = 'cart-popup';

	// 	Открывать как страницу

} else {

	$click_start = 'a href="' . get_permalink(get_the_ID()) . '"';

	$click_end = 'a';

	$click_class = '';
}



// Глобальные настройки товаров

$main_setting_products = get_field('main_setting-products', 'option');

$main_setting_products_style = $main_setting_products['style'];

$main_setting_products_imgsize = $main_setting_products['imgsize'];



if (in_array('center', $main_setting_products_style)) {

	$class_center = "ct";
}

?>

<<?php echo $click_start; ?> class="card-item">

	<div class="cart autoheight <?php echo $click_class; ?> " data-cart="cart-wrap-<?php echo get_the_ID(); ?>">

		<div class="image">

			<img

				class="lazy"

				src="<?php echo $image['sizes']['item-circle']; ?>"

				alt="<?php echo $head; ?>">

			<div class="labels">

				<?php if ($price_sale) { ?>

					<span class="sale">Акция</span>

				<?php } ?>

			</div>

		</div>

		<div class="body <?php echo $class_center; ?>">

			<div class="name">

				<?php the_title(); ?>

			</div>

			<?php if ($text && !in_array('intro-off', $main_setting_products_style)) { ?>

				<div class="intro">

					<?php echo $text; ?>

				</div>

			<?php } ?>

			<?php //get_template_part('catalog-parts/card-parameters');
			?>



			<?php if (!in_array('price-off', $main_setting_products_style)) { ?>

				<?php if ($price_sale || $price) { ?>

					<div class="price">

						<?php echo $price_start_val; // цена от 
						?>

						<?php if ($price_sale) { ?>

							<span><?php echo number_format($price_sale, 0, '', '&nbsp;'); ?></span><? echo $price_name_val; ?>

							<del><?php echo number_format($price, 0, '', '&nbsp;'); ?><? echo $price_name_val; ?></del>

						<?php } else { ?>

							<span><?php echo number_format($price, 0, '', '&nbsp;'); ?></span><? echo $price_name_val; ?>

						<?php } ?>

					</div>

					<div class="button">

						<button class="goodini-addtocart btn" data-id="<?php echo get_the_id(); ?>" id="<?php echo get_the_id(); ?>">

							<span>В корзину</span>

						</button>

					</div>

				<?php } else { ?>

					<div class="price">

						<span class="noprice">цена по запросу</span>

					</div>

					<div class="button">

						<button class="btn" data-fancybox="" data-src="#popup-call" data-formtitle="Оставить заявку" data-formdesk="Оставьте свой номер - наш специалист перезвонит в ближайшее время" data-formtextarea="" data-formbtn="Отправить" data-pagetitle="<?php the_title(); ?>">

							<span>Оставить заявку</span>

						</button>

					</div>

				<?php } ?>

			<?php } ?>



		</div>

	</div>

</<?php echo $click_end; ?>>