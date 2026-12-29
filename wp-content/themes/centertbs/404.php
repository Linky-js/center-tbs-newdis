<?php get_header(); ?>

<section id="hero" class="hero__err">
	<div class="container-fluid">
		<div class="row">
			<div class="col-xl-12 col-lg-12 col-ml-12 col-sm-12">
				<div class="main">
					<div class="err__bg">
						<img src="<?php echo THEME_IMAGES; ?>/44.webp">
					</div>
					<div class="wrap">
						<div class="header list">
							<h1>Ой, что-то пошло не так ):</h1>
						</div>
						<div class="intro list">
							Сожалеем, но такой страницы не существует
						</div>
						<div class="button">
							<a href="<?php echo home_url('/'); ?>" class="btn"><span>Перейти на главную</span></a>
						</div>
					</div>
				</div>
			</div>

		</div>
	</div>
</section>

<?php get_footer(); ?>