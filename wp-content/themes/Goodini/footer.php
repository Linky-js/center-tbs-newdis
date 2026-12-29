<?php
/*
	==============================

	УВАЖАЕМЫЕ РАЗРАБОТЧИКИ!
	Добавляйте код, в том числе: <meta>, метрику, аналитику и прочее, через админку "Код / Виджеты"

	==============================
*/
?>
<?php get_template_part('blocks/block', 'footer'); ?>

<div class="scrollup"><span class="icon"><svg xmlns="http://www.w3.org/2000/svg" xmlns:xlink="http://www.w3.org/1999/xlink" version="1.1" width="24" height="24" viewBox="0 0 24 24">
			<path d="M13,20H11V8L5.5,13.5L4.08,12.08L12,4.16L19.92,12.08L18.5,13.5L13,8V20Z" />
		</svg></span><span class="tooltip">Наверх</span>
</div>

<svg class="instagram-gradient">
	<linearGradient gradientUnits="userSpaceOnUse" x1="42.967" y1="469.03" x2="469.033" y2="42.963">
		<stop offset="0" stop-color="#ffd600" />
		<stop offset=".5" stop-color="#ff0100" />
		<stop offset="1" stop-color="#d800b9" />
	</linearGradient>
	<linearGradient gradientUnits="userSpaceOnUse" x1="163.042" y1="348.955" x2="348.953" y2="163.044">
		<stop offset="0" stop-color="#ff6400" />
		<stop offset=".5" stop-color="#ff0100" />
		<stop offset="1" stop-color="#fd0056" />
	</linearGradient>
	<linearGradient gradientUnits="userSpaceOnUse" x1="370.928" y1="141.069" x2="414.374" y2="97.623">
		<stop offset="0" stop-color="#f30072" />
		<stop offset="1" stop-color="#e50097" />
	</linearGradient>
</svg>

</div> <?php // конец .page-frame 
		?>

<?php

// Иконка редактирования страницы
if (is_user_logged_in()) {
	if (is_tax()) {
		edit_tag_link('<svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 512 512"><path d="M153.28 448.644L512 89.925 422.075 0 63.356 358.718l-50.86 123.045H.17v29.828L0 512l.64-.266h436.104v-29.97H73.153l80.128-33.12zm268.794-406.26l47.54 47.54-45.983 45.984-47.54-47.54 45.983-45.984zM354.9 109.56l47.54 47.54-22.546 22.546-47.54-47.54L354.9 109.56zm-43.74 43.74l47.54 47.54-205.314 205.312-47.54-47.54L311.16 153.3zM86.364 381.513l44.122 44.122-75.208 31.086 31.086-75.208zm184.544 30.847h160.844v29.97H270.908z"/></svg>', '<button id="edit-button">', '</button>');
	} else {
		edit_post_link('<svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 512 512"><path d="M153.28 448.644L512 89.925 422.075 0 63.356 358.718l-50.86 123.045H.17v29.828L0 512l.64-.266h436.104v-29.97H73.153l80.128-33.12zm268.794-406.26l47.54 47.54-45.983 45.984-47.54-47.54 45.983-45.984zM354.9 109.56l47.54 47.54-22.546 22.546-47.54-47.54L354.9 109.56zm-43.74 43.74l47.54 47.54-205.314 205.312-47.54-47.54L311.16 153.3zM86.364 381.513l44.122 44.122-75.208 31.086 31.086-75.208zm184.544 30.847h160.844v29.97H270.908z"/></svg>', '<button id="edit-button">', '</button>', get_queried_object_id());
	}
}

// $building_rows  - массив названий используемых секций
$building_rows = array();
if (is_array(get_field('building'))) {
	foreach (get_field('building') as $building_row):
		$building_rows[] = $building_row['acf_fc_layout'];
	endforeach;
}

// Всплывающие окна
get_template_part('blocks/block', 'popup');

// Виджет Бомбочка
if (in_array("widget-bomb", get_field('widgets', 'option'))) {
	get_template_part('widgets/widget', 'bomb');
}

// Виджет WhatsApp
if (in_array("widget-wa", get_field('widgets', 'option'))) {
	get_template_part('widgets/widget', 'whatsapp');
}

// Предупреждения
$arr_IPs = explode(", ", get_field('error-msg', 'option')); // Список IP
if (in_array($_SERVER['REMOTE_ADDR'], $arr_IPs)) {
	get_template_part('template-parts/warning');
}

// Стрелки слайдера
$sliderBtnLeft  = get_field('slider-btns', 'option')['prev'];
$sliderBtnRight = get_field('slider-btns', 'option')['next'];

?>


<!-- SCRIPTS_dev -->
<script>
	// SVG стрелки слайдеров
	const sliderBtnLeft = <?php echo $sliderBtnLeft ? '\'' . $sliderBtnLeft . '\'' : '\'<svg viewBox="0 0 24 24"><path d="M20,11V13H8L13.5,18.5L12.08,19.92L4.16,12L12.08,4.08L13.5,5.5L8,11H20Z" /></svg>\''; ?>;
	const sliderBtnRight = <?php echo $sliderBtnRight ? '\'' . $sliderBtnRight . '\'' : '\'<svg viewBox="0 0 24 24"><path d="M4,11V13H16L10.5,18.5L11.92,19.92L19.84,12L11.92,4.08L10.5,5.5L16,11H4Z" /></svg>\''; ?>;
</script>

<script src="<?php echo THEME_JS_GOODINI; ?>base.min.js?ver=1.0.4" defer></script>
<script src="<?php echo THEME_JS_GOODINI; ?>validate.min.js" defer></script>

<?
/*	==============================
	Добавляйте скрипты через wp_enqueue_script() в function.php дочерней темы
	==============================
*/
?>
<?php
// Слайдер для партнеров и клиентов
if (in_array("partners", $building_rows) || in_array("partners", get_field('sections', 'option')) || in_array("clients", $building_rows) || in_array("clients", get_field('sections', 'option'))) {
?>
	<script src="<?php echo THEME_JS_GOODINI; ?>flickity.pkgd.min.js"></script>
	<script>
		$('.logos-row .slider').flickity({
			wrapAround: !0,
			autoPlay: 2500,
			freeScroll: !0,
			lazyLoad: 3,
			prevNextButtons: !1,
			pageDots: !1
		});
	</script>
<?php } ?>

<?php echo '<script>var hashCache = "' . strrev(base64_encode($_SERVER['HTTP_HOST'])) . '";</script>'; ?>
<script>
	var inp = '<input type="hidden" name="captcha" value="<? echo md5(date('Y-m-d')); ?>">';
	$('form').append(inp);
</script>

<?php
// Слайдер для партнеров и клиентов
//if (in_array("cart", get_field('sections','option'))){
?>

<?php

// Условия оплаты
$catalog_pay          = get_field('catalog-pay', 'option');
$catalog_pay_page     = $catalog_pay['page'] ?? ""; // страница оплаты
$catalog_pay_variants = $catalog_pay['pay'] ?? []; // варианты оплаты
$catalog_pay_min      = $catalog_pay['min-order'] ?? ""; // Минимальный заказ

if ($catalog_pay_page) {
	$catalog_pay_page_link = '<a href="' . get_permalink($catalog_pay_page) . '">' . implode(', ', $catalog_pay_variants) . '</a>';
} else {
	$catalog_pay_page_link = '<span>' . implode(', ', $catalog_pay_variants) . '</span>';
}
?>

<?php //} 
?>

<!-- SCRIPTS_wp -->

<?php wp_footer(); ?>

<!-- GOODINI BASKET -->
<?php
if (in_array("cart", get_field('sections', 'option'))) { ?>
	<?php
	$gb_button_reverse = get_field('gb_button-reverse', 'option');
	$gb_coupon         = get_field('gb_coupon', 'option');
	if ($gb_coupon) {
		$coupons = array();
		while (have_rows('gb_coupons', 'option')) {
			the_row();
			$code         = get_sub_field('coupon');
			$sale         = get_sub_field('sale');
			$start        = get_sub_field('start') ? get_sub_field('start') : false;
			$end          = get_sub_field('end') ? get_sub_field('end') : false;
			$format       = "d/m/Y";
			$date_current = \DateTime::createFromFormat($format, date("d/m/Y"));
			$coupon       = [strrev(base64_encode($code)), strrev(base64_encode($sale))];
			if ($start && $end) {
				$date_start = \DateTime::createFromFormat($format, $start);
				$date_end   = \DateTime::createFromFormat($format, $end);
				if ($date_current >= $date_start && $date_current <= $date_end) {
					array_push($coupons, $coupon);
				}
			} elseif ($start) {
				$date_start = \DateTime::createFromFormat($format, $start);
				if ($date_current >= $date_start) {
					array_push($coupons, $coupon);
				}
			} elseif ($end) {
				$date_end = \DateTime::createFromFormat($format, $end);
				if ($date_current <= $date_end) {
					array_push($coupons, $coupon);
				}
			} else {
				array_push($coupons, $coupon);
			}
		}
		$coupons_json = json_encode($coupons);
	}
	?>
	<?php $min_price_order = get_field('gb_min-price', 'option'); ?>
	<?php $dostavka = get_field('gb_dostavka', 'option'); ?>
	<div class="goodini-basket" style="display: none;"></div>
	<script>
		const GB = new GoodiniBasket({
			classAddToBasket: '.goodini-addtocart',
			domain: '<?php echo home_url(); ?>',
			handler: '<?php echo get_theme_file_uri("goodini-basket/handler.php"); ?>',
			thanks: '<?php echo home_url(); ?>/thanks',
			cart: '<?php the_permalink(get_field('gb_basket', 'option')); ?>',
			currency: '<?php echo get_field('gb_currency', 'option'); ?>',
			cookieName: '<?php echo get_field('gb_cookie-name', 'option'); ?>',
			buttonAnimation: <?php echo get_field('gb_button-animation', 'option') ? 'true' : 'false'; ?>,
			buttonReverse: <?php echo $gb_button_reverse ? 'true' : 'false'; ?>,
			<?php if ($gb_button_reverse) { ?>
				buttonReverseText: '<?php echo get_field('gb_button-reverse-text', 'option'); ?>',
				classButtonReversed: '<?php echo get_field('gb_button-reverse-class', 'option'); ?>',
			<?php } ?>
			<?php if (! empty($coupons_json)) { ?>
				coupons: '<?php echo $coupons_json; ?>',
			<?php } ?>
			<?php if ($min_price_order > 0) { ?>
				minPrice: <?php echo $min_price_order; ?>,
			<?php } ?>
			<?php if (! empty($dostavka) && $dostavka > 0) { ?>
				dostavkaPrice: <?php echo $dostavka; ?>,
			<?php } ?>
		});
	</script>
<?php } ?>

<script>
	<?php
	$btn_effects = get_field('btn', 'option')['effect'];
	foreach ($btn_effects as $btn_effect) {
		$btn_effects_new[] = 'g_btn-' . $btn_effect;
	}
	$btn_effects_class = implode(' ', $btn_effects_new);
	?>
	document.querySelectorAll('.btn').forEach(el => el.className += (<?php echo '" ' . $btn_effects_class . '"'; ?>));
</script>


<!-- SCRIPTS_custom -->

<?php the_field('script-body-end', 'option'); ?>
</body>

</html>