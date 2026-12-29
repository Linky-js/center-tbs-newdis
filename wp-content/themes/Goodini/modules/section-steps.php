<?php
if(in_array('noindex',get_sub_field('section-activity')['section-check'])){
	echo '<noindex>';
}
?>
<?php 
$type = get_sub_field('style')['type'];

//	Тип кнопки 
$btn_type = get_sub_field('style')['btn-type'];

// Дополнительный класс
$add_class = get_sub_field('style')['class'];

// Проверка и вывод классов оформления секции
$design_arr = get_sub_field('style')['design'];				// массив блока Внешний вид
$design="";
if( $design_arr ){
	foreach( $design_arr as $design_key ){ $design .=' design-'.$design_key; }
}
$design_circle = in_array ('circle', $design_arr);			// проверяет, включено ли оформление круглой картинки
$design_text = in_array ('text', $design_arr);			// проверяет, влючен ли текст в картинке
$design_circle_img = "";
if($design_circle && !$design_text){
	$design_circle_img = "-circle";
}
$design_full = in_array ('full', $design_arr);			// проверяет, отключена ли обрезка фото
if($design_full){
	$design_size_img = "large";
	$design_size_img_th = "micro";
}else{
	$design_size_img = "item";
	$design_size_img_th = "micro-item";
}
?>
	<section id="<?= $building_row; ?>" class="steps-section steps-<?= $type; ?> <?= $design; ?> <?= $add_class; ?> ">
		<div class="container-fluid">
		
			<?php if(get_sub_field('header')){ ?>
			<div class="header list">
				<?php the_sub_field('header'); ?>
			</div>
			<?php } ?>
			
			<div class="steps-row">
			<?php 
			// Общее количество ступеней
			$count = count( get_sub_field( 'repeater' ) );
			$item_num = 0;
			
			while( have_rows('repeater') ): the_row(); 
				$item_num++;
				$image = get_sub_field('icon');
				$gallery_arr = get_sub_field('gallery');
				$num = get_sub_field('num');
				$head = get_preg_field('head', 1);
				$desc = get_sub_field('desk');
				
				if ($image) {
					$alt = $image['alt'] ? $image['alt'] : strip_tags($head);
				}
				?>	
				
				<div class="step-item">
					
					<?php // Картинка ?>
					<?php if(($type=='image') && ($image)){ ?>
					<div class="step-image">
						<div class="">
							<img src="<?= $image['sizes'][$design_size_img]; ?>" loading="lazy" alt="<?= $alt; ?>" title="<?= $image['title']; ?>" />
						</div>
					</div>
					<?php } ?>
					
					<?php // Иконка ?>
					<?php if(($type=='icon') &&($image)){ ?>
					<div class="step-icon">
						<<?= $tag_item; ?> <?= $content_item; ?>>
							<img src="<?= $image['url']; ?>" loading="lazy" alt="<?= $alt; ?>" title="<?= $image['title']; ?>">
						</<?= $tag_item; ?> >
					</div>
					<?php } ?>
					
					<?php // Цифры ?>
					<?php if($type=='nums' && ($num)){ ?>
					<div class="step-number">
						<?= $num; ?>
					</div>
					<?php } ?>
					
					<?php // Номер ступени ?>
					<?php if($type=='steps'){ ?>
					<div class="step-num">
						<?= $item_num; ?>
					</div>
					<?php } ?>
				
					<?php if($head || $desc){ // Тело ступени ?>
					<div class="step-body">
					
						<?php if($head){ // Заголовок ?>
						<div class="step-head">
							<?= $head; ?>
						</div>
						<?php  } ?>
					
						<?php if($desc){ // Описание ?>
						<div class="step-desc list">
							<?= $desc; ?>
						</div>
						<?php  } ?>
					</div>
					<?php } ?>
					
				</div>
				
			<?php 
			endwhile;
			wp_reset_query();
			?>
			</div>
			
			<?php if(get_sub_field('footer')){ ?>
			<div class="footer list">
				<?php the_sub_field('footer'); ?>
			</div>
			<?php } ?>
			
		</div>
	</section>
<?php
if(in_array('noindex',get_sub_field('section-activity')['section-check'])){
	echo '</noindex>';
}
?>