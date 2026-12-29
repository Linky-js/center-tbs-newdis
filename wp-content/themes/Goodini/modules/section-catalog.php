<?php
if(in_array('noindex',get_sub_field('section-activity')['section-check'])){
	echo '<noindex>';
}
?>
<?php

// Глобальные настройки товаров
	$main_setting_products = get_field('main_setting-products', 'option');
	$main_setting_products_style = $main_setting_products['style'];
	
	if(in_array ('center', $main_setting_products_style)){
		$class_center = "ct";
	}
	
	$catalog_style = get_sub_field('style'); // Оформление
	$type_output = $catalog_style['type-output']; // Варианты вывода
	$click = $catalog_style['click'];
	$max_carts = $catalog_style['max-carts'];

	$subcats = get_sub_field('subcats'); // Выборочные подкатегории
	$subcat_IDs = get_sub_field('carts-in-cats'); // Товары из категории
	$carts = get_sub_field('carts'); // Выборочные товары

// Максимальное количество постов
	if($max_carts){
		$max_carts	= $max_carts;
	} else {
		$max_carts = -1;
	}
	
// Глобальные настройки товаров
	$main_setting_products = get_field('main_setting-products', 'option');
	$main_setting_products_header = $main_setting_products['header'];
	$main_setting_products_style = $main_setting_products['style'];

// Подкатегории 
if($subcat){
	if($subcats){
		$parent_ID = '';
		$include_ID = $subcats;
	}else{
		$parent_ID = $subcat_IDs[0];
		$include_ID = '';
	}

		
// Массив терминов
	$terms_arr = array(
		'taxonomy' => 'catalog_category',
		'parent' => $parent_ID,
		'include' => $include_ID,
	);
	$terms = get_terms($terms_arr);
	$terms_count = wp_count_terms($terms_arr);
	
// Оформление кнопок подкатегорий
	$btn_radius = get_field('btn','option')['radius'];
	if($btn_radius=='circle'){
		$radius = '80';
	}elseif($btn_radius=='round'){
		$radius = '7';
	}else{
		$radius = '0';
	}
?>


<section id="subcatalog">
	<div class="container-fluid">
	
		<?php 
		// Если есть заголовок и не выбраны подкатегории
		if(get_sub_field('header') && $subcat){ ?>
		<div class="row">
			<div class="col-s">
				<div class="header list">
					<?php the_sub_field('header'); ?>
				</div>
			</div>
		</div>
		<?php } ?>
		
		<div class="terms-wrap">
			<div class="terms-btns <?php echo 'terms_count-'.$terms_count; ?>">
				<?php
				foreach( $terms as $term ){
					$term_name = $term -> name;
					$term_ID = $term -> term_id;
					$term_img_arr = get_field('setting-cats',$term)['image-cat'];
					$term_img_width = $term_img_arr['width'];
					$term_img_height = $term_img_arr['height'];				
					if($term_img_width > $term_img_height){
						$term_img_size = $term_img_arr['sizes']['item'];
					} else {
						$term_img_size = $term_img_arr['sizes']['team'];
					}
					//print("<pre>".print_r($tax_setting,true)."</pre>");

				?>
				<div class="cats_btn <?php echo $cats_class; ?>">
					<a class="item autoheight" href="<?php echo get_term_link($term_ID); ?>" style="border-radius: <?php echo $radius; ?>px;">
						<?php echo $term_name; ?>
					</a>
				</div>
				<?php } ?>
			</div>
		</div>
		
	</div>
</section>

<?php } ?>

	<section id="catalog" class="catalog-section">
		<div class="container-fluid">
		
			<?php 
			// Если есть заголовок и не выбраны подкатегории
			if(get_sub_field('header') && empty($subcat)){ ?>
			<div class="row">
				<div class="col-s">
					<div class="header list">
						<?php the_sub_field('header'); ?>
					</div>
				</div>
			</div>
			<?php } ?>
			
			<div class="carts cards-flex <?php echo in_array ('card-center', $main_setting_products_style) ? "cards-center" : ""; ?>">
				
			<? // Подкатегории ?>
			<?php
			// Вывести, если подкатегории среди товаров
			if($type_output != 'products' && $subcats){
			if($type_output == 'cats-and-products'){
				echo '<div class="terms-wrap">';
			}
				foreach( $subcats as $term_id ){
					$term = get_term( $term_id, 'catalog_category' );
					$term_name = $term->name;
					$term_link = get_term_link( $term_id, 'catalog_category');
					$image = get_field('tax-setting','catalog_category_'.$term_id)['cats']['image'];
				?>
					<a href="<?php echo $term_link; ?>" class="card-item">
						<div class="cart autoheight <?php echo $click_class; ?> " data-cart="cart-wrap-<?php echo get_the_ID() ; ?>">
							<div class="image">
								<div class="">
									<img 
									class="lazy"
									src="<?php echo wp_get_attachment_image_url($image,'team'); ?>" 
									alt="<?php echo $term_name; ?>"
									>
								</div>
							</div>
							<div class="body <?php echo $class_center; ?>">
								<div class="name">
									<?php echo $term_name; ?>
								</div>
							</div>
						</div>
					</a>
				<?php } ?>
				<?php 
			if($type_output == 'cats-and-products'){
				echo '</div>';
			} ?>
			<?php } ?>
			
			<? // Товары ?>
			<?php 
			// Вывести, если не выбраны только подкатегории
			if($type_output != 'cats'){
				// Если выбраны товары из категории (категорий)
				if($subcat_IDs){
					$args = array(
						'post_type' => array('catalog'),
						'showposts' => $max_carts,
						//'cat' => 16,
						'order' => 'ASC',
						'tax_query' => array(
							array(
								'taxonomy' => 'catalog_category',
								'field'    => 'id ',
								'terms'    => $subcat_IDs
							)
						)
					);
				// Если выбраны товары выборочные
				}elseif($carts){
					$args = array(
						'post_type' => array('catalog'),
						'showposts' => $max_carts,
						'post__in' => $carts,
						'orderby' => 'post__in',
					);
				// Все товары выводятся
				}else{
					$args = array(
						'post_type' => array('catalog'),
						'showposts' => $max_carts,
						'order' => 'ASC',
					);
				}	
				$the_query = new WP_Query( $args );
				while ( $the_query->have_posts() ) : $the_query->the_post();
				?>
					<?php include(locate_template('catalog-parts/product-item.php'));?>
				<?php 
				endwhile; 
				wp_reset_query();
			}
			?>
			</div>
			
			<? // Подвал ?>
			<div class="row">
				<div class="col-s">
					<div class="footer list">
						<?php the_sub_field('footer'); ?>
					</div>
				</div>
			</div>
			
		</div>
	</section>
	
<script>
$(document).ready(function(){
	$('#catalog .cart-popup').click(function(){
		$artWrapID = $(this).data("cart");
		$('body').addClass('hiddenbody blur');
		$('#carts-wrap').addClass('show');
		$('#carts-wrap .cart-wrap').removeClass('active');
		$('#carts-wrap #'+$artWrapID).addClass('active');
	});
	$('#carts-wrap #cart-close').click(function(){
		$('body').removeClass('hiddenbody blur');
		$('#carts-wrap').removeClass('show');
		$('#carts-wrap .cart-wrap').removeClass('active');
		return false;
	});
});
</script>
<?php
if(in_array('noindex',get_sub_field('section-activity')['section-check'])){
	echo '</noindex>';
}
?>