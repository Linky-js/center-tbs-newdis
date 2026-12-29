<?php
$header_setting = get_field('header', 'option');
$header_elements = $header_setting['elements'];

if ($header_elements) {
	$header_messengers 	= in_array('messengers', $header_elements);
	$header_social 		= in_array('social', $header_elements);
}

//print("<pre>".strip_tags(print_r($header_elements,true))."</pre>");

?>
<header id="header-top" class="">
	<div class="container-fluid">
		<div class="full__wrap">
			<div class="top__row">
				<div class="top__col top_menu">
					<?php wp_nav_menu(array(
						'theme_location' => 'top_menu',
						'fallback_cb' => ''
					)); ?>
				</div>
			</div>
			<div class="top__row">
				<?php if (is_plugin_active('multycity/multycity.php')) {  ?>
					<div class="top__col top_multycity">
						<?php get_template_part('template-parts/multycity'); ?>
					</div>
				<?php } ?>
				<div class="top__col top_adress">
					<?php echo do_shortcode('[adress]') ?>
				</div>
				<div class="top__col top_email">
					<?php echo do_shortcode('[email]') ?>
				</div>
			</div>
		</div>
	</div>
</header>

<header id="header-full" class="">
	<div class="container-fluid">
		<div class="full__wrap">
			<div class="full__row full__row_left">

				<div class="full__col full_logo">
					<a href="<?php echo HOME_URI; ?>" class="img_link">
						<img src="<?php echo get_field('logos', 'option')['header']; ?>" alt="Логотип <?php echo get_field('company', 'option')['brand']; ?>" />
					</a>
				</div>

				<?php if (get_field('descriptor', 'option')) { ?>
					<div class="full__col full_descriptor">
						<?php the_field('descriptor', 'option'); ?>
					</div>
				<?php } ?>

				<div class="full__col full_search">
					<form class="search-form" role="search" method="get" action="<?php echo home_url('/'); ?>">
						<input class="search-field" type="search" placeholder="Поиск..." value="<?php echo get_search_query(); ?>" name="s" />
						<button type="submit" class="search-button"><svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 512 512" xmlns:v="https://vecta.io/nano">
								<path d="M505.7 475.6L378.4 348.2c74.7-91.4 61.2-226-30.2-300.7s-226-61.2-300.7 30.2-61.2 226 30.2 300.7c78.7 64.3 191.8 64.3 270.5 0l127.3 127.3c8.5 8.2 22 8 30.2-.5 8-8.2 8-21.3 0-29.6zM213.3 384C119 384 42.6 307.6 42.6 213.3S119.1 42.7 213.3 42.7 384 119.1 384 213.3c-.1 94.2-76.5 170.6-170.7 170.7z" fill="#fff" />
							</svg></button>
					</form>
				</div>

			</div>
			<div class="full__row full__row_right">

				<?php if ($header_messengers || $header_social) { ?>
					<div class="full__col full_social">
						<?php if ($header_social) {
							get_template_part('template-parts/social-icons');
						} ?>
						<?php if ($header_messengers) {
							get_template_part('template-parts/messenger-icons');
						} ?>
					</div>
				<?php } ?>

				<div class="full__col full_button">
					<button data-src="#popup-call" class="btn" data-fancybox="" title="Оставьте свой номер и мы перезвоним вам" data-formtitle="Заказать звонок" data-formdesk="Оставьте свой номер - наш специалист перезвонит в ближайшее время" data-formtextarea="" data-formbtn="Связаться со мной" data-pagetitle="<?php the_title(); ?>">
						<span>Заказать звонок</span>
					</button>
				</div>

				<div class="full__col col_end">
					<div class="working__now working__now_mb">
						<div class="working__icon"></div>
						<div class="working__text">
							Сейчас работаем
						</div>
					</div>
					<div class="phone">
						<?php echo do_shortcode('[phone]') ?>
					</div>
				</div>

			</div>
		</div>
	</div>
</header>

<? if (has_nav_menu('main_menu')) { ?>
	<nav id="menu">
		<div class="container-fluid">
			<div class="menu_block">
				<?php wp_nav_menu(array(
					'theme_location' => 'main_menu',
					'fallback_cb' => ''
				)); ?>
			</div>
		</div>
	</nav>
<? } ?>