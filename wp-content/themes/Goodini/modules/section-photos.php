<?php
if (in_array('noindex', get_sub_field('section-activity')['section-check'])) {
	echo '<noindex>';
}
?>
<?php
// Массив с табами 
$gallery_arr = get_sub_field('photos__tabs');

//Стиль блока
$gallery_style = get_sub_field('style')['type'];

//Отключить зуммирование
$zoom_off = get_sub_field('style')['zoom'];

//Отключить обрезку
$crop_off = get_sub_field('style')['crop_off'];

//	Адаптивное изображение
if ($crop_off) {
	$imageSize = 'team';
} else {
	$imageSize = 'item';
}
include(locate_template('template-parts/lazy-image-responsive-IE.php'));
?>

<section id="<?php echo $building_row; ?>" class="gallery gallery-<?php echo $gallery_style; ?>">
	<div class="container-fluid">

		<div class="header list">
			<?php the_sub_field('header'); ?>
		</div>

		<div class="photos__wrapper">

			<div class="photos__tabs">
				<?php 
				$index = 0; 				
				foreach ($gallery_arr as $tabs){
					$index++;
					$text = $tabs['photos__name'];
				?>
					<div class="photo__tab <?php echo $index == 1 ? 'active' : '' ?>"> 
						<span><?php echo $text; ?></span>
					</div>
				<?php } ?>
			</div>
			
			<div class="photos__lists">
			<?php 
			$index = 0; 
			foreach ($gallery_arr as $tabs) { 
				$index++;
				$imgs = $tabs['photos__gallery']; 
			?>
				<div class="photos__masonry photos__gallery <?php echo $index == 1 ? 'active' : '' ?>" >
					<?php foreach ($imgs as $photos) { ?>
						<div class="photos__item <?php echo ($photos['width'] > $photos['height']) ? "horizon" : "" ;?>">
							<a href="<?php echo $photos['url']; ?>" class="" data-fancybox='images-<?php echo $building_row; ?>'>
								<img src="<?php echo $photos['url']; ?>">
							</a>
						</div>
					<?php } ?>
				</div>
			<?php } ?>
			</div>
			
		</div>
	</div>
</section>

<?php
if (in_array('noindex', get_sub_field('section-activity')['section-check'])) {
	echo '</noindex>';
}
?>
<script>
	$(function() {
		const photoTabs = document.querySelectorAll(".photo__tab");
		const photosGallery = document.querySelectorAll(' .photos__masonry');

		for (let i = 0; i < photoTabs.length; i++) {
			photoTabs[i].addEventListener("click", function() {

				if (!this.classList.contains('active')) {

					let index = $(this).index(),
						prevIndex = $('.photo__tab.active').index();

					this.classList.add('active');
					photoTabs[prevIndex].classList.remove('active');

					photosGallery[index].classList.add('active');
					photosGallery[prevIndex].classList.remove('active');
				}


			});
		}


	});

</script>