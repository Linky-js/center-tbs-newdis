<?php 
	get_header();
	
	get_template_part('template-parts/blog-content');
	
	get_template_part('template-parts/pagination');

	get_template_part('blocks/block','manager');

	get_footer(); 
?>