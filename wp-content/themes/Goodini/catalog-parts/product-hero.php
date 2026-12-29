<?php // Первый экран ?>

	<section id="product-hero" class="" itemscope itemtype="https://schema.org/Product">	

		<div class="container-fluid">

		

			<?php

				// шапка первого экрана

				include_once(locate_template('catalog-parts/product-hero/product-head.php'));

				

				// первый экран

				include_once(locate_template('catalog-parts/product-hero/product-body.php'));

			?>

			

			<div itemprop="brand" itemtype="http://schema.org/Brand" itemscope>

				<meta itemprop="name" content="" />

			</div>

			

		</div>

	</section>