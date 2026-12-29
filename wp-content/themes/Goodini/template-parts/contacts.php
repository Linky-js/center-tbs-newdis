<?php
$page_ID_contacts = get_page_by_title('Контакты')->ID; // ID страницы контактов
$page_ID_current = get_the_ID(); // ID текущей страницы

$tag_title_start = '';
$tag_title_end = '';
if ($map_section) {
	$tag_title_start = '<h2>';
	$tag_title_end = '</h2>';
}

if ($page_ID_contacts == $page_ID_current) {
?>

	<section id="contacts" class="contacts-page">
		<div class="container-fluid">
			<div class="header">
				<h1><?php the_title(); ?> <?php if (is_plugin_active('multycity/multycity.php')) {
												echo do_shortcode('[city_gde]');
											} ?></h1>
			</div>
		</div>

	<?php } else { ?>

		<section id="contacts">

		<?php } ?>
		<?php
		//Инфа о офисах
		$offices = get_field('offices', 'option');
		if ($offices) {
			$offices_count = count($offices);
			if ($offices_count == 1) {
				$offices_center = $offices[0]['detail']['center'];
			}
		}



		?>
		<div class="container-fluid">
			<div class="row bor">
				<div class="col-ml-6 left-wrap">
					<div class="contacts__text">

						<?php if ($page_ID_contacts != $page_ID_current) { ?>
							<div class="header">
								<?php echo $tag_title_start; ?>
								Контакты <?php if (is_plugin_active('multycity/multycity.php')) {
												echo do_shortcode('[city_gde]');
											} ?>
								<?php echo $tag_title_end; ?>
							</div>
						<?php } ?>

						<?php if (get_field('image_company', 'option')) { ?>
							<div class="image">
								<img src="<?php echo get_field('image_company', 'option'); ?>" alt="Офис <?php echo get_bloginfo("name"); ?>" title="Офис <?php echo get_bloginfo("name"); ?>">
							</div>
						<?php } ?>

						<ul class="main-list">
							<li>
								<span class="head">Телефон</span>
								<?php echo do_shortcode('[phone]') ?>
							</li>

							<?php if ((is_plugin_active('multycity/multycity.php') && do_shortcode('[city_email]')) || get_field('email', 'option')) { ?>
								<li>
									<span class="head">Email</span>
									<?php echo do_shortcode('[email]'); ?>
								</li>
							<?php } ?>

							<li>
								<span class="head">Адреса</span>
								<?php if (is_plugin_active('multycity/multycity.php')) { ?>
									<span class="city">
										<span class="city_span" title="Изменить город">
											<?php echo do_shortcode('[city_i]') ?>
										</span>,
									</span>
								<?php } ?>
								<p>
									<?php echo do_shortcode('[adress]'); ?>
								</p>
								<? if (count($offices[0]['repeater']) > 1) { ?>
									<p><?= $offices[0]['repeater'][1]['adress'] ?></p>
								<? } ?>
							</li>

							<li>
								<span class="head">Координаты</span>
								<div class="contact_coordinate">
									<span><?php echo do_shortcode('[coordinate]'); ?></span>
									<svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24">
										<path d="M0 0h24v24H0z" fill="none" />
										<path d="M16 1H4c-1.1 0-2 .9-2 2v14h2V3h12V1zm3 4H8c-1.1 0-2 .9-2 2v14c0 1.1.9 2 2 2h11c1.1 0 2-.9 2-2V7c0-1.1-.9-2-2-2zm0 16H8V7h11v14z" />
									</svg>
									<div class="message coordinate-hover">Скопировать координаты</div>
									<div class="message coordinate-copy">Скопировано</div>
								</div>
								<? if (count($offices[0]['repeater']) > 1) { ?>
									<div class="contact_coordinate">
										<span><?= $offices[0]['repeater'][1]['coordinate'] ?></span>
										<svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24">
											<path d="M0 0h24v24H0z" fill="none" />
											<path d="M16 1H4c-1.1 0-2 .9-2 2v14h2V3h12V1zm3 4H8c-1.1 0-2 .9-2 2v14c0 1.1.9 2 2 2h11c1.1 0 2-.9 2-2V7c0-1.1-.9-2-2-2zm0 16H8V7h11v14z" />
										</svg>
										<div class="message coordinate-hover">Скопировать координаты</div>
										<div class="message coordinate-copy">Скопировано</div>
									</div>
								<? } ?>
							</li>

							<?php if (get_field('adress-stock', 'option')) { ?>
								<li>
									<span class="head">Склад</span>
									<?php the_field('adress-stock', 'option') ?>
								</li>

								<li>
									<span class="head">Координаты</span>
									<div class="contact_coordinate">
										<span><?php the_field('coordinate-stock', 'option') ?></span>
										<svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24">
											<path d="M0 0h24v24H0z" fill="none" />
											<path d="M16 1H4c-1.1 0-2 .9-2 2v14h2V3h12V1zm3 4H8c-1.1 0-2 .9-2 2v14c0 1.1.9 2 2 2h11c1.1 0 2-.9 2-2V7c0-1.1-.9-2-2-2zm0 16H8V7h11v14z" />
										</svg>
										<div class="message coordinate-hover">Скопировать координаты</div>
										<div class="message coordinate-copy">Скопировано</div>
									</div>
								</li>
							<?php } ?>

							<?php if (get_field('adress-factory', 'option')) { ?>
								<li>
									<span class="head">Производство</span>
									<?php the_field('adress-factory', 'option') ?>
								</li>

								<li>
									<span class="head">Координаты</span>
									<div class="contact_coordinate">
										<span><?php the_field('coordinate-factory', 'option') ?></span>
										<svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24">
											<path d="M0 0h24v24H0z" fill="none" />
											<path d="M16 1H4c-1.1 0-2 .9-2 2v14h2V3h12V1zm3 4H8c-1.1 0-2 .9-2 2v14c0 1.1.9 2 2 2h11c1.1 0 2-.9 2-2V7c0-1.1-.9-2-2-2zm0 16H8V7h11v14z" />
										</svg>
										<div class="message coordinate-hover">Скопировать координаты</div>
										<div class="message coordinate-copy">Скопировано</div>
									</div>
								</li>
							<?php } ?>

							<?php if (do_shortcode('[phone_second]')) { ?>
								<li>
									<span class="head">Телефон (доп.)</span>
									<?php echo do_shortcode('[phone_second]') ?>
								</li>
							<?php } ?>

							<?php if (get_field('mode', 'option')) { ?>
								<li>
									<span class="head">Режим работы</span>
									<?php the_field('mode', 'option') ?>
								</li>
							<?php } ?>

							<?php if (get_field('in', 'option') || get_field('yt', 'option') || get_field('tg', 'option') || get_field('vk', 'option') || get_field('zen', 'option')) { ?>
								<li class="soc-block">
									<span class="head">Мы в соц.сетях</span>
									<?php get_template_part('template-parts/social-icons'); ?>
								</li>
							<?php } ?>

							<?php if (get_field('wa', 'option') || get_field('viber', 'option') || get_field('skype', 'option') || get_field('icq', 'option')) { ?>
								<li class="soc-block">
									<span class="head">Пишите нам</span>
									<?php get_template_part('template-parts/messenger-icons'); ?>
								</li>
							<?php } ?>

							<?php if (is_plugin_active('multycity/multycity.php')) { ?>
								<li class="full-width">
									<span class="head">Внимание</span>
									Пожалуйста, <strong>не приезжайте без предварительной записи,</strong> мы не сможем вас принять, поскольку время встреч расписано минимум на 3 дня вперед. Звоните или оставляйте заявку, наши маркетологи обязательно ответят на все ваши вопросы и назначат дату встречи.
								</li>
							<?php } ?>

						</ul>

						<div class="button">
							<button data-src="#popup-call" class="btn" data-fancybox="" data-formtitle="Оставить сообщение" data-formdesk="У Вас есть вопросы, предложения или пожелания? Напишите их нам" data-formtextarea="Ваше сообщение" data-formbtn="Отправить сообщение" data-pagetitle="Контакты">
								<span>Оставить сообщение</span>
							</button>
						</div>

						<?php if (get_field('note', 'option')) { ?>
							<div class="note">
								<?php the_field('note', 'option') ?>
							</div>
						<?php } ?>

					</div>
				</div>
				<?php if (empty($map_off)) { ?>
					<div class="col-ml-6 right-wrap">
						<div class="contacts__map">
							<div id="map-<?php echo $map_i; ?>" class="map-wrapper">

								<?php
								if (is_user_logged_in()) {
									if ($offices && empty($offices_center)) { ?>
										Внесите координаты в пункте "Центр карты филиалов" в разделе <a href="<?php echo home_url() ?>/wp-admin/admin.php?page=acf-options-kontakty" target="_blank">Контакты</a>
								<?php }
								} ?>

								<?php if (get_field('map-custom', 'option')) {
									the_field('map-custom', 'option');
								} ?>

							</div>
						</div>
					</div>
				<?php } ?>
			</div>
		</div>

		<?php
		/*
		if ($offices) {
			while (have_rows('offices', 'option')) : the_row();

				$detail = get_sub_field('detail');
				//плагин активен(считаем, что больше таких функций нет, на самом деле нам без разницы откуда берется
				// функция city_lat) и задано поле $detail['city'].
				if (function_exists('city_lat') && !empty($detail['city'])) {
					// не наш город
					if ($detail['city'] !== city_lat()) {
						continue;
					}
				}
		?>
				<div class="container-fluid">
					<div class="offices">
						<div class="header-offices">
							Филиалы
						</div>
						<?php
						$repeater = get_sub_field('repeater');
						$repeater_count = count($repeater);

						switch (0) {
							case ($repeater_count - 1):
							case ($repeater_count - 2):
								$repeater_col = '2';
								break;
							case ($repeater_count - 3):
								$repeater_col = '3';
								break;
							case ($repeater_count - 4):
								$repeater_col = '4';
								break;
							case ($repeater_count % 5):
							case (($repeater_count + 1) % 5):
								$repeater_col = '5';
								break;
							case ($repeater_count % 4):
							case (($repeater_count + 1) % 4):
								$repeater_col = '4';
								break;
							case ($repeater_count % 3):
							case (($repeater_count + 1) % 3):
								$repeater_col = '3';
								break;
							case ($repeater_count % 2):
							case (($repeater_count + 1) % 2):
								$repeater_col = '2';
								break;
						}
						?>
						<div class="offices-wrap count-<?php echo $repeater_count; ?> office-col-<?php echo $repeater_col; ?>">
							<style>
								#contacts .offices-wrap {
									--count-office: <?php echo $repeater_col; ?>;
								}
							</style>
							<?php
							//print("<pre>".print_r($detail,true)."</pre>");
							while (have_rows('repeater')) : the_row();
								$department = get_sub_field('department');
								$adress = get_sub_field('adress');
								$phone = get_sub_field('phone');
								$email = get_sub_field('email');
								$mode = get_sub_field('mode');
								//$coordinate = get_sub_field('coordinate');
								$find = get_sub_field('find');
								$image = get_sub_field('images');

							?>
								<div class="office-item">
									<div class="office-item-wrap autoheight">
										<?php if ($department) { ?>
											<div class="department">
												<?php echo $department; ?>
											</div>
										<?php } ?>

										<?php if ($adress) { ?>
											<div class="adress">
												<?php echo $adress; ?>
											</div>
										<?php } ?>

										<?php if ($find) { ?>
											<div class="find">
												<?php echo $find; ?>
											</div>
										<?php } ?>

										<?php if ($phone) { ?>
											<div class="phone">
												<?php echo $phone ? '<a href="tel:+7' . substr(preg_replace('#[^\d]#', '', $phone), 1) . '" class="phone-content">' . get_sub_field('phone') . '</a>' : ''; ?>
											</div>
										<?php } ?>

										<?php if ($mode) { ?>
											<div class="mode">
												<?php echo $mode; ?>
											</div>
										<?php } ?>

										<?php if ($email) { ?>
											<div class="email">
												<a href="mailto:<?php echo $email; ?>"><?php echo $email; ?></a>
											</div>
										<?php } ?>

										<?php if ($coordinate) { ?>
											<div class="coordinate">
												<?php echo $coordinate; ?>
											</div>
										<?php } ?>

										<?php if ($image) { ?>
											<div class="image">
												<a href="<?php echo $image; ?>" data-fancybox>Офис на фото</a>
											</div>
										<?php } ?>
									</div>
								</div>
							<?php
							endwhile;
							?>
						</div>
					</div>
				</div>
			<?php
			endwhile;
			?>
		<?php } */ ?>

		</section>


		<?php if (empty($map_off)) { ?>

			<script type="text/javascript" src="//api-maps.yandex.ru/2.1/?apikey=49ece94e-f349-4b67-9474-e06395a9c93b&load=package.standard&lang=ru-RU"></script>

			<?php if ($offices) {

				// по умолчанию центр на главном офисе из опций или из таблицы городов
				$center = city_coordinate();
				$zoom = 10;
				$placemarks = [];

				//формируем массив меток, кроме главной метки
				while (have_rows('offices', 'option')) : the_row();
					$detail = get_sub_field('detail');

					if (function_exists('city_lat') && !empty($detail['city'])) {
						// не наш город
						if ($detail['city'] !== city_lat()) {
							continue;
						}
					}

					$center = $detail['center'];
					$zoom = $detail['zoom'];

					while (have_rows('repeater')) : the_row();
						$department = get_sub_field('department');
						$adress = get_sub_field('adress');
						$phone = get_sub_field('phone');
						$email = get_sub_field('email');
						$mode = get_sub_field('mode');
						$coordinate = get_sub_field('coordinate');
						$find = get_sub_field('find');
						$image = get_sub_field('images');

						if ($department) {
							$department = $department . '<br />';
						}
						if ($adress) {
							$adress = $adress . '<br />';
						}
						if ($phone) {
							$phone = $phone . '<br />';
						}
						$placemarks[] = [
							'coordinate' => $coordinate,
							'balloonContent' => str_replace("\r\n", "", $department) . str_replace("\r\n", "", $adress) . $phone . $mode
						];
					endwhile;
				endwhile;
			?>
				<script type="text/javascript">
					ymaps.ready(init);
					var myMap;

					function init() {

						myMap = new ymaps.Map(<?php echo '"map-' . $map_i . '"'; ?>, {
								center: [<?php echo $center; ?>],
								zoom: <?php echo $zoom ? $zoom : "10"; ?>
							}),
							myMap.behaviors.disable('scrollZoom')

						myMap.geoObjects
							.add(new ymaps.Placemark([<?php echo do_shortcode('[coordinate]'); ?>], {
								balloonContent: 'Головной офис'
							}))
						<?php foreach ($placemarks as $placemark) : ?>
								.add(new ymaps.Placemark([<?php echo $placemark['coordinate']; ?>], {
									balloonContent: '<?php echo $placemark['balloonContent']; ?>'
								}))
						<?php endforeach; ?>

					}
				</script>


			<?php
			} elseif (!get_field('map-custom', 'option')) {
				$map_center = get_field('coordinate-center', 'option') ?: do_shortcode('[coordinate]');
				$map_size = get_field('map-size', 'option') ?: '16';
			?>
				<script type="text/javascript">
					ymaps.ready(init);
					var myMap;

					console.log(<? echo get_field('coordinate-center', 'option'); ?>);

					function init() {

						myMap = new ymaps.Map(<?php echo '"map-' . $map_i . '"'; ?>, {
								center: [<?php echo $map_center; ?>],
								zoom: <?php echo $map_size; ?>,
							}),
							// myPlacemark = new ymaps.Placemark([<?php echo do_shortcode('[coordinate]'); ?>]);
							myMap.behaviors.disable('scrollZoom')
						myMap.geoObjects
						<?php if (do_shortcode('[adress]')) { ?>
								.add(new ymaps.Placemark([<?php echo do_shortcode('[coordinate]'); ?>], {
									iconContent: 'Офис'
								}, {
									preset: 'islands#redStretchyIcon'
								}))
						<?php } ?>
						<?php if (get_field('adress-stock', 'option')) { ?>
								.add(new ymaps.Placemark([<?php echo get_field('coordinate-stock', 'option'); ?>], {
									iconContent: 'Склад'
								}, {
									preset: 'islands#blueStretchyIcon'
								}))
						<?php } ?>
						<?php if (get_field('adress-factory', 'option')) { ?>
								.add(new ymaps.Placemark([<?php echo get_field('coordinate-factory', 'option'); ?>], {
									iconContent: 'Производство'
								}, {
									preset: 'islands#darkGreenStretchyIcon'
								}))
						<?php } ?>
					}
				</script>
			<?php } ?>


		<?php } ?>
