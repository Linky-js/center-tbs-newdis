<?php get_header(); ?>
<?php
if (!is_page_template(get_option('page_on_front'))) {
	$hero_bg = get_field('group', get_option('page_on_front'))['hero-bg']['url'] ?? "";
	$hero_bg_micro = get_field('group', get_option('page_on_front'))['hero-bg']['sizes']['micro-item'] ?? "";
	?>
	<section id="hero" class="g-hero <?php echo get_field('group', get_option('page_on_front'))['hero-image'] ? "hero-image" : ""; ?>" <?php echo $hero_bg ? 'style="background-image: url(' . $hero_bg . '), url(' . $hero_bg_micro . ')"' : ''; ?>>
	<?php
} else { ?>
	<section id="hero" class="g-hero hero-image">
	<?php
} ?>
	<div class="container-fluid">
		<div class="row">
			<div class="col-xl-12 col-lg-12 col-ml-12 col-md-12 col-12">
				<div class="main">
					<div class="wrap">
						<div class="header list">
							<?php
							if (get_the_content()) {
								echo get_the_content();
							} else {
								?>
								<h1>Спасибо за заявку!</h1>
								<p>Ваша заявка успешно отправлена. <br /> Мы свяжемся с вами в самое ближайшее время.</p>
								<?php
							} ?>
						</div>
						<div class="button">
							<button type="button" onclick="window.open('https://t.me/+vfc-Wqc99uNiMzYy ', '_blank')" class="btn"><span>Подписаться в Telegram</span></button>
						</div>
					</div>
					<div class="thanks__bg">
						<img src="<?php echo THEME_IMAGES; ?>/than.webp" alt="">
					</div>
				</div>
			</div>
		</div>
	</div>

</section>
<?php
get_footer();
