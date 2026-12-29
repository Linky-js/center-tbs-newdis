<?php
/* Template Name: Страница "Робот мако" */

get_header();
?>
<div class="section-robot-mako list">
	<div class="container-fluid">
		<h1 style="text-align: center;"> <? the_title(); ?></h1>
<!-- 		<div class="post-image">
			<img src="<?= get_the_post_thumbnail() ?>" alt="">
		</div> -->

		<? the_content(); ?>
	</div>
</div>
<?
get_footer();
?>