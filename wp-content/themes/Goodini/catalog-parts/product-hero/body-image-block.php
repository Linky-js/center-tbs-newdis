<div class="image-block">

	<div class="image-block-flex">

		<?php if(count($images) > 1){ ?>

		<div class="images-nav">

			<div class="slider-nav js-slider-nav">

			<?php

			foreach( $images as $image ):

			?>

				<div class="image">

					<img src="<?php echo $image['sizes']['micro']; ?>" >

				</div>

			<?php 

			endforeach;

			?>

			</div>

		</div>

		<?php } ?>

		<div class="images <?php echo (count($images) > 1) ? "images-nav-true" : ""; ?>">

			<div class="slider js-slider">

			<?php

			foreach( $images as $image ):

			?>

				<a class="image" data-fancybox="goods-<?php echo get_the_ID(); ?>" href="<?php echo $image['url']; ?>">

					<img src="<?php echo $image['sizes']['team']; ?>" >

				</a>

			<?php 

			endforeach;

			?>

			</div>

		</div>

	</div>

</div>