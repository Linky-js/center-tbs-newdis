<?php
if (in_array('noindex', get_sub_field('section-activity')['section-check'])) {
	echo '<noindex>';
}
?>
<?php
if (get_sub_field('slider')) {
	$class1 = 'row';
	$class2 = 'col-ml-3 col-md-4 col-sm-6 col';
} else {
	$class1 = 'slider';
	$class2 = 'item-wrap';
}
?>
<section id="team">
	<div class="container-fluid">
		<?php
		if (get_sub_field('header')) { ?>
			<div class="header list">
				<?php the_sub_field('header'); ?>
			</div>
		<?php
		} ?>
		<div class="team-wrap">
			<div class="<?php echo $class1; ?>">
				<?php
				$i = 0;
				if (get_sub_field('team-items')) {
					$args = array(
						'post_type' => array('team'),
						'showposts' => -1,
						'post__in' => get_sub_field('team-items'),
						'orderby' => 'post__in',
						'order' => 'ASC',
					);
				} else {
					$args = array(
						'post_type' => array('team'),
						'showposts' => -1,
					);
				}
				$team_num = 0;
				$the_query = new WP_Query($args);
				while ($the_query->have_posts()) : $the_query->the_post();
					$team_num++;
					$i++;
					$progress = get_field('progress');
				?>
					<?php include(locate_template('template-parts/team-item.php')); ?>
				<?php
				endwhile;
				wp_reset_query()
				?>
			</div>
			<div class="team-arrow"></div>
		</div>
		<?php if (get_sub_field('footer')) { ?>
			<div class="footer list">
				<?php the_sub_field('footer'); ?>
			</div>
		<?php } ?>
		<div class="button ct">
			<button data-src="#popup-call" data-fancybox="" class="btn" data-anim="ripple" data-formtitle="Получить консультацию" data-formdesk="Заполните форму, мы свяжемся с вами" data-formtextarea="" data-formbtn="Получить консультацию" data-pagetitle="<?php the_title(); ?>">
				<span><?php echo get_sub_field('button_text') ?: 'Записаться на консультацию'; ?></span>
			</button>
		</div>
	</div>
</section>
<?php
$i = 0;
if (get_sub_field('team-items')) {
	$args = array(
		'post_type' => array('team'),
		'showposts' => -1,
		'post__in' => get_sub_field('team-items'),
		'orderby' => 'post__in',
		'order' => 'ASC',
	);
} else {
	$args = array(
		'post_type' => array('team'),
		'showposts' => -1,
	);
}
$team_num = 0;
$the_query = new WP_Query($args);
while ($the_query->have_posts()) : $the_query->the_post();
	$team_num++;
	$i++;
	$progress = get_field('progress');
?>
	<!-- 	<div class="team-popup" id="team-popup-<?php //echo $i; 
													?>">
		<?php //include(locate_template('template-parts/team-item-popup.php')); 
		?>
	</div> -->
<?php
endwhile;
wp_reset_query()
?>
<?php
if (in_array('noindex', get_sub_field('section-activity')['section-check'])) {
	echo '</noindex>';
}
