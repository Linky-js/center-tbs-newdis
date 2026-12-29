<?php
get_header();
?>

<section class="faq">
	<div class="container-fluid">
		<div class="header ct">
			<h1>Часто задаваемые <span class="text_color">вопросы:</span></h1>
		</div>
		<div class="spoilers spoilers-count">
			<?php
			$item = 0;
			while (have_posts()) : the_post();
				$item++;
				if ($item == 1) {
					$active = "active";
				} else {
					$active = "";
				}
			?>
				<div class="spoiler <?php echo $active; ?>" itemprop="mainEntity" itemscope itemtype="http://schema.org/Question">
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
		<div class="button ct">
			<div data-src="#popup-question" data-fancybox="" class="btn" data-anim="ripple"><span>Задайте свой вопрос</span></div>
		</div>
	</div>
</section>

<?php
get_footer();
?>