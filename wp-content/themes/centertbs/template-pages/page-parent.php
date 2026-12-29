<?php /* Template Name: Страница "Родительская" */ ?>
<?php
get_header();

// Определение мобильного устройства
// Подключение и иниализация
get_template_part('functions/Mobile_Detect');
$detect = new Mobile_Detect;
?>

<section id="pages" class="bg_modules">
	<div class="container-fluid">
		<?php ctbs_breadcrumbs(); ?>
		<div class="row">
			<div class="col-m">
				<h1><?php the_title(); ?></h1>
				<?php
				$stati_children = new WP_Query(array(
					'post_type'      => 'page',
					'posts_per_page' => -1,
					'post_parent'    => get_the_ID(),
					'post__not_in'   => array(516, 9426, 9424, 9422, 9420, 9416, 9410, 9408, 9406, 9403, 9388),
					'orderby'        => 'ID',
					'order'          => 'ASC',
				));

				while ($stati_children->have_posts()): $stati_children->the_post();
					if (! is_null(get_field('hide_on_parent')) && get_field('hide_on_parent')) {
						continue;
					}
					$p_class = '';
					$text = '';
					$bg = '';
					$img = '';
					$alt = '';

					$hero3 = get_field('hero3');
					if (!empty($hero3) && isset($hero3[0])) {
						$item = $hero3[0];

						$text = $item['group__text']['text'] ?? '';

						if ($text !== '') {
							$style = $item['group__style']['style'] ?? [];

							if (is_array($style) && in_array('white-text', $style, true)) {
								$p_class = 'hero-white';
							}

							$bg  = $item['group__style']['bg']['url'] ?? '';
							$img = $item['group__style']['person']['url'] ?? '';
							$alt = $item['group__style']['person']['alt'] ?? '';
						}
					} else {
						if (get_field('hero-white_text')) {
							$p_class = 'hero-white';
						}

						$text = get_field('hero-header');

						$group = get_field('group');

						$bg = $group['hero-bg']['url'] ?? '';

						// Если hero-bg-sm в ACF возвращает массив изображения
						$img = $group['hero-bg-sm']['url'] ?? '';

						// Если у изображения есть alt
						$alt = $group['hero-bg-sm']['alt'] ?? '';
					}
				?>
					<a href="<?php the_permalink(); ?>" class="item item__category <?php echo $p_class; ?>" style="background-image: url(<?php echo $bg; ?>)">
						<?php if ($img !== ''): ?>
							<div class="image image__category">
								<img src="<?php echo $img; ?>" alt="<?php echo $alt; ?>">
							</div>
						<?php endif; ?>
						<div class="body body__category">
							<div class="title list">
								<?php echo str_replace("h1", "h2", $text); ?>
							</div>
							<div class="button">
								<span class="btn"><span>Подробнее...</span></span>
							</div>
						</div>
					</a>
				<?php
				endwhile;
				wp_reset_query();
				?>
				<div>
					<a href="https://dreremin.ru/bez_operacii_organic" rel="noopener noreferrer nofollow" target="_blank">
						<picture>
							<source srcset="/wp-content/uploads/2024/sustav-mob.jpg" media="(max-width: 768px)">
							<img class="article-img" src="/wp-content/uploads/2024/sustav.jpg" alt="Как лечить тазобедренный сустав без операции">
						</picture>
					</a>
				</div>
				<div>
					<a href="https://dreremin.ru/book?utm_medium=organic&utm_campaign=centertbs.ru" rel="noopener noreferrer nofollow" target="_blank">
						<picture>
							<source srcset="/wp-content/uploads/2024/book-mob.jpg" media="(max-width: 768px)">
							<img class="article-img" src="/wp-content/uploads/2024/book.jpg" alt="Книга Я поставлю вас на ноги. Эндопротезирование тазобедренного сустава — не приговор">
						</picture>
					</a>
				</div>
			</div>
		</div>
	</div>
</section>

<?php
//	Менеджер
if (! get_field($field_preffix . 'manager-off', $field_postfix)) {
	include_once(locate_template('blocks/block-manager.php'));
}

get_footer();
