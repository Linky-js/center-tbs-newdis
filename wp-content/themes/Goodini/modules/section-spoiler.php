<?php
if (in_array('noindex', get_sub_field('section-activity')['section-check'])) {
	echo '<noindex>';
}
?>
<?php
$image = get_sub_field('image');
//	Адаптивное изображение
$imageSize = '';
include(locate_template('template-parts/lazy-image-responsive-IE.php'));

// Поиск текста и извлечение из него тега h2 для записи в alt изображения
$header = get_sub_field('header');
preg_match("~<h2>(.*)</h2>~", $header, $alt_preg);
preg_match("~<h3>(.*)</h3>~", $header, $alt_preg);
$alt = !empty($alt_preg) ? strip_tags($alt_preg[1]) : "";
?>
<section id="faq" class="spoiler-section style-bg-none">
	<div class="container-fluid">
		<div class="row">
			<? if ($image && get_sub_field('header')) { ?>
				<div class="col-ml-4">
					<div class="header">
						<?php the_sub_field('header'); ?>
					</div>
					<div class="main-image">
						<img src="<? echo $image["sizes"]['team']; ?>" loading="lazy" alt="<?php echo $alt; ?>" />
					</div>
				</div>
				<div class="col-ml-8">
				<? } else { ?>
					<div class="col-s">
						<? if ($header) { ?>
							<div class="header ct">
								<?php echo $header; ?>
							</div>
						<? } ?>
					<? } ?>
					<div class="spoilers" itemscope itemtype="https://schema.org/FAQPage">
						<?php
						$item = 0;
						while (have_rows('repeater')): the_row();
							$item++;
							$head = get_sub_field('faq-f');
							$image = get_sub_field('faq-image');
							$desk = get_sub_field('faq-q');
							/*
							if ($item==1){
								$active = 'active';
							}else{
								$active = '';
							}*/
						?>
							<div class="spoiler" itemprop="mainEntity" itemscope itemtype="http://schema.org/Question">
								<div class="spoiler-head">
									<div class="spoiler-title" itemprop="name"><?php echo $head; ?></div>
								</div>
								<div class="spoiler-content list" itemscope itemprop="acceptedAnswer" itemtype="http://schema.org/Answer">
									<?php if ($image) { ?>
										<div class="image">
											<img src="<?php echo $image['sizes']['item']; ?>" />
										</div>
									<?php } ?>
									<div itemprop="text"><?php echo $desk; ?></div>
								</div>
							</div>
						<?php
						endwhile;
						?>
					</div>
					<?php if (get_sub_field('footer')) { ?>
						<div class="footer">
							<?php the_sub_field('footer'); ?>
						</div>
					<? } ?>
					</div>
				</div>
		</div>
</section>
<?php
if (in_array('noindex', get_sub_field('section-activity')['section-check'])) {
	echo '</noindex>';
}
?>