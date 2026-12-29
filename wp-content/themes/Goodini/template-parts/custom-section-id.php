<?php

$custom_class = get_sub_field('custom-class');

$custom_page_id = get_sub_field('custom-page');

$current_page_id = get_the_ID();

$parent_page = get_post_parent( $current_page_id );

$parent_page_id = $parent_page->ID;

if($custom_page_id){

	$source_page_id = $custom_page_id;

}elseif($parent_page_id){

	$source_page_id = $parent_page_id;

}else{

	$source_page_id = $current_page_id;

}

?>