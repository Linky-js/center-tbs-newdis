<?php
get_header();
$title   = get_post_field( 'post_title', $image_id );
?>
<section id="persona">
	<div class="container-fluid">
		<div class="row">
			<div class="col-ml-12 ">
				<div class="persona">
					<div class="avatar-wrap">
						<div class="avatar">
							<div class="img">
								<img src="<?php echo get_field("avatar")['sizes']['team']; ?>" alt="<?php echo $title; ?>">
							</div>
<!-- 							<div class="ratings" itemprop="aggregateRating" itemscope="" itemtype="http://schema.org/AggregateRating">
								<meta itemprop="bestRating" content="5" />
								<meta itemprop="worstRating" content="1" />
								<meta itemprop="ratingValue" content="<? //echo $ratings; ?>" />
								<meta itemprop="ratingCount" content="<? //echo $d2; ?>" />
								<div class="ratings-stars">
									<div class="ratings-stars-active" style="width: <? //echo floor($ratings * 20); ?>%"></div>
								</div>
								<? //echo $ratings; ?>
								<? /*if (get_field("rating")) {
	$ratings = get_field("rating");
} else {
	include(locate_template('template-parts/rating-generate.php'));
} */?>
							</div> -->
							<div class="button ct hidden-xs">
								<button class="btn" data-fancybox data-src="#popup-call" data-formtitle="Получить консультацию" data-formdesk="Заполните форму, мы свяжемся с вами" data-formtextarea="" data-formbtn="Получить консультацию" data-pagetitle="<?php the_title(); ?>"><span>Получить консультацию специалиста</span></button>
							</div>
						</div>
					</div>
					<div class="persona-body">
						<div class="name">
							<h1><?php the_title(); ?></h1>
						</div>
						<div class="position">
							<?php the_field('position'); ?>
						</div>

						<?php if (get_field("experience")) { ?>
							<div class="experience">
								Стаж <?php echo get_field("experience"); ?> <?php echo plural_form(get_field("experience"), array('год', 'года', 'лет')); ?>
							</div>
						<?php } ?>

						<?php if (get_field("education")) { ?>
							<div class="part">
								<div class="head">
									Образование, Курсы, Повышение квалификации
								</div>
								<div class="education">
									<?php
									$item_num = 0;

									while (have_rows('education')): the_row();
										$item_num++;
										$year = get_sub_field('year');
										$text = get_sub_field('text');
									?>
										<div class="item">
											<div class="year">
												<?php echo $year; ?>
											</div>
											<div class="text">
												<?php echo $text; ?>
											</div>
										</div>
									<?php
									endwhile;
									wp_reset_query();
									?>
								</div>
							</div>
						<?php } ?>

						<?php if (get_field("progress")) { ?>
							<div class="part">
								<div class="progress">
									<?php echo get_field("progress"); ?>
								</div>
							</div>
						<?php } ?>

						<?php
						// Массив изображений
						$gallery_arr = get_field('docs');
						if ($gallery_arr) {
						?>
							<div class="part">
								<div class="head">
									Дипломы и сертификаты
								</div>
								<div class="docs">
									<?php
									// Массив изображений
									$gallery_arr = get_field('docs');
									foreach ($gallery_arr as $image):
									?>
										<div class="image">
											<a href="<?php echo $image['url']; ?>" class="frame" data-fancybox='docs-<?php echo $building_row; ?>'>
												<img src="<?php echo $image['sizes']['team']; ?>">
											</a>
										</div>
									<?php
									endforeach;
									?>
								</div>
							</div>
						<?php } ?>
						<?php if (get_field("sertifikat")) { ?>
						<div class="name">
							<h3>
								<?php echo get_field("sertifikat"); ?>
							</h3>
						</div>
						<?php } ?>
						<div class="sert">
							<?php
							if (have_rows('licenzii')) :
							while (have_rows('licenzii')) : the_row();
							?>
							<div class="sert-item">
								<a href="<?php the_sub_field('licenziya_foto'); ?>" rel="noopener noreferrer nofollow" data-fancybox='<?php the_sub_field('licenziya_foto'); ?>'>
									<img src="<?php the_sub_field('licenziya_foto'); ?>" alt="<?php the_sub_field('alt_lic'); ?>">
								</a>
							</div>
							<?php endwhile;
							else :
							endif;
							?>
						</div>	
						<?php if (get_field("cena-doc")) { ?>
  <div class="part">
    <div class="progress">
      <?php echo get_field("cena-doc"); ?>
    </div>
  </div>
<?php } ?>

						<div class="button ct visible-xs">
							<button class="btn" data-fancybox data-src="#popup-call" data-formtitle="Получить консультацию" data-formdesk="Заполните форму, мы свяжемся с вами" data-formtextarea="" data-formbtn="Получить консультацию" data-pagetitle="<?php the_title(); ?>"><span>Получить консультацию специалиста</span></button>
						</div>
					</div>
				</div>

				<?php
				$review_arr = get_field('review');
				if ($review_arr) {
				?>
					<section class="review-video">
						<div class="head">
							Отзывы
						</div>
						<div class="person-reviews">
							<div class="review-video-slider">
								<?php
								$alt = get_the_title();

								$args = array(
									'post_type' => array('reviews'),
									'showposts' => -1,
									'post__in' => $review_arr,
									'meta_query'     => [
										[ // Проверяет существование поля у записи
											'key' => 'video-id',
											'compare' => 'EXISTS'
										],
										[ // Проверяет заполненность поля
											'key' => 'video-id',
											'compare' => '!=',
											'value' => ''
										]
									]
								);
								$the_query = new WP_Query($args);
								$video_num = 0;
								$count_reviews = str_pad($the_query->found_posts, 2, '0', STR_PAD_LEFT);
								while ($the_query->have_posts()) : $the_query->the_post();
									$video_num++;
									$video = get_field('video-id');
									$YouTube_ID = YouTubeID($video); // ID видео с YouTube
								?>
									<div class="slide">
										<div class="video js-video">
											<a class="video__link" href="https://youtu.be/<? echo $YouTube_ID; ?>" id="<? echo $YouTube_ID; ?>">
												<picture>
													<source srcset="https://i.ytimg.com/vi_webp/<? echo $YouTube_ID; ?>/<?php echo YouTubeRes($YouTube_ID); ?>.webp" type="image/webp">
													<img class="video__media" src="https://i.ytimg.com/vi/<? echo $YouTube_ID; ?>/<?php echo YouTubeRes($YouTube_ID); ?>.jpg" alt="<? echo $alt . ' — ' . $video_num . ' / ' . get_field('company', 'option')['brand']; ?>">
												</picture>
											</a>
											<button class="video__button" aria-label="Запустить видео">
												<svg width="68" height="48" viewBox="0 0 68 48">
													<path class="video__button-shape" d="M66.52,7.74c-0.78-2.93-2.49-5.41-5.42-6.19C55.79,.13,34,0,34,0S12.21,.13,6.9,1.55 C3.97,2.33,2.27,4.81,1.48,7.74C0.06,13.05,0,24,0,24s0.06,10.95,1.48,16.26c0.78,2.93,2.49,5.41,5.42,6.19 C12.21,47.87,34,48,34,48s21.79-0.13,27.1-1.55c2.93-0.78,4.64-3.26,5.42-6.19C67.94,34.95,68,24,68,24S67.94,13.05,66.52,7.74z"></path>
													<path class="video__button-icon" d="M 45,24 27,14 27,34"></path>
												</svg>
											</button>
										</div>
									</div>
								<?php
								endwhile;
								wp_reset_query();
								?>
							</div>
							<div class="review-video-slider-arrow"></div>
						</div>
					</section>

					<?php
					$reviews = [];
					$args = array(
						'post_type'  => array('reviews'),
						'showposts'  => -1,
						'post__in' => $review_arr,
						'meta_query' => [
							[ // Проверяет существование поля у записи
								'key'     => 'review',
								'compare' => 'EXISTS'
							],
							[ // Проверяет заполненность поля
								'key'     => 'review',
								'compare' => '!=',
								'value'   => ''
							]
						]
					);
					$the_query = new WP_Query($args);
					$posts = $the_query->posts;
					if ($posts) {
					?>
						<section class="reviews">
							<?php
							while ($the_query->have_posts()) : $the_query->the_post();
								$reviews[] = [
									'name'       => get_the_title(),
									'review'     => get_field('review'),
									'avatar'     => get_field('avatar'),
									'image'      => get_field('image'),
									'city'       => get_field('city'),
									'position'   => get_field('position'),
									'blockquote' => get_field('blockquote'),
								];

							endwhile;
							wp_reset_query();
							get_template_part('template-parts/review-slider', null, ['reviews' => $reviews]);
							?>
						</section>
					<?php } ?>

				<?php } ?>		
			</div>
<!-- 			<div class="col-ml-4 ">
				<div class="persons-list">
					<div class="head">
						Другие сотрудники
					</div>
					<div>
						<?php
						/*$args = array(
							'post_type' => array('team'),
							'showposts' => 10,
							'post__not_in' => array(get_the_ID()),
						);
						$team_num = 0;
						$the_query = new WP_Query($args);
						while ($the_query->have_posts()) : $the_query->the_post();
							$progress = get_field('progress');
						*/?>
							<a href="<?php //echo get_permalink(); ?>" class="team">
								<div class="avatar-team">
									<div class="avatar">
										<img src="<?php //echo get_field("avatar")['sizes']['team']; ?>">
									</div>
								</div>
								<div class="body">
									<div class="name">
										<?php //the_title(); ?>
									</div>
									<div class="position">
										<?php //the_field('position'); ?>
									</div>
									<?php //include(locate_template('template-parts/rating-generate.php')); ?>
									<div class="ratings micro">
										<div class="ratings-stars">
											<div class="ratings-stars-active" style="width: <? //echo floor($ratings * 20); ?>%"></div>
										</div>
										<? //echo $ratings; ?>
									</div>
								</div>
							</a>
						<?php
						/*endwhile;
						wp_reset_query()
						*/?>
					</div>
					<div class="link">
						<a href="<?php //echo home_url('/team/'); ?>">Все сотрудники</a>
					</div>
				</div>
			</div> -->
		</div>
	</div>
</section>

<?php
get_footer();
?>