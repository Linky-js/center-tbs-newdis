<?php
if (in_array('noindex', get_sub_field('section-activity')['section-check'])) {
	echo '<noindex>';
}
?>
<?php
$col_1_header = get_sub_field('col-1')['header'];
$col_1_image = get_sub_field('col-1')['image'];
$col_1_image_nomargin = get_sub_field('col-1')['image-nomargin'];

$col_2_header = get_sub_field('col-2')['header'];
$col_2_subheader = get_sub_field('col-2')['subheader'];
$col_2_image = get_sub_field('col-2')['image'];

$style_col_1_color_header = $style_col_1_color_header ?? '';

// Сетка
if ($col_2_header || $col_2_subheader) {
	$class_col_1 = "col-ml-8";
} else {
	$class_col_1 = "col-ml-12";
	$class_section = "full";
}

// Узкая секция
$style = get_sub_field('style') ?: [];
$minwidth = !empty($style['minwidth']) ? 'design-minwidth ' : '';

// Изображение без
$style_col_1_image_nomargin = ((int)$col_1_image_nomargin === 1) ? 'nomargin-image' : '';

// Отсутствие фото
$class_image_1 = $col_1_image ? '' : 'image_none';
$class_image_2 = $col_2_image ? '' : 'image_none';

// Фон секции
$bg_color = get_sub_field('style')['bg_color'];
$bg_color_color = '';
if ($bg_color !== 'style-bg-none') {
	$bg_color_color = "bg-color";
}
$bg_color_col_1 = get_sub_field('col-1')['bg_color'];
$bg_color_col_2 = get_sub_field('col-2')['bg_color'];

// Цвет фона
$col1 = get_sub_field('col-1') ?: [];
$text_white_col_1 = !empty($col1['text_white']) ? 'text_white' : '';

$col2 = get_sub_field('col-2') ?: [];
$text_white_col_2 = !empty($col2['text_white']) ? 'text_white' : '';

// Поиск текста и извлечение из него тега h2 для записи в alt изображения
if (preg_match('~<h1>(.*?)</h1>~', $col_1_header, $matches)) {
	$alt = strip_tags($matches[1]);
} else {
	$alt = '';
}
?>
<section id="<?php echo $building_row; ?>" class="banner-cart <?php echo $class_section; ?> <?php echo $bg_color_color . ' ' . $bg_color . ' ' . $minwidth; ?>">
	<div class="container-fluid">
		<div class="header list"></div>
		<div class="row">
			<div class="<?php echo $class_col_1; ?>">
				<div class="cart autoheight <?php echo $style_col_1_color_header; ?> <?php echo $class_image_1; ?> <?php echo $bg_color_col_1; ?> <?php echo $text_white_col_1; ?>">
					<div class="header list">
						<?php echo $col_1_header; ?>
					</div>
					<?php
					if ($col_1_image) { ?>
						<div class="image <?php echo $style_col_1_image_nomargin; ?>">
							<img class="lazy" src="data:image/gif;base64,R0lGODlhAQABAIAAAAAAAP///ywAAAAAAQABAAACAUwAOw==" data-src="<?php echo $col_1_image['url']; ?>" alt="<?php echo $alt; ?>">
						</div>
					<?php
					} ?>
				</div>
			</div>

			<?php
			if ($col_2_header || $col_2_subheader) { ?>
				<div class="col-ml-4">
					<div class="cart mini autoheight <?php echo $style_col_2_color_header; ?> <?php echo $class_image_2; ?> <?php echo $bg_color_col_2; ?> <?php echo $text_white_col_2; ?>">
						<div class="header-block">
							<div class="list">
								<?= $col_2_header ? "<h2>{$col_2_header}</h2>" : '' ?>
								<?php echo $col_2_subheader; ?>
							</div>
						</div>
						<?php
						if ($col_2_image) { ?>
							<div class="image-block">
								<div class="image">
									<img class="lazy" src="data:image/gif;base64,R0lGODlhAQABAIAAAAAAAP///ywAAAAAAQABAAACAUwAOw==" data-src="<?php echo $col_2_image['url']; ?>" alt="<?php echo $col_2_header; ?>">
								</div>
							</div>
						<?php
						} ?>
					</div>
				</div>
			<?php
			} ?>

		</div>
	</div>
</section>
<?php
if (in_array('noindex', get_sub_field('section-activity')['section-check'])) {
	echo '</noindex>';
}
