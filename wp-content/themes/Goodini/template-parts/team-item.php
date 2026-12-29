			<div class="<? echo $class2; ?>">
				<div class="item autoheight">
					<div class="team">
						<div class="avatar">
							<img src="<?php echo get_field("avatar")['sizes']['team'];?>">
						</div>
						<div class="body">
							<div class="name">
								<?php the_title();?>
							</div>
							<div class="position">
								<?php the_field('position');?>
							</div>
							<div class="team-email">
								<a href="mailto:<?php echo get_field('email'); ?>"><?php echo get_field('email'); ?></a>
							</div>
						</div>
					</div>
				</div>
			</div>	