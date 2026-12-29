<?php
// Определение типа записи
include(locate_template('template-parts/type-page.php'));

$catalog_design = get_field('catalog-design', 'option');
$catalog_disable = $catalog_design['disable'];

// Первый экран не отключен
if (!in_array('catalog-hero', $catalog_disable)) {

	// первый экран
	if (get_field($field_preffix_hero . 'hero3', $field_postfix) && get_field($field_preffix_hero . 'hero3', $field_postfix)[0]['group__text']['text']) {
		include_once(locate_template('template-parts/hero3.php'));
	} else {
		include_once(locate_template('template-parts/hero.php'));
	}
}

// Преимущества
if (have_rows($field_preffix_modules . 'bullets', $field_postfix)):
	while (have_rows($field_preffix_modules . 'bullets', $field_postfix)) : the_row();
		echo '<div class="g-benefits">';
		include_once(locate_template('modules/section-bullets.php'));
		echo '</div>';
	endwhile;
endif;

// Количество постов текущего термина
$count_parent_posts = get_term($term_cat_ID)->count;

// Определение наличия дочерних терминов и суммирование количества постов
$terms = get_term_children($term_cat_ID, $taxonomy);
$count_child_posts = 0;
foreach ($terms as $key => $value) {
	$count_child_posts += get_term($value)->count;
}

// Общее количество постов таксономии
$count_posts = $count_parent_posts + $count_child_posts;

if (!get_field($field_preffix_hero . 'disable-catalog', $field_postfix) && have_posts()) {
?>

	<section id="balls-cart" class="">
		<div class="container-fluid">
			<div class="carts-wrap">

				<div id="filterbar">
					<div id="filter_close">
						<svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 512 512" xmlns:v="https://vecta.io/nano">
							<path d="M384 128h0c-8.3-8.3-21.8-8.3-30.2 0L256 225.8 158.2 128c-8.3-8.3-21.8-8.3-30.2 0h0c-8.3 8.3-8.3 21.8 0 30.2l97.8 97.8-97.8 97.8c-8.3 8.3-8.3 21.8 0 30.2h0c8.3 8.3 21.8 8.3 30.2 0l97.8-97.8 97.8 97.8c8.3 8.3 21.8 8.3 30.2 0h0c8.3-8.3 8.3-21.8 0-30.2L286.2 256l97.8-97.8c8.3-8.4 8.3-21.9 0-30.2z" />
						</svg>
					</div>
					<?php get_template_part('catalog-parts/filter-before'); ?>
					<?php get_template_part('catalog-parts/filter', null, ['container' => '#products .carts']); ?>
					<?php get_template_part('catalog-parts/filter-after'); ?>
				</div>

				<div id="products">

					<?php
					if (
						in_array('catalog-hero', $catalog_disable) ||
						(
							empty(get_field($field_preffix_hero . 'hero-header', $field_postfix)) &&
							empty(get_field($field_preffix_hero . 'hero3', $field_postfix)) &&
							empty(get_field($field_preffix_hero . 'hero3', $field_postfix)[0]['group__text']['text'])
						)
					) { ?>
						<div id="catalog__title">
							<?php // если есть меню и если это страница и у неё есть родитель, то включаем крошки 
							?>
							<?php if (has_nav_menu('main_menu') && ((is_page() && ($post->post_parent !== 0)) || is_tax())) { ?>
								<div id="breadcrumbs">
									<?php if (function_exists('dimox_breadcrumbs')) dimox_breadcrumbs(); ?>
								</div>
							<?php } ?>
							<div class="header list">
								<?php if (is_tax('faq_category')): ?>
									<h2><?php echo $post_name; ?></h2>
								<?php else: ?>
									<h1><?php echo $post_name; ?></h1>
								<?php endif; ?>
							</div>
						</div>
					<?php } ?>


					<?php get_template_part('catalog-parts/product-before'); ?>
					<?php get_template_part('catalog-parts/sorting'); ?>

					<div class="products-row carts">
						<?php while (have_posts()): the_post();	?>
							<?php include(locate_template('catalog-parts/product-item.php')); ?>
						<?php endwhile;	?>
					</div>

					<?php get_template_part('template-parts/pagination-next', null, ['container' => '#products .carts']); ?>
					<?php get_template_part('template-parts/pagination'); ?>


				</div>

			</div>
		</div>
	</section>

<?php
}

// Модули
include_once(locate_template('template-parts/modules.php'));

//	Менеджер
include_once(locate_template('blocks/block-manager.php'));
?>