<?php
if(in_array('noindex',get_sub_field('section-activity')['section-check'])){
	echo '<!--noindex-->';
}
?>
<?php 
// Оформление
$style = get_sub_field('style');
$class = $style['class'];
$bg_color_form = $style['bg_color-form'];
$bg_color_block = $style['bg_color-block'];
$bg_color_section = $style['bg_color-section'];
$bg_img_block = $style['bg_img-block'];
$bg_img_section = $style['bg_img-section'];

// Фон блока
$bg_style_block = "";
if($bg_img_block && ($bg_color_block == 'style-bg-image')){
	$bg_style_block = 'style="background-image: url('.$bg_img_block.');"';
}

// Фон секции
$bg_style_section = "";
if($bg_img_section && ($bg_color_section == 'style-bg-image')){
	$bg_style_section = 'style="background-image: url('.$bg_img_section.');"';
}

// Проверка и вывод классов оформления секции
$design_arr = $style['design'];
$design="";
if( $design_arr ){
	foreach( $design_arr as $design_key ){ $design .=' design-'.$design_key; }
}


$text_block = get_sub_field('text');

// Форма
$form_block = get_sub_field('form-block');
$form_head = $form_block['head'];
$form_desc = $form_block['desc'];
$form_inputs = $form_block['inputs'];
$form_btn = $form_block['btn'];

?>
	
	<section id="<?php echo $building_row; ?>" class="form-section <?php echo $class; ?> <?php echo $bg_color_section; ?> <?php echo $design; ?>" <?php echo $bg_style_section; ?>>
		<div class="container-fluid">
			<div class="wrapper">
				<div class="text-block list <?php echo $bg_color_block; ?>" <?php echo $bg_style_block; ?>>	
					<div class="header">
						<?php echo $text_block; ?>
					</div>
				</div>					
				<div class="form-block <?php echo $bg_color_form; ?>">
					<?php 
					$formTitle = $form_head ? $form_head : "" ;
					$formDesk = $form_desc ? $form_desc : "" ;
					$formName = in_array('name',$form_inputs) ? "Ваше имя" : "" ;
					$formEmail = in_array('email',$form_inputs) ? "Ваш email" : "" ;
					$formFile = in_array('file',$form_inputs) ? "Прикрепите файл" : "" ;
					$formTextarea = in_array('mess',$form_inputs) ? "Ваше сообщение" : "" ;
					$formBtn = $form_btn ? $form_btn : "Отправить" ;
					include (locate_template('blocks/block-form.php'));
					?>
				</div>
			</div>
		</div>
	</section>
	
<?php
if(in_array('noindex',get_sub_field('section-activity')['section-check'])){
	echo '<!--/noindex-->';
}
?>