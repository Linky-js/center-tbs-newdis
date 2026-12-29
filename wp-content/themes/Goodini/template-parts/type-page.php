<?php
global $post_name, $field_preffix, $field_preffix_hero, $field_preffix_modules, $field_postfix, $field_postfix_parent;

// Если страница является таксономией
if ( is_tax() ) {
	// Тип таксономии
	$object   = get_queried_object();
	$taxonomy = $object->taxonomy;

	$term_cat_ID        = $object->term_id;
	$term_cat_slug      = $object->slug;
	$term_cat_ID_parent = $object->parent;

	$field_preffix         = '';
	$field_preffix_hero    = $field_preffix;
	$field_preffix_modules = $field_preffix;
	$field_postfix         = $taxonomy . '_' . $term_cat_ID;
	$field_postfix_parent  = $taxonomy . '_' . $term_cat_ID_parent;
	$post_name             = $object->name;

	// Если это страница каталога
} elseif ( is_post_type_archive() ) {
	// Тип произвольной записи
	$object       = get_queried_object();
	$object_name  = $object->name;
	$object_label = $object->label;

	$field_preffix         = $object_name . '_';
	$field_preffix_hero    = 'hero-' . $field_preffix;
	$field_preffix_modules = 'modules-' . $field_preffix;
	$field_postfix         = 'option';
	$post_name             = $object_label;

	// Если это просто страница
} else {
	$field_preffix         = '';
	$field_preffix_hero    = $field_preffix;
	$field_preffix_modules = $field_preffix;
	$field_postfix         = get_the_ID();
	$post_name             = get_the_title();
}
