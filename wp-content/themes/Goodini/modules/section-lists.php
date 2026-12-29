<?php
if(in_array('noindex',get_sub_field('section-activity')['section-check'])){
	echo '<noindex>';
}
?>
<?php 
//	Расположение списка [left, center, right]
$type = get_sub_field('style')['type'];

// Дополнительный класс
$add_class = get_sub_field('style')['class'];

//	Фон (цвет)
$bg_color = get_sub_field('style')['bg_color'];

//	Фоновая картинка
$bg_image = get_sub_field('style')['bg-image'];
$bg_image_style = "";
if($bg_image && $bg_color=='style-bg-image'){
	$bg_image = 'style="background-image: url('.$bg_image.');"';
}

//	Картинка
$image = get_sub_field('style')['image'];
$title   = get_post_field( 'post_title', $image_id );
//	Вертикальное выравнивание текста [top, center, bottom]
$align = get_sub_field('style')['align'];

//	Вертикальное выравнивание персонажа [top, center, bottom]
$align_img = get_sub_field('style')['align-img'];

//	Тип иконки [none, only, unique]
$icons = get_sub_field('style')['icons'];
$icons_class = "";
if($icons != "none"){ 
	$icons_class = "icon-".$icons;
}

//	Единая иконка для всех пунктов
$icon_only = get_sub_field('style')['icon-only'];

//	Белый текст
$text_white = "";
if(!empty(get_sub_field('style')['design']['text_white'])){
	$text_white = 'text_white';
}

//	Оформление
$design="";
$design_arr = get_sub_field('style')['design'];				// массив блока Внешний вид
if( $design_arr ){
	foreach( $design_arr as $design_key ){ $design .=' design-'.$design_key; }
}

// Поиск текста и извлечение из него тега h2 для записи в alt изображения
//$alt_text = !empty(get_sub_field('header')) ? get_sub_field('header') : "";
//preg_match("~<h2>(.*)</h2>~",$alt_text,$alt_preg);
//$alt_h2 = !empty($alt_preg) ? strip_tags($alt_preg[1]) : "";
//$alt = $alt_h2;
/*if($image) {
	if($image['alt']) {
		$alt = $image['alt'];
	}else{
		$alt = $alt_h2;
	}
}*/
?>
	<section id="<?php echo $building_row; ?>" class="lists lists-<?php echo $type; ?> align-<?php echo $align; ?> align_img-<?php echo $align_img; ?> <?php echo $bg_color; ?> <?php echo $icons_class; ?> <?php echo $text_white; ?> <?php echo $design; ?>  <?php echo $add_class; ?>" <?php echo $bg_image; ?> >
		<div class="container-fluid">
			<div class="row">
			
				<?
				//	Расположение списка слева или справа
				//	==========
				if($type != "center"){
					// Определение классов секций и порядка отображения
					if($type == "left"){
						$type_col_1 = 'col-lg-7 col-ml-7 col-xs-12 order-1';
						$type_col_2 = 'col-lg-5 col-ml-5 col-xs-12 order-2';
					}else{
						$type_col_1 = 'col-lg-7 col-ml-7 col-xs-12 order-2';
						$type_col_2 = 'col-lg-5 col-ml-5 col-xs-12 order-1';
					}
				?>
				<div class="<?php echo $type_col_1; ?>">
					<div class="text-flex">
						<div class="text-wrap">
						
							<?php if(get_sub_field('header')){ ?>
							<div class="header list">
								<?php the_sub_field('header'); ?>
							</div>
							<?php } ?>
							
							<?php if(get_sub_field('list-1') || get_sub_field('list-2')){ ?>		 
							<div class="list-block">
								<div class="item list-1 <?php echo get_sub_field('list-2') ? "" : "only" ; ?>">
									<?php if(get_sub_field('name-list-1')){ ?>
									<div class="name-list">
										<?php the_sub_field('name-list-1'); ?>
									</div>
									<?php } ?>
									<ul>
									<?php 
									while( have_rows('list-1') ): the_row(); 
										$text = get_preg_field('text', 1);
										?>	
										<li>
											<?php if($icons != "none"){ ?><span class="icon">
                                                <img src="<?php echo $icons_class == "icon-only" ? $icon_only : get_sub_field('icon') ; ?>" alt="Иконка"></span><?php } ?>
											<span class="text"><?php echo $text; ?></span>
										</li>
									<?php 
									endwhile;
									wp_reset_query();
									?>
									</ul>
								</div>
								<?php if(get_sub_field('list-2')){ ?>
								<div class="item list-2">
									<?php if(get_sub_field('name-list-2')){ ?>
									<div class="name-list">
										<?php the_sub_field('name-list-2'); ?>
									</div>
									<?php } ?>
									<ul>
									<?php 
									while( have_rows('list-2') ): the_row(); 
										$text = get_preg_field('text', 1);
										?>	
										<li>
											<?php if($icons != "none"){ ?>
											<span class="icon">
												<img src="<?php echo $icons_class == "icon-only" ? $icon_only : get_sub_field('icon') ; ?>" alt="Иконка">
											</span>
											<?php } ?>
											<span class="text"><?php echo $text; ?></span>
										</li>
									<?php 
									endwhile;
									wp_reset_query();
									?>
									</ul>
								</div>
								<?php } ?>
							</div>
							<?php } ?>
							
							<?php if(get_sub_field('footer')){ ?>
							<div class="footer list">
								<?php the_sub_field('footer'); ?>
							</div>
							<?php } ?>
							
						</div>
					</div>
				</div>
			
				<div class="<?php echo $type_col_2; ?>">
				<?php if($image){ ?>
					<div class="image-flex">
						<div class="image">
							<img src="<?php echo $image; ?>" loading="lazy" alt="<?php echo $title; ?>">
						</div>
					</div>
				<?php } ?>
				</div>
				
				<?
				//	Расположение списка по краям от картинки в центре
				//	==========
				}else{
				?>
				<?php } ?>
				
			</div>
		</div>
	</section>
<?php
if(in_array('noindex',get_sub_field('section-activity')['section-check'])){
	echo '</noindex>';
}
?>