<?php
if (in_array('noindex', get_sub_field('section-activity')['section-check'])) {
	echo '<noindex>';
}
?>
<section class="spoiler-section">
	<div class="container-fluid">
		<div class="row">
			<div class="col-m">
				<div class="header">
					<?php the_sub_field('header'); ?>
				</div>
				<div class="spoilers spoilers-count" itemscope itemtype="https://schema.org/FAQPage">
					<?php
					$item = 0;
					$count = get_sub_field('count');
					if (empty($count)) {
						$count = '-1';
					}
					$paged = (get_query_var('paged')) ? get_query_var('paged') : 1;
					$args = array(
						'post_type' => array('faq'),
						'showposts' => $count,
						'post__in' => get_sub_field('item'),
						'paged' => $paged
					);
					$the_query = new WP_Query($args);
					while ($the_query->have_posts()) : $the_query->the_post();
						$item++;
					?>
						<div class="spoiler" itemprop="mainEntity" itemscope itemtype="http://schema.org/Question">
							<div class="spoiler-head">
								<div class="spoiler-title" itemprop="name"><?php the_title(); ?></div>
							</div>
							<div class="spoiler-content list" itemscope itemprop="acceptedAnswer" itemtype="http://schema.org/Answer">
								<div itemprop="text"><?php the_content(); ?></div>
							</div>
						</div>
					<?php
					endwhile;
					wp_reset_query();
					?>
				</div>
				<?php if (empty($count)) { ?>
					<div class="link ct">
						<a href="<?php echo home_url('/faq/'); ?>" class="">Перейти в раздел вопросов и ответов</a>
					</div>
				<?php } ?>
				<div class="footer">
					<?php the_sub_field('footer'); ?>
				</div>
			</div>
		</div>
	</div>
</section>
<?php
if (in_array('noindex', get_sub_field('section-activity')['section-check'])) {
	echo '</noindex>';
}
?>