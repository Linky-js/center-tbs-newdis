<?php
if (in_array('noindex', get_sub_field('section-activity')['section-check'])) {
	echo '<noindex>';
}
?>
<?php
$header = get_sub_field('header');
$footer = get_sub_field('footer');
$tabs_count = count(get_sub_field('tabs-repeater'));
$actionsIDs = get_sub_field('actions-section');
?>

<section id="<?php echo $building_row; ?>" class="tariff-section">
	<div class="container-fluid">

		<?php if ($header) { ?>
			<div class="header list">
				<?php echo $header; ?>
			</div>
		<?php } ?>

		<div class="tariff-tabs js-tabs">

			<?php if ($tabs_count > 1) { ?>
				<ul class="tabs-nav js-tabs-nav">
					<?php
					$tabs_num = 0;
					while (have_rows('tabs-repeater')): the_row();
						$tabs_num++;
						$tab_header = get_sub_field('tab-header');
					?>
						<li class=" <?php echo ($tabs_num == 1) ? "active" : ""; ?>"><?php echo $tab_header; ?></li>
					<?php
					endwhile;
					wp_reset_query();
					?>
				</ul>
			<?php } ?>

			<div class="tabs-body">
				<?php
				$tabs_num = 0;
				while (have_rows('tabs-repeater')): the_row();
					$tabs_num++;
					$tab_header = get_sub_field('tab-header');
					$tariff_count = count(get_sub_field('tariff-repeater'));
				?>
					<div class="tabs-item <?php echo ($tabs_num == 1) ? "active" : ""; ?>">
						<?php
						$tariff_num = 0;
						while (have_rows('tariff-repeater')): the_row();
							$tariff_num++;
							$head = get_sub_field('head');
							$price = get_sub_field('price');
							$price_start = get_sub_field('price-start');
							$btn = get_sub_field('btn');
							$content = get_sub_field('content');

							if (preg_match("/^[0-9 +]+$/", $price)) {
								$price_result = number_format($price, 0, '', '&nbsp;') . ' руб.';
							} else {
								$price_result = $price;
							}
						?>
							<div class="tariff-item sravnenie-item">

								<div class="tariff-head">
	<?php
	$sticker = get_sub_field('sticker'); // поле-изображение
	if ($sticker) {
	?>
		<div class="tariff-sticker">
			<img src="<?php echo esc_url($sticker['url']); ?>" alt="<?php echo esc_attr($sticker['alt']); ?>">
		</div>
	<?php } ?>

	<?php if ($head) { ?>
		<div class="tariff-header">
			<?php echo $head; ?>
		</div>
	<?php } ?>

	<?php if ($price) { ?>
		<div class="tariff-price">
			<?php echo $price_start ? "от " : ""; ?><?php echo $price_result; ?>
		</div>
	<?php } ?>
</div>


								<div class="tariff-body autoheight">
									<?php if ($content) { ?>
										<div class="tariff-content list">
											<?php echo $content; ?>
										</div>
									<?php } ?>

									<?php if ($btn) { ?>
										<div class="button">
											<button class="btn" data-fancybox data-src="#popup-call" data-formtitle="Оставить заявку" data-formdesk="Оставьте свой номер - наш специалист перезвонит в ближайшее время" data-formtextarea="" data-formbtn="Отправить" data-pagetitle="<?php the_title(); ?>">
												<span><?php echo $btn; ?></span>
											</button>
										</div>
									<?php } ?>
								</div>

							</div>
						<?php
						endwhile;
						wp_reset_query();
						?>
					</div>
				<?php
				endwhile;
				wp_reset_query();
				?>
			</div>
		</div>

		<?php if ($footer) { ?>
			<div class="footer list">
				<?php echo $footer; ?>
			</div>
		<?php } ?>

	</div>
</section>
<?php
if (in_array('noindex', get_sub_field('section-activity')['section-check'])) {
	echo '</noindex>';
}
?>