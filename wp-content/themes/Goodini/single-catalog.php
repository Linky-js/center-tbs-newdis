<?php
	get_header();
	
	// Переменные 
	include_once(locate_template('catalog-parts/product-fields.php'));
	
	// Первый экран
	include_once(locate_template('catalog-parts/product-hero.php'));
	
	// Описание, характеристики, область применения, документы, менеджер
	include_once(locate_template('catalog-parts/product-content.php'));
	
	// Модули
		include_once(locate_template('template-parts/modules.php'));
	
	// Похожие товары
	include_once(locate_template('catalog-parts/product-semilar.php'));
	
	//	Менеджер
	if(!get_field($field_preffix.'manager-off',$field_postfix)){
		include_once(locate_template('blocks/block-manager.php'));
	}
	
	get_footer();
?>