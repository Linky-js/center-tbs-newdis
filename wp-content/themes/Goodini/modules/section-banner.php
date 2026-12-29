<?php
if(in_array('noindex',get_sub_field('section-activity')['section-check'])){
	echo '<noindex>';
}
?>

	<section id="<?php echo $building_row; ?>" class="content banner">
		<div class="container-fluid">
			<div class="row">
				<div class="col-<?php echo get_sub_field('content-width'); ?>">
					<a data-src="#popup-offer" href="javascript:;" data-fancybox class="banner-image">
						<img src="<?php echo get_sub_field('image')['sizes']['large']; ?>">
					</a>
				</div>
			</div>
		</div>
	</section>
<?php
if(in_array('noindex',get_sub_field('section-activity')['section-check'])){
	echo '</noindex>';
}
?>