<div href="#team-popup-<?php echo $i; ?>">
	<div class="team--inner">
		<div class="item autoheight">
			<div class="team">
				<div class="avatar">
					<img src="<?php echo get_field("avatar")['sizes']['team']; ?>" alt="<?php echo $alt = get_the_title(); ?>">
				</div>
				<div class="body">
					<div class="name">
						<?php the_title(); ?>
					</div>
					<div class="position">
						<?php the_field('position'); ?>
					</div>
					<div class="progress-team">
						<?php the_field('progress'); ?>
					</div>
					<div class="team-email">
						<a href="mailto:<?php echo get_field('email'); ?>"><?php echo get_field('email'); ?></a>
					</div>
					<div class="name">
						Сертификаты
					</div>
					<div class="sert">
						<?php
						if (have_rows('licenzii')) :
							while (have_rows('licenzii')) : the_row();
								?>
								<div class="sert-item">
									<a href="<?php the_sub_field('licenziya_foto'); ?>" rel="noopener noreferrer nofollow" data-fancybox='<?php the_sub_field('licenziya_foto'); ?>'>
										<img src="<?php the_sub_field('licenziya_foto'); ?>" alt="">
									</a>
								</div>
								<?php
							endwhile;
						endif;
						?>
					</div>
				</div>
			</div>
		</div>
	</div>
</div>
