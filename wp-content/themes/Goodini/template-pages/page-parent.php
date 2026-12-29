<?php /* Template Name: Страница "Родительская" */?>
<?php get_header(); ?>	
<?php //get_template_part('template-parts/bg-modules'); // Фон ?>
<?php 
	// Определение мобильного устройства
	// Подключение и иниализация
	get_template_part('functions/Mobile_Detect');
	$detect = new Mobile_Detect;
?>
	
	<section id="pages" class="bg_modules">
		<div class="container-fluid">
			<div class="row">
				<div class="col-m">
					<h1><?php the_title(); ?></h1>
				<?php	
				$stati_children = new WP_Query(array(
						'post_type' => 'page',
					    'posts_per_page' => -1,
						'post_parent' => get_the_ID(),
						'post__not_in' => array(516),
						'orderby'        => 'ID',
						'order'          => 'ASC',
					)
				);	
				while($stati_children->have_posts()): $stati_children->the_post();
					if( !is_null(get_field('hide_on_parent')) && get_field('hide_on_parent'))continue;
					$p_class = "";
					if(get_field('hero3') && get_field('hero3')[0]['group__text']['text']){
						if(in_array('white-text', get_field('hero3')[0]['group__style']['style'])) {
							$p_class = 'hero-white';
						}
						$text = get_field('hero3')[0]['group__text']['text'];
						$bg = get_field('hero3')[0]['group__style']['bg']['url'];
						$img = get_field('hero3')[0]['group__style']['person']['url'];
						$alt = get_field('hero3')[0]['group__style']['person']['alt'];
					}else{
						if(get_field('hero-white_text')) {
							$p_class = 'hero-white';
						}
						$text = get_field('hero-header');
						$bg = get_field('group')['hero-bg']['url'];
						$img = get_field('group')['hero-bg-sm'];
					}
				?>
					<a href="<?php the_permalink(); ?>" class="item <?php echo $p_class; ?>" style="background-image: url(<?php echo $bg; ?>)">
						<div class="image">
							<img src="<?php echo $img; ?>" alt="<?php echo $alt; ?>">
						</div>
						<div class="body">
							<div class="title list">
								<?php echo str_replace("h1","h2",$text); ?>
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
if(!get_field($field_preffix.'manager-off',$field_postfix)){
	include_once(locate_template('blocks/block-manager.php'));
}

get_footer(); 
?>