<?php 
	get_header();
	
// Определение типа записи
	include(locate_template('template-parts/type-page.php'));
	
// первый экран
	include_once(locate_template('template-parts/hero.php'));
?>
<?php  
$promotionsIDs = get_sub_field('promo'); 
$promotions_setting = get_field('promotions-setting','option'); 
$promotions_classes = implode(' ', $promotions_setting['style']);
if(!in_array('promo-full',$promotions_setting['style'])){
	$promotions_classes_nofull = 'promo-nofull';
}

?>

	<section id="promotions" class="promotions-section <?php echo $promotions_classes.' '.$promotions_classes_nofull;?> bg_modules">
		<div class="container-fluid">
		<div class="row">
		<div class="col-m">
			<?php
			while ( have_posts() ) : the_post();
				$title = get_the_title();
				
				// Баннеры
				$images = get_field('image'); 
				$images_LG = $images['lg']; 
				$images_MD = $images['md']; 
				$images_XS = $images['xs']; 

				// Детали
				$details = get_field('details'); 
				$deadline = $details['deadline']; 
				$price_start = $details['price-start']; 
				$price_end = $details['price-end']; 
				$price_text = $details['price-text']; 

				// Краткое описание
				$intro = get_field('intro'); 

				// Полное описание
				$content = get_field('content'); 

				// Примечания
				$small = get_field('small'); 

				// Товары по акции
				$productIDs = get_field('products'); 

				// Поиск текста и извлечение из него тега h2 для записи в alt изображения
				preg_match("~<h2>(.*)</h2>~",$intro,$alt_preg);
				$alt = strip_tags($alt_preg[1]);
			?>
			<div class="slide">
				<div class="item <?php echo $intro ? "intro-true" : ""; ?>">
					<picture class="image">
						<source srcset="<?php echo $images_XS['url'];?>" media="(max-width: 767px)">
						<source srcset="<?php echo $images_MD['url'];?>" media="(max-width: 1440px)">
						<img src="<?php echo $images_LG['url'];?>" alt="<?php echo $alt;?>">
					</picture>
					<?php if($intro){ ?>
						<div class="wrap list">
							<div class="intro">
								<?php echo $intro; ?>
							</div>
						</div>
					<?php } ?>
				</div>
			</div>
			<?php 
			endwhile;
			wp_reset_query();
			?>
		</div>	
		</div>	
		</div>	
	</section>

<?php 
// Модули
	include_once(locate_template('template-parts/modules.php'));
	
//	Менеджер
	include_once(locate_template('blocks/block-manager.php'));


	get_footer(); 
?>