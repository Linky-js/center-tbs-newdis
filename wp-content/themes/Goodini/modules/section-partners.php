<?php
if(in_array('noindex',get_sub_field('section-activity')['section-check'])){
	echo '<noindex>';
}
?>
<?
	$type = 'section';
	$logos = 'partners';
	if(get_sub_field('slider')){
		include (locate_template('template-parts/logos-slider.php'));
	}else{
		include (locate_template('template-parts/logos-row.php'));
	}
?>
<?php
if(in_array('noindex',get_sub_field('section-activity')['section-check'])){
	echo '</noindex>';
}
?>