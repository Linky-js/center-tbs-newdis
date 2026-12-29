	<section class="faq" itemscope itemtype="http://schema.org/FAQPage">
		<div class="container-fluid">
			<div class="row">
				<div class="col-s">
					<div class="header ct">
						<h2>ТОП-5 ответов на частые вопросы</h2>
					</div>
					<div class="spoilers" itemscope itemtype="https://schema.org/FAQPage">
						<?php
						$item = 0;
						$paged = (get_query_var('paged')) ? get_query_var('paged') : 1;
						$args = array(
							'post_type' => array('faq'),
							'showposts' => 5,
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
					<div class="link ct">
						<a href="<?php echo HOME_URI; ?>faq/" class="">Перейти в раздел вопросов и ответов</a>
					</div>
					<div class="button ct">
						<div data-src="#popup-question" data-fancybox="" class="btn" data-anim="ripple"><span>Задайте свой вопрос</span></div>
					</div>
				</div>
			</div>
		</div>
	</section>