<?php
if (in_array('noindex', get_sub_field('section-activity')['section-check'])) {
	echo '<noindex>';
}
?>
<?php
// Фон
$stylegroup = get_sub_field('style-group')['style-bg'];
$stylegroup_color = '';
if ($stylegroup !== 'style-bg-none') {
	$stylegroup_color = "bg-color";
}

// Вертикальное выравнивание
$stylegroup_align = get_sub_field('style-group')['style-align'];

// Уникальный класс
$stylegroup_class = get_sub_field('style-group')['style-class'];

// Оформление
$stylegroup_design = get_sub_field('style-group')['style-design'];
$design = "";
if ($stylegroup_design) {
	foreach ($stylegroup_design as $design_key) {
		$design .= ' design-' . $design_key;
	}
}

// Белый текст
$styleGroup = get_sub_field('style-group') ?: [];
$hasWhiteTextFlag = isset($styleGroup['style-white-text']) && $styleGroup['style-white-text'] === 1;
$hasWhiteTextClass = in_array('white-text', $stylegroup_design ?? [], true);

$class_white_text = ($hasWhiteTextFlag || $hasWhiteTextClass) ? 'white-text' : '';


// Количество колонок
$cols = count(get_sub_field('column-repeater'));

// Сетка
if ($cols == 1 && in_array('full-width', $stylegroup_design)) {
	$class_col = "col";
} elseif ($cols == 1 && !in_array('full-width', $stylegroup_design)) {
	$class_col = "col-s";
} elseif ($cols == 2) {
	$class_col = "col-ml-6";
} else {
	$class_col = "col-ml-4";
}

// Поиск текста и извлечение из него тега h2 для записи в alt изображения
//Заполненные колонки
$alt_text_header = !empty(get_sub_field('header')) ? get_sub_field('header') : "";
$alt_text_col_1 = !empty(get_sub_field('column-repeater')[0]) ? get_sub_field('column-repeater')[0]['text'] : "";
$alt_text_col_2 = !empty(get_sub_field('column-repeater')[1]) ? get_sub_field('column-repeater')[1]['text'] : "";
$alt_text_col_3 = !empty(get_sub_field('column-repeater')[2]) ? get_sub_field('column-repeater')[2]['text'] : "";

$alt_text = $alt_text_header . $alt_text_col_1 . $alt_text_col_2 . $alt_text_col_3;
preg_match("~<h2>(.*)</h2>~", $alt_text, $alt_preg);
$alt_h2 = !empty($alt_preg) ? strip_tags($alt_preg[1]) : "";

$head = $head ?? '';
?>
<section id="<?= $building_row; ?>" class="content-section <?= $stylegroup_color . ' ' . $stylegroup . ' ' . $stylegroup_align . ' ' . $stylegroup_class . ' ' . $class_white_text . ' ' . $design; ?>">
	<div class="container-fluid">
		<?php
		if ((get_sub_field('header-switcher')) && (get_sub_field('header'))) { ?>
			<div class="header list">
				<?php the_sub_field('header'); ?>
			</div>
		<?php
		} ?>
		<div class="row">
			<?php
			$order = "";
			while (have_rows('column-repeater')): the_row();
				$image = get_sub_field('image');
				$zoom = get_sub_field('zoom');
				$YouTube_link = get_sub_field('video');
				$YouTube_ID = YouTubeID($YouTube_link); // ID видео с YouTube
				$text = get_sub_field('text', false);
				if (!empty($image) || !empty($YouTube_link)) {
					$order = "order";
				}

				if ($image) {
					$alt = $image['alt'] ? $image['alt'] : strip_tags($head);
				}
				//	Адаптивное изображение
				$imageSize = "";
			?>

				<div class="<?= $class_col . ' ' . $order; ?> order2 cols-<?= $cols; ?>">
					<?php
					if ($image && !$YouTube_link) { ?>

						<?= $zoom ? '<a href="' . $image['url'] . '" data-fancybox >' : ''; ?>
						<div class="content-section__img">
							<img class="lazy" src="data:image/gif;base64,R0lGODlhAQABAIAAAAAAAP///ywAAAAAAQABAAACAUwAOw==" data-src="<?= $image['sizes']['team'] ?>" loading="lazy" alt="<?= $alt ?>" title="<?= $image['title'] ?>" />
						</div>
						<?= $zoom ? '</a>' : '' ?>

					<?php
					} elseif ($YouTube_link) { ?>
						<div class="video-frame">
							<div class="video js-video">
								<a class="video__link" href="https://youtu.be/<?php echo $YouTube_ID; ?>" id="<?php echo $YouTube_ID; ?>">
									<picture>
										<source srcset="https://i.ytimg.com/vi_webp/<?php echo $YouTube_ID; ?>/<?= YouTubeRes($YouTube_ID); ?>.webp" type="image/webp">
										<img class="video__media" src="https://i.ytimg.com/vi/<?php echo $YouTube_ID; ?>/<?= YouTubeRes($YouTube_ID); ?>.jpg" alt="<?php echo $alt; ?>">
									</picture>
								</a>
								<button class="video__button" type="button" aria-label="Запустить видео">
									<svg width="68" height="48" viewBox="0 0 68 48">
										<path class="video__button-shape" d="M66.52,7.74c-0.78-2.93-2.49-5.41-5.42-6.19C55.79,.13,34,0,34,0S12.21,.13,6.9,1.55 C3.97,2.33,2.27,4.81,1.48,7.74C0.06,13.05,0,24,0,24s0.06,10.95,1.48,16.26c0.78,2.93,2.49,5.41,5.42,6.19 C12.21,47.87,34,48,34,48s21.79-0.13,27.1-1.55c2.93-0.78,4.64-3.26,5.42-6.19C67.94,34.95,68,24,68,24S67.94,13.05,66.52,7.74z"></path>
										<path class="video__button-icon" d="M 45,24 27,14 27,34"></path>
									</svg>
								</button>
							</div>
						</div>
					<?php
					}

					if ($text) { ?>
						<div class="desc list">
							<?= $text ?>
						</div>
					<?php
					} ?>

				</div>

			<?php endwhile; ?>
		</div>




		<?
		//Выводим перелинковку в блоке с баннером
		$linked_block = get_field('linked_block');
		if (!empty($linked_block) && strpos($text, 'article-img') !== false) { ?>
			<div class="col-lg-4 visible-xl visible-lg">
				<div class="autor-block">
					<div class="list">
						<div class="header list">
							<h3>Полезно по теме:</h3>
						</div>
						<?= $linked_block ?>
					</div>
				</div>
			</div>
		<? } ?>

		<?php
		if ((get_sub_field('footer-switcher')) && (get_sub_field('footer'))) { ?>
			<div class="footer list">
				<?php the_sub_field('footer'); ?>
			</div>
		<?php
		} ?>
	</div>
</section>

<?php
if (in_array('noindex', get_sub_field('section-activity')['section-check'])) {
	echo '</noindex>';
}
