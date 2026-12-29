<?php
if(in_array('noindex',get_sub_field('section-activity')['section-check'])){
	echo '<noindex>';
}
?>
<?php 
// Фон
$stylegroup = get_sub_field('style-group')['style-bg'];
$stylegroup_color = '';
if($stylegroup!='style-bg-none'){
	$stylegroup_color = "bg-color";
} 

// Вертикальное выравнивание
$stylegroup_align = get_sub_field('style-group')['style-align'];

// Уникальный класс
$stylegroup_class = get_sub_field('style-group')['style-class'];

// Белый текст
$stylegroup_white_text = get_sub_field('style-group')['style-white-text'];
$class_white_text = "";
if($stylegroup_white_text==1){
	$class_white_text = "white-text";
}
?>


	<section id="<?php echo $building_row; ?>" class="content-big <?php echo $stylegroup_color.' '.$stylegroup.' '.$stylegroup_align.' '.$stylegroup_class.' '.$class_white_text;?>">
		<div class="container-fluid">
			<div class="row">
				<div class="col-md-5 col-12">
					<div class="header list content-left">
						<?php the_sub_field('content-left'); ?>
					</div>
				</div>
				<div class="col-ml-6 col-md-7 col-12">
					<div class="desc list content-right">
						<?php the_sub_field('content-right'); ?>
					</div>
				</div>
			</div>
		</div>
	</section>
<?php
if(in_array('noindex',get_sub_field('section-activity')['section-check'])){
	echo '</noindex>';
}
?>