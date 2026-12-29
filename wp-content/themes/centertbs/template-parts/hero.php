<?php
/*
	Первый экран
	====================
*/
$object = get_queried_object();
$check_catalog = false;
if ( is_tax() ) {
	$taxonomy      = $object->taxonomy;
	$check_catalog = is_object_in_taxonomy( 'catalog', $taxonomy );
} elseif ( is_post_type_archive( 'catalog' ) ) {
	$check_catalog = true;
}
$hero_bg_style         = "";
$hero_image_class      = "";
$hero_white_text_class = "";
$hero_group            = get_field( $field_preffix_hero . 'group', $field_postfix );
$hero_setting          = get_field( $field_preffix_hero . 'hero-setting', $field_postfix );
// Настройки первого экрана
$disable_section = $hero_setting['disable-section'];
$disable_text    = $hero_setting['disable-text'];
// Позиционирование текста
$hero_align = 'align-text-' . get_field( 'hero-align', 'option' );
// Высота экрана
$hero_height = get_field( 'hero-height', 'option' );
if ( $hero_height ) {
	$hero_height_num   = preg_replace( "/[^,.0-9]/", '', $hero_height ); // оставить только цифры
	$hero_height_style = '--min-height-hero: ' . $hero_height_num . ';';
}
// Фоновая картинка
$hero_bg       = ( is_array( $hero_group ) && isset( $hero_group['hero-bg'] ) && is_array( $hero_group['hero-bg'] ) ) ? $hero_group['hero-bg']['url'] : null;
$hero_bg_style = '';
if ( $hero_bg ) {
	$hero_bg_style = 'background-image: url(' . $hero_bg . '); ';
	$hero_bg_class = 'bg';
} else {
	$hero_bg_class = 'no-bg';
}
//
$hero_style = 'style="' . $hero_height_style . $hero_bg_style . '"';
// Фоновая картинка для мобильников
$hero_bg_sm = $hero_group['hero-bg-sm'];
// Персонаж
$hero_image = $hero_group['hero-image'];
if ( ! empty( $hero_image ) ) {
	$hero_image_class = "hero-image";
}
// Белый текст
$hero_white_text = $hero_group['hero-white_text'];
if ( $hero_white_text ) {
	$hero_white_text_class = "hero-white";
}
// Заголовок и описание
$hero_header = get_field( $field_preffix_hero . 'hero-header', $field_postfix );
// Преимущества
$hero_benefits = get_field( $field_preffix_hero . 'benefits', $field_postfix );
if ( $hero_benefits ) {
	$hero_benefits_count = count( $hero_benefits );
}
// Кнопка
$hero_btn           = $hero_group['hero-btn'];
$hero_btn_desc      = $hero_group['hero-btn-desc'];
$hero_id_marquiz    = $hero_group['id_marquiz'];
$hero_id_unic_popup = $hero_group['id_unic_popup'];
$hero_btn_link      = $hero_group['uni-link'];
$hero_class         = $hero_white_text_class . ' ' . $hero_align;
// Если есть текст в поле "hero-header", то будет выводиться большое окно с текстом, картинкой и кнопкой, в противном случае - заглушка с хлебными крошками и названием
if ( ! $disable_section ) {
	if ( $hero_header ) {
		?>
		<section id="hero" class=" <?php echo ! empty( $hero_bg_sm ) ? 'hero_bg_sm' : ''; ?> <?php echo $hero_image_class . ' ' . $hero_white_text_class . ' ' . $hero_bg_class . ' ' . $hero_align; ?>" <?php echo $hero_style; ?>>
			<?php // Картинка персонажа
			if ( $hero_image && empty( $hero_bg_sm ) ) { ?>
				<div class="hero-image-sm" style="background-image: url(<?php echo $hero_bg; ?>)">
					<div class="image">
						<img src="<?php echo $hero_image; ?>" alt="">
					</div>
					<?php
					if ( $hero_group['hero-name'] ) { ?>
						<div class="name-block">
							<div class="name"><?php echo get_field( $field_preffix_hero . 'group' )['hero-name']; ?></div>
							<div class="position"><?php echo get_field( $field_preffix_hero . 'group' )['hero-position']; ?></div>
						</div>
						<?php
					} ?>
				</div>
				<?php
			}

			if ( ! $disable_text ) { ?>
				<div class="container-fluid">
					<div class="row">
						<div class="col-xl-7 col-lg-8 col-ml-7 col-md-7 col-12">
							<div class="main">
								<div class="wrap">
									<?php
									// если есть меню и если это страница и у неё есть родитель, то включаем крошки
									if ( has_nav_menu( 'main_menu' ) && ( ( is_page() && ( $post->post_parent !== 0 ) ) || is_tax() ) ) { ?>
										<div id="breadcrumbs">
											<?php if ( function_exists( 'dimox_breadcrumbs' ) ) {
												dimox_breadcrumbs();
											} ?>
										</div>
									<?php
									}

									// Картинка для мобильников
									if ( wp_is_mobile() ) {
										if ( ! empty( $hero_bg_sm ) ) { ?>
											<div class="image-mobile">
												<img src="<?php echo $hero_bg_sm; ?>" alt="">
											</div>
										<?php }
									}

									// Заголовок и описание
									?>
									<div class="header list">
										<?php echo predlog( $hero_header ); ?>
									</div>
									<?php
									// Преимущества
									if ( $hero_benefits ) { ?>
										<ul class="benefits benefits-<?php echo $hero_benefits_count; ?> ">
											<?php
											while ( have_rows( $field_preffix_hero . 'benefits', $field_postfix ) ): the_row();
												$icon = get_sub_field( 'icon' );
												$text = get_preg_field( 'text', 1 );
												?>
												<li>
													<?php if ( $icon ) { ?>
														<span class="icon"><img src="<?php echo $icon; ?>" alt="<?php echo $text; ?>"></span>
													<?php } ?>
													<span class="text"><?php echo $text; ?></span>
												</li>
											<?php
											endwhile;
											wp_reset_query();
											?>
										</ul>
									<?php }

									// Кнопка
									if ( $hero_btn ) { ?>
										<div class="button">
											<?php
											if ( $hero_id_marquiz ) { // Если указан ID marquiz
												?>
												<a data-marquiz="<?php echo $hero_id_marquiz; ?>" href="#popup:marquiz_<?php echo $hero_id_marquiz; ?>" class="btn"><span><?php echo $hero_btn; ?></span></a>
												<?php
											} elseif ( $hero_btn_link ) { // Если указана ссылка
												?>
												<a href="<?php echo $hero_btn_link; ?>" class="btn"><span><?php echo $hero_btn; ?></span></a>
												<?php
											} elseif ( $hero_id_unic_popup ) { // Если указан ID уникальной формы
												?>
												<button data-src="#popup-<?php echo $hero_id_unic_popup; ?>" data-fancybox class="btn">
													<span><?php echo $hero_btn; ?></span></button>
												<?php
											} else { // Обычная форма
												?>
												<button data-src="#popup-call" data-fancybox class="btn" data-formtitle="Оставить заявку" data-formdesk="Оставьте свой номер - наш специалист перезвонит в ближайшее время" data-formtextarea="" data-formbtn="Отправить" data-pagetitle="<?php the_title(); ?>">
													<span><?php echo $hero_btn; ?></span></button>
												<?php
											}

											if ( $hero_btn_desc ) { ?>
												<div class="hero-btn-desc"><?php echo predlog( $hero_btn_desc ); ?></div>
												<?php
											} ?>
										</div>
										<?php
									} ?>
								</div>
							</div>
						</div>
						<?php
						if ( $hero_group['hero-image'] ) { ?>
							<div class="col-xl-5 col-lg-4 col-ml-5 col-md-5 hidden-sm hidden-xs">
								<div class="hero-image">
									<div class="image">
										<img src="<?php echo $hero_image; ?>" alt="">
									</div>
									<?php
									if ( $hero_group['hero-name'] ) { ?>
										<div class="name-block">
											<div class="name"><?php echo $hero_group['hero-name']; ?></div>
											<div class="position"><?php echo $hero_group['hero-position']; ?></div>
										</div>
										<?php
									} ?>
								</div>
							</div>
							<?php
						} ?>
					</div>
				</div>
				<?php
			} ?>
		</section>
	<?php
	} elseif ( ! $check_catalog ) {
		?>
		<section id="hero" class="no-content <?php echo $hero_group['hero-image'] ? "hero-image" : ""; ?> <?php echo $hero_group['hero-white_text'] ? "hero-white" : ""; ?>">
			<?php
			if ( ! $disable_text ) { ?>
				<div class="container-fluid">
					<?php ctbs_breadcrumbs(); ?>
					<div class="row">
						<div class="col-m">
							<div class="main">
								<div class="wrap ct">
									<?php
									// если есть меню и если это страница и у неё есть родитель, то включаем крошки
									if ( has_nav_menu( 'main_menu' ) && ( ( is_page() && ( $post->post_parent !== 0 ) ) || is_tax() ) ) { ?>
										<div id="breadcrumbs">
											<?php
											if ( function_exists( 'dimox_breadcrumbs' ) ) {
												dimox_breadcrumbs();
											} ?>
										</div>
										<?php
									} ?>
									<div class="header list">
										<h1><?php echo $post_name; ?></h1>
									</div>
								</div>
							</div>
						</div>
					</div>
				</div>
			<?php
			} ?>
		</section>
		<?php
	}
}
