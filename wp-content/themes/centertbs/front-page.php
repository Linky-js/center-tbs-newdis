<?php /* Template Name: Страница "Главная" */ ?>
<?php
get_header();
$alt = get_post_meta($attachment_id, '_wp_attachment_image_alt', true);
?>
<div class="wrapper">
	<div class="section-bg">
		<section class="hero" id="hero">

			<div class="container-fluid">
				<div class="hero__wrapper">

					<div class="hero__content wow fadeInLeft" data-wow-duration="2s">
						<div class="title wow fadeInLeft" data-wow-duration="2s"> <?php echo get_field('h_t'); ?></div>
						<div class="hero__q">
							<?php echo get_field('h_q'); ?>
						</div>
						<div class="order__inner">

							<button class="btn wow bounceIn" data-wow-delay="0.2s" data-wow-duration="2s" data-src="#popup-call" data-fancybox title="Оставьте свой номер и мы перезвоним вам" data-formtitle="Заказать звонок" data-formdesk="Оставьте свой номер - наш специалист перезвонит в ближайшее время" data-formtextarea="" data-formbtn="Связаться со мной" data-pagetitle="<?php the_title(); ?>">
								<span><?php echo get_field('h_b'); ?></span></button>
							<div class="order__inner-text">
								<svg width="38" height="38" viewBox="0 0 38 38" fill="none" xmlns="http://www.w3.org/2000/svg">
									<path d="M0.68875 34.7166C0.558125 34.9185 0.564063 35.1798 0.706563 35.3757C0.819375 35.536 1.00344 35.631 1.19344 35.631C1.235 35.631 1.27656 35.631 1.32406 35.6191L6.78062 34.4079C8.35406 35.2095 10.1175 35.631 11.8869 35.631C18.0441 35.631 23.0613 30.6673 23.1562 24.5279C25.8281 25.2523 28.7553 24.9791 31.2372 23.7204L36.6937 24.9257C36.7353 24.9376 36.7769 24.9376 36.8244 24.9376C37.0144 24.9376 37.1984 24.8426 37.3112 24.6823C37.4478 24.4863 37.4538 24.2251 37.3291 24.0232L35.1025 20.5023C36.5988 18.5488 37.4181 16.1323 37.4181 13.6504C37.4181 7.42789 32.3594 2.36914 26.1369 2.36914C19.9144 2.36914 14.9625 7.33289 14.8675 13.4663C13.9175 13.2051 12.92 13.0566 11.8869 13.0566C5.6525 13.0626 0.59375 18.1213 0.59375 24.3438C0.59375 26.8198 1.41312 29.2363 2.91531 31.1957L0.68875 34.7166ZM26.125 3.56258C31.6884 3.56258 36.2188 8.09289 36.2188 13.6563C36.2188 16.0016 35.3994 18.2876 33.9031 20.0866C33.7369 20.2826 33.7191 20.5676 33.8556 20.7813L35.5478 23.4532L31.2728 22.5091C31.1362 22.4795 30.9878 22.4973 30.8631 22.5626C28.4941 23.8213 25.6381 24.0648 23.0969 23.2691C22.6931 18.9882 19.8787 15.396 16.0312 13.8641C16.0312 13.7929 16.0253 13.7216 16.0253 13.6504C16.0253 8.08695 20.5556 3.55664 26.1191 3.55664L26.125 3.56258ZM1.78125 24.3438C1.78125 18.7804 6.31156 14.2501 11.875 14.2501C17.4384 14.2501 21.9688 18.7804 21.9688 24.3438C21.9688 29.9073 17.4384 34.4376 11.875 34.4376C10.2244 34.4376 8.58563 34.0279 7.13094 33.2501C7.04188 33.2026 6.94688 33.1788 6.85187 33.1788C6.81031 33.1788 6.76281 33.1788 6.72125 33.1907L2.45219 34.1348L4.14438 31.4629C4.28094 31.2432 4.26312 30.9641 4.10281 30.7682C2.60656 28.9632 1.78719 26.6773 1.78719 24.332L1.78125 24.3438Z" fill="white" />
									<path d="M11.875 29.6875C12.3669 29.6875 12.7656 29.2888 12.7656 28.7969C12.7656 28.305 12.3669 27.9062 11.875 27.9062C11.3831 27.9062 10.9844 28.305 10.9844 28.7969C10.9844 29.2888 11.3831 29.6875 11.875 29.6875Z" fill="white" />
									<path d="M11.875 19.5938C12.8547 19.5938 13.6562 20.3953 13.6562 21.375C13.6562 22.3547 12.8547 23.1562 11.875 23.1562C11.5484 23.1562 11.2812 23.4234 11.2812 23.75V26.7188H12.4688V24.2844C13.8225 24.0113 14.8438 22.8119 14.8438 21.375C14.8438 19.7363 13.5138 18.4062 11.875 18.4062C10.2363 18.4062 8.90625 19.7363 8.90625 21.375H10.0938C10.0938 20.3953 10.8953 19.5938 11.875 19.5938Z" fill="white" />
									<path d="M21.375 9.5H30.875V10.6875H21.375V9.5Z" fill="white" />
									<path d="M21.375 13.0625H30.875V14.25H21.375V13.0625Z" fill="white" />
									<path d="M23.75 16.625H30.875V17.8125H23.75V16.625Z" fill="white" />
								</svg>

								<?php echo get_field('h_b2'); ?>
							</div>
							<a class="order__pro" target="_blank" href="<?php echo get_field('h_l'); ?>">
								<img src="<?php echo THEME_IMAGES; ?>/pro.svg" alt="иконка сервиса про докторов" loading="lazy">
							</a>
						</div>
					</div>
					<div class="hero__img wow fadeIn" data-wow-duration="2s">
						<div class="title_btn">
							<div class="map__pulse"></div>
							<div class="map__pulse"></div>
							<div class="map__pulse"></div>
							<div class="map__pulse"></div>
						</div>
						<div class="hero__text-img-wrapper">
							<div class="hero__text-img ">

								<svg width="51" height="72" viewBox="0 0 51 72" fill="none" xmlns="http://www.w3.org/2000/svg">
									<path d="M15.5387 46.2806L12.6496 62.9862L10.4443 67.9733C9.92751 69.1437 10.7849 70.4595 12.0631 70.4595H18.2758C19.3399 70.4595 20.2367 69.6677 20.3705 68.6109L25.5235 44.8629L30.6766 68.611C30.8105 69.6679 31.7072 70.4597 32.7712 70.4597H38.984C40.262 70.4597 41.1194 69.1438 40.6027 67.9734L38.3974 62.9864L34.5218 40.5762" stroke="white" stroke-width="2" stroke-miterlimit="10" stroke-linecap="round" stroke-linejoin="round" />
									<path d="M25.5234 13.322C22.6391 13.322 20.3008 10.9837 20.3008 8.0993V5.69847C20.3008 3.47307 22.1049 1.66895 24.3303 1.66895H26.7166C28.942 1.66895 30.7461 3.47307 30.7461 5.69847V8.09944C30.7461 10.9837 28.4078 13.322 25.5234 13.322Z" stroke="white" stroke-width="2" stroke-miterlimit="10" stroke-linecap="round" stroke-linejoin="round" />
									<path d="M17.0166 25.4108V22.8937C17.0166 22.0715 16.6901 21.2831 16.1086 20.7017L12.8491 17.4423L17.5843 12.707L19.1666 14.2893C20.8527 15.9754 23.1394 16.9225 25.5239 16.9225C27.9078 16.9225 30.1941 15.9757 31.88 14.2904L33.4639 12.707L38.1992 17.4423L34.9386 20.7017C34.357 21.2832 34.0303 22.0718 34.0303 22.8941V25.411" stroke="white" stroke-width="2" stroke-miterlimit="10" stroke-linecap="round" stroke-linejoin="round" />
									<path d="M24.0467 21.7831C24.5303 21.7216 25.0233 21.6899 25.5236 21.6899C31.9228 21.6899 37.1102 26.8775 37.1102 33.2765C37.1102 39.6755 31.9228 44.8633 25.5236 44.8633C19.1244 44.8633 13.937 39.6757 13.937 33.2767C13.937 29.0329 16.2186 25.3219 19.622 23.3035" stroke="white" stroke-width="2" stroke-miterlimit="10" stroke-linecap="round" stroke-linejoin="round" />
									<path d="M23.8035 33.4692L21.5039 31.1696C20.6895 30.3552 19.3691 30.3552 18.5547 31.1696C17.7402 31.984 17.7402 33.3045 18.5547 34.1189L22.5132 38.0774C23.4087 38.973 24.8608 38.973 25.7563 38.0774L31.7731 32.0606C32.5876 31.2462 32.5876 29.9257 31.7731 29.1113C30.9587 28.2969 29.6383 28.2969 28.8239 29.1113L24.466 33.4692C24.2829 33.6521 23.9864 33.6521 23.8035 33.4692Z" stroke="white" stroke-width="2" stroke-miterlimit="10" stroke-linecap="round" stroke-linejoin="round" />
									<path d="M42.5741 3.59592L43.6495 2.52038C44.9566 1.21326 47.0761 1.21326 48.3848 2.52038C49.6919 3.8275 49.6919 5.94849 48.3848 7.25561L38.1996 17.4423L33.4644 12.7071L39.0906 7.08005" stroke="white" stroke-width="2" stroke-miterlimit="10" stroke-linecap="round" stroke-linejoin="round" />
									<path d="M17.5844 12.7069L12.8492 17.4422L2.66247 7.25561C1.35535 5.94849 1.35535 3.8275 2.66247 2.52038C3.97112 1.21326 6.09058 1.21326 7.3977 2.52038L17.5844 12.7069Z" stroke="white" stroke-width="2" stroke-miterlimit="10" stroke-linecap="round" stroke-linejoin="round" />
									<path d="M38.3973 62.9868H29.4561" stroke="white" stroke-width="2" stroke-miterlimit="10" stroke-linecap="round" stroke-linejoin="round" />
									<path d="M12.6499 62.9864L21.5912 62.9858" stroke="white" stroke-width="2" stroke-miterlimit="10" stroke-linecap="round" stroke-linejoin="round" />
								</svg>

								<?php
								echo get_field('h_t2');

								$h_rutube = get_field('h_rutube');
								$video_url = '';
								$data_fancybox = 'data-fancybox="" data-type="iframe"';
								if (! empty($h_rutube)) {
									$video_url = $h_rutube;
									$data_fancybox = 'data-fancybox="rutube" data-type="iframe"';
								} else {
									$video_url = get_field('h_b4');
								}
								if ($video_url !== '') {
								?>
									<a href="<?php echo $video_url ?>" class="btn-link" <?php echo $data_fancybox; ?>><?php echo get_field('h_b3'); ?></a>
								<?php
								} ?>
							</div>
							<svg class="flt_svg" xmlns="http://www.w3.org/2000/svg">
								<defs>
									<filter id="flt_tag-two">
										<feGaussianBlur in="SourceGraphic" stdDeviation="10" result="blur"></feGaussianBlur>
										<feColorMatrix in="blur" values="1 0 0 0 0  0 1 0 0 0  0 0 1 0 0  0 0 0 19 -9" result="flt_tag"></feColorMatrix>
										<feComposite in="SourceGraphic" in2="flt_tag" operator="atop"></feComposite>
									</filter>
								</defs>
							</svg>
						</div>
						<img loading="lazy" src="<?php echo get_field('h_i')['url']; ?>" alt="<?php echo $alt = get_the_title(); ?>">
					</div>
				</div>
			</div>
		</section>
		<section class="benefit" id="benefit">
			<div class="container-fluid">
				<div class="benefit-inner">
					<div class="benefit-wrap ">
						<div class="benefit__items lazy-bg" data-bg="/wp-content/themes/centertbs/assets/i/v.webp">
							<?php
							$item_num = 0;
							while (have_rows('h_rep')) : the_row();
								$title = get_sub_field('h_rep-t');
								$icon  = get_sub_field('h_rep-i')['url'];
								$item_num++;
								switch ($item_num) {
									case (1):
										$class = '0.1s';
										break;
									case (2):
										$class = '0.2s';
										break;
									case (3):
										$class = '0.3s';
										break;
								}
							?>
								<div class="benefit__item  wow fadeInLeft" data-wow-duration="2s" data-wow-delay="<?php echo $class; ?>">
									<div class="benefit__icon">
										<img src="<?php echo $icon ?>" alt="<?php echo $alt; ?>" loading="lazy">
									</div>
									<div class="benefit__text">
										<?php echo $title; ?>
									</div>
								</div>
							<?php
							endwhile;
							?>
						</div>
					</div>
					<div class="benefit-text-inner wow fadeInRight" data-wow-duration="2s">
						<div class="benefit-text "> <?php echo get_field('m_te'); ?></div>
					</div>
				</div>
			</div>
		</section>
		<section id="features-mako" class="features mako-features">

			<div class="features__wrapper">
				<div class="container-fluid">
					<div class="features__inner cntr">
						<div class="title-mobile">
							<div>
								<span class="h2"><span class="text_color"><a href="/uslugi/robot-mako/" target="_blank" style="border-bottom: 1px dashed;">Эндопротезирование суставов роботом Мако</a></span></span>
								<p>Прогрессивная хирургия “одного дня” европейского уровня</p>
							</div>
						</div>
						<div class="robot-img">
							<img loading="lazy" class="lazy" src="data:image/gif;base64,R0lGODlhAQABAIAAAAAAAP///ywAAAAAAQABAAACAUwAOw==" data-src="/wp-content/uploads/2025/stryker-mako-orthopaedic-robo.jpg" alt="Осмотр пациента, сбор анамнеза, постановка диагноза">
						</div>

						<div class="features__slider-wrap">
							<div class="title wow fadeInLeft" data-wow-duration="2s">
								<div class="title-h2">
									<h2>
										<span class="text_color"><a href="/uslugi/robot-mako/" target="_blank" style="border-bottom: 1px dashed;">Эндопротезирование суставов роботом Мако</a></span>
									</h2>
									<p>Прогрессивная хирургия “одного дня” европейского уровня</p>
								</div>
							</div>
						</div>
					</div>
				</div>
			</div>
		</section>
		<section class="hero" id="revert-hero">

			<div class="container-fluid">
				<div class="hero__wrapper">
					<div class="hero__img wow fadeIn" data-wow-duration="2s">
						<img loading="lazy" src="/wp-content/uploads/img/robot.png" alt="<?php echo $alt = get_the_title(); ?>">
					</div>
					<div class="hero__content wow fadeInLeft" data-wow-duration="2s">
						<div class="title wow fadeInLeft" data-wow-duration="2s">
							<h2>
								<span class="text_color">Робот №1</span><br>
								в эндопротезировании методом операции DAA в мире
							</h2>
							<ul>
								<li>Сочетание современных мировых технологий в одном центре позволяет нашим пациентам получать высокотехнологическую помощь<br>DAA/PENG BLOCK/ROBOT MAKO
								</li>
							</ul>
						</div>
						<div class="hero__q">
							<?php echo get_field('h_q'); ?>
						</div>
					</div>
				</div>
			</div>
		</section>
		<?php
		// Проверяем: есть ли заголовок или непустые слайды
		$has_slides = false;
		if (have_rows('leaders_slider')) {
			while (have_rows('leaders_slider')): the_row();
				$photo    = get_sub_field('leader_photo');
				$name     = get_sub_field('leader_name');
				$position = get_sub_field('leader_position');
				$text     = get_sub_field('leader_text');

				if ($photo || $name || $position || $text) {
					$has_slides = true;
					break; // нашли хоть один непустой — дальше проверять не нужно
				}
			endwhile;
			// возвращаем указатель на начало цикла
			reset_rows();
		}

		$leaders_slider_title = get_field('leaders_slider_title');
		if ($leaders_slider_title || $has_slides) { ?>
			<section id="home-text" class="hero">
				<div class="container-fluid">
					<div class="content-section bg-color style-bg-white style-align-center slide-padding" style="border-radius: 20px;">

						<?php
						if ($leaders_slider_title) { ?>
							<h2 style="text-align: center; margin: 0 0 2rem;"><?php echo $leaders_slider_title; ?></h2>
							<?php
							$leaders_slider_subtitle = get_field('leaders_slider_subtitle');
							if ($leaders_slider_subtitle) { ?>
								<p class="leaders-subtitle" style="text-align: center; margin: 0 0 1.5rem;">
									<?php echo $leaders_slider_subtitle; ?>
								</p>
							<?php
							}
						}

						if ($has_slides): ?>
							<div class="home-text-slider">
								<?php while (have_rows('leaders_slider')): the_row();
									$photo      = get_sub_field('leader_photo');
									$name       = get_sub_field('leader_name');
									$position   = get_sub_field('leader_position');
									$text       = get_sub_field('leader_text');
									$leader_job = get_sub_field('leader_job');

									// пропускаем пустые слайды
									if (! $photo && ! $name && ! $position && ! $text) {
										continue;
									}
								?>
									<div class="row_slider">
										<div class="slide-photo">
											<div class="content-section__img">
												<?php
												if ($photo) { ?>
													<img loading="lazy" class="lazy" src="data:image/gif;base64,R0lGODlhAQABAIAAAAAAAP///ywAAAAAAQABAAACAUwAOw==" data-src="<?php echo esc_url($photo['url']); ?>" alt="<?php echo esc_attr($photo['alt']); ?>">
												<?php
												} ?>
											</div>
										</div>
										<div class="slide-text">
											<div class="desc list list_slider">
												<div class="slider_txt_top">
													<?php
													if ($name) { ?>
														<p><strong><?php echo esc_html($name); ?></strong></p>
													<?php
													}

													if ($position) { ?>
														<p><em><?php echo esc_html($position); ?></em></p>
													<?php
													}

													if ($text) { ?>
														<?php echo wp_kses_post($text); ?>
													<?php
													} ?>
												</div>
												<div class="slider_txt_bot">
													<?php
													if ($leader_job) { ?>
														<p><strong><?php echo esc_html($leader_job); ?></strong></p>
													<?php
													} ?>
												</div>
											</div>
										</div>
									</div>

								<?php endwhile; ?>
							</div>
						<?php endif; ?>
					</div>
				</div>
			</section>
		<?php
		} ?>

		<section id="sec-11" class="content-section  style-bg-none style-align-center    design-full-width">
			<div class="container-fluid">
				<div class="row row-main-page">
					<h2 data-heading-tag="H2">Выступления Ивана Константиновича на конференциях</h2>
					<!-- Первая колонка -->
					<div class="col-md-6">
						<div class="desc list">

							<p style="padding-bottom:20px;">15–16 декабря 2023 г. проходила Х Всероссийская&nbsp;научно-практическая конференция «Приоровские чтения 2023», посвящённая 100-летию академика РАМН Волкова М.В.<br>
								Иван Константинович Ерёмин выступил с докладом: «Прямой передний доступ. За и против»
							</p>
							<div class="video-wrapper">
								<iframe class="lazy-iframe" loading="lazy" title="Video" height="281" data-src="https://rutube.ru/play/embed/8e33b8277b0029df83dd9a68b3174022/" src="about:blank" allow="clipboard-write; autoplay" allowFullScreen></iframe>
							</div>
						</div>
					</div>

					<!-- Вторая колонка -->
					<div class="col-md-6">
						<div class="desc list">
							<p style="padding-bottom:20px; justify-content: flex-start;">20 июня 2025 г. проходила XVI Межрегиональная научно-практическая конференция с международным участием, посвященная актуальным вопросам эндопротезирования крупных суставов.<br>
								Иван Константинович Ерёмин выступил с докладом: "Амбулаторная хирургия в эндопротезировании"
							</p>
							<div class="video-wrapper">
								<iframe class="lazy-iframe" loading="lazy" title="Video" height="281" data-src="https://rutube.ru/play/embed/12c6b6b3914711aa4d9058af99d2235b/" src="about:blank" allow="clipboard-write; autoplay" allowFullScreen></iframe>
							</div>
						</div>
					</div>
				</div>
			</div>

		</section>

		<section id="team-section">
			<div class="container-fluid">
				<div class="team__inner">
					<div class="title wow fadeInUp" data-wow-duration="1s">
						<?php echo get_field('h_team'); ?>
					</div>
					<div class="team-items">
						<?php
						$args = array(
							'post_type' => array('reviews'),
							'showposts' => -1,
							'orderby' => 'menu_order',
							'order'     => 'ASC'
						);

						$team_num  = 0;
						$the_query = new WP_Query($args);
						while ($the_query->have_posts()) : $the_query->the_post();
							$team_num++;
							$progress = get_field('progress');

							if (! get_field('video-id') && ! get_field('hide-front-page')) {
						?>

								<div class="team__item-wrapper ">
									<div class="team__item ">
										<div class="avatar">
											<img class="lazy" src="<?php echo get_field("avatar")['sizes']['team']; ?>" data-src="<?php echo get_field("avatar")['sizes']['team']; ?>" loading="lazy" alt="Команда">
										</div>
										<div class="body">
											<div class="name">
												<?php the_title(); ?>
											</div>
											<div class="progress">
												<?php
												the_field('review');
												$video_sl = get_field('video-sl');
												if ($video_sl) { ?>
													<a href=" <?php echo $video_sl; ?>" class="link-btn">Ссылка на отзыв</a>
												<?php
												}

												if (get_field('image')) { ?>
													<a href=" <?php echo get_field('image')['url']; ?>" data-fancybox="" class="link-btn">Оригинал отзыва</a>
												<?php
												} ?>
											</div>
											<div class="progress-btn">Читать далее</div>
										</div>
										<svg class="flt_svg" xmlns="http://www.w3.org/2000/svg">
											<defs>
												<filter>
													<feGaussianBlur in="SourceGraphic" stdDeviation="10" result="blur" />
													<feColorMatrix in="blur" values="1 0 0 0 0  0 1 0 0 0  0 0 1 0 0  0 0 0 19 -9" result="flt_tag" />
													<feComposite in="SourceGraphic" in2="flt_tag" operator="atop" />
												</filter>
											</defs>
										</svg>

									</div>
								</div>
							<?php
							} ?>
						<?php
						endwhile;
						wp_reset_query();
						?>
					</div>
					<button class="btn btn-show"><span>Больше рекомендаций</span></button>

				</div>
			</div>
		</section>
		<section class="why">
			<div class="container-fluid">
				<div class="why__wrap">
					<div class="why__element-img">
						<img loading="lazy" src="<?php echo THEME_IMAGES; ?>/re.webp" alt="Снимок тазобедренной кости">
					</div>

					<div class=" why__inner">

						<div class="why__wrapper-bg">
							<div class="why__inner-bg">
								<div class="why__bg">
									<img loading="lazy" src="<?php echo THEME_IMAGES; ?>/v2.webp" alt="картинка голубой фон">
								</div>
								<svg class="flt_svg" xmlns="http://www.w3.org/2000/svg">
									<defs>
										<filter id="flt_tag2">
											<feGaussianBlur in="SourceGraphic" stdDeviation="10" result="blur"></feGaussianBlur>
											<feColorMatrix in="blur" values="1 0 0 0 0  0 1 0 0 0  0 0 1 0 0  0 0 0 19 -9" result="flt_tag">
											</feColorMatrix>
											<feComposite in="SourceGraphic" in2="flt_tag" operator="atop"></feComposite>
										</filter>
									</defs>
								</svg>
							</div>
						</div>

						<div class="title wow fadeInLeft" data-wow-duration="2s">
							<?php echo get_field('p_t'); ?>
							<button class="btn" data-src="#popup-call" data-fancybox data-formtitle="Оставить заявку" data-formdesk="Оставьте свой номер - наш специалист перезвонит в ближайшее время" data-formtextarea="" data-formbtn="Отправить" data-pagetitle="<?php the_title(); ?>">
								<span><?php echo get_field('za_b'); ?></span>
							</button>
						</div>
						<div class="why__img">
							<img loading="lazy" class="lazy" src="data:image/gif;base64,R0lGODlhAQABAIAAAAAAAP///ywAAAAAAQABAAACAUwAOw==" data-src="<?php echo get_field('p_i')['url']; ?>" alt=" <?php echo get_field('p_i')['alt']; ?>">
						</div>
					</div>

					<div class="why__img-text">
						<?php
						echo get_field('p_t2');
						if (! get_field('p_l')) { ?>
							<a class="btn" data-fancybox data-src="#popup-call" data-formtitle="Оставить заявку" data-formdesk="Оставьте свой номер - наш специалист перезвонит в ближайшее время" data-formtextarea="" data-formbtn="Отправить" data-pagetitle="<?php the_title(); ?>"><span>Купить книгу</span></a>
						<?php
						} elseif (get_field('p_l')) {
						?>
							<a class="btn" href="<?php echo get_field('p_l'); ?>"><span><?php echo get_field('p_b'); ?></span></a>
						<?php
						} ?>
					</div>
				</div>

			</div>
		</section>
	</div>

	<section class="smi">
		<svg class="smi-svg" width="1920" height="72" viewBox="0 0 1920 72" fill="none" xmlns="http://www.w3.org/2000/svg">
			<ellipse cx="960" cy="789.355" rx="2308" ry="789.764" fill="white" />
		</svg>
		<div class="container-fluid">
			<div class="smi__inner">
				<div class="title wow fadeInLeft" data-wow-duration="2s">
					<?php echo get_field('v_t'); ?>
				</div>
				<div class="smi__items">
					<?php
					$item_num = 0;
					$i        = 1;
					while (have_rows('v_rep')) : the_row();
						$title = get_sub_field('v_rep-t');
						$icon  = get_sub_field('v_rep-i')['sizes']['smi'];
						$link  = get_sub_field('v_rep-l');
						$alt   = get_sub_field('v_rep-alt');
						$item_num++;
					?>
						<div class="smi__item <?php echo $class; ?>">
							<div class="smi__icon">
								<div class="smi__icon-tv">
									<img loading="lazy" src="<?php echo THEME_IMAGES; ?>/tv.webp" alt="Картинка монитор">
								</div>
								<div class="smi__img">
									<img loading="lazy" src="<?php echo $icon ?>" alt="<?php echo $alt; ?>">
								</div>
							</div>
							<div class="smi__text">
								<?php echo $title; ?>
							</div>
							<a href=" <?php echo $link; ?>" target="_blank" class="link-btn">Смотреть</a>
						</div>
					<?php
						$i++;
					endwhile;
					?>
				</div>
			</div>
		</div>
	</section>


	<section class="prof">
		<div class="prof__bg">
			<svg class="smi-svg-bottom" width="1920" height="72" viewBox="0 0 1920 72" fill="none" xmlns="http://www.w3.org/2000/svg">
				<ellipse cx="960" cy="789.355" rx="2308" ry="789.764" fill="white" />
			</svg>
		</div>

		<div class="container-fluid">
			<div class="prof__inner">
				<div class="title wow fadeInLeft" data-wow-duration="2s">
					<?php echo get_field('pr_t'); ?>
					<div class="title__btns">
						<div class="slick-prev">
							<svg width="28" height="21" viewBox="0 0 28 21" fill="none" xmlns="http://www.w3.org/2000/svg">
								<path d="M0.616247 9.24612L9.36625 0.496123C9.602 0.268426 9.91775 0.142432 10.2455 0.14528C10.5732 0.148128 10.8868 0.27959 11.1185 0.51135C11.3503 0.74311 11.4817 1.05663 11.4846 1.38437C11.4874 1.71212 11.3614 2.02787 11.1337 2.26362L4.5175 8.87987H26.5C26.8315 8.87987 27.1495 9.01157 27.3839 9.24599C27.6183 9.48041 27.75 9.79835 27.75 10.1299C27.75 10.4614 27.6183 10.7793 27.3839 11.0138C27.1495 11.2482 26.8315 11.3799 26.5 11.3799H4.5175L11.1337 17.9961C11.2531 18.1114 11.3484 18.2494 11.4139 18.4019C11.4794 18.5544 11.5139 18.7184 11.5153 18.8844C11.5168 19.0503 11.4851 19.2149 11.4223 19.3686C11.3594 19.5222 11.2666 19.6618 11.1492 19.7791C11.0319 19.8965 10.8923 19.9893 10.7387 20.0522C10.5851 20.115 10.4205 20.1466 10.2545 20.1452C10.0885 20.1437 9.9245 20.1093 9.77199 20.0437C9.61949 19.9782 9.48156 19.883 9.36625 19.7636L0.616247 11.0136C0.381908 10.7792 0.250265 10.4613 0.250265 10.1299C0.250265 9.79842 0.381908 9.48053 0.616247 9.24612Z" fill="black" />
							</svg>
						</div>
						<div class="slick-pagin"></div>
						<div class="slick-next">
							<svg width="28" height="21" viewBox="0 0 28 21" fill="none" xmlns="http://www.w3.org/2000/svg">
								<path d="M27.3838 9.24612L18.6338 0.496123C18.398 0.268426 18.0822 0.142432 17.7545 0.14528C17.4268 0.148128 17.1132 0.27959 16.8815 0.51135C16.6497 0.74311 16.5183 1.05663 16.5154 1.38437C16.5126 1.71212 16.6386 2.02787 16.8663 2.26362L23.4825 8.87987H1.5C1.16848 8.87987 0.850537 9.01157 0.616116 9.24599C0.381696 9.48041 0.25 9.79835 0.25 10.1299C0.25 10.4614 0.381696 10.7793 0.616116 11.0138C0.850537 11.2482 1.16848 11.3799 1.5 11.3799H23.4825L16.8663 17.9961C16.7469 18.1114 16.6516 18.2494 16.5861 18.4019C16.5206 18.5544 16.4861 18.7184 16.4847 18.8844C16.4832 19.0503 16.5149 19.2149 16.5777 19.3686C16.6406 19.5222 16.7334 19.6618 16.8508 19.7791C16.9681 19.8965 17.1077 19.9893 17.2613 20.0522C17.4149 20.115 17.5795 20.1466 17.7455 20.1452C17.9115 20.1437 18.0755 20.1093 18.228 20.0437C18.3805 19.9782 18.5184 19.883 18.6338 19.7636L27.3838 11.0136C27.6181 10.7792 27.7497 10.4613 27.7497 10.1299C27.7497 9.79842 27.6181 9.48053 27.3838 9.24612Z" fill="black" />
							</svg>

						</div>
					</div>
				</div>
				<div class="prof__items">
					<?php
					$item_num = 0;
					$i        = 1;
					while (have_rows('pr_rep')) : the_row();
						$title = get_sub_field('pr_rep-te');
						$icon  = get_sub_field('pr_rep-i');
						$alt2  = get_sub_field('alt2');
						$item_num++;
					?>
						<div class="prof__item <?php echo $class; ?>">
							<a class="smi__img" href="<?php echo $icon['url'] ?>" data-fancybox="">
								<img src="<?php echo $icon['sizes']['prof'] ?>" alt="Документ - <?php echo $i; ?>" loading="lazy">
							</a>
							<div class="prof__text">
								<?php echo $title; ?>
							</div>
						</div>
					<?php
						$i++;
					endwhile;
					?>
				</div>
				<?php if (get_field('wa', 'option')) { ?>
					<div class="soc wa prof__soc">

						<a href="https://api.whatsapp.com/send?phone=7<?php echo substr(preg_replace('#[^\d]#', '', get_field('wa', 'option')), 1); ?>" target="_blank">
							Задайте вопрос
							<svg width="26" height="26" viewBox="0 0 26 26" fill="none" xmlns="http://www.w3.org/2000/svg">
								<path d="M21.6363 4.18158C19.5555 2.07998 16.7922 0.791142 13.8448 0.547536C10.8974 0.303929 7.95992 1.12159 5.56228 2.85303C3.16464 4.58448 1.46465 7.11572 0.768948 9.99019C0.0732433 12.8647 0.427623 15.8931 1.76817 18.5293L0.452256 24.9179C0.438602 24.9815 0.438215 25.0472 0.45112 25.111C0.464025 25.1747 0.489944 25.2351 0.527255 25.2884C0.581915 25.3692 0.659937 25.4315 0.750903 25.4668C0.84187 25.5021 0.941451 25.5089 1.03635 25.4861L7.29771 24.002C9.92649 25.3086 12.9336 25.6402 15.7839 24.9378C18.6342 24.2354 21.1429 22.5445 22.8635 20.166C24.5842 17.7876 25.4052 14.8758 25.1805 11.9488C24.9557 9.02185 23.6999 6.26952 21.6363 4.18158ZM19.6841 19.7634C18.2444 21.1991 16.3904 22.1468 14.3835 22.473C12.3767 22.7992 10.318 22.4874 8.49771 21.5816L7.62498 21.1498L3.78635 22.0588L3.79771 22.0111L4.59317 18.1475L4.16589 17.3043C3.2358 15.4776 2.9077 13.4035 3.22859 11.3789C3.54948 9.3544 4.50289 7.48336 5.95226 6.03385C7.7734 4.21326 10.2431 3.19052 12.8182 3.19052C15.3933 3.19052 17.8629 4.21326 19.6841 6.03385C19.6996 6.05163 19.7163 6.06834 19.7341 6.08385C21.5326 7.90913 22.5367 10.3714 22.5273 12.9339C22.518 15.4964 21.4959 17.9513 19.6841 19.7634Z" fill="white" />
								<path d="M19.3433 16.9293C18.8728 17.6703 18.1297 18.5771 17.1956 18.8021C15.5592 19.1975 13.0478 18.8157 9.92284 15.9021L9.8842 15.868C7.13647 13.3203 6.42283 11.1998 6.59556 9.51798C6.69102 8.56343 7.48647 7.6998 8.15693 7.13616C8.26292 7.0457 8.38862 6.98129 8.52396 6.94808C8.6593 6.91488 8.80053 6.91381 8.93636 6.94495C9.07219 6.97609 9.19885 7.03859 9.30621 7.12743C9.41357 7.21628 9.49865 7.32901 9.55465 7.45662L10.566 9.72934C10.6317 9.87671 10.6561 10.0392 10.6365 10.1993C10.6169 10.3595 10.554 10.5113 10.4547 10.6384L9.94329 11.3021C9.83356 11.4391 9.76736 11.6058 9.75318 11.7808C9.739 11.9558 9.77751 12.131 9.86374 12.2839C10.1501 12.7862 10.8365 13.5248 11.5978 14.2089C12.4524 14.9816 13.4001 15.6884 14.0001 15.9293C14.1607 15.9949 14.3372 16.0109 14.5069 15.9753C14.6766 15.9396 14.8318 15.854 14.9524 15.7293L15.5456 15.1316C15.66 15.0188 15.8024 14.9383 15.9581 14.8983C16.1138 14.8584 16.2773 14.8605 16.4319 14.9043L18.8342 15.5862C18.9667 15.6268 19.0882 15.6972 19.1893 15.792C19.2904 15.8868 19.3685 16.0035 19.4177 16.1331C19.4668 16.2627 19.4856 16.4018 19.4727 16.5398C19.4599 16.6778 19.4156 16.8111 19.3433 16.9293Z" fill="white" />
							</svg>

						</a>
					</div>
				<?php } ?>
			</div>
		</div>
	</section>
	<section class="practice">
		<div class="container-fluid">
			<div class="practice__wrapper">
				<div class="practice__img wow fadeInLeft" data-wow-duration="2s">
					<img src="<?php echo get_field('po_i')['url']; ?>" alt="Хирурги в операционной" loading="lazy">
				</div>
				<div class="practice__inner-wrap wow fadeInRight" data-wow-duration="2s">
					<div class="practice__inner">
						<div class="title wow fadeInLeft" data-wow-duration="2s">
							<?php echo get_field('po_t'); ?>
						</div>
						<div class="practice__items">
							<?php
							$item_num = 0;
							while (have_rows('po_rep')) : the_row();
								$title = get_sub_field('po_rep-te');
								$icon  = get_sub_field('po_rep-i');
								$alt   = get_sub_field('po_rep-alt');
								$item_num++;
							?>
								<div class="practice__item <?php echo $class; ?>">
									<div class="practice__item-img">
										<img src="<?php echo $icon ?>" alt="<?php echo $alt; ?>" loading="lazy">
									</div>
									<div class="practice__text">
										<?php echo $title; ?>
									</div>
								</div>
							<?php
							endwhile;
							?>
							<div class="practice__item">
								<button class="btn" data-src="#popup-call" data-fancybox="" data-formtitle="Получить консультацию" data-formdesk="Заполните форму, мы свяжемся с вами" data-formtextarea="" data-formbtn="Получить консультацию" data-pagetitle="<?php the_title(); ?>">
									<span><?php echo get_field('po_b'); ?></span>
								</button>
							</div>

						</div>

					</div>
					<svg class="flt_svg" xmlns="http://www.w3.org/2000/svg">
						<defs>
							<filter id="flt_tag-one">
								<feGaussianBlur in="SourceGraphic" stdDeviation="10" result="blur"></feGaussianBlur>
								<feColorMatrix in="blur" values="1 0 0 0 0  0 1 0 0 0  0 0 1 0 0  0 0 0 19 -9" result="flt_tag"></feColorMatrix>
								<feComposite in="SourceGraphic" in2="flt_tag" operator="atop"></feComposite>
							</filter>
						</defs>
					</svg>
				</div>

			</div>

		</div>
	</section>
	<section class="more__section">
		<div class="container-fluid">
			<div class="more__section-inner">
				<div class="more__section-content">
					<div class="title wow fadeInLeft" data-wow-duration="2s">
						<?php echo get_field('b_t'); ?>
					</div>


					<div class="more__items">
						<?php
						$item_num = 0;
						while (have_rows('b_rep')) : the_row();
							$text = get_sub_field('b_rep-t');
							$file = get_sub_field('b_rep-f');
							$item_num++;
						?>
							<div class="more__item <?php echo $class; ?>">
								<div class="more__item-text">
									<?php echo $text; ?>
								</div>
								<a href=" <?php echo $file; ?>" download="" target="_blank" class="link-btn">Смотреть документ</a>
							</div>
						<?php
						endwhile;
						?>
					</div>
					<div class="more__section-info">
						<button class="btn wow bounceIn" data-wow-duration="2s" data-src="#popup-call" data-fancybox data-formtitle="Получить консультацию" data-formdesk="Заполните форму, мы свяжемся с вами" data-formtextarea="" data-formbtn="Получить консультацию" data-pagetitle="<?php the_title(); ?>">
							<span> <?php echo get_field('b_b'); ?></span></button>
						<div class="more__section-info-text"><?php echo get_field('b_bt'); ?></div>
					</div>

				</div>
				<div class="more__section-video-container">
					<?php
					$video = get_field('b_v');
					$YouTube_ID  = YouTubeID($video); // ID видео с YouTube (функция видимо где-то в плагине)
					$video_info = get_field('b_iv');
					?>
					<div class="rev__item rev__item-more">
						<div class="rev__play">
							<svg width="49" height="57" viewBox="0 0 49 57" fill="none" xmlns="http://www.w3.org/2000/svg">
								<path d="M45.088 21.2415L10.748 1.40147C9.76643 0.820706 8.64856 0.510185 7.50805 0.501465C5.71518 0.501465 3.99575 1.21368 2.72801 2.48142C1.46026 3.74917 0.748047 5.4686 0.748047 7.26147V49.8415C0.748275 51.0312 1.06721 52.1992 1.67169 53.224C2.27617 54.2487 3.14413 55.0928 4.18532 55.6685C5.2265 56.2443 6.4029 56.5305 7.5922 56.4977C8.7815 56.4648 9.94028 56.1139 10.948 55.4815L45.328 33.7615C46.397 33.0925 47.2745 32.1579 47.8749 31.0489C48.4753 29.94 48.7782 28.6943 48.754 27.4335C48.7298 26.1726 48.3794 24.9396 47.737 23.8544C47.0945 22.7692 46.1819 21.869 45.088 21.2415Z" fill="white" />
							</svg>

						</div>
						<div class="rev__item-inner">

							<div class="video">
								<a class="video__link" data-fancybox href="https://youtu.be/<?php echo $YouTube_ID; ?>">
									<picture>
										<source srcset=" <?php echo $video_info['url']; ?>" type="image/webp">
										<img class="video__media lazy" src="<?php echo $video_info['url']; ?>" data-src=" <?php echo $video_info['url']; ?>" alt="<?php echo $video_info['alt'] . ' / ' . get_field('company', 'option')['brand']; ?>" loading="lazy">
									</picture>
								</a>
								<button class="video__button" aria-label="Запустить видео">
									<svg xmlns="http://www.w3.org/2000/svg" width="149" height="149" viewBox="0 0 149 149">
										<circle data-name="Эллипс 11" cx="74.5" cy="74.5" r="74.5" fill="#718f79" opacity="0.55" />
										<circle data-name="Эллипс 12" cx="40" cy="40" r="40" transform="translate(35 35)" fill="#108f1c" />
										<path id="Icon_awesome-play" data-name="Icon awesome-play" d="M28.784,14.562,4.91.448A3.237,3.237,0,0,0,0,3.249V31.47a3.253,3.253,0,0,0,4.91,2.8L28.784,20.164A3.252,3.252,0,0,0,28.784,14.562Z" transform="translate(63 56.998)" fill="#fff" />
									</svg>
								</button>
							</div>
						</div>
					</div>
					<div class="more__section-text wow fadeInRight" data-wow-duration="2s">
						<?php echo get_field('b_t2'); ?>
					</div>
				</div>
			</div>
		</div>
	</section>

	<section id="features" class="features">

		<div class="features__wrapper">
			<div class="container-fluid">
				<div class="features__inner">
					<div class="title-mobile">
						<div class=""><span class="h2"><span class="text_color">Этапы лечения</span> в Центре доктора Ерёмина</span>
							<p>Прогрессивная хирургия “одного дня” европейского уровня</p>
						</div>
					</div>
					<div class="features__cards-inner">
						<div class="features__cards-inner-img slider-nav">
							<?php while (have_rows('e_rep')) : the_row();
								$img = get_sub_field('e_rep-i');
								$alt = get_sub_field('e_rep-alt');
							?>
								<div class="">
									<div class="features-cards-img">
										<img class="lazy" src="data:image/gif;base64,R0lGODlhAQABAIAAAAAAAP///ywAAAAAAQABAAACAUwAOw==" data-src="<?php echo $img['sizes']['fea']; ?>" alt="<?php echo $alt; ?>" loading="lazy" />
									</div>
								</div>
							<?php
								$item_num++;
							endwhile;
							?>
						</div>
						<!--noindex-->
						<div class="features__cards">
							<?php
							$item_num = 1;
							while (have_rows('e_rep')) : the_row();
								$text = get_sub_field('e_rep-t');
							?>

								<div class="features__card">
									<div class="features__card-btn"></div>
									<div class="features__card-btn-text">
										Этап <?php echo $item_num; ?>
									</div>
								</div>

							<?php
								$item_num++;
							endwhile;
							?>
						</div>
						<!--/noindex-->
					</div>

					<div class="features__slider-wrap">
						<div class="title wow fadeInLeft" data-wow-duration="2s">
							<!--noindex-->
							<div class="title-h2"><?php echo get_field('e_t'); ?></div>
							<!--/noindex-->
							<div class="title__btns">
								<div class="slick-prev">
									<svg width="28" height="21" viewBox="0 0 28 21" fill="none" xmlns="http://www.w3.org/2000/svg">
										<path d="M0.616247 9.24612L9.36625 0.496123C9.602 0.268426 9.91775 0.142432 10.2455 0.14528C10.5732 0.148128 10.8868 0.27959 11.1185 0.51135C11.3503 0.74311 11.4817 1.05663 11.4846 1.38437C11.4874 1.71212 11.3614 2.02787 11.1337 2.26362L4.5175 8.87987H26.5C26.8315 8.87987 27.1495 9.01157 27.3839 9.24599C27.6183 9.48041 27.75 9.79835 27.75 10.1299C27.75 10.4614 27.6183 10.7793 27.3839 11.0138C27.1495 11.2482 26.8315 11.3799 26.5 11.3799H4.5175L11.1337 17.9961C11.2531 18.1114 11.3484 18.2494 11.4139 18.4019C11.4794 18.5544 11.5139 18.7184 11.5153 18.8844C11.5168 19.0503 11.4851 19.2149 11.4223 19.3686C11.3594 19.5222 11.2666 19.6618 11.1492 19.7791C11.0319 19.8965 10.8923 19.9893 10.7387 20.0522C10.5851 20.115 10.4205 20.1466 10.2545 20.1452C10.0885 20.1437 9.9245 20.1093 9.77199 20.0437C9.61949 19.9782 9.48156 19.883 9.36625 19.7636L0.616247 11.0136C0.381908 10.7792 0.250265 10.4613 0.250265 10.1299C0.250265 9.79842 0.381908 9.48053 0.616247 9.24612Z" fill="black" />
									</svg>
								</div>
								<div class="slick-pagin"></div>
								<div class="slick-next">
									<svg width="28" height="21" viewBox="0 0 28 21" fill="none" xmlns="http://www.w3.org/2000/svg">
										<path d="M27.3838 9.24612L18.6338 0.496123C18.398 0.268426 18.0822 0.142432 17.7545 0.14528C17.4268 0.148128 17.1132 0.27959 16.8815 0.51135C16.6497 0.74311 16.5183 1.05663 16.5154 1.38437C16.5126 1.71212 16.6386 2.02787 16.8663 2.26362L23.4825 8.87987H1.5C1.16848 8.87987 0.850537 9.01157 0.616116 9.24599C0.381696 9.48041 0.25 9.79835 0.25 10.1299C0.25 10.4614 0.381696 10.7793 0.616116 11.0138C0.850537 11.2482 1.16848 11.3799 1.5 11.3799H23.4825L16.8663 17.9961C16.7469 18.1114 16.6516 18.2494 16.5861 18.4019C16.5206 18.5544 16.4861 18.7184 16.4847 18.8844C16.4832 19.0503 16.5149 19.2149 16.5777 19.3686C16.6406 19.5222 16.7334 19.6618 16.8508 19.7791C16.9681 19.8965 17.1077 19.9893 17.2613 20.0522C17.4149 20.115 17.5795 20.1466 17.7455 20.1452C17.9115 20.1437 18.0755 20.1093 18.228 20.0437C18.3805 19.9782 18.5184 19.883 18.6338 19.7636L27.3838 11.0136C27.6181 10.7792 27.7497 10.4613 27.7497 10.1299C27.7497 9.79842 27.6181 9.48053 27.3838 9.24612Z" fill="black" />
									</svg>

								</div>
							</div>
						</div>
						<div class="features__slider">
							<?php
							$item_num = 1;
							while (have_rows('e_rep')) : the_row();
								$text = get_sub_field('e_rep-t');

							?>
								<div class="features__item">
									<div class="features__item-num">
										<?php echo $item_num <= 10 ? '0' . $item_num : $item_num; ?>
									</div>
									<div class="features__text">
										<?php echo $text; ?>
									</div>
								</div>
							<?php
								$item_num++;
							endwhile;
							?>
						</div>
					</div>
				</div>
			</div>
		</div>
	</section>

	<section class="rev">
		<div class="container-fluid">
			<div class="rev-inner">
				<div class="title wow fadeInLeft" data-wow-duration="2s">
					<div class="rev__title">
						<?php echo get_field('l_t') ? get_field('l_t') : get_field('hero-reviews', 'option')['hero-header']; ?>
					</div>
					<div class="title__btns">
						<div class="slick-prev">
							<svg width="28" height="21" viewBox="0 0 28 21" fill="none" xmlns="http://www.w3.org/2000/svg">
								<path d="M0.616247 9.24612L9.36625 0.496123C9.602 0.268426 9.91775 0.142432 10.2455 0.14528C10.5732 0.148128 10.8868 0.27959 11.1185 0.51135C11.3503 0.74311 11.4817 1.05663 11.4846 1.38437C11.4874 1.71212 11.3614 2.02787 11.1337 2.26362L4.5175 8.87987H26.5C26.8315 8.87987 27.1495 9.01157 27.3839 9.24599C27.6183 9.48041 27.75 9.79835 27.75 10.1299C27.75 10.4614 27.6183 10.7793 27.3839 11.0138C27.1495 11.2482 26.8315 11.3799 26.5 11.3799H4.5175L11.1337 17.9961C11.2531 18.1114 11.3484 18.2494 11.4139 18.4019C11.4794 18.5544 11.5139 18.7184 11.5153 18.8844C11.5168 19.0503 11.4851 19.2149 11.4223 19.3686C11.3594 19.5222 11.2666 19.6618 11.1492 19.7791C11.0319 19.8965 10.8923 19.9893 10.7387 20.0522C10.5851 20.115 10.4205 20.1466 10.2545 20.1452C10.0885 20.1437 9.9245 20.1093 9.77199 20.0437C9.61949 19.9782 9.48156 19.883 9.36625 19.7636L0.616247 11.0136C0.381908 10.7792 0.250265 10.4613 0.250265 10.1299C0.250265 9.79842 0.381908 9.48053 0.616247 9.24612Z" fill="black" />
							</svg>
						</div>
						<div class="slick-pagin"></div>
						<div class="slick-next">
							<svg width="28" height="21" viewBox="0 0 28 21" fill="none" xmlns="http://www.w3.org/2000/svg">
								<path d="M27.3838 9.24612L18.6338 0.496123C18.398 0.268426 18.0822 0.142432 17.7545 0.14528C17.4268 0.148128 17.1132 0.27959 16.8815 0.51135C16.6497 0.74311 16.5183 1.05663 16.5154 1.38437C16.5126 1.71212 16.6386 2.02787 16.8663 2.26362L23.4825 8.87987H1.5C1.16848 8.87987 0.850537 9.01157 0.616116 9.24599C0.381696 9.48041 0.25 9.79835 0.25 10.1299C0.25 10.4614 0.381696 10.7793 0.616116 11.0138C0.850537 11.2482 1.16848 11.3799 1.5 11.3799H23.4825L16.8663 17.9961C16.7469 18.1114 16.6516 18.2494 16.5861 18.4019C16.5206 18.5544 16.4861 18.7184 16.4847 18.8844C16.4832 19.0503 16.5149 19.2149 16.5777 19.3686C16.6406 19.5222 16.7334 19.6618 16.8508 19.7791C16.9681 19.8965 17.1077 19.9893 17.2613 20.0522C17.4149 20.115 17.5795 20.1466 17.7455 20.1452C17.9115 20.1437 18.0755 20.1093 18.228 20.0437C18.3805 19.9782 18.5184 19.883 18.6338 19.7636L27.3838 11.0136C27.6181 10.7792 27.7497 10.4613 27.7497 10.1299C27.7497 9.79842 27.6181 9.48053 27.3838 9.24612Z" fill="black" />
							</svg>
						</div>
					</div>
				</div>

				<div class="rev__items">
					<?php
					if (have_rows('video_reviews_repeater')) :
						while (have_rows('video_reviews_repeater')) : the_row();
							$video_id = get_sub_field('rutube_video_id');
							$preview  = get_sub_field('preview_image_url');

							if ($video_id && $preview) :
					?>
								<div class="rev__item js-rutube-video" data-video-id="<?php echo $video_id; ?>">
									<div class="rev__play">
										<svg width="49" height="57" viewBox="0 0 49 57" fill="none" xmlns="http://www.w3.org/2000/svg">
											<path d="M45.088 21.2415L10.748 1.40147C9.76643 0.820706 8.64856 0.510185 7.50805 0.501465C5.71518 0.501465 3.99575 1.21368 2.72801 2.48142C1.46026 3.74917 0.748047 5.4686 0.748047 7.26147V49.8415C0.748275 51.0312 1.06721 52.1992 1.67169 53.224C2.27617 54.2487 3.14413 55.0928 4.18532 55.6685C5.2265 56.2443 6.4029 56.5305 7.5922 56.4977C8.7815 56.4648 9.94028 56.1139 10.948 55.4815L45.328 33.7615C46.397 33.0925 47.2745 32.1579 47.8749 31.0489C48.4753 29.94 48.7782 28.6943 48.754 27.4335C48.7298 26.1726 48.3794 24.9396 47.737 23.8544C47.0945 22.7692 46.1819 21.869 45.088 21.2415Z" fill="white" />
										</svg>
									</div>
									<div class="rev__item-inner">
										<div class="video">
											<img class="video__media" src="<?php echo $preview; ?>" alt="Превью видеоотзыва">
										</div>
									</div>
								</div>
					<?php
							endif;
						endwhile;
					endif;
					?>
				</div>

			</div>
		</div>
	</section>
</div>
<?php
get_template_part('blocks/block', 'manager');
get_footer();
