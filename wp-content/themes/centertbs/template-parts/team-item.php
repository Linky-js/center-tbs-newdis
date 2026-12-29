<div>
	<div class="<?php echo $class2; ?>">
		<div class="item autoheight">
			<div class="team">
				<div class="avatar">
					<a href="<?php echo get_permalink(); ?>" class="team"><img class="wow fadeInUp animated" src="<?php echo get_field("avatar")['sizes']['team']; ?>" alt="<?php echo $alt = get_the_title(); ?>" data-wow-duration="2s"></a>
				</div>
				<div class="body">
					<div class="name">
						<?php the_title(); ?>
					</div>
					<div class="position">
						<?php the_field('position'); ?>
					</div>
				</div>
			</div>
		</div>
	</div>
</div>
