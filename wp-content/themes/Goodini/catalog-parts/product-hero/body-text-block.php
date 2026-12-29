<div class="text-block">

	<div class="header" itemprop="name">

		<h1><?php echo get_the_title(); ?></h1>

	</div>

	

	<?php

	// Формирование звездного рейтинга

	include(locate_template('template-parts/rating-generate.php'));

	?>

	

	<?php if($intro){ ?>

	<div class="intro list" itemprop="description">

		<?php echo $intro; ?>

	</div>

	<?php }elseif($desc){ ?>

	<div class="intro list" itemprop="description">

		<?php echo $desc; ?>

	</div>

	<?php } ?>

	<?php get_template_part('catalog-parts/card-parameters');?>



	<?php if($product_general_hero){ ?>

	<div class="product-general_desc-hero list">

		<?php echo $product_general_hero; ?>

	</div>

	<?php } ?>

	

</div>